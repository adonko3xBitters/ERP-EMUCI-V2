# État actuel du chantier

Dernière mise à jour : 2026-12-14.

## Phase

| Phase | État |
|---|---|
| Phase 0 — Prise en main | Terminée (2026-12-14) |
| Phase 1 — Diagnostic réel (mesures à l'écran) | En cours (depuis le 2026-12-14, DEC-005) |
| Phases 2 à 9 | Non commencées |

## Dernière tâche réalisée

MTT-001 (environnement local de diagnostic), statut « Réalisé » le 2026-12-14,
sans contrôle par un tiers : conteneurs `app` (8080) et `db` (55432) démarrés ;
`initdb` ne charge que 53 fichiers SQL (103 tables), les 69 migrations
PostgreSQL manquantes ont été jouées sur la base locale uniquement (128 tables,
18 rôles) ; 7 comptes de test locaux créés selon `DEV_LOCAL.md`, connexion
réussie pour chacun. Détail et preuves : `BACKLOG.md`.

Tâche précédente (phase 0) : mise en place de la documentation permanente du chantier dans
`docs/mobile-tablette/` (README, état, passation, décisions, questions,
risques, journal, backlog, registres WEB, TRV et ARCH), déplacement des deux
audits dans `audits/`, création de `.claude/rules/mobile-tablette.md` et ajout
d'une section de renvoi à la fin de `CLAUDE.md`.

## Prochaine tâche

MTT-003 (matrice de non-régression desktop, captures 1280 et 1440 px avant
toute modification), puis MTT-002 (mesures à l'écran par rôle). Voir
`BACKLOG.md` et `HANDOFF.md`.

Prochaine action concrète (arbitrage du 2026-12-14) : dans une nouvelle
session, suivre la procédure de reprise (README §reprise), vérifier que
`scribe` figure parmi les agents disponibles et qu'un essai d'écriture hors de
`docs/mobile-tablette/` est refusé, vérifier que les conteneurs tournent
(`docker compose ps`) et que la base locale compte 128 tables, puis lancer
MTT-003.

## Décisions en attente

| ID | Sujet | Statut |
|---|---|---|
| DEC-010 | Pondérations de la matrice de décision d'architecture | Proposée (différée en phase 3, après mesures de la phase 1 — 2026-12-14) |
| DEC-011 | Technologie mobile | En attente (phase 3) |
| DEC-012 | Orientation SGI | En attente (phase 3) |
| DEC-013 | Moteur de base cible | En attente (phase 3) |

Détail : `DECISIONS.md`.

## Questions ouvertes

Sept questions ouvertes (Q-001, Q-002, Q-004 à Q-008) et une partiellement
répondue (Q-003 : le collaborateur web est GayeGuy ; circuit de PR et report
sur la ligne MySQL encore ouverts, 2026-12-14). La plus structurante reste Q-001
(où travaillent réellement les utilisateurs) : inconnu du chef de projet au
2026-12-14, à poser à l'équipe ; la phase 1 mesure la ligne PostgreSQL (`main`
de GayeGuy), suffisante pour l'interface. Détail : `QUESTIONS_OUVERTES.md`.

## Risques actifs principaux

- RSK-001 double maintenance PostgreSQL / MySQL sur deux dépôts.
- RSK-003 aucun test sur des flux qui déduisent du stock.
- RSK-005 pas de CSRF et état des secrets inconnu avant ouverture terrain.
- RSK-009 diagnostic sur des données peu volumineuses, non représentatives du
  terrain (ajouté le 2026-12-14).

## Nouveaux sujets transverses (2026-12-14)

- TRV-013 `docker/initdb.sh` : liste de migrations en dur, non à jour
  (53 chargées, 69 PostgreSQL manquantes) — P1, Identifié.
- TRV-014 nombre de tables : cahier des charges (114 / 133) contre base locale
  (103 / 128) — P3, À qualifier.

## Outillage

Agent `scribe` (DEC-003) : QA indépendant PASS le 2026-12-14 ; chargement réel
en session non exécuté (disponible à partir de la prochaine session ; le chef
de projet ouvre une nouvelle session avant MTT-003 pour le vérifier). Limite
acceptée : la preuve d'écriture du contrat de sortie est heuristique (voir
`.claude/ORCHESTRATION.md`).

Détail : `RISQUES.md`.

## Tests

- Aucun test automatisé dans le projet.
- Environnement local vérifié le 2026-12-14 (MTT-001) : connexion des 7 comptes
  de test et accueil en HTTP 200 pour chacun.
- Aucune mesure à l'écran réalisée à ce jour : les chiffres de
  `audits/AUDIT_MOBILE_2026-12.md` proviennent d'une analyse statique du code.

## Blocages

Aucun blocage pour démarrer la phase 1. Les questions Q-001 à Q-008 conditionnent
les phases 2 et 3, pas la phase 1.

## Références Git

| Élément | Valeur |
|---|---|
| Branche de travail | `docs/mobile-tablette` |
| Commits locaux de la branche (non poussés) | `8946b40` (outillage), `bb0d83d` (documentation) |
| `upstream/main` (GayeGuy) | `954feea` |
| `main` du fork (`origin`) | `8b992d3` (= `upstream/main` + 1 commit d'outillage) |
| Ligne MySQL active | `RUTHAXELLE/stockapp`, branche `vps-mysql` |
