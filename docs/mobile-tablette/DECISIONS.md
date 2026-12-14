# Décisions du chantier

Statuts autorisés : Proposée, En attente, Validée, Rejetée, Remplacée.
Un identifiant n'est jamais réutilisé. Une décision remplacée reste dans le
fichier avec le statut « Remplacée » et un renvoi vers la nouvelle.

## Synthèse

| ID | Titre | Statut | Date | Décideur |
|---|---|---|---|---|
| DEC-001 | Organisation documentaire allégée | Validée | 2026-12-14 | Chef de projet |
| DEC-002 | Persistance des directives | Validée | 2026-12-14 | Chef de projet |
| DEC-003 | Agent `scribe` limité à `docs/mobile-tablette/` | Validée | 2026-12-14 | Chef de projet |
| DEC-004 | Organisation Git (remotes, branches, push, PR) | Validée | 2026-12-14 | Chef de projet |
| DEC-005 | Autorisation de la phase 1 en local | Validée | 2026-12-14 | Chef de projet |
| DEC-006 | Questions via l'outil de questions interactives | Validée | 2026-12-14 | Chef de projet |
| DEC-007 | Aucune mention d'outil d'IA dans les commits | Validée | 2026-12-14 | Chef de projet |
| DEC-008 | Identité Git locale au dépôt | Validée | 2026-12-14 | Chef de projet |
| DEC-009 | Commit `8b992d3` laissé tel quel | Validée | 2026-12-14 | Chef de projet |
| DEC-010 | Pondérations de la matrice de décision d'architecture | Proposée | 2026-12-14 | Chef de projet (phase 3, après mesures de la phase 1) |
| DEC-011 | Technologie mobile | En attente | 2026-12-14 | Chef de projet (phase 3) |
| DEC-012 | Orientation SGI | En attente | 2026-12-14 | Chef de projet (phase 3) |
| DEC-013 | Moteur de base cible | En attente | 2026-12-14 | Chef de projet (phase 3) |

---

## DEC-001 — Organisation documentaire allégée

- **Contexte** : la directive prévoit de nombreux documents ; les créer tous
  d'emblée produirait des fichiers vides et vite périmés.
- **Décision** : la documentation du chantier vit dans `docs/mobile-tablette/`.
  Un document n'est créé que lorsque sa phase arrive. Les audits de départ sont
  déplacés dans `docs/mobile-tablette/audits/`.
- **Alternatives écartées** : création immédiate de l'arborescence complète ;
  documentation à la racine de `docs/` mêlée aux documents du projet.
- **Conséquences** : le README liste les documents futurs avec leur phase de
  création ; aucun fichier vide.
- **Historique** : 2026-12-14 — Validée par le chef de projet.

## DEC-002 — Persistance des directives

- **Contexte** : les consignes doivent survivre d'une session à l'autre, et
  `CLAUDE.md` est un fichier commun au dépôt de référence.
- **Décision** : texte intégral dans `DIRECTIVE_MAITRE.md` ; synthèse chargée à
  chaque session dans `.claude/rules/mobile-tablette.md` ; section de renvoi
  ajoutée à la fin de `CLAUDE.md`, dans le fork uniquement. La correction des
  inexactitudes de `CLAUDE.md` est un sujet transverse (TRV-009).
- **Alternatives écartées** : réécrire `CLAUDE.md` (fichier commun, conflit avec
  le collaborateur web) ; ne conserver que le texte intégral (trop long pour être
  chargé à chaque session).
- **Conséquences** : la section ajoutée à `CLAUDE.md` ne doit pas être
  proposée telle quelle au dépôt de référence sans arbitrage.
- **Historique** : 2026-12-14 — Validée par le chef de projet.

## DEC-003 — Agent `scribe` limité à `docs/mobile-tablette/`

- **Contexte** : les registres doivent être tenus au fil de l'eau sans risque de
  modification du code applicatif.
- **Décision** : un agent `scribe` tient la documentation ; un hook limite son
  écriture à `docs/mobile-tablette/`. Utilisable à partir de la session suivante.
- **Alternatives écartées** : laisser chaque agent écrire dans la documentation
  sans restriction.
- **Conséquences** : les mises à jour de registres passent par `scribe`.
- **Historique** : 2026-12-14 — Validée par le chef de projet.

## DEC-004 — Organisation Git

- **Contexte** : le chef de projet n'a qu'un droit de lecture sur le dépôt de
  référence `GayeGuy/ERP-EMUCI-V2` ; il contribue par fork et PR. Aucune PR n'a
  jamais été ouverte sur le dépôt de référence.
- **Décision** :
  - remote `upstream` = GayeGuy, `origin` = fork `adonko3xBitters` ;
  - branches de chantier : `docs/mobile-tablette`, `feature/mobile-…`,
    `feature/tablet-…`, `fix/mobile-…` ;
  - commits locaux autonomes autorisés sur ces branches ;
  - push vers le fork et PR vers GayeGuy uniquement avec l'accord du chef de projet ;
  - les branches de PR sont tirées de `upstream/main`, pour ne pas embarquer
    l'outillage du fork sans le vouloir ;
  - jamais de force push, de reset ni de merge non autorisé.
- **Alternatives écartées** : travailler sur `main` du fork ; tirer les branches
  de PR du `main` du fork.
- **Conséquences** : chaque lot proposé au dépôt de référence est rebâti sur
  `upstream/main` ; le circuit de PR reste à établir (Q-003, RSK-004).
- **Historique** : 2026-12-14 — Validée par le chef de projet.

## DEC-005 — Autorisation de la phase 1 en local

- **Contexte** : l'audit mobile est statique ; il faut mesurer à l'écran.
- **Décision** : phase 1 autorisée avec Docker local, comptes de test locaux,
  mesures au navigateur automatisé, sur une base locale jetable, sans accès à
  Neon ni à la production.
- **Alternatives écartées** : mesurer sur Render/Neon (environnement partagé,
  données réelles possibles).
- **Conséquences** : les mesures sont des simulations de viewport, à distinguer
  des essais sur appareil réel.
- **Historique** : 2026-12-14 — Validée par le chef de projet.

## DEC-006 — Questions via l'outil de questions interactives

- **Contexte** : limiter les interruptions du chef de projet.
- **Décision** : toutes les questions au chef de projet passent par l'outil de
  questions interactives, regroupées.
- **Alternatives écartées** : questions au fil du texte.
- **Conséquences** : les questions sont consignées dans `QUESTIONS_OUVERTES.md`
  et posées par lots.
- **Historique** : 2026-12-14 — Validée par le chef de projet.

## DEC-007 — Aucune mention d'outil d'IA dans les commits

- **Contexte** : règle du chef de projet pour l'historique partagé.
- **Décision** : aucune mention de « Claude », « Anthropic » ou d'un outil d'IA
  dans les textes de commit : messages, trailers (dont `Co-Authored-By`),
  auteur, noms de branches. Les chemins `.claude/` et `CLAUDE.md` restent
  versionnables.
- **Alternatives écartées** : trailers d'attribution automatiques.
- **Conséquences** : tout trailer d'attribution proposé par défaut par
  l'outillage est retiré.
- **Historique** : 2026-12-14 — Validée par le chef de projet.

## DEC-008 — Identité Git locale au dépôt

- **Contexte** : les commits doivent être attribués au compte du chef de projet.
- **Décision** : identité Git configurée localement au dépôt : `adonko3xBitters`
  avec l'adresse noreply GitHub du compte.
- **Alternatives écartées** : identité globale de la machine.
- **Conséquences** : aucune adresse personnelle dans l'historique.
- **Historique** : 2026-12-14 — Validée par le chef de projet.

## DEC-009 — Commit `8b992d3` laissé tel quel

- **Contexte** : le commit d'outillage multi-agents est déjà sur le fork.
- **Décision** : pas de réécriture d'historique ; le commit est laissé tel quel.
- **Alternatives écartées** : réécriture et force push.
- **Conséquences** : les branches de PR étant tirées de `upstream/main`
  (DEC-004), ce commit n'est pas embarqué par défaut.
- **Historique** : 2026-12-14 — Validée par le chef de projet.

## DEC-010 — Pondérations de la matrice de décision d'architecture

- **Contexte** : la phase 3 comparera les scénarios d'architecture A à F
  (directive complémentaire §7) ; la grille doit être fixée avant l'étude.
- **Décision proposée** (total 100) :

  | Critère | Poids |
  |---|---|
  | Continuité | 12 |
  | Risque de migration | 10 |
  | Maintenabilité | 10 |
  | Sécurité | 10 |
  | Mobilité | 10 |
  | Évolutivité SGI | 10 |
  | Compétences | 8 |
  | Coûts | 8 |
  | Délai de mise à disposition | 8 |
  | Interopérabilité | 5 |
  | Exploitation | 4 |
  | Performance | 3 |
  | Scalabilité | 2 |

  Justification : performance et scalabilité basses faute de problème mesuré et
  vu la faible charge (21 sites) ; à réévaluer après les mesures de la phase 1.
- **Alternatives écartées** : À compléter.
- **Conséquences** : grille utilisée en phase 3 (`ETUDE_COMPARATIVE.md`).
- **Historique** :
  - 2026-12-14 — Proposée.
  - 2026-12-14 — Le chef de projet décide explicitement de différer : reste
    « Proposée », à trancher en phase 3 après les mesures de la phase 1.

## DEC-011 — Technologie mobile

- **Contexte** : options envisagées (PWA, React Native, Flutter, front web
  dédié) ; l'application native est hors périmètre du cahier des charges v3.0 (§11).
- **Décision** : À trancher en phase 3.
- **Alternatives écartées** : À compléter.
- **Conséquences** : prérequis commun probable : ARCH-002 (API v1). Hypothèse.
- **Historique** : 2026-12-14 — En attente.

## DEC-012 — Orientation SGI

- **Contexte** : l'ERP doit pouvoir évoluer vers un SGI ; trois orientations :
  faire évoluer l'ERP, nouveau socle, ou systèmes interopérables.
- **Décision** : À trancher en phase 3 (piste de travail : ARCH-007).
- **Alternatives écartées** : À compléter.
- **Conséquences** : À compléter.
- **Historique** : 2026-12-14 — En attente.

## DEC-013 — Moteur de base cible

- **Contexte** : double ligne PostgreSQL (`GayeGuy/ERP-EMUCI-V2` `main`) et MySQL
  (`RUTHAXELLE/stockapp` `vps-mysql`) ; production cible VPS MySQL selon le
  cahier des charges (décision D4 en attente).
- **Décision** : À trancher en phase 3 : PostgreSQL, MySQL, ou les deux.
- **Alternatives écartées** : À compléter.
- **Conséquences** : dépend de Q-002 ; conditionne ARCH-005.
- **Historique** : 2026-12-14 — En attente.
