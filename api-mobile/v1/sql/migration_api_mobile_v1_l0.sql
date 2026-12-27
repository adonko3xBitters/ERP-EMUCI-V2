-- ============================================================
--  api-mobile/v1/sql/migration_api_mobile_v1_l0.sql
--  API mobile v1 — lot L0 : jetons de l'application et anti-double envoi
-- ============================================================
--  PostgreSQL uniquement. Idempotente (IF NOT EXISTS) et non destructive :
--  ne modifie aucune table existante de l'ERP, n'efface rien. Rejouable.
--  Ne jamais l'appliquer sur Neon sans décision du chef de projet.
--
--  Local (Docker) :
--    docker compose exec -T db psql -U postgres -d stockapp -v ON_ERROR_STOP=1 \
--        < api-mobile/v1/sql/migration_api_mobile_v1_l0.sql

BEGIN;

-- Jetons de l'application mobile. Seule l'empreinte SHA-256 du jeton est
-- stockée (token_hash) ; pwd_fp = sha256(users.password_hash) au moment de
-- l'émission, pour révoquer la famille dès que le mot de passe change.
CREATE TABLE IF NOT EXISTS api_tokens (
    id            bigserial    PRIMARY KEY,
    user_id       integer      NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    famille       varchar(36)  NOT NULL,
    type          varchar(10)  NOT NULL CHECK (type IN ('access', 'refresh')),
    token_hash    char(64)     NOT NULL UNIQUE,
    pwd_fp        char(64)     NOT NULL,
    device_id     varchar(100),
    device_label  varchar(150),
    expires_at    timestamp    NOT NULL,
    last_used_at  timestamp,
    revoked_at    timestamp,
    revoke_reason varchar(40),
    created_at    timestamp    NOT NULL DEFAULT NOW(),
    famille_debut timestamp    NOT NULL
);
CREATE INDEX IF NOT EXISTS idx_api_tokens_user_id ON api_tokens (user_id);
CREATE INDEX IF NOT EXISTS idx_api_tokens_famille ON api_tokens (famille);
-- Purge future des jetons expirés.
CREATE INDEX IF NOT EXISTS idx_api_tokens_expires_at ON api_tokens (expires_at);

-- Début de la famille (connexion d'origine), recopié à chaque rotation :
-- sert au plafond de 30 jours. Ajout idempotent ; les lignes déjà présentes
-- (base locale créée par une version antérieure du lot) reçoivent la date du
-- premier jeton de leur famille, puis la colonne devient obligatoire.
ALTER TABLE api_tokens ADD COLUMN IF NOT EXISTS famille_debut timestamp;
UPDATE api_tokens t
   SET famille_debut = d.debut
  FROM (SELECT famille, MIN(created_at) AS debut FROM api_tokens GROUP BY famille) d
 WHERE d.famille = t.famille AND t.famille_debut IS NULL;
ALTER TABLE api_tokens ALTER COLUMN famille_debut SET NOT NULL;

-- Anti-double envoi (clé Idempotency-Key) : utilisée à partir des lots
-- d'écriture ; créée dès L0 pour figer le schéma.
CREATE TABLE IF NOT EXISTS api_idempotence (
    cle        varchar(64)  NOT NULL,
    user_id    integer      NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    route      varchar(120) NOT NULL,
    empreinte  char(64)     NOT NULL,
    code_http  smallint     NOT NULL,
    reponse    text,
    created_at timestamp    NOT NULL DEFAULT NOW(),
    PRIMARY KEY (user_id, cle)
);
CREATE INDEX IF NOT EXISTS idx_api_idempotence_created_at ON api_idempotence (created_at);

COMMIT;
