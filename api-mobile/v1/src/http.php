<?php
defined('API_MOBILE_V1') || exit;
// ============================================================
//  api-mobile/v1/src/http.php — Réponses JSON, erreurs, entrées
// ============================================================
//  Contrat (D8) : succès sans enveloppe ; erreur
//  {"error":{"code":"…","message":"…"}} avec message en français ;
//  Content-Type application/json; charset=utf-8 ; Cache-Control: no-store.
//  Aucun détail technique n'est jamais renvoyé au client : il part dans
//  error_log().

/** Réponse déjà envoyée par l'API (sinon la fonction d'arrêt répond 500). */
function api_termine(?bool $valeur = null): bool {
    static $fini = false;
    if ($valeur !== null) $fini = $valeur;
    return $fini;
}

/** Vide les tampons ouverts par api_http_init() (sortie parasite éventuelle). */
function api_vider_tampons(): void {
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
}

function api_entetes_communs(): void {
    header_remove('X-Powered-By');
    header_remove('Set-Cookie');
    header('Cache-Control: no-store');
    header('X-Content-Type-Options: nosniff');
}

/** Réponse JSON de succès (ou d'erreur déjà formée) puis fin du script. */
function api_json(int $code, $donnees): never {
    api_vider_tampons();
    if (!headers_sent()) {
        http_response_code($code);
        api_entetes_communs();
        header('Content-Type: application/json; charset=utf-8');
    }
    $json = json_encode($donnees, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($json === false) {
        error_log('[api-mobile] json_encode : ' . json_last_error_msg());
        $code = 500;
        if (!headers_sent()) http_response_code(500);
        $json = '{"error":{"code":"internal_error","message":"Erreur interne du serveur."}}';
    }
    api_termine(true);
    echo $json;
    exit;
}

function api_error(int $code, string $code_erreur, string $message, array $entetes = []): never {
    if (!headers_sent()) {
        foreach ($entetes as $e) header($e);
    }
    api_json($code, ['error' => ['code' => $code_erreur, 'message' => $message]]);
}

/** 204 sans corps. */
function api_no_content(): never {
    api_vider_tampons();
    if (!headers_sent()) {
        http_response_code(204);
        api_entetes_communs();
        // Sans cela, PHP ajoute « Content-Type: text/html » (default_mimetype).
        ini_set('default_mimetype', '');
        header_remove('Content-Type');
    }
    api_termine(true);
    exit;
}

/**
 * Gestionnaires globaux : toute exception non rattrapée, erreur PHP de
 * niveau avertissement ou plus, ou arrêt prématuré (ex. die() de get_db()
 * quand la base est injoignable) devient un 500 JSON générique.
 * Les E_DEPRECATED / E_NOTICE sont seulement journalisés : le code ERP
 * réutilisé tel quel ne doit pas faire échouer l'API pour une notice.
 */
function api_http_init(): void {
    ini_set('display_errors', '0');
    ob_start();

    set_error_handler(function (int $niveau, string $message, string $fichier = '', int $ligne = 0): bool {
        if (!(error_reporting() & $niveau)) return false;
        $msg = "[api-mobile] PHP($niveau) $message — $fichier:$ligne";
        if (in_array($niveau, [E_DEPRECATED, E_USER_DEPRECATED, E_NOTICE, E_USER_NOTICE], true)) {
            error_log($msg);
            return true;
        }
        throw new ErrorException($message, 0, $niveau, $fichier, $ligne);
    });

    set_exception_handler(function (Throwable $e): void {
        error_log('[api-mobile] ' . get_class($e) . ' : ' . $e->getMessage()
            . ' — ' . $e->getFile() . ':' . $e->getLine());
        if (function_exists('db_rollback')) {
            try { db_rollback(); } catch (Throwable $ignore) { /* rien */ }
        }
        api_error(500, 'internal_error', 'Erreur interne du serveur.');
    });

    register_shutdown_function(function (): void {
        if (api_termine()) return;
        $err = error_get_last();
        if ($err !== null) {
            error_log('[api-mobile] arrêt : ' . $err['message'] . ' — ' . $err['file'] . ':' . $err['line']);
        } else {
            error_log('[api-mobile] arrêt sans réponse de l\'API (sortie : '
                . substr((string)ob_get_contents(), 0, 200) . ')');
        }
        api_vider_tampons();
        if (headers_sent()) return;
        http_response_code(500);
        api_entetes_communs();
        header('Content-Type: application/json; charset=utf-8');
        api_termine(true);
        echo '{"error":{"code":"internal_error","message":"Erreur interne du serveur."}}';
    });
}

/**
 * Corps JSON de la requête, sous forme de tableau associatif.
 * Corps absent, illisible, trop gros ou non objet → 400 invalid_request.
 */
/** Corps brut de la requête (lu une seule fois, 16 385 octets au plus). */
function api_corps_brut(): string {
    static $brut = null;
    if ($brut === null) {
        $lu = file_get_contents('php://input', false, null, 0, 16385);
        $brut = $lu === false ? '' : $lu;
    }
    return $brut;
}

/** Content-Type de la requête = application/json (paramètres tolérés, ex. charset). */
function api_content_type_json(): bool {
    $ct = (string)($_SERVER['CONTENT_TYPE'] ?? $_SERVER['HTTP_CONTENT_TYPE'] ?? '');
    return preg_match('#^\s*application/json\s*(;.*)?$#i', $ct) === 1;
}

/** 415 si le Content-Type n'est pas application/json. */
function api_exiger_json(): void {
    if (!api_content_type_json()) {
        api_error(415, 'unsupported_media_type',
            'Type de contenu non pris en charge : envoyez « Content-Type: application/json ».');
    }
}

function api_input_json(): array {
    $brut = api_corps_brut();
    if ($brut === '') {
        api_error(400, 'invalid_request', 'Corps de requête JSON attendu.');
    }
    if (strlen($brut) > 16384) {
        api_error(400, 'invalid_request', 'Corps de requête trop volumineux.');
    }
    $donnees = json_decode($brut, true);
    if (!is_array($donnees) || (array_is_list($donnees) && $donnees !== [])) {
        api_error(400, 'invalid_request', 'Corps de requête JSON invalide.');
    }
    return $donnees;
}

/** Champ texte obligatoire du corps, longueur bornée (caractères). */
function api_champ_texte(array $donnees, string $nom, int $max, bool $obligatoire = true): string {
    $v = $donnees[$nom] ?? null;
    if ($v === null && !$obligatoire) return '';
    if (!is_string($v)) {
        api_error(400, 'invalid_request', "Champ « $nom » manquant ou invalide.");
    }
    $v = trim($v);
    if (($obligatoire && $v === '') || mb_strlen($v, 'UTF-8') > $max || preg_match('/[\x00-\x1F\x7F]/u', $v) === 1) {
        api_error(400, 'invalid_request', "Champ « $nom » manquant ou invalide.");
    }
    return $v;
}

/** En-tête Authorization, quel que soit le serveur (php -S, Apache, FPM). */
function api_authorization_header(): string {
    $h = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
    if ($h === '' && function_exists('getallheaders')) {
        foreach ((array)getallheaders() as $nom => $valeur) {
            if (strcasecmp((string)$nom, 'Authorization') === 0) {
                $h = (string)$valeur;
                break;
            }
        }
    }
    return trim($h);
}
