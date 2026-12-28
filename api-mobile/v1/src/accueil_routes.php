<?php
defined('API_MOBILE_V1') || exit;
// ============================================================
//  api-mobile/v1/src/accueil_routes.php — Lot L1b : lectures de l'accueil
// ============================================================
//  Sources attendues par l'accueil du coordinateur de l'application
//  (emuci-mobile lib/features/home/domain/build_home_summary.dart:100-104) :
//  corrections en attente, réajustements du stock du matin, réceptions du
//  site, commandes livrées au site. JSON conforme aux fromJson de l'app
//  (fichier:ligne cités au-dessus de chaque route).

// ── Corrections de bobines (GSB → coordinateur) ─────────────

/** Statuts de corrections_bobines connus de l'ERP. */
const API_STATUTS_CORRECTION = ['en_attente', 'approuvee', 'contreproposee', 'refusee', 'coord_repond', 'valide', 'annule'];

/**
 * GET /sites/{id}/corrections[?statut=en_attente[,…]]
 * Sans statut : toutes, 200 plus récentes. Droit operations.can_read.
 * @source pages/operations/point_journalier.php:1247-1261@c26ced4 (get_corrections_coord)
 * JSON : emuci-mobile lib/features/corrections/domain/correction_bobine.dart:21-33.
 */
function api_route_site_corrections(int $site_id): never {
    api_auth_bearer(true);
    api_exiger_droit('operations', 'can_read');
    api_site_lisible($site_id);
    $statuts = api_param_statuts('statut', API_STATUTS_CORRECTION);
    $params = [$site_id];
    $filtre = '';
    if ($statuts) {
        $filtre = ' AND cb.statut IN (' . implode(',', array_fill(0, count($statuts), '?')) . ')';
        $params = array_merge($params, $statuts);
    }
    $rows = db_fetch_all(
        "SELECT cb.*, b.numero AS bobine_num
           FROM corrections_bobines cb
           JOIN op_bobines b ON b.id = cb.bobine_id
           JOIN users gsb   ON gsb.id = cb.gsb_id
          WHERE cb.site_id = ?$filtre
          ORDER BY cb.created_at DESC, cb.id DESC
          LIMIT 200",
        $params
    );
    api_json(200, ['items' => array_map(fn($c) => [
        'id'             => (int)$c['id'],
        'point_id'       => (int)$c['point_id'],
        'bobine_id'      => (int)$c['bobine_id'],
        'bobine_numero'  => (string)$c['bobine_num'],
        'date_point'     => api_jour($c['date_point']),
        'films_original' => (int)$c['films_original'],
        'films_proposes' => (int)$c['films_proposes'],
        'motif_gsb'      => (string)$c['motif_gsb'],
        'statut'         => (string)$c['statut'],
        'reponse_coord'  => api_txt($c['reponse_coord']),
        'films_final'    => api_int_ou_null($c['films_final']),
        'created_at'     => api_horodatage($c['created_at']),
    ], $rows)]);
}

// ── Réajustements du stock du matin ─────────────────────────

/**
 * GET /sites/{id}/reajustements — stocks du matin « réajustés » par le GSB
 * (validations_stock_matin.statut = 'reajuste'), plus récent d'abord, 60 au plus.
 * Accès : même règle que la page web (et non validation_stock.can_read) —
 * voir api_exiger_acces_reajustements().
 * Une entrée par jour de stock ; lignes = bobines de details_ecarts à
 * decision 'reajuste' ; réponse du coordinateur = dernière correction
 * 'coord_repond' ou 'valide' de la bobine ce jour-là.
 * statut : 'reajuste' (à traiter) si une bobine n'a pas de réponse, sinon
 * 'coord_repond' — même critère que le blocage (src/blocage.php,
 * api_blk_reajustement_a_traiter, cas « validation »).
 * @source pages/validation_stock_matin.php:1140-1167@c26ced4 (vue coordinateur)
 * JSON : emuci-mobile lib/features/corrections/domain/reajustement_stock.dart:86-92 (entrée) et 31-39 (lignes).
 */
/**
 * Accès à la page du stock du matin, copie de la garde web :
 * can('validation_stock','can_create') || is_support_it_with('gestionnaire_bobines')
 * || rôle coordinateur_site ; sinon 403 forbidden. La règle de site du
 * coordinateur (son site uniquement, _vsm_site_ok) est appliquée ensuite par
 * api_site_lisible().
 * @source pages/validation_stock_matin.php:25-31@c26ced4
 * (can() et is_support_it_with() de includes/session.php appelés tels quels.)
 */
function api_exiger_acces_reajustements(): void {
    $can_valider = can('validation_stock', 'can_create') || is_support_it_with('gestionnaire_bobines');
    if (!$can_valider && api_role() !== 'coordinateur_site') {
        api_error(403, 'forbidden', 'Accès refusé : droit insuffisant pour cette ressource.');
    }
}

function api_route_site_reajustements(int $site_id): never {
    api_auth_bearer(true);
    api_exiger_acces_reajustements();
    api_site_lisible($site_id);
    $vals = db_fetch_all(
        "SELECT id, site_id, date_validation, details_ecarts FROM validations_stock_matin
          WHERE site_id = ? AND statut = 'reajuste'
          ORDER BY date_validation DESC LIMIT 60",
        [$site_id]
    );
    $items = [];
    foreach ($vals as $v) {
        $decs = json_decode((string)($v['details_ecarts'] ?? '[]'), true);
        $reaj = array_values(array_filter(is_array($decs) ? $decs : [],
            fn($d) => is_array($d) && ($d['decision'] ?? '') === 'reajuste' && !empty($d['bobine_id'])));
        if (!$reaj) continue;
        $reponses = [];
        foreach (db_fetch_all(
            "SELECT bobine_id, films_final, reponse_coord FROM corrections_bobines
              WHERE site_id = ? AND date_point = ? AND statut IN ('coord_repond','valide')
              ORDER BY id",
            [$site_id, $v['date_validation']]) as $r) {
            $reponses[(int)$r['bobine_id']] = $r;   // la plus récente l'emporte
        }
        $a_traiter = false;
        $lignes = [];
        foreach ($reaj as $d) {
            $bid = (int)$d['bobine_id'];
            $rep = $reponses[$bid] ?? null;
            if ($rep === null) $a_traiter = true;
            $lignes[] = [
                'bobine_id'      => $bid,
                'bobine_numero'  => (string)($d['numero'] ?? ''),
                'films_original' => (int)($d['films_restants'] ?? 0),
                'films_proposes' => (int)($d['stock_systeme'] ?? 0),
                'motif_gsb'      => (string)($d['commentaire'] ?? ''),
                'films_final'    => $rep ? api_int_ou_null($rep['films_final']) : null,
                'reponse_coord'  => $rep ? api_txt($rep['reponse_coord']) : null,
            ];
        }
        $items[] = [
            'id'      => (int)$v['id'],
            'site_id' => (int)$v['site_id'],
            'date'    => api_jour($v['date_validation']),
            'statut'  => $a_traiter ? 'reajuste' : 'coord_repond',
            'bobines' => $lignes,
        ];
    }
    api_json(200, ['items' => $items]);
}

// ── Réceptions du site (équipements, consommables) ──────────

const API_STATUTS_RECEPTION = ['en_attente', 'receptionnee', 'litige'];

/**
 * GET /sites/{id}/receptions[?statut=…] — 200 plus récentes. Droit receptions.can_read.
 * @source pages/reception_site.php:211-228@c26ced4 (liste) et 188-193 (messages de litige)
 * libelle = libellé du consommable, ou « type d'équipement N° interne »
 * (affichage web pages/reception_site.php:332-338).
 * JSON : emuci-mobile lib/features/receptions/domain/reception_site.dart:39-51 et 8-13.
 */
function api_route_site_receptions(int $site_id): never {
    api_auth_bearer(true);
    api_exiger_droit('receptions', 'can_read');
    api_site_lisible($site_id);
    $statuts = api_param_statuts('statut', API_STATUTS_RECEPTION);
    $params = [$site_id];
    $filtre = '';
    if ($statuts) {
        $filtre = ' AND rs.statut IN (' . implode(',', array_fill(0, count($statuts), '?')) . ')';
        $params = array_merge($params, $statuts);
    }
    $rows = db_fetch_all(
        "SELECT rs.id, rs.site_id, rs.type_reception, rs.quantite, rs.date_reception, rs.notes,
                rs.statut, rs.litige_motif, rs.fichier_fiche,
                c.libelle AS conso_libelle, e.numero_serie_interne AS equip_numero, n.libelle AS equip_type
           FROM receptions_site rs
           LEFT JOIN articles c ON c.id = rs.consommable_id
           LEFT JOIN equipements e ON e.id = rs.equipement_id
           LEFT JOIN nomenclatures n ON n.id = e.nomenclature_id
          WHERE rs.site_id = ?$filtre
          ORDER BY rs.created_at DESC, rs.id DESC
          LIMIT 200",
        $params
    );
    $messages = [];
    if ($rows) {
        $ids = array_map(fn($r) => (int)$r['id'], $rows);
        foreach (db_fetch_all(
            "SELECT lm.id, lm.reception_id, lm.message, lm.created_at, CONCAT(u.prenom,' ',u.nom) AS auteur
               FROM litige_messages lm
               JOIN users u ON u.id = lm.user_id
              WHERE lm.reception_id IN (" . implode(',', array_fill(0, count($ids), '?')) . ")
              ORDER BY lm.created_at ASC, lm.id ASC",
            $ids) as $m) {
            $messages[(int)$m['reception_id']][] = [
                'id'         => (int)$m['id'],
                'auteur_nom' => trim((string)$m['auteur']),
                'message'    => (string)$m['message'],
                'created_at' => api_horodatage($m['created_at']),
            ];
        }
    }
    api_json(200, ['items' => array_map(function ($r) use ($messages) {
        if ($r['type_reception'] === 'consommable') {
            $libelle = (string)($r['conso_libelle'] ?? '');
        } else {
            $libelle = trim((string)($r['equip_type'] ?? '') . ' ' . (string)($r['equip_numero'] ?? ''));
        }
        return [
            'id'             => (int)$r['id'],
            'site_id'        => (int)$r['site_id'],
            'type_reception' => (string)$r['type_reception'],
            'libelle'        => $libelle !== '' ? $libelle : '—',
            'quantite'       => (int)round((float)($r['quantite'] ?? 0)),
            'date_reception' => api_jour($r['date_reception']),
            'notes'          => api_txt($r['notes']),
            'statut'         => (string)$r['statut'],
            'litige_motif'   => api_txt($r['litige_motif']),
            'fichier_fiche'  => api_txt($r['fichier_fiche']),
            'messages'       => $messages[(int)$r['id']] ?? [],
        ];
    }, $rows)]);
}

// ── Commandes du site ───────────────────────────────────────

const API_STATUTS_COMMANDE = ['en_attente', 'modification_demandee', 'en_attente_livraison', 'prete_enlevement',
    'en_cours_livraison', 'livree_site', 'recu', 'livre', 'rejete', 'annule'];

/**
 * GET /sites/{id}/commandes[?statut=livree_site[,…]] — 100 plus récentes,
 * avec leurs lignes. Droit commandes.can_read. Prix jamais renvoyés (le web
 * les masque au coordinateur, pages/commandes.php:68).
 * Commandes DESTINÉES au site {id} (c.site_id), restreintes au périmètre du
 * rôle (api_commande_visible) : le livreur ne reçoit que les siennes, le
 * magasinier celles de son entrepôt. Le coordinateur reçoit celles de son site
 * destinataire ; les commandes inter-sites dont son site est le fournisseur
 * (site_source_id), visibles sur le web, ne sont pas renvoyées par cette route.
 * JSON : emuci-mobile lib/features/commandes/domain/commande.dart:127-141,
 *        42-57 (lignes) et 8-12 (bobines assignées).
 */
/**
 * Commande lisible par l'utilisateur ? Copie documentée (règle mixte DEC-041 :
 * la règle est écrite dans une page, elle ne peut pas être appelée).
 * @source pages/commandes.php:97-112@c26ced4 (cmd_visible) ; variables de rôle
 *         l.41 ($is_coord), 54 ($is_magasinier), 55 ($is_livreur), 70 ($site_force),
 *         76 ($autor_seul). Fonctions de includes/commande_flux.php appelées
 *         telles quelles : cflux_concerne_entrepot (l.224), cflux_magasinier_receptionne (l.262).
 * Règle reproduite :
 *  - livreur : seulement les commandes qui lui sont confiées (livreur_id = lui) ;
 *  - magasinier d'entrepôt : celles dont une ligne est servie par son entrepôt
 *    (cflux_concerne_entrepot) ou qui arrivent à son entrepôt (cflux_magasinier_receptionne) ;
 *  - coordinateur de site : celles de son site, destinataire (site_id) ou
 *    fournisseur d'une commande inter-site (site_source_id) ;
 *  - autres rôles ayant commandes.can_read : toutes.
 * Non reproduit : la branche $autor_seul (N+1 de l'Administration SANS
 * commandes.can_read). L'API exige commandes.can_read avant d'arriver ici
 * (api_exiger_droit), donc $autor_seul y est toujours faux.
 */
function api_commande_visible(?array $cmd, array $user): bool {
    if (!$cmd) return false;
    $role = (string)($user['role_slug'] ?? '');
    if ($role === CFLUX_ROLE_LIVREUR) return (int)($cmd['livreur_id'] ?? 0) === (int)$user['id'];
    if ($role === CFLUX_ROLE_ENTREPOT) return isset($cmd['id']) && (cflux_concerne_entrepot((int)$cmd['id'], (int)($user['site_id'] ?? 0))
                                                                    || cflux_magasinier_receptionne($cmd, $user));
    $site_force = ($role === 'coordinateur_site' && !empty($user['site_id'])) ? (int)$user['site_id'] : 0;
    return !$site_force || (int)$cmd['site_id'] === $site_force
                        || (int)($cmd['site_source_id'] ?? 0) === $site_force;
}

function api_route_site_commandes(int $site_id): never {
    api_auth_bearer(true);
    api_exiger_droit('commandes', 'can_read');
    $site = api_site_lisible($site_id);
    $statuts = api_param_statuts('statut', API_STATUTS_COMMANDE);
    $user = current_user();
    $params = [$site_id];
    $filtre = '';
    // Périmètre du rôle appliqué AVANT la limite de 100, comme la liste du web
    // (pages/commandes.php:2409 livreur, 2414-2417 magasinier) ; puis
    // api_commande_visible sur chaque commande (même règle que le détail web).
    $role = (string)($user['role_slug'] ?? '');
    if ($role === CFLUX_ROLE_LIVREUR) {
        $filtre .= ' AND c.livreur_id = ?';
        $params[] = (int)$user['id'];
    } elseif ($role === CFLUX_ROLE_ENTREPOT) {
        [$w, $p] = cflux_sql_concerne_entrepot('c', (int)($user['site_id'] ?? 0));
        $filtre .= " AND ($w OR c.site_id = ?)";
        $params = array_merge($params, $p, [(int)($user['site_id'] ?? 0)]);
    }
    if ($statuts) {
        $filtre .= ' AND c.statut IN (' . implode(',', array_fill(0, count($statuts), '?')) . ')';
        $params = array_merge($params, $statuts);
    }
    $cmds = db_fetch_all(
        "SELECT c.* FROM commandes c WHERE c.site_id = ?$filtre
          ORDER BY c.created_at DESC, c.id DESC LIMIT 100",
        $params
    );
    $cmds = array_values(array_filter($cmds, fn($c) => api_commande_visible($c, $user)));
    $lignes = [];
    $bobines = [];
    if ($cmds) {
        $ids = array_map(fn($c) => (int)$c['id'], $cmds);
        $ph = implode(',', array_fill(0, count($ids), '?'));
        foreach (db_fetch_all("SELECT * FROM commande_lignes WHERE commande_id IN ($ph) ORDER BY id", $ids) as $l) {
            $lignes[(int)$l['commande_id']][] = $l;
        }
        if (cmdbob_actif()) {
            foreach (db_fetch_all(
                "SELECT commande_ligne_id, bobine_id, numero_bobine, statut FROM commande_ligne_bobines
                  WHERE commande_id IN ($ph) ORDER BY id", $ids) as $b) {
                $bobines[(int)$b['commande_ligne_id']][] = [
                    'bobine_id'     => (int)$b['bobine_id'],
                    'numero_bobine' => (string)$b['numero_bobine'],
                    'statut'        => (string)$b['statut'],
                ];
            }
        }
    }
    $items = [];
    foreach ($cmds as $c) {
        $items[] = [
            'id'                 => (int)$c['id'],
            'numero_commande'    => (string)$c['numero_commande'],
            'site_id'            => (int)$c['site_id'],
            'site_nom'           => $site['nom'],
            'statut'             => (string)$c['statut'],
            'notes'              => api_txt($c['notes'] ?? null),
            'notes_livraison'    => api_txt($c['notes_livraison'] ?? null),
            'livreur_id'         => api_int_ou_null($c['livreur_id'] ?? null),
            'livreur_affecte_at' => api_horodatage($c['livreur_affecte_at'] ?? null),
            'livree_at'          => api_horodatage($c['livree_at'] ?? null),
            'photo_livraison'    => api_txt($c['photo_livraison'] ?? null),
            'recu_at'            => api_horodatage($c['recu_at'] ?? null),
            'created_at'         => api_horodatage($c['created_at'] ?? null),
            'lignes'             => array_map(fn($l) => [
                'id'              => (int)$l['id'],
                'type_article'    => (string)$l['type_article'],
                'libelle'         => (string)$l['libelle'],
                'quantite'        => (int)$l['quantite'],
                'unite'           => (string)($l['unite'] ?? ''),
                'quantite_livree' => api_int_ou_null($l['quantite_livree'] ?? null),
                'motif_ecart'     => api_txt($l['motif_ecart'] ?? null),
                'statut_ligne'    => (string)$l['statut_ligne'],
                'prepare_par'     => api_int_ou_null($l['prepare_par'] ?? null),
                'prepare_at'      => api_horodatage($l['prepare_at'] ?? null),
                'depot_source_id' => api_int_ou_null($l['depot_source_id'] ?? null),
                'quantite_recue'  => api_int_ou_null($l['quantite_recue'] ?? null),
                'motif_reception' => api_txt($l['motif_reception'] ?? null),
                'bobines'         => $bobines[(int)$l['id']] ?? [],
            ], $lignes[(int)$c['id']] ?? []),
        ];
    }
    api_json(200, ['items' => $items]);
}
