# Journal de travail

Entrées datées, de la plus récente à la plus ancienne.

---

## 2026-12-28 (soir) — Essais sur appareil réel L0 + L1

### Objectif

Essayer sur appareil réel la connexion à l'API (MTT-058) et le lot L1
« lecture » (MTT-059).

### Réalisé

- Essai 19:09-19:41 sur Samsung S23 Ultra (débogage sans fil,
  `adb reverse tcp:8081` vers l'API locale) ; version debug serveur
  « 1.0.0-api-l1 » (versionCode 11, application `3006732` sur
  `feature/mobile-api-l1` ; API `01fe705`) installée par-dessus l'APK de
  démonstration n°10 (versionCode 10).
- Une première tentative a été interrompue (appel vidéo en cours sur le
  téléphone : l'agent s'est arrêté sans interagir), puis une fin de
  session ; reprise sans perte. Base locale remise en état.
- Registres : MTT-058 et MTT-059 → Réalisé, essai appareil PASS ; MTT-023
  mis à jour ; MTT-067, MTT-068, MTT-069 créés (À faire).

### Tests

- Verdict QA : **PASS**. (a) mauvais mot de passe → « Identifiant ou mot
  de passe incorrect » ; (b) accueil coordinateur réel (site GUICHET UNIQUE
  ABIDJAN, blocage « stock du 01/06/2026 non validé par le GSB »,
  2 réceptions à confirmer) ; (c) stock identique à la base, notifications
  sans balise HTML, historique des points par mois ; (d) audit : modèle
  « samsung SM-S918B » ; (e) renouvellement naturel du jeton après 15 min,
  une seule rotation, ancienne paire révoquée, sans déconnexion ;
  (f) réouverture : session conservée ; (g) déconnexion : famille de jetons
  révoquée ; (h) 9 profils sans plantage (accueils non reliés attendus ;
  super-admin → « Utilisez l'application web ») ; (i) réseau coupé →
  « Connexion au serveur impossible. Vérifiez le réseau. ».

### Limites et suites

- Réouverture : reprise prouvée, pas un redémarrage à froid (arrêt forcé
  non autorisé).
- APK de démonstration n°10 remplacée sur le S23 : réinstallation
  impossible sans désinstallation (versionCode inférieur) → nouvelle APK
  versionCode ≥ 12 ou accord du chef de projet pour désinstaller.
- Rien n'est poussé.

---

## 2026-12-28 (suite) — Application reliée à l'API L0, lot L1 « lecture »

### Objectif

Le S23 ne pouvant pas être branché, avancer sans essai sur appareil :
relier l'application à l'API L0, puis réaliser le lot L1 (lecture).

### Réalisé

- Décisions du chef de projet (outil de questions interactives) :
  DEC-041 (règle mixte de réutilisation), DEC-042 (essais `adb reverse`,
  comptes de test `emu-ci.test`, migrations appliquées à la base Docker
  locale), DEC-043 (libellé d'appareil = modèle réel ; rotation stricte,
  application prudente → Q-013 point 13 répondu), DEC-044 (blocage copié +
  PR d'extraction, 4 lectures de l'accueil coordinateur, historique par
  mois, notifications lues par utilisateur).
- MTT-058 : `emuci-mobile` `feature/mobile-api-l0`, commit `9a13f42`
  (local, non poussé).
- MTT-059 : API `01fe705` (`feature/mobile-api`, non poussé), 13 routes,
  migration `api_notifications_lues` dans `api-mobile/v1/sql/` (Docker
  local seulement) ; application `3006732` (`feature/mobile-api-l1`, non
  poussé).
- Registres : MTT-060 à MTT-066 créés, MTT-023 → En cours ; WEB-012 à
  WEB-014 créés, WEB-011 complété ; TRV-027 créé ; TRV-013, TRV-015,
  TRV-016, TRV-025 complétés ; RSK-022 créé ; `ROADMAP_API_V1.md` § 3
  complété (contrats L1 réels, contrat du blocage, `?mois=`).

### Tests

- MTT-058 : relecture FAIL HIGH (course pendant le renouvellement du
  jeton) → corrigée ; vérification PASS avec 2 LOW corrigés ; 731 tests.
- MTT-059 : scénarios L1 129/0 et L0 103/0 ; application 750 tests ; QA
  FAIL HIGH (livreur et magasinier voyaient toutes les commandes) →
  corrigé ; revue PASS + MEDIUM (droit des réajustements) → corrigé ;
  vérification PASS.
- Essai sur appareil : **non exécuté** (S23 déconnecté) ; version de
  débogage « serveur » compilée, non installée.

### Suites

- Essais sur appareil L0 + L1, puis réinstallation de l'APK n°10 ; pushs
  avec accord ; PR d'extraction (TRV-027) ; lot L2 (MTT-065).

---

## 2026-12-28 — Pushs, correctif d'audit (PR n°1), APK n°10 sur S23

### Objectif

Pousser les travaux du 2026-12-27, corriger la faille du journal d'audit
(TRV-024) par une PR dédiée vers le dépôt de référence, puis essayer l'APK
n°10 sur le S23 en débogage sans fil.

### Réalisé

- Pushs avec accord du chef de projet (« Oui vas y pousse ») :
  `emuci-mobile` `main` `373e5ae..5ea25ca` ; fork ERP, nouvelle branche
  `feature/mobile-api` (`98410f6`) ; `docs/mobile-tablette`
  `acdf005..803e66c`. Aucun nouveau commit sur `upstream/main` (`c26ced4`),
  pas de rebase.
- TRV-024 : correctif de `pages/admin/audit.php` (12 lignes), branche
  `fix/audit-detail-echappement` tirée de `upstream/main`, commit
  `ed4142a` ; PR n°1 ouverte vers GayeGuy/ERP-EMUCI-V2 à la demande du chef
  de projet → TRV-024 Transmis ; RSK-021 complété (toujours Actif).
  Constats préexistants de la revue de la PR → TRV-026 (À transmettre).
  RSK-004 et RSK-018 complétés.
- APK n°10 (`EMUCI-test-1.0.0-test.10.apk`, 78 990 222 octets, versionCode
  10) installée sur le S23 par Wi-Fi à 08:31 ; empreinte dans MTT-016.
- Nouveaux points mineurs : MTT-055, MTT-056, MTT-057. Règle pratique
  d'essai consignée dans `HANDOFF.md`.
- Documentation : `SUIVI_TRANSVERSE.md`, `RISQUES.md`, `BACKLOG.md`,
  `ETAT_ACTUEL.md`, `HANDOFF.md`.

### Tests

- Correctif d'audit : QA PASS (dont essai Edge sans interface ; limite :
  lignes piégées construites en mémoire, écriture SQL bloquée) ; revue de
  sécurité PASS.
- APK n°10 sur S23 : passe 1 FAIL de protocole (démarrage à 08:50, avant
  9h, compteurs à 0 attendus ; écran en veille sur batterie), aucun défaut
  de l'application ; non-régression coordinateur / magasinier / livreur
  PASS ; Sites « Action impossible » lisible. Passe 2 PASS (réouverture à
  09:31 par le chef de projet, sur secteur) : gestionnaire des opérations
  3 points / 40 engins (13 + 16 + 11), direction 40 engins ; décision mixte
  du GSB sur Centre conforme ; accueil du coordinateur normal. MTT-049 et
  MTT-050 : essai sur appareil PASS.

### Suites

- Lot suivant sur le S23 : branchement de l'application sur l'API mobile
  (cadrage en cours).
- Revue de la PR n°1 par le mainteneur ; partage de l'APK n°10 par le chef
  de projet ; décisions M-1 et TRV-026 point (e).

---

## 2026-12-27 (après-midi) — Points mineurs MTT-049 à MTT-052, API mobile L0

### Objectif

Corriger les points mineurs MTT-049 à MTT-052 de l'application et réaliser
le lot L0 de l'API mobile (DEC-040).

### Réalisé

- `emuci-mobile` : MTT-049 (commentaire du GSB prérempli, révision par
  choix ou commentaire, garde anti-double envoi, vide bloqué), MTT-050
  (cause : jeu de démonstration sans point du jour avant 13h ; points
  9h/13h pour Est, Ouest, Centre ; « Engins aujourd'hui » hors brouillons),
  MTT-051 (tests Sites 200 % Sud/Est, couleur de l'encadré), MTT-052
  (`valeurStockMatin` dans `lecture_widgets.dart`, raison en
  `ValeurTexte`). Commits locaux `b9b5ecd` et `5ea25ca`, non poussés →
  Réalisé. Nouveau point : MTT-053.
- API mobile v1, lot L0 (MTT-054) : `api-mobile/v1/`, branche
  `feature/mobile-api` dans un worktree séparé, aucun fichier existant
  modifié, non commité ; Docker local du worktree API démarré ; migrations
  `api_tokens` / `api_idempotence` et migration existante de verrouillage
  des connexions appliquées sur Docker local uniquement.
- Sécurité : TRV-018, TRV-024 et RSK-021 complétés (second vecteur de la
  XSS du journal d'audit par `X-Forwarded-For` / `X-Real-IP`) ; TRV-015
  complété ; propositions au mainteneur TRV-016 à TRV-025 (À transmettre).
  Recommandation de l'orchestrateur : transmettre TRV-024 rapidement.
- Documentation : `BACKLOG.md`, `SUIVI_TRANSVERSE.md`, `RISQUES.md`,
  `ETAT_ACTUEL.md`, `HANDOFF.md`.

### Tests

- Application : 685 tests verts (dont `accueil_compteurs_horloge_test`,
  8 tests) ; QA PASS ; revue PASS (cycle de correction 1 puis vérification
  PASS). Essai sur appareil non fait (S23 débranché).
- API L0 : scénarios 103 réussis / 0 échec ; QA PASS (17 critères) ; revue
  de sécurité FAIL (XSS stockée via `device_label`) → cycle 1 →
  vérification PASS avec M-A (`X-Forwarded-For`) → cycle 2 → vérification
  finale en cours au moment de l'écriture.

### Suites

- Commit local de l'API ; APK n°10 et essai sur S23 ; décision M-1 (Q-013
  point 13) ; transmission de TRV-024 ; lot L1 (lecture seule).
- Restes L0 : L-3 (choix volontaire), purge des jetons, CORS, accès réseau
  local, colonne `sites.operation`, tests PHP-FPM.

---

## 2026-12-27 — Défauts mineurs MTT-036 à MTT-040 : QA, APK n°9, essai sur appareil

### Objectif

Consigner la QA des corrections mineures, l'APK n°9 et son essai sur
téléphone réel.

### Réalisé

- Corrections MTT-036 à MTT-040 dans `emuci-mobile` (commit `373e5ae`,
  poussé le 2026-12-27 sur le dépôt privé, `main`, `94d899e..373e5ae`, avance
  rapide, accord du chef de projet « oui pousse ») : QA ciblée PASS, revue
  PASS, QA sur S23 réel PASS
  → statut Réalisé (avec QA et essai sur appareil ; aucune validation du
  chef de projet).
- APK n°9 `EMUCI-test-1.0.0-test.9.apk` (versionCode 9, versionName
  1.0.0-test.9, 78 990 218 octets, release R8 universel, clé debug) ;
  empreinte dans MTT-016. À partager par le chef de projet à la place de
  l'APK n°8 (non confirmé).
- Nouveaux points mineurs : MTT-049 à MTT-052.
- Constat de procédure : au premier lancement après installation, le verrou
  attend l'empreinte du chef de projet ; une QA a expiré deux fois avant
  l'empreinte (attente de 3 min). Consigne ajoutée dans `HANDOFF.md`.
- Documentation : `BACKLOG.md`, `ETAT_ACTUEL.md`, `HANDOFF.md` ; rebasée
  sur `upstream/main` et poussée sur le fork le 2026-12-27, juste après la
  présente mise à jour.

### Tests

- QA ciblée : PASS (669 tests, `flutter analyze` 0) ; revue : PASS.
- QA sur S23 réel, APK n°9 : PASS — version affichée ; décision du GSB sur
  Centre (message neutre « Pour réviser la décision, modifiez un choix
  ci-dessus. », encadré « Décision enregistrée » vert, « Écart autorisé »,
  « 2 écarts décidés ») ; écran Sites, Sud et Est en « Action impossible »
  avec la raison ; aucun « (automatique) » ; accueil du coordinateur
  normal ; 0 plantage.

### Suites

- Partage de l'APK n°9 (MTT-016).
- Points mineurs MTT-048 à MTT-052 ; vérification tablette (MTT-024, en
  attente) ; arbitrages restants de Q-014.

---

## 2026-12-27 — Réponses du chef de projet (Q-014), push de l'application, suite choisie

### Objectif

Consigner les réponses du chef de projet du 2026-12-27 (outil de questions
interactives, DEC-006) et le push de l'application.

### Réalisé

- D3 confirmée (« Oui, comme l'ERP ») : DEC-039 → Validée ; MTT-032 à jour.
- Libellé « Écart autorisé » retenu sur mobile au lieu de « Avec écart »
  (ERP) : DEC-038 (historique) ; MTT-034 → Réalisé.
- Q-014 → Partiellement répondue (points 1 et 3) ; restent ouverts les
  arbitrages de l'orchestrateur (point 2) et « Visa Direction Générale »
  (point 4, MTT-046).
- Push approuvé (« Oui, pousser les deux ») : `emuci-mobile` poussée le
  2026-12-27 (`6cdea1f..94d899e` sur `main`, dépôt privé) ; RSK-018 et
  MTT-033 complétés. Documentation : rebasée sur `upstream/main` et poussée
  sur le fork le 2026-12-27 par l'orchestrateur, après cette mise à jour.
- Suite choisie : correction des défauts mineurs MTT-036 à MTT-040 (→ En
  cours) ; partage de l'APK n°8 au groupe WhatsApp IT à faire par le chef
  de projet (MTT-016, non confirmé).
- Non retenus pour l'instant : MTT-044 (libellés du superviseur), MTT-024
  (tablette sur émulateur) — À faire.
- Documentation : `DECISIONS.md`, `QUESTIONS_OUVERTES.md`, `BACKLOG.md`,
  `RISQUES.md`, `ETAT_ACTUEL.md`, `HANDOFF.md`.

### Tests

Aucun test exécuté dans cette étape (consignation des réponses et du push).

### Suites

- Correction de MTT-036 à MTT-040, puis QA et revue.
- Confirmation du partage de l'APK n°8 (MTT-016).
- Q-014 points 2 et 4 ; Q-013 points 11 et 12.

---

## 2026-12-26/27 — Six profils supplémentaires dans l'application, D3, APK test.7 et test.8

### Objectif

Répondre à la demande du chef de projet : implémenter dans `emuci-mobile`
`superviseur_operation` et `gestionnaire_stock_bobines` (intérêt fort),
puis `gestionnaire_operation`, `gestionnaire_stock`, `superviseur_achat` et
`lecteur` ; exigence : « Je ne veux aucune régression ! ».

### Réalisé

- Arbitrages du chef de projet : stock du matin validable comme l'ERP (GSB,
  superviseur, gestionnaire de stock) ; stock de démonstration comme l'ERP ;
  superviseur : commandes ; lecteur (PDG) : visas ; superviseur achat :
  achats ; gestionnaire d'opération : consultation. Arbitrages de
  l'orchestrateur : commandes en décision globale valider / rejeter (ligne
  par ligne = P2) ; visas des demandes internes et des FEB à l'étape `dg` ;
  achats limités à la file des FEB, à la prise en charge et à la restitution
  (arbitrage, offres, validation = web). Consigné : DEC-038.
- D3 (alignement sur l'ERP) : point 18h sans écart validé et stock déduit une
  fois ; avec écart, attente du superviseur sans déduction ; déduction à la
  validation. DEC-039 (Proposée, Q-014) ; MTT-032 traité.
- `emuci-mobile`, commits locaux non poussés après `6cdea1f` : `6b3c0b0`
  (socle des 6 profils), `1eef6e2` (ancrages par lot), `cd41271` (6 lots),
  `7b35451` (intégration), `e07c66c` (correction du cycle 1), `94d899e`
  (affichage du stock du matin). Suivi : MTT-033.
- Revues : 2 FAIL au premier passage (double réajustement du stock du matin
  en cas de changement de décision ; fonctions du coordinateur ouvertes aux
  nouveaux rôles côté simulateur), corrigés ; revue de vérification PASS.
- Défaut trouvé sur l'appareil : décision du GSB enregistrée mais affichage
  trompeur (« Avec écart », formulaire vide) → corrigé (libellé « Écart
  autorisé », « N écarts décidés », encadré « Décision enregistrée »).
- Livrables hors dépôt : `EMUCI-test-1.0.0-test.7.apk` et
  `EMUCI-test-1.0.0-test.8.apk` (release R8 universels, clé debug ;
  empreintes dans MTT-016).
- Documentation : DEC-038, DEC-039 ; MTT-033 à MTT-047 ; Q-014 ; Q-013
  complétée (points 11 et 12) ; TRV-009 (pas de slug « gsb », PDG = rôle
  `lecteur`) et TRV-015 complétés ; `ROADMAP_API_V1.md` complétée (endpoints
  des profils supplémentaires, contrats signalés) ; RSK-017, RSK-018 et
  RSK-020 complétés.
- Correction documentaire : `d07e209` n'est plus « local, non poussé » ; il
  a été réécrit en `7a341db` par le rebase du 2026-12-26 (18:23 UTC) sur
  `upstream/main` `c26ced4`, et la branche `docs/mobile-tablette` a été
  poussée sur le fork (`f14ab77`, constaté par le scribe).

### Tests

`emuci-mobile` : 662 tests verts. Sonde de non-régression indépendante
(comptes coord, coord.bloque, magasinier, livreur à 08:10, 14:30 et 18:40) :
identique à `6cdea1f` hors effet de D3. QA sur téléphone réel (Samsung S23) :
APK test.7 (passes 1 et 2) et test.8 PASS. Tablette non essayée (émulateur
en attente, MTT-024).

### Suites

- Arbitrages du chef de projet : Q-014 ; Q-013 points 11 et 12.
- Push de `emuci-mobile` sur accord du chef de projet.
- Corrections mineures MTT-034 à MTT-047.
- Vérification tablette sur émulateur (MTT-024).
- Partage éventuel de l'APK test.8 (décision du chef de projet).

---

## 2026-12-26 — Feuille de route de l'API, icônes adaptatives, déverrouillage, tablette

### Objectif

Répondre à la demande du chef de projet du jour : « commence par faire une
roadmap pour l'api partageable a mon collaborateur mais qui sera
principalement notre feuille de route a nous afin de dynamiser l'app
mobile » ; poursuivre la préparation de la démonstration.

### Réalisé

- Feuille de route `ROADMAP_API_V1.md` (architect : STATUS READY) : principes,
  authentification (option B recommandée), inventaire des endpoints, règles
  transverses, lots L0 à L6 et jalons hypothétiques à partir du 2027-01-05,
  10 décisions à arbitrer avec le mainteneur de l'ERP (Q-013), changements
  côté application. Statut : proposition, rien n'est engagé ; non transmise.
  TRV-015 complété ; Q-001, Q-010 et Q-012 complétées.
- Constat en lecture de code : WEB-011 (`notif_mark_read` marque lue pour
  tous une notification diffusée à tous) — non corrigé, non transmis.
- Déverrouillage de l'application par le moyen du téléphone : DEC-030
  validée par le chef de projet (outil de questions) ; implémentation en
  cours (APK v6 visé avant la démonstration).
- Icônes adaptatives de l'application : monogramme « Ei » tiré du logo, sur
  fond bleu nuit (le mot complet ne ferait que 11 dp sur l'icône). Vérification
  sur appareil réel : non consignée.
- Complément (fin de journée) — `emuci-mobile`, branche `main`, commits
  locaux non poussés après `d836fe5` :
  - `85b0275` : palette du logo, persona, aides, icône recadrée ;
  - `8ba80a6` : application vivante (animations utiles, retours d'action,
    alertes, catalogue de messages au vouvoiement, bip au scan, rappels du
    coordinateur à 12h45 et 17h45) ;
  - `d5e426c` : icônes tirées du logo (monogramme « Ei », DEC-036) ;
  - `d566ec9` : déverrouillage par le moyen du téléphone (DEC-030) — QA FAIL
    puis 2 cycles de correction, revue sécurité PASS, re-QA PASS ;
  - `6cdea1f` : session de démonstration conservée au redémarrage, version
    fixée à la construction (`APP_VERSION`).
- Complément (2026-12-26, après l'entrée ci-dessus) — push normal (sans
  force) de `emuci-mobile` `main`, sur demande explicite du chef de projet
  (« Faisons un push ») : `d836fe5..6cdea1f`, 7 commits (`ce815d7`,
  `e0a69a9`, `85b0275`, `8ba80a6`, `d5e426c`, `d566ec9`, `6cdea1f`) ; aucun
  ne mentionne d'outil d'IA. Les commits listés ci-dessus ne sont donc plus
  locaux seulement (RSK-018). Push de la branche ERP `docs/mobile-tablette`
  prévu juste après le commit de documentation : résultat non consigné ici.
- Décisions du chef de projet (outil de questions) : DEC-031 (animations
  utiles, messages écrits, vouvoiement), DEC-032 (rappels locaux et bip
  avant la démonstration), DEC-033 (dépendances), DEC-034 (palette du logo,
  web non concerné), DEC-035 (règles du point du jour, Q-012 répondue) ;
  icône proposée DEC-036 (à confirmer) ; décision de l'orchestrateur
  DEC-037 (réglage du verrou conservé à la déconnexion).
- Livrables hors dépôt : APK v4, v5, v6 debug et APK de test release
  `EMUCI-test-1.0.0-test.6.apk` (empreintes dans MTT-016). Le chef de projet
  prévoit de le diffuser au groupe IT pour tests et retours (diffusion non
  confirmée à la date de l'entrée).
- Fork ERP : branche `docs/mobile-tablette` poussée (`99c8026`, résultat
  consigné dans DEC-029) ; `d07e209` local, non poussé. *(Corrigé le
  2026-12-27 : réécrit en `7a341db` par le rebase du 2026-12-26 et poussé
  avec `f14ab77`.)*
- Backlog : MTT-024 à MTT-032 créés ; risques RSK-019 et RSK-020 créés ;
  RSK-017 atténué.

### Tests

Aucun test consigné pour la feuille de route (documentaire).
`emuci-mobile` (`6cdea1f`) : 481 tests verts, `flutter analyze` 0.
Essais sur appareil réel (Samsung S23 Ultra, Android 17, navigation par
gestes) : APK v6 PASS ; APK de test PASS (détail dans MTT-016). Non
vérifiés : son du bip, code de bobine valide, aperçu caméra, écran de
démarrage, icône dans le tiroir, « utiliser le code », aperçu des
applications récentes. Aucune tablette essayée.

### Suites

- Recueillir les retours du groupe IT sur l'APK de test.
- Push des commits `emuci-mobile` et de la documentation : seulement sur
  accord du chef de projet.
- Tablette : pas d'appareil disponible ; vérification sur émulateur demandée
  par le chef de projet, à venir (MTT-024).
- Arbitrer Q-013 avec le chef de projet et le mainteneur de l'ERP ;
  réarbitrer le point rejeté (« rejeté = fait » décidé côté app le
  2026-12-26, contre la recommandation de l'architect d'aligner l'app sur
  l'ERP).
- Partager `ROADMAP_API_V1.md` avec le mainteneur de l'ERP sur accord du chef
  de projet.

---

## 2026-12-26 — Libellé « Système », DEC-028 validée, dépôt distant `emuci-mobile`, mise à jour du fork

### Objectif

Appliquer les consignes du chef de projet du jour : corriger le libellé
« Système », confirmer les dépendances caméra, créer le dépôt distant de
l'application, mettre à jour la branche du fork ERP.

### Réalisé

- `emuci-mobile` `d836fe5` (« Profil : sélecteur de thème sans libellé coupé
  sur petit écran ; README sans chemin personnel ») : défaut LOW relevé par
  la QA du lot 2 (libellé « Système » coupé dans Profil > Thème à 360 dp,
  présent dans l'APK v3). Le sélecteur mesure ses libellés : en ligne avec
  icônes / en ligne sans icônes / en colonne à grande taille de texte ;
  7 tests ajoutés (`test/widget/theme_selector_test.dart`). README :
  chemins personnels remplacés par `%USERPROFILE%` / `%LOCALAPPDATA%`.
- DEC-028 → Validée : confirmée par le chef de projet, en attendant l'essai
  sur téléphone réel.
- Dépôt distant créé à la demande du chef de projet :
  `https://github.com/adonko3xBitters/emuci-mobile`, privé ; `main` poussée
  (`d836fe5`) et suivie ; `feature/corrections`, `feature/magasinier`,
  `feature/livreur` (fusionnées) restent locales. RSK-018 → Maîtrisé.
- APK v3 (`emuci-mobile-demo-debug-2026-12-26-v3.apk`, `95f3265`) :
  empreinte SHA-256 consignée dans MTT-016.
- Fork ERP : mise à jour de `origin/docs/mobile-tablette` demandée par le
  chef de projet ; à faire par force push `--force-with-lease` (branche
  locale rebasée sur `upstream/main`). Constat du scribe avant le push :
  fork à `983a96b`, 5 commits propres au fork, 49 propres à la branche
  locale (HEAD `c4a9f6e`) ; `git cherry HEAD origin/docs/mobile-tablette` :
  les 5 commits marqués « - » (équivalent local), aucun contenu perdu.
  Exception explicitement autorisée à « jamais de force push » : DEC-029.
  Résultat du push : non consigné dans cette entrée.

### Tests

QA PASS de `d836fe5` : `flutter analyze` 0 issue, 276 tests verts. Limites :
tests de widgets uniquement, aucun rendu réel ; l'APK v3 ne contient pas la
correction (prochain APK). LOW acceptés : libellés dupliqués entre la liste
mesurée et les segments ; marges 32/26 dp en constantes. Toujours aucun
essai sur appareil réel (RSK-017).

### Points d'attention

- Le nom d'utilisateur Windows subsiste dans l'historique Git d'`emuci-mobile`
  (4 lignes d'un ancien commit du README) : accepté car dépôt privé ;
  réécriture d'historique non faite (opération destructive).
- Un commit déjà présent sur le fork (« Système multi-agents … », antérieur au
  chantier ; local `ed91d18`) contient le nom d'un outil dans son message,
  contrairement à DEC-007 : préexistant, non réécrit (DEC-009).

### Question

Q-012 : faut-il imposer l'ordre 9h → 13h → 18h dans la saisie du point du
jour ? L'application ne l'impose pas aujourd'hui (règle métier, décision du
chef de projet).

### Documentation mise à jour

- `DECISIONS.md` : DEC-028 → Validée ; DEC-029 créée ; DEC-018 (remplacée
  par DEC-029 pour le sort du fork), DEC-009 et DEC-025 complétées.
- `RISQUES.md` : RSK-018 → Maîtrisé.
- `BACKLOG.md` : MTT-008, MTT-010 complétés ; MTT-016 (empreinte v3).
- `QUESTIONS_OUVERTES.md` : Q-012 créée.
- `ETAT_ACTUEL.md`, `HANDOFF.md`, ce journal.

---

## 2026-12-25/26 — Application `emuci-mobile` : lots 1 à 4b, QA d'ensemble, APK de démonstration

### Objectif

Produire la V1 de démonstration de l'application Flutter (coordinateur de
site, magasinier, livreur) sur données simulées avant l'échéance du
2027-01-04 (DEC-022, DEC-023, DEC-026).

### Réalisé (dépôt `emuci-mobile`, branche `main`, local, aucun remote)

- `bc65403` squelette ; `586f421` lot 1 (socle, thème, connexion, accueil par
  rôle, stock, notifications) — QA PASS ; `39605a9` lot 2 (point du jour :
  saisie en 6 étapes, brouillon local, valider / soumettre, bloqué, sans
  production) — QA PASS ; `001bd52` lot 3a (réceptions : fiche signée
  obligatoire comme dans l'ERP, litige, messages) — QA FAIL puis PASS après
  1 cycle (puce illisible corrigée dans le thème).
- Développement parallèle par git worktree : `feature/corrections` `3f1041c`
  (lot 3b, corrections et réajustements), `feature/magasinier` `7b2a03c`
  (lot 4a, préparation, scanner partagé `mobile_scanner`, expédition,
  historique), `feature/livreur` `900b679` (lot 4b, enlèvement avec scan,
  livraison avec photo du bon signé obligatoire comme dans l'ERP) ; fusions
  `b124e7f`, `80bf207`, `7435c9d`.
- `c326d14` écarts post-fusion : motif obligatoire par bobine pour les
  réajustements (comme dans l'ERP), compteurs corrections + réajustements,
  contraste d'onglet.
- QA d'ensemble : FAIL cosmétique → 2 cycles → PASS ; `95f3265` finitions :
  libellés, pluriels, identifiants insécables, messages hors ligne homogènes,
  bouton désactivé avec raison partout, glyphes présents dans les polices
  embarquées (test cmap).
- Rôles : `coordinateur_site`, magasinier, livreur ; autres rôles → écran
  « utilisez l'application web ».

### Tests

269 tests verts ; `flutter analyze` 0 issue. Rendus vérifiés en simulation
de viewport (Chromium headless, build web) et tests de widgets. **Aucun essai
sur appareil réel** (aucun appareil branché) : caméra, lampe, vibrations,
`image_picker`, ouverture des réglages non vérifiés (RSK-017).

### Environnement et livrables

- Outillage Android installé sur le poste, licences acceptées par le chef de
  projet le 2026-12-25 : SDK (platform-tools, platforms 35 et 36,
  build-tools 36.0.0, NDK 28.2.13676358, cmake 3.22.1), JDK 21 ; environ
  10 Go (RSK-016 → Maîtrisé).
- APK de démonstration (debug, données simulées, `livrables/` hors dépôt) :
  v1 du 2026-12-25 (lots 1 et 2, SHA-256 `3d2b03a5…0694f`) ; v2 du
  2026-12-26 (4 rôles, SHA-256 `4279afd5…670c1a`) ; v3 en construction sur
  `95f3265` : à compléter.
- Dépendances ajoutées : `image_picker ^1.2.4`, `mobile_scanner ^7.5.1` ;
  permission Android `CAMERA` (non obligatoire) ; `MainActivity.kt` : canal
  pour ouvrir les réglages (DEC-028).

### Décisions

- DEC-027 (orchestrateur, décision d'implémentation) : sous 412 dp, barre du
  bas du coordinateur « Accueil · Point · Réceptions · Plus » (5 libellés en
  14 sp impossibles à 360 dp).
- DEC-028 (Proposée) : dépendances et permission ci-dessus, ajoutées sous
  l'accord de principe sur Flutter ; confirmation explicite à obtenir.

### Écarts métier connus (à porter au contrat `/api/v1`, TRV-015)

Enlèvement : autorisation N+1 et photos des bons de sortie non modélisées,
scan contrôlé côté client seulement (MTT-017) ; observations de livraison non
enregistrées par l'action `livrer` de l'ERP (MTT-018) ; « Signaler » une
bobine non attendue local seulement (MTT-019) ; préparation partielle par
ligne non gérée (MTT-020) ; endommagements simplifiés dans le point du jour
(MTT-021) ; prise en charge non traitée (MTT-022) ; dépôt HTTP entièrement en
`UnimplementedError`, API absente (MTT-023).

### Dépôt ERP

Le 2026-12-26 : `git pull --rebase` de `upstream/main` sur
`docs/mobile-tablette` (3 commits amont « Réglages » OptoPlate / Brique :
`pages/admin/reglages.php`, `includes/brique*.php`), sans conflit ;
`upstream/main` = `cae0552` ; nos 6 commits réécrits (dernier `c6585bf`).
`origin/docs/mobile-tablette` a divergé (5 / 48, constaté par le scribe) : un
push exigerait un force push → accord explicite requis ; rien poussé. Page
Réglages à ajouter au prochain rejeu de non-régression desktop.

### Difficultés

Le garde-fou empêche les agents developer de commiter et de fusionner : les
commits locaux de `emuci-mobile` sont faits par l'orchestrateur.

### Documentation mise à jour

- `BACKLOG.md` : MTT-008, MTT-010 à MTT-013 → Réalisé ; MTT-014, MTT-016 →
  À tester ; MTT-015 → En cours ; MTT-009 complété (statut inchangé) ;
  MTT-017 à MTT-023 créés.
- `DECISIONS.md` : DEC-027 et DEC-028 créées.
- `RISQUES.md` : RSK-016 → Maîtrisé ; RSK-017 et RSK-018 créés.
- `SUIVI_TRANSVERSE.md` : TRV-015 complété.
- `ETAT_ACTUEL.md`, `HANDOFF.md`, ce journal.

### Suites

APK v3 ; essai sur appareil réel ; démonstration du 2027-01-04 ; puis API
`/api/v1` sur `feature/mobile-api` depuis `upstream/main`, en coordination
avec GayeGuy. En attente : push du fork après rebase ; remote de
`emuci-mobile` ; confirmation de DEC-028.

---

## 2026-12-25 — Arbitrages, cadrage de l'application native (MTT-007), bascule vers Flutter

### Objectif

Faire trancher les suites de MTT-006, produire le cadrage de l'application
native et engager son développement avant l'échéance fixée par le chef de
projet.

### Arbitrages du chef de projet (outil de questions, DEC-006)

1. Stockage MTT-006 : captures prioritaires, `MANIFESTE.csv` et
   `COMPARAISON.csv` versionnés ; images de différence hors dépôt (DEC-020).
   Exécution : 66 images prioritaires copiées dans
   `../captures/MTT-006_2026-12-24/diff/` (174 images au total avec le
   menu) ; SHA-256 vérifiés 66/66 par le developer puis revérifiés par
   l'orchestrateur (0 écart) ; le garde-fou ayant refusé la suppression
   récursive au developer, le dossier `rapports/MTT-006_2026-12-24/diff/` a
   été supprimé par l'orchestrateur sur autorisation explicite du chef de
   projet ; colonne `image_diff` de `COMPARAISON.csv` réécrite (174 cellules,
   chemins relatifs à la racine du dépôt), aucune autre colonne modifiée ;
   dossier MTT-006 du dépôt : environ 19 Mo.
2. `compare.js` conservé dans `outils/` (DEC-021) : créé par le developer
   (paramétré, gardes, `--a-sec`) ; essai de non-régression : CSV identique
   hormis `image_diff`, 174 images identiques ; `outils/README.md` complété.
   QA en cours.
3. Commit local autorisé (sans push).
4. Étape 3 = cadrage natif (MTT-007) ; MTT-002 allégé (repli web), passé en
   basse priorité (P3) vu l'échéance (DEC-019 complétée).
5. Confirmation écrite du changement de périmètre (cahier des charges §11) :
   réponse « Commence déjà par les écrans et quand les API seront
   disponibles, on les implémentera. Il n'y a pas de temps à perdre. J'ai une
   deadline pour le 4 janvier 2027. » → avancer sans confirmation écrite,
   échéance V1 au 2027-01-04 (DEC-022, RSK-014 accepté).
6. Périmètre V1 élargi : coordinateur de site, livreur, magasinier (DEC-023).
7. Développement par notre chantier ; Android d'abord, téléphone et tablette
   (DEC-024).
8. Technologie : Flutter (DEC-011 → Validée) ; dépôt séparé `emuci-mobile`, à
   côté du dépôt ERP (DEC-025).
9. Démarche : écrans d'abord sur données simulées, couche d'accès conforme au
   futur `/api/v1` (DEC-026) ; l'API côté ERP reste TRV-015.

### MTT-007 — note de cadrage (architecte, READY)

Consignée dans `NOTE_CADRAGE_APP_NATIVE.md` : aucune API métier dans l'ERP
(`api/equipements.php` retiré, `api/notifications.php`, `api/export.php`) ;
actions AJAX couplées à la session (302 au lieu de 401, `X-Requested-With`,
pas de CORS, de `Bearer` ni de CSRF) ; réutilisables : `can()`,
`auth_login()`, précédents de jetons, `scan_bobine` en JSON ; options backend
(a) `/api/v1` dans le monolithe (proposée, conditionnelle), (b) BFF, (c)
actions AJAX (POC jetable) ; authentification par jetons ; hors ligne V1
proposé niveau 1 + brouillon local ; ébauche d'endpoints ; tables supposées
`api_tokens`, `api_idempotence` ; plan 0 à 6 ; risques R1 à R10 ; questions
restantes.

### Travaux lancés

Installation du SDK Flutter dans le profil utilisateur (en cours) ; squelette
du dépôt `emuci-mobile` et architecture de l'application (MTT-008) ;
spécification UX des écrans V1 (MTT-009). Aucun résultat consigné à ce jour.
Constat : aucun SDK Android sur le poste (RSK-016). Le garde-fou bloque `npm`,
`composer` et `pip`, pas `flutter` : pas d'ajustement nécessaire selon
l'orchestrateur.

### Documentation mise à jour

- Créé : `NOTE_CADRAGE_APP_NATIVE.md`.
- `DECISIONS.md` : DEC-011 → Validée (Flutter) ; DEC-019 complétée ; DEC-020
  à DEC-026 créées.
- `QUESTIONS_OUVERTES.md` : Q-009 → Partiellement répondue ; Q-010, Q-011
  créées ; Q-001, Q-005, Q-006 complétées.
- `RISQUES.md` : RSK-014, RSK-015, RSK-016 créés ; RSK-012 et RSK-013
  complétés.
- `BACKLOG.md` : MTT-007 → Réalisé ; MTT-008 à MTT-016 créés ; MTT-002 → P3 ;
  MTT-005 et MTT-006 complétés (mention des images de différence corrigée).
- `MATRICE_NON_REGRESSION.md`, `SUIVI_WEB_DESKTOP.md` (WEB-009, WEB-010) :
  chemins des images de différence corrigés (hors dépôt).
- `SUIVI_TRANSVERSE.md` (TRV-015), `OPPORTUNITES_MODERNISATION.md`
  (ARCH-002), `README.md`, `ETAT_ACTUEL.md`, `HANDOFF.md`, ce journal.

### Git

Commit local autorisé (DEC-020), non réalisé à la date de cette entrée ;
rien poussé (DEC-018).

### Suites

1. MTT-008 et MTT-009, puis MTT-010 et MTT-011 ; échéance 2027-01-04.
2. Verdict QA de `compare.js` ; commit local ; outillage Android (RSK-016).
3. Questions restantes par lot : Q-009, Q-010, Q-011, Q-001, Q-005, Q-006.

---

## 2026-12-24/25 — Étape 0 (remise à niveau) et étape 1 (MTT-006, rejeu de la matrice desktop)

### Objectif

Remettre l'environnement local au niveau d'`upstream/main` `6c580ef`, puis
rejouer la matrice MTT-003 sur le code actuel pour établir une nouvelle
référence desktop et détecter les régressions venues de l'amont (DEC-019,
RSK-012).

### Étape 0 (2026-12-24)

- 5 migrations amont jouées sur la base locale uniquement : 132 tables,
  18 rôles ; permissions inchangées (60 modules, 556 lignes).
- Dépendances à jour (PHPMailer 7.5.0, masterminds/html5 2.13.0) ; 7 comptes
  de test OK.
- Piège découvert : le volume Docker nommé `vendor` n'est pas repeuplé par
  `docker compose up --build` ; après tout changement de `composer.lock`,
  relancer `composer install` dans le conteneur `app`. Avertissement composer
  amont : « lock file is not up to date with composer.json ».

### Étape 1 — MTT-006 (exécution 2026-12-24, QA 2026-12-25)

1. Rejeu avec `outils/capture.js` sur `6eea562` (= `upstream/main` `6c580ef`
   + 5 commits de documentation), dossier `MTT-006_2026-12-24`, de 13:23:34Z
   à 13:31:19Z : 314 captures (106 prioritaires versionnées, 17,86 Mio ; 208
   de menu hors dépôt), `MANIFESTE.csv`, `COMPARAISON.csv` (320 lignes), 66
   images de différence prioritaires versionnées (11,39 Mio ; 108 hors dépôt).
2. Comparaison sans dépendance (Chromium / canvas, tolérance 16/255).
   Prioritaires : 40 identiques / 59 mineures / 7 importantes / 4 non
   comparées. Menu : 100 / 78 / 30 / 2 disparues (`interventions.php`, retiré
   du menu du superviseur par `0e0357c`, passage à GLPI, voulu).
3. Aucun changement HTTP, aucune erreur PHP, aucun débordement horizontal,
   aucune exception JS nouvelle ; différences expliquées par la date, les
   données et des évolutions fonctionnelles amont.
4. Régression desktop amont confirmée par la QA : tuiles KPI
   d'`equipements.php` à 1280 px (commit `72bc228` du 18/12) → WEB-008.
5. À qualifier : 5 px de défilement sur `commandes.php` (hypothèse non
   vérifiée : `e499d63`) → WEB-009 ; 6 commandes visibles pour
   `magasinier_entrepot` au lieu d'aucune (règle métier) → WEB-010.
6. WEB-005 et WEB-006 toujours présentes. `agents.php` et
   `inventaire_sessions.php` : 403 cohérent (relevé du developer, non
   revérifié par la QA).
7. Commits « Téléphone » : aucun effet visible en desktop ; mais
   `templates/footer.php` (l. 216-275) marque en desktop les tableaux d'au
   moins 4 colonnes et observe tout le document → TRV-011 complété (LOW).
8. Environnement : antivirus Kaspersky du poste injectant un script ; 1013
   POST vers un hôte Kaspersky bloqués par la garde 1 (hors `localhost`),
   sans effet visible.
9. Base : +13 LOGIN (7 capture + 6 curl), `sessions` +13, `last_login` ;
   aucune écriture métier.
10. QA indépendante : **VERDICT PASS 8/8** (2026-12-25) ; référence MTT-003
    intacte (106 SHA-256) ; 10 paires recalculées à l'identique ; cohérence
    classe ↔ SHA-256 sur 314/314.

Limites : exceptions JS de la référence reconstituées depuis
`MATRICE_NON_REGRESSION.md` (`results.json` de MTT-003 non conservé) ;
`compare.js` resté dans le scratchpad éphémère (conservation en attente de
décision).

### Documentation mise à jour

- `SUIVI_WEB_DESKTOP.md` : WEB-008, WEB-009, WEB-010 créés ; WEB-005 et
  WEB-006 complétés.
- `SUIVI_TRANSVERSE.md` : TRV-011 complété.
- `BACKLOG.md` : MTT-006 → Réalisé (QA PASS) ; MTT-001 (étape 0) ; MTT-005
  (points 4 et 5) ; MTT-002 (note) ; note de synthèse.
- `MATRICE_NON_REGRESSION.md` : section « Rejeu du 2026-12-24 (MTT-006) » ;
  référence desktop courante = MTT-006.
- `RISQUES.md` : RSK-012 atténué (statut maintenu à Actif).
- `ETAT_ACTUEL.md`, `HANDOFF.md`, ce journal.

### Git

Rien commité depuis `6eea562`, rien poussé (DEC-018). Non suivi :
`rapports/MTT-006_2026-12-24/` (environ 29 Mio), commit en attente de
décision du chef de projet.

### Suites

1. Arbitrages : commit de la documentation et du rapport MTT-006 ;
   conservation de `compare.js` ; suite de WEB-008 à WEB-010 ; `DEV_LOCAL.md`
   à compléter (piège du volume `vendor`).
2. MTT-002 allégé, puis MTT-007.

---

## 2026-12-24 — Reprise : rebase amont, adaptation téléphone de GayeGuy, full focus application native

### Objectif

Réconcilier la documentation avec l'état Git réel après le rebase de la
branche locale, consigner les arbitrages du chef de projet du jour et le plan
« Mesurer l'existant ».

### Constats (vérifiés par l'orchestrateur, lecture Git)

1. Le 2026-12-24 à 13:07 UTC, hors session d'orchestration, la branche locale
   `docs/mobile-tablette` a été rebasée par `git pull --rebase upstream main`
   (reflog). Nouvelle base : `upstream/main` = `6c580ef` (39 commits de plus
   que `954feea` ; 71 fichiers modifiés, +4286/-1320). Nouveaux identifiants :
   `5575ee3` (ex-`8b992d3`), `7d241ba` (ex-`8946b40`), `4b55655`
   (ex-`bb0d83d`), `2f96c20` (ex-`6799951`), `6eea562` (ex-`983a96b`). La
   branche du fork est restée à `983a96b` (poussée le 2026-12-14 avec
   accord) : divergence locale / fork.
2. GayeGuy a poussé dans `upstream/main`, les 21 et 23/12, une adaptation
   téléphone : `032acf4` (menu en tiroir et pages sans débordement,
   `templates/header.php` +46 lignes et 16 pages), `7e64342` (listes en
   cartes : Commandes, Bobines, Validation du stock, Point journalier),
   `96cda5f` (Équipements, PMMA et Articles), `800d23e` (toutes les listes en
   cartes), `03dcf80` (fenêtres adaptées), `e8cb6f0` (Mouvements
   d'équipements : boutons visibles sur téléphone). Tablette non visée
   explicitement. Aussi en amont : `includes/groupes_config.php` et
   `templates/header.php` modifiés (TRV-011), 5 nouvelles migrations SQL
   (`achats_25_offre_proforma`, `bons_sortie`, `bons_sortie_distribution`,
   `demandes_plateformes_piece_identite`, `equipements_maintenance`),
   `composer.json` / `composer.lock` (PHPMailer 7.5.0, masterminds/html5
   2.13.0).
3. La référence desktop MTT-003 (sur `954feea`) ne correspond plus au code
   actuel : elle devient la référence « avant GayeGuy-téléphone », utile pour
   détecter d'éventuelles régressions desktop venues de l'amont (à classer
   préexistantes pour le chantier).
4. Fichier non suivi `Logo EMUCI.png` apparu à la racine du dépôt, d'origine
   inconnue (pas de cette session) : signalé seulement.

### Arbitrages du chef de projet (2026-12-24)

1. Ne rien pousser pour l'instant, pas de force push ; décision au moment
   d'une PR (DEC-018).
2. Full focus sur l'application mobile et tablette ; « app » = application
   native pour le donneur d'ordre (DEC-011 : orientation validée, choix
   technologique en attente).
3. Plan « Mesurer l'existant » validé, étapes 0 à 3 lancées (DEC-019) :
   0 remise à niveau (en cours) ; 1 rejeu MTT-003 sur `6c580ef` (MTT-006) ;
   2 MTT-002 allégé (écrans terrain, repli web) ; 3 cadrage de l'application
   native en lecture seule (MTT-007), étape réorientée par l'orchestrateur à
   la suite du choix natif. Puis 4 coordination avec GayeGuy, 5 DEC-010 à
   DEC-013, 6 implémentation par lots.

### Documentation mise à jour

- `DECISIONS.md` : DEC-011 mise à jour ; DEC-018 et DEC-019 créées ; note
  d'identifiant dans DEC-009.
- `QUESTIONS_OUVERTES.md` : Q-009 créée ; Q-003 enrichie ; Q-001 et Q-006
  complétées.
- `SUIVI_TRANSVERSE.md` : TRV-011 complété ; TRV-015 créé (Identifié).
- `OPPORTUNITES_MODERNISATION.md` : ARCH-002, note d'historique.
- `RISQUES.md` : RSK-011, RSK-012, RSK-013 créés ; RSK-002 complété.
- `BACKLOG.md` : MTT-006 et MTT-007 créés ; MTT-002 allégé ; note d'étape 0
  dans MTT-001 ; ordre recommandé mis à jour.
- `ETAT_ACTUEL.md`, `HANDOFF.md`, ce journal.

### Git

Rien poussé (DEC-018). Documentation modifiée non committée à la date de
cette entrée.

### Suites

1. Terminer l'étape 0 (environnement local : reconstruction Docker,
   5 migrations, comptes) ; résultats à consigner.
2. MTT-006, puis MTT-002 allégé, puis MTT-007.

---

## 2026-12-14 — Conservation de l'outil de capture (RSK-010, DEC-017)

### Objectif

Rendre la matrice de non-régression rejouable en conservant hors du
scratchpad le script de capture utilisé pour MTT-003.

### Travaux réalisés

- Décision du chef de projet (DEC-017, 2026-12-14) : script conservé dans le
  dépôt, sous `docs/mobile-tablette/outils/` (`capture.js`, `analyse.js`,
  `README.md`) ; commit local autorisé, sans push.
- Developer : retrait des chemins propres au poste (variables
  d'environnement, défauts relatifs au dépôt) ; ajout d'une garde 0 (refus si
  l'hôte de `BASE_URL` n'est pas `localhost`/`127.0.0.1` ; refus si les
  sorties non versionnées sont dans le dépôt) et d'une option `--a-sec`
  (démarrage à sec, sans navigateur ni écriture). Logique de capture inchangée.
- Écart de comportement voulu : la colonne `commit` du manifeste suit
  désormais `HEAD` (forçable par la variable `COMMIT`).

### Résultats

- QA indépendante : VERDICT PASS (6/6). Preuves : diff avec l'original limité
  à l'en-tête de configuration et à une ligne `mkdirSync` ; gardes 1 et 2,
  parcours, largeurs, nommage et manifeste inchangés ; `analyse.js` produit
  une sortie identique à l'original (diff vide, 380 lignes) ; aucun chemin du
  poste ni mot de passe ; `--a-sec` : rc=0, sans écriture ; garde 0 : refus
  (rc=3) de `example.com`, `localhost.example.com`, `localhost@example.com`,
  `file://`, `[::1]`, et d'un `HORS_DEPOT_DIR`/`TRAVAIL_DIR` dans le dépôt ;
  aucune capture complète relancée ; référence intacte (66 SHA-256
  recontrôlés).
- Écarts LOW acceptés par l'orchestrateur, non corrigés, consignés dans
  MTT-005 (P3) : `analyse.js` sans argument plante sur une trace brute si
  `results.json` est absent de l'emplacement par défaut (cas de la référence
  actuelle) ; `DEPOT_DIR` non contrôlé par la garde 0 ; message git « fatal:
  not a git repository » si `EMUCI_REPO` ne pointe pas vers un dépôt.

### Documentation mise à jour

- `DECISIONS.md` : DEC-017 (Validée).
- `RISQUES.md` : RSK-010 Actif → Maîtrisé.
- `MATRICE_NON_REGRESSION.md` : procédure de rejeu renvoyée à
  `outils/README.md` ; limite « script éphémère » levée (texte barré conservé).
- `BACKLOG.md` : MTT-005 créé ; note « outil réutilisable » dans MTT-002.
- `ETAT_ACTUEL.md`, `HANDOFF.md`, ce journal.

### Git

Fichiers de la session (documentation, `MATRICE_NON_REGRESSION.md`,
`rapports/MTT-003_2026-12-14/`, `outils/`) committés sur `docs/mobile-tablette` :
commit local du 2026-12-14, non poussé (autorisé par DEC-017).

### Suites

1. MTT-002 : mesures à l'écran par rôle en viewport mobile et tablette, à
   partir de `outils/capture.js`.
2. MTT-005 (P3, non bloquant).

---

## 2026-12-14 — MTT-003 : matrice de non-régression desktop

### Objectif

Figer le comportement desktop de référence (1280 et 1440 px) avant toute
modification du code, par rôle, et le faire contrôler par une QA indépendante.

### Travaux réalisés

- Reprise en nouvelle session ; contrôle d'outillage (voir ci-dessous).
- Capture des parcours prioritaires et des pages de menu de 7 rôles sur
  l'application Docker locale (commit `6799951`, code applicatif identique à
  `upstream/main` `954feea`), par un script Node sans dépendance pilotant le
  Chromium en cache par le protocole DevTools.
- Rédaction de `MATRICE_NON_REGRESSION.md` et du manifeste
  `rapports/MTT-003_2026-12-14/MANIFESTE.csv`.
- Arbitrages du chef de projet : DEC-014 (stockage des captures), DEC-015
  (`superadmin` limité à 5 parcours témoins), DEC-016 (vue des corrections du
  coordinateur acceptée vide).
- QA indépendante, puis correction des 5 écarts mineurs relevés dans la matrice.

### Résultats

- 316 captures : 106 versionnées (17,8 Mio), 210 hors dépôt ; 0 erreur PHP ;
  0 débordement horizontal du document ; 10 requêtes POST bloquées par la
  garde ; aucune écriture métier en base.
- QA indépendante : VERDICT PASS, 10/10 critères. Preuves : 316 SHA-256 et
  tailles recalculés conformes au manifeste, liste du manifeste = disque (aucun
  orphelin) ; 88 + 18 chemins de la matrice existants ; diff
  `954feea..6799951` sans fichier applicatif ; logs de l'application depuis
  17:33Z : 0 fatal/warning/notice, seuls POST = 15 `/login.php` ; requête sur
  toutes les colonnes horodatées : seules `audit_log.created_at` (15) et
  `users.last_login` (7), aucune écriture métier ; gardes 1 et 2 vérifiées
  dans le script ; aucun secret dans les fichiers ; 8 captures ouvertes et
  conformes à la matrice.
- Reviewer non lancé (optionnel : aucun code, SQL ni droit modifié).
- Écarts mineurs de la QA corrigés dans la matrice : décompte du manifeste
  (353 lignes de données = 316 captures + 37 `non_execute`) ; intervalle des
  compteurs 17:33Z → 17:55Z (première exécution remplacée terminée à
  17:47:11Z, connexion d'essai à 17:35:59Z, exécution retenue ; 15 LOGIN =
  7 + 7 + 1) ; dépendance de la barre latérale à l'ordre de parcours
  (`accueil.php?set_groupe=…`, navigations absentes du manifeste) ;
  `inventaire_export.php` sans `export=` = simple formulaire ; mentions de
  statut QA mises à jour.

### Constats

- A2 / WEB-005 : cause confirmée par la QA dans `pages/equipements.php` —
  `<select id="eNom_id">` (l. 1193) dans le bloc `if($can_create || $can_update)`
  (l. 1172-1272), script l. 1385 non conditionné → TypeError pour les rôles
  sans création ni modification sur les équipements. Préexistante.
- A3 / WEB-006 : contrôlée par la QA sur `05_reception_site_liste_1440.png`.
- A1 : 403 de `magasinier_entrepot` cohérent avec les droits en base
  (`commandes` `can_read` 1, `pdg_overview` `can_read` 0 ; `articles.php`
  exige `consommables`/`can_read`) — pas une anomalie.
- Constat en marge de la QA, non analysé : `pdg_overview` en `can_read = 0`
  pour `magasinier_entrepot`, mais présent dans son menu et en HTTP 200 →
  WEB-007, À qualifier, non transmis (habilitations : accord du chef de projet
  requis pour toute correction).

### Outillage

- Installation de Playwright refusée par le garde-fou dépendances ; pilotage
  DevTools direct du Chromium en cache fonctionnel (`capture.js`).
- `capture.js` n'existe que dans le scratchpad de session, éphémère : RSK-010,
  emplacement de conservation à décider par le chef de projet.
- Garde-fou Bash du `scribe` vu en action en session réelle (refus d'une
  redirection hors périmètre) ; hook d'écriture vérifié par exécution manuelle
  du script avec des entrées JSON (refus `docs/` et `CLAUDE.md`, autorisation
  `docs/mobile-tablette/`) ; limite connue : le `scribe` ne peut pas supprimer
  de fichier (`rm` refusé).

### Fichiers

- Créés (non suivis) : `MATRICE_NON_REGRESSION.md`,
  `rapports/MTT-003_2026-12-14/` (106 PNG et `MANIFESTE.csv`).
- Modifiés : `DECISIONS.md`, `SUIVI_WEB_DESKTOP.md`, `BACKLOG.md`,
  `RISQUES.md`, `ETAT_ACTUEL.md`, `HANDOFF.md`, `JOURNAL_DE_TRAVAIL.md`.
- Aucun fichier applicatif modifié.

### Git

Rien commité ni poussé pour MTT-003. HEAD `6799951` ; commits locaux non
poussés : `8946b40`, `bb0d83d`, `6799951`.

### Suites

1. Conserver `capture.js` hors du scratchpad (décision du chef de projet).
2. MTT-002 (mesures à l'écran).

---

## 2026-12-14 — Prise en main et mise en place de la documentation

### Objectif

Comprendre l'existant, vérifier les dépôts, obtenir les premiers arbitrages et
mettre en place la documentation permanente du chantier.

### Travaux réalisés

- Audit général de l'existant (`audits/AUDIT_EXISTANT_2026-12.md`).
- Audit mobile et tablette, par analyse statique du code
  (`audits/AUDIT_MOBILE_2026-12.md`).
- Prise en main : lecture du code, de l'historique Git, du cahier des charges v3.0.
- Vérification des dépôts GitHub et de leurs branches (lecture seule).
- Arbitrages du chef de projet : DEC-001 à DEC-009.
- Mise en place de la documentation dans `docs/mobile-tablette/` et déplacement
  des audits dans `audits/`.
- Outillage : agent `scribe` (écriture limitée par hook), synthèse des règles
  dans `.claude/rules/mobile-tablette.md`, section de renvoi en fin de `CLAUDE.md`.

### Constats clés

- Dépôt de référence : `GayeGuy/ERP-EMUCI-V2` (`main`, PostgreSQL) ; ligne MySQL
  active : `RUTHAXELLE/stockapp` `vps-mysql` ; double maintenance.
- Le chef de projet contribue par fork (`origin`) et PR ; aucune PR n'a jamais
  été ouverte sur le dépôt de référence.
- Aucun test automatisé ; pas de protection CSRF applicative.
- `CLAUDE.md` contient plusieurs inexactitudes (TRV-009).
- Cahier des charges v3.0 : Render/Neon = recette ; mobile pour les
  coordinateurs (D2, CA-9) ; application native hors périmètre (§11).

### Fichiers

- Créés : `README.md`, `ETAT_ACTUEL.md`, `HANDOFF.md`, `DECISIONS.md`,
  `QUESTIONS_OUVERTES.md`, `RISQUES.md`, `JOURNAL_DE_TRAVAIL.md`, `BACKLOG.md`,
  `SUIVI_WEB_DESKTOP.md`, `SUIVI_TRANSVERSE.md`, `OPPORTUNITES_MODERNISATION.md`
  (dans `docs/mobile-tablette/`) ; `.claude/rules/mobile-tablette.md`.
- Déplacés et corrigés : `audits/AUDIT_EXISTANT_2026-12.md`,
  `audits/AUDIT_MOBILE_2026-12.md`.
- Modifié : `CLAUDE.md` (ajout d'une section à la fin).

### Tests

Aucun test applicatif. Contrôles de format seulement (encodage, fins de ligne,
identifiants non dupliqués, absence d'adresse e-mail).

### Difficultés

L'audit général affirmait à tort que la branche `vps-mysql` n'existait que sur
`RUTHAXELLE/stockapp` ; `GayeGuy/ERP-EMUCI-V2` la possède aussi (abandonnée).
Erreur corrigée le jour même dans l'audit (encadré « Corrections du 2026-12-14 »).

### Décisions

DEC-001 à DEC-009 validées ; DEC-010 proposée ; DEC-011 à DEC-013 en attente.

### Suites

Phase 1 : MTT-001 (environnement local), MTT-003 (non-régression desktop),
MTT-002 (mesures), MTT-004 (correction de l'audit mobile), TAB-001.

### Complément du 2026-12-14 — mise en route de la phase 1

Faits vérifiés par l'orchestrateur :

1. `docker compose up -d --build` réussi : conteneurs `app` (port 8080) et `db`
   (port 55432) démarrés ; bilan d'`initdb` : 103 tables créées, 0 erreur.
2. `docker/initdb.sh` charge une liste écrite en dur de 53 fichiers SQL
   (dernière modification : 2026-12-09). Sur les 133 fichiers de `sql/`,
   69 migrations PostgreSQL n'y figurent pas (rôles `livreur` et
   `magasinier_entrepot`, commandes, PMMA en cartons, inventaires rivets, PMMA
   et équipements, notifications par mail, verrouillage contre la force brute,
   historique des entrées, coût de revient, traçabilité des endommagements).
   Exclus par conception : fichiers MySQL, scripts `recette_*`,
   `purge_equipements_informatique_20261001.sql`. Sans action, l'environnement
   local n'est pas représentatif de `main` (TRV-013).
3. Les 69 migrations ont été jouées sur la base locale uniquement (DEC-005),
   dans l'ordre de leur création dans Git (`git log --diff-filter=A`),
   69/69 sans erreur : 128 tables, 18 rôles. `docker/initdb.sh` non modifié
   (fichier commun).
4. Piège Git Bash : voir « Difficultés » ci-dessous.
5. Écart de documentation : cahier des charges 114 tables (§8) et 133 (§3) ;
   mesuré 103 puis 128. Non élucidé (TRV-014).
6. Comptes de test créés dans la base locale uniquement, selon `DEV_LOCAL.md`
   (rôles par slug) : `coord`, `superv`, `gsb`, `livreur`, `magasin`, `pdg`,
   `super`, adresses `<nom>.dev@local.test`, mot de passe : voir `DEV_LOCAL.md`.
   Connexion réussie pour les 7 comptes (`success:true`), accueil en HTTP 200.
7. Données locales : 21 sites, 1 421 bobines, 16 points journaliers,
   7 commandes, 23 équipements, 344 lignes de permissions. Volumétrie faible,
   représentativité limitée (RSK-009).
8. Outillage de mesure disponible : Node v26.13.1, npx 11.20.0, navigateurs
   Playwright en cache (chromium-1248) ; script de mesure hors du dépôt, sans
   nouvelle dépendance.
9. Agent `scribe` (DEC-003) : QA indépendant PASS (32/32 cas du hook de
   périmètre, 33/33 cas du contrat, 0 écart de non-régression pour les autres
   agents). Chargement réel en session non exécuté. Constat LOW accepté : la
   preuve d'écriture du contrat est heuristique (toute tentative Edit/Write
   dont le chemin contient `docs/mobile-tablette/` compte, même refusée ou
   échouée) ; la barrière d'écriture `scribe_scope.php` n'est pas concernée.

Résultat : MTT-001 « Réalisé » (sans contrôle par un tiers). Créés : TRV-013,
TRV-014, RSK-009. Prochaine étape : MTT-003 puis MTT-002.

Difficulté : sous Git Bash, `docker compose exec … psql -f /sql/x.sql` voit son
chemin réécrit en `C:/Program Files/Git/sql/x.sql`. Contournement : préfixer
par `MSYS_NO_PATHCONV=1` (ou exporter la variable) et détacher stdin
(`</dev/null`) dans une boucle.

### Complément du 2026-12-14 — arbitrages du chef de projet et commits locaux

Réponses recueillies par questions interactives (DEC-006) :

1. Le collaborateur web est GayeGuy. Q-003 passe à « Partiellement répondue »
   (statut ajouté au fichier) ; restent ouverts l'acceptation de PR depuis le
   fork, la relecture et le report des lots sur la ligne MySQL. Responsable
   pressenti des fiches WEB à transmettre : GayeGuy (pressenti) ; aucune fiche
   passée à « Transmis ».
2. Environnement réel des utilisateurs : inconnu du chef de projet. Q-001 reste
   « Ouverte », à poser à l'équipe ; la phase 1 mesure la ligne PostgreSQL
   (`main` de GayeGuy), suffisante pour l'interface (écrans communs aux deux
   lignes).
3. DEC-010 reste « Proposée » : décision explicite de différer, à trancher en
   phase 3 après les mesures de la phase 1.
4. Enchaînement : le chef de projet ouvre une nouvelle session
   (`claude --agent orchestrator`) avant MTT-003, pour charger l'agent `scribe`
   et éprouver la procédure de reprise (README §reprise) : vérifier `scribe` et
   le refus d'écriture hors de `docs/mobile-tablette/`, `docker compose ps`,
   128 tables, puis MTT-003.

Commits locaux sur `docs/mobile-tablette`, non poussés : `8946b40` (outillage)
et `bb0d83d` (documentation) ; `upstream/main` = `954feea`.
