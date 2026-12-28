-- ============================================================
--  Import PMMA : ajustements à valider (recommandation DEP-4)
--
--  Un import en masse remplaçait le stock d'un coup. Il crée maintenant une
--  demande d'ajustement par site et type dont le compte diffère : stock au
--  moment de l'import, stock compté, écart, motif. Le stock ne bouge qu'à la
--  validation par un administrateur (cf. includes/pmma_ajustements.php).
--
--  Rejouable sans effet de bord. Sans elle, l'import PMMA est refusé.
-- ============================================================
CREATE TABLE IF NOT EXISTS pmma_ajustements (
    id           serial PRIMARY KEY,
    site_id      integer NOT NULL REFERENCES sites (id) ON DELETE CASCADE,
    type_pmma    varchar(50) NOT NULL,
    stock_avant  integer NOT NULL,
    stock_compte integer NOT NULL,
    ecart        integer NOT NULL,
    motif        varchar(500) NOT NULL,
    fichier      varchar(255),
    statut       varchar(20) NOT NULL DEFAULT 'en_attente'
                 CHECK (statut IN ('en_attente','valide','refuse','remplace')),
    cree_par     integer REFERENCES users (id) ON DELETE SET NULL,
    cree_at      timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    traite_par   integer REFERENCES users (id) ON DELETE SET NULL,
    traite_at    timestamp,
    motif_refus  varchar(500),
    stock_apres  integer
);
CREATE INDEX IF NOT EXISTS idx_pmma_ajustements_statut ON pmma_ajustements (statut, cree_at);
CREATE INDEX IF NOT EXISTS idx_pmma_ajustements_site   ON pmma_ajustements (site_id, type_pmma, statut);
