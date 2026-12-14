# État actuel du chantier

Dernière mise à jour : 2026-12-14.

## Phase

| Phase | État |
|---|---|
| Phase 0 — Prise en main | Terminée (2026-12-14) |
| Phase 1 — Diagnostic réel (mesures à l'écran) | En cours (depuis le 2026-12-14, DEC-005) |
| Phases 2 à 9 | Non commencées |

## Dernière tâche réalisée

Conservation de l'outil de capture (2026-12-14, DEC-017) : `capture.js`,
`analyse.js` et `README.md` conservés sous `docs/mobile-tablette/outils/` ;
chemins propres au poste retirés, garde 0 (`BASE_URL` limité à
`localhost`/`127.0.0.1`, sorties non versionnées hors dépôt) et option
`--a-sec` ajoutées, logique de capture inchangée ; colonne `commit` du
manifeste désormais alignée sur `HEAD` (forçable par `COMMIT`). **QA
indépendante PASS (6/6)** ; aucune capture complète relancée ; 66 SHA-256 de
la référence recontrôlés intacts. RSK-010 → Maîtrisé. Trois écarts LOW
acceptés, non corrigés : MTT-005 (P3).

Tâche précédente : MTT-003 (matrice de non-régression desktop initiale), « Réalisé » le
2026-12-14, **QA indépendante PASS (10/10 critères)** ; reviewer non lancé
(optionnel : aucun code, SQL ni droit modifié). Résultats : 316 captures à 1280
et 1440 px (106 versionnées, 17,8 Mio, dans `rapports/MTT-003_2026-12-14/` ;
210 hors dépôt, DEC-014) ; 0 erreur PHP ; 0 débordement horizontal du
document ; 10 requêtes POST bloquées par la garde ; aucune écriture métier en
base. Arbitrages DEC-014 à DEC-016. Anomalies préexistantes : WEB-005 (cause
confirmée par la QA), WEB-006 ; constat en marge de la QA : WEB-007 (à
qualifier, habilitations). Détail : `MATRICE_NON_REGRESSION.md`, `BACKLOG.md`.

Tâche antérieure : MTT-001 (environnement local de diagnostic), statut « Réalisé » le 2026-12-14,
sans contrôle par un tiers : conteneurs `app` (8080) et `db` (55432) démarrés ;
`initdb` ne charge que 53 fichiers SQL (103 tables), les 69 migrations
PostgreSQL manquantes ont été jouées sur la base locale uniquement (128 tables,
18 rôles) ; 7 comptes de test locaux créés selon `DEV_LOCAL.md`, connexion
réussie pour chacun. Détail et preuves : `BACKLOG.md`.

Tâche antérieure (phase 0) : mise en place de la documentation permanente du chantier dans
`docs/mobile-tablette/` (README, état, passation, décisions, questions,
risques, journal, backlog, registres WEB, TRV et ARCH), déplacement des deux
audits dans `audits/`, création de `.claude/rules/mobile-tablette.md` et ajout
d'une section de renvoi à la fin de `CLAUDE.md`.

## Prochaine tâche

Mise à jour du 2026-12-14 (après conservation de l'outil de capture, DEC-017) :
**MTT-002** — mesures à l'écran par rôle en viewport mobile et tablette, à
partir de `docs/mobile-tablette/outils/capture.js` (mode d'emploi :
`outils/README.md` ; lancer `--a-sec` d'abord ; fixer un `CAPTURE_DOSSIER`
distinct pour ne pas écraser la référence de MTT-003). L'outil est conçu pour
les captures desktop (1280 et 1440 px) : largeurs mobile/tablette et relevés
de MTT-002 à mettre en place. Voir `BACKLOG.md` et `HANDOFF.md`.

Historique : action précédente « conserver `capture.js` » réalisée le
2026-12-14 (DEC-017). Texte antérieur conservé ci-dessous.

Mise à jour du 2026-12-14 (après MTT-003) : MTT-002 (mesures à l'écran par
rôle). Prochaine action concrète : conserver le script de capture `capture.js`
hors du scratchpad de session (emplacement à décider par le chef de projet,
RSK-010), puis lancer MTT-002. Voir `BACKLOG.md` et `HANDOFF.md`.

Historique : la prochaine action précédente (reprise en nouvelle session,
vérification de `scribe`, `docker compose ps`, 128 tables, puis MTT-003) a été
menée le 2026-12-14.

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
- RSK-010 matrice de non-régression non rejouable (script de capture
  éphémère) : **Maîtrisé le 2026-12-14** — script conservé dans
  `outils/` (DEC-017, QA PASS 6/6) ; écarts LOW résiduels : MTT-005.

## Nouveaux sujets transverses (2026-12-14)

- TRV-013 `docker/initdb.sh` : liste de migrations en dur, non à jour
  (53 chargées, 69 PostgreSQL manquantes) — P1, Identifié.
- TRV-014 nombre de tables : cahier des charges (114 / 133) contre base locale
  (103 / 128) — P3, À qualifier.

## Nouveaux sujets web desktop (2026-12-14, MTT-003)

- WEB-005 exception JS au chargement d'`equipements.php` — Identifié, cause
  confirmée par la QA (script non conditionné sur un élément réservé aux droits
  de création ou modification).
- WEB-006 tableau de `reception_site.php` coupé à droite — Identifié, contrôlé
  par la QA.
- WEB-007 `pdg_overview` accessible à `magasinier_entrepot` malgré
  `can_read = 0` — À qualifier ; habilitations, toute correction exige l'accord
  du chef de projet.

Aucune fiche transmise.

## Outillage

Agent `scribe` (DEC-003) : QA indépendant PASS le 2026-12-14 ; chargement réel
en session non exécuté (disponible à partir de la prochaine session ; le chef
de projet ouvre une nouvelle session avant MTT-003 pour le vérifier). Limite
acceptée : la preuve d'écriture du contrat de sortie est heuristique (voir
`.claude/ORCHESTRATION.md`).

Contrôle d'outillage de la session du 2026-12-14 :
- garde-fou Bash du `scribe` vu en action en session réelle (refus d'une
  redirection hors périmètre) ;
- hook d'écriture vérifié par exécution manuelle du script avec des entrées
  JSON : refus pour `docs/` et `CLAUDE.md`, autorisation pour
  `docs/mobile-tablette/` ;
- limite connue : le `scribe` ne peut pas supprimer de fichier (`rm` refusé).

Outillage de capture (MTT-003) : installation de Playwright refusée par le
garde-fou dépendances ; pilotage direct du Chromium en cache par le protocole
DevTools (script Node sans dépendance `capture.js`, dans le scratchpad de
session, RSK-010). Depuis le 2026-12-14 : conservé dans le dépôt sous
`docs/mobile-tablette/outils/` (DEC-017, QA PASS 6/6), sans dépendance npm.

Détail : `RISQUES.md`.

## Tests

- Aucun test automatisé dans le projet.
- Environnement local vérifié le 2026-12-14 (MTT-001) : connexion des 7 comptes
  de test et accueil en HTTP 200 pour chacun.
- Matrice de non-régression desktop établie le 2026-12-14 (MTT-003, QA PASS) :
  référence à rejouer après chaque lot (`MATRICE_NON_REGRESSION.md`).
- Aucune mesure mobile ou tablette réalisée à ce jour : les chiffres de
  `audits/AUDIT_MOBILE_2026-12.md` proviennent d'une analyse statique du code
  (MTT-002 à faire).

## Blocages

Aucun blocage pour démarrer la phase 1. Les questions Q-001 à Q-008 conditionnent
les phases 2 et 3, pas la phase 1.

## Références Git

| Élément | Valeur |
|---|---|
| Branche de travail | `docs/mobile-tablette` |
| HEAD (2026-12-14) | `6799951` |
| Commits locaux de la branche (non poussés) | `8946b40` (outillage), `bb0d83d` (documentation), `6799951` (arbitrages du 14/12 et préparation de la reprise) |
| Non commité au 2026-12-14 (rien commité ni poussé pour MTT-003) | modifiés : `DECISIONS.md`, `SUIVI_WEB_DESKTOP.md` et les autres fichiers de documentation mis à jour à la clôture de MTT-003 ; non suivis à committer : `MATRICE_NON_REGRESSION.md`, `rapports/MTT-003_2026-12-14/` |
| Mise à jour du 2026-12-14 (fin de session) | fichiers de la session (documentation, `MATRICE_NON_REGRESSION.md`, `rapports/MTT-003_2026-12-14/`, `outils/`) committés sur `docs/mobile-tablette` : commit local du 2026-12-14, non poussé (DEC-017) ; hash non consigné ici |
| `upstream/main` (GayeGuy) | `954feea` |
| `main` du fork (`origin`) | `8b992d3` (= `upstream/main` + 1 commit d'outillage) |
| Ligne MySQL active | `RUTHAXELLE/stockapp`, branche `vps-mysql` |
