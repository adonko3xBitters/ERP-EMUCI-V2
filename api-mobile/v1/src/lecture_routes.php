<?php
defined('API_MOBILE_V1') || exit;
// ============================================================
//  api-mobile/v1/src/lecture_routes.php — Lot L1a : lectures
// ============================================================
//  Notifications, stock du site (bobines, PMMA, rivets), points journaliers,
//  blocage de saisie. Règle mixte (DEC-041) : droits par can(), fonctions
//  métier de includes/ appelées telles quelles (cmdbob_sql_libre,
//  notif_mark_read, pj_est_valide_auto…), requêtes de lecture simples
//  recopiées des actions AJAX du web avec leur source.

// ── Notifications ───────────────────────────────────────────
//  État de lecture PAR UTILISATEUR (décision 2026-12-28, défaut web WEB-011) :
//  - personnelle (user_id = moi) : colonne notifications.lu, via
//    notif_mark_read() de includes/notifications.php ;
//  - diffusée (user_id NULL) : table api_notifications_lues uniquement,
//    notifications.lu n'est jamais modifié par l'API.
//  Lue pour l'API = (personnelle et lu=1) OU (diffusée et (lu=1 OU ligne
//  dans api_notifications_lues)).

/** Expression SQL « lue pour l'utilisateur » (alias n ; paramètre : user_id). */
function api_sql_notif_lue(): string {
    return "(COALESCE(n.lu,0) = 1 OR (n.user_id IS NULL AND EXISTS (
                SELECT 1 FROM api_notifications_lues al
                 WHERE al.notification_id = n.id AND al.user_id = ?)))";
}

/** GET /notifications[?non_lues=1] — 50 dernières visibles. */
function api_route_notifications(): never {
    $t = api_auth_bearer(true);
    $uid = (int)$t['user_id'];
    $non_lues = api_param_bool('non_lues');
    $lue = api_sql_notif_lue();
    $rows = db_fetch_all(
        "SELECT n.id, n.titre, n.message, n.lien, n.created_at, $lue AS lue
           FROM notifications n
          WHERE (n.user_id = ? OR n.user_id IS NULL)"
        . ($non_lues ? " AND NOT $lue" : "") . "
          ORDER BY n.created_at DESC, n.id DESC
          LIMIT 50",
        $non_lues ? [$uid, $uid, $uid] : [$uid, $uid]
    );
    $items = array_map(fn($n) => [
        'id'         => (int)$n['id'],
        // Texte brut : le message peut contenir du HTML destiné au web.
        'titre'      => api_texte_brut($n['titre']),
        'message'    => api_texte_brut($n['message']),
        'lien'       => api_txt($n['lien']),
        'lu'         => api_bool($n['lue']),
        'created_at' => api_horodatage($n['created_at']),
    ], $rows);
    api_json(200, ['items' => $items]);
}

/** POST /notifications/{id}/lue — 204 ; 404 si non visible. */
function api_route_notification_lue(int $id): never {
    $t = api_auth_bearer(true);
    $uid = (int)$t['user_id'];
    $n = db_fetch_one(
        "SELECT id, user_id FROM notifications WHERE id = ? AND (user_id = ? OR user_id IS NULL)",
        [$id, $uid]
    );
    if (!$n) {
        api_error(404, 'not_found', 'Notification introuvable.');
    }
    if ($n['user_id'] !== null) {
        notif_mark_read($id, $uid);   // personnelle : user_id = moi (vérifié ci-dessus)
    } else {
        db_query(
            "INSERT INTO api_notifications_lues (user_id, notification_id) VALUES (?, ?)
             ON CONFLICT (user_id, notification_id) DO NOTHING",
            [$uid, $id]
        );
    }
    api_no_content();
}

/** POST /notifications/tout-lu — 204. notif_mark_all_read() n'est PAS appelée :
 *  elle marquerait aussi les diffusées pour tout le monde (WEB-011).
 *  Diffusées : seules celles de la liste GET /notifications (mêmes critères,
 *  même tri, 50 dernières) sont marquées lues pour l'utilisateur, afin de
 *  borner api_notifications_lues. Personnelles : toutes (comme le web). */
function api_route_notifications_tout_lu(): never {
    $t = api_auth_bearer(true);
    $uid = (int)$t['user_id'];
    db_begin();
    db_query("UPDATE notifications SET lu = 1 WHERE user_id = ? AND COALESCE(lu,0) = 0", [$uid]);
    db_query(
        "INSERT INTO api_notifications_lues (user_id, notification_id)
         SELECT ?, v.id FROM (
                SELECT n.id, n.user_id, n.lu FROM notifications n
                 WHERE (n.user_id = ? OR n.user_id IS NULL)
                 ORDER BY n.created_at DESC, n.id DESC
                 LIMIT 50) v
          WHERE v.user_id IS NULL AND COALESCE(v.lu,0) = 0
         ON CONFLICT (user_id, notification_id) DO NOTHING",
        [$uid, $uid]
    );
    db_commit();
    api_no_content();
}

// ── Stock du site ───────────────────────────────────────────

/**
 * GET /sites/{id}/bobines — bobines en utilisation et libres.
 * @source pages/operations/point_journalier.php:864-884@c26ced4 (get_bobines_site,
 *         sans le cas « point rouvert » : point_edit = 0).
 */
function api_route_site_bobines(int $site_id): never {
    api_auth_bearer(true);
    api_exiger_droit('operations', 'can_read');
    api_site_lisible($site_id);
    $rows = db_fetch_all(
        "SELECT b.id, b.numero, b.type_code, b.serie, b.films_restants, b.stock_systeme,
                b.statut, tv.libelle AS type_vehicule
           FROM op_bobines b
           LEFT JOIN op_types_vehicule tv ON tv.id = b.type_vehicule_id
          WHERE b.site_id = ? AND b.statut = 'en_cours'
            AND " . cmdbob_sql_libre('b') . "
          ORDER BY b.serie, b.numero ASC",
        [$site_id]
    );
    api_json(200, ['items' => array_map(fn($b) => [
        'id'             => (int)$b['id'],
        'numero'         => (string)$b['numero'],
        'type_code'      => (string)($b['type_code'] ?? ''),
        'serie'          => (string)($b['serie'] ?? ''),
        'type_vehicule'  => (string)($b['type_vehicule'] ?? ''),
        'films_restants' => (int)$b['films_restants'],
        'stock_systeme'  => (int)$b['stock_systeme'],
        'statut'         => (string)$b['statut'],
    ], $rows)]);
}

/** GET /sites/{id}/pmma — @source pages/operations/point_journalier.php:888-895@c26ced4 (get_stock_pmma) */
function api_route_site_pmma(int $site_id): never {
    api_auth_bearer(true);
    api_exiger_droit('operations', 'can_read');
    api_site_lisible($site_id);
    $rows = db_fetch_all(
        "SELECT type_pmma, quantite FROM stock_pmma_site WHERE site_id=? AND quantite > 0 ORDER BY type_pmma",
        [$site_id]
    );
    api_json(200, ['items' => array_map(fn($r) => [
        'type_pmma' => (string)$r['type_pmma'],
        'quantite'  => (int)$r['quantite'],
    ], $rows)]);
}

/** GET /sites/{id}/rivets — @source pages/operations/point_journalier.php:923-928@c26ced4 (get_stock_rivets) */
function api_route_site_rivets(int $site_id): never {
    api_auth_bearer(true);
    api_exiger_droit('operations', 'can_read');
    api_site_lisible($site_id);
    $gonfl  = (int)(db_fetch_value("SELECT COALESCE(quantite,0) FROM op_stock_rivets WHERE site_id=? AND type_rivet='gonflable'", [$site_id]) ?? 0);
    $eclate = (int)(db_fetch_value("SELECT COALESCE(quantite,0) FROM op_stock_rivets WHERE site_id=? AND type_rivet='eclate'", [$site_id]) ?? 0);
    api_json(200, ['gonflable' => $gonfl, 'eclate' => $eclate, 'stock' => $gonfl + $eclate]);
}

// ── Points journaliers ──────────────────────────────────────

/** Champs entiers du point (absents de la base tant qu'une migration n'est pas jouée → 0). */
const API_POINT_ENTIERS = [
    'nb_vp', 'nb_camion', 'nb_semi', 'nb_moto',
    'nb_vp_duplicata', 'nb_camion_duplicata', 'nb_semi_duplicata', 'nb_moto_duplicata',
    'plaques_vp_duplicata', 'plaques_camion_duplicata',
    'nb_vp_postimmat', 'nb_camion_postimmat', 'nb_semi_postimmat', 'nb_moto_postimmat',
    'rivets_gonflables', 'rivets_gonflables_end', 'rivets_eclates', 'rivets_eclates_end',
    'non_poses_concessionnaires', 'non_poses_usagers', 'total_engins', 'total_plaques',
];

/** Représentation publique d'un point (ligne SELECT p.* + site_nom). */
function api_point_public(array $p): array {
    $out = [
        'id'         => (int)$p['id'],
        'site_id'    => (int)$p['site_id'],
        'site_nom'   => api_txt($p['site_nom'] ?? null),
        'date_point' => api_jour($p['date_point']),
        'type_point' => (string)$p['type_point'],
        'statut'     => (string)$p['statut'],
    ];
    foreach (API_POINT_ENTIERS as $k) {
        $out[$k] = (int)($p[$k] ?? 0);
    }
    $ecart = json_decode((string)($p['ecart_optoplate'] ?? ''), true);
    $elements = [];
    foreach (explode(',', (string)($p['elements_modif'] ?? '')) as $k) {
        if (trim($k) !== '') $elements[] = trim($k);
    }
    return $out + [
        'nb_heures_travail'           => ($p['nb_heures_travail'] ?? null) === null ? null : (float)$p['nb_heures_travail'],
        'observations'                => api_txt($p['observations'] ?? null),
        'sans_production'             => api_bool($p['sans_production'] ?? 0),
        'motif_sans_production'       => api_txt($p['motif_sans_production'] ?? null),
        'commentaire_sans_production' => api_txt($p['commentaire_sans_production'] ?? null),
        'motif_rejet'                 => api_txt($p['motif_rejet'] ?? null),
        'elements_modif'              => $elements,
        'justification_superviseur'   => api_txt($p['justification_superviseur'] ?? null),
        'ecart_optoplate'             => is_array($ecart) && !empty($ecart['has_ecart']),
        'validation_auto'             => pj_est_valide_auto($p),
        'created_at'                  => api_horodatage($p['created_at'] ?? null),
        'validated_at'                => api_horodatage($p['validated_at'] ?? null),
    ];
}

/**
 * GET /sites/{id}/points[?date=AAAA-MM-JJ | ?mois=AAAA-MM]
 * Sans paramètre : 31 derniers jours (aujourd'hui compris). Tri date_point
 * DESC, type_point DESC. Brouillons : visibles du seul coordinateur de site
 * (règle web : brouillon « visible de lui seul »).
 */
function api_route_site_points(int $site_id): never {
    api_auth_bearer(true);
    api_exiger_droit('operations', 'can_read');
    $site = api_site_lisible($site_id);
    $date = api_param_date('date');
    $mois = api_param_mois('mois');
    if ($date !== null && $mois !== null) {
        api_error(400, 'invalid_request', 'Paramètres « date » et « mois » exclusifs.');
    }
    if ($date !== null) {
        $debut = $fin = $date;
    } elseif ($mois !== null) {
        [$debut, $fin] = $mois;
    } else {
        $fin   = date('Y-m-d');
        $debut = date('Y-m-d', strtotime('-30 days'));
    }
    $brouillons = api_role() === 'coordinateur_site' ? '' : " AND p.statut <> 'brouillon'";
    $rows = db_fetch_all(
        "SELECT p.* FROM op_points_journaliers p
          WHERE p.site_id = ? AND p.date_point BETWEEN ? AND ?$brouillons
          ORDER BY p.date_point DESC, p.type_point DESC, p.id DESC",
        [$site_id, $debut, $fin]
    );
    $items = [];
    foreach ($rows as $p) {
        $p['site_nom'] = $site['nom'];
        $items[] = api_point_public($p);
    }
    api_json(200, ['items' => $items]);
}

/**
 * GET /points/{id} — point complet.
 * @source pages/operations/point_journalier.php:948-961@c26ced4 (load_point)
 *       + 931-946@c26ced4 (get_point_detail : films avec numéro de bobine).
 * Brouillon : 404 hors coordinateur de site (comme s'il n'existait pas).
 */
function api_route_point(int $point_id): never {
    api_auth_bearer(true);
    api_exiger_droit('operations', 'can_read');
    $p = db_fetch_one(
        "SELECT p.*, s.nom AS site_nom FROM op_points_journaliers p
           JOIN sites s ON s.id = p.site_id
          WHERE p.id = ?",
        [$point_id]
    );
    // Coordinateur : un point d'un autre site est « introuvable » (404), pas
    // « interdit » (403), pour ne pas révéler son existence.
    $coord_hors_site = $p && api_role() === 'coordinateur_site'
        && (int)$p['site_id'] !== (int)(current_user()['site_id'] ?? 0);
    if (!$p || $coord_hors_site || ($p['statut'] === 'brouillon' && api_role() !== 'coordinateur_site')) {
        api_error(404, 'not_found', 'Point introuvable.');
    }
    api_site_lisible((int)$p['site_id']);
    $out = api_point_public($p);

    $films = db_fetch_all(
        "SELECT fu.*, b.numero AS bobine_num, b.type_code, tv.libelle AS type_veh
           FROM op_films_utilises fu
           JOIN op_bobines b ON b.id = fu.bobine_id
           LEFT JOIN op_types_vehicule tv ON tv.id = fu.type_vehicule_id
          WHERE fu.point_id = ? ORDER BY b.numero, fu.id",
        [$point_id]
    );
    $out['films'] = array_map(fn($f) => [
        'id'               => (int)$f['id'],
        'bobine_id'        => (int)$f['bobine_id'],
        'bobine_numero'    => (string)$f['bobine_num'],
        'type_code'        => (string)($f['type_code'] ?? ''),
        'type_vehicule_id' => api_int_ou_null($f['type_vehicule_id'] ?? null),
        'type_vehicule'    => api_txt($f['type_veh'] ?? null),
        'films_utilises'   => (int)($f['films_utilises'] ?? 0),
        'films_endommages' => (int)($f['films_endommages'] ?? 0),
        'non_conformes'    => (int)($f['non_conformes'] ?? 0),
    ], $films);

    $pmma = db_fetch_all("SELECT * FROM op_pmma_utilises WHERE point_id=? ORDER BY type_pmma", [$point_id]);
    $out['pmma'] = array_map(fn($r) => [
        'type_pmma'     => (string)$r['type_pmma'],
        'utilises'      => (int)($r['utilises'] ?? 0),
        'endommages'    => (int)($r['endommages'] ?? 0),
        'non_conformes' => (int)($r['non_conformes'] ?? 0),
    ], $pmma);

    $endo = db_fetch_all(
        "SELECT * FROM op_endommagements WHERE point_id=? ORDER BY bobine_id, film_no, id", [$point_id]);
    $out['endommagements'] = array_map(fn($e) => [
        'id'                 => (int)$e['id'],
        'objet'              => (string)($e['objet'] ?? 'film'),
        'bobine_id'          => api_int_ou_null($e['bobine_id'] ?? null),
        'film_no'            => api_int_ou_null($e['film_no'] ?? null),
        'sous_type'          => api_txt($e['sous_type'] ?? null),
        'personne'           => api_txt($e['personne'] ?? null),
        'etape'              => api_txt($e['etape'] ?? null),
        'cause'              => api_txt($e['cause'] ?? null),
        'heure'              => api_txt($e['heure'] ?? null),
        'observations'       => api_txt($e['observations'] ?? null),
        'numero_consommable' => api_txt($e['numero_consommable'] ?? null),
    ], $endo);

    api_json(200, $out);
}

/**
 * GET /sites/{id}/blocage[?date=AAAA-MM-JJ] — coordinateur de site seul
 * (le blocage ne s'applique qu'à lui sur le web). Défaut : aujourd'hui.
 * {"blocage": null | {code, message, date_stock, autres, sauf_sans_production}}
 */
function api_route_site_blocage(int $site_id): never {
    api_auth_bearer(true);
    api_exiger_droit('operations', 'can_read');
    if (api_role() !== 'coordinateur_site') {
        api_error(403, 'forbidden', 'Accès refusé : le blocage de saisie ne concerne que le coordinateur de site.');
    }
    api_site_lisible($site_id);
    $date = api_param_date('date') ?? date('Y-m-d');
    api_json(200, ['blocage' => api_blocage_site($site_id, $date)]);
}
