<?php
defined('API_MOBILE_V1') || exit;
// ============================================================
//  api-mobile/v1/src/acces.php — Droits, périmètre de site, paramètres
// ============================================================
//  Règle mixte (DEC-041) : les droits passent TOUJOURS par can() de l'ERP
//  (includes/session.php, non modifié) ; la règle de site reprend celle des
//  pages web (_pj_site_autorise, pages/operations/point_journalier.php:305,
//  et $site_force des pages Réceptions, Commandes, Validation du stock) :
//  un coordinateur de site ne lit que son site, les autres rôles qui ont le
//  droit du module lisent tous les sites.
//  Ordre des contrôles : jeton (401) → droit du module (403 forbidden) →
//  site existant et actif (404 site_not_found) → site du coordinateur
//  (403 site_forbidden) → paramètres (400 invalid_request).

/** Rôle de l'utilisateur authentifié (après api_auth_bearer). */
function api_role(): string {
    return (string)(current_user()['role_slug'] ?? '');
}

/** 403 forbidden si can($module, $droit) est faux. */
function api_exiger_droit(string $module, string $droit = 'can_read'): void {
    if (!can($module, $droit)) {
        api_error(403, 'forbidden', 'Accès refusé : droit insuffisant pour cette ressource.');
    }
}

/**
 * Site lisible par l'utilisateur ? Renvoie ['id' => int, 'nom' => string].
 * 404 site_not_found : site inexistant ou inactif.
 * 403 site_forbidden : coordinateur de site hors de son site, ou sans site.
 */
function api_site_lisible(int $site_id): array {
    $site = db_fetch_one("SELECT id, nom FROM sites WHERE id = ? AND actif = 1", [$site_id]);
    if (!$site) {
        api_error(404, 'site_not_found', 'Site introuvable.');
    }
    if (api_role() === 'coordinateur_site') {
        $mon_site = (int)(current_user()['site_id'] ?? 0);
        if ($mon_site <= 0 || $mon_site !== $site_id) {
            api_error(403, 'site_forbidden', 'Accès refusé : ce site n\'est pas le vôtre.');
        }
    }
    return ['id' => (int)$site['id'], 'nom' => (string)$site['nom']];
}

/** Paramètre de requête texte simple (null si absent ; 400 si tableau). */
function api_param_texte(string $nom): ?string {
    if (!isset($_GET[$nom])) return null;
    if (!is_string($_GET[$nom])) {
        api_error(400, 'invalid_request', "Paramètre « $nom » invalide.");
    }
    return trim($_GET[$nom]);
}

/** Paramètre date Y-m-d (date réelle) ; null si absent ; 400 sinon. */
function api_param_date(string $nom): ?string {
    $v = api_param_texte($nom);
    if ($v === null) return null;
    $d = DateTime::createFromFormat('!Y-m-d', $v);
    if (!$d || $d->format('Y-m-d') !== $v) {
        api_error(400, 'invalid_request', "Paramètre « $nom » invalide : date attendue au format AAAA-MM-JJ.");
    }
    return $v;
}

/** Paramètre mois Y-m ; renvoie [premier jour, dernier jour] ou null ; 400 sinon. */
function api_param_mois(string $nom): ?array {
    $v = api_param_texte($nom);
    if ($v === null) return null;
    $d = DateTime::createFromFormat('!Y-m-d', $v . '-01');
    if (preg_match('/^\d{4}-\d{2}$/', $v) !== 1 || !$d || $d->format('Y-m') !== $v) {
        api_error(400, 'invalid_request', "Paramètre « $nom » invalide : mois attendu au format AAAA-MM.");
    }
    return [$d->format('Y-m-01'), $d->format('Y-m-t')];
}

/** Paramètre booléen 0/1 (absent = false) ; 400 sinon. */
function api_param_bool(string $nom): bool {
    $v = api_param_texte($nom);
    if ($v === null || $v === '0') return false;
    if ($v === '1') return true;
    api_error(400, 'invalid_request', "Paramètre « $nom » invalide : 0 ou 1 attendu.");
}

/**
 * Paramètre « statut » : une ou plusieurs valeurs séparées par des virgules,
 * chacune dans $permis. Renvoie [] si absent ; 400 si une valeur est inconnue.
 */
function api_param_statuts(string $nom, array $permis): array {
    $v = api_param_texte($nom);
    if ($v === null || $v === '') return [];
    $out = [];
    foreach (explode(',', $v) as $s) {
        $s = trim($s);
        if (!in_array($s, $permis, true)) {
            api_error(400, 'invalid_request', "Paramètre « $nom » invalide.");
        }
        $out[$s] = true;
    }
    return array_keys($out);
}

// ── Conversions vers le contrat JSON ─────────────────────────

/** Texte ou null (chaîne vide → null). */
function api_txt($v): ?string {
    if ($v === null) return null;
    $v = (string)$v;
    return $v === '' ? null : $v;
}

/**
 * Texte brut depuis un texte qui peut contenir du HTML (notifications.message
 * contient par exemple « <strong>GU ABIDJAN</strong> », écrit pour la cloche
 * du web) : balises retirées, entités décodées, espaces normalisés.
 * Le web n'est pas concerné (il continue d'afficher le HTML).
 */
function api_texte_brut($v): string {
    $t = html_entity_decode(strip_tags((string)$v), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    return trim((string)preg_replace('/\s+/u', ' ', $t));
}

/** Entier ou null. */
function api_int_ou_null($v): ?int {
    return ($v === null || $v === '') ? null : (int)round((float)$v);
}

/** Booléen depuis smallint/booléen PostgreSQL. */
function api_bool($v): bool {
    return $v === true || $v === 1 || $v === '1' || $v === 't' || $v === 'true';
}

/** Horodatage « AAAA-MM-JJ HH:MM:SS » (heure du serveur, sans fraction) ou null. */
function api_horodatage($v): ?string {
    if ($v === null || $v === '') return null;
    return substr((string)$v, 0, 19);
}

/** Date « AAAA-MM-JJ » ou null. */
function api_jour($v): ?string {
    if ($v === null || $v === '') return null;
    return substr((string)$v, 0, 10);
}
