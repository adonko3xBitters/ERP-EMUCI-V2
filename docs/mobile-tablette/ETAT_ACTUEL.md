# État actuel du chantier

Dernière mise à jour : 2026-12-28.

## Situation au 2026-12-28 (soir) — essais sur appareil réel L0 + L1 : PASS

- **Essai sur appareil réel**, 19:09-19:41, Samsung S23 Ultra (débogage
  sans fil, `adb reverse tcp:8081` vers l'API locale) : version debug
  serveur « 1.0.0-api-l1 » (versionCode 11, application `3006732` sur
  `feature/mobile-api-l1` ; API `01fe705`), installée par-dessus l'APK de
  démonstration n°10 (versionCode 10). **Verdict QA : PASS.**
- **MTT-058 et MTT-059 → Réalisé, essai appareil PASS** (toujours non
  poussés). Couvert : mauvais mot de passe, accueil coordinateur réel
  (blocage réel, 2 réceptions à confirmer), stock identique à la base,
  notifications sans balise HTML, historique par mois, modèle réel de
  l'appareil dans l'audit, renouvellement naturel du jeton (une seule
  rotation, ancienne paire révoquée), réouverture, déconnexion (famille de
  jetons révoquée), 9 profils sans plantage, réseau coupé.
- **Limites** : réouverture = reprise de session, redémarrage à froid non
  prouvé (arrêt forcé non autorisé) ; accueils non reliés des autres profils
  attendus (lots suivants ; DEC-044 ne couvre que l'accueil coordinateur ;
  commandes sans site = L5). Base locale remise en état. Une première
  tentative interrompue (appel vidéo en cours), puis une fin de session ;
  reprise sans perte.
- **Nouveaux suivis** : MTT-067 (empreinte proposée au super-admin, LOW),
  MTT-068 (cache ~15 min à l'ouverture, mois initial de « Points du mois »,
  LOW à vérifier), MTT-069 (2 lignes d'audit par connexion mobile,
  `user_agent` vide ; information, avec TRV-017).
- **APK de démonstration n°10 remplacée sur le S23** par la version
  serveur ; la réinstaller exige une désinstallation (versionCode
  inférieur) : nouvelle APK de démonstration en versionCode ≥ 12, ou accord
  du chef de projet pour désinstaller.
- **Prochaine étape** : voir `HANDOFF.md`.

## Situation au 2026-12-28 (suite) — application reliée à l'API L0, lot L1 « lecture »

- **S23 déconnecté** : le chef de projet ne peut pas brancher le téléphone ;
  on avance, les essais sur appareil sont reportés.
- **MTT-058 Réalisé** (application ↔ API L0) : `emuci-mobile`, branche
  locale `feature/mobile-api-l0`, commit `9a13f42`, **non poussé** ;
  connexion / profil / déconnexion en mode serveur, renouvellement du jeton
  sérialisé, identité d'appareil (identifiant aléatoire + modèle réel),
  messages en français, trafic en clair seulement en débogage vers
  `127.0.0.1` / `localhost`. Relecture FAIL HIGH (course au renouvellement)
  → corrigée ; vérification PASS (2 LOW corrigés) ; 731 tests. Version de
  débogage « serveur » compilée, **à installer sur le S23** (`adb reverse`,
  port 8081).
- **MTT-059 Réalisé** (lot L1, 13 routes) : API `01fe705` sur
  `feature/mobile-api` (non poussé) ; application `3006732` sur
  `feature/mobile-api-l1` (non poussé). Scénarios L1 129/0, L0 103/0 ;
  750 tests ; QA FAIL HIGH (commandes du livreur / magasinier) → corrigé ;
  revue PASS + MEDIUM (droit des réajustements) → corrigé ; vérification
  PASS. **Essai sur appareil non fait.**
- **Décisions du chef de projet** : DEC-041 (règle mixte), DEC-042 (essais
  `adb reverse`, comptes `emu-ci.test`, migrations locales), DEC-043
  (libellé d'appareil, rotation stricte → Q-013 point 13 répondu,
  Partiellement répondue), DEC-044 (blocage copié + PR, 4 lectures de
  l'accueil, historique par mois, notifications lues par utilisateur).
- **Nouveaux suivis** : MTT-060 à MTT-066 ; MTT-023 → En cours ; TRV-027
  (PR d'extraction à proposer, À transmettre) ; RSK-022 (dérive des
  copies) ; WEB-012 à WEB-014 (non transmis) ; TRV-013, TRV-015, TRV-016,
  TRV-025, WEB-011 complétés ; `ROADMAP_API_V1.md` § 3 complété.
- **Prochaine étape** : essais sur appareil L0 + L1 dès la reconnexion du
  S23 (voir `HANDOFF.md`).

## Situation au 2026-12-28 — pushs, PR n°1 (TRV-024), APK n°10 sur S23

- **Pushs** (accord du chef de projet, « Oui vas y pousse ») :
  `emuci-mobile` `main` `373e5ae..5ea25ca` (MTT-049 à MTT-052) ; fork de
  l'ERP, nouvelle branche `feature/mobile-api` (`98410f6`, MTT-054) ;
  documentation `docs/mobile-tablette` `acdf005..803e66c`. Aucun nouveau
  commit sur `upstream/main` (`c26ced4`), pas de rebase nécessaire.
- **TRV-024 → Transmis** : correctif de `pages/admin/audit.php` (12 lignes :
  échappement de toutes les valeurs de la liste PHP et de la fenêtre de
  détail JavaScript, `escHtml` robuste, classe du badge limitée aux actions
  connues, initiales `mb_*`) ; branche `fix/audit-detail-echappement` tirée
  de `upstream/main`, commit `ed4142a` ; QA PASS (dont essai Edge sans
  interface ; limite : lignes piégées construites en mémoire, écriture SQL
  bloquée) ; revue de sécurité PASS ; **PR n°1 ouverte vers
  GayeGuy/ERP-EMUCI-V2 le 2026-12-28** à la demande du chef de projet, en
  attente de revue du mainteneur. **RSK-021 toujours Actif** tant que la PR
  n'est ni fusionnée ni déployée. Points préexistants relevés par la revue
  de la PR : **TRV-026** (À transmettre ; point (e), lecture du journal
  d'audit par le rôle lecteur, à juger par le chef de projet).
- **APK n°10** (`EMUCI-test-1.0.0-test.10.apk`, versionCode 10, empreinte
  dans MTT-016) installée sur le S23 (débogage sans fil par Wi-Fi) à 08:31.
  Passe 1 : FAIL de protocole (démarrage à 08:50, avant 9h ; écran en
  veille sur batterie), aucun défaut de l'application, non-régression
  coordinateur / magasinier / livreur PASS. Passe 2 (réouverture à 09:31,
  sur secteur) : **PASS** — compteurs gestionnaire des opérations 3 points
  / 40 engins, direction 40 engins ; décision mixte du GSB sur Centre
  conforme (MTT-049) ; accueil du coordinateur normal. **MTT-049 et
  MTT-050 : essai sur appareil PASS** (statut Réalisé inchangé). APK n°10
  **à partager par le chef de projet** (non confirmé).
- **Nouveaux points mineurs** : MTT-055 (message temporaire sur le bouton),
  MTT-056 (pas de confirmation en quittant la fiche), MTT-057 (statut d'une
  décision mixte « Écart autorisé », à confirmer avec le métier / l'ERP).
- **Prochaine étape** : lot suivant sur le S23 — branchement de
  l'application sur l'API mobile (cadrage en cours).

## Situation au 2026-12-27 (après-midi) — points mineurs MTT-049 à MTT-052, API L0

- **MTT-049 à MTT-052 Réalisé** dans `emuci-mobile` : commits **locaux,
  non poussés** `b9b5ecd` et `5ea25ca` ; 685 tests verts ; QA PASS ; revue
  PASS (cycle de correction 1 puis vérification PASS). **Essai sur appareil
  non fait** (Samsung S23 débranché). MTT-050 : cause = jeu de
  démonstration sans point du jour avant 13h ; points 9h/13h ajoutés aux
  sites Est, Ouest, Centre selon l'heure de lancement (données figées à
  l'heure de lancement). MTT-049 : commentaire du GSB prérempli
  (`commentaire_saisi`), révision = choix ou commentaire différent.
  Répartition des commits : `b9b5ecd` = MTT-049 (préremplissage initial),
  MTT-050, MTT-051, MTT-052 ; `5ea25ca` = cycle de correction de MTT-049
  (anti-double envoi, `commentaire_saisi`, révision sur le commentaire).
- **Nouveau point** : MTT-053 (garde anti-double envoi levée sur une copie
  de cache, sévérité basse, lot HTTP).
- **API mobile v1, lot L0** (MTT-054) : socle et authentification dans
  `api-mobile/v1/`, branche `feature/mobile-api`, **worktree séparé**, aucun
  fichier existant modifié ; **commit local `98410f6`** (seuls des fichiers
  sous `api-mobile/v1/`), **non poussé** ; Docker local du worktree API
  démarré ; migrations appliquées sur Docker local uniquement. QA PASS
  (17 critères) ; revue de sécurité FAIL → cycle 1 → vérification PASS avec
  M-A → cycle 2 → **revue de vérification du cycle 2 PASS** (2026-12-27),
  aucun constat sur le périmètre ; M-A (`X-Forwarded-For`/`X-Real-IP`
  neutralisés avant `auth_login`, `index.php`) et L-A (listes blanches
  réappliquées dans `api_audit`) corrigés ; scénarios 103/0. Hors périmètre
  signalé (LOW) : `get_ip()` de l'ERP accepte toujours une IP valide mais
  fausse (intégrité du journal, TRV-018). Restes : M-1 (Q-013 point 13),
  L-3 (choix volontaire), purge des jetons, CORS, accès réseau local,
  colonne `sites.operation`, PHP-FPM.
- **Propositions au mainteneur de l'ERP** : TRV-016 à TRV-025 (À
  transmettre, non transmises). TRV-018 et TRV-024 complétés (second
  vecteur de la XSS du journal d'audit via `X-Forwarded-For`, exploitable
  par tout utilisateur authentifié ; RSK-021). **Recommandation de
  l'orchestrateur : transmettre TRV-024 rapidement** (décision du chef de
  projet attendue). DEC-040 inchangée.
- **Prochaines étapes** : push de l'API (accord du chef de projet) ; APK n°10 et essai sur S23
  des corrections MTT-049 à MTT-052 ; décision sur M-1 ; transmission de
  TRV-024 ; lot L1 (lecture seule).

## Situation au 2026-12-27 (suite 2) — défauts mineurs corrigés, APK n°9

- **Défauts mineurs MTT-036 à MTT-040** corrigés dans `emuci-mobile`
  (commit `373e5ae`, **poussé le 2026-12-27** sur le dépôt privé, accord du
  chef de projet) : QA ciblée PASS (669 tests,
  `flutter analyze` 0) ; revue PASS ; QA sur téléphone réel (Samsung S23) de
  l'APK n°9 PASS. Statut : Réalisé (avec QA et essai sur appareil ; aucune
  validation du chef de projet).
- **APK n°9** : `EMUCI-test-1.0.0-test.9.apk` (versionCode 9, versionName
  1.0.0-test.9, release R8 universel, clé debug, RSK-020 ; construit sur
  `373e5ae`) ; empreinte dans MTT-016. Vérifié sur l'appareil : version
  affichée ; décision du GSB sur Centre (message neutre, encadré « Décision
  enregistrée » vert, « Écart autorisé », « 2 écarts décidés ») ; Sites Sud
  et Est en « Action impossible » avec la raison ; aucun « (automatique) » ;
  accueil du coordinateur normal ; 0 plantage. **À partager par le chef de
  projet à la place de l'APK n°8** (MTT-016 ; non confirmé, pas de
  « Transmis »).
- **Nouveaux points mineurs** : MTT-049 (commentaire du GSB vide après
  enregistrement, à confirmer), MTT-050 (compteurs à 0 sur l'accueil des
  profils de consultation, à investiguer), MTT-051 (tests à ajouter),
  MTT-052 (rangement). Toujours ouvert : MTT-048.
- **Procédure d'essai** : au premier lancement après installation, le
  verrou de l'application attend l'empreinte du chef de projet ; une QA a
  expiré deux fois avant l'empreinte (attente de 3 min). Consigne dans
  `HANDOFF.md`.
- **État Git** : `emuci-mobile` — `373e5ae` poussé le 2026-12-27 sur le
  dépôt privé (`main`, `94d899e..373e5ae`, avance rapide), sur accord du
  chef de projet (« oui pousse »). Documentation — rebasée sur
  `upstream/main` et poussée sur le fork (`origin/docs/mobile-tablette`) le
  2026-12-27, juste après la présente mise à jour.
- **Prochaines étapes** : partage de l'APK n°9 ; points mineurs MTT-048 à
  MTT-052 ; vérification tablette (MTT-024, en attente) ; arbitrages restants
  de Q-014.

## Situation au 2026-12-27 (suite) — réponses du chef de projet, push

Réponses du chef de projet du 2026-12-27 (outil de questions interactives,
DEC-006) :
- **D3 confirmée** (« Oui, comme l'ERP ») : le stock du coordinateur baisse
  quand le superviseur valide un point 18h avec écart, et non plus à la
  soumission. **DEC-039 → Validée.**
- **Libellé « Écart autorisé » retenu** sur mobile (au lieu de « Avec
  écart » de l'ERP, compris par les testeurs comme « rien n'est fait ») :
  DEC-038 (historique) ; **MTT-034 → Réalisé**.
- **Q-014 → Partiellement répondue** : restent ouverts les arbitrages de
  l'orchestrateur (point 2) et le libellé « Visa Direction Générale »
  (point 4, MTT-046).
- **Push approuvé** (« Oui, pousser les deux ») : l'application
  `emuci-mobile` a été **poussée le 2026-12-27** (`6cdea1f..94d899e` sur
  `main`, dépôt privé ; RSK-018). La documentation du chantier est
  **rebasée sur `upstream/main` et poussée sur le fork le 2026-12-27** par
  l'orchestrateur, juste après cette mise à jour (nouveaux identifiants de
  commit non consignés ici).
- **Suite choisie** : correction des défauts mineurs — MTT-038 (message
  « Indiquez un commentaire » après enregistrement), MTT-036 (statut des
  sites Sud/Est), MTT-037 (« Conforme (automatique) » après validation
  manuelle), MTT-039 et MTT-040 (couleur de « Écart autorisé », encadré) —
  **En cours** ; partage de l'APK n°8 (`EMUCI-test-1.0.0-test.8.apk`) au
  groupe WhatsApp IT **à faire par le chef de projet** (MTT-016 ; non
  confirmé, pas de « Transmis »).
- **Non retenus pour l'instant** : raccourcir les libellés du superviseur
  (MTT-044) et vérification tablette sur émulateur (MTT-024) — À faire.

## Situation au 2026-12-27 — six profils supplémentaires dans l'application

- **Demande du chef de projet** : implémenter dans `emuci-mobile`
  `superviseur_operation` et `gestionnaire_stock_bobines` (intérêt fort),
  ainsi que `gestionnaire_operation`, `gestionnaire_stock`,
  `superviseur_achat` et `lecteur` (PDG) ; « Je ne veux aucune
  régression ! ». Arbitrages du chef de projet et de l'orchestrateur :
  DEC-038 (les arbitrages de l'orchestrateur y sont signalés comme tels).
- **D3 (DEC-039, Proposée)** : point 18h sans écart validé et stock déduit
  une fois ; avec écart, attente du superviseur sans déduction ; déduction à
  la validation du superviseur. Effet visible : stock du coordinateur
  inchangé jusqu'à la validation. Confirmation du chef de projet attendue
  (Q-014). MTT-032 traité.
- **`emuci-mobile`, branche `main`** : 6 commits **locaux, non poussés**
  après `6cdea1f` : `6b3c0b0` (socle des 6 profils), `1eef6e2` (ancrages par
  lot), `cd41271` (6 lots), `7b35451` (intégration), `e07c66c` (correction du
  cycle 1), `94d899e` (affichage du stock du matin). **662 tests verts.**
  *(Mise à jour 2026-12-27 : poussés le 2026-12-27, `6cdea1f..94d899e`,
  voir la situation « suite » ci-dessus.)*
- **Non-régression** : sonde indépendante sur les comptes coord,
  coord.bloque, magasinier et livreur à 08:10, 14:30 et 18:40 : identique à
  `6cdea1f` hors effet de D3. **Revues** : 2 FAIL au premier passage (double
  réajustement du stock du matin en cas de changement de décision ;
  fonctions du coordinateur ouvertes aux nouveaux rôles côté simulateur),
  corrigés ; revue de vérification PASS.
- **QA sur téléphone réel (Samsung S23)** : APK test.7 (passes 1 et 2) et
  test.8 PASS. Défaut trouvé sur l'appareil (décision du GSB enregistrée mais
  affichée « Avec écart » avec un formulaire vide) corrigé : libellé « Écart
  autorisé », « N écarts décidés », encadré « Décision enregistrée ».
- **Livrables** (hors dépôt, release R8 universels, clé debug, RSK-020) :
  `EMUCI-test-1.0.0-test.7.apk` et `EMUCI-test-1.0.0-test.8.apk`
  (versionCode 8, versionName 1.0.0-test.8) ; empreintes dans MTT-016.
- **Écarts et points ouverts** : MTT-034 à MTT-047 (libellés, couleurs,
  cohérence Sites / Stock matin, révision d'une décision du GSB, données de
  démonstration après minuit, barre du superviseur, droits hérités du
  magasinier et du livreur, etc.) ; Q-013 complétée (points 11 et 12) ;
  Q-014 créée.
- **API** : `ROADMAP_API_V1.md` complétée (endpoints des profils
  supplémentaires, contrats signalés) ; TRV-015 et TRV-009 complétés.
- **Fork ERP** : correction — `d07e209` n'est plus « local, non poussé » :
  réécrit en `7a341db` par le rebase du 2026-12-26 (18:23 UTC) sur
  `upstream/main` `c26ced4`, puis la branche `docs/mobile-tablette` a été
  poussée sur le fork (`origin/docs/mobile-tablette` = `f14ab77`).
- **Tablette** : vérification sur émulateur toujours en attente (MTT-024).

## Situation au 2026-12-26 (fin de journée) — application vivante, déverrouillage, essais sur téléphone réel, APK de test

- **`emuci-mobile`, branche `main`** : commits **locaux, non poussés** après
  `d836fe5` : `85b0275` (palette du logo, persona, aides, icône recadrée),
  `8ba80a6` (animations utiles, retours d'action, alertes, catalogue de
  messages au vouvoiement, bip au scan, rappels du coordinateur 12h45 et
  17h45), `d5e426c` (icônes tirées du logo, monogramme « Ei »), `d566ec9`
  (déverrouillage par le moyen du téléphone, DEC-030 : QA FAIL, 2 cycles de
  correction, revue sécurité PASS, re-QA PASS), `6cdea1f` (session de
  démonstration conservée au redémarrage, version fixée à la construction).
  **481 tests verts, `flutter analyze` 0.**
  **Mise à jour 2026-12-26 : poussés** — push normal (sans force) de `main`
  sur demande explicite du chef de projet, `d836fe5..6cdea1f` (7 commits :
  `ce815d7`, `e0a69a9`, `85b0275`, `8ba80a6`, `d5e426c`, `d566ec9`,
  `6cdea1f`), aucun ne mentionne d'outil d'IA ; `main` à jour avec le dépôt
  distant privé (RSK-018).
- **Décisions** : DEC-031 (animations riches mais utiles, messages écrits
  sans synthèse vocale, vouvoiement), DEC-032 (rappels locaux et bip avant la
  démonstration), DEC-033 (`audioplayers` 6.8.1,
  `flutter_local_notifications` 22.3.3 — 23.x écartée, `timezone` 0.11.2,
  `local_auth` 3.0.4), DEC-034 (palette `#131F37` + accent `#EF8506`, web non
  concerné), DEC-035 (Q-012 répondue : ordre 9h → 13h → 18h, journée sans
  production, point rejeté = fait — à réarbitrer avec l'ERP, Q-013, RSK-019),
  DEC-036 (icône « Ei », **Proposée**, à confirmer par le chef de projet),
  DEC-037 (réglage du verrou conservé à la déconnexion, orchestrateur).
- **Premiers essais sur appareil réel** (téléphone Samsung S23 Ultra,
  Android 17, navigation par gestes) : **APK v6 PASS** et **APK de test
  PASS** (détail dans MTT-016). Non vérifiés : son du bip, code de bobine
  valide, aperçu caméra, écran de démarrage, icône dans le tiroir, « utiliser
  le code », aperçu des applications récentes. RSK-017 → Actif, atténué.
- **APK de test release** `EMUCI-test-1.0.0-test.6.apk` (`6cdea1f`,
  versionCode 6, R8, données simulées) **signé avec la clé debug** : usage
  interne au groupe IT uniquement (RSK-020 ; clé de publication : MTT-025).
  Diffusion au groupe IT par le chef de projet : prévue, **non confirmée**.
- **Tablette** : aucune tablette physique ; vérification sur émulateur
  demandée, non faite (émulateur et image système non installés) : MTT-024.
- **Fork ERP** : push `--force-with-lease` effectué (`99c8026`, DEC-029,
  aucun contenu perdu) ; `d07e209` local, non poussé. *(Corrigé le
  2026-12-27 : réécrit en `7a341db` puis poussé avec `f14ab77`, voir la
  situation au 2026-12-27.)*
- **Nouveau backlog** : MTT-024 à MTT-032 (dont 5 de sévérité basse).

## Situation au 2026-12-26 (suite) — correction « Système », DEC-028 validée, dépôt distant, fork

- **Libellé « Système » coupé dans Profil > Thème à 360 dp** (LOW de la QA du
  lot 2, présent dans l'APK v3) : corrigé par `emuci-mobile` `d836fe5` ;
  sélecteur qui mesure ses libellés (en ligne avec icônes / en ligne sans
  icônes / en colonne à grande taille de texte) ; 7 tests ajoutés. **QA
  PASS** : `flutter analyze` 0 issue, **276 tests verts**. Vérifié par tests
  de widgets uniquement, pas de rendu réel ; **non inclus dans l'APK v3**
  (prochain APK). Détail : MTT-010.
- **README `emuci-mobile`** : chemins personnels remplacés par
  `%USERPROFILE%` / `%LOCALAPPDATA%` (`d836fe5`). Le nom d'utilisateur
  Windows subsiste dans l'historique Git (4 lignes d'un ancien commit du
  README) : accepté (dépôt privé), historique non réécrit (opération
  destructive).
- **DEC-028 → Validée** (confirmée par le chef de projet, en attendant
  l'essai sur téléphone réel) : `image_picker ^1.2.4`, `mobile_scanner
  ^7.5.1`, permission `CAMERA`, canal `ci.emuci/reglages`.
- **Dépôt distant `emuci-mobile`** créé à la demande du chef de projet :
  `https://github.com/adonko3xBitters/emuci-mobile`, **privé** ; `main`
  poussée (`d836fe5`) et suivie ; branches `feature/*` (déjà fusionnées)
  restées locales. **RSK-018 → Maîtrisé**.
- **APK v3** (`emuci-mobile-demo-debug-2026-12-26-v3.apk`, construit sur
  `95f3265`) : SHA-256 consigné dans MTT-016 (À tester, aucun appareil réel).
- **Fork ERP** : le chef de projet demande la mise à jour de
  `origin/docs/mobile-tablette` ; elle se fait par force push
  `--force-with-lease`, **exception explicitement autorisée** (DEC-029). Les
  5 commits du fork ont tous un équivalent local (`git cherry` : tous « - »),
  aucun contenu perdu. Résultat du push : non consigné à cette mise à jour.
  Le commit « Système multi-agents … » (local `ed91d18`), antérieur au
  chantier, contient le nom d'un outil dans son message, contrairement à
  DEC-007 : préexistant, non réécrit (DEC-009).
- **Nouvelle question** : Q-012 (imposer l'ordre 9h → 13h → 18h dans la
  saisie du point du jour ? l'application ne l'impose pas aujourd'hui).
- **Toujours aucun essai sur appareil réel** (RSK-017).

## Situation au 2026-12-26 — application `emuci-mobile` : lots 1 à 4b réalisés

- **Application Flutter, dépôt séparé `emuci-mobile`** (DEC-025) : local,
  **non poussé, aucun remote** (RSK-018) ; démonstration sur **données
  simulées** (DEC-026) ; échéance **2027-01-04** (DEC-022).
- **Réalisé** (branche `main`, dernier commit `95f3265`) : socle, thème,
  connexion, accueil par rôle, stock, notifications (lot 1) ; point du jour
  (lot 2) ; réceptions (lot 3a) ; corrections et réajustements (lot 3b) ;
  magasinier : préparation, scan, expédition, historique (lot 4a) ; livreur :
  enlèvement avec scan, livraison avec photo du bon signé (lot 4b). Lots 3b,
  4a et 4b développés en parallèle (git worktree) puis fusionnés ; QA par lot
  PASS (lot 3a après 1 cycle) ; **QA d'ensemble : FAIL cosmétique puis PASS
  après 2 cycles**. Détail des commits : MTT-008.
- **Tests** : 269 tests verts, `flutter analyze` 0 issue. Rôles :
  `coordinateur_site`, magasinier, livreur ; tout autre rôle → écran
  « utilisez l'application web ».
- **Limite majeure** : **aucun essai sur appareil réel** (aucun appareil
  branché) — caméra, lampe, vibrations, `image_picker`, ouverture des
  réglages non vérifiés ; rendus vérifiés en simulation de viewport
  (Chromium headless, build web) et en tests de widgets (RSK-017).
- **Dépendances ajoutées** : `image_picker ^1.2.4`, `mobile_scanner ^7.5.1`,
  permission Android `CAMERA` non obligatoire, canal d'ouverture des réglages
  dans `MainActivity.kt` (DEC-028, Proposée : ajout sous l'accord de principe
  sur Flutter). Barre du bas du coordinateur sous 412 dp : DEC-027.
- **Outillage Android installé** (licences acceptées par le chef de projet le
  2026-12-25) : SDK, NDK, cmake, JDK 21, environ 10 Go → RSK-016 Maîtrisé.
- **APK de démonstration** (debug, données simulées, `livrables/` hors
  dépôt) : v1 du 2026-12-25 (lots 1 et 2), v2 du 2026-12-26 (4 rôles) ; v3 en
  construction sur `95f3265` : à compléter (MTT-016, À tester).
- **Écarts métier connus**, à porter au contrat `/api/v1` (TRV-015) :
  MTT-017 à MTT-022 ; dépôt HTTP non implémenté (API absente) : MTT-023.
- **Dépôt ERP** : le 2026-12-26, `git pull --rebase` de `upstream/main` sur
  `docs/mobile-tablette` (3 commits amont « Réglages » OptoPlate / Brique :
  `pages/admin/reglages.php`, `includes/brique*.php`), sans conflit ;
  `upstream/main` = `cae0552` ; nos 6 commits réécrits (dernier `c6585bf`).
  `origin/docs/mobile-tablette` a divergé (5 commits côté fork, 48 côté
  local, constaté par le scribe le 2026-12-26) : un push exigerait un force
  push → **accord explicite requis, ne pas pousser**. La page Réglages est à
  ajouter au prochain rejeu de non-régression desktop.
- **Outillage observé** : le garde-fou empêche les agents developer de
  commiter et de fusionner ; les commits locaux de `emuci-mobile` sont faits
  par l'orchestrateur.

## Situation au 2026-12-25 (suite) — bascule vers l'application native Flutter

- **Échéance V1 de l'application : 2027-01-04** (DEC-022).
- **Risque contractuel accepté, à garder visible** : le cahier des charges
  v3.0 (§11) classe l'application native hors périmètre ; le chef de projet
  décide d'avancer **sans confirmation écrite préalable** du donneur d'ordre
  (DEC-022, RSK-014).
- **MTT-007 réalisé** : note de cadrage `NOTE_CADRAGE_APP_NATIVE.md`
  (architecte, READY) — aucune API métier dans l'ERP, actions AJAX couplées à
  la session ; option backend proposée : `/api/v1` dans le monolithe avec
  extraction de services (conditionnelle) ; authentification par jetons ;
  hors ligne V1 proposé : niveau 1 + brouillon local ; risques R1 à R10.
- **Décisions du chef de projet (2026-12-25)** : technologie **Flutter**
  (DEC-011 → Validée) ; V1 = coordinateur de site + livreur + magasinier
  (DEC-023) ; développée par notre chantier, **Android d'abord**, téléphone
  et tablette (DEC-024) ; code dans le **dépôt séparé `emuci-mobile`**, à
  côté du dépôt ERP (DEC-025) ; **écrans d'abord sur données simulées**
  derrière une couche d'accès conforme au futur `/api/v1`, API branchée quand
  elle existera (DEC-026 ; l'API côté ERP reste TRV-015, transverse, à
  réaliser, accord requis).
- **Travaux lancés** : installation du SDK Flutter (en cours) et squelette
  `emuci-mobile` + architecture de l'application (MTT-008) ; spécification UX
  des écrans V1 (MTT-009). Tâches suivantes : MTT-010 à MTT-016.
- **Conséquence d'échéance** : sans API côté ERP au 2027-01-04, la V1 sera une
  démonstration sur données simulées (RSK-015). Aucun SDK Android sur le
  poste : APK non productible en l'état (RSK-016).
- **MTT-002** allégé confirmé (repli web), passé en **basse priorité (P3)**.
- **MTT-006 — stockage** (DEC-020) : captures prioritaires, `MANIFESTE.csv`
  et `COMPARAISON.csv` versionnés ; les 174 images de différence sont hors
  dépôt (`../captures/MTT-006_2026-12-24/diff/`, SHA-256 66/66 vérifiés avant
  suppression de `rapports/MTT-006_2026-12-24/diff/` sur autorisation du chef
  de projet) ; dossier MTT-006 du dépôt : environ 19 Mo. `compare.js`
  conservé dans `outils/` (DEC-021) ; **QA en cours**.
- **Git** : commit local autorisé (documentation des 24-25/12 et rejeu
  MTT-006), sans push (DEC-018) ; non réalisé à la date de cette mise à jour.
- Questions : Q-009 partiellement répondue ; Q-010 (rôle de GayeGuy dans
  l'extraction), Q-011 (budget) créées.

## Situation au 2026-12-25

- **Étape 0 réalisée** (2026-12-24) : 5 migrations amont jouées sur la base
  locale uniquement (132 tables, 18 rôles ; permissions inchangées : 60
  modules, 556 lignes) ; dépendances à jour (PHPMailer 7.5.0,
  masterminds/html5 2.13.0) ; 7 comptes de test OK. Piège : le volume Docker
  `vendor` n'est pas repeuplé par `docker compose up --build` (relancer
  `composer install` dans le conteneur `app` après tout changement de
  `composer.lock`) ; `DEV_LOCAL.md` à compléter (hors périmètre de la
  documentation du chantier, signalé).
- **Étape 1 réalisée** : MTT-006, rejeu de la matrice MTT-003 sur `6eea562`
  (= `upstream/main` `6c580ef` + 5 commits de documentation), exécuté le
  2026-12-24 ; **QA indépendante PASS 8/8 le 2026-12-25**. Aucun changement
  HTTP, aucune erreur PHP, aucun débordement horizontal, aucune exception JS
  nouvelle. **Nouvelle référence desktop courante : MTT-006**
  (`rapports/MTT-006_2026-12-24/`) ; MTT-003 conservée comme état avant les
  commits amont du 15 au 23/12. RSK-012 atténué.
- **Une régression desktop amont** confirmée par la QA : tuiles KPI
  d'`equipements.php` à 1280 px (commit `72bc228`, GayeGuy, 18/12) —
  préexistante pour le chantier (WEB-008). Deux constats à qualifier :
  WEB-009 (5 px de défilement sur `commandes.php`), WEB-010 (visibilité des
  commandes du magasinier, règle métier). TRV-011 complété :
  `templates/footer.php` marque les tableaux en desktop aussi (LOW).
- **Git** : rien commité depuis `6eea562` ; documentation modifiée non
  committée ; `rapports/MTT-006_2026-12-24/` non suivi (environ 29 Mio),
  commit en attente de décision du chef de projet. Rien poussé (DEC-018).

## Situation au 2026-12-24

- **Branche locale rebasée** le 2026-12-24 à 13:07 UTC, hors session
  d'orchestration (`git pull --rebase upstream main`, constaté dans le reflog),
  sur `upstream/main` = `6c580ef` (39 commits de plus que `954feea` ; 71
  fichiers modifiés, +4286/-1320). Les 5 commits locaux ont changé
  d'identifiant (voir « Références Git »). La branche du fork est restée à
  `983a96b` : branches locale et fork divergentes. Arbitrage du chef de
  projet : **ne rien pousser**, pas de force push ; à décider au moment d'une
  PR (DEC-018).
- **Adaptation téléphone de GayeGuy** dans `upstream/main` (21 et 23/12) :
  menu en tiroir, listes en cartes, fenêtres adaptées ; `templates/header.php`,
  `includes/groupes_config.php` et une vingtaine de pages (TRV-011) ; tablette
  non visée explicitement. Également en amont : 5 nouvelles migrations SQL,
  `composer.json` / `composer.lock` (PHPMailer 7.5.0, masterminds/html5
  2.13.0).
- **Conséquence** : la référence desktop MTT-003 (sur `954feea`) ne correspond
  plus au code actuel ; elle reste la référence « avant GayeGuy-téléphone »
  (RSK-012) ; nouvelle référence à établir (MTT-006).
- **Full focus mobile et tablette** : instruction reçue par le chef de projet ;
  « app » = **application native** pour le donneur d'ordre (DEC-011 :
  orientation validée, choix technologique en attente).
- **Plan « Mesurer l'existant »** validé le 2026-12-24 (DEC-019), étapes 0 à 3
  lancées : 0 remise à niveau (en cours) ; 1 rejeu MTT-003 sur `6c580ef`
  (MTT-006) ; 2 MTT-002 allégé (écrans terrain, repli web) ; 3 cadrage de
  l'application native en lecture seule (MTT-007). Puis 4 coordination avec
  GayeGuy (Q-003), 5 décisions DEC-010 à DEC-013, 6 implémentation par lots.
- Fichier non suivi `Logo EMUCI.png` apparu à la racine du dépôt, d'origine
  inconnue (pas de la session d'orchestration) : signalé, non traité.

## Phase

| Phase | État |
|---|---|
| Phase 0 — Prise en main | Terminée (2026-12-14) |
| Phase 1 — Diagnostic réel (mesures à l'écran) | En cours (depuis le 2026-12-14, DEC-005) |
| Phases 2 à 9 | Non commencées |

## Dernière tâche réalisée

Mise à jour du 2026-12-26 : application `emuci-mobile`, lots 1 à 4b, fusion
et QA d'ensemble PASS (`95f3265`) : MTT-008, MTT-010 à MTT-013 → Réalisé ;
MTT-014 et MTT-016 → À tester ; MTT-015 En cours ; MTT-009 En cours (aucune
preuve de clôture). APK v1 et v2 produits ; v3 en construction.

Tâche précédente — mise à jour du 2026-12-25 (suite) : **MTT-007** (cadrage de l'application
native, lecture seule), « Réalisé » le 2026-12-25 : note
`NOTE_CADRAGE_APP_NATIVE.md` (architecte, READY ; pas de contrôle par un
tiers). Suivie des décisions DEC-011 (Flutter) et DEC-020 à DEC-026.

Tâche précédente : MTT-006 (rejeu de la matrice de non-régression desktop, étape 1 de DEC-019),
« Réalisé » le 2026-12-25, **QA indépendante PASS (8/8)**. Exécution le
2026-12-24 (13:23:34Z → 13:31:19Z) sur `6eea562` : 314 captures (106
prioritaires versionnées, 17,86 Mio ; 208 de menu hors dépôt) ;
`MANIFESTE.csv`, `COMPARAISON.csv` (320 lignes), 66 images de différence
versionnées (11,39 Mio ; 108 hors dépôt). Prioritaires : 40 identiques / 59
mineures / 7 importantes / 4 non comparées ; menu : 100 / 78 / 30 / 2
disparues (`interventions.php`, passage à GLPI, voulu). Référence MTT-003
intacte (106 SHA-256 conformes). Aucune écriture métier (+13 LOGIN). Détail :
`MATRICE_NON_REGRESSION.md` (section « Rejeu du 2026-12-24 (MTT-006) »),
`BACKLOG.md`.

Tâche précédente : étape 0 de DEC-019 (remise à niveau de l'environnement
local, 2026-12-24) — voir « Situation au 2026-12-25 » et MTT-001.

Tâche antérieure : conservation de l'outil de capture (2026-12-14, DEC-017) : `capture.js`,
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

Mise à jour du 2026-12-27 (suite) : (1) corriger les défauts mineurs
MTT-036 à MTT-040 (En cours) ; (2) partage de l'APK n°8 au groupe IT par le
chef de projet (MTT-016, à confirmer) ; (3) Q-014 points 2 et 4 (arbitrages
de l'orchestrateur, « Visa Direction Générale ») et Q-013 points 11 et 12 ;
(4) MTT-044 et MTT-024 non retenus pour l'instant ; (5) démonstration du
2027-01-04. Le push de `emuci-mobile` est fait (2026-12-27). Le texte
ci-dessous est conservé pour l'historique.

Mise à jour du 2026-12-27 : (1) arbitrages du chef de projet (Q-014 : D3,
arbitrages de l'orchestrateur, libellés ; Q-013 points 11 et 12) par l'outil
de questions (DEC-006) ; (2) push de `emuci-mobile` (6 commits après
`6cdea1f`) seulement sur accord ; (3) corrections mineures MTT-034 à
MTT-047 selon arbitrage ; (4) vérification tablette sur émulateur (MTT-024,
en attente) ; (5) partage éventuel de l'APK test.8 (décision du chef de
projet, RSK-020) ; (6) démonstration du 2027-01-04. Le texte ci-dessous est
conservé pour l'historique.

Mise à jour du 2026-12-26 (suite) : (1) **essai sur appareil Android réel**
(téléphone puis tablette ; scan, photo, réglages, navigation, sélecteur de
thème) — RSK-017 ; (2) produire le prochain APK incluant `d836fe5` et
consigner son empreinte (MTT-016) ; (3) démonstration du 2027-01-04 ; (4)
ensuite, API `/api/v1` (TRV-015, accord requis ; MTT-017 à MTT-023).
Décisions réglées ce jour : DEC-028 (Validée), remote `emuci-mobile`
(RSK-018), mise à jour du fork (DEC-029). Question ouverte : Q-012. Ajouter
la page Réglages au prochain rejeu de non-régression desktop. Le texte
ci-dessous est conservé pour l'historique.

Mise à jour du 2026-12-26 : (1) terminer l'APK v3 et consigner son
empreinte ; (2) **essai sur appareil Android réel** (téléphone puis
tablette ; scan, photo, réglages, navigation) — RSK-017 ; (3) démonstration
du 2027-01-04 ; (4) ensuite, API `/api/v1` sur une branche
`feature/mobile-api` tirée de `upstream/main`, en coordination avec GayeGuy
(TRV-015, accord requis ; MTT-017 à MTT-023). Décisions en attente : push de
la branche du fork après rebase (force push, accord explicite requis) ;
remote de `emuci-mobile` (RSK-018) ; confirmation de DEC-028. Ajouter la page
Réglages au prochain rejeu de non-régression desktop.

Mise à jour du 2026-12-25 (suite) : poursuivre **MTT-008** (fin de
l'installation du SDK Flutter, squelette du dépôt `emuci-mobile`,
architecture de l'application) et **MTT-009** (spécification UX des écrans
V1), puis MTT-010 (thème) et MTT-011 (couche d'accès sur données simulées,
authentification simulée), en visant l'échéance du **2027-01-04**. En
parallèle : verdict de la QA de `compare.js` (DEC-021) ; commit local
autorisé (DEC-020) ; outillage Android du poste (RSK-016). MTT-002 passe en
P3. Le texte ci-dessous est conservé pour l'historique.

Mise à jour du 2026-12-25 : étapes 0 et 1 réalisées. Prochaine tâche :
**MTT-002 allégé** (étape 2 : écrans terrain, qualification du repli web, sur
le code `6eea562`, en comparant le desktop à la référence MTT-006), puis
**MTT-007** (étape 3 : cadrage de l'application native). Décisions à
demander au chef de projet : commit de `rapports/MTT-006_2026-12-24/`
(environ 29 Mio) et de la documentation ; conservation de `compare.js`
(MTT-005) ; transmission éventuelle de WEB-008 à WEB-010.

Mise à jour du 2026-12-24 (DEC-019) : terminer l'**étape 0** (reconstruction
Docker, 5 nouvelles migrations sur la base locale uniquement, contrôle des
comptes de test ; documentation remise à niveau ce jour), puis **MTT-006**
(rejeu de la matrice sur `6c580ef`), puis **MTT-002 allégé**, puis
**MTT-007** (cadrage de l'application native). Voir `BACKLOG.md` et
`HANDOFF.md`. Le texte ci-dessous est conservé pour l'historique.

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
| DEC-012 | Orientation SGI | En attente (phase 3) |
| DEC-013 | Moteur de base cible | En attente (phase 3) |

Ajout du 2026-12-27 : DEC-039 (D3, point 18h et déduction du stock) —
Proposée, confirmation du chef de projet attendue (Q-014) ; arbitrages de
l'orchestrateur de DEC-038 à faire confirmer ; DEC-036 (icône) toujours
Proposée.

Mise à jour du 2026-12-27 (suite) : DEC-039 n'est plus en attente —
**Validée** le 2026-12-27 par le chef de projet (« Oui, comme l'ERP »,
Q-014). Restent à confirmer : arbitrages de l'orchestrateur de DEC-038 ;
DEC-036 (icône).

Ajout du 2026-12-26 : DEC-028 (dépendances `image_picker`, `mobile_scanner`,
permission `CAMERA`) — Proposée, confirmation explicite du chef de projet à
obtenir ; push de `docs/mobile-tablette` vers le fork après le rebase du
2026-12-26 (force push nécessaire) — accord explicite requis ; remote de
`emuci-mobile` (RSK-018). DEC-027 (barre du bas du coordinateur) validée par
l'orchestrateur (décision d'implémentation).

Mise à jour du 2026-12-26 (suite) : ces trois points ne sont plus en
attente — DEC-028 **Validée** par le chef de projet (en attendant l'essai sur
téléphone réel) ; push du fork autorisé par force push `--force-with-lease`
(DEC-029, exception explicite ; DEC-018 remplacée sur ce point) ; remote de
`emuci-mobile` créé (privé, RSK-018 → Maîtrisé).

DEC-011 (technologie mobile) n'est plus en attente : **Validée le
2026-12-25 — Flutter** (elle figurait ici « En attente » depuis le
2026-12-14). Décisions validées le 2026-12-25 : DEC-020 (stockage MTT-006,
commit local autorisé), DEC-021 (`compare.js` dans `outils/`), DEC-022
(avancer sans confirmation écrite, échéance 2027-01-04), DEC-023 (périmètre
V1), DEC-024 (notre chantier, Android d'abord), DEC-025 (dépôt séparé
`emuci-mobile`), DEC-026 (écrans d'abord sur données simulées) ; DEC-019
complétée (étape 3 et MTT-002 allégé confirmés).

Décisions validées le 2026-12-24 : DEC-018 (ne rien pousser, fork laissé à
`983a96b`), DEC-019 (plan « Mesurer l'existant », étapes 0 à 3 lancées).

Détail : `DECISIONS.md`.

## Questions ouvertes

Mise à jour du 2026-12-27 (suite) : Q-014 → Partiellement répondue (D3
confirmée, libellé « Écart autorisé » retenu) ; restent ouverts les
arbitrages de l'orchestrateur et le libellé « Visa Direction Générale ».

Mise à jour du 2026-12-27 : Q-014 créée (confirmer D3, les arbitrages de
l'orchestrateur et les libellés « Écart autorisé » et « Visa Direction
Générale ») ; Q-013 complétée (points 11 : révision d'une décision du GSB ;
12 : synthèse des sites).

Mise à jour du 2026-12-26 : Q-012 créée (imposer l'ordre 9h → 13h → 18h dans
la saisie du point du jour ? règle métier, décision du chef de projet ;
l'application ne l'impose pas aujourd'hui).

Mise à jour du 2026-12-25 : Q-009 → Partiellement répondue (Flutter, notre
chantier, Android d'abord, V1 élargie ; restent hors ligne, distribution,
confirmation du périmètre par le donneur d'ordre) ; Q-010 (rôle de GayeGuy
dans l'extraction et l'API) et Q-011 (budget) créées ; Q-001, Q-005, Q-006
complétées.

Mise à jour du 2026-12-24 : Q-009 créée (application native : technologie,
plateformes Android / iOS, hors ligne, distribution, alignement avec le cahier
des charges §11) ; Q-003 enrichie (coordination nécessaire avec GayeGuy vu son
adaptation téléphone) ; Q-001 et Q-006 complétées (impact sur l'application
native).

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
- RSK-011 double travail et conflits avec l'adaptation téléphone de GayeGuy
  (créé le 2026-12-24).
- RSK-012 référence desktop MTT-003 obsolète par rapport au code actuel
  (créé le 2026-12-24 ; atténuation : MTT-006). **Atténué le 2026-12-25**
  (MTT-006 réalisé, QA PASS) ; statut du registre maintenu à Actif, risque
  résiduel dans `RISQUES.md`.
- RSK-013 périmètre majeur : API côté ERP + application native (créé le
  2026-12-24) ; complété le 2026-12-25 (risques R1 à R10 de la note de
  cadrage).
- **RSK-014 application native sans confirmation écrite du donneur d'ordre —
  accepté par le chef de projet, à garder visible** (créé le 2026-12-25).
- RSK-015 échéance V1 au 2027-01-04 sans API : V1 = démonstration sur données
  simulées tant que l'API n'existe pas (créé le 2026-12-25).
- RSK-016 chaîne de construction Android absente du poste : APK non
  productible en l'état (créé le 2026-12-25). **Maîtrisé le 2026-12-25**
  (outillage installé, APK produits).
- **RSK-017 aucun essai sur appareil Android réel avant la démonstration**
  (créé le 2026-12-26).
- **RSK-018 dépôt `emuci-mobile` sans sauvegarde distante** (créé le
  2026-12-26).

## Nouveaux sujets web desktop et transverses (2026-12-25, MTT-006)

- WEB-008 tuiles KPI d'`equipements.php` à 1280 px (régression amont, commit
  `72bc228`) — Identifié, non transmis.
- WEB-009 `commandes.php` : 5 px de défilement vertical — À qualifier.
- WEB-010 `magasinier_entrepot` : 6 commandes visibles au lieu d'aucune —
  À qualifier ; règle métier, toute action exige l'accord du chef de projet.
- WEB-005 et WEB-006 toujours présentes au 2026-12-24.
- TRV-011 complété : `templates/footer.php` (composant partagé) ajoute en
  desktop des marqueurs aux tableaux et un `MutationObserver` — LOW.

Aucune fiche transmise.

## Nouveaux sujets transverses (2026-12-24)

- TRV-015 API pour l'application native (backend commun, authentification,
  sécurité) — Identifié, priorité non fixée ; accord requis avant toute
  intervention.
- TRV-011 complété : `header.php` et `groupes_config.php` modifiés en amont
  les 21-23/12.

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

- 2026-12-27 — `emuci-mobile` (`94d899e`, local) : 662 tests verts ; sonde
  de non-régression indépendante identique à `6cdea1f` hors effet de D3 ;
  revue de vérification PASS ; QA sur téléphone réel (Samsung S23) PASS avec
  les APK test.7 et test.8 (MTT-033). Aucune tablette essayée.
- 2026-12-26 — Application `emuci-mobile` (dépôt séparé) : 269 tests verts,
  `flutter analyze` 0 issue (`95f3265`) ; simulation de viewport (build web,
  Chromium headless) ; aucun essai sur appareil réel. Le dépôt ERP n'a
  toujours aucun test automatisé.
- Aucun test automatisé dans le projet.
- Environnement local vérifié le 2026-12-14 (MTT-001) : connexion des 7 comptes
  de test et accueil en HTTP 200 pour chacun.
- Matrice de non-régression desktop établie le 2026-12-14 (MTT-003, QA PASS) :
  référence à rejouer après chaque lot (`MATRICE_NON_REGRESSION.md`).
- Matrice rejouée le 2026-12-24 sur `6eea562` (MTT-006, QA PASS 8/8 le
  2026-12-25) : nouvelle référence desktop courante pour les futurs lots.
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
| `upstream/main` (GayeGuy) | `954feea` (au 2026-12-14) |
| `main` du fork (`origin`) | `8b992d3` (= `upstream/main` + 1 commit d'outillage) |
| Ligne MySQL active | `RUTHAXELLE/stockapp`, branche `vps-mysql` |

Références Git au 2026-12-24 (les lignes ci-dessus sont conservées pour
l'historique ; elles sont périmées depuis le rebase, DEC-018) :

| Élément | Valeur |
|---|---|
| Branche de travail | `docs/mobile-tablette` (rebasée le 2026-12-24 à 13:07 UTC sur `upstream/main`, hors session d'orchestration) |
| HEAD | `6eea562` |
| Commits locaux de la branche (nouveaux identifiants) | `5575ee3` (système multi-agents, ex-`8b992d3`), `7d241ba` (outillage `scribe`, ex-`8946b40`), `4b55655` (documentation phase 0, ex-`bb0d83d`), `2f96c20` (arbitrages du 14/12, ex-`6799951`), `6eea562` (MTT-003, ex-`983a96b`) |
| `upstream/main` (GayeGuy) | `6c580ef` (39 commits de plus que `954feea`) |
| Branche du fork `origin/docs/mobile-tablette` | `983a96b` (poussée le 2026-12-14 avec accord) : divergente de la branche locale |
| Poussé depuis le 2026-12-14 | rien (DEC-018 : ne rien pousser, pas de force push) |
| Non suivi à la racine | `Logo EMUCI.png`, origine inconnue (signalé) |
| Ligne MySQL active | `RUTHAXELLE/stockapp`, branche `vps-mysql` |

Complément du 2026-12-25 : HEAD toujours `6eea562` ; rien commité depuis.
Modifiés non committés : documentation de `docs/mobile-tablette/`. Non
suivis : `rapports/MTT-006_2026-12-24/` (environ 29 Mio ; commit en attente de
décision du chef de projet) et `Logo EMUCI.png`. Rien poussé (DEC-018).

Références Git au 2026-12-26 (les tableaux ci-dessus sont conservés pour
l'historique) :

| Élément | Valeur |
|---|---|
| Branche de travail (dépôt ERP) | `docs/mobile-tablette`, rebasée le 2026-12-26 sur `upstream/main` sans conflit |
| HEAD | `c6585bf` |
| Commits locaux de la branche (6, réécrits par le rebase) | `ed91d18` (système multi-agents), `50a9803` (outillage `scribe`), `a64df06` (documentation phase 0), `fe194c5` (arbitrages du 14/12), `aaf66b9` (MTT-003), `c6585bf` (rejeu MTT-006 et cadrage de l'application native) |
| `upstream/main` (GayeGuy) | `cae0552` (3 commits « Réglages » de plus que `6c580ef`) |
| Branche du fork `origin/docs/mobile-tablette` | divergente : 5 commits propres au fork, 48 propres à la branche locale (`git rev-list --left-right --count`, 2026-12-26) ; un push exigerait un force push, accord explicite requis |
| Dépôt `emuci-mobile` | branche `main`, dernier commit `95f3265` ; aucun remote, rien poussé (RSK-018) |
| Non suivi à la racine | `Logo EMUCI.png` (signalé, non traité) |

Complément du 2026-12-26 (suite, constaté par le scribe ; le tableau
ci-dessus est conservé pour l'historique) :

| Élément | Valeur |
|---|---|
| HEAD (dépôt ERP) | `c4a9f6e` (commit local « application native, lots 1 à 4, APK de démonstration ») |
| Branche du fork `origin/docs/mobile-tablette` | encore `983a96b` à cette mise à jour ; 5 commits propres au fork, 49 propres à la branche locale ; `git cherry` : les 5 ont un équivalent local ; mise à jour par force push `--force-with-lease` autorisée (DEC-029), résultat non consigné |
| Dépôt `emuci-mobile` | `main` = `d836fe5`, suivie par `origin/main` (`https://github.com/adonko3xBitters/emuci-mobile`, privé) ; `feature/corrections`, `feature/magasinier`, `feature/livreur` locales |
| Non suivi à la racine | `Logo EMUCI.png` (signalé, non traité) |

Références Git au 2026-12-27 (constatées par le scribe ; les tableaux
ci-dessus sont conservés pour l'historique) :

| Élément | Valeur |
|---|---|
| Branche de travail (dépôt ERP) | `docs/mobile-tablette`, rebasée le 2026-12-26 à 18:23 UTC sur `upstream/main` = `c26ced4` (reflog) |
| HEAD | `f14ab77` ; `d07e209` réécrit en `7a341db` par ce rebase |
| Branche du fork `origin/docs/mobile-tablette` | `f14ab77` : à jour avec la branche locale (poussée) ; mode du push non consigné |
| Divergence avec `upstream/main` | 0 commit en retard, 10 commits propres (`git rev-list --left-right --count`) |
| Dépôt `emuci-mobile` | `main` = `94d899e` (selon le compte rendu reçu) ; 6 commits locaux non poussés après `6cdea1f` |
| Non suivi à la racine | `Logo EMUCI.png` (signalé, non traité) |
| Documentation du 2026-12-27 | modifiée dans `docs/mobile-tablette/`, non committée |

Complément du 2026-12-27 (suite, selon le compte rendu de l'orchestrateur ;
le tableau ci-dessus est conservé pour l'historique) :

| Élément | Valeur |
|---|---|
| Dépôt `emuci-mobile` | `main` poussée le 2026-12-27 : `6cdea1f..94d899e` (dépôt privé), push approuvé par le chef de projet |
| Branche `docs/mobile-tablette` (dépôt ERP) | rebasée sur `upstream/main` et poussée sur le fork le 2026-12-27 par l'orchestrateur (opération faite après cette mise à jour ; nouveaux identifiants de commit non consignés ici) |
