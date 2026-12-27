<?php
PHP_SAPI === 'cli' || exit;
// ============================================================
//  api-mobile/v1/tests/scenarios_l0.php — Scénarios du lot L0
// ============================================================
//  À lancer DANS le conteneur app de l'environnement Docker local (accès à
//  la base locale pour préparer/vérifier les états), jamais contre Neon ni
//  la production :
//
//    docker compose exec -T -e API_TEST_PASSWORD=<mot de passe des comptes
//        *.dev@local.test> app php api-mobile/v1/tests/scenarios_l0.php \
//        [URL API active] [URL API inactive]
//
//  Défauts : http://127.0.0.1:8081/api-mobile/v1/index.php (serveur lancé
//  avec API_MOBILE_ENABLED=1) et http://127.0.0.1:8080/api-mobile/v1/index.php
//  (serveur principal, sans la variable). Aucun mot de passe dans ce fichier.
//  Les comptes modifiés pendant les essais sont remis dans leur état initial.

$BASE     = $argv[1] ?? 'http://127.0.0.1:8081/api-mobile/v1/index.php';
$BASE_OFF = $argv[2] ?? 'http://127.0.0.1:8080/api-mobile/v1/index.php';
$PWD      = (string)getenv('API_TEST_PASSWORD');
if ($PWD === '') { fwrite(STDERR, "API_TEST_PASSWORD manquant.\n"); exit(2); }

require dirname(__DIR__, 3) . '/includes/db.php';
if (DB_SSLMODE === 'require' || stripos(DB_HOST, 'neon') !== false) {
    fwrite(STDERR, "Refus : la base visée n'est pas la base Docker locale.\n");
    exit(2);
}

$ok = 0; $ko = 0;
function verifier(bool $cond, string $libelle, string $detail = ''): void {
    global $ok, $ko;
    if ($cond) { $ok++; echo "  [OK]    $libelle\n"; }
    else { $ko++; echo "  [ECHEC] $libelle" . ($detail !== '' ? " — $detail" : '') . "\n"; }
}
function titre(string $t): void { echo "\n== $t\n"; }

/** Requête HTTP sans curl. Renvoie [code, en-têtes (minuscules), corps, json]. */
function appel(string $methode, string $url, ?array $corps = null, ?string $jeton = null, ?string $brut = null,
               ?string $type = 'application/json', array $entetes_sup = []): array {
    $entetes = array_merge(['Accept: application/json'], $entetes_sup);
    if ($jeton !== null) $entetes[] = 'Authorization: Bearer ' . $jeton;
    $contenu = $brut;
    if ($corps !== null) $contenu = json_encode($corps);
    if ($contenu !== null && $type !== null) $entetes[] = 'Content-Type: ' . $type;
    $ctx = stream_context_create(['http' => [
        'method' => $methode, 'header' => implode("\r\n", $entetes),
        'content' => $contenu ?? '', 'ignore_errors' => true, 'timeout' => 20,
    ]]);
    $rep = @file_get_contents($url, false, $ctx);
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
function code_erreur(?array $j): string { return (string)($j['error']['code'] ?? ''); }
function format_erreur_ok(?array $j): bool {
    return is_array($j) && isset($j['error']) && count($j) === 1
        && is_string($j['error']['code'] ?? null) && is_string($j['error']['message'] ?? null)
        && $j['error']['message'] !== '';
}
function connexion(string $email, string $mdp, string $appareil = 'test-l0'): array {
    global $BASE;
    return appel('POST', "$BASE/auth/login", [
        'email' => $email, 'password' => $mdp, 'device_id' => $appareil, 'device_label' => 'Scénarios L0',
    ]);
}
function uid(string $email): int { return (int)db_fetch_value("SELECT id FROM users WHERE email=?", [$email]); }
function api_famille_revoquer_test(string $f): void {
    db_query("UPDATE api_tokens SET revoked_at=NOW(), revoke_reason='logout' WHERE famille=? AND revoked_at IS NULL", [$f]);
}
function jeton_aleatoire(): string { return rtrim(strtr(base64_encode(random_bytes(32)), '+/', '-_'), '='); }

$COORD = 'coord.dev@local.test';
$LECT  = 'lecteur.dev@local.test';
$comptes = ['super', 'gsb', 'coord', 'superv', 'lecteur', 'gestop'];

// État initial propre des comptes de test.
db_query("UPDATE users SET failed_login_attempts=0, locked_until=NULL, must_change_password=0, actif=1
           WHERE email LIKE '%.dev@local.test'");
$debut_essai = db_fetch_value("SELECT NOW()");

// ── 3 / 14 : interrupteur, routes inconnues, méthodes, entrées
titre('Interrupteur, 404/405, format d\'erreur (critères 3, 14)');
[$c, $h, , $j] = appel('GET', "$BASE_OFF/me");
verifier($c === 404 && code_erreur($j) === 'not_found' && format_erreur_ok($j), 'API inactive → 404 not_found JSON', "code $c");
verifier(str_starts_with($h['content-type'][0] ?? '', 'application/json; charset=utf-8'), 'Content-Type application/json; charset=utf-8');
[$c, , , $j] = appel('POST', "$BASE_OFF/auth/login", ['email' => $COORD, 'password' => $PWD, 'device_id' => 'x', 'device_label' => 'x']);
verifier($c === 404 && code_erreur($j) === 'not_found', 'API inactive → login aussi 404', "code $c");
[$c, , , $j] = appel('GET', "$BASE/inexistant");
verifier($c === 404 && code_erreur($j) === 'not_found' && format_erreur_ok($j), 'route inconnue → 404 not_found', "code $c");
[$c, $h, , $j] = appel('GET', "$BASE/auth/login");
verifier($c === 405 && code_erreur($j) === 'method_not_allowed' && ($h['allow'][0] ?? '') === 'POST', '405 method_not_allowed + Allow: POST', "code $c");
[$c, , , $j] = appel('POST', "$BASE/auth/login", null, null, '{pas du json');
verifier($c === 400 && code_erreur($j) === 'invalid_request' && format_erreur_ok($j), 'JSON invalide → 400 invalid_request', "code $c");
[$c, , , $j] = appel('POST', "$BASE/auth/login", ['email' => $COORD, 'password' => $PWD]);
verifier($c === 400 && code_erreur($j) === 'invalid_request', 'device_id manquant → 400 invalid_request', "code $c");
[$c, $h, , $j] = appel('GET', $BASE . '?route=/me');
verifier($c === 401 && code_erreur($j) === 'token_missing', 'repli ?route=/me → 401 token_missing', "code $c");
verifier(($h['cache-control'][0] ?? '') === 'no-store', 'Cache-Control: no-store');

// ── Correctif L-5 : Content-Type des POST
titre('Content-Type des POST (415)');
$corps_ok = ['email' => $COORD, 'password' => $PWD . 'faux', 'device_id' => 'x', 'device_label' => 'x'];
[$c, , , $j] = appel('POST', "$BASE/auth/login", $corps_ok, null, null, 'text/plain');
verifier($c === 415 && code_erreur($j) === 'unsupported_media_type' && format_erreur_ok($j), 'text/plain → 415 unsupported_media_type', "code $c");
[$c, , , $j] = appel('POST', "$BASE/auth/login", $corps_ok, null, null, null);
verifier($c === 415 && code_erreur($j) === 'unsupported_media_type', 'corps sans Content-Type → 415', "code $c");
[$c, , , $j] = appel('POST', "$BASE/auth/refresh", ['refresh_token' => jeton_aleatoire()], null, null, 'application/x-www-form-urlencoded');
verifier($c === 415 && code_erreur($j) === 'unsupported_media_type', 'refresh en form-urlencoded → 415', "code $c");
[$c, , , $j] = appel('POST', "$BASE/auth/refresh", ['refresh_token' => jeton_aleatoire()], null, null, 'Application/JSON; charset=UTF-8');
verifier($c === 401 && code_erreur($j) === 'refresh_invalid', 'Application/JSON; charset=UTF-8 accepté (→ 401 refresh_invalid)', "code $c");
db_query("UPDATE users SET failed_login_attempts=0, locked_until=NULL WHERE email=?", [$COORD]);

// ── Correctif H-1 : champs libres écrits dans audit_log
titre('Listes blanches email / device_id / device_label (H-1)');
$max_audit = (int)db_fetch_value("SELECT COALESCE(MAX(id), 0) FROM audit_log");
$echecs_avant = (int)db_fetch_value("SELECT failed_login_attempts FROM users WHERE email=?", [$COORD]);
$cas = [
    'device_label <img src=x onerror=alert(1)>' => ['email' => $COORD, 'password' => $PWD, 'device_id' => 'test-l0', 'device_label' => '<img src=x onerror=alert(1)>'],
    'device_label avec guillemet'               => ['email' => $COORD, 'password' => $PWD, 'device_id' => 'test-l0', 'device_label' => 'Pixel "8"'],
    'device_id <b>x</b>'                        => ['email' => $COORD, 'password' => $PWD, 'device_id' => '<b>x</b>', 'device_label' => 'Pixel 8'],
    'device_id avec espace'                     => ['email' => $COORD, 'password' => $PWD, 'device_id' => 'a b', 'device_label' => 'Pixel 8'],
    'e-mail "<svg/onload=1>"@x.co'              => ['email' => '"<svg/onload=1>"@x.co', 'password' => $PWD, 'device_id' => 'test-l0', 'device_label' => 'Pixel 8'],
    "e-mail avec apostrophe o'neil@x.co"        => ['email' => "o'neil@x.co", 'password' => $PWD, 'device_id' => 'test-l0', 'device_label' => 'Pixel 8'],
    'e-mail avec espace interne'                => ['email' => 'coord .dev@local.test', 'password' => $PWD, 'device_id' => 'test-l0', 'device_label' => 'Pixel 8'],
    'e-mail avec accent grave'                  => ['email' => 'a`b@x.co', 'password' => $PWD, 'device_id' => 'test-l0', 'device_label' => 'Pixel 8'],
];
foreach ($cas as $libelle => $corps) {
    [$c, , $brut, $j] = appel('POST', "$BASE/auth/login", $corps);
    verifier($c === 400 && code_erreur($j) === 'invalid_request' && format_erreur_ok($j)
        && !str_contains($brut, '<img') && !str_contains($brut, '<svg') && !str_contains($brut, '<b>'),
        "$libelle → 400 invalid_request", "code $c");
}
$nouvelles = (int)db_fetch_value("SELECT COUNT(*) FROM audit_log WHERE id > ?", [$max_audit]);
verifier($nouvelles === 0, 'aucune ligne audit_log créée par ces requêtes', "$nouvelles ligne(s)");
verifier((int)db_fetch_value("SELECT failed_login_attempts FROM users WHERE email=?", [$COORD]) === $echecs_avant,
    'auth_login() non appelée (compteur d\'échecs inchangé)');
[$c, , , $j] = appel('POST', "$BASE/auth/login", ['email' => $COORD, 'password' => $PWD,
    'device_id' => '3f2c9a1e-5b7d:4c1a.9e2f_8a6b', 'device_label' => 'Tablette Samsung (Galaxy Tab A8), 10.5" +']);
verifier($c === 400, 'device_label avec " → 400 (pas de guillemet)', "code $c");
[$c, , , $j] = appel('POST', "$BASE/auth/login", ['email' => $COORD, 'password' => $PWD,
    'device_id' => '3f2c9a1e-5b7d:4c1a.9e2f_8a6b', 'device_label' => 'Tablette Samsung (Galaxy Tab A8), 10.5 + Été/Hiver']);
verifier($c === 200, 'device_id / device_label légitimes (accents, ( ) , / + . :) → 200', "code $c");

// ── 4 / 5 / 13 : connexion
titre('Connexion (critères 4, 5, 13)');
[$c, $h, , $j] = connexion($COORD, $PWD);
verifier($c === 200, 'login coordinateur → 200', "code $c");
verifier(!isset($h['set-cookie']), 'aucun Set-Cookie', json_encode($h['set-cookie'] ?? []));
verifier(($j['token_type'] ?? '') === 'Bearer' && ($j['expires_in'] ?? 0) === 900, 'token_type Bearer, expires_in 900');
verifier(is_int($j['refresh_expires_in'] ?? null) && $j['refresh_expires_in'] > 6 * 86400 && $j['refresh_expires_in'] <= 7 * 86400,
    'refresh_expires_in ≈ 7 j', (string)($j['refresh_expires_in'] ?? ''));
$attendus = ['id', 'nom', 'prenom', 'email', 'role_slug', 'site_id', 'site_nom', 'site_operation'];
$cles = array_keys($j['user'] ?? []);
verifier($cles === $attendus, 'user : 8 champs attendus', implode(',', $cles));
echo '        user = ' . json_encode($j['user'] ?? null, JSON_UNESCAPED_UNICODE) . "\n";
$acc = (string)($j['access_token'] ?? ''); $raf = (string)($j['refresh_token'] ?? '');
$fam = db_fetch_value("SELECT famille FROM api_tokens WHERE token_hash=?", [hash('sha256', $acc)]);
$lignes = db_fetch_all("SELECT type, token_hash FROM api_tokens WHERE famille=? ORDER BY id", [$fam]);
verifier(count($lignes) === 2 && $lignes[0]['type'] === 'access' && $lignes[1]['type'] === 'refresh', 'api_tokens : 2 lignes (access + refresh)', (string)count($lignes));
verifier(count(array_filter($lignes, fn($l) => preg_match('/^[0-9a-f]{64}$/', $l['token_hash']))) === 2, 'token_hash = 64 hex');
$clair = (int)db_fetch_value("SELECT COUNT(*) FROM api_tokens t WHERE position(? in t::text) > 0 OR position(? in t::text) > 0", [$acc, $raf]);
verifier($clair === 0, 'aucun jeton en clair dans api_tokens', "$clair ligne(s)");
$aud = (int)db_fetch_value("SELECT COUNT(*) FROM audit_log WHERE user_id=? AND created_at >= ? AND description LIKE ?",
    [uid($COORD), $debut_essai, '[Application mobile] Connexion — appareil Scénarios L0 (test-l0)']);
verifier($aud >= 1, 'audit_log « [Application mobile] Connexion — appareil … »', "$aud");

// ── 8 : jetons absents, inventés, expirés
titre('/me : jeton manquant, inventé, expiré (critère 8)');
[$c, , , $j] = appel('GET', "$BASE/me");
verifier($c === 401 && code_erreur($j) === 'token_missing', 'sans jeton → 401 token_missing', "code $c");
[$c, , , $j] = appel('GET', "$BASE/me", null, jeton_aleatoire());
verifier($c === 401 && code_erreur($j) === 'token_invalid', 'jeton inventé → 401 token_invalid', "code $c");
[$c, , , $j] = appel('GET', "$BASE/me", null, 'abc');
verifier($c === 401 && code_erreur($j) === 'token_invalid', 'jeton mal formé → 401 token_invalid', "code $c");
$exp = jeton_aleatoire();
$u = db_fetch_one("SELECT id, password_hash FROM users WHERE email=?", [$COORD]);
db_query("INSERT INTO api_tokens (user_id, famille, famille_debut, type, token_hash, pwd_fp, device_id, device_label, expires_at)
          VALUES (?, ?, NOW(), 'access', ?, ?, 'test-l0', 'Scénarios L0', NOW() - INTERVAL '1 minute')",
    [$u['id'], 'essai-expire-' . bin2hex(random_bytes(4)), hash('sha256', $exp), hash('sha256', $u['password_hash'])]);
[$c, , , $j] = appel('GET', "$BASE/me", null, $exp);
verifier($c === 401 && code_erreur($j) === 'token_expired', 'jeton expiré → 401 token_expired', "code $c");
[$c, $h, , $j] = appel('GET', "$BASE/me", null, $acc);
verifier($c === 200 && ($j['user']['email'] ?? '') === $COORD && isset($j['droits']), 'jeton valide → 200 user + droits', "code $c");
verifier(!isset($h['set-cookie']), '/me : aucun Set-Cookie');

// ── 9 : droits par rôle
titre('/me : droits = permissions du rôle (critère 9)');
$modules = ['operations', 'commandes', 'commandes_bobines', 'stock_bobines', 'validation_stock'];
foreach ($comptes as $n) {
    $mail = "$n.dev@local.test";
    [$c, , , $j] = connexion($mail, $PWD, "test-l0-$n");
    if ($c !== 200) { verifier(false, "login $n", "code $c"); continue; }
    [$c, , , $me] = appel('GET', "$BASE/me", null, $j['access_token']);
    $r = db_fetch_one("SELECT u.id, u.role_id, r.slug FROM users u JOIN roles r ON r.id=u.role_id WHERE u.email=?", [$mail]);
    $deleg = array_column(db_fetch_all("SELECT module FROM delegations WHERE gestionnaire_id=? AND actif=1", [$r['id']]), 'module');
    $ecarts = [];
    foreach ($modules as $m) {
        $p = db_fetch_one("SELECT can_read, can_create, can_update FROM permissions WHERE role_id=? AND module=?", [$r['role_id'], $m]);
        foreach (['read' => 'can_read', 'create' => 'can_create', 'update' => 'can_update'] as $k => $col) {
            $att = in_array($r['slug'], ['admin', 'superadmin'], true) ? true : (bool)($p[$col] ?? 0);
            if ($r['slug'] === 'gestionnaire_operation' && $k !== 'read' && !in_array($m, $deleg, true)) $att = false;
            $obt = $me['droits'][$m][$k] ?? null;
            if ($obt !== $att) $ecarts[] = "$m.$k attendu " . var_export($att, true) . ' obtenu ' . var_export($obt, true);
        }
    }
    verifier($c === 200 && !$ecarts, "droits $n ({$r['slug']})", implode('; ', $ecarts));
    echo '        ' . json_encode(array_map(fn($d) => implode('', array_map(fn($v) => $v ? '1' : '0', $d)), $me['droits'] ?? [])) . " (read/create/update)\n";
}

// ── 10 : rafraîchissement et réutilisation
titre('Rafraîchissement, rotation, réutilisation (critère 10)');
[$c, , , $j] = appel('POST', "$BASE/auth/refresh", ['refresh_token' => $raf]);
verifier($c === 200 && !empty($j['access_token']) && !empty($j['refresh_token']) && $j['refresh_token'] !== $raf && $j['access_token'] !== $acc,
    'refresh → 200 nouvelle paire', "code $c");
$acc2 = (string)($j['access_token'] ?? ''); $raf2 = (string)($j['refresh_token'] ?? '');
[$c, , , $j] = appel('GET', "$BASE/me", null, $acc2);
verifier($c === 200, 'nouveau jeton d\'accès → /me 200', "code $c");
[$c, , , $j] = appel('GET', "$BASE/me", null, $acc);
verifier($c === 401 && code_erreur($j) === 'token_revoked', 'ancien jeton d\'accès après rotation → token_revoked', "code $c");
[$c, , , $j] = appel('POST', "$BASE/auth/refresh", ['refresh_token' => $raf]);
verifier($c === 401 && code_erreur($j) === 'refresh_reused', 'réutilisation de l\'ancien refresh → 401 refresh_reused', "code $c " . code_erreur($j));
$actifs = (int)db_fetch_value("SELECT COUNT(*) FROM api_tokens WHERE famille=? AND revoked_at IS NULL", [$fam]);
verifier($actifs === 0, 'famille entièrement révoquée', "$actifs jeton(s) encore actif(s)");
[$c, , , $j] = appel('GET', "$BASE/me", null, $acc2);
verifier($c === 401 && code_erreur($j) === 'token_revoked', 'jeton d\'accès de la famille → token_revoked', "code $c");
[$c, , , $j] = appel('POST', "$BASE/auth/refresh", ['refresh_token' => $raf2]);
verifier($c === 401 && code_erreur($j) === 'refresh_invalid', 'refresh le plus récent (famille révoquée) → refresh_invalid', "code $c " . code_erreur($j));
$aud = (int)db_fetch_value("SELECT COUNT(*) FROM audit_log WHERE user_id=? AND created_at >= ? AND description LIKE ?",
    [uid($COORD), $debut_essai, '[Application mobile] Réutilisation%']);
verifier($aud >= 1, 'audit de la réutilisation', "$aud");
[$c, , , $j] = appel('POST', "$BASE/auth/refresh", ['refresh_token' => jeton_aleatoire()]);
verifier($c === 401 && code_erreur($j) === 'refresh_invalid', 'refresh inventé → refresh_invalid', "code $c");
$rexp = jeton_aleatoire();
db_query("INSERT INTO api_tokens (user_id, famille, famille_debut, type, token_hash, pwd_fp, device_id, device_label, expires_at)
          VALUES (?, ?, NOW(), 'refresh', ?, ?, 'test-l0', 'Scénarios L0', NOW() - INTERVAL '1 minute')",
    [$u['id'], 'essai-expire-' . bin2hex(random_bytes(4)), hash('sha256', $rexp), hash('sha256', $u['password_hash'])]);
[$c, , , $j] = appel('POST', "$BASE/auth/refresh", ['refresh_token' => $rexp]);
verifier($c === 401 && code_erreur($j) === 'refresh_expired', 'refresh expiré → refresh_expired', "code $c");
[$c, , , $j] = appel('POST', "$BASE/auth/refresh", ['refresh_token' => $acc2]);
verifier($c === 401 && code_erreur($j) === 'refresh_invalid', 'jeton d\'accès présenté comme refresh → refresh_invalid', "code $c");
// Correctif L-6 : plafond de 30 jours compté depuis famille_debut
[$c, , , $j] = connexion($COORD, $PWD, 'test-l0-l6');
$tr = (string)($j['refresh_token'] ?? '');
$fam6 = (string)db_fetch_value("SELECT famille FROM api_tokens WHERE token_hash=?", [hash('sha256', $tr)]);
db_query("UPDATE api_tokens SET famille_debut = NOW() - INTERVAL '29 days' WHERE famille=?", [$fam6]);
[$c, , , $j] = appel('POST', "$BASE/auth/refresh", ['refresh_token' => $tr]);
$ttl = (int)($j['refresh_expires_in'] ?? -1);
verifier($c === 200 && $ttl > 86000 && $ttl <= 86400, 'famille commencée il y a 29 j → refresh_expires_in ≤ 1 j', "code $c, $ttl s");
$debuts = (int)db_fetch_value("SELECT COUNT(DISTINCT famille_debut) FROM api_tokens WHERE famille=?", [$fam6]);
verifier($debuts === 1, 'famille_debut recopié à la rotation (une seule valeur dans la famille)', "$debuts valeur(s)");
api_famille_revoquer_test($fam6);

// ── 11 : mot de passe changé, compte désactivé
titre('Révocation par changement de mot de passe / désactivation (critère 11)');
$hash_orig = (string)db_fetch_value("SELECT password_hash FROM users WHERE email=?", [$COORD]);
[$c, , , $j] = connexion($COORD, $PWD);
$t = (string)($j['access_token'] ?? ''); $tr = (string)($j['refresh_token'] ?? '');
db_query("UPDATE users SET password_hash=? WHERE email=?", [password_hash(bin2hex(random_bytes(8)), PASSWORD_BCRYPT), $COORD]);
[$c, , , $j] = appel('GET', "$BASE/me", null, $t);
verifier($c === 401 && code_erreur($j) === 'token_revoked', 'password_hash changé → /me token_revoked', "code $c");
db_query("UPDATE users SET password_hash=? WHERE email=?", [$hash_orig, $COORD]);
[$c, , , $j] = appel('POST', "$BASE/auth/refresh", ['refresh_token' => $tr]);
verifier($c === 401, 'refresh de la famille révoquée → 401 (' . code_erreur($j) . ')', "code $c");
[$c, , , $j] = connexion($COORD, $PWD);
$t = (string)($j['access_token'] ?? '');
db_query("UPDATE users SET actif=0 WHERE email=?", [$COORD]);
[$c, , , $j] = appel('GET', "$BASE/me", null, $t);
verifier($c === 401 && code_erreur($j) === 'token_revoked', 'actif=0 → /me token_revoked', "code $c");
db_query("UPDATE users SET actif=1 WHERE email=?", [$COORD]);
verifier(db_fetch_value("SELECT password_hash FROM users WHERE email=?", [$COORD]) === $hash_orig, 'état du compte remis (hash, actif=1)');

// ── 7 : mot de passe à changer
titre('must_change_password (critère 7)');
[$c, , , $j] = connexion($COORD, $PWD);
$t = (string)($j['access_token'] ?? '');
$avant = (int)db_fetch_value("SELECT COUNT(*) FROM api_tokens WHERE user_id=?", [uid($COORD)]);
db_query("UPDATE users SET must_change_password=1 WHERE email=?", [$COORD]);
[$c, , $brut, $j] = connexion($COORD, $PWD);
$apres = (int)db_fetch_value("SELECT COUNT(*) FROM api_tokens WHERE user_id=?", [uid($COORD)]);
verifier($c === 403 && code_erreur($j) === 'password_change_required', 'login → 403 password_change_required', "code $c");
verifier($apres === $avant && !str_contains($brut, 'access_token'), 'aucun jeton émis', "$avant → $apres");
[$c, , , $j] = appel('GET', "$BASE/me", null, $t);
verifier($c === 403 && code_erreur($j) === 'password_change_required', 'jeton existant → /me 403 password_change_required', "code $c");
db_query("UPDATE users SET must_change_password=0 WHERE email=?", [$COORD]);
[$c] = appel('GET', "$BASE/me", null, $t);
verifier($c === 200, 'état remis (must_change_password=0) → /me 200', "code $c");

// ── 12 : déconnexion
titre('Déconnexion (critère 12)');
[$c, , , $j] = connexion($COORD, $PWD);
$t = (string)($j['access_token'] ?? ''); $tr = (string)($j['refresh_token'] ?? '');
[$c, $h, $brut] = appel('POST', "$BASE/auth/logout", null, $t);
verifier($c === 204 && $brut === '', 'logout → 204 sans corps', "code $c");
verifier(!isset($h['content-type']), '204 sans en-tête Content-Type (L-2)', json_encode($h['content-type'] ?? []));
[$c, , , $j] = appel('GET', "$BASE/me", null, $t);
verifier($c === 401 && code_erreur($j) === 'token_revoked', 'après logout /me → 401 token_revoked', "code $c");
[$c, , , $j] = appel('POST', "$BASE/auth/refresh", ['refresh_token' => $tr]);
verifier($c === 401 && code_erreur($j) === 'refresh_invalid', 'après logout refresh → 401 refresh_invalid', "code $c");
[$c, , , $j] = appel('POST', "$BASE/auth/logout");
verifier($c === 401 && code_erreur($j) === 'token_missing', 'logout sans jeton → 401 token_missing', "code $c");
$aud = (int)db_fetch_value("SELECT COUNT(*) FROM audit_log WHERE user_id=? AND created_at >= ? AND description LIKE ?",
    [uid($COORD), $debut_essai, '[Application mobile] Déconnexion — appareil%']);
verifier($aud >= 1, 'audit « [Application mobile] Déconnexion »', "$aud");

// Correctif M-2 : déconnexion par le jeton de rafraîchissement
[$c, , , $j] = connexion($COORD, $PWD, 'test-l0-m2');
$t = (string)($j['access_token'] ?? ''); $tr = (string)($j['refresh_token'] ?? '');
$fam = (string)db_fetch_value("SELECT famille FROM api_tokens WHERE token_hash=?", [hash('sha256', $t)]);
db_query("UPDATE api_tokens SET expires_at = NOW() - INTERVAL '1 minute' WHERE token_hash=?", [hash('sha256', $t)]);
[$c, , , $j] = appel('GET', "$BASE/me", null, $t);
verifier($c === 401 && code_erreur($j) === 'token_expired', 'préalable : jeton d\'accès expiré', "code $c");
$aud_avant = (int)db_fetch_value("SELECT COUNT(*) FROM audit_log WHERE user_id=? AND description LIKE ?",
    [uid($COORD), '[Application mobile] Déconnexion — appareil Scénarios L0 (test-l0-m2)']);
[$c, $h, $brut] = appel('POST', "$BASE/auth/logout", ['refresh_token' => $tr], $t);
verifier($c === 204 && $brut === '' && !isset($h['content-type']), 'logout {refresh_token} avec accès expiré → 204 sans corps ni Content-Type', "code $c");
$actifs = (int)db_fetch_value("SELECT COUNT(*) FROM api_tokens WHERE famille=? AND revoked_at IS NULL", [$fam]);
verifier($actifs === 0, 'famille révoquée', "$actifs actif(s)");
[$c, , , $j] = appel('POST', "$BASE/auth/refresh", ['refresh_token' => $tr]);
verifier($c === 401 && code_erreur($j) === 'refresh_invalid', 'puis refresh → 401 refresh_invalid', "code $c " . code_erreur($j));
$aud_apres = (int)db_fetch_value("SELECT COUNT(*) FROM audit_log WHERE user_id=? AND description LIKE ?",
    [uid($COORD), '[Application mobile] Déconnexion — appareil Scénarios L0 (test-l0-m2)']);
verifier($aud_apres === $aud_avant + 1, 'audit « [Application mobile] Déconnexion » (par refresh_token)', "$aud_avant → $aud_apres");
$revoques = (int)db_fetch_value("SELECT COUNT(*) FROM api_tokens WHERE revoked_at IS NOT NULL");
$max_audit = (int)db_fetch_value("SELECT COALESCE(MAX(id), 0) FROM audit_log");
[$c, $h, $brut] = appel('POST', "$BASE/auth/logout", ['refresh_token' => jeton_aleatoire()]);
verifier($c === 204 && $brut === '', 'logout refresh_token inconnu → 204', "code $c");
[$c] = appel('POST', "$BASE/auth/logout", ['refresh_token' => 'pas-un-jeton']);
verifier($c === 204, 'logout refresh_token mal formé → 204', "code $c");
verifier((int)db_fetch_value("SELECT COUNT(*) FROM api_tokens WHERE revoked_at IS NOT NULL") === $revoques
    && (int)db_fetch_value("SELECT COUNT(*) FROM audit_log WHERE id > ?", [$max_audit]) === 0,
    'jeton inconnu : rien révoqué, aucun audit');
[$c, , , $j] = appel('POST', "$BASE/auth/logout", ['refresh_token' => 12]);
verifier($c === 400 && code_erreur($j) === 'invalid_request', 'logout refresh_token non chaîne → 400', "code $c");
[$c, , , $j] = appel('POST', "$BASE/auth/logout", ['refresh_token' => $tr], null, null, 'text/plain');
verifier($c === 415, 'logout avec corps non JSON → 415', "code $c");

// ── 6 : verrouillage partagé avec le web
titre('Échecs et verrouillage (critère 6)');
[$c, , , $j] = connexion($LECT, $PWD . 'faux');
verifier($c === 401 && code_erreur($j) === 'invalid_credentials', 'mauvais mot de passe → 401 invalid_credentials', "code $c");
verifier((int)db_fetch_value("SELECT failed_login_attempts FROM users WHERE email=?", [$LECT]) === 1,
    'compteur users.failed_login_attempts = 1 (même colonne que le web)');
for ($i = 2; $i <= 4; $i++) {
    [$c, , , $j] = connexion($LECT, $PWD . 'faux');
    verifier($c === 401 && code_erreur($j) === 'invalid_credentials', "échec $i → 401", "code $c");
}
[$c, , , $j] = connexion($LECT, $PWD . 'faux');
verifier($c === 429 && code_erreur($j) === 'account_locked', '5e échec → 429 account_locked', "code $c");
verifier(db_fetch_value("SELECT locked_until FROM users WHERE email=?", [$LECT]) !== null, 'users.locked_until posé');
[$c, , , $j] = connexion($LECT, $PWD);
verifier($c === 429 && code_erreur($j) === 'account_locked', 'bon mot de passe pendant le verrou → 429', "code $c");
[$c, , , $j] = connexion('inconnu.dev@local.test', $PWD);
verifier($c === 401 && code_erreur($j) === 'invalid_credentials', 'compte inconnu → 401 invalid_credentials', "code $c");
db_query("UPDATE users SET locked_until=NULL, failed_login_attempts=0 WHERE email=?", [$LECT]);
[$c] = connexion($LECT, $PWD);
verifier($c === 200, 'état remis (verrou levé) → login 200', "code $c");

// ── Correctif M-A : en-têtes d'adresse IP écrits dans audit_log par auth_login()
titre('X-Forwarded-For dans le journal d\'audit (revue M-A)');
$corps_login = ['email' => $COORD, 'password' => $PWD, 'device_id' => 'test-l0', 'device_label' => 'Scénarios L0'];
[$c, , , $j] = appel('POST', "$BASE/auth/login", $corps_login, null, null, 'application/json',
    ['X-Forwarded-For: <img src=x onerror=1>']);
verifier($c === 200, 'login avec X-Forwarded-For HTML → 200', "code $c");
api_famille_revoquer_test((string)db_fetch_value("SELECT famille FROM api_tokens WHERE token_hash=?", [hash('sha256', (string)($j['access_token'] ?? ''))]));
$desc = (string)db_fetch_value("SELECT description FROM audit_log WHERE user_id=? AND description LIKE 'Connexion réussie — IP:%' ORDER BY id DESC LIMIT 1", [uid($COORD)]);
verifier($desc !== '' && strpbrk($desc, '<>') === false, 'dernière ligne audit de connexion sans < ni >', $desc);
echo "        audit = $desc\n";
[$c, , , $j] = appel('POST', "$BASE/auth/login", $corps_login, null, null, 'application/json',
    ['X-Forwarded-For: 203.0.113.7, 10.0.0.1']);
verifier($c === 200, 'login avec X-Forwarded-For « 203.0.113.7, 10.0.0.1 » → 200', "code $c");
api_famille_revoquer_test((string)db_fetch_value("SELECT famille FROM api_tokens WHERE token_hash=?", [hash('sha256', (string)($j['access_token'] ?? ''))]));
$desc = (string)db_fetch_value("SELECT description FROM audit_log WHERE user_id=? AND description LIKE 'Connexion réussie — IP:%' ORDER BY id DESC LIMIT 1", [uid($COORD)]);
verifier(str_contains($desc, '203.0.113.7') && !str_contains($desc, '10.0.0.1'), 'audit contient 203.0.113.7 (première adresse seule)', $desc);
echo "        audit = $desc\n";

// ── Correctif L-A : device_* relus en base, liste blanche réappliquée
titre('device_id / device_label relus en base (revue L-A)');
[$c, , , $j] = connexion($COORD, $PWD);
$fam_la = (string)db_fetch_value("SELECT famille FROM api_tokens WHERE token_hash=?", [hash('sha256', (string)($j['access_token'] ?? ''))]);
db_query("UPDATE api_tokens SET device_label='<b>x</b>', device_id='<i>' WHERE famille=?", [$fam_la]);
$max_la = (int)db_fetch_value("SELECT COALESCE(MAX(id), 0) FROM audit_log");
[$c] = appel('POST', "$BASE/auth/logout", ['refresh_token' => (string)($j['refresh_token'] ?? '')]);
$desc = (string)db_fetch_value("SELECT description FROM audit_log WHERE id > ? AND description LIKE '[Application mobile] Déconnexion%' ORDER BY id DESC LIMIT 1", [$max_la]);
verifier($c === 204 && $desc === '[Application mobile] Déconnexion — appareil inconnu (inconnu)', 'valeurs non conformes en base → « inconnu » dans l\'audit', "code $c, $desc");

// ── 15 : accès direct aux fichiers internes
titre('Accès HTTP direct à src/ et tests/ (critère 15)');
$racine = preg_replace('#/index\.php$#', '', $BASE);
foreach (['src/http.php', 'src/bootstrap.php', 'src/tokens.php', 'src/auth_routes.php', 'tests/scenarios_l0.php'] as $f) {
    [$c, , $brut] = appel('GET', "$racine/$f");
    verifier($brut === '', "GET $f → corps vide", "code $c, " . strlen($brut) . ' octets');
}

echo "\nBilan : $ok réussi(s), $ko échec(s)\n";
exit($ko === 0 ? 0 : 1);
