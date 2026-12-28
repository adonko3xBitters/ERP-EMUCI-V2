# Passation (handoff)

Dernière mise à jour : 2026-12-28.

## À lire d'abord (situation au 2026-12-28, soir) — essais sur appareil L0 + L1 PASS

- **Essai sur appareil réel PASS** (QA) le 2026-12-28, 19:09-19:41, S23
  Ultra, version debug serveur « 1.0.0-api-l1 » (versionCode 11) :
  MTT-058 et MTT-059 → Réalisé, essai appareil PASS. Toujours **rien de
  poussé** (`feature/mobile-api-l1` `3006732`, API `01fe705`).
- **Limite** : réouverture = reprise de session ; redémarrage à froid non
  prouvé (arrêt forcé non autorisé). Les accueils « pas encore reliés » des
  profils autres que coordinateur et gestionnaire des opérations sont
  attendus (lots suivants).
- **APK de démonstration n°10 remplacée sur le S23** par la version
  serveur (versionCode 11). La réinstaller exigerait une désinstallation
  (versionCode inférieur, 10) : il faut **soit une nouvelle APK de
  démonstration avec versionCode ≥ 12, soit l'accord du chef de projet
  pour désinstaller**.
- Base locale remise en état après les essais.

### Prochaines étapes

1. Décider (chef de projet) : nouvelle APK de démonstration versionCode
   ≥ 12, ou désinstallation pour réinstaller l'APK n°10.
2. Pousser `feature/mobile-api` et les branches de l'application **avec
   l'accord du chef de projet**.
3. PR d'extraction TRV-027 à proposer au mainteneur (accord du chef de
   projet) ; lot L2 (MTT-065).
4. Suivis mineurs : MTT-067, MTT-068 (à vérifier), MTT-069 (avec
   TRV-017) ; MTT-060 à MTT-064, MTT-066.

## À lire d'abord (situation au 2026-12-28, suite) — API L0 dans l'application, lot L1

- **Rien de neuf n'est poussé** : `emuci-mobile` `feature/mobile-api-l0`
  (`9a13f42`, MTT-058) et `feature/mobile-api-l1` (`3006732`, MTT-059),
  branches locales ; fork ERP `feature/mobile-api` (`01fe705`, lot L1) en
  avance sur la branche poussée (`98410f6`). Documentation du jour non
  commitée au moment de l'écriture.
- **Essais sur appareil non faits** (S23 déconnecté) pour L0 et L1.
- **Règles** : DEC-041 (règle mixte : fonctions de `includes/` pour les
  règles sensibles, requêtes propres pour les lectures simples, copie
  `@source` sinon, scénarios de comparaison après chaque mise à jour depuis
  `upstream`) ; DEC-042 à DEC-044. Base Docker locale : migrations
  manquantes appliquées (TRV-013), table `api_notifications_lues` en local
  seulement.

### Prochaines étapes

1. Reconnecter le S23 ; installer la version de débogage « serveur »
   (`adb reverse`, port 8081, vers l'API locale) ; essais sur appareil L0 +
   L1 avec les comptes de test `emu-ci.test` ; puis **réinstaller l'APK de
   démonstration n°10**.
2. Pousser `feature/mobile-api` et les branches de l'application **avec
   l'accord du chef de projet**.
3. Proposer au mainteneur de l'ERP la PR d'extraction (TRV-027 : blocage,
   `cmd_visible`, garde des réajustements) — accord du chef de projet.
4. Lot L2 : écriture du point journalier (MTT-065 : blocage recalculé côté
   serveur, pas de déblocage si le blocage n'a pas pu être lu).
5. Suivis mineurs : MTT-060 à MTT-064, MTT-066 ; constats web WEB-012 à
   WEB-014 à transmettre (décision du chef de projet).

## À lire d'abord (situation au 2026-12-28) — pushs, PR n°1, APK n°10

- **Tout est poussé** (accord du chef de projet) : `emuci-mobile` `main`
  `373e5ae..5ea25ca` ; fork ERP `feature/mobile-api` (`98410f6`, nouvelle
  branche) ; `docs/mobile-tablette` `acdf005..803e66c`. `upstream/main`
  inchangé (`c26ced4`). Les mentions « non poussé » de la section du
  2026-12-27 ci-dessous sont périmées sur ce point.
- **TRV-024 Transmis** : PR n°1 vers GayeGuy/ERP-EMUCI-V2 (branche
  `fix/audit-detail-echappement`, commit `ed4142a`, QA PASS, revue de
  sécurité PASS), ouverte le 2026-12-28 à la demande du chef de projet ; en
  attente de revue du mainteneur. RSK-021 reste Actif jusqu'à fusion et
  déploiement. Nouveaux points préexistants : TRV-026 (À transmettre).
- **APK n°10** installée sur le S23 ; essai PASS en passe 2 (MTT-049,
  MTT-050). À partager par le chef de projet (non confirmé). Nouveaux
  points mineurs : MTT-055, MTT-056, MTT-057.
- **Règle pratique pour les essais sur appareil (données de démonstration)** :
  après `adb install -r`, l'heure de référence des données de démonstration
  est celle du **premier démarrage de Flutter** (MTT-045). Pour tester les
  compteurs, **faire fermer puis rouvrir l'application par le chef de
  projet après l'heure voulue** (par exemple après 9h). Garder le
  **téléphone sur secteur** pour que « Rester activé » empêche la mise en
  veille de l'écran.

### Prochaines étapes

1. Lot suivant sur le S23 : branchement de l'application sur l'API mobile
   (cadrage en cours).
2. Suivi de la PR n°1 (revue du mainteneur) ; RSK-021.
3. Partage de l'APK n°10 par le chef de projet (MTT-016), à confirmer.
4. Décision du chef de projet sur M-1 (Q-013 point 13) et sur TRV-026
   point (e).

## À lire d'abord (situation au 2026-12-27, après-midi) — MTT-049 à MTT-052, API L0

- **MTT-049 à MTT-052 Réalisé** (`emuci-mobile`, commits locaux
  `b9b5ecd` et `5ea25ca`, **non poussés** ; 685 tests verts ; QA PASS ;
  revue PASS). Essai sur appareil **non fait** (S23 débranché) : à faire
  avec l'APK n°10. Nouveau point MTT-053 (lot HTTP). Commits : `b9b5ecd` =
  MTT-049 (préremplissage initial), MTT-050, MTT-051, MTT-052 ; `5ea25ca` =
  cycle de correction de MTT-049 (anti-double envoi, `commentaire_saisi`,
  révision sur le commentaire).
- **API L0 Réalisé** (MTT-054) : `api-mobile/v1/` sur `feature/mobile-api`,
  dans un **worktree séparé** du dépôt ERP ; **commit local `98410f6`**
  (seuls des fichiers sous `api-mobile/v1/`), **non poussé** ; Docker local
  du worktree API démarré. Revue de vérification du cycle 2 **PASS**
  (2026-12-27), aucun constat sur le périmètre ; M-A (`X-Forwarded-For`/
  `X-Real-IP` neutralisés avant `auth_login`, `index.php`) et L-A (listes
  blanches réappliquées dans `api_audit`) corrigés ; scénarios 103/0. Hors
  périmètre signalé (LOW) : `get_ip()` de l'ERP accepte toujours une IP
  valide mais fausse (intégrité du journal, TRV-018).
- **Sécurité** : TRV-024 / TRV-018 / RSK-021 complétés (XSS du détail du
  journal d'audit déclenchable aussi par tout utilisateur authentifié via
  `X-Forwarded-For`). Recommandation de l'orchestrateur : transmettre
  TRV-024 rapidement ; non transmis.
- **Propositions au mainteneur** : TRV-016 à TRV-025, À transmettre.

### Prochaines étapes

1. Push de l'API L0 (`98410f6`, `feature/mobile-api`) : accord du chef de
   projet requis ; non fait.
2. APK n°10 et essai sur S23 des corrections MTT-049 à MTT-052.
3. Décision du chef de projet sur M-1 (Q-013 point 13).
4. Transmission de TRV-024 (décision du chef de projet).
5. Lot L1 de l'API (lecture seule).

## À lire d'abord (situation au 2026-12-27, suite 2) — défauts mineurs, APK n°9

- **MTT-036 à MTT-040 Réalisé** avec QA ciblée PASS (669 tests, analyze 0),
  revue PASS et QA sur S23 réel PASS (APK n°9). Commit `373e5ae` de
  `emuci-mobile` **poussé le 2026-12-27** sur le dépôt privé (`main`,
  `94d899e..373e5ae`, avance rapide), sur accord du chef de projet.
- **APK n°9** (`EMUCI-test-1.0.0-test.9.apk`, clé debug, RSK-020) :
  empreinte dans MTT-016 ; **à partager par le chef de projet à la place de
  l'APK n°8** ; partage non confirmé.
- **Documentation** : rebasée sur `upstream/main` et poussée sur le fork
  (`origin/docs/mobile-tablette`) le 2026-12-27, juste après la présente
  mise à jour.
- **Points mineurs ouverts** : MTT-048 à MTT-052.
- **Consigne pratique pour les essais sur appareil** : à chaque premier
  lancement après installation, le verrou de l'application attend
  l'empreinte du chef de projet. Une QA a expiré deux fois avant
  l'empreinte (attente de 3 min). **Prévenir le chef de projet juste avant
  le lancement** et prévoir une attente plus longue.

### Prochaines étapes

1. Partage de l'APK n°9 par le chef de projet (MTT-016), à confirmer.
2. Points mineurs MTT-048 à MTT-052.
3. Vérification tablette (MTT-024, en attente).
4. Arbitrages restants de Q-014 (points 2 et 4) ; Q-013 points 11 et 12.
5. Démonstration du 2027-01-04.

## À lire d'abord (situation au 2026-12-27, suite) — réponses du chef de projet

- **DEC-039 (D3) Validée** le 2026-12-27 : confirmée par le chef de projet
  (« Oui, comme l'ERP ») ; le stock du coordinateur baisse à la validation
  d'un point 18h avec écart par le superviseur.
- **Libellé « Écart autorisé » retenu** sur mobile (DEC-038, historique ;
  MTT-034 → Réalisé). Le web n'est pas concerné.
- **Q-014 Partiellement répondue** : restent ouverts les arbitrages de
  l'orchestrateur (point 2) et « Visa Direction Générale » (point 4,
  MTT-046).
- **`emuci-mobile` poussée le 2026-12-27** (`6cdea1f..94d899e` sur `main`,
  dépôt privé, push approuvé « Oui, pousser les deux » ; RSK-018). La
  section ci-dessous qui la dit « locale, non poussée » est périmée sur ce
  point.
- **Documentation** : rebasée sur `upstream/main` et poussée sur le fork le
  2026-12-27 par l'orchestrateur, juste après cette mise à jour (nouveaux
  identifiants non consignés ici : vérifier `git log` à la reprise).
- **En cours** : défauts mineurs MTT-036, MTT-037, MTT-038, MTT-039,
  MTT-040.
- **APK n°8** (`EMUCI-test-1.0.0-test.8.apk`) : à partager au groupe
  WhatsApp IT **par le chef de projet** (MTT-016) ; partage non confirmé.
- **Non retenus pour l'instant** : MTT-044 (libellés du superviseur),
  MTT-024 (tablette sur émulateur) — À faire.

### Prochaines étapes

1. Corriger MTT-036 à MTT-040 (QA et revue avant tout statut « Réalisé »).
2. Confirmer auprès du chef de projet le partage de l'APK n°8 (MTT-016).
3. Q-014 points 2 et 4 ; Q-013 points 11 et 12 (outil de questions,
   DEC-006).
4. Démonstration du 2027-01-04.

## À lire d'abord (situation au 2026-12-27)

- **Six profils supplémentaires dans `emuci-mobile`** (demande du chef de
  projet, « Je ne veux aucune régression ! ») : superviseur d'opération, GSB,
  gestionnaire d'opération, gestionnaire de stock, superviseur achat,
  lecteur (PDG). Arbitrages : DEC-038 (ceux de l'orchestrateur y sont
  signalés comme tels). Réalisation : MTT-033.
- **D3 (DEC-039, Proposée)** : point 18h sans écart validé, stock déduit une
  fois ; avec écart, attente du superviseur sans déduction ; déduction à la
  validation. Le stock du coordinateur reste inchangé jusqu'à la validation.
  À faire confirmer (Q-014).
- **`emuci-mobile` `main` à `94d899e`** : 6 commits **locaux, non poussés**
  après `6cdea1f` (`6b3c0b0`, `1eef6e2`, `cd41271`, `7b35451`, `e07c66c`,
  `94d899e`) ; 662 tests verts. Push seulement sur accord.
- **Preuves** : sonde de non-régression indépendante identique à `6cdea1f`
  hors effet de D3 ; revue PASS après correction de 2 FAIL ; QA sur S23 réel
  PASS (APK test.7 passes 1 et 2, test.8) ; défaut d'affichage de la décision
  du GSB corrigé.
- **APK** `EMUCI-test-1.0.0-test.7.apk` et `EMUCI-test-1.0.0-test.8.apk`
  (hors dépôt, clé debug, RSK-020) : empreintes dans MTT-016.
- **Fork ERP** : `docs/mobile-tablette` poussée, `origin` = `f14ab77`
  (`d07e209` réécrit en `7a341db` par le rebase du 2026-12-26 sur
  `c26ced4`). La documentation du 2026-12-27 est modifiée, non committée.
- Points ouverts : MTT-034 à MTT-047 ; Q-013 (points 11 et 12) ; Q-014.

### Prochaines étapes

1. Arbitrages du chef de projet (outil de questions, DEC-006) : Q-014 (D3,
   arbitrages de l'orchestrateur, libellés) ; Q-013 points 11 et 12.
2. Push de `emuci-mobile` (6 commits) sur accord du chef de projet.
3. Corrections mineures (MTT-034 à MTT-047) selon les arbitrages.
4. Vérification tablette sur émulateur (MTT-024, en attente).
5. Partage éventuel de l'APK test.8 (décision du chef de projet, groupe IT,
   RSK-020).

## À lire d'abord (situation au 2026-12-26, fin de journée)

- **`emuci-mobile` `main` à `6cdea1f`** : 5 commits **locaux, non poussés**
  après `d836fe5` (`85b0275`, `8ba80a6`, `d5e426c`, `d566ec9`, `6cdea1f`) ;
  481 tests verts, `flutter analyze` 0. Push seulement sur accord du chef de
  projet. **Mise à jour 2026-12-26 : poussés** sur demande explicite du chef
  de projet (push normal, sans force, `d836fe5..6cdea1f`, 7 commits dont
  `ce815d7` et `e0a69a9` ; aucun ne mentionne d'outil d'IA) ; `main` à jour
  avec le dépôt distant privé.
- **Fork ERP** : `docs/mobile-tablette` poussée (`99c8026`, DEC-029) ;
  `d07e209` et la présente mise à jour documentaire locaux, non poussés.
  *(Corrigé le 2026-12-27 : réécrits en `7a341db` et `f14ab77` par le
  rebase du 2026-12-26 et poussés ; `origin/docs/mobile-tablette` =
  `f14ab77`.)*
  Push normal (sans force) de la branche annoncé par l'orchestrateur à la
  suite du commit de documentation : résultat non consigné à cette mise à
  jour.
- **Essais sur téléphone réel faits** : APK v6 et APK de test PASS
  (MTT-016) ; points non vérifiés listés dans MTT-016 (son du bip : MTT-026).
- **APK de test** `EMUCI-test-1.0.0-test.6.apk` signé avec la clé debug :
  groupe IT uniquement (RSK-020, MTT-025). Diffusion par le chef de projet
  non confirmée.
- Décisions du jour : DEC-031 à DEC-035 (chef de projet), DEC-036 (icône,
  Proposée, à confirmer), DEC-037 (orchestrateur). Q-012 répondue pour
  l'application ; règles absentes de l'ERP (RSK-019).

### Prochaines étapes

1. Recueillir les retours du groupe IT sur l'APK de test.
2. Vérification tablette sur émulateur (MTT-024) : installer émulateur et
   image système ; surveiller la mémoire du poste ; toute licence est à
   accepter par le chef de projet.
3. Arbitrages Q-013 avec le mainteneur de l'ERP (dont « rejeté = fait »,
   DEC-035).
4. Faire confirmer l'icône « Ei » (DEC-036).

## À lire d'abord (situation au 2026-12-26, suite)

- **`emuci-mobile` a un dépôt distant privé** :
  `https://github.com/adonko3xBitters/emuci-mobile`, `main` poussée
  (`d836fe5`) et suivie ; branches `feature/*` (fusionnées) locales
  (RSK-018 → Maîtrisé). Le nom d'utilisateur Windows subsiste dans
  l'historique du README (4 lignes d'un ancien commit) : accepté, ne pas
  réécrire l'historique.
- **`d836fe5`** : libellé « Système » coupé dans Profil > Thème à 360 dp
  corrigé, QA PASS (276 tests verts, `flutter analyze` 0 issue), tests de
  widgets seulement. **L'APK v3 ne le contient pas** : le prochain APK doit
  être construit sur `d836fe5` ou plus récent (MTT-010, MTT-016).
- APK v3 : empreinte SHA-256 consignée dans MTT-016.
- **DEC-028 Validée** (en attendant l'essai sur téléphone réel).
- **Fork ERP** : mise à jour de `origin/docs/mobile-tablette` par force push
  `--force-with-lease` autorisée par le chef de projet (DEC-029, exception
  à DEC-004, aucun contenu perdu selon `git cherry`). Résultat du push à
  vérifier (non consigné à cette mise à jour). Hors de cette exception, la
  règle « jamais de force push » s'applique toujours.
- Question ouverte : Q-012 (ordre 9h → 13h → 18h du point du jour).
- **Toujours aucun essai sur appareil réel** (RSK-017) : c'est la priorité.

## À lire d'abord (situation au 2026-12-26) — application `emuci-mobile`

- **Application Flutter réalisée sur données simulées** pour le coordinateur
  de site, le magasinier et le livreur (lots 1 à 4b), dépôt `emuci-mobile`,
  branche `main`, dernier commit `95f3265` ; QA d'ensemble PASS ; 269 tests
  verts, `flutter analyze` 0 issue. Détail : `ETAT_ACTUEL.md`, MTT-008.
- **Le dépôt `emuci-mobile` est local, sans remote, rien poussé** (RSK-018).
  Les commits y sont faits par l'orchestrateur (le garde-fou empêche les
  agents developer de commiter ou de fusionner).
- **Aucun essai sur appareil réel** : caméra, lampe, vibrations,
  `image_picker`, ouverture des réglages non vérifiés (RSK-017). Ne pas
  présenter la simulation de viewport comme un essai réel.
- APK de démonstration (debug, `livrables/` hors dépôt) : v1 (2026-12-25),
  v2 (2026-12-26, 4 rôles) ; **v3 en construction sur `95f3265` : empreinte
  à consigner** (MTT-016).
- Dépendances `image_picker` et `mobile_scanner` ajoutées sous l'accord de
  principe sur Flutter : confirmation explicite à obtenir (DEC-028). Barre du
  bas du coordinateur sous 412 dp : DEC-027.
- Écarts métier connus (à porter au contrat `/api/v1`, TRV-015) : MTT-017 à
  MTT-022 ; dépôt HTTP non implémenté : MTT-023.
- **Dépôt ERP rebasé le 2026-12-26** sur `upstream/main` = `cae0552` (3
  commits « Réglages », sans conflit) ; HEAD `c6585bf`. La branche du fork a
  divergé : **ne pas pousser** sans accord explicite (force push). Ajouter
  la page Réglages (`pages/admin/reglages.php`) au prochain rejeu desktop.

## À lire d'abord (situation au 2026-12-25, suite) — application native Flutter

- **Le chantier bascule vers le développement d'une application Android en
  Flutter**, échéance V1 au **2027-01-04** (DEC-011, DEC-022). Note de cadrage :
  `NOTE_CADRAGE_APP_NATIVE.md` (MTT-007 réalisé).
- **Risque contractuel accepté par le chef de projet** : le cahier des charges
  v3.0 (§11) classe l'application native hors périmètre ; on avance sans
  confirmation écrite du donneur d'ordre (DEC-022, RSK-014). À garder visible.
- V1 = coordinateur de site + livreur + magasinier (préparation, scan,
  livraison) ; superviseur, GSB et PDG restent sur le web (DEC-023). Android
  d'abord, téléphone et tablette ; développement par notre chantier (DEC-024).
- **Code dans un dépôt séparé `emuci-mobile`, à côté du dépôt ERP**
  (DEC-025) ; rien à modifier dans le dépôt ERP pour l'application. SDK
  Flutter installé dans le profil utilisateur (installation en cours au
  2026-12-25) ; aucun SDK Android sur le poste (RSK-016). Le garde-fou bloque
  `npm`, `composer` et `pip`, pas `flutter` (pas d'ajustement nécessaire selon
  l'orchestrateur).
- **Démarche** : écrans d'abord sur données simulées, derrière une couche
  d'accès conforme au futur contrat `/api/v1` ; l'API côté ERP reste TRV-015
  (transverse, à réaliser, accord requis). Sans API au 2027-01-04, la V1 est
  une démonstration (RSK-015).
- Tâches : MTT-008 (SDK, squelette, architecture) et MTT-009 (spécification
  UX) en cours ; MTT-010 à MTT-016 à faire. MTT-002 en P3.
- MTT-006 : images de différence hors dépôt (`../captures/MTT-006_2026-12-24/diff/`,
  DEC-020) ; `compare.js` conservé dans `outils/` (DEC-021), **QA en cours** ;
  commit local autorisé, sans push.

- Étapes 0 et 1 du plan DEC-019 réalisées. MTT-006 (rejeu de la matrice sur
  `6eea562`) : QA indépendante PASS 8/8 le 2026-12-25. **Référence desktop
  courante pour les futurs lots : MTT-006** (`rapports/MTT-006_2026-12-24/`,
  section « Rejeu du 2026-12-24 (MTT-006) » de `MATRICE_NON_REGRESSION.md`).
- Rien commité depuis `6eea562`. `rapports/MTT-006_2026-12-24/` (environ
  29 Mio) est non suivi : commit en attente de décision du chef de projet.
  Ne rien pousser (DEC-018).
- Nouveaux sujets web : WEB-008 (régression desktop amont, `equipements.php`
  à 1280 px), WEB-009 et WEB-010 (à qualifier ; WEB-010 touche une règle
  métier). Aucun n'est transmis.
- Environnement : l'antivirus du poste (Kaspersky) injecte un script dans les
  pages HTTP (POST bloqués par la garde 1, sans effet visible) ; le volume
  Docker `vendor` n'est pas repeuplé par `docker compose up --build`.

## À lire d'abord (situation au 2026-12-24)

- La branche locale `docs/mobile-tablette` a été rebasée le 2026-12-24 à
  13:07 UTC, hors session d'orchestration, sur `upstream/main` = `6c580ef`.
  Les identifiants de commit cités plus bas dans ce fichier (`8946b40`,
  `bb0d83d`, `6799951`) sont périmés : voir « Références Git (2026-12-24) ».
  Le fork reste à `983a96b` ; **ne rien pousser** (DEC-018).
- GayeGuy a poussé une adaptation téléphone dans `upstream/main` (21 et
  23/12) : `templates/header.php`, `includes/groupes_config.php` et une
  vingtaine de pages (TRV-011, RSK-011). La référence MTT-003 (sur `954feea`)
  est désormais la référence « avant GayeGuy-téléphone » (RSK-012).
- Full focus mobile et tablette ; « app » = application native pour le
  donneur d'ordre (DEC-011 : orientation validée, choix technologique en
  attente ; API côté ERP : TRV-015 ; risques RSK-013 ; questions Q-009).
- Plan « Mesurer l'existant » (DEC-019) : étapes 0 à 3 lancées.
- Fichier non suivi `Logo EMUCI.png` à la racine du dépôt, d'origine inconnue :
  ne pas le committer sans avis du chef de projet.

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
- 2026-12-14 — MTT-003 réalisé, **QA indépendante PASS (10/10)** ; reviewer
  non lancé (optionnel : aucun code, SQL ni droit modifié).
  `MATRICE_NON_REGRESSION.md` (NR-001 à NR-044) ; 316 captures (106
  versionnées, 17,8 Mio, dans `rapports/MTT-003_2026-12-14/` ; 210 hors dépôt,
  DEC-014) ; 0 erreur PHP ; 0 débordement document ; 10 POST bloqués ; aucune
  écriture métier. Arbitrages DEC-014 à DEC-016. Sujets web : WEB-005 (cause
  confirmée), WEB-006, WEB-007 (à qualifier). Risque RSK-010 (script de capture
  éphémère).
- 2026-12-14 — Contrôle d'outillage : garde-fou Bash du `scribe` vu en action
  en session réelle (refus d'une redirection hors périmètre) ; hook d'écriture
  vérifié par exécution manuelle du script avec des entrées JSON (refus `docs/`
  et `CLAUDE.md`, autorisation `docs/mobile-tablette/`) ; limite connue : le
  `scribe` ne peut pas supprimer de fichier (`rm` refusé).
- 2026-12-14 — Outil de capture conservé dans le dépôt, sous
  `docs/mobile-tablette/outils/` (`capture.js`, `analyse.js`, `README.md`),
  DEC-017. Chemins propres au poste retirés, garde 0 et option `--a-sec`
  ajoutées, logique de capture inchangée ; colonne `commit` du manifeste
  désormais alignée sur `HEAD` (forçable par `COMMIT`). **QA indépendante PASS
  (6/6)** ; aucune capture complète relancée ; référence intacte (66 SHA-256
  recontrôlés). RSK-010 → Maîtrisé. Trois écarts LOW acceptés : MTT-005 (P3).
- 2026-12-14 — Branche `docs/mobile-tablette` poussée vers le fork avec
  accord du chef de projet (`983a96b`).
- 2026-12-24 — Constat Git (rebase hors session, adaptation téléphone de
  GayeGuy) ; arbitrages DEC-018 et DEC-019 ; orientation « application
  native » consignée dans DEC-011 ; documentation remise à niveau (Q-009,
  TRV-015, RSK-011 à RSK-013, MTT-006, MTT-007).
- 2026-12-24 — Étape 0 réalisée : 5 migrations amont sur la base locale
  uniquement (132 tables, 18 rôles ; permissions inchangées : 60 modules,
  556 lignes) ; dépendances à jour ; 7 comptes de test OK.
- 2026-12-24/25 — Étape 1 réalisée : MTT-006, **QA indépendante PASS (8/8)**
  le 2026-12-25. 314 captures (106 versionnées, 17,86 Mio ; 208 hors dépôt),
  `COMPARAISON.csv` (320 lignes), 66 images de différence versionnées.
  Aucun changement HTTP, aucune erreur PHP, aucun débordement, aucune
  exception JS nouvelle ; aucune écriture métier. Constats : WEB-008
  (régression amont confirmée), WEB-009, WEB-010 (à qualifier), WEB-005 et
  WEB-006 toujours présentes, TRV-011 complété (LOW). RSK-012 atténué.
- 2026-12-25 — Arbitrages du chef de projet (outil de questions) : stockage
  MTT-006 (DEC-020 ; images de différence déplacées hors dépôt, SHA-256 66/66
  vérifiés, dossier `rapports/MTT-006_2026-12-24/diff/` supprimé par
  l'orchestrateur sur autorisation explicite) ; `compare.js` dans `outils/`
  (DEC-021, QA en cours) ; commit local autorisé.
- 2026-12-25 — MTT-007 réalisé : `NOTE_CADRAGE_APP_NATIVE.md`. Décisions
  DEC-011 (Flutter, Validée), DEC-022 à DEC-026. Registres : Q-009
  partiellement répondue, Q-010 et Q-011, RSK-014 à RSK-016, MTT-008 à
  MTT-016, TRV-015 et ARCH-002 complétés.
- 2026-12-25/26 — Application `emuci-mobile` : lots 1 à 4b, fusions, QA
  d'ensemble PASS (`95f3265`) ; outillage Android installé (RSK-016 →
  Maîtrisé) ; APK v1 et v2 produits ; DEC-027, DEC-028 ; RSK-017, RSK-018 ;
  MTT-017 à MTT-023 créés. Dépôt ERP rebasé sur `upstream/main` `cae0552`.
- 2026-12-26 — `d836fe5` (libellé « Système », README sans chemin
  personnel), QA PASS, 276 tests verts ; APK v3 produit (empreinte dans
  MTT-016) ; DEC-028 → Validée ; dépôt distant privé `emuci-mobile`, `main`
  poussée (RSK-018 → Maîtrisé) ; DEC-029 (mise à jour du fork par force
  push autorisée) ; Q-012 créée.

## Reste à faire — application native (mise à jour du 2026-12-26, suite)

1. **Essai sur appareil Android réel**, téléphone puis tablette : APK, scan,
   lampe, vibrations, photo du bon signé, ouverture des réglages, barre du
   bas et sélecteur de thème à 360 dp (RSK-017, MTT-014, MTT-016 ; DEC-028
   validée en attendant cet essai).
2. Prochain APK construit sur `d836fe5` ou plus récent ; consigner son
   empreinte (MTT-016).
3. Démonstration du 2027-01-04 (sur données simulées, RSK-015).
4. Vérifier et consigner le résultat de la mise à jour du fork (DEC-029).
5. Q-012 à soumettre au chef de projet (DEC-006).
6. Ensuite : API `/api/v1` (TRV-015, accord requis ; Q-010) ; MTT-017 à
   MTT-023 ; MTT-009 et MTT-015 à clore ou requalifier ; page Réglages au
   prochain rejeu desktop.

La liste ci-dessous (2026-12-26) est conservée pour l'historique : ses
points 1 (empreinte v3) et 6 (décisions en attente) sont réglés.

## Reste à faire — application native (mise à jour du 2026-12-26)

1. Terminer l'APK v3 (`95f3265`) et consigner son empreinte SHA-256 (MTT-016).
2. **Essai sur appareil Android réel**, téléphone puis tablette : installation
   de l'APK, scan, lampe, vibrations, photo du bon signé, ouverture des
   réglages, barre du bas à 360 dp (RSK-017, MTT-014, MTT-016).
3. Démonstration du 2027-01-04 (sur données simulées, RSK-015).
4. Ensuite : API `/api/v1` côté ERP sur une branche `feature/mobile-api`
   tirée de `upstream/main`, en coordination avec GayeGuy (TRV-015, accord
   requis ; Q-010) ; écarts MTT-017 à MTT-022 ; branchement MTT-023.
5. MTT-009 (spécification UX) et MTT-015 (hors ligne niveau 1, Q-009) à
   clore ou requalifier.
6. Décisions en attente : push de `docs/mobile-tablette` vers le fork après
   rebase (force push, accord explicite) ; remote de `emuci-mobile`
   (RSK-018) ; confirmation de DEC-028.
7. Prochain rejeu de non-régression desktop : inclure la page Réglages.

## Reste à faire — application native (2026-12-25, échéance 2027-01-04), conservé pour l'historique

1. MTT-008 — fin de l'installation du SDK Flutter, squelette `emuci-mobile`,
   architecture de l'application (en cours).
2. MTT-009 — spécification UX des écrans V1 (en cours).
3. MTT-010 thème ; MTT-011 couche d'accès sur données simulées et
   authentification simulée.
4. MTT-012 écrans du coordinateur ; MTT-013 écrans du livreur et du
   magasinier ; MTT-014 scan.
5. MTT-015 hors ligne niveau 1 + brouillon local (besoin à confirmer, Q-009).
6. MTT-016 APK Android (outillage Android absent, RSK-016).
7. Hors backlog : API `/api/v1` côté ERP (TRV-015, accord requis ; Q-001,
   Q-010).
8. MTT-002 (P3, basse priorité), MTT-004, TAB-001, MTT-005 : ordre par
   rapport aux tâches de l'application non arbitré.

## Reste à faire — plan « Mesurer l'existant » (mise à jour du 2026-12-25)

0. Étape 0 — remise à niveau : réalisée le 2026-12-24.
1. Étape 1 — MTT-006 : réalisée (QA PASS 8/8, 2026-12-25).
2. Étape 2 — MTT-002 allégé : **prochaine tâche**.
3. Étape 3 — MTT-007 : cadrage de l'application native.
4. Étapes 4 à 6 inchangées (non engagées).

## Reste à faire — plan « Mesurer l'existant » (2026-12-24, DEC-019), conservé pour l'historique

0. Étape 0 — remise à niveau : documentation (faite le 2026-12-24) ;
   environnement local : reconstruction Docker, 5 nouvelles migrations amont
   sur la base locale uniquement (`achats_25_offre_proforma`, `bons_sortie`,
   `bons_sortie_distribution`, `demandes_plateformes_piece_identite`,
   `equipements_maintenance`), contrôle des comptes de test — en cours.
1. Étape 1 — MTT-006 : rejeu de la matrice MTT-003 sur `6c580ef`.
2. Étape 2 — MTT-002 allégé : écrans terrain, qualification du repli web.
3. Étape 3 — MTT-007 : cadrage de l'application native (lecture seule) et
   note de décision au chef de projet.
4. Étape 4 — coordination avec GayeGuy (Q-003) ; étape 5 — DEC-010 à
   DEC-013 ; étape 6 — implémentation par lots (non engagées).

## Reste à faire (phase 1 — diagnostic réel), liste du 2026-12-14 conservée

1. MTT-001 Environnement local de diagnostic : réalisé le 2026-12-14.
2. MTT-003 Matrice de non-régression desktop : réalisé le 2026-12-14 (QA PASS).
3. MTT-002 Mesures à l'écran des écrans prioritaires par rôle.
4. MTT-004 Confronter l'audit mobile statique aux mesures.
5. TAB-001 Candidats au maître-détail en tablette.
6. MTT-005 Écarts mineurs de l'outil de capture (P3, non bloquant).

Détail et critères d'acceptation : `BACKLOG.md`.

## Décisions prises

DEC-001 à DEC-009 validées le 2026-12-14 ; DEC-010 proposée (différée en
phase 3 après les mesures de la phase 1, arbitrage du 2026-12-14) ; DEC-011 à
DEC-013 en attente. DEC-014 à DEC-016 (stockage des captures, `superadmin`
limité à 5 parcours témoins, vue des corrections du coordinateur acceptée
vide) validées le 2026-12-14. DEC-017 (script de capture conservé dans
`outils/`, commit local autorisé sans push) validée le 2026-12-14. Le
2026-12-24 : DEC-011 mise à jour (orientation « application native »,
choix technologique en attente) ; DEC-018 (ne rien pousser, fork laissé à
`983a96b`) et DEC-019 (plan « Mesurer l'existant ») validées. Le
2026-12-25 : DEC-011 validée (Flutter) ; DEC-019 complétée ; DEC-020 à
DEC-026 validées (stockage MTT-006, `compare.js`, avancer sans confirmation
écrite et échéance 2027-01-04, périmètre V1, notre chantier et Android
d'abord, dépôt séparé `emuci-mobile`, écrans sur données simulées). Voir
`DECISIONS.md`.
Le 2026-12-26 : DEC-027 à DEC-037 (voir `DECISIONS.md`). Le 2026-12-27 :
DEC-038 (six profils supplémentaires, Validée ; arbitrages de
l'orchestrateur à confirmer) et DEC-039 (D3, Proposée, Q-014).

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
- (2026-12-24) Le volume Docker nommé `vendor` n'est pas repeuplé par
  `docker compose up --build` : après tout changement de `composer.lock`,
  relancer `composer install` dans le conteneur `app`. Avertissement composer
  amont : « lock file is not up to date with composer.json ». `DEV_LOCAL.md`
  n'est pas encore complété sur ce point.
- (2026-12-24) L'antivirus du poste (Kaspersky) injecte un script dans les
  pages HTTP : au rejeu MTT-006, 1013 POST vers un hôte Kaspersky ont été
  bloqués par la garde 1 (hors `localhost`), sans effet visible. À garder en
  tête pour interpréter les décomptes de POST bloqués (filtrage : MTT-005).
- Un rejeu de matrice se compare désormais à MTT-006, avec un
  `CAPTURE_DOSSIER` distinct de `MTT-003_2026-12-14` et de
  `MTT-006_2026-12-24`.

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

Aucun test automatisé dans le projet. Depuis le 2026-12-14 : rejouer la matrice
de non-régression desktop (`MATRICE_NON_REGRESSION.md`, procédure de rejeu)
après chaque lot, dans le même ordre de parcours (le relevé de menu change le
groupe de menu en session) ; suppose que `capture.js` ait été conservé (RSK-010).
Depuis le 2026-12-14 : script conservé dans `docs/mobile-tablette/outils/`
(DEC-017) ; suivre `outils/README.md` (`--a-sec` d'abord, `CAPTURE_DOSSIER`
distinct de `MTT-003_2026-12-14` pour ne pas écraser la référence).
Après toute reconstruction de la base locale : nombre de tables et de rôles,
puis connexion des 7 comptes de test (commandes ci-dessus).

## Prochaine action concrète

Mise à jour du 2026-12-26 :

1. Récupérer le résultat de la construction de l'APK v3 et consigner son
   SHA-256 (MTT-016).
2. Brancher un appareil Android réel et dérouler les parcours des 3 rôles de
   la V1 (RSK-017) ; consigner en distinguant essai réel et simulation.
3. Poser par lot (DEC-006) : push du fork après rebase (force push) ; remote
   de `emuci-mobile` ; confirmation de DEC-028 ; inclusion de la PEC
   (MTT-022).
4. Après la démonstration : API `/api/v1` (`feature/mobile-api` depuis
   `upstream/main`, coordination avec GayeGuy, TRV-015).

Mise à jour du 2026-12-25 (suite) :

1. Vérifier la fin de l'installation du SDK Flutter et poursuivre MTT-008
   (squelette du dépôt `emuci-mobile`, architecture) et MTT-009
   (spécification UX), puis MTT-010 et MTT-011.
2. Récupérer le verdict de la QA de `compare.js` (DEC-021) et le consigner.
3. Faire le commit local autorisé sur `docs/mobile-tablette` (documentation
   des 24-25/12 et rejeu MTT-006 sans les images de différence), sans push
   (DEC-018, DEC-020, DEC-007).
4. Traiter l'outillage Android du poste (RSK-016 ; installation =
   environnement, accord selon les règles du chantier).
5. Poser par lot (DEC-006) les questions restantes : Q-009 (hors ligne,
   distribution, confirmation du périmètre), Q-010, Q-011, Q-001, Q-005,
   Q-006.

Mise à jour du 2026-12-25 (points 1 et 3 remplacés par la mise à jour
ci-dessus) :

1. Faire arbitrer par le chef de projet (questions groupées, DEC-006) : commit
   local de la documentation et de `rapports/MTT-006_2026-12-24/` (environ
   29 Mio) ; conservation de `compare.js` (scratchpad éphémère, MTT-005) ;
   suite à donner à WEB-008 à WEB-010.
2. Lancer **MTT-002 allégé** (écrans terrain, repli web, code `6eea562`) ;
   liste des écrans et largeurs à fixer au lancement ; reprendre
   `equipements.php` (WEB-008) et `commandes.php` (WEB-009, WEB-010) aux
   largeurs mobile et tablette.
3. Puis **MTT-007** (cadrage de l'application native, lecture seule).
4. Git : rien commité depuis `6eea562` ; ne rien pousser (DEC-018).

Mise à jour du 2026-12-24 (DEC-019), conservée pour l'historique (points 1 et
2 — MTT-006 — réalisés) :

1. Terminer l'étape 0 : `docker compose up -d --build` ; appliquer sur la base
   locale uniquement les 5 nouvelles migrations amont (même méthode que les
   69 migrations, commandes ci-dessous ; vérifier au préalable si `initdb` les
   charge) ; recompter tables et rôles ; reconnecter les 7 comptes de test.
   Les résultats ne sont pas encore consignés.
2. Lancer MTT-006 (rejeu de la matrice sur `6c580ef`, `CAPTURE_DOSSIER`
   distinct de `MTT-003_2026-12-14`), puis MTT-002 allégé, puis MTT-007.
3. Git : ne rien pousser (DEC-018) ; commits locaux autorisés sur
   `docs/mobile-tablette` selon DEC-004.

Références Git (2026-12-24) : branche `docs/mobile-tablette`, HEAD `6eea562` ;
commits locaux `5575ee3` (système multi-agents, ex-`8b992d3`), `7d241ba`
(outillage `scribe`, ex-`8946b40`), `4b55655` (documentation phase 0,
ex-`bb0d83d`), `2f96c20` (arbitrages du 14/12, ex-`6799951`), `6eea562`
(MTT-003, ex-`983a96b`) ; `upstream/main` = `6c580ef` ; branche du fork à
`983a96b`, divergente ; rien poussé depuis le 2026-12-14.

Mise à jour du 2026-12-14 (après conservation de l'outil de capture, DEC-017),
conservée pour l'historique :

1. Lancer **MTT-002** : mesures à l'écran par rôle en viewport mobile et
   tablette, à partir de `docs/mobile-tablette/outils/capture.js` (mode
   d'emploi : `outils/README.md`). L'outil est conçu pour les captures desktop
   (1280 et 1440 px) : largeurs mobile/tablette et relevés de MTT-002
   (débordement, cibles tactiles, noms accessibles, navigation) à mettre en
   place. Lancer `--a-sec` d'abord ; fixer un `CAPTURE_DOSSIER` distinct pour
   ne pas écraser la référence de MTT-003.
2. Git : les fichiers de la session sont committés localement sur
   `docs/mobile-tablette` (commit local du 2026-12-14, non poussé, DEC-017).
   Push et PR : accord du chef de projet requis (DEC-004).

Mise à jour précédente du 2026-12-14 (après MTT-003), conservée pour
l'historique — le point 1 est réalisé (DEC-017) et le point 3 est remplacé par
le commit local ci-dessus :

1. Faire décider par le chef de projet l'emplacement de conservation du script
   `capture.js` (actuellement dans le scratchpad de session, éphémère ; hors
   code applicatif) et l'y conserver (RSK-010).
2. Lancer MTT-002 (mesures à l'écran). Outillage : Playwright refusé par le
   garde-fou dépendances ; pilotage DevTools direct du Chromium en cache
   (`capture.js`) fonctionnel.
3. Rien n'a été commité ni poussé pour MTT-003. Fichiers à committer (accord
   selon les règles Git du chantier) : modifiés `DECISIONS.md`,
   `SUIVI_WEB_DESKTOP.md` et les fichiers de documentation mis à jour à la
   clôture ; non suivis `MATRICE_NON_REGRESSION.md` et
   `rapports/MTT-003_2026-12-14/`.

Références Git (2026-12-14) : branche `docs/mobile-tablette`, HEAD `6799951` ;
commits locaux non poussés `8946b40` (outillage), `bb0d83d` (documentation),
`6799951` (arbitrages du 14/12 et préparation de la reprise) ;
`upstream/main` = `954feea`.

Action précédente (menée le 2026-12-14), conservée pour l'historique :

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
