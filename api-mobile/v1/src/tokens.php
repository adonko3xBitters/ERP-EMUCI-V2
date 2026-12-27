<?php
defined('API_MOBILE_V1') || exit;
// ============================================================
//  api-mobile/v1/src/tokens.php — Jetons de l'application (D4)
// ============================================================
//  - Jeton = random_bytes(32) encodé base64url (43 caractères) ; seule son
//    empreinte SHA-256 (64 hex) est stockée dans api_tokens.
//  - Accès : 15 min. Rafraîchissement : rotation à chaque usage, expiré
//    après 7 j sans usage, 30 j au plus depuis la connexion (famille).
//  - Consommation atomique du jeton de rafraîchissement ; la réutilisation
//    d'un jeton déjà consommé révoque toute la famille.
//  - pwd_fp = sha256(users.password_hash) : un changement de mot de passe
//    (ou un compte désactivé) révoque la famille à la requête suivante.

const API_ACCESS_TTL          = 900;   // secondes
const API_REFRESH_INACTIVITE_J = 7;     // jours sans usage
const API_REFRESH_MAX_J        = 30;    // jours depuis la connexion

function api_jeton_generer(): string {
    return rtrim(strtr(base64_encode(random_bytes(32)), '+/', '-_'), '=');
}

function api_jeton_hash(string $jeton): string {
    return hash('sha256', $jeton);
}

/** Forme d'un jeton émis par l'API : 43 caractères base64url. */
function api_jeton_forme_ok(string $jeton): bool {
    return preg_match('/^[A-Za-z0-9_-]{43}$/', $jeton) === 1;
}

function api_pwd_fp(string $password_hash): string {
    return hash('sha256', $password_hash);
}

function api_uuid4(): string {
    $b = random_bytes(16);
    $b[6] = chr((ord($b[6]) & 0x0f) | 0x40);
    $b[8] = chr((ord($b[8]) & 0x3f) | 0x80);
    return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($b), 4));
}

/**
 * Émet une paire accès + rafraîchissement pour une famille.
 * $debut_famille : api_tokens.famille_debut de la famille (null = nouvelle
 * famille, début = maintenant). Recopié sur les deux lignes émises.
 */
function api_tokens_emettre(int $user_id, string $pwd_fp, string $famille, ?string $debut_famille,
                            string $device_id, string $device_label): array {
    $acces  = api_jeton_generer();
    $rafr   = api_jeton_generer();

    db_query(
        "INSERT INTO api_tokens (user_id, famille, famille_debut, type, token_hash, pwd_fp, device_id, device_label, expires_at)
         VALUES (?, ?, COALESCE(CAST(? AS timestamp), NOW()), 'access', ?, ?, ?, ?, NOW() + make_interval(secs => ?))",
        [$user_id, $famille, $debut_famille, api_jeton_hash($acces), $pwd_fp, $device_id, $device_label, API_ACCESS_TTL]
    );
    $ttl_rafr = (int)db_fetch_value(
        "INSERT INTO api_tokens (user_id, famille, famille_debut, type, token_hash, pwd_fp, device_id, device_label, expires_at)
         VALUES (?, ?, COALESCE(CAST(? AS timestamp), NOW()), 'refresh', ?, ?, ?, ?,
                 LEAST(NOW() + make_interval(days => ?),
                       COALESCE(CAST(? AS timestamp), NOW()) + make_interval(days => ?)))
         RETURNING GREATEST(0, FLOOR(EXTRACT(EPOCH FROM (expires_at - NOW()))))::int",
        [$user_id, $famille, $debut_famille, api_jeton_hash($rafr), $pwd_fp, $device_id, $device_label,
         API_REFRESH_INACTIVITE_J, $debut_famille, API_REFRESH_MAX_J]
    );

    return [
        'access_token'       => $acces,
        'token_type'         => 'Bearer',
        'expires_in'         => API_ACCESS_TTL,
        'refresh_token'      => $rafr,
        'refresh_expires_in' => $ttl_rafr,
    ];
}

/** Révoque tous les jetons encore actifs d'une famille. Renvoie le nombre de lignes. */
function api_famille_revoquer(string $famille, string $raison): int {
    return db_query(
        "UPDATE api_tokens SET revoked_at = NOW(), revoke_reason = ?
          WHERE famille = ? AND revoked_at IS NULL",
        [$raison, $famille]
    )->rowCount();
}

/** Ligne d'audit applicative (module auth), libellé « [Application mobile] … ». */
function api_audit(?int $user_id, string $action, string $texte, string $device_label, string $device_id): void {
    // Valeurs relues en base : mêmes listes blanches qu'à la connexion
    // (auth_routes.php), « inconnu » si non conformes (revue L-A).
    $label = preg_match('/^[\p{L}\p{N} ._()+,\/-]{1,150}$/u', $device_label) === 1 ? $device_label : 'inconnu';
    $id    = preg_match('/^[A-Za-z0-9._:-]{1,100}$/', $device_id) === 1 ? $device_id : 'inconnu';
    audit_log($user_id, $action, 'auth', $user_id, "[Application mobile] $texte — appareil $label ($id)");
}

/**
 * Le compte peut-il encore utiliser ses jetons ? Renvoie null si oui, sinon
 * la raison de révocation ('inactive' | 'password_changed').
 */
function api_compte_raison_revocation(array $ligne): ?string {
    if ((int)($ligne['u_actif'] ?? 0) !== 1) return 'inactive';
    if (!hash_equals((string)$ligne['pwd_fp'], api_pwd_fp((string)$ligne['u_password_hash']))) {
        return 'password_changed';
    }
    return null;
}

/**
 * Authentifie la requête par « Authorization: Bearer <jeton d'accès> ».
 * Succès : pose $_SESSION['user_id'] (can()/current_user() utilisables) et
 * renvoie la ligne api_tokens. Échec : réponse 401/403 et fin du script.
 */
function api_auth_bearer(bool $exiger_mdp_a_jour = true): array {
    $entete = api_authorization_header();
    if ($entete === '') {
        api_error(401, 'token_missing', 'Jeton d\'accès manquant.', ['WWW-Authenticate: Bearer']);
    }
    if (!preg_match('/^Bearer\s+(\S+)$/i', $entete, $m) || !api_jeton_forme_ok($m[1])) {
        api_error(401, 'token_invalid', 'Jeton d\'accès invalide.', ['WWW-Authenticate: Bearer error="invalid_token"']);
    }

    $t = db_fetch_one(
        "SELECT t.id, t.user_id, t.famille, t.pwd_fp, t.device_id, t.device_label, t.revoked_at,
                (t.expires_at <= NOW()) AS expire,
                u.actif AS u_actif, u.password_hash AS u_password_hash,
                u.must_change_password AS u_must_change
           FROM api_tokens t
           JOIN users u ON u.id = t.user_id
          WHERE t.token_hash = ? AND t.type = 'access'",
        [api_jeton_hash($m[1])]
    );
    if (!$t) {
        api_error(401, 'token_invalid', 'Jeton d\'accès invalide.', ['WWW-Authenticate: Bearer error="invalid_token"']);
    }
    if ($t['revoked_at'] !== null) {
        api_error(401, 'token_revoked', 'Session révoquée : reconnectez-vous.', ['WWW-Authenticate: Bearer error="invalid_token"']);
    }
    if ($t['expire'] === true || $t['expire'] === 't' || $t['expire'] === 1 || $t['expire'] === '1') {
        api_error(401, 'token_expired', 'Jeton d\'accès expiré.', ['WWW-Authenticate: Bearer error="invalid_token"']);
    }
    $raison = api_compte_raison_revocation($t);
    if ($raison !== null) {
        api_famille_revoquer((string)$t['famille'], $raison);
        api_error(401, 'token_revoked', 'Session révoquée : reconnectez-vous.', ['WWW-Authenticate: Bearer error="invalid_token"']);
    }
    if ($exiger_mdp_a_jour && (int)$t['u_must_change'] === 1) {
        api_error(403, 'password_change_required', 'Vous devez changer votre mot de passe depuis l\'ERP avant de continuer.');
    }

    db_query("UPDATE api_tokens SET last_used_at = NOW() WHERE id = ?", [(int)$t['id']]);
    api_session_utilisateur((int)$t['user_id']);
    unset($t['u_password_hash']);
    return $t;
}
