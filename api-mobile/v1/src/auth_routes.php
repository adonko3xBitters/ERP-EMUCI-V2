<?php
defined('API_MOBILE_V1') || exit;
// ============================================================
//  api-mobile/v1/src/auth_routes.php — Routes du lot L0
// ============================================================
//  POST /auth/login    connexion (auth_login() de l'ERP, D3)
//  POST /auth/refresh  rotation du jeton de rafraîchissement
//  POST /auth/logout   révocation de la famille de jetons
//  GET  /me            profil + droits (can() de l'ERP)

/** Modules exposés dans /me et droits lus via can(). */
const API_MODULES_DROITS = ['operations', 'commandes', 'commandes_bobines', 'stock_bobines', 'validation_stock'];

function api_route_login(): never {
    $in = api_input_json();
    $email        = api_champ_texte($in, 'email', 180);
    $password     = $in['password'] ?? null;
    $device_id    = api_champ_texte($in, 'device_id', 100);
    $device_label = api_champ_texte($in, 'device_label', 150);
    if (!is_string($password) || $password === '' || strlen($password) > 1024) {
        api_error(400, 'invalid_request', 'Champ « password » manquant ou invalide.');
    }
    // Listes blanches : ces champs finissent dans audit_log.description, que
    // la page d'audit de l'ERP affiche sans échappement (XSS stockée sinon).
    // Tout est vérifié AVANT auth_login() et avant toute ligne d'audit.
    if (preg_match('/["<>\'`\s]/u', $email) === 1 || !filter_var(strtolower($email), FILTER_VALIDATE_EMAIL)) {
        api_error(400, 'invalid_request', 'Champ « email » manquant ou invalide.');
    }
    if (preg_match('/^[A-Za-z0-9._:-]{1,100}$/', $device_id) !== 1) {
        api_error(400, 'invalid_request',
            'Champ « device_id » invalide : lettres non accentuées, chiffres et . _ : - uniquement.');
    }
    if (preg_match('/^[\p{L}\p{N} ._()+,\/-]{1,150}$/u', $device_label) !== 1) {
        api_error(400, 'invalid_request',
            'Champ « device_label » invalide : lettres, chiffres, espaces et . _ ( ) + , / - uniquement.');
    }

    // Même fonction, même compteur d'échecs et même verrou que le web.
    $res = auth_login($email, $password);
    if (empty($res['success'])) {
        $verrou = db_fetch_value(
            "SELECT 1 FROM users WHERE email = ? AND actif = 1 AND locked_until > NOW()",
            [strtolower(trim($email))]
        );
        audit_log(null, 'LOGIN', 'auth', null,
            '[Application mobile] Échec de connexion pour ' . mb_substr(strtolower(trim($email)), 0, 180, 'UTF-8')
            . ' — appareil ' . $device_label . ' (' . $device_id . ')');
        if ($verrou) {
            api_error(429, 'account_locked',
                'Compte temporairement verrouillé après plusieurs échecs. Réessayez dans 15 minutes au plus.');
        }
        api_error(401, 'invalid_credentials', 'Email ou mot de passe incorrect.');
    }

    $u = current_user();
    if (!$u) {
        // Ne devrait pas arriver : auth_login() vient de valider un compte actif.
        throw new RuntimeException('Utilisateur introuvable après auth_login().');
    }
    $uid = (int)$u['id'];

    if ((int)($u['must_change_password'] ?? 0) === 1) {
        api_audit($uid, 'LOGIN', 'Connexion refusée : mot de passe à changer', $device_label, $device_id);
        api_error(403, 'password_change_required',
            'Vous devez changer votre mot de passe depuis l\'ERP avant d\'utiliser l\'application.');
    }

    db_begin();
    $paire = api_tokens_emettre($uid, api_pwd_fp((string)$u['password_hash']), api_uuid4(), null,
        $device_id, $device_label);
    db_commit();

    api_audit($uid, 'LOGIN', 'Connexion', $device_label, $device_id);
    api_json(200, $paire + ['user' => api_user_public($u)]);
}

function api_route_refresh(): never {
    $in = api_input_json();
    $jeton = $in['refresh_token'] ?? null;
    if (!is_string($jeton) || $jeton === '') {
        api_error(400, 'invalid_request', 'Champ « refresh_token » manquant ou invalide.');
    }
    if (!api_jeton_forme_ok($jeton)) {
        api_error(401, 'refresh_invalid', 'Jeton de rafraîchissement invalide : reconnectez-vous.');
    }
    $hash = api_jeton_hash($jeton);

    db_begin();
    // Consommation atomique : un seul appel peut obtenir la ligne.
    $t = db_fetch_one(
        "UPDATE api_tokens
            SET revoked_at = NOW(), revoke_reason = 'rotation', last_used_at = NOW()
          WHERE token_hash = ? AND type = 'refresh' AND revoked_at IS NULL AND expires_at > NOW()
      RETURNING id, user_id, famille, famille_debut, pwd_fp, device_id, device_label",
        [$hash]
    );

    if (!$t) {
        $ex = db_fetch_one(
            "SELECT user_id, famille, type, revoked_at, revoke_reason, device_id, device_label,
                    (expires_at <= NOW()) AS expire
               FROM api_tokens WHERE token_hash = ?",
            [$hash]
        );
        if ($ex && $ex['type'] === 'refresh' && $ex['revoked_at'] !== null && $ex['revoke_reason'] === 'rotation') {
            // Jeton déjà consommé présenté de nouveau : vol probable → toute la famille tombe.
            api_famille_revoquer((string)$ex['famille'], 'reuse');
            db_commit();
            api_audit((int)$ex['user_id'], 'LOGOUT',
                'Réutilisation d\'un jeton de rafraîchissement : session révoquée',
                (string)$ex['device_label'], (string)$ex['device_id']);
            api_error(401, 'refresh_reused', 'Jeton de rafraîchissement déjà utilisé : session révoquée, reconnectez-vous.');
        }
        db_commit();
        if ($ex && $ex['type'] === 'refresh' && $ex['revoked_at'] === null) {
            api_error(401, 'refresh_expired', 'Jeton de rafraîchissement expiré : reconnectez-vous.');
        }
        api_error(401, 'refresh_invalid', 'Jeton de rafraîchissement invalide : reconnectez-vous.');
    }

    $u = db_fetch_one("SELECT id, actif, password_hash, must_change_password FROM users WHERE id = ?", [(int)$t['user_id']]);
    $raison = $u ? api_compte_raison_revocation([
        'u_actif' => $u['actif'], 'u_password_hash' => $u['password_hash'], 'pwd_fp' => $t['pwd_fp'],
    ]) : 'inactive';
    if ($raison !== null) {
        api_famille_revoquer((string)$t['famille'], $raison);
        db_commit();
        api_error(401, 'token_revoked', 'Session révoquée : reconnectez-vous.');
    }
    if ((int)$u['must_change_password'] === 1) {
        api_famille_revoquer((string)$t['famille'], 'password_change_required');
        db_commit();
        api_error(403, 'password_change_required', 'Vous devez changer votre mot de passe depuis l\'ERP avant de continuer.');
    }

    // Plafond de 30 jours : début de famille recopié de jeton en jeton.
    $paire = api_tokens_emettre((int)$t['user_id'], (string)$t['pwd_fp'], (string)$t['famille'],
        (string)$t['famille_debut'],
        (string)$t['device_id'], (string)$t['device_label']);
    // L'ancien jeton d'accès de la famille n'a plus lieu d'être.
    db_query(
        "UPDATE api_tokens SET revoked_at = NOW(), revoke_reason = 'rotation'
          WHERE famille = ? AND type = 'access' AND revoked_at IS NULL AND token_hash <> ?",
        [(string)$t['famille'], api_jeton_hash($paire['access_token'])]
    );
    db_commit();
    api_json(200, $paire);
}

/**
 * Deux formes acceptées :
 *  - corps {"refresh_token": …} : révoque la famille du jeton de
 *    rafraîchissement, même si le jeton d'accès est expiré. Jeton inconnu,
 *    mal formé ou d'un autre type → 204 quand même, rien n'est révoqué
 *    (à la manière de RFC 7009 : ne renseigne pas sur la validité du jeton) ;
 *  - sans corps : « Authorization: Bearer <jeton d'accès> » (inchangé).
 */
function api_route_logout(): never {
    if (api_corps_brut() !== '') {
        $in = api_input_json();
        $jeton = $in['refresh_token'] ?? null;
        if (!is_string($jeton) || $jeton === '') {
            api_error(400, 'invalid_request', 'Champ « refresh_token » manquant ou invalide.');
        }
        if (api_jeton_forme_ok($jeton)) {
            db_begin();
            $t = db_fetch_one(
                "SELECT user_id, famille, device_id, device_label
                   FROM api_tokens WHERE token_hash = ? AND type = 'refresh'
                    FOR UPDATE",
                [api_jeton_hash($jeton)]
            );
            $n = $t ? api_famille_revoquer((string)$t['famille'], 'logout') : 0;
            db_commit();
            if ($n > 0) {
                api_audit((int)$t['user_id'], 'LOGOUT', 'Déconnexion',
                    (string)$t['device_label'], (string)$t['device_id']);
            }
        }
        api_no_content();
    }
    $t = api_auth_bearer(false);
    api_famille_revoquer((string)$t['famille'], 'logout');
    api_audit((int)$t['user_id'], 'LOGOUT', 'Déconnexion', (string)$t['device_label'], (string)$t['device_id']);
    api_no_content();
}

function api_route_me(): never {
    api_auth_bearer(true);
    $u = current_user();
    if (!$u) {
        api_error(401, 'token_revoked', 'Session révoquée : reconnectez-vous.');
    }
    $droits = [];
    foreach (API_MODULES_DROITS as $module) {
        $droits[$module] = [
            'read'   => can($module, 'can_read'),
            'create' => can($module, 'can_create'),
            'update' => can($module, 'can_update'),
        ];
    }
    api_json(200, ['user' => api_user_public($u), 'droits' => $droits]);
}
