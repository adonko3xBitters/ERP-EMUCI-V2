# Passation (handoff)

Dernière mise à jour : 2026-12-14.

## Réalisé

- Audit général de l'existant : `audits/AUDIT_EXISTANT_2026-12.md` (corrigé le
  2026-12-14 sur l'existence de `vps-mysql` chez GayeGuy).
- Audit mobile et tablette, statique : `audits/AUDIT_MOBILE_2026-12.md`.
- Prise en main : vérification des dépôts, branches et remotes ; lecture du
  cahier des charges v3.0.
- Mise en place de la documentation permanente (`docs/mobile-tablette/`).
- Outillage : agent `scribe` dont l'écriture est limitée par hook à
  `docs/mobile-tablette/` (DEC-003), utilisable à partir de la session suivante ;
  synthèse des règles dans `.claude/rules/mobile-tablette.md`. QA indépendant
  PASS le 2026-12-14 ; chargement réel en session non exécuté.
- 2026-12-14 — MTT-001 réalisé (sans contrôle par un tiers) : Docker local
  démarré, 69 migrations PostgreSQL absentes d'`initdb` jouées sur la base
  locale (128 tables, 18 rôles), 7 comptes de test locaux créés et connectés.
  Voir `BACKLOG.md`, TRV-013, TRV-014, RSK-009.

## Reste à faire (phase 1 — diagnostic réel)

1. MTT-001 Environnement local de diagnostic : réalisé le 2026-12-14.
2. MTT-003 Matrice de non-régression desktop (captures 1280 et 1440 avant toute modification).
3. MTT-002 Mesures à l'écran des écrans prioritaires par rôle.
4. MTT-004 Confronter l'audit mobile statique aux mesures.
5. TAB-001 Candidats au maître-détail en tablette.

Détail et critères d'acceptation : `BACKLOG.md`.

## Décisions prises

DEC-001 à DEC-009 validées le 2026-12-14 ; DEC-010 proposée (différée en
phase 3 après les mesures de la phase 1, arbitrage du 2026-12-14) ; DEC-011 à
DEC-013 en attente. Voir `DECISIONS.md`.

## Hypothèses de travail

- 2026-12-14 — Confirmé par le chef de projet : le collaborateur web est
  GayeGuy (Q-003 partiellement répondue). Restent ouverts : acceptation de PR
  depuis le fork, relecture, report des lots sur la ligne MySQL. Responsable
  pressenti des fiches WEB à transmettre : GayeGuy (pressenti) ; aucune fiche
  n'est passée à « Transmis ».
- La production réelle est inconnue, y compris du chef de projet (2026-12-14) :
  Render/Neon est qualifié de recette par le cahier des charges, la production
  cible est un VPS MySQL (décision D4 en attente). À poser à l'équipe (Q-001,
  Q-002). La phase 1 mesure la ligne PostgreSQL (`main` de GayeGuy), suffisante
  pour l'interface : les écrans sont communs aux deux lignes.

## Précautions

- Ne jamais accéder à Neon ni à la production (ni lecture, ni écriture).
  Travailler uniquement sur la base Docker locale, jetable.
- Zones de conflit avec le chantier web : `commandes.php`, `point_journalier.php`,
  `includes/groupes_config.php`, `pdg_overview.php`, `validation_stock_matin.php`,
  `templates/header.php` (TRV-011). Préférer du code neuf dans des fichiers neufs,
  branché par quelques lignes.
- Double ligne : tout lot mobile devra être reporté sur la ligne MySQL
  `RUTHAXELLE/stockapp` `vps-mysql` (TRV-004, RSK-001).
- DEC-007 : aucune mention d'un outil d'IA dans les commits (messages, trailers,
  auteur, noms de branches).
- Pas de push, pas de PR, pas de déploiement sans accord du chef de projet (DEC-004).
- `docker compose down -v` efface la base locale (volume) : il impose ensuite de
  rejouer les 69 migrations et de recréer les comptes de test, et il exige
  l'accord du chef de projet.
- Sur une base neuve, `initdb` ne charge que 53 fichiers SQL (TRV-013) :
  rejouer les migrations manquantes avant tout diagnostic, sinon des écrans
  récents sont en erreur et des rôles manquent.
- Sous Git Bash, un chemin `/sql/x.sql` passé à `docker compose exec … psql -f`
  est réécrit en `C:/Program Files/Git/sql/x.sql` : préfixer par
  `MSYS_NO_PATHCONV=1` et, dans une boucle, détacher stdin (`</dev/null`).

## Commandes utiles

```bash
# Environnement local (base locale uniquement)
docker compose up -d --build
docker compose ps
docker compose logs db

# Rejouer les migrations PostgreSQL absentes d'initdb (base locale uniquement),
# dans l'ordre de leur création dans Git. Les 69 fichiers = sql/*.sql
# moins ceux chargés par docker/initdb.sh, moins les fichiers MySQL
# (stockapp.sql, migration_stockapp_complet.sql, migration_articles_commandes.sql,
# migration_demandes_correction_saisie.sql, *_mysql.sql), les scripts recette_*
# et purge_equipements_informatique_20261001.sql (TRV-013).
export MSYS_NO_PATHCONV=1
git log --diff-filter=A --reverse --format= --name-only -- sql/ > ordre_sql.txt
# filtrer ordre_sql.txt selon la règle ci-dessus, puis pour chaque fichier f :
docker compose exec -T db psql -U postgres -d stockapp -v ON_ERROR_STOP=1 \
    -f "/$f" </dev/null
# (sql/ est monté en /sql dans le conteneur db : voir docker-compose.yml)

# Vérifier tables et rôles (attendu après migrations : 128 tables, 18 rôles)
docker compose exec -T db psql -U postgres -d stockapp -tAc \
    "SELECT count(*) FROM information_schema.tables WHERE table_schema='public' AND table_type='BASE TABLE'"
docker compose exec -T db psql -U postgres -d stockapp -tAc \
    "SELECT slug FROM roles ORDER BY slug"

# Comptes de test : suivre DEV_LOCAL.md (base locale uniquement)
# Tester la connexion d'un compte (méthode curl de DEV_LOCAL.md ; réponse
# attendue : JSON success:true ; mot de passe : voir DEV_LOCAL.md)
curl -s -c j.txt -o /dev/null http://localhost:8080/login.php
curl -s -b j.txt -c j.txt -H 'X-Requested-With: XMLHttpRequest' \
     -X POST -d 'email=<nom>.dev@local.test&password=<voir DEV_LOCAL.md>' \
     http://localhost:8080/login.php
curl -s -b j.txt -o /dev/null -w '%{http_code}\n' http://localhost:8080/index.php

# Divergence avec le dépôt de référence
git fetch upstream
git rev-list --left-right --count upstream/main...HEAD
```

## Tests à relancer

Aucun pour l'instant (aucun test automatisé dans le projet, aucune mesure faite).
Après toute reconstruction de la base locale : nombre de tables et de rôles,
puis connexion des 7 comptes de test (commandes ci-dessus).

## Prochaine action concrète

2026-12-14 — Dans une nouvelle session (`claude --agent orchestrator`), suivre
la procédure de reprise (README §reprise), vérifier que `scribe` figure parmi
les agents disponibles et qu'un essai d'écriture hors de `docs/mobile-tablette/`
est refusé, vérifier que les conteneurs tournent (`docker compose ps`) et que la
base locale compte 128 tables, puis lancer MTT-003.

Références Git : branche `docs/mobile-tablette`, commits locaux `8946b40`
(outillage) et `bb0d83d` (documentation), non poussés ; `upstream/main` =
`954feea`.

MTT-003 : établir `MATRICE_NON_REGRESSION.md` et capturer les parcours desktop
de référence par rôle en 1280 et 1440 px, avant toute modification du code.
Ensuite seulement MTT-002 (mesures à l'écran ; script hors du dépôt, Node et
Playwright déjà disponibles sur le poste).
