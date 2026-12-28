<?php
// ============================================================
//  includes/pmma_ajustements.php — Ajustements de stock PMMA (DEP-4)
//
//  L'import en masse ne remplace plus le stock : il crée une demande
//  d'ajustement par site et type en écart, avec un motif. Le stock ne change
//  qu'à la validation par un administrateur, qui applique l'ÉCART constaté
//  (et non la quantité comptée) : les entrées et sorties enregistrées entre
//  l'import et la validation restent ainsi prises en compte.
//  Table : sql/migration_pmma_ajustements.sql.
// ============================================================
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/audit.php';
require_once __DIR__ . '/notifications.php';

const PMA_STATUTS = ['en_attente' => 'À valider', 'valide' => 'Validé', 'refuse' => 'Refusé', 'remplace' => 'Remplacé'];

function pma_pret(): bool {
    return db_colonne_existe('pmma_ajustements', 'stock_compte');
}

function pma_peut_valider(array $user): bool {
    return in_array($user['role_slug'] ?? '', ['admin', 'superadmin'], true);
}

/**
 * Point 18h du site déjà soumis mais dont le stock n'est pas encore retiré :
 * sa consommation passerait pour un manque, puis serait retirée une 2e fois
 * (même règle que les inventaires). Rend sa date, ou null.
 */
function pma_point_en_attente(int $site_id): ?string {
    if (!db_colonne_existe('op_points_journaliers', 'stock_deduit')) return null;
    $d = db_fetch_value(
        "SELECT MIN(date_point) FROM op_points_journaliers
          WHERE site_id = ? AND type_point = 'point_18h' AND statut = 'en_attente_validation' AND stock_deduit = 0", [$site_id]);
    return $d ? (string)$d : null;
}

/**
 * Compare le stock compté au stock du système et crée la demande
 * d'ajustement s'ils diffèrent. Une demande encore en attente pour ce site
 * et ce type est remplacée. Rend l'écart. À appeler dans une transaction.
 */
function pma_demander(int $site_id, string $type, int $compte, string $motif, string $fichier, int $user_id): int {
    $avant = (int)(db_fetch_value("SELECT quantite FROM stock_pmma_site WHERE site_id=? AND type_pmma=?", [$site_id, $type]) ?? 0);
    db_query("UPDATE pmma_ajustements SET statut='remplace', traite_par=?, traite_at=NOW()
               WHERE site_id=? AND type_pmma=? AND statut='en_attente'", [$user_id, $site_id, $type]);
    $ecart = $compte - $avant;
    if ($ecart !== 0)
        db_query("INSERT INTO pmma_ajustements (site_id,type_pmma,stock_avant,stock_compte,ecart,motif,fichier,cree_par) VALUES (?,?,?,?,?,?,?,?)",
            [$site_id, $type, $avant, $compte, $ecart, $motif, mb_substr($fichier, 0, 255), $user_id]);
    return $ecart;
}

/** Prévient les administrateurs qu'un import attend leur validation. */
function pma_notifier_admins(int $nb, string $auteur, string $motif): void {
    foreach (_notif_users(['admin', 'superadmin']) as $uid)
        notif_create('info', 'Ajustement PMMA à valider', "$auteur a importé un comptage PMMA : $nb écart(s) à valider. Motif : $motif",
            $uid, '/pages/pmma.php?onglet=ajustements');
}

/**
 * Valide ou refuse une demande. À la validation, l'écart est ajouté au stock
 * actuel et tracé par un mouvement. Lève InvalidArgumentException, sans rien
 * modifier, si la demande a déjà été traitée ou n'est plus applicable.
 */
function pma_traiter(int $id, bool $valider, string $motif_refus, array $user, int $seuil_defaut = 10): array {
    $uid = (int)$user['id'];
    db_begin();
    try {
        $a = db_fetch_one("SELECT * FROM pmma_ajustements WHERE id=? FOR UPDATE", [$id]);
        if (!$a || $a['statut'] !== 'en_attente') throw new InvalidArgumentException('Demande introuvable ou déjà traitée.');
        $a['site_nom'] = (string)db_fetch_value("SELECT nom FROM sites WHERE id=?", [(int)$a['site_id']]);
        $quoi = "{$a['site_nom']}, {$a['type_pmma']}";
        $apres = null;
        if ($valider) {
            // Un inventaire validé depuis l'import a déjà recalé ce stock.
            if (db_fetch_value("SELECT 1 FROM inventaires_pmma WHERE site_id=? AND statut='valide' AND valide_at > ? LIMIT 1", [(int)$a['site_id'], $a['cree_at']]))
                throw new InvalidArgumentException("$quoi : un inventaire PMMA de ce site a été validé depuis l'import. Refusez la demande et refaites l'import si besoin.");
            $actuel = (int)(db_fetch_value("SELECT quantite FROM stock_pmma_site WHERE site_id=? AND type_pmma=? FOR UPDATE",
                [(int)$a['site_id'], $a['type_pmma']]) ?? 0);
            $apres = $actuel + (int)$a['ecart'];
            if ($apres < 0)
                throw new InvalidArgumentException("$quoi : stock insuffisant ($actuel u. aujourd'hui) pour retirer " . abs((int)$a['ecart']) . ' u. Refusez la demande et refaites un comptage.');
            db_query("INSERT INTO stock_pmma_site (site_id,type_pmma,quantite,seuil_alerte) VALUES (?,?,?,?)
                      ON CONFLICT (site_id,type_pmma) DO UPDATE SET quantite=EXCLUDED.quantite, updated_at=CURRENT_TIMESTAMP",
                [(int)$a['site_id'], $a['type_pmma'], $apres, $seuil_defaut]);
            db_query("INSERT INTO stock_pmma (site_id,type_pmma,quantite,type_mouvement,notes,created_by) VALUES (?,?,?,?,?,?)",
                [(int)$a['site_id'], $a['type_pmma'], abs((int)$a['ecart']), (int)$a['ecart'] > 0 ? 'entree' : 'sortie',
                 mb_substr("Ajustement #$id : {$a['motif']}", 0, 255), $uid]);
        }
        db_query("UPDATE pmma_ajustements SET statut=?, traite_par=?, traite_at=NOW(), motif_refus=?, stock_apres=? WHERE id=?",
            [$valider ? 'valide' : 'refuse', $uid, $valider ? null : mb_substr($motif_refus, 0, 500), $apres, $id]);
        audit_log($uid, 'UPDATE', 'pmma', $id, 'Ajustement PMMA ' . ($valider ? 'validé' : 'refusé') . " : $quoi, écart "
            . sprintf('%+d', (int)$a['ecart']) . ($valider ? ", stock $apres" : " — $motif_refus"));
        db_commit();
    } catch (Throwable $e) {
        db_rollback();
        throw $e;
    }
    return $a;
}
