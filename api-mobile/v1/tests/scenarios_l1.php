<?php
PHP_SAPI === 'cli' || exit;
// ============================================================
//  api-mobile/v1/tests/scenarios_l1.php — Scénarios du lot L1 (lectures)
// ============================================================
//  À lancer DANS le conteneur app de l'environnement Docker local, jamais
//  contre Neon ni la production :
//
//    docker compose exec -T -e API_TEST_PASSWORD=<mot de passe des comptes
//        de test> app php api-mobile/v1/tests/scenarios_l1.php \
//        [URL API active] [URL du web]
//
//  Défauts : http://127.0.0.1:8081/api-mobile/v1/index.php et
//  http://127.0.0.1:8080. Si l'API tourne sur la machine hôte, passer
//  http://host.docker.internal:8081/api-mobile/v1/index.php.
//  Contenu :
//   1. matrice 9 profils × routes : code attendu calculé depuis la table
//      permissions (admin/superadmin : tout) + règle de site ;
//   2. routeur et paramètres (404, 405, 400, 401, 415) ;
//   3. comparaisons web/API (session cookie sur le web) : stock bobines,
//      PMMA, rivets, détail d'un point, notifications non lues,
//      corrections en attente, message de blocage ;
//   4. lecture des notifications par utilisateur ;
//   5. blocage : cas préparés en base locale, puis état remis à l'identique.
//   6. commandes : périmètre du rôle (livreur, magasinier, coordinateur,
//      gestionnaire de stock) sur des commandes créées par le test, et
//      comparaison des numéros avec la page web pages/commandes.php ;
//   7. notifications : titre et message renvoyés en texte brut.
//  Aucun mot de passe dans ce fichier. Toutes les lignes créées sont supprimées.

$BASE = $argv[1] ?? 'http://127.0.0.1:8081/api-mobile/v1/index.php';
$WEB  = rtrim($argv[2] ?? 'http://127.0.0.1:8080', '/');
$PWD  = (string)getenv('API_TEST_PASSWORD');
if ($PWD === '') { fwrite(STDERR, "API_TEST_PASSWORD manquant.\n"); exit(2); }

require dirname(__DIR__, 3) . '/includes/db.php';
if (DB_SSLMODE === 'require' || stripos(DB_HOST, 'neon') !== false) {
    fwrite(STDERR, "Refus : la base visée n'est pas la base Docker locale.\n");
    exit(2);
}

$ok = 0; $ko = 0; $reprises = 0;
function verifier(bool $cond, string $libelle, string $detail = ''): void {
    global $ok, $ko;
    if ($cond) { $ok++; echo "  [OK]    $libelle\n"; }
    else { $ko++; echo "  [ECHEC] $libelle" . ($detail !== '' ? " — $detail" : '') . "\n"; }
}
function titre(string $t): void { echo "\n== $t\n"; }

/** Requête HTTP sans curl. Renvoie [code, en-têtes (minuscules), corps, json]. */
function appel(string $methode, string $url, ?string $jeton = null, ?string $brut = null,
               ?string $type = null, array $entetes_sup = []): array {
    $entetes = array_merge(['Accept: application/json'], $entetes_sup);
    if ($jeton !== null) $entetes[] = 'Authorization: Bearer ' . $jeton;
    if ($brut !== null && $type !== null) $entetes[] = 'Content-Type: ' . $type;
    $ctx = stream_context_create(['http' => [
        'method' => $methode, 'header' => implode("\r\n", $entetes),
        'content' => $brut ?? '', 'ignore_errors' => true, 'timeout' => 30,
    ]]);
    // Échec de transport (aucune réponse HTTP, code 0 : serveur php -S de
    // l'hôte momentanément injoignable) : une seule nouvelle tentative,
    // comptée et affichée au bilan. Jamais de nouvelle tentative sur une
    // réponse HTTP, quelle qu'elle soit.
    global $reprises;
    for ($essai = 0; $essai < 2; $essai++) {
        $http_response_header = [];
        $rep = @file_get_contents($url, false, $ctx);
        if (($http_response_header ?? []) !== []) break;
        if ($essai === 0) { $reprises++; usleep(300000); }
    }
    $lignes = $http_response_header ?? [];
    $code = 0; $h = [];
    foreach ($lignes as $l) {
        if (preg_match('#^HTTP/\S+\s+(\d{3})#', $l, $m)) { $code = (int)$m[1]; $h = []; continue; }
        $p = strpos($l, ':');
        if ($p !== false) $h[strtolower(trim(substr($l, 0, $p)))][] = trim(substr($l, $p + 1));
    }
    $rep = $rep === false ? '' : $rep;
    return [$code, $h, $rep, json_decode($rep, true)];
}
function api_get(string $route, string $jeton): array { global $BASE; return appel('GET', "$BASE$route", $jeton); }
function api_post(string $route, string $jeton): array { global $BASE; return appel('POST', "$BASE$route", $jeton); }
function code_erreur(?array $j): string { return (string)($j['error']['code'] ?? ''); }

function connexion_api(string $email): ?string {
    global $BASE, $PWD;
    [$c, , , $j] = appel('POST', "$BASE/auth/login", null, json_encode([
        'email' => $email, 'password' => $PWD, 'device_id' => 'test-l1', 'device_label' => 'Scénarios L1',
    ]), 'application/json');
    return $c === 200 ? (string)$j['access_token'] : null;
}
function deconnexion_api(string $jeton): void { api_post('/auth/logout', $jeton); }

/** Session web (cookie) : renvoie l'en-tête Cookie, ou null. */
function connexion_web(string $email): ?string {
    global $WEB, $PWD;
    [, $h] = appel('GET', "$WEB/login.php");
    $cookie = null;
    foreach ($h['set-cookie'] ?? [] as $sc) if (preg_match('/^(PHPSESSID=[^;]+)/', $sc, $m)) $cookie = $m[1];
    if ($cookie === null) return null;
    [, $h2, , $j] = appel('POST', "$WEB/login.php", null,
        http_build_query(['email' => $email, 'password' => $PWD]), 'application/x-www-form-urlencoded',
        ['Cookie: ' . $cookie, 'X-Requested-With: XMLHttpRequest']);
    foreach ($h2['set-cookie'] ?? [] as $sc) if (preg_match('/^(PHPSESSID=[^;]+)/', $sc, $m)) $cookie = $m[1];
    return !empty($j['success']) ? $cookie : null;
}
/** Action AJAX du web (POST) en session cookie : renvoie le JSON décodé. */
function web_ajax(string $cookie, string $page, array $donnees): ?array {
    global $WEB;
    [, , , $j] = appel('POST', "$WEB/$page", null, http_build_query($donnees), 'application/x-www-form-urlencoded',
        ['Cookie: ' . $cookie, 'X-Requested-With: XMLHttpRequest']);
    return $j;
}

// ── Profils ─────────────────────────────────────────────────
$EMAILS = ['super.dev@local.test', 'coord.dev@local.test', 'gsb.dev@local.test', 'superv.dev@local.test',
           'gestop.dev@local.test', 'lecteur.dev@local.test', 'achat@emu-ci.test', 'gestock@emu-ci.test',
           'livreur@emu-ci.test', 'magasinier@emu-ci.test'];
$profils = [];
foreach ($EMAILS as $e) {
    $u = db_fetch_one("SELECT u.id, u.site_id, r.slug FROM users u JOIN roles r ON r.id=u.role_id
                        WHERE u.email=? AND u.actif=1", [$e]);
    if ($u) $profils[$e] = ['id' => (int)$u['id'], 'site_id' => (int)($u['site_id'] ?? 0), 'role' => $u['slug']];
}
$COORD = 'coord.dev@local.test';
$SITE  = $profils[$COORD]['site_id'];
$AUTRE = (int)db_fetch_value("SELECT id FROM sites WHERE actif=1 AND id<>? ORDER BY id LIMIT 1", [$SITE]);
$INCONNU = (int)db_fetch_value("SELECT COALESCE(MAX(id),0)+1000 FROM sites");

/** Oracle indépendant de l'API : droit lu dans la table permissions. */
function droit_table(string $role, string $module): bool {
    if (in_array($role, ['admin', 'superadmin'], true)) return true;
    return (int)db_fetch_value(
        "SELECT COALESCE(MAX(p.can_read),0) FROM permissions p JOIN roles r ON r.id=p.role_id
          WHERE r.slug=? AND p.module=?", [$role, $module]) === 1;
}

/**
 * Oracle indépendant de l'API pour /sites/{id}/reajustements : garde de
 * pages/validation_stock_matin.php:25-31 recalculée depuis les tables
 * (permissions.can_create, support_it_roles, rôle), sans can_read.
 */
function acces_reajust_table(array $p): bool {
    if (in_array($p['role'], ['admin', 'superadmin'], true)) return true;
    if ($p['role'] === 'coordinateur_site') return true;
    if ((int)db_fetch_value(
        "SELECT COALESCE(MAX(p.can_create),0) FROM permissions p JOIN roles r ON r.id=p.role_id
          WHERE r.slug=? AND p.module='validation_stock'", [$p['role']]) === 1) return true;
    return $p['role'] === 'support_it' && (int)db_fetch_value(
        "SELECT COUNT(*) FROM support_it_roles WHERE user_id=? AND actif=1 AND sous_role='gestionnaire_bobines'",
        [$p['id']]) > 0;
}

titre('Connexion des profils (API)');
$jetons = [];
foreach ($profils as $e => $p) {
    $j = connexion_api($e);
    verifier($j !== null, "connexion $e ({$p['role']})");
    if ($j !== null) $jetons[$e] = $j;
}

// ── 1. Matrice profils × routes ─────────────────────────────
$ROUTES_SITE = [
    'bobines' => 'operations', 'pmma' => 'operations', 'rivets' => 'operations', 'points' => 'operations',
    'blocage' => 'operations', 'corrections' => 'operations', 'reajustements' => null,
    'receptions' => 'receptions', 'commandes' => 'commandes',
];
$pt_site  = (int)db_fetch_value("SELECT id FROM op_points_journaliers WHERE site_id=? AND statut<>'brouillon' ORDER BY id LIMIT 1", [$SITE]);
$pt_autre = (int)db_fetch_value("SELECT id FROM op_points_journaliers WHERE site_id=? AND statut<>'brouillon' ORDER BY id LIMIT 1", [$AUTRE]);
$pt_brouillon = (int)db_fetch_value("SELECT id FROM op_points_journaliers WHERE site_id=? AND statut='brouillon' ORDER BY id LIMIT 1", [$SITE]);

titre("Matrice des droits (site du coordinateur = $SITE, autre site = $AUTRE, site inconnu = $INCONNU)");
$inattendus = 0;
foreach ($jetons as $e => $jeton) {
    $p = $profils[$e];
    $coord = $p['role'] === 'coordinateur_site';
    $res = [];
    foreach ($ROUTES_SITE as $r => $module) {
        foreach ([$SITE, $AUTRE, $INCONNU] as $sid) {
            $droit = $module === null ? acces_reajust_table($p) : droit_table($p['role'], $module);
            if (!$droit) $att = [403, 'forbidden'];
            elseif ($r === 'blocage' && !$coord) $att = [403, 'forbidden'];
            elseif ($sid === $INCONNU) $att = [404, 'site_not_found'];
            elseif ($coord && $sid !== $p['site_id']) $att = [403, 'site_forbidden'];
            else $att = [200, ''];
            [$c, , , $j] = api_get("/sites/$sid/$r", $jeton);
            $bon = $c === $att[0] && ($att[1] === '' ? is_array($j) : code_erreur($j) === $att[1]);
            if ($bon && $c === 200 && $r !== 'rivets' && $r !== 'blocage') $bon = isset($j['items']) && is_array($j['items']);
            if (!$bon) { $inattendus++; $res[] = "$r/$sid: obtenu $c " . code_erreur($j) . ", attendu {$att[0]} {$att[1]}"; }
        }
    }
    // Points par identifiant
    $droit_op = droit_table($p['role'], 'operations');
    foreach ([[$pt_site, $SITE, false], [$pt_autre, $AUTRE, false], [$pt_brouillon, $SITE, true]] as [$pid, $sid, $brouillon]) {
        if (!$pid) continue;
        if (!$droit_op) $att = 403;
        elseif ($brouillon && !$coord) $att = 404;
        elseif ($coord && $sid !== $p['site_id']) $att = 404;   // autre site : introuvable
        else $att = 200;
        [$c] = api_get("/points/$pid", $jeton);
        if ($c !== $att) { $inattendus++; $res[] = "points/$pid: obtenu $c, attendu $att"; }
    }
    [$c] = api_get('/notifications', $jeton);
    if ($c !== 200) { $inattendus++; $res[] = "notifications: obtenu $c"; }
    verifier($res === [], "{$p['role']} ($e) : codes conformes", implode(' ; ', $res));
}
verifier($inattendus === 0, 'aucun code inattendu (aucun 403 inattendu)', "$inattendus écart(s)");

// Réajustements : attendus explicites (règle web, indépendante de can_read)
titre('Réajustements : garde de la page web');
foreach ([['lecteur.dev@local.test', $SITE, 403, 'forbidden'], ['gestop.dev@local.test', $SITE, 403, 'forbidden'],
          ['coord.dev@local.test', $SITE, 200, ''], ['coord.dev@local.test', $AUTRE, 403, 'site_forbidden'],
          ['gsb.dev@local.test', $SITE, 200, ''], ['gsb.dev@local.test', $AUTRE, 200, '']] as [$e, $sid, $cc, $code]) {
    if (!isset($jetons[$e])) { verifier(false, "reajustements $e : profil connecté", 'profil absent'); continue; }
    [$c, , , $j] = api_get("/sites/$sid/reajustements", $jetons[$e]);
    $lu = droit_table($profils[$e]['role'], 'validation_stock') ? 'can_read=1' : 'can_read=0';
    verifier($c === $cc && ($code === '' ? isset($j['items']) : code_erreur($j) === $code),
        "reajustements {$profils[$e]['role']} site $sid → $cc $code ($lu)", "obtenu $c " . code_erreur($j));
}
if ($pt_autre && isset($jetons[$COORD])) {
    [$c, , , $j] = api_get("/points/$pt_autre", $jetons[$COORD]);
    verifier($c === 404 && code_erreur($j) === 'not_found', "coordinateur, point $pt_autre d'un autre site → 404 not_found", "obtenu $c " . code_erreur($j));
}

// ── 2. Routeur et paramètres ────────────────────────────────
titre('Routeur et paramètres');
$JS = $jetons['super.dev@local.test'];
foreach (['/sites/0/bobines', '/sites/abc/bobines', '/sites/99999999999/bobines', '/sites/1/bobinesx',
          '/points/0', '/notifications/0/lue'] as $r) {
    [$c, , , $j] = $r === '/notifications/0/lue' ? api_post($r, $JS) : api_get($r, $JS);
    verifier($c === 404 && code_erreur($j) === 'not_found', "$r → 404 not_found", "obtenu $c");
}
[$c, $h] = appel('POST', "$BASE/sites/$SITE/bobines", $JS, '{}', 'application/json');
verifier($c === 405 && ($h['allow'][0] ?? '') === 'GET', 'POST /sites/{id}/bobines → 405 Allow: GET', "obtenu $c");
[$c, $h] = api_get('/notifications/tout-lu', $JS);
verifier($c === 405 && ($h['allow'][0] ?? '') === 'POST', 'GET /notifications/tout-lu → 405 Allow: POST', "obtenu $c");
[$c, , , $j] = appel('GET', "$BASE/sites/$SITE/bobines");
verifier($c === 401 && code_erreur($j) === 'token_missing', 'sans jeton → 401 token_missing', "obtenu $c");
foreach (["/sites/$SITE/points?date=2026-13-01", "/sites/$SITE/points?mois=2026-1",
          "/sites/$SITE/points?date=2026-12-01&mois=2026-12", "/sites/$SITE/corrections?statut=inconnu",
          "/sites/$SITE/commandes?statut=livree_site,xx", "/notifications?non_lues=2",
          "/sites/$SITE/points?date[]=1"] as $r) {
    [$c, , , $j] = api_get($r, $JS);
    verifier($c === 400 && code_erreur($j) === 'invalid_request', "$r → 400 invalid_request", "obtenu $c");
}
[$c, , , $j] = appel('POST', "$BASE/notifications/tout-lu", $JS, 'x', 'text/plain');
verifier($c === 415, 'POST /notifications/tout-lu avec corps non JSON → 415', "obtenu $c");
[$c] = api_get("/sites/$SITE/points?mois=" . substr((string)db_fetch_value("SELECT MAX(date_point) FROM op_points_journaliers WHERE site_id=?", [$SITE]) ?: date('Y-m'), 0, 7), $JS);
verifier($c === 200, 'points?mois= valide → 200');

// Filtre mois / date / défaut 31 jours, tri et brouillons
$JC = $jetons[$COORD];
$mois_ref = substr((string)db_fetch_value("SELECT MAX(date_point) FROM op_points_journaliers WHERE site_id=?", [$SITE]), 0, 7);
if ($mois_ref !== '') {
    [, , , $jc] = api_get("/sites/$SITE/points?mois=$mois_ref", $JC);
    [, , , $js] = api_get("/sites/$SITE/points?mois=$mois_ref", $JS);
    $n_tous = (int)db_fetch_value("SELECT COUNT(*) FROM op_points_journaliers WHERE site_id=? AND to_char(date_point,'YYYY-MM')=?", [$SITE, $mois_ref]);
    $n_sans = (int)db_fetch_value("SELECT COUNT(*) FROM op_points_journaliers WHERE site_id=? AND to_char(date_point,'YYYY-MM')=? AND statut<>'brouillon'", [$SITE, $mois_ref]);
    verifier(count($jc['items'] ?? []) === $n_tous, "mois $mois_ref : coordinateur voit $n_tous point(s) (brouillons compris)", 'obtenu ' . count($jc['items'] ?? []));
    verifier(count($js['items'] ?? []) === $n_sans, "mois $mois_ref : superadmin voit $n_sans point(s) (sans brouillon)", 'obtenu ' . count($js['items'] ?? []));
    $cles = array_map(fn($p) => $p['date_point'] . '|' . $p['type_point'], $jc['items'] ?? []);
    $tri = $cles; usort($tri, fn($a, $b) => strcmp($b, $a));
    verifier($cles === $tri, 'tri date_point DESC, type_point DESC');
}
$n31 = (int)db_fetch_value("SELECT COUNT(*) FROM op_points_journaliers WHERE site_id=? AND date_point BETWEEN CURRENT_DATE - 30 AND CURRENT_DATE", [$SITE]);
[, , , $j] = api_get("/sites/$SITE/points", $JC);
verifier(count($j['items'] ?? []) === $n31, "sans paramètre : 31 derniers jours ($n31 point(s))", 'obtenu ' . count($j['items'] ?? []));

// ── 3. Comparaisons web / API (stock, détail de point, notifications) ──
titre('Comparaisons web/API');
$cw_super = connexion_web('super.dev@local.test');
$cw_coord = connexion_web($COORD);
verifier($cw_super !== null && $cw_coord !== null, 'connexion web (session cookie) superadmin et coordinateur');
$PJ = 'pages/operations/point_journalier.php';
foreach ([[$cw_coord, $JC, 'coordinateur'], [$cw_super, $JS, 'superadmin']] as [$cw, $jt, $lib]) {
    if ($cw === null) continue;
    $w = web_ajax($cw, $PJ, ['action' => 'get_bobines_site', 'site_id' => $SITE, 'point_id' => 0]);
    [, , , $a] = api_get("/sites/$SITE/bobines", $jt);
    $wl = array_map(fn($b) => [(int)$b['id'], (int)$b['films_restants'], (int)$b['stock_systeme'], (string)$b['numero']], $w['data'] ?? []);
    $al = array_map(fn($b) => [$b['id'], $b['films_restants'], $b['stock_systeme'], $b['numero']], $a['items'] ?? []);
    verifier(!empty($w['success']) && $wl === $al, "bobines ($lib) : web = API (" . count($al) . ' bobine(s))');
    $w = web_ajax($cw, $PJ, ['action' => 'get_stock_pmma', 'site_id' => $SITE]);
    [, , , $a] = api_get("/sites/$SITE/pmma", $jt);
    $wl = array_map(fn($r) => [(string)$r['type_pmma'], (int)$r['quantite']], $w['data'] ?? []);
    $al = array_map(fn($r) => [$r['type_pmma'], $r['quantite']], $a['items'] ?? []);
    verifier(!empty($w['success']) && $wl === $al, "PMMA ($lib) : web = API");
    $w = web_ajax($cw, $PJ, ['action' => 'get_stock_rivets', 'site_id' => $SITE]);
    [, , , $a] = api_get("/sites/$SITE/rivets", $jt);
    verifier(($w['data'] ?? null) == $a, "rivets ($lib) : web = API", json_encode($w['data'] ?? null) . ' / ' . json_encode($a));
}
$pt_films = (int)db_fetch_value(
    "SELECT p.id FROM op_points_journaliers p JOIN op_films_utilises fu ON fu.point_id=p.id
      WHERE p.site_id=? AND p.statut<>'brouillon' GROUP BY p.id ORDER BY COUNT(*) DESC, p.id LIMIT 1", [$SITE]);
if ($pt_films && $cw_coord) {
    $wd = web_ajax($cw_coord, $PJ, ['action' => 'get_point_detail', 'point_id' => $pt_films]);
    $wl = web_ajax($cw_coord, $PJ, ['action' => 'load_point', 'point_id' => $pt_films]);
    [, , , $a] = api_get("/points/$pt_films", $JC);
    $f_w = array_map(fn($f) => [(int)$f['bobine_id'], (string)$f['bobine_num'], (int)$f['films_utilises'], (int)$f['films_endommages']], $wd['data']['films'] ?? []);
    $f_a = array_map(fn($f) => [$f['bobine_id'], $f['bobine_numero'], $f['films_utilises'], $f['films_endommages']], $a['films'] ?? []);
    sort($f_w); sort($f_a);
    verifier($f_w !== [] && $f_w === $f_a, "point $pt_films : films web = API (" . count($f_a) . ')');
    $p_w = array_map(fn($r) => [(string)$r['type_pmma'], (int)$r['utilises'], (int)$r['endommages']], $wd['data']['pmma'] ?? []);
    $p_a = array_map(fn($r) => [$r['type_pmma'], $r['utilises'], $r['endommages']], $a['pmma'] ?? []);
    verifier($p_w === $p_a, "point $pt_films : PMMA web = API (" . count($p_a) . ')');
    $pw = $wl['data']['point'] ?? [];
    $champs = ['nb_vp', 'nb_camion', 'nb_semi', 'nb_moto', 'rivets_gonflables', 'rivets_eclates', 'non_poses_concessionnaires', 'non_poses_usagers'];
    $diff = array_filter($champs, fn($k) => (int)($pw[$k] ?? 0) !== ($a[$k] ?? null));
    verifier($pw !== [] && $diff === [] && $pw['statut'] === $a['statut'] && $pw['date_point'] === $a['date_point'],
        "point $pt_films : en-tête web (load_point) = API", implode(',', $diff));
    verifier(count($wl['data']['point']['endommagements'] ?? []) === count($a['endommagements'] ?? []),
        "point $pt_films : endommagements web = API");
}

// Notifications non lues : web (api/notifications.php?action=get, 20 dernières) vs API
$GSB = 'gsb.dev@local.test';
$uid_gsb = $profils[$GSB]['id'];
$deja_lues_api = (int)db_fetch_value("SELECT COUNT(*) FROM api_notifications_lues WHERE user_id=?", [$uid_gsb]);
$cw_gsb = connexion_web($GSB);
if ($cw_gsb && $deja_lues_api === 0) {
    // Deux non lues garanties (diffusée + personnelle), supprimées juste après.
    db_query("INSERT INTO notifications (user_id, type, titre, message, lien) VALUES (NULL,'info','Test API L1 cmp','cmp',''), (?,'info','Test API L1 cmp','cmp','')", [$uid_gsb]);
    [, , , $w] = appel('GET', "$WEB/api/notifications.php?action=get", null, null, null, ['Cookie: ' . $cw_gsb]);
    [, , , $a] = api_get('/notifications?non_lues=1', $jetons[$GSB]);
    $ids_w = array_map(fn($n) => (int)$n['id'], $w['data']['data'] ?? []);
    $ids_a = array_slice(array_map(fn($n) => $n['id'], $a['items'] ?? []), 0, 20);
    sort($ids_w); sort($ids_a);
    verifier(!empty($w['success']) && $ids_w === $ids_a, 'notifications non lues : web = API (' . count($ids_w) . ' sur 20 max)');
    db_query("DELETE FROM notifications WHERE titre='Test API L1 cmp'");
} else {
    verifier(false, 'notifications non lues : comparaison web possible', 'session web impossible ou lectures API déjà présentes');
}

// ── 4. Lecture des notifications par utilisateur ────────────
titre('Notifications : lecture par utilisateur');
$LECT = 'lecteur.dev@local.test';
$uid_lect = $profils[$LECT]['id'];
$perso_avant = array_map('intval', array_column(db_fetch_all(
    "SELECT id FROM notifications WHERE user_id=? AND COALESCE(lu,0)=0", [$uid_gsb]), 'id'));
$perso_lect_avant = array_map('intval', array_column(db_fetch_all(
    "SELECT id FROM notifications WHERE user_id=? AND COALESCE(lu,0)=0", [$uid_lect]), 'id'));
// Couples (utilisateur, notification) déjà présents : le nettoyage ne supprime que les autres.
$couples = fn() => array_map(fn($r) => $r['user_id'] . ':' . $r['notification_id'], db_fetch_all(
    "SELECT user_id, notification_id FROM api_notifications_lues WHERE user_id IN (?, ?) ORDER BY 1, 2", [$uid_gsb, $uid_lect]));
$couples_avant = $couples();
$crees = [];
try {
    db_query("INSERT INTO notifications (user_id, type, titre, message, lien) VALUES (NULL,'info','Test API L1 diffusée','diffusée','')");
    $n_diff = (int)db_fetch_value("SELECT MAX(id) FROM notifications WHERE titre='Test API L1 diffusée'"); $crees[] = $n_diff;
    db_query("INSERT INTO notifications (user_id, type, titre, message, lien) VALUES (?,'info','Test API L1 perso','perso','')", [$uid_gsb]);
    $n_perso = (int)db_fetch_value("SELECT MAX(id) FROM notifications WHERE titre='Test API L1 perso'"); $crees[] = $n_perso;
    db_query("INSERT INTO notifications (user_id, type, titre, message, lien) VALUES (?,'info','Test API L1 autre','autre','')", [$uid_lect]);
    $n_autre = (int)db_fetch_value("SELECT MAX(id) FROM notifications WHERE titre='Test API L1 autre'"); $crees[] = $n_autre;

    $etat = function (string $email, int $nid) use (&$jetons): ?bool {
        [, , , $j] = api_get('/notifications', $jetons[$email]);
        foreach ($j['items'] ?? [] as $n) if ($n['id'] === $nid) return $n['lu'];
        return null;
    };
    verifier($etat($GSB, $n_diff) === false && $etat($LECT, $n_diff) === false, 'diffusée visible et non lue pour gsb et lecteur');
    verifier($etat($LECT, $n_perso) === null, 'notification personnelle de gsb invisible pour lecteur');
    [$c] = api_post("/notifications/$n_autre/lue", $jetons[$GSB]);
    verifier($c === 404, 'marquer lue la notification d\'un autre → 404', "obtenu $c");
    [$c, $h, $corps] = api_post("/notifications/$n_diff/lue", $jetons[$GSB]);
    verifier($c === 204 && $corps === '', 'POST /notifications/{diffusée}/lue (corps vide) → 204', "obtenu $c");
    verifier((int)db_fetch_value("SELECT COALESCE(lu,0) FROM notifications WHERE id=?", [$n_diff]) === 0, 'diffusée : notifications.lu inchangé (0)');
    verifier($etat($GSB, $n_diff) === true && $etat($LECT, $n_diff) === false, 'diffusée lue pour gsb seulement (lecteur : non lue)');
    [$c] = api_post("/notifications/$n_diff/lue", $jetons[$GSB]);
    verifier($c === 204, 'marquer deux fois → 204 (idempotent)');
    [, , , $nl] = api_get('/notifications?non_lues=1', $jetons[$GSB]);
    verifier(!in_array($n_diff, array_column($nl['items'] ?? [], 'id'), true), 'non_lues=1 exclut la diffusée lue');
    [$c] = appel('POST', "$BASE/notifications/$n_perso/lue", $jetons[$GSB], '{}', 'application/json');
    verifier($c === 204 && (int)db_fetch_value("SELECT lu FROM notifications WHERE id=?", [$n_perso]) === 1,
        'personnelle (corps JSON {}) : notifications.lu = 1 (notif_mark_read)');
    db_query("UPDATE notifications SET lu=0 WHERE id=?", [$n_perso]);
    [$c] = api_post('/notifications/tout-lu', $jetons[$LECT]);
    verifier($c === 204, 'tout-lu (lecteur) → 204');
    verifier($etat($LECT, $n_diff) === true && $etat($LECT, $n_autre) === true, 'tout-lu : diffusée et personnelle lues pour lecteur');
    verifier((int)db_fetch_value("SELECT COALESCE(lu,0) FROM notifications WHERE id=?", [$n_diff]) === 0, 'tout-lu : diffusée toujours lu=0 en base');
    verifier($etat($GSB, $n_perso) === false, 'tout-lu du lecteur sans effet sur gsb');
    // Borne : diffusées marquées = celles de la liste GET /notifications (50 dernières) uniquement
    [, , , $liste] = api_get('/notifications', $jetons[$LECT]);
    $ids_liste = array_map(fn($n) => $n['id'], $liste['items'] ?? []);
    $ids_marques = array_map('intval', array_column(db_fetch_all(
        "SELECT notification_id FROM api_notifications_lues WHERE user_id=?", [$uid_lect]), 'notification_id'));
    $hors_liste = array_diff($ids_marques, $ids_liste);
    $diff_hors = (int)db_fetch_value("SELECT COUNT(*) FROM notifications WHERE user_id IS NULL AND COALESCE(lu,0)=0"
        . ($ids_liste ? " AND id NOT IN (" . implode(',', array_map('intval', $ids_liste)) . ")" : ""));
    verifier(count($ids_marques) <= 50 && $hors_liste === [],
        'tout-lu : lectures API du lecteur limitées à la liste (' . count($ids_marques) . ' ≤ 50 ; diffusées non lues hors liste en base : ' . $diff_hors . ')',
        'hors liste : ' . implode(',', $hors_liste));
    // Borne exercée : 55 diffusées récentes → seules les 50 de la liste sont marquées.
    $borne = [];
    for ($i = 0; $i < 55; $i++) {
        db_query("INSERT INTO notifications (user_id, type, titre, message, lien) VALUES (NULL,'info','Test API L1 borne','borne','')");
        $borne[] = $crees[] = (int)db_fetch_value("SELECT MAX(id) FROM notifications WHERE titre='Test API L1 borne'");
    }
    [$c] = api_post('/notifications/tout-lu', $jetons[$LECT]);
    [, , , $liste] = api_get('/notifications', $jetons[$LECT]);
    $ids_liste = array_map(fn($n) => $n['id'], $liste['items'] ?? []);
    $marques = array_map('intval', array_column(db_fetch_all(
        "SELECT notification_id FROM api_notifications_lues WHERE user_id=? AND notification_id IN ("
        . implode(',', $borne) . ")", [$uid_lect]), 'notification_id'));
    sort($marques);
    $attendus = array_values(array_intersect($borne, $ids_liste)); sort($attendus);
    verifier($c === 204 && count($attendus) === 50 && $marques === $attendus,
        'tout-lu borné : 55 diffusées créées, ' . count($marques) . ' marquées = les 50 de la liste',
        'marquées ' . count($marques) . ', attendues ' . count($attendus));
} finally {
    if ($crees) db_query("DELETE FROM notifications WHERE id IN (" . implode(',', array_map('intval', $crees)) . ")");
    // Remise à l'état initial : lectures API créées par ce test, notifications personnelles
    // Couples (utilisateur, notification) créés par ce test uniquement (ceux des
    // notifications créées partent déjà par ON DELETE CASCADE).
    foreach (array_diff($couples(), $couples_avant) as $k) {
        [$u, $n] = array_map('intval', explode(':', $k));
        db_query("DELETE FROM api_notifications_lues WHERE user_id=? AND notification_id=?", [$u, $n]);
    }
    // tout-lu du lecteur a marqué ses notifications personnelles : on les rend non lues.
    if ($perso_lect_avant) db_query("UPDATE notifications SET lu=0 WHERE id IN (" . implode(',', $perso_lect_avant) . ")");
}
verifier($couples() === $couples_avant, 'remise à l\'état : lectures API identiques à l\'avant-test (' . count($couples_avant) . ' couple(s))');
verifier($perso_avant === array_map('intval', array_column(db_fetch_all(
    "SELECT id FROM notifications WHERE user_id=? AND COALESCE(lu,0)=0", [$uid_gsb]), 'id')), 'remise à l\'état : notifications personnelles de gsb inchangées');

// ── 5. Blocage : cas préparés, comparaison avec le web ──────
titre("Blocage du coordinateur (site $SITE)");
$auj = date('Y-m-d');
$D = (string)db_fetch_value("SELECT MAX(date_point) FROM op_points_journaliers WHERE site_id=? AND statut<>'brouillon' AND date_point < ?", [$SITE, $auj]);
$compte = fn() => db_fetch_one(
    "SELECT (SELECT COUNT(*) FROM op_points_journaliers WHERE site_id=?) a, (SELECT COUNT(*) FROM commandes WHERE site_id=?) b,
            (SELECT COUNT(*) FROM corrections_bobines WHERE site_id=?) c, (SELECT COUNT(*) FROM validations_stock_matin WHERE site_id=?) d",
    [$SITE, $SITE, $SITE, $SITE]);
$avant = $compte();
$bob = (int)db_fetch_value("SELECT id FROM op_bobines WHERE site_id=? ORDER BY id LIMIT 1", [$SITE]);
$bob_num = (string)db_fetch_value("SELECT numero FROM op_bobines WHERE id=?", [$bob]);
$pt_ref = (int)db_fetch_value("SELECT id FROM op_points_journaliers WHERE site_id=? AND date_point=? AND statut<>'brouillon' LIMIT 1", [$SITE, $D]);
$vsm_existante = $D !== '' && db_fetch_value("SELECT COUNT(*) FROM validations_stock_matin WHERE site_id=? AND date_validation=?", [$SITE, $D]);
if ($D === '' || $vsm_existante || !$bob || !$pt_ref) {
    verifier(false, 'préparation des cas de blocage', 'données de départ inadaptées (dernier point, validation déjà présente ou bobine absente)');
} else {
    $blocage = function () use ($JC, $SITE, $auj): ?array {
        [, , , $j] = api_get("/sites/$SITE/blocage?date=$auj", $JC);
        return $j['blocage'] ?? null;
    };
    // Message du web : save_point refuse AVANT toute écriture quand un blocage existe.
    $web_msg = function () use ($cw_coord, $PJ, $SITE, $auj): ?string {
        if (!$cw_coord) return null;
        $avant = (int)db_fetch_value("SELECT COUNT(*) FROM op_points_journaliers WHERE site_id=? AND date_point=?", [$SITE, $auj]);
        $j = web_ajax($cw_coord, $PJ, ['action' => 'save_point', 'site_id' => $SITE, 'date_point' => $auj,
                                       'type_point' => 'point_9h', 'films_data' => '[]', 'pmma_data' => '[]']);
        $apres = (int)db_fetch_value("SELECT COUNT(*) FROM op_points_journaliers WHERE site_id=? AND date_point=?", [$SITE, $auj]);
        if ($apres !== $avant) {
            db_query("DELETE FROM op_points_journaliers WHERE site_id=? AND date_point=? AND type_point='point_9h'", [$SITE, $auj]);
            return '__ECRITURE__';
        }
        return isset($j['success']) && $j['success'] === false ? (string)$j['message'] : null;
    };
    $sans_emoji = fn(?string $m) => $m === null ? null : preg_replace('/^[\x{2190}-\x{2BFF}\x{1F000}-\x{1FAFF}\x{FE0F}\s]+/u', '', $m);
    $cas = function (string $libelle, ?string $code_att, ?string $date_att = null) use ($blocage, $web_msg, $sans_emoji) {
        $b = $blocage();
        verifier(($b['code'] ?? null) === $code_att && ($date_att === null || ($b['date_stock'] ?? null) === $date_att),
            "$libelle → " . ($code_att ?? 'aucun blocage'), json_encode($b, JSON_UNESCAPED_UNICODE));
        if ($b !== null) {
            $w = $web_msg();
            verifier($w !== '__ECRITURE__', "$libelle : le web n'a rien écrit");
            verifier($sans_emoji($w) === $b['message'], "$libelle : message API = message web (sans émoji)",
                'web : ' . $w . ' | API : ' . $b['message']);
        }
        return $b;
    };
    $ids = ['pt' => 0, 'cmd' => 0, 'corr' => 0, 'vsm' => 0, 'corr2' => 0];
    try {
        $cas('état de départ', 'ecart_gsb_non_valide', $D);
        db_query("INSERT INTO op_points_journaliers (site_id, date_point, type_point, statut, motif_rejet) VALUES (?, '2020-01-02', 'point_9h', 'rejete', 'Test API L1')", [$SITE]);
        $ids['pt'] = (int)db_fetch_value("SELECT id FROM op_points_journaliers WHERE site_id=? AND date_point='2020-01-02' AND type_point='point_9h'", [$SITE]);
        db_query("INSERT INTO commandes (numero_commande, site_id, statut, livree_at) VALUES (?, ?, 'livree_site', NOW())", ['TAPI-L1-' . bin2hex(random_bytes(4)), $SITE]);
        $ids['cmd'] = (int)db_fetch_value("SELECT MAX(id) FROM commandes WHERE site_id=? AND numero_commande LIKE 'TAPI-L1-%'", [$SITE]);
        db_query("INSERT INTO corrections_bobines (point_id, bobine_id, site_id, date_point, films_original, films_proposes, motif_gsb, gsb_id, statut)
                  VALUES (?, ?, ?, ?, 10, 8, 'Test API L1', ?, 'en_attente')", [$pt_ref, $bob, $SITE, $D, $uid_gsb]);
        $ids['corr'] = (int)db_fetch_value("SELECT MAX(id) FROM corrections_bobines WHERE site_id=? AND motif_gsb='Test API L1'", [$SITE]);
        db_query("INSERT INTO validations_stock_matin (site_id, date_validation, statut, details_ecarts) VALUES (?, ?, 'reajuste', ?)",
            [$SITE, $D, json_encode([['bobine_id' => $bob, 'numero' => $bob_num, 'stock_systeme' => 8, 'films_restants' => 10,
                                      'decision' => 'reajuste', 'commentaire' => 'Test API L1']])]);
        $ids['vsm'] = (int)db_fetch_value("SELECT id FROM validations_stock_matin WHERE site_id=? AND date_validation=?", [$SITE, $D]);

        $cas('point rejeté + commande livrée + correction + réajustement', 'point_a_corriger');
        db_query("DELETE FROM op_points_journaliers WHERE id=?", [$ids['pt']]); $ids['pt'] = 0;
        $b = $cas('commande livrée au site', 'reception_attendue');
        [, , , $lc] = api_get("/sites/$SITE/commandes?statut=livree_site", $JC);
        verifier(in_array($ids['cmd'], array_column($lc['items'] ?? [], 'id'), true), 'commandes?statut=livree_site contient la commande livrée');
        db_query("DELETE FROM commandes WHERE id=?", [$ids['cmd']]); $ids['cmd'] = 0;
        $b = $cas('correction en attente + réajustement (même jour)', 'reajustement_attendu', $D);
        verifier(count($b['autres'] ?? []) === 1 && ($b['autres'][0]['ou'] ?? '') === 'validation', 'autres : le réajustement du stock du matin');
        [, , , $lc] = api_get("/sites/$SITE/corrections?statut=en_attente", $JC);
        $wc = $cw_coord ? web_ajax($cw_coord, $PJ, ['action' => 'get_corrections_coord', 'site_id' => $SITE]) : null;
        $ids_w = array_map(fn($c) => (int)$c['id'], $wc['data'] ?? []); sort($ids_w);
        $ids_a = array_column($lc['items'] ?? [], 'id'); sort($ids_a);
        verifier(in_array($ids['corr'], $ids_a, true) && $ids_w === $ids_a, 'corrections en attente : web (get_corrections_coord) = API');
        db_query("DELETE FROM corrections_bobines WHERE id=?", [$ids['corr']]); $ids['corr'] = 0;
        $cas('réajustement du stock du matin sans réponse', 'reajustement_attendu', $D);
        [, , , $lr] = api_get("/sites/$SITE/reajustements", $JC);
        $r0 = $lr['items'][0] ?? [];
        verifier(($r0['date'] ?? '') === $D && ($r0['statut'] ?? '') === 'reajuste' && count($r0['bobines'] ?? []) === 1
            && ($r0['bobines'][0]['films_original'] ?? null) === 10 && ($r0['bobines'][0]['films_proposes'] ?? null) === 8,
            'reajustements : entrée à traiter (statut reajuste, 1 bobine)', json_encode($r0, JSON_UNESCAPED_UNICODE));
        db_query("INSERT INTO corrections_bobines (point_id, bobine_id, site_id, date_point, films_original, films_proposes, motif_gsb, gsb_id, statut, films_final, reponse_coord)
                  VALUES (?, ?, ?, ?, 10, 8, 'Test API L1', ?, 'coord_repond', 9, 'Réponse test')", [$pt_ref, $bob, $SITE, $D, $uid_gsb]);
        $ids['corr2'] = (int)db_fetch_value("SELECT MAX(id) FROM corrections_bobines WHERE site_id=? AND motif_gsb='Test API L1'", [$SITE]);
        [, , , $lr] = api_get("/sites/$SITE/reajustements", $JC);
        $r0 = $lr['items'][0] ?? [];
        verifier(($r0['statut'] ?? '') === 'coord_repond' && ($r0['bobines'][0]['films_final'] ?? null) === 9
            && ($r0['bobines'][0]['reponse_coord'] ?? null) === 'Réponse test', 'reajustements : réponse envoyée (coord_repond, films_final 9)');
        $cas('réajustement répondu (validation « reajuste »)', null);
        db_query("UPDATE validations_stock_matin SET statut='refuse' WHERE id=?", [$ids['vsm']]);
        $cas('stock refusé par le GSB', 'ecart_gsb_refuse', $D);
        db_query("UPDATE validations_stock_matin SET statut='valide' WHERE id=?", [$ids['vsm']]);
        $cas('stock validé', null);
    } finally {
        if ($ids['pt'])    db_query("DELETE FROM op_points_journaliers WHERE id=?", [$ids['pt']]);
        if ($ids['cmd'])   db_query("DELETE FROM commandes WHERE id=?", [$ids['cmd']]);
        if ($ids['corr'])  db_query("DELETE FROM corrections_bobines WHERE id=?", [$ids['corr']]);
        if ($ids['corr2']) db_query("DELETE FROM corrections_bobines WHERE id=?", [$ids['corr2']]);
        if ($ids['vsm'])   db_query("DELETE FROM validations_stock_matin WHERE id=?", [$ids['vsm']]);
    }
    $cas('après remise à l\'état', 'ecart_gsb_non_valide', $D);
    verifier($compte() == $avant, 'remise à l\'état : points, commandes, corrections, validations du site inchangés');
}

// Blocage : non-coordinateur → 403 ; date invalide → 400
[$c, , , $j] = api_get("/sites/$SITE/blocage", $JS);
verifier($c === 403 && code_erreur($j) === 'forbidden', 'blocage demandé par le superadmin → 403 forbidden');
[$c] = api_get("/sites/$SITE/blocage?date=2026-02-30", $JC);
verifier($c === 400, 'blocage?date=2026-02-30 → 400');

// ── 6. Commandes : périmètre du rôle (cmd_visible du web) ───
//  Oracle indépendant de la table permissions : commandes créées par le test
//  (confiée / non confiée au livreur, liée / non liée à l'entrepôt), puis
//  comparaison avec la page web pages/commandes.php (session cookie).
titre("Commandes : périmètre du rôle (site $SITE)");
$LIV = 'livreur@emu-ci.test'; $MAG = 'magasinier@emu-ci.test'; $GST = 'gestock@emu-ci.test';
$compte_cmd = fn() => db_fetch_one("SELECT (SELECT COUNT(*) FROM commandes) a, (SELECT COUNT(*) FROM commande_lignes) b");
$avant_cmd = $compte_cmd();
$tmp = [];
$cree_cmd = function (?int $livreur, ?int $depot) use ($SITE, &$tmp): array {
    $num = 'TAPI-L1V-' . bin2hex(random_bytes(4));
    db_query("INSERT INTO commandes (numero_commande, site_id, statut, livreur_id) VALUES (?, ?, 'prete_enlevement', ?)", [$num, $SITE, $livreur]);
    $id = (int)db_fetch_value("SELECT id FROM commandes WHERE numero_commande=?", [$num]);
    $tmp[] = $id;
    if ($depot !== null)
        db_query("INSERT INTO commande_lignes (commande_id, type_article, libelle, quantite, statut_ligne, depot_source_id)
                  VALUES (?, 'article', 'Test API L1', 1, 'valide', ?)", [$id, $depot]);
    return [$id, $num];
};
$ids_api = function (string $email) use ($SITE, &$jetons): ?array {
    [$c, , , $j] = api_get("/sites/$SITE/commandes", $jetons[$email]);
    return $c === 200 ? array_column($j['items'] ?? [], 'id') : null;
};
if (!isset($jetons[$LIV], $jetons[$MAG], $jetons[$GST], $profils[$MAG]) || $profils[$MAG]['site_id'] <= 0) {
    verifier(false, 'profils livreur, magasinier (avec entrepôt) et gestionnaire de stock disponibles');
} else {
    $ENTREPOT = $profils[$MAG]['site_id'];
    try {
        [$c_libre]    = $cree_cmd(null, null);
        [$c_confiee]  = $cree_cmd($profils[$LIV]['id'], null);
        [$c_autre_liv] = $cree_cmd($profils[$GST]['id'], null);   // confiée à un autre utilisateur
        [$c_entrepot] = $cree_cmd(null, $ENTREPOT);
        $AUTRE_DEPOT = (int)db_fetch_value("SELECT id FROM sites WHERE id NOT IN (?, ?) ORDER BY id LIMIT 1", [$SITE, $ENTREPOT]);
        [$c_autre_dep] = $cree_cmd(null, $AUTRE_DEPOT);
        $l = $ids_api($LIV);
        verifier($l !== null, 'livreur : GET /sites/{id}/commandes → 200');
        verifier($l !== null && !in_array($c_libre, $l, true), 'livreur : commande sans livreur absente');
        verifier($l !== null && !in_array($c_autre_liv, $l, true), 'livreur : commande confiée à un autre absente');
        verifier($l !== null && in_array($c_confiee, $l, true), 'livreur : commande qui lui est confiée présente');
        $n_hors = $l === null ? -1 : count(array_filter($l, fn($id) =>
            (int)db_fetch_value("SELECT COALESCE(livreur_id,0) FROM commandes WHERE id=?", [$id]) !== $profils[$LIV]['id']));
        verifier($n_hors === 0, 'livreur : aucune commande non confiée dans la réponse', "$n_hors hors périmètre");
        $m = $ids_api($MAG);
        verifier($m !== null && !in_array($c_libre, $m, true), "magasinier : commande sans ligne de l'entrepôt $ENTREPOT absente");
        verifier($m !== null && !in_array($c_autre_dep, $m, true), 'magasinier : commande servie par un autre dépôt absente');
        verifier($m !== null && in_array($c_entrepot, $m, true), "magasinier : commande servie par l'entrepôt présente");
        $g = $ids_api($GST);
        verifier($g !== null && !array_diff([$c_libre, $c_confiee, $c_entrepot], $g), 'gestionnaire de stock : toutes les commandes du site');
        $co = $ids_api($COORD);
        verifier($co !== null && !array_diff([$c_libre, $c_confiee, $c_entrepot], $co), 'coordinateur : toutes les commandes de son site');

        // Web (pages/commandes.php, session cookie) = API, par numéro, pour le site testé.
        // Les numéros du web sont ceux des commandes du site $SITE (site_id) présents dans la page.
        $nums_site = array_column(db_fetch_all("SELECT id, numero_commande FROM commandes WHERE site_id=?", [$SITE]), 'numero_commande', 'id');
        foreach ([$COORD, $LIV, $MAG, $GST] as $e) {
            $cw = connexion_web($e);
            [$cweb, , $html] = $cw ? appel('GET', "$WEB/pages/commandes.php?site=$SITE&statut=", null, null, null, ['Cookie: ' . $cw]) : [0, [], ''];
            $web = [];
            foreach ($nums_site as $id => $num) if (strpos($html, (string)$num) !== false) $web[] = (string)$num;
            $api = array_map(fn($id) => (string)($nums_site[$id] ?? "?$id"), $ids_api($e) ?? []);
            sort($web); sort($api);
            verifier($cweb === 200 && $web === $api, "{$profils[$e]['role']} : numéros web = API (" . count($api) . ')',
                'web ' . $cweb . ' [' . implode(',', $web) . '] / API [' . implode(',', $api) . ']');
        }
    } finally {
        if ($tmp) {
            $in = implode(',', array_map('intval', $tmp));
            db_query("DELETE FROM commande_lignes WHERE commande_id IN ($in)");
            db_query("DELETE FROM commandes WHERE id IN ($in)");
        }
    }
}
verifier($compte_cmd() == $avant_cmd, 'remise à l\'état : commandes et lignes inchangées (' . json_encode($avant_cmd) . ')');

// ── 7. Notifications : titre et message en texte brut ───────
titre('Notifications : texte brut (sans HTML)');
$nb_notif_avant = (int)db_fetch_value("SELECT COUNT(*) FROM notifications");
try {
    db_query("INSERT INTO notifications (user_id, type, titre, message, lien) VALUES (?, 'info', 'Test API L1 <em>html</em>',
              'Réception : <strong>1 paquet(s)</strong>\n  &amp; l&#039;écart &eacute;', '')", [$uid_gsb]);
    $n_html = (int)db_fetch_value("SELECT MAX(id) FROM notifications WHERE titre LIKE 'Test API L1 <em>%'");
    [, , , $j] = api_get('/notifications', $jetons[$GSB]);
    $n = null;
    foreach ($j['items'] ?? [] as $x) if ($x['id'] === $n_html) $n = $x;
    verifier(($n['titre'] ?? null) === 'Test API L1 html', 'titre sans balise', json_encode($n['titre'] ?? null, JSON_UNESCAPED_UNICODE));
    verifier(($n['message'] ?? null) === "Réception : 1 paquet(s) & l'écart é", 'message : balises retirées, entités décodées, espaces normalisés',
        json_encode($n['message'] ?? null, JSON_UNESCAPED_UNICODE));
    $html_reel = (int)db_fetch_value("SELECT MAX(id) FROM notifications WHERE message LIKE '%<strong>%' AND id<>? AND (user_id IS NULL OR user_id=?)", [$n_html, $uid_gsb]);
    $sans_balise = true;
    foreach ($j['items'] ?? [] as $x) if (preg_match('/<[a-z\/]/i', $x['titre'] . $x['message'])) $sans_balise = false;
    verifier($sans_balise, 'aucune balise HTML dans les 50 notifications renvoyées (dont notification réelle ' . ($html_reel ?: 'absente') . ')');
} finally {
    db_query("DELETE FROM notifications WHERE titre LIKE 'Test API L1 <em>%'");
}
verifier((int)db_fetch_value("SELECT COUNT(*) FROM notifications") === $nb_notif_avant, "remise à l'état : notifications inchangées ($nb_notif_avant)");

// ── Fin : révocation des jetons de test ─────────────────────
foreach ($jetons as $j) deconnexion_api($j);
echo "\nBilan : $ok réussi(s), $ko échec(s) ; nouvelles tentatives après échec de transport : $reprises\n";
exit($ko === 0 ? 0 : 1);
