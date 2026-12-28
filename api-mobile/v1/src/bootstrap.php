<?php
defined('API_MOBILE_V1') || exit;
// ============================================================
//  api-mobile/v1/src/bootstrap.php — Chargement du code ERP (D2)
// ============================================================
//  Les fonctions de l'ERP (can(), current_user(), auth_login()…) sont
//  réutilisées TELLES QUELLES, sans modifier aucun fichier existant.
//  includes/session.php démarre une session à cookie si aucune n'est
//  active : on en ouvre donc une AVANT de l'inclure, en mémoire, sans
//  cookie ni identifiant transmis. Elle meurt avec la requête ; seul
//  $_SESSION['user_id'] y est posé, après validation du jeton.
//  Interdit ici : require_auth(), require_permission(), json_response(),
//  logout() (redirections HTML / format de réponse du web).

/** Stockage de session limité à la requête courante (rien sur disque). */
final class ApiMobileSessionMemoire implements SessionHandlerInterface
{
    /** @var array<string,string> */
    private array $donnees = [];

    public function open(string $path, string $name): bool { return true; }
    public function close(): bool { return true; }
    public function read(string $id): string|false { return $this->donnees[$id] ?? ''; }
    public function write(string $id, string $data): bool { $this->donnees[$id] = $data; return true; }
    public function destroy(string $id): bool { unset($this->donnees[$id]); return true; }
    public function gc(int $max_lifetime): int|false { return 0; }
}

// ── Exécuté au chargement, dans la portée GLOBALE (ce fichier est inclus
//    depuis index.php hors de toute fonction) : includes/db.php s'appuie sur
//    des variables globales ($_bdd_url lue par env_bdd() via `global`), qui
//    resteraient locales si les require étaient faits dans une fonction.
if (session_status() !== PHP_SESSION_NONE) {
    throw new RuntimeException('Session déjà active avant le bootstrap de l\'API mobile.');
}
ini_set('session.use_cookies', '0');
ini_set('session.use_only_cookies', '1');
ini_set('session.use_trans_sid', '0');
ini_set('session.use_strict_mode', '0');
ini_set('session.cache_limiter', '');
session_set_save_handler(new ApiMobileSessionMemoire(), true);
session_id(bin2hex(random_bytes(16)));
if (!session_start()) {
    throw new RuntimeException('Impossible d\'ouvrir la session mémoire de l\'API mobile.');
}

require_once dirname(__DIR__, 3) . '/includes/db.php';
require_once dirname(__DIR__, 3) . '/includes/session.php';
require_once dirname(__DIR__, 3) . '/includes/audit.php';
require_once dirname(__DIR__, 3) . '/includes/auth.php';
// Lot L1 (lectures) : fonctions métier réutilisées telles quelles (DEC-041).
// Ces fichiers ne déclarent que des fonctions et constantes (vérifié : aucune
// sortie ni session à l'inclusion ; point_validation.php inclut aussi
// helpers.php, validation_stock.php, optoplate_comparaison.php…).
require_once dirname(__DIR__, 3) . '/includes/notifications.php';
require_once dirname(__DIR__, 3) . '/includes/commande_bobines.php';
require_once dirname(__DIR__, 3) . '/includes/commande_flux.php';
require_once dirname(__DIR__, 3) . '/includes/inventaire.php';
require_once dirname(__DIR__, 3) . '/includes/point_validation.php';

// Ceinture et bretelles : aucun cookie ne doit jamais sortir de l'API.
header_remove('Set-Cookie');

/** Identifie l'utilisateur pour can()/current_user() le temps de la requête. */
function api_session_utilisateur(int $user_id): void {
    $_SESSION['user_id'] = $user_id;
}

/** Opération du site (sites.operation si la colonne existe, sinon 'primo'). */
function api_site_operation(?int $site_id): string {
    if (!$site_id || !db_colonne_existe('sites', 'operation')) return 'primo';
    $op = db_fetch_value("SELECT operation FROM sites WHERE id = ?", [$site_id]);
    return ($op === null || $op === '') ? 'primo' : (string)$op;
}

/** Représentation publique de l'utilisateur (contrat « user »). */
function api_user_public(array $u): array {
    $site_id = isset($u['site_id']) && $u['site_id'] !== null ? (int)$u['site_id'] : null;
    return [
        'id'             => (int)$u['id'],
        'nom'            => (string)$u['nom'],
        'prenom'         => (string)$u['prenom'],
        'email'          => (string)$u['email'],
        'role_slug'      => (string)($u['role_slug'] ?? ''),
        'site_id'        => $site_id,
        'site_nom'       => $u['site_nom'] ?? null,
        'site_operation' => api_site_operation($site_id),
    ];
}
