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
| DEC-011 | Technologie mobile | Validée — application native en **Flutter** (2026-12-25) | 2026-12-14 (mises à jour 2026-12-24, 2026-12-25) | Donneur d'ordre (orientation) ; chef de projet (choix technologique) |
| DEC-012 | Orientation SGI | En attente | 2026-12-14 | Chef de projet (phase 3) |
| DEC-013 | Moteur de base cible | En attente | 2026-12-14 | Chef de projet (phase 3) |
| DEC-014 | Stockage des captures de MTT-003 | Validée | 2026-12-14 | Chef de projet |
| DEC-015 | `superadmin` limité à 5 parcours témoins dans MTT-003 | Validée | 2026-12-14 | Chef de projet |
| DEC-016 | Vue des corrections du coordinateur acceptée vide dans MTT-003 | Validée | 2026-12-14 | Chef de projet |
| DEC-017 | Script de capture conservé dans le dépôt (`outils/`) | Validée | 2026-12-14 | Chef de projet |
| DEC-018 | Branche locale rebasée sur `upstream/main` : rien poussé, fork laissé à `983a96b` | Validée ; remplacée par DEC-029 pour le sort de la branche du fork (2026-12-26) | 2026-12-24 | Chef de projet |
| DEC-019 | Plan « Mesurer l'existant » : full focus mobile et tablette, étapes 0 à 6 | Validée (étapes 0 à 3 lancées ; étape 3 = cadrage natif et MTT-002 allégé confirmés le 2026-12-25) | 2026-12-24 (mise à jour 2026-12-25) | Chef de projet |
| DEC-020 | Stockage du rejeu MTT-006 : captures, manifeste et comparaison versionnés ; images de différence hors dépôt ; commit local autorisé | Validée | 2026-12-25 | Chef de projet |
| DEC-021 | Script de comparaison `compare.js` conservé dans `outils/` | Validée | 2026-12-25 | Chef de projet |
| DEC-022 | Application native : avancer sans confirmation écrite préalable du donneur d'ordre ; échéance V1 au 2027-01-04 | Validée | 2026-12-25 | Chef de projet |
| DEC-023 | Périmètre V1 de l'application : coordinateur de site, livreur, magasinier | Validée | 2026-12-25 | Chef de projet |
| DEC-024 | Application développée par le chantier ; Android d'abord (téléphone et tablette) | Validée | 2026-12-25 | Chef de projet |
| DEC-025 | Code de l'application dans un dépôt séparé `emuci-mobile` | Validée | 2026-12-25 | Chef de projet |
| DEC-026 | Démarche : écrans d'abord sur données simulées, derrière une couche d'accès conforme au futur `/api/v1` | Validée | 2026-12-25 | Chef de projet |
| DEC-027 | Application : barre du bas du coordinateur réduite à 4 entrées sous 412 dp | Validée (décision d'implémentation, non structurante) | 2026-12-26 | Orchestrateur |
| DEC-028 | Application : dépendances `image_picker` et `mobile_scanner`, permission Android CAMERA, canal d'ouverture des réglages | Validée (2026-12-26, en attendant l'essai sur téléphone réel ; Proposée auparavant) | 2026-12-26 | Chef de projet |
| DEC-029 | Mise à jour de la branche du fork `docs/mobile-tablette` par force push `--force-with-lease` : exception explicitement autorisée à « jamais de force push » | Validée | 2026-12-26 | Chef de projet |
| DEC-030 | Application : déverrouillage par le moyen du téléphone (`local_auth`) | Validée (implémentée `d566ec9`, essai réel PASS 2026-12-26) | 2026-12-26 | Chef de projet |
| DEC-031 | Application : animations riches mais utiles ; messages écrits (pas de synthèse vocale) ; vouvoiement | Validée | 2026-12-26 | Chef de projet |
| DEC-032 | Application : rappels locaux sur le téléphone et bip au scan avant la démonstration | Validée | 2026-12-26 | Chef de projet |
| DEC-033 | Application : dépendances `audioplayers`, `flutter_local_notifications`, `timezone` (et version de `local_auth`) | Validée | 2026-12-26 | Chef de projet |
| DEC-034 | Application : palette du logo (bleu nuit `#131F37`, orange `#EF8506` en accent) ; web non concerné | Validée | 2026-12-26 | Chef de projet |
| DEC-035 | Application : règles du point du jour (réponse à Q-012) — ordre 9h → 13h → 18h, journée sans production, point rejeté = fait | Validée (à réarbitrer avec l'ERP, Q-013) | 2026-12-26 | Chef de projet |
| DEC-036 | Application : icône monogramme « Ei » tirée du logo | Proposée (choix de l'agent, à confirmer) | 2026-12-26 | Chef de projet (confirmation attendue) |
| DEC-037 | Application : réglage du verrou conservé à la déconnexion, remis à faux si le téléphone n'a plus de code | Validée (décision d'implémentation) | 2026-12-26 | Orchestrateur |
| DEC-038 | Application : six profils supplémentaires (superviseur d'opération, GSB, gestionnaire d'opération, gestionnaire de stock, superviseur achat, lecteur/PDG) et leurs fonctions ; « aucune régression » | Validée (demande et arbitrages du chef de projet ; arbitrages d'implémentation de l'orchestrateur signalés comme tels) | 2026-12-26/27 | Chef de projet (arbitrages d'implémentation : orchestrateur) |
| DEC-039 | Application (D3, alignement ERP) : point 18h sans écart validé et stock déduit une fois ; avec écart, attente du superviseur sans déduction ; la validation du superviseur déduit | Validée (2026-12-27, confirmée par le chef de projet, Q-014 ; Proposée auparavant) | 2026-12-27 | Chef de projet |
| DEC-040 | API mobile dans `api-mobile/v1/` sans modifier le code existant : réutilisation de `can()`, `current_user()`, `auth_login()` derrière une session en mémoire sans cookie ; API éteinte par défaut (`API_MOBILE_ENABLED=1`) ; Docker local + tables `api_tokens` et `api_idempotence` (PostgreSQL seulement) ; écritures L2+ par PR d'extraction proposée au mainteneur ; faiblesses du code existant consignées comme propositions d'amélioration | Validée | 2026-12-27 | Chef de projet (branche : voir fiche) |
| DEC-041 | API mobile : règle mixte de réutilisation — fonctions existantes de `includes/` appelées pour les règles sensibles, requêtes propres pour les lectures simples, copie documentée (`@source fichier:ligne@commit`) quand la règle est enfermée dans une page, scénarios de comparaison web/API relancés après chaque mise à jour depuis `upstream` | Validée | 2026-12-28 | Chef de projet |
| DEC-042 | Essais de l'API mobile : appareil relié à l'API locale par `adb reverse` ; comptes de test locaux sur le domaine `emu-ci.test` ; migrations manquantes appliquées à la base Docker locale | Validée | 2026-12-28 | Chef de projet |
| DEC-043 | Application ↔ API : libellé d'appareil = modèle réel ; rotation stricte des jetons sans fenêtre de grâce, renouvellement sérialisé côté application (réponse à Q-013 point 13) | Validée | 2026-12-28 | Chef de projet |
| DEC-044 | API mobile, lot L1 : blocage de saisie par copie documentée + PR d'extraction à proposer au mainteneur ; 4 lectures de l'accueil coordinateur ajoutées ; historique des points par mois ; notifications lues par utilisateur (`api_notifications_lues`), web inchangé | Validée | 2026-12-28 | Chef de projet |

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
  2026-12-24 — Note : sur la branche locale `docs/mobile-tablette`, rebasée le
  2026-12-24 sur `upstream/main` (DEC-018), ce commit porte désormais
  l'identifiant `5575ee3` ; l'identifiant `8b992d3` reste celui du fork.
  2026-12-26 — Note : depuis le rebase du 2026-12-26, ce commit porte
  localement l'identifiant `ed91d18`. Son message (« Système multi-agents
  … ») contient le nom d'un outil, contrairement à DEC-007 : écart
  préexistant au chantier, non réécrit (pas de réécriture d'historique). La
  mise à jour du fork autorisée par DEC-029 publie son équivalent local.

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
  - **Mise à jour du 2026-12-24 — orientation** : le chef de projet a reçu
    l'instruction de faire un « full focus sur l'app mobile et tablette » ; il
    précise que « app » signifie, pour le donneur d'ordre, une **application
    native**. L'orientation « application native » est donc retenue.
  - **Restent à décider** (note de cadrage à produire, étape 3 de DEC-019 ;
    BACKLOG MTT-007) : la technologie précise (Flutter, React Native, natif
    Kotlin + Swift, …) ; l'architecture de l'API côté ERP (lien DEC-012, SGI ;
    ARCH-002 ; TRV-015) ; l'authentification par jeton ; le besoin hors ligne
    (Q-009). Aucun choix technologique n'est fait à ce jour.
- **Alternatives écartées** : À compléter (le web adaptatif et la PWA ne sont
  pas formellement écartés : le web adapté reste le repli mesuré par MTT-002).
- **Conséquences** : prérequis commun probable : ARCH-002 (API v1). Hypothèse.
  Depuis le 2026-12-24 : une application native suppose une API côté ERP
  (backend commun, authentification, sécurité : sujet transverse TRV-015,
  accord requis). Point d'attention : le cahier des charges v3.0 (§11) range
  l'application native hors périmètre ; l'alignement est à confirmer (Q-009).
- **Historique** : 2026-12-14 — En attente.
  2026-12-24 — Orientation « application native » donnée par le donneur
  d'ordre, transmise par le chef de projet ; statut : En attente (orientation
  validée, choix technologique en attente).
  2026-12-25 — Note de cadrage MTT-007 produite (`NOTE_CADRAGE_APP_NATIVE.md`,
  grille comparative Flutter / React Native / natif). **Choix technologique
  tranché par le chef de projet : Flutter** (question posée via l'outil de
  questions, échéance au 2027-01-04, aucun SDK Android sur le poste à la date
  de la question). Statut : En attente → **Validée**. Décisions associées du
  même jour : DEC-022 (avancer sans confirmation écrite, échéance), DEC-023
  (périmètre V1), DEC-024 (équipe, Android d'abord), DEC-025 (dépôt séparé),
  DEC-026 (données simulées). Restent ouverts : architecture de l'API côté ERP
  (TRV-015, ARCH-002, DEC-012), hors ligne (Q-009), distribution (Q-009).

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

## DEC-014 — Stockage des captures de MTT-003

- **Contexte** : la matrice de non-régression desktop (MTT-003) a produit 316
  captures PNG ; il fallait décider lesquelles versionner.
- **Décision** : les captures des parcours prioritaires sont versionnées dans
  `docs/mobile-tablette/rapports/MTT-003_2026-12-14/` (106 PNG, 17,8 Mio) ; les
  captures des pages de menu (210 PNG) sont conservées hors dépôt, dans le
  dossier local `../captures/MTT-003_2026-12-14/` (dossier frère du dépôt). Le
  manifeste versionné référence les deux emplacements (colonne `emplacement`).
- **Alternatives écartées** : À compléter.
- **Conséquences** : les preuves des pages de menu ne sont pas disponibles
  depuis le dépôt ; leur intégrité se contrôle par les SHA-256 du manifeste.
- **Historique** : 2026-12-14 — Validée par le chef de projet.

## DEC-015 — `superadmin` limité à 5 parcours témoins dans MTT-003

- **Contexte** : périmètre des captures du rôle `superadmin` dans le plan de
  MTT-003. Motif détaillé : À compléter.
- **Décision** : pour MTT-003, le `superadmin` est limité à 5 parcours témoins
  (accueil et tableau de bord, utilisateurs, modale « Nouvel utilisateur »,
  permissions, journal d'audit) ; pas de capture de ses pages de menu.
- **Alternatives écartées** : À compléter.
- **Conséquences** : `MATRICE_NON_REGRESSION.md`, lignes NR-033 à NR-037 ;
  NR-044 « non exécuté ».
- **Historique** : 2026-12-14 — Validée par le chef de projet.

## DEC-016 — Vue des corrections du coordinateur acceptée vide dans MTT-003

- **Contexte** : dans les données locales, la vue des corrections côté
  coordinateur de site ne contient aucun élément.
- **Décision** : la vue des corrections du coordinateur est acceptée vide comme
  référence pour MTT-003.
- **Alternatives écartées** : À compléter.
- **Conséquences** : le rendu de cette vue avec des corrections n'est pas
  couvert par la référence (limite consignée dans `MATRICE_NON_REGRESSION.md`).
- **Historique** : 2026-12-14 — Validée par le chef de projet.

## DEC-017 — Script de capture conservé dans le dépôt (`outils/`)

- **Contexte** : le script de capture qui a produit la référence de MTT-003
  n'existait que dans le scratchpad de session, éphémère (RSK-010) ;
  l'emplacement de conservation était à décider par le chef de projet.
- **Décision** : le script est conservé dans le dépôt, sous
  `docs/mobile-tablette/outils/` (`capture.js`, `analyse.js`, `README.md`).
  Commit local autorisé sur `docs/mobile-tablette`, sans push (2026-12-14).
- **Alternatives écartées** : À compléter.
- **Conséquences** : avant conservation, le developer a retiré les chemins
  propres au poste (variables d'environnement, défauts relatifs au dépôt),
  ajouté une garde 0 (refus si l'hôte de `BASE_URL` n'est pas
  `localhost`/`127.0.0.1`, refus si les sorties non versionnées sont dans le
  dépôt) et une option `--a-sec` (démarrage à sec) ; logique de capture
  inchangée ; la colonne `commit` du manifeste suit désormais `HEAD`
  (forçable par `COMMIT`). QA indépendante : VERDICT PASS (6/6). RSK-010 passe
  à Maîtrisé ; procédure de rejeu de `MATRICE_NON_REGRESSION.md` renvoyée à
  `outils/README.md` ; écarts LOW consignés dans MTT-005 ; l'outil est
  réutilisable pour MTT-002.
- **Historique** : 2026-12-14 — Validée par le chef de projet.

## DEC-018 — Branche locale rebasée sur `upstream/main` : rien poussé, fork laissé à `983a96b`

- **Contexte** : le 2026-12-24 à 13:07 UTC, hors session d'orchestration, la
  branche locale `docs/mobile-tablette` a été rebasée par
  `git pull --rebase upstream main` (constaté dans le reflog). Nouvelle base :
  `upstream/main` = `6c580ef` (39 commits de plus que `954feea` ; 71 fichiers
  modifiés, +4286/-1320). Les 5 commits locaux ont changé d'identifiant :
  `5575ee3` (système multi-agents, ex-`8b992d3`), `7d241ba` (outillage
  `scribe`, ex-`8946b40`), `4b55655` (documentation phase 0, ex-`bb0d83d`),
  `2f96c20` (arbitrages du 14/12, ex-`6799951`), `6eea562` (MTT-003,
  ex-`983a96b`). La branche du fork (`origin/docs/mobile-tablette`) est restée à
  `983a96b` (poussée le 2026-12-14 avec accord) : la branche locale a divergé
  du fork.
- **Décision** : ne rien pousser pour l'instant, en particulier pas de force
  push ; la branche du fork reste à `983a96b`. Le sort de la branche sera
  décidé au moment d'une PR (DEC-004).
- **Alternatives écartées** : force push de la branche rebasée vers le fork
  (interdit par DEC-004 sans accord).
- **Conséquences** : la branche locale et celle du fork divergent tant qu'aucune
  décision n'est prise ; toute référence Git de la documentation utilise
  désormais les nouveaux identifiants locaux.
- **Historique** : 2026-12-24 — Validée par le chef de projet.
  2026-12-26 — Remplacée par DEC-029 pour le sort de la branche du fork : le
  chef de projet demande la mise à jour de `origin/docs/mobile-tablette`
  (force push `--force-with-lease`, exception explicite).

## DEC-019 — Plan « Mesurer l'existant » : full focus mobile et tablette

- **Contexte** : GayeGuy a poussé dans `upstream/main`, les 21 et 23/12, une
  adaptation téléphone de l'ERP (menu en tiroir, listes en cartes, fenêtres
  adaptées ; `templates/header.php` et une vingtaine de pages ; tablette non
  visée explicitement). Le chef de projet a reçu l'instruction d'un « full
  focus sur l'app mobile et tablette », au sens d'une application native
  (DEC-011, 2026-12-24).
- **Décision** : plan « Mesurer l'existant » validé par le chef de projet le
  2026-12-24 ; étapes 0 à 3 lancées, en local, sans modification du code de
  l'application :
  - étape 0 — remise à niveau de la documentation et de l'environnement local
    (reconstruction Docker, 5 nouvelles migrations sur la base locale,
    comptes) : en cours ;
  - étape 1 — rejouer la matrice MTT-003 sur le nouveau code (nouvelle
    référence desktop, détection de régressions amont) : MTT-006 ;
  - étape 2 — MTT-002 allégé : mesures mobile et tablette des écrans terrain,
    pour qualifier le repli web (le web adapté de GayeGuy) ;
  - étape 3 — réorientée par l'orchestrateur à la suite du choix natif :
    cadrage de l'application native en lecture seule (parcours terrain à
    couvrir, endpoints existants de `api/`, authentification, besoin hors
    ligne), aboutissant à une note de décision au chef de projet : MTT-007.
  Étapes suivantes prévues : étape 4 — coordination avec GayeGuy (Q-003 :
  partage des rôles, PR depuis le fork, conflits `header.php` /
  `groupes_config.php`, report MySQL) ; étape 5 — décisions DEC-010 à
  DEC-013 ; étape 6 — implémentation par lots.
- **Alternatives écartées** : À compléter.
- **Conséquences** : MTT-002 est allégé (écrans terrain, repli web) ; la
  référence MTT-003 du 2026-12-14 devient la référence « avant
  GayeGuy-téléphone » (RSK-012) ; risques RSK-011 et RSK-013 ouverts ; étapes 4
  à 6 non engagées.
- **Historique** : 2026-12-24 — Validée par le chef de projet (étapes 0 à 3) ;
  réorientation de l'étape 3 par l'orchestrateur consignée le même jour.
  2026-12-25 — Le chef de projet confirme, via l'outil de questions, la
  réorientation : étape 3 = cadrage de l'application native (MTT-007, réalisé
  le même jour : `NOTE_CADRAGE_APP_NATIVE.md`) ; MTT-002 allégé (repli web),
  désormais en basse priorité vu l'échéance du 2027-01-04 (DEC-022). Le
  développement de l'application Flutter est engagé (DEC-011, DEC-022 à
  DEC-026) ; le devenir des étapes 4 à 6 n'a pas été redéfini (non arbitré).

## DEC-020 — Stockage du rejeu MTT-006 : images de différence hors dépôt

- **Contexte** : le rejeu MTT-006 (QA PASS 8/8) ajoutait environ 29 Mo au
  dépôt : 106 captures prioritaires (17,9 Mo) et 66 images de différence
  prioritaires (11,4 Mo).
- **Décision** : les captures prioritaires, `MANIFESTE.csv` et
  `COMPARAISON.csv` sont versionnés dans `rapports/MTT-006_2026-12-24/` ; les
  images de différence sont conservées hors dépôt, dans
  `../captures/MTT-006_2026-12-24/diff/` (relatif à la racine du dépôt).
  Commit local autorisé sur `docs/mobile-tablette` pour la documentation des
  24-25/12 et le rejeu MTT-006, sans push (DEC-018).
- **Alternatives écartées** : versionner aussi les images de différence.
- **Conséquences** (exécution du 2026-12-25) : les 66 images de différence
  prioritaires ont été copiées hors dépôt (174 images au total dans
  `../captures/MTT-006_2026-12-24/diff/`, avec celles du menu) ; SHA-256
  vérifiés 66/66 par le developer, puis revérifiés par l'orchestrateur (0
  écart) avant suppression. Le garde-fou a refusé au developer la suppression
  récursive ; le dossier `rapports/MTT-006_2026-12-24/diff/` a été supprimé
  par l'orchestrateur sur autorisation explicite du chef de projet.
  `COMPARAISON.csv` : colonne `image_diff` réécrite (174 cellules) avec des
  chemins `../captures/MTT-006_2026-12-24/diff/...` relatifs à la racine du
  dépôt ; aucune autre colonne modifiée. Dossier MTT-006 dans le dépôt :
  environ 19 Mo. Les preuves visuelles de différence ne sont plus disponibles
  depuis le dépôt (même logique que DEC-014).
- **Historique** : 2026-12-25 — Validée par le chef de projet (outil de
  questions) ; exécutée le même jour.

## DEC-021 — Script de comparaison `compare.js` conservé dans `outils/`

- **Contexte** : le script de comparaison d'images utilisé pour MTT-006 (sans
  dépendance, Chromium / canvas) n'existait que dans le scratchpad éphémère de
  session (MTT-005, point 5).
- **Décision** : le script est conservé dans `docs/mobile-tablette/outils/`
  (`compare.js`).
- **Alternatives écartées** : le laisser dans le scratchpad.
- **Conséquences** : le developer l'a créé dans `outils/`, paramétré, avec
  gardes et option `--a-sec` ; essai de non-régression : `COMPARAISON.csv`
  identique hormis `image_diff`, 174 images identiques ; `outils/README.md`
  complété. **QA de `compare.js` en cours** à la date de consignation : pas de
  verdict consigné.
- **Historique** : 2026-12-25 — Validée par le chef de projet (outil de
  questions).

## DEC-022 — Application native : avancer sans confirmation écrite ; échéance V1 au 2027-01-04

- **Contexte** : le cahier des charges v3.0 (§11) classe l'application native
  hors périmètre. Question posée au chef de projet le 2026-12-25 : faut-il une
  confirmation écrite du donneur d'ordre (avenant ou ordre de service) avant
  d'engager du code ?
- **Décision** : réponse du chef de projet : « Commence déjà par les écrans et
  quand les API seront disponibles, on les implémentera. Il n'y a pas de temps
  à perdre. J'ai une deadline pour le 4 janvier 2027. » Le chantier avance
  **sans confirmation écrite préalable** ; **échéance V1 : 2027-01-04**.
- **Alternatives écartées** : attendre un avenant ou un ordre de service.
- **Conséquences** : risque contractuel accepté par le chef de projet, à
  garder visible (RSK-014) ; risque d'échéance (RSK-015) ; démarche
  « écrans d'abord » (DEC-026). Q-009 (point 5) reste ouverte côté donneur
  d'ordre.
- **Historique** : 2026-12-25 — Validée par le chef de projet (outil de
  questions).

## DEC-023 — Périmètre V1 de l'application : coordinateur de site, livreur, magasinier

- **Contexte** : la proposition initiale limitait la V1 au coordinateur de
  site ; le chef de projet a répondu « V1 plus large ».
- **Décision** : V1 = coordinateur de site + livreur + magasinier
  (préparation, scan, livraison). Superviseur, GSB et PDG restent sur le web.
- **Alternatives écartées** : V1 limitée au coordinateur de site.
- **Conséquences** : écrans du coordinateur (MTT-012) et du livreur /
  magasinier (MTT-013, MTT-014) ; contrat `/api/v1` à étendre aux commandes
  (préparation, expédition, livraison) — l'ébauche de la note de cadrage ne
  liste pas encore ces endpoints.
- **Historique** : 2026-12-25 — Validée par le chef de projet (outil de
  questions).
  2026-12-27 — Complétée par DEC-038 : à la demande du chef de projet,
  l'application (données simulées) couvre aussi six profils supplémentaires,
  dont le superviseur d'opération, le GSB et le lecteur (PDG) ; la phrase
  « Superviseur, GSB et PDG restent sur le web » ne vaut plus pour
  l'application de démonstration. Les rôles de l'API V1 restent à arbitrer
  (`ROADMAP_API_V1.md` § 6, point 9 ; Q-013).

## DEC-024 — Application développée par le chantier ; Android d'abord

- **Contexte** : le choix de technologie dépendait de l'équipe qui
  développera et maintiendra l'application, et des plateformes visées.
- **Décision** : l'application est développée et maintenue par notre chantier ;
  plateforme : **Android d'abord** (téléphone et tablette).
- **Alternatives écartées** : équipe tierce ; Android et iOS simultanément.
- **Conséquences** : iOS non visé en V1 (risque R8 de la note de cadrage
  atténué) ; outillage Android nécessaire sur le poste (RSK-016).
- **Historique** : 2026-12-25 — Validée par le chef de projet (outil de
  questions).

## DEC-025 — Code de l'application dans un dépôt séparé `emuci-mobile`

- **Contexte** : emplacement du code de l'application Flutter.
- **Décision** : nouveau dépôt séparé `emuci-mobile`, à côté du dépôt ERP.
- **Alternatives écartées** : code dans le dépôt ERP.
- **Conséquences** : aucune modification du dépôt ERP pour l'application ;
  l'API côté ERP reste un sujet transverse (TRV-015). Le SDK Flutter est
  installé dans le profil utilisateur du poste (installation en cours au
  2026-12-25). Initialisation du projet : le chef de projet a répondu « Vous
  ajustez le garde-fou » ; d'après l'orchestrateur, aucun ajustement n'est
  nécessaire (le garde-fou bloque `npm`, `composer` et `pip`, pas `flutter`).
  Règles Git du nouveau dépôt (remote, branches, DEC-007) : À compléter.
- **Historique** : 2026-12-25 — Validée par le chef de projet (outil de
  questions).
  2026-12-26 — Remote créé à la demande du chef de projet :
  `https://github.com/adonko3xBitters/emuci-mobile` (privé), branche `main`
  poussée (`d836fe5`) ; voir RSK-018. Autres règles Git du dépôt (branches,
  DEC-007) : toujours À compléter.

## DEC-026 — Démarche : écrans d'abord sur données simulées

- **Contexte** : l'API côté ERP n'existe pas (aucune API métier, voir
  `NOTE_CADRAGE_APP_NATIVE.md`) ; échéance au 2027-01-04 (DEC-022).
- **Décision** : développer d'abord les écrans sur des données simulées,
  derrière une couche d'accès conforme au futur contrat `/api/v1` ; brancher
  l'API quand elle existera. L'API dans l'ERP reste TRV-015 (transverse, à
  réaliser, accord requis).
- **Alternatives écartées** : attendre l'API avant les écrans.
- **Conséquences** : tant que l'API n'existe pas, la V1 au 2027-01-04 est une
  démonstration sur données simulées (RSK-015) ; la couche d'accès doit suivre
  le contrat pour limiter le coût du branchement (MTT-011).
- **Historique** : 2026-12-25 — Validée par le chef de projet.

## DEC-027 — Barre du bas du coordinateur réduite à 4 entrées sous 412 dp

- **Contexte** : dans l'application `emuci-mobile`, la barre de navigation du
  bas du coordinateur de site compte 5 entrées ; 5 libellés en 14 sp ne
  tiennent pas sur un écran de 360 dp de large.
- **Décision** : en dessous de 412 dp de large, la barre du bas du
  coordinateur affiche « Accueil · Point · Réceptions · Plus » ; les autres
  écrans sont accessibles par « Plus ». Décision d'implémentation prise par
  l'orchestrateur, sans incidence structurante (ni règle métier, ni
  habilitation, ni ERP).
- **Alternatives écartées** : À compléter (non précisées dans le compte rendu
  reçu).
- **Conséquences** : navigation différente selon la largeur de l'écran ;
  rendu vérifié en simulation de viewport seulement (aucun appareil réel,
  RSK-017).
- **Historique** : 2026-12-26 — Validée par l'orchestrateur (décision
  d'implémentation).

## DEC-028 — Dépendances `image_picker` et `mobile_scanner` de l'application

- **Contexte** : les lots 4a (scan de préparation) et 4b (enlèvement avec scan,
  photo du bon de livraison signé, obligatoire comme dans l'ERP) de
  l'application `emuci-mobile` exigent l'appareil photo. Les règles du chantier
  soumettent toute dépendance majeure à l'accord du chef de projet ; le chef de
  projet a donné un accord de principe sur Flutter (DEC-011).
- **Décision** : dépendances ajoutées le 2026-12-25/26 : `image_picker ^1.2.4`
  et `mobile_scanner ^7.5.1` (scanner partagé) ; permission Android `CAMERA`
  déclarée non obligatoire ; `MainActivity.kt` : canal `ci.emuci/reglages`
  pour ouvrir les réglages de l'appareil. Statut initial « Proposée » : ajout fait sous l'accord de
  principe sur Flutter, aucune confirmation explicite propre à ces dépendances
  n'est consignée.
- **Alternatives écartées** : À compléter.
- **Conséquences** : caméra, lampe, vibrations, `image_picker` et ouverture des
  réglages non vérifiés sur appareil réel (RSK-017) ; à confirmer par le chef
  de projet.
- **Historique** : 2026-12-26 — consignée (Proposée).
  2026-12-26 — Validée : confirmée par le chef de projet, en attendant
  l'essai sur téléphone réel (RSK-017). Aucune vérification sur appareil réel
  à cette date.

## DEC-029 — Mise à jour du fork `docs/mobile-tablette` par force push

- **Contexte** : la branche locale `docs/mobile-tablette` a été rebasée sur
  `upstream/main` (2026-12-24 puis 2026-12-26) ; la branche du fork
  `origin/docs/mobile-tablette` est restée à `983a96b` (DEC-018). Constat du
  2026-12-26 (HEAD local `c4a9f6e`) : 5 commits propres au fork, 49 propres à
  la branche locale (`git rev-list --left-right --count`) ; `git cherry HEAD
  origin/docs/mobile-tablette` marque les 5 commits du fork « - » (chacun a
  un équivalent local) : aucun contenu perdu par le remplacement. Un push
  normal est impossible sans force push, interdit par DEC-004.
- **Décision** : le chef de projet demande la mise à jour de la branche du
  fork ; elle est faite par `git push --force-with-lease` de la branche
  locale vers `origin/docs/mobile-tablette`. **Exception explicitement
  autorisée** à la règle « jamais de force push » (DEC-004), limitée à cette
  mise à jour de cette branche du fork ; la règle reste en vigueur pour le
  reste.
- **Alternatives écartées** : laisser le fork à `983a96b` (DEC-018). Autres :
  À compléter.
- **Conséquences** : la branche du fork reflète l'historique rebasé ; le
  commit `ed91d18` (« Système multi-agents … »), dont le message contient le
  nom d'un outil, y est publié sous son nouvel identifiant (écart préexistant
  à DEC-007, non réécrit, voir DEC-009). Résultat du push : non consigné à la
  date de cette fiche (à compléter après exécution).
  Résultat (complété le 2026-12-26) : `git push --force-with-lease` effectué
  (branche du fork à `99c8026`) ; toutes les anciennes révisions distantes
  avaient un équivalent local (`git cherry`) : aucun contenu perdu. Un ancien
  commit antérieur au chantier mentionnant un outil d'IA reste dans
  l'historique publié (non réécrit). Le commit suivant `d07e209` est local,
  non poussé.
  Correction du 2026-12-27 : `d07e209` n'est plus « local, non poussé ». Le
  2026-12-26 à 18:23 UTC, la branche a été rebasée sur `upstream/main`
  (`c26ced4`, reflog) : `d07e209` est devenu `7a341db`, suivi de `f14ab77` ;
  la branche `docs/mobile-tablette` a été poussée sur le fork, où
  `origin/docs/mobile-tablette` = `f14ab77` (constaté par le scribe le
  2026-12-27). Mode du push (normal ou forcé) : non consigné.
- **Historique** : 2026-12-26 — Validée par le chef de projet (demande de
  mise à jour du fork).
  2026-12-26 — Résultat du push consigné.

## DEC-030 — Déverrouillage de l'app mobile par le moyen du téléphone (`local_auth`)

- **Contexte** : le chef de projet demande de prévoir le déverrouillage de
  l'application `emuci-mobile` par empreinte digitale, par code, etc. Sujet
  d'authentification/sécurité et nouvelle dépendance : accord du chef de
  projet requis. Arbitrage obtenu par l'outil de questions interactives
  (DEC-006) le 2026-12-26.
- **Décision** (chef de projet, 2026-12-26) :
  - méthode : celle du téléphone (empreinte, visage, code ou schéma de
    l'appareil) ; aucun code n'est créé ni stocké par l'application ;
  - verrouillage : à l'ouverture de l'application et après 5 min en
    arrière-plan ; le brouillon en cours est conservé ;
  - caractère : proposé après la première connexion, activable dans le
    Profil, non obligatoire ;
  - échéance : avant la démonstration (APK v6) ;
  - dépendance `local_auth` validée.
- **Alternatives écartées** : les options non retenues de l'outil de
  questions ne sont pas consignées : À compléter.
- **Conséquences** : déverrouillage local, sans appel à l'ERP ; protège
  l'accès à l'application et aux jetons (voir `ROADMAP_API_V1.md`, § 2 et
  § 7). Implémentation en cours à la date de la fiche ; aucun essai sur
  appareil réel consigné (RSK-017).
- **Historique** : 2026-12-26 — Validée par le chef de projet (outil de
  questions).
  2026-12-26 — Implémentée dans `emuci-mobile` (`d566ec9`, `local_auth`
  3.0.4) : QA FAIL puis 2 cycles de correction (bouton et geste retour
  prédictif absorbés sous le verrou, réglage conservé à la déconnexion —
  DEC-037 —, écran opaque dans l'aperçu des applications récentes, horloge
  reculée, message « Protection toujours active ») ; revue sécurité PASS ;
  re-QA PASS. Essai sur appareil réel (APK v6) PASS : activation, verrou
  après plus de 5 min, annulation sans révéler le contenu, déverrouillage.
  Non vérifiés : « utiliser le code », aperçu des applications récentes.

## DEC-031 — Application : animations utiles, messages écrits, vouvoiement

- **Contexte** : rendre l'application `emuci-mobile` plus vivante avant la
  démonstration. Arbitrage du chef de projet par l'outil de questions
  (DEC-006) le 2026-12-26.
- **Décision** (chef de projet, 2026-12-26) : animations « riches mais
  utiles » ; l'application « parle » par messages écrits, sans synthèse
  vocale ; messages au vouvoiement (catalogue de messages).
- **Alternatives écartées** : synthèse vocale. Autres : À compléter.
- **Conséquences** : implémenté dans `8ba80a6` (animations utiles, retours
  d'action, alertes, catalogue de messages). Message M20 « le superviseur la
  confirmera » à revérifier avec l'API réelle (MTT-031).
- **Historique** : 2026-12-26 — Validée par le chef de projet (outil de
  questions).

## DEC-032 — Application : rappels locaux et bip au scan avant la démonstration

- **Contexte** : arbitrage du chef de projet par l'outil de questions le
  2026-12-26 sur ce qui doit être prêt avant la démonstration.
- **Décision** (chef de projet, 2026-12-26) : avant la démonstration,
  rappels locaux programmés sur le téléphone (sans serveur) et bip au scan.
- **Alternatives écartées** : À compléter.
- **Conséquences** : implémenté dans `8ba80a6` : rappels du coordinateur à
  12h45 et 17h45, bip au scan. Rappels programmés constatés sur appareil réel
  (APK de test, build R8) ; son du bip non vérifié à l'oreille (MTT-026).
- **Historique** : 2026-12-26 — Validée par le chef de projet (outil de
  questions).

## DEC-033 — Application : dépendances `audioplayers`, `flutter_local_notifications`, `timezone`

- **Contexte** : DEC-031, DEC-032 et DEC-030 exigent de nouvelles
  dépendances ; toute dépendance majeure demande l'accord du chef de projet.
- **Décision** (chef de projet, 2026-12-26) : dépendances validées :
  `audioplayers` 6.8.1, `flutter_local_notifications` 22.3.3, `timezone`
  0.11.2, `local_auth` 3.0.4 (principe déjà validé par DEC-030).
- **Alternatives écartées** : `flutter_local_notifications` 23.x, qui exige
  `compileSdk` 37 et donc l'acceptation d'une licence.
- **Conséquences** : À compléter.
- **Historique** : 2026-12-26 — Validée par le chef de projet (outil de
  questions).

## DEC-034 — Application : palette du logo ; web non concerné

- **Contexte** : alignement de l'identité visuelle de l'application sur le
  logo EMUCI (`85b0275`).
- **Décision** (chef de projet, 2026-12-26) : palette de l'application
  mobile = bleu du logo (`#131F37`) et orange (`#EF8506`) en accent (badges,
  pastille « non lu », liseré). Le web n'est pas concerné (« je ne touche pas
  au web »).
- **Alternatives écartées** : À compléter.
- **Conséquences** : aucune modification de l'ERP web.
- **Historique** : 2026-12-26 — Validée par le chef de projet (outil de
  questions).

## DEC-035 — Application : règles du point du jour (réponse à Q-012)

- **Contexte** : Q-012 (ordre des créneaux du point du jour) ; l'ERP n'impose
  pas ces règles (analyse de l'architect, `ROADMAP_API_V1.md`).
- **Décision** (chef de projet, 2026-12-26) : dans l'application, ordre
  9h → 13h → 18h imposé ; une journée déclarée sans production bloque ensuite
  les créneaux 9h et 13h ; un point rejeté est considéré comme fait.
- **Alternatives écartées** : aligner l'application sur l'ERP (recommandation
  de l'architect pour le point rejeté).
- **Conséquences** : règles absentes de l'ERP : l'API devra les porter
  (TRV-015) ; à réarbitrer avec le mainteneur de l'ERP (Q-013) ; RSK-019.
- **Historique** : 2026-12-26 — Validée par le chef de projet (outil de
  questions).

## DEC-036 — Application : icône monogramme « Ei »

- **Contexte** : icônes de l'application tirées du logo (`d5e426c`) ; le mot
  « EMUCi » complet ne ferait que 11 dp de haut sur l'icône.
- **Décision** (proposée) : monogramme « Ei » blanc et point orange sur bleu
  nuit `#131F37` ; icône adaptative, monochrome, web et écran de démarrage.
  Choix de l'agent, à confirmer par le chef de projet.
- **Alternatives écartées** : mot « EMUCi » complet (trop petit).
- **Conséquences** : icône dans le tiroir et écran de démarrage non vérifiés
  sur appareil réel.
- **Historique** : 2026-12-26 — consignée (Proposée).

## DEC-037 — Application : réglage du verrou conservé à la déconnexion

- **Contexte** : cycle de correction de DEC-030 (`d566ec9`).
- **Décision** (orchestrateur, 2026-12-26) : le réglage « déverrouillage par
  le téléphone » est conservé à la déconnexion ; il est remis à faux si le
  téléphone n'a plus de code.
- **Alternatives écartées** : À compléter.
- **Conséquences** : À compléter.
- **Historique** : 2026-12-26 — Validée par l'orchestrateur (décision
  d'implémentation).

## DEC-038 — Application : six profils supplémentaires et leurs fonctions

- **Contexte** : DEC-023 limitait la V1 de l'application au coordinateur de
  site, au livreur et au magasinier. Le chef de projet demande d'implémenter
  dans `emuci-mobile` (données simulées) `superviseur_operation` et
  `gestionnaire_stock_bobines` (intérêt fort), ainsi que
  `gestionnaire_operation`, `gestionnaire_stock`, `superviseur_achat` et
  `lecteur`, avec l'exigence : « Je ne veux aucune régression ! ».
- **Décision** — arbitrages du **chef de projet** :
  - stock du matin validable comme dans l'ERP, par le GSB, le superviseur
    d'opération et le gestionnaire de stock ;
  - stock de démonstration conforme à l'ERP ;
  - superviseur d'opération : commandes ;
  - lecteur (PDG) : visas ;
  - superviseur achat : achats ;
  - gestionnaire d'opération : consultation.
  Arbitrages d'implémentation de l'**orchestrateur** (signalés comme tels,
  non tranchés par le chef de projet) :
  - commandes du superviseur : décision globale valider / rejeter (décision
    ligne par ligne = P2) ;
  - visas du PDG : viser / refuser les demandes internes et les FEB à l'étape
    `dg` ;
  - achats : file des FEB, prise en charge, restitution ; arbitrage, offres et
    validation restent sur le web.
- **Alternatives écartées** : À compléter (non précisées dans le compte rendu
  reçu).
- **Conséquences** : complète DEC-023 pour l'application de démonstration ;
  nouveaux endpoints à prévoir au contrat `/api/v1` (`ROADMAP_API_V1.md`,
  TRV-015) ; règle du point 18h alignée sur l'ERP (DEC-039). Réalisation :
  MTT-033 ; écarts et points ouverts : MTT-034 à MTT-047, Q-014.
  Non-régression des quatre comptes existants vérifiée (MTT-033).
- **Historique** : 2026-12-26/27 — Validée par le chef de projet (demande et
  arbitrages ; date exacte de chaque arbitrage non consignée) ; arbitrages
  d'implémentation de l'orchestrateur à faire confirmer (Q-014).
  2026-12-27 — Complétée (réponse du chef de projet, outil de questions
  interactives, Q-014) : libellé « Écart autorisé » retenu dans
  l'application pour un site dont l'écart est accepté par le GSB, au lieu de
  « Avec écart » (ERP), que les testeurs comprenaient comme « rien n'est
  fait » (MTT-034). Le web n'est pas concerné. Arbitrages d'implémentation de
  l'orchestrateur et libellé « Visa Direction Générale » (MTT-046) : toujours
  à confirmer (Q-014).

## DEC-039 — Application (D3) : point 18h et déduction du stock alignés sur l'ERP

- **Contexte** : l'application simulée déduisait le stock à la soumission du
  point 18h, l'ERP à la validation (MTT-032, constat H8). La validation des
  points par le superviseur d'opération (DEC-038) impose de choisir.
- **Décision** (D3, alignement sur l'ERP) : un point 18h soumis **sans écart**
  est validé et le stock est déduit **une seule fois** ; **avec écart**, il
  passe en attente de validation du superviseur, **sans déduction** ; la
  validation du superviseur déduit le stock.
- **Alternatives écartées** : déduction à la soumission (comportement
  antérieur de l'application, différent de l'ERP).
- **Conséquences** : effet visible pour le coordinateur : en cas d'écart, son
  stock reste inchangé jusqu'à la validation du superviseur. C'est la seule
  différence relevée par la sonde de non-régression par rapport à `6cdea1f`
  (MTT-033). MTT-032 traité. Décideur de D3 : non consigné dans le compte
  rendu reçu ; à faire confirmer par le chef de projet (Q-014).
  Confirmée le 2026-12-27 par le chef de projet (voir Historique).
- **Historique** : 2026-12-27 — consignée (Proposée), implémentée dans
  `emuci-mobile` (commits locaux non poussés, voir MTT-033).
  2026-12-27 — **Validée** : confirmée par le chef de projet (outil de
  questions interactives, Q-014) — réponse « Oui, comme l'ERP » : le stock
  du coordinateur baisse quand le superviseur valide un point 18h avec écart,
  et non plus à la soumission. Commits de l'application poussés le
  2026-12-27 (`6cdea1f..94d899e`, RSK-018).

## DEC-040 — API mobile : `api-mobile/v1/` sans modifier le code existant ; propositions d'amélioration au mainteneur de l'ERP

- **Contexte** : le chef de projet demande le 2026-12-27 de créer, dans le
  dépôt fork de l'ERP, un dossier `api-mobile` contenant un dossier `v1`
  consacré à l'API mobile, sans toucher au code du collaborateur web
  (mainteneur de l'ERP). Les choix structurants ont été posés par l'outil de
  questions interactives (DEC-006) le 2026-12-27. Suivi : TRV-015 ;
  feuille de route : `ROADMAP_API_V1.md`.
- **Décision** (chef de projet, réponses du 2026-12-27) :
  1. **Emplacement** : tout le code de l'API est dans `api-mobile/v1/` ;
     point d'entrée `api-mobile/v1/index.php` (URL
     `…/api-mobile/v1/index.php/<ressource>`) ; aucun fichier existant de
     l'ERP n'est modifié.
  2. **Réutilisation telle quelle** des fonctions existantes : droits
     (`can()`), utilisateur courant (`current_user()`) et connexion avec
     verrouillage après 5 échecs (`auth_login()`), chargées derrière une
     session en mémoire sans cookie. Effet accepté : une ligne d'audit web en
     plus de celle de l'application à chaque connexion. Réponse : « Oui,
     réutiliser ».
  3. **API éteinte par défaut** : elle ne répond que si la variable
     `API_MOBILE_ENABLED=1` est posée sur le serveur, pour qu'une fusion du
     dossier dans `main` ne la publie pas automatiquement (Render redéploie
     `main`). Réponse : « Oui, éteinte par défaut ».
  4. **Essais** : base Docker locale démarrée ; deux nouvelles tables
     `api_tokens` (jetons de l'application) et `api_idempotence` (anti-double
     envoi), **PostgreSQL uniquement** (comme Render/Neon) ; ligne MySQL
     reportée (TRV-004) ; jamais appliquées sur Neon. Réponse : « Oui,
     Docker local + 2 tables ».
  5. **Écritures (lots L2 et suivants** : saisie des points, validations,
     commandes) : les règles étant écrites dans les pages et non dans des
     fonctions réutilisables, **proposer au mainteneur de l'ERP une PR
     d'extraction** de ces règles vers `includes/` (ARCH-001). Réponse :
     « Proposer une PR ».
  6. **Principe des propositions d'amélioration** — consigne du chef de
     projet du 2026-12-27 : « Réutiliser le code [du mainteneur] tel quel
     n'exclut pas les propositions d'améliorations ! ». L'API mobile ne
     modifie aucun fichier existant ; chaque faiblesse ou amélioration
     repérée dans le code existant est consignée comme **proposition
     destinée au mainteneur de l'ERP** (constat, fichier et ligne, impact,
     proposition, effort, lien avec l'API mobile), jamais appliquée sans son
     accord. Dans les registres, une telle fiche porte le statut
     « À transmettre » (TRV) ou « Identifiée » (ARCH) tant qu'elle n'est pas
     transmise ; « Transmis » seulement sur confirmation.
  7. **Branche** : `feature/mobile-api`, tirée de `upstream/main`, sans suivi
     d'upstream (constat Git du 2026-12-27 : aucune branche amont
     configurée ; même commit que `upstream/main`, `c26ced4`). Conforme à
     DEC-004 ; décideur de ce point précis non consigné dans le brief reçu.
- **Alternatives écartées** : constante `API_MODE` ajoutée à
  `includes/session.php` et extraction préalable de la connexion sans
  session (recommandations antérieures de `ROADMAP_API_V1.md` § 2 et § 6,
  points 1 et 2, devenues caduques) ; contrôleur `api/v1/index.php` (dossier
  `api/` existant de l'ERP). Autres options présentées au chef de projet :
  non consignées dans le brief reçu.
- **Conséquences** : `ROADMAP_API_V1.md` § 6 points 1 et 2 remplacés ;
  TRV-015 complété ; couplage silencieux de l'API avec
  `includes/session.php` (TRV-021) ; propositions d'amélioration
  consignées : TRV-016 à TRV-023, ARCH-001 complété (extraction des règles
  d'écriture). Rien n'est transmis au mainteneur à cette date.
- **Historique** : 2026-12-27 — **Validée** par le chef de projet (outil de
  questions interactives et consigne écrite du même jour).
  2026-12-28 — Point 2 précisé et étendu aux lectures par DEC-041 (règle
  mixte) ; point 5 appliqué au blocage de saisie par DEC-044.

## DEC-041 — API mobile : règle mixte de réutilisation des fonctions existantes

- **Contexte** : avant le lot L1, le chef de projet demande s'il vaut mieux
  recréer des fonctions propres à l'API en s'inspirant de l'existant plutôt
  que d'appeler les fonctions du mainteneur de l'ERP. Question posée par
  l'outil de questions interactives (DEC-006) le 2026-12-28.
- **Décision** (chef de projet, 2026-12-28, réponse « Mixte ») :
  1. l'API **appelle les fonctions existantes** pour les règles sensibles
     (droits, connexion, calculs de stock, d'écart et de blocage) quand
     elles sont dans `includes/` ;
  2. l'API **écrit ses propres requêtes** pour les lectures simples ;
  3. quand la règle est enfermée dans une page (non appelable), **copie
     documentée** dans `api-mobile/v1/` avec la mention
     `@source fichier:ligne@commit` ;
  4. les **scénarios de comparaison web/API** sont relancés à chaque mise à
     jour depuis `upstream`.
- **Alternatives écartées** : tout recréer ; tout appeler (impossible pour
  les règles écrites dans les pages). Libellés exacts des options : non
  consignés dans le brief reçu.
- **Conséquences** : copies documentées du lot L1 (blocage de saisie,
  `cmd_visible`, garde des réajustements, corrections) ; risque de dérive
  RSK-022 ; proposition d'extraction TRV-027 ; complète DEC-040 point 2.
- **Historique** : 2026-12-28 — **Validée** par le chef de projet.

## DEC-042 — Essais de l'API mobile : `adb reverse`, comptes de test, migrations locales

- **Contexte** : branchement de l'application sur l'API locale (MTT-058,
  MTT-059) ; la base Docker neuve ne contient pas plusieurs migrations
  (TRV-013).
- **Décision** (chef de projet, 2026-12-28) :
  1. essais sur appareil par **`adb reverse`** vers l'API locale (port
     8081) ;
  2. **comptes de test locaux** sur le domaine **`emu-ci.test`** (base
     Docker locale uniquement) ;
  3. **migrations appliquées à la base Docker locale** : livreur /
     préparation, dépôt source (deux migrations), inter-sites, verrouillage
     contre la force brute. Jamais sur Neon ni en production.
- **Alternatives écartées** : non consignées dans le brief reçu.
- **Conséquences** : `docker/initdb.sh` non modifié (fichier commun) ;
  TRV-013 complété ; essai sur appareil en attente de la reconnexion du S23.
- **Historique** : 2026-12-28 — **Validée** par le chef de projet.

## DEC-043 — Application ↔ API : libellé d'appareil et rotation stricte des jetons

- **Contexte** : lot « App ↔ API L0 » (MTT-058) ; question M-1 de la
  relecture de sécurité L0 (Q-013 point 13 : fenêtre de grâce pour un
  rafraîchissement rejoué).
- **Décision** (chef de projet, 2026-12-28) :
  1. le **libellé d'appareil** envoyé à l'API est le **modèle réel** du
     téléphone (avec un identifiant aléatoire conservé par l'application) ;
  2. **rotation stricte** des jetons (pas de fenêtre de grâce : un jeton de
     rafraîchissement rejoué révoque la session), **application prudente** :
     une seule requête de renouvellement à la fois côté application.
- **Alternatives écartées** : fenêtre de grâce de 10 à 30 s
  (`ROADMAP_API_V1.md` § 6 point 13).
- **Conséquences** : Q-013 point 13 répondu ; implémenté dans MTT-058.
- **Historique** : 2026-12-28 — **Validée** par le chef de projet.

## DEC-044 — API mobile, lot L1 : blocage, accueil coordinateur, historique par mois, notifications lues par utilisateur

- **Contexte** : cadrage du lot L1 (lecture) le 2026-12-28, questions posées
  par l'outil de questions interactives (DEC-006).
- **Décision** (chef de projet, 2026-12-28) :
  1. **blocage de saisie du coordinateur** (point à corriger, réception
     attendue, réajustement, écart GSB), règle écrite dans
     `pages/operations/point_journalier.php` : **copie documentée** dans
     l'API + **PR d'extraction à proposer au mainteneur de l'ERP** (à faire,
     TRV-027). Réponse : « Copier + PR » ;
  2. le lot L1 **inclut les 4 lectures de l'accueil du coordinateur**
     (corrections, réajustements, réceptions, commandes livrées), sans
     lesquelles l'accueil tomberait en erreur en mode serveur. Réponse :
     « Ajouter les 4 lectures » ;
  3. **historique des points par mois** (paramètre `mois`, un mois à la
     fois). Réponse : « Oui, par mois » ;
  4. **notifications lues par utilisateur** dans l'API, via la table
     `api_notifications_lues` (migration dans `api-mobile/v1/sql`, appliquée
     en local seulement) ; le web est inchangé (WEB-011 subsiste côté web).
     Réponse : « Lecture par utilisateur ».
- **Alternatives écartées** : non consignées dans le brief reçu (hors
  options recommandées citées).
- **Conséquences** : MTT-059 ; TRV-027 ; RSK-022 ; WEB-011 complété ;
  `ROADMAP_API_V1.md` § 3 complété.
- **Historique** : 2026-12-28 — **Validée** par le chef de projet.
