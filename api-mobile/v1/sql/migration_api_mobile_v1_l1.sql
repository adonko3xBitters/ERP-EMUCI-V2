-- ============================================================
--  api-mobile/v1/sql/migration_api_mobile_v1_l1.sql
--  API mobile v1 — lot L1 : état de lecture des notifications PAR UTILISATEUR
-- ============================================================
--  PostgreSQL uniquement. Idempotente (IF NOT EXISTS) et non destructive :
--  crée une table, ne modifie aucune table existante de l'ERP, n'efface rien.
--  Rejouable. Ne jamais l'appliquer sur Neon sans décision du chef de projet.
--
--  Règle (décision du 2026-12-28, défaut web WEB-011) : une notification
--  diffusée (notifications.user_id IS NULL) marquée lue depuis l'application
--  l'est pour CET utilisateur seulement (ligne ici) ; notifications.lu n'est
--  jamais modifié par l'API pour une notification diffusée.
--
--  Local (Docker) :
--    docker compose exec -T db psql -U postgres -d stockapp -v ON_ERROR_STOP=1 \
--        < api-mobile/v1/sql/migration_api_mobile_v1_l1.sql

BEGIN;

CREATE TABLE IF NOT EXISTS api_notifications_lues (
    user_id         integer   NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    notification_id integer   NOT NULL REFERENCES notifications(id) ON DELETE CASCADE,
    lu_le           timestamp NOT NULL DEFAULT NOW(),
    PRIMARY KEY (user_id, notification_id)
);

-- Suppression en cascade depuis notifications (la clé primaire couvre user_id).
CREATE INDEX IF NOT EXISTS idx_api_notifications_lues_notification
    ON api_notifications_lues (notification_id);

COMMENT ON TABLE api_notifications_lues IS
    'API mobile v1 : notifications diffusées (user_id NULL) lues par un utilisateur depuis l''application.';

COMMIT;
