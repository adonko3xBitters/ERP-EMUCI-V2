<?php
// ============================================================
//  includes/equipements_consommables.php
//
//  Types d'équipement « consommables » (mèche acier, foret, disque…), cochés
//  dans Administration > Nomenclatures : leurs fiches ne sont ni comptées
//  dans les inventaires d'équipements, ni affichées dans l'historique des
//  mouvements. Rien n'est supprimé : décocher le type fait tout réapparaître.
//  Un inventaire déjà validé garde ses lignes telles quelles.
//
//  Colonne nomenclatures.consommable (sql/migration_nomenclatures_consommable.sql).
//  Sans elle, tout équipement est suivi, comme avant.
// ============================================================
require_once __DIR__ . '/db.php';

function eqc_disponible(): bool {
    return db_colonne_existe('nomenclatures', 'consommable');
}

/** Condition SQL « équipement suivi » (pas un consommable). $alias : table equipements. */
function eqc_sql_suivi(string $alias = 'e'): string {
    if (!eqc_disponible()) return '1=1';
    return "NOT EXISTS (SELECT 1 FROM nomenclatures nc WHERE nc.id = $alias.nomenclature_id AND nc.consommable = 1)";
}

/** Le type d'équipement est-il un consommable ? */
function eqc_type_consommable(int $nomenclature_id): bool {
    return eqc_disponible()
        && (int)db_fetch_value("SELECT consommable FROM nomenclatures WHERE id=?", [$nomenclature_id]) === 1;
}
