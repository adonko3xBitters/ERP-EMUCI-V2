<?php
// ============================================================
//  api-mobile/v1/index.php — Contrôleur unique de l'API mobile v1
// ============================================================
//  Route lue dans PATH_INFO : /api-mobile/v1/index.php/auth/login
//  Repli : /api-mobile/v1/index.php?route=/auth/login
//  Interrupteur (D5) : l'API n'existe que si API_MOBILE_ENABLED=1 est posé
//  dans l'environnement du serveur ; sinon 404, sans rien charger de l'ERP.
//  Aucun fichier de l'ERP n'est modifié : son code est réutilisé tel quel.

define('API_MOBILE_V1', true);

require __DIR__ . '/src/http.php';
api_http_init();

if (getenv('API_MOBILE_ENABLED') !== '1') {
    api_error(404, 'not_found', 'Ressource introuvable.');
}

// En-têtes d'adresse IP (revue M-A) : get_ip() de l'ERP (includes/auth.php,
// non modifié) renvoie HTTP_X_FORWARDED_FOR ?? HTTP_X_REAL_IP sans contrôle, et
// auth_login() l'écrit dans audit_log (description non échappée à l'affichage).
// On ne garde que la première adresse si c'est une IP valide, sinon on retire
// l'en-tête (get_ip() retombe alors sur l'en-tête suivant ou REMOTE_ADDR).
// HTTP_CLIENT_IP n'est pas lu par get_ip() : non traité.
foreach (['HTTP_X_FORWARDED_FOR', 'HTTP_X_REAL_IP'] as $cle_ip) {
    if (!isset($_SERVER[$cle_ip])) continue;
    $premiere_ip = is_string($_SERVER[$cle_ip]) ? trim(explode(',', $_SERVER[$cle_ip], 2)[0]) : '';
    if (filter_var($premiere_ip, FILTER_VALIDATE_IP) !== false) {
        $_SERVER[$cle_ip] = $premiere_ip;
    } else {
        unset($_SERVER[$cle_ip]);
    }
}
unset($cle_ip, $premiere_ip);

// Session mémoire sans cookie + code ERP (portée globale, cf. bootstrap.php).
require __DIR__ . '/src/bootstrap.php';
require __DIR__ . '/src/tokens.php';
require __DIR__ . '/src/auth_routes.php';
require __DIR__ . '/src/acces.php';
require __DIR__ . '/src/blocage.php';
require __DIR__ . '/src/lecture_routes.php';
require __DIR__ . '/src/accueil_routes.php';

// Recette Achats : l'application est réduite au module Achats, l'API aussi.
if (defined('RECETTE_ACHATS') && RECETTE_ACHATS) {
    api_error(503, 'api_disabled', 'L\'API mobile est indisponible sur cet environnement.');
}

$route = (string)($_SERVER['PATH_INFO'] ?? '');
if ($route === '' && isset($_GET['route']) && is_string($_GET['route'])) {
    $route = $_GET['route'];
}
$route   = '/' . trim($route, '/');
$methode = strtoupper((string)($_SERVER['REQUEST_METHOD'] ?? 'GET'));

$routes = [
    '/auth/login'   => ['POST' => 'api_route_login'],
    '/auth/refresh' => ['POST' => 'api_route_refresh'],
    '/auth/logout'  => ['POST' => 'api_route_logout'],
    '/me'           => ['GET'  => 'api_route_me'],
    // Lot L1 — lectures (src/lecture_routes.php, src/accueil_routes.php)
    '/notifications'         => ['GET'  => 'api_route_notifications'],
    '/notifications/tout-lu' => ['POST' => 'api_route_notifications_tout_lu'],
];

// Routes à paramètre : {id} = entier strictement positif (1 à 2147483647,
// colonnes integer PostgreSQL), sinon 404 comme une ressource inconnue.
$motifs = [
    '#^/notifications/(\d+)/lue$#'      => ['POST' => 'api_route_notification_lue'],
    '#^/sites/(\d+)/bobines$#'          => ['GET'  => 'api_route_site_bobines'],
    '#^/sites/(\d+)/pmma$#'             => ['GET'  => 'api_route_site_pmma'],
    '#^/sites/(\d+)/rivets$#'           => ['GET'  => 'api_route_site_rivets'],
    '#^/sites/(\d+)/points$#'           => ['GET'  => 'api_route_site_points'],
    '#^/sites/(\d+)/blocage$#'          => ['GET'  => 'api_route_site_blocage'],
    '#^/sites/(\d+)/corrections$#'      => ['GET'  => 'api_route_site_corrections'],
    '#^/sites/(\d+)/reajustements$#'    => ['GET'  => 'api_route_site_reajustements'],
    '#^/sites/(\d+)/receptions$#'       => ['GET'  => 'api_route_site_receptions'],
    '#^/sites/(\d+)/commandes$#'        => ['GET'  => 'api_route_site_commandes'],
    '#^/points/(\d+)$#'                 => ['GET'  => 'api_route_point'],
];

$cible = null;
$params = [];
if (isset($routes[$route])) {
    $cible = $routes[$route];
} else {
    foreach ($motifs as $motif => $methodes) {
        if (preg_match($motif, $route, $m) !== 1) continue;
        $id = ltrim($m[1], '0');
        if ($id === '' || strlen($id) > 10 || (int)$id > 2147483647) {
            api_error(404, 'not_found', 'Ressource introuvable.');
        }
        $cible  = $methodes;
        $params = [(int)$id];
        break;
    }
}

if ($cible === null) {
    api_error(404, 'not_found', 'Ressource introuvable.');
}
if (!isset($cible[$methode])) {
    api_error(405, 'method_not_allowed', 'Méthode non autorisée pour cette ressource.',
        ['Allow: ' . implode(', ', array_keys($cible))]);
}

// Toute requête POST porte un corps JSON (415 sinon). Exceptions, corps vide
// seulement : /auth/logout (« Authorization: Bearer » seul) et les POST des
// notifications (marquer lu), qui n'ont rien à transmettre.
$post_sans_corps = $route === '/auth/logout' || strncmp($route, '/notifications/', 15) === 0;
if ($methode === 'POST' && !($post_sans_corps && api_corps_brut() === '')) {
    api_exiger_json();
}

$cible[$methode](...$params);
