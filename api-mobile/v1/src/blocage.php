<?php
defined('API_MOBILE_V1') || exit;
// ============================================================
//  api-mobile/v1/src/blocage.php — Blocage de saisie du coordinateur
// ============================================================
//  COPIE DOCUMENTÉE (décision du chef de projet, 2026-12-28) : ces règles
//  sont écrites DANS la page pages/operations/point_journalier.php, qui ne
//  peut pas être incluse (require_auth, sortie HTML). Chaque fonction cite
//  sa source exacte ; toute évolution de la page doit être reportée ici
//  tant que l'extraction vers includes/ (PR proposée plus tard au
//  mainteneur) n'est pas faite. Les fonctions partagées de includes/ sont
//  appelées telles quelles : cflux_livreur_actif(), inv_bobines_recompte_apres(),
//  _pj_sans_prod_ok(), db_colonne_existe().
//  Écarts volontaires avec la page : messages sans émoji ; chaque motif
//  renvoie aussi un code, la date de stock en cause et la liste « autres ».
//  Ordre des motifs = ordre du web (save_point, point_journalier.php:413-430).

/** @source pages/operations/point_journalier.php:102@c26ced4 (_pj_commande_a_receptionner) */
function api_blk_commande_a_receptionner(int $site_id): ?array {
    if (!$site_id || !db_colonne_existe('commandes', 'livree_at')) return null;
    $sans_livreur = cflux_livreur_actif() ? "livreur_id IS NULL" : "1=1";
    $cmds = db_fetch_all(
        "SELECT id, numero_commande, statut, COALESCE(livree_at, livraison_at) AS arrivee_at FROM commandes
          WHERE site_id=? AND (statut='livree_site' OR (statut='en_cours_livraison' AND $sans_livreur))
          ORDER BY COALESCE(livree_at, livraison_at, created_at), id",
        [$site_id]
    );
    if (!$cmds) return null;
    $cmd = $cmds[0];
    $cmd['autres'] = array_column(array_slice($cmds, 1), 'numero_commande');
    return $cmd;
}

/** @source pages/operations/point_journalier.php:116@c26ced4 (_pj_msg_reception) */
function api_blk_msg_reception(array $cmd): string {
    if (!empty($cmd['autres'])) {
        $nums = array_merge([$cmd['numero_commande']], $cmd['autres']);
        $der  = array_pop($nums);
        return count($nums) + 1 . " commandes attendent votre réception : " . implode(', ', $nums) . " et $der. "
             . "Réceptionnez-les toutes dans le menu Commandes avant de faire votre point journalier.";
    }
    $quand = $cmd['arrivee_at'] ? ' le ' . date('d/m/Y à H:i', strtotime($cmd['arrivee_at'])) : '';
    $etat  = $cmd['statut'] === 'livree_site' ? "a été livrée à votre site$quand" : "a été expédiée à votre site$quand";
    return "La commande {$cmd['numero_commande']} $etat et attend votre réception. "
         . "Réceptionnez-la dans le menu Commandes avant de faire votre point journalier.";
}

/** @source pages/operations/point_journalier.php:140@c26ced4 (_pj_reajustement_a_traiter) */
function api_blk_reajustement_a_traiter(int $site_id): ?array {
    if (!$site_id) return null;
    $liste = [];
    $par_date = [];
    foreach (db_fetch_all(
        "SELECT cb.date_point, b.numero FROM corrections_bobines cb
           JOIN op_bobines b ON b.id = cb.bobine_id
          WHERE cb.site_id=? AND cb.statut='en_attente'
          ORDER BY cb.date_point, cb.id",
        [$site_id]) as $c) {
        $par_date[$c['date_point']][] = (string)$c['numero'];
    }
    foreach ($par_date as $d => $nums) {
        $liste[] = ['date' => $d, 'ou' => 'point', 'bobines' => array_values(array_unique($nums))];
    }
    foreach (db_fetch_all(
        "SELECT date_validation, details_ecarts FROM validations_stock_matin
          WHERE site_id=? AND statut='reajuste' ORDER BY date_validation",
        [$site_id]) as $v) {
        $reaj = array_filter(json_decode($v['details_ecarts'] ?? '[]', true) ?: [],
                             fn($d) => ($d['decision'] ?? '') === 'reajuste' && !empty($d['bobine_id']));
        if (!$reaj) continue;
        $repondues = array_map('intval', array_column(db_fetch_all(
            "SELECT DISTINCT bobine_id FROM corrections_bobines
              WHERE site_id=? AND date_point=? AND statut IN ('coord_repond','valide')",
            [$site_id, $v['date_validation']]), 'bobine_id'));
        $manque = array_filter($reaj, fn($d) => !in_array((int)$d['bobine_id'], $repondues, true));
        if ($manque) {
            $liste[] = ['date' => $v['date_validation'], 'ou' => 'validation',
                        'bobines' => array_values(array_unique(array_map(fn($d) => (string)($d['numero'] ?? ''), $manque)))];
        }
    }
    if (!$liste) return null;
    // Plus ancien d'abord ; à date égale, la correction du point avant la validation.
    usort($liste, fn($x, $y) => [$x['date'], $x['ou'] === 'validation'] <=> [$y['date'], $y['ou'] === 'validation']);
    $premier = array_shift($liste);
    $premier['autres'] = $liste;
    return $premier;
}

/** @source pages/operations/point_journalier.php:179@c26ced4 (_pj_msg_reajustement) */
function api_blk_msg_reajustement(array $r): string {
    $sur = function (array $x): string {
        $bob = array_filter($x['bobines']);
        return $bob ? (count($bob) > 1 ? ' sur les bobines ' : ' sur la bobine ') . implode(', ', $bob) : '';
    };
    $ou = fn(array $x): string => $x['ou'] === 'point'
        ? 'Corrections bobines, sur cette page' : 'Validation du stock';
    if (empty($r['autres'])) {
        return "Le gestionnaire de stock a demandé un réajustement" . $sur($r) . " pour le point du "
             . date('d/m/Y', strtotime($r['date'])) . ". "
             . ($r['ou'] === 'point'
                ? "Répondez à cette demande (Corrections bobines, sur cette page)"
                : "Indiquez les films corrects dans Validation du stock")
             . " avant de faire un nouveau point journalier.";
    }
    $tous = array_merge([$r], $r['autres']);
    $parts = array_map(fn($x) => 'point du ' . date('d/m/Y', strtotime($x['date'])) . $sur($x) . ' (' . $ou($x) . ')', $tous);
    return count($tous) . " réajustements demandés par le gestionnaire de stock attendent votre réponse : "
         . implode(' ; ', $parts) . ". Traitez-les avant de faire un nouveau point journalier.";
}

/** @source pages/operations/point_journalier.php:205@c26ced4 (PJ_ELEMENTS_MODIF) */
const API_BLK_ELEMENTS_MODIF = [
    'infos'       => 'Informations générales (date, type, heures)',
    'vehicules'   => 'Véhicules posés',
    'duplicata'   => 'Duplicatas',
    'postimmat'   => 'Post-Immat',
    'films'       => 'Films utilisés par bobine',
    'rivets'      => 'Consommation rivets',
    'pmma'        => 'PMMA',
    'complements' => 'Compléments (non posés, observations)',
    'autre'       => 'Autre (voir le motif)',
];

/** @source pages/operations/point_journalier.php:216@c26ced4 (_pj_elements_modif_ok) */
function api_blk_elements_modif_ok(): bool {
    static $ok = null;
    return $ok ??= db_colonne_existe('op_points_journaliers', 'elements_modif');
}

/** @source pages/operations/point_journalier.php:220@c26ced4 (_pj_libelles_elements) */
function api_blk_libelles_elements(?string $cles): array {
    $out = [];
    foreach (explode(',', (string)$cles) as $k) {
        $k = trim($k);
        if (isset(API_BLK_ELEMENTS_MODIF[$k])) $out[] = API_BLK_ELEMENTS_MODIF[$k];
    }
    return $out;
}

/** @source pages/operations/point_journalier.php:235@c26ced4 (_pj_point_a_corriger) */
function api_blk_point_a_corriger(int $site_id, int $sauf_id = 0): ?array {
    if (!$site_id) return null;
    return db_fetch_one(
        "SELECT id, date_point, type_point, statut, motif_rejet"
        . (api_blk_elements_modif_ok() ? ", elements_modif" : "") . "
           FROM op_points_journaliers
          WHERE site_id=? AND id<>? AND statut<>'valide'
            AND (statut='rejete' OR (motif_rejet IS NOT NULL AND motif_rejet<>''))
          ORDER BY date_point, id LIMIT 1",
        [$site_id, $sauf_id]
    );
}

/** @source pages/operations/point_journalier.php:247@c26ced4 (_pj_msg_point_a_corriger) */
function api_blk_msg_point_a_corriger(array $pt, bool $detail = true): string {
    $types = ['point_9h' => '9h', 'point_13h' => '13h', 'point_18h' => '18h'];
    $nom   = 'votre point ' . (isset($types[$pt['type_point']]) ? $types[$pt['type_point']] . ' ' : '')
           . 'du ' . date('d/m/Y', strtotime($pt['date_point']));
    if ($pt['statut'] === 'en_attente_validation') {
        $msg = ucfirst($nom) . ", corrigé, attend la validation du superviseur. "
             . "Vous pourrez faire un nouveau point dès qu'il sera validé.";
    } elseif ($pt['statut'] === 'brouillon') {
        $msg = ucfirst($nom) . " a été corrigé mais pas encore "
             . ($pt['type_point'] === 'point_18h' ? 'renvoyé au superviseur. Renvoyez-le' : 'validé. Validez-le')
             . " avant de faire un nouveau point.";
    } else {
        $msg = "Le superviseur a demandé une modification sur $nom. Corrigez ce point et renvoyez-le : "
             . "vous ne pourrez pas faire d'autre point tant qu'il n'est pas validé.";
    }
    if ($detail) {
        if ($el = api_blk_libelles_elements($pt['elements_modif'] ?? null)) $msg .= ' Éléments à corriger : ' . implode(', ', $el) . '.';
        if (trim((string)$pt['motif_rejet']) !== '') $msg .= ' Motif : ' . trim((string)$pt['motif_rejet']);
    }
    return $msg;
}

/**
 * @source pages/operations/point_journalier.php:269@c26ced4 (_site_bloque_ecart)
 * Écart : renvoie [code, date du stock en cause, message sans émoji] au lieu
 * du seul message ; même logique, mêmes requêtes, même ordre.
 */
function api_blk_site_bloque_ecart(int $site_id, string $date_today): ?array {
    $sans_sp = _pj_sans_prod_ok() ? " AND COALESCE(sans_production,0)=0" : "";
    $dernier_point = db_fetch_one(
        "SELECT date_point, statut, motif_rejet FROM op_points_journaliers
         WHERE site_id=? AND date_point < ? AND statut != 'brouillon'$sans_sp
         ORDER BY date_point DESC LIMIT 1",
        [$site_id, $date_today]
    );
    if (!$dernier_point) return null;
    $date_prec = $dernier_point['date_point'];
    if (inv_bobines_recompte_apres($site_id, $date_prec, false)) return null;
    if ($dernier_point['statut'] === 'rejete') return null;
    $validation = db_fetch_one(
        "SELECT statut FROM validations_stock_matin WHERE site_id=? AND date_validation=?",
        [$site_id, $date_prec]
    );
    if (!$validation)
        return ['ecart_gsb_non_valide', $date_prec,
            "Votre stock du ".date('d/m/Y', strtotime($date_prec))." n'a pas encore été validé par le GSB. Vous ne pouvez pas saisir un nouveau point journalier tant que les écarts ne sont pas résolus."];
    if ($validation['statut'] === 'refuse')
        return ['ecart_gsb_refuse', $date_prec,
            "Le GSB a bloqué votre activité suite à un écart non résolu sur le stock du ".date('d/m/Y', strtotime($date_prec)).". Contactez votre gestionnaire stock."];
    return null;
}

/**
 * Premier motif de blocage du site à la date donnée, dans l'ordre du web
 * (pages/operations/point_journalier.php:413-430@c26ced4, action save_point),
 * pour un NOUVEAU point (aucun point exclu : $id_meme = 0).
 * Forme : {code, message, date_stock|null, autres:[…], sauf_sans_production}.
 * sauf_sans_production = true : le web lève ce blocage pour une journée
 * déclarée sans production (seul le motif écart GSB est concerné).
 */
function api_blocage_site(int $site_id, string $date): ?array {
    if ($pt = api_blk_point_a_corriger($site_id, 0)) {
        return ['code' => 'point_a_corriger', 'message' => api_blk_msg_point_a_corriger($pt),
                'date_stock' => null, 'autres' => [], 'sauf_sans_production' => false];
    }
    if ($cmd = api_blk_commande_a_receptionner($site_id)) {
        return ['code' => 'reception_attendue', 'message' => api_blk_msg_reception($cmd),
                'date_stock' => null, 'autres' => array_values(array_map('strval', $cmd['autres'])),
                'sauf_sans_production' => false];
    }
    if ($r = api_blk_reajustement_a_traiter($site_id)) {
        $autres = array_map(fn($x) => ['date' => (string)$x['date'], 'ou' => (string)$x['ou'],
                                       'bobines' => array_values($x['bobines'])], $r['autres']);
        return ['code' => 'reajustement_attendu', 'message' => api_blk_msg_reajustement($r),
                'date_stock' => (string)$r['date'], 'autres' => $autres, 'sauf_sans_production' => false];
    }
    if ($e = api_blk_site_bloque_ecart($site_id, $date)) {
        return ['code' => $e[0], 'message' => $e[2], 'date_stock' => (string)$e[1],
                'autres' => [], 'sauf_sans_production' => true];
    }
    return null;
}
