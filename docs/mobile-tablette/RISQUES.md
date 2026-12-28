# Registre des risques

Échelles : probabilité et impact en Faible / Moyen / Élevé (estimation, non
mesurée). Statuts : Actif, Maîtrisé, Clos. Un identifiant n'est jamais réutilisé.

## Synthèse

| ID | Risque | Probabilité | Impact | Propriétaire | Statut |
|---|---|---|---|---|---|
| RSK-001 | Double maintenance PostgreSQL / MySQL sur deux dépôts | Élevée | Élevé | Chef de projet | Actif |
| RSK-002 | Conflits de fusion sur les zones très retouchées | Élevée | Moyen | Chef de projet | Actif |
| RSK-003 | Aucun test sur des flux qui déduisent du stock | Moyenne | Élevé | Chef de projet | Actif |
| RSK-004 | Pas de circuit de PR chez le dépôt de référence | Moyenne | Élevé | Chef de projet | Actif |
| RSK-005 | Pas de CSRF et état des secrets inconnu avant ouverture terrain | Moyenne | Élevé | Chef de projet | Actif |
| RSK-006 | Render en plan free (mise en veille) si utilisé par des utilisateurs réels | À vérifier | Moyen | Chef de projet | Actif |
| RSK-007 | Documentation de pilotage inexacte (`CLAUDE.md`) | Élevée | Moyen | Chef de projet | Actif |
| RSK-008 | Dérive vers une refonte générale | Moyenne | Élevé | Chef de projet | Actif |
| RSK-009 | Diagnostic sur données peu volumineuses, non représentatives du terrain | Élevée | Moyen | Chef de projet | Actif |
| RSK-010 | Matrice de non-régression non rejouable : script de capture dans le scratchpad éphémère | À évaluer | À évaluer | Chef de projet | Maîtrisé (2026-12-14) |
| RSK-011 | Double travail et conflits avec l'adaptation téléphone de GayeGuy | Élevée (travail amont avéré) | À évaluer | Chef de projet | Actif |
| RSK-012 | Référence desktop MTT-003 obsolète par rapport au code actuel | Avérée | À évaluer | Chef de projet | Actif — atténué par MTT-006 (2026-12-25) |
| RSK-013 | Périmètre majeur : API côté ERP + application native | À évaluer | À évaluer | Chef de projet | Actif |
| RSK-014 | Développement de l'application native sans confirmation écrite du donneur d'ordre (cahier des charges §11) | À évaluer | À évaluer | Chef de projet | Actif — accepté par le chef de projet (2026-12-25) |
| RSK-015 | Échéance V1 au 2027-01-04 : sans API côté ERP, V1 réduite à une démonstration sur données simulées | À évaluer | À évaluer | Chef de projet | Actif |
| RSK-016 | Chaîne de construction Android absente du poste : APK non productible | À évaluer | À évaluer | Chef de projet | Maîtrisé (2026-12-25 : outillage installé, APK de démonstration produits) |
| RSK-017 | Aucun essai de l'application sur appareil Android réel avant la démonstration du 2027-01-04 | À évaluer | À évaluer | Chef de projet | Actif — atténué (2026-12-26 : essais PASS sur téléphone réel ; tablette non essayée, points non vérifiés) |
| RSK-018 | Dépôt `emuci-mobile` sans sauvegarde distante (aucun remote) | À évaluer | À évaluer | Chef de projet | Maîtrisé (2026-12-26 : dépôt distant privé, `main` poussée ; commits postérieurs à `d836fe5` poussés le 2026-12-26, `d836fe5..6cdea1f` ; 6 commits postérieurs poussés le 2026-12-27, `6cdea1f..94d899e`) |
| RSK-019 | Règles décidées côté application absentes de l'ERP (ordre des créneaux, journée sans production, point rejeté = fait) | À évaluer | À évaluer | Chef de projet | Actif |
| RSK-020 | APK de test signé avec la clé debug publique | À évaluer | À évaluer | Chef de projet | Actif (diffusion limitée au groupe IT) |
| RSK-021 | XSS stockée sans authentification dans le détail du journal d'audit (web), aussi déclenchable par tout utilisateur authentifié via `X-Forwarded-For` (complété le 2026-12-27) ; correction prérequise avant activation de l'API mobile sur un environnement partagé ; correctif transmis par la PR n°1 le 2026-12-28 (TRV-024), non fusionné | À évaluer | Élevé (sévérité haute selon la relecture) | Chef de projet | Actif (jusqu'à fusion et déploiement du correctif) |
| RSK-022 | Dérive web/API des copies documentées (blocage de saisie, `cmd_visible`, garde des réajustements) après une évolution des pages du web | À évaluer | À évaluer | Chef de projet | Actif |

---

## RSK-001 — Double maintenance PostgreSQL / MySQL

- **Description** : les évolutions sont développées sur `GayeGuy/ERP-EMUCI-V2`
  (PostgreSQL) puis reportées sur `RUTHAXELLE/stockapp` `vps-mysql` (MySQL).
  Chaque lot mobile devra être reporté.
- **Probabilité** : Élevée — **Impact** : Élevé
- **Mesure** : limiter le SQL spécifique dans les lots mobiles ; documenter le
  report pour chaque lot (TRV-004) ; obtenir une réponse à Q-002 ; ARCH-005.
- **Propriétaire** : Chef de projet — **Statut** : Actif

## RSK-002 — Conflits de fusion sur les zones très retouchées

- **Description** : `commandes.php` (122 commits), `point_journalier.php` (104),
  `groupes_config.php` (94), `pdg_overview.php` (81),
  `validation_stock_matin.php` (68), `templates/header.php` (28) évoluent vite.
- **Probabilité** : Élevée — **Impact** : Moyen
- **Mesure** : code mobile dans des fichiers neufs branchés par quelques lignes
  (TRV-011) ; lots courts ; `git fetch upstream` à chaque session.
- **Propriétaire** : Chef de projet — **Statut** : Actif
- **Historique** : 2026-12-24 — `templates/header.php` et
  `includes/groupes_config.php` modifiés en amont (adaptation téléphone de
  GayeGuy des 21 et 23/12, voir TRV-011) : risque confirmé ; voir RSK-011.

## RSK-003 — Aucun test sur des flux qui déduisent du stock

- **Description** : aucun test automatisé ; le point journalier et les commandes
  déduisent du stock (transactions, `FOR UPDATE`).
- **Probabilité** : Moyenne — **Impact** : Élevé
- **Mesure** : matrice de non-régression (MTT-003) avant toute modification ;
  tests de caractérisation (ARCH-004, TRV-006).
- **Propriétaire** : Chef de projet — **Statut** : Actif

## RSK-004 — Pas de circuit de PR chez le dépôt de référence

- **Description** : aucune PR n'a jamais été ouverte ; les commits sont poussés
  directement sur `main`. Le chef de projet n'a qu'un droit de lecture.
- **Probabilité** : Moyenne — **Impact** : Élevé
- **Mesure** : clarifier le circuit avec le collaborateur web (Q-003) ; PR petites
  et tirées de `upstream/main` (DEC-004).
- **Propriétaire** : Chef de projet — **Statut** : Actif
- **Historique** : 2026-12-28 — Première PR du chantier ouverte vers
  GayeGuy/ERP-EMUCI-V2 (PR n°1, correctif TRV-024, branche tirée de
  `upstream/main`), à la demande du chef de projet ; en attente de revue du
  mainteneur. Statut inchangé (Actif) : circuit de revue non encore
  éprouvé.

## RSK-005 — Pas de CSRF et état des secrets inconnu avant ouverture terrain

- **Description** : pas de protection CSRF applicative (SameSite=Lax seul) ;
  mot de passe admin par défaut et ancien secret dans l'historique Git signalés,
  état réel non vérifié.
- **Probabilité** : Moyenne — **Impact** : Élevé
- **Mesure** : TRV-001, TRV-002, Q-004 ; traiter avant l'ouverture aux
  téléphones sur le terrain.
- **Propriétaire** : Chef de projet — **Statut** : Actif

## RSK-006 — Render en plan free

- **Description** : le plan free met le service en veille après inactivité ;
  gênant si Render sert à des utilisateurs réels (à vérifier, Q-001).
- **Probabilité** : À vérifier — **Impact** : Moyen
- **Mesure** : qualifier selon Q-001 (TRV-010).
- **Propriétaire** : Chef de projet — **Statut** : Actif

## RSK-007 — Documentation de pilotage inexacte

- **Description** : `CLAUDE.md` qualifie Render de production, indique que
  `git push origin main` déploie, cite un rôle `gsb` inexistant (slug réel
  `gestionnaire_stock_bobines`), ne liste que 5 rôles sur 17, a un backlog
  périmé et désigne GayeGuy comme `origin`.
- **Probabilité** : Élevée — **Impact** : Moyen
- **Mesure** : renvoi en fin de `CLAUDE.md` vers ce chantier ; corrections à
  proposer au collaborateur (TRV-009).
- **Propriétaire** : Chef de projet — **Statut** : Actif

## RSK-008 — Dérive vers une refonte générale

- **Description** : le chantier mobile peut glisser vers une refonte générale
  non maîtrisée de l'ERP.
- **Probabilité** : Moyenne — **Impact** : Élevé
- **Mesure** : classification A-F systématique ; sujets web dans le registre WEB
  sans les traiter ; accord préalable pour tout sujet transverse ou structurant.
- **Propriétaire** : Chef de projet — **Statut** : Actif

## RSK-009 — Diagnostic sur données peu volumineuses

- **Description** : la base locale de diagnostic (2026-12-14) contient 21 sites,
  1 421 bobines, 16 points journaliers, 7 commandes, 23 équipements. Certains
  écrans peuvent apparaître vides ou peu chargés : les mesures de MTT-002
  (densité des tableaux, débordements, longueur des listes) risquent de
  sous-estimer les difficultés rencontrées sur le terrain.
- **Probabilité** : Élevée — **Impact** : Moyen (estimation, non mesurée)
- **Mesure** : demander un jeu de données anonymisé, ou générer des données de
  test plus volumineuses dans la base locale (à arbitrer) ; en attendant,
  signaler la limite dans chaque rapport de mesure (MTT-002).
- **Propriétaire** : Chef de projet — **Statut** : Actif
- **Historique** : 2026-12-14 — créé (Actif).

## RSK-010 — Matrice de non-régression non rejouable

- **Description** : le script de capture `capture.js`, qui a produit la
  référence de MTT-003 (`MATRICE_NON_REGRESSION.md`), n'existe que dans le
  répertoire scratchpad de la session, éphémère (effacé par un redémarrage ou un
  nettoyage). S'il est perdu, la matrice ne peut être rejouée à l'identique
  après chaque lot ; il faudrait le reconstituer d'après la description de la
  matrice (en-tête, Sûreté, procédure de rejeu), avec un risque d'écart de
  méthode. La même méthode d'outillage est signalée pour MTT-002 (note
  outillage de `BACKLOG.md`).
- **Probabilité** : À évaluer — **Impact** : À évaluer (non estimés à la création)
- **Mesure** : conserver le script hors du scratchpad, hors code applicatif ;
  emplacement de conservation à décider par le chef de projet (décision
  attendue). À faire avant MTT-002.
- **Mesure prise (2026-12-14)** : le script est conservé dans le dépôt, sous
  `docs/mobile-tablette/outils/` (`capture.js`, `analyse.js`, `README.md`),
  décision du chef de projet DEC-017. Chemins propres au poste retirés
  (variables d'environnement, défauts relatifs au dépôt), garde 0 et option
  `--a-sec` ajoutées, logique de capture inchangée ; QA indépendante : VERDICT
  PASS (6/6). Procédure de rejeu mise à jour dans `MATRICE_NON_REGRESSION.md`.
- **Risque résiduel** : écarts LOW acceptés, non corrigés (MTT-005) ; dont
  l'absence du `results.json` de l'exécution de référence dans le dépôt. Le
  rejeu effectif de la matrice avec le script conservé n'a pas encore été fait.
- **Propriétaire** : Chef de projet — **Statut** : Maîtrisé
- **Historique** : 2026-12-14 — créé (Actif), à la clôture de MTT-003.
  2026-12-14 — Actif → Maîtrisé : script conservé dans le dépôt (DEC-017),
  QA PASS 6/6.

## RSK-011 — Double travail et conflits avec l'adaptation téléphone de GayeGuy

- **Description** : GayeGuy a poussé dans `upstream/main`, les 21 et 23/12,
  une adaptation téléphone de l'ERP (menu en tiroir, listes en cartes,
  fenêtres adaptées ; `templates/header.php`, `includes/groupes_config.php` et
  une vingtaine de pages). Sans partage des rôles, le chantier et le collaborateur web risquent de traiter
  les mêmes écrans, de se contredire ou de produire des conflits de fusion.
- **Probabilité** : Élevée (travail amont avéré) — **Impact** : À évaluer
  (non estimé à la création)
- **Mesure** : mesurer l'existant avant toute recommandation (MTT-002 allégé,
  repli web ; DEC-019) ; coordination avec GayeGuy à l'étape 4 (Q-003 :
  partage des rôles, PR depuis le fork, conflits, report MySQL) ; code neuf
  dans des fichiers neufs (TRV-011).
- **Propriétaire** : Chef de projet — **Statut** : Actif
- **Historique** : 2026-12-24 — créé (Actif).

## RSK-012 — Référence desktop MTT-003 obsolète par rapport au code actuel

- **Description** : la référence desktop de MTT-003 a été capturée le
  2026-12-14 sur un code applicatif identique à `upstream/main` `954feea`. Le
  code de référence est désormais `6c580ef` (39 commits de plus, 71 fichiers
  modifiés, +4286/-1320, dont l'adaptation téléphone de GayeGuy). Comparer un
  lot futur à l'ancienne référence attribuerait au chantier des écarts venus
  de l'amont.
- **Probabilité** : Avérée — **Impact** : À évaluer (non estimé à la création)
- **Mesure** : rejouer la matrice sur `6c580ef` (étape 1 de DEC-019, MTT-006)
  pour établir une nouvelle référence ; conserver la référence du 2026-12-14
  comme état « avant GayeGuy-téléphone », pour détecter d'éventuelles
  régressions desktop introduites en amont, à classer comme préexistantes
  pour le chantier (registre WEB).
- **Mesure prise (2026-12-24/25)** : matrice rejouée le 2026-12-24 sur
  `6eea562` (= `upstream/main` `6c580ef` + 5 commits de documentation),
  MTT-006, QA indépendante PASS 8/8 le 2026-12-25. Nouvelle référence desktop
  courante : `rapports/MTT-006_2026-12-24/` ; la référence MTT-003 est
  conservée comme état avant les commits amont du 15 au 23/12. Une régression
  desktop amont a été détectée et classée préexistante (WEB-008).
- **Risque résiduel** : la référence MTT-006 vieillira à son tour à chaque
  évolution amont (rejeu à prévoir avant chaque lot si `upstream/main` a
  bougé — recommandation, non arbitrée) ; `rapports/MTT-006_2026-12-24/` pas
  encore committé (décision en attente) ; `compare.js` dans le scratchpad
  éphémère (MTT-005) ; marqueurs DOM desktop de `templates/footer.php` non
  couverts par une matrice visuelle (TRV-011).
- **Propriétaire** : Chef de projet — **Statut** : Actif (atténué par
  MTT-006 ; « Atténué » n'est pas un statut de la liste du registre, d'où le
  maintien d'« Actif » avec cette mention)
- **Historique** : 2026-12-24 — créé (Actif) ; atténuation prévue par MTT-006.
  2026-12-25 — atténué par MTT-006 (réalisé, QA PASS 8/8) ; statut maintenu à
  Actif, risque résiduel ci-dessus.
  2026-12-25 — Risque résiduel mis à jour : stockage décidé (DEC-020 :
  captures, `MANIFESTE.csv` et `COMPARAISON.csv` versionnés, images de
  différence hors dépôt ; commit local autorisé) ; `compare.js` conservé dans
  `outils/` (DEC-021, QA en cours). Statut inchangé : Actif.

## RSK-013 — Périmètre majeur : API côté ERP + application native

- **Description** : l'orientation « application native » (DEC-011,
  2026-12-24) implique une API côté ERP (backend commun, authentification par
  jeton, sécurité : TRV-015), une application à développer, distribuer et
  maintenir, et possiblement un mode hors ligne. C'est un changement de
  périmètre majeur, hors du cahier des charges v3.0 (§11), lié à l'orientation
  SGI (DEC-012) et exposé à la double ligne PostgreSQL / MySQL (RSK-001).
- **Probabilité** : À évaluer — **Impact** : À évaluer (non estimés à la création)
- **Mesure** : cadrage en lecture seule avant tout engagement (MTT-007, étape 3
  de DEC-019) et note de décision au chef de projet ; questions Q-009, Q-001 ;
  accord requis pour toute intervention transverse (TRV-015) ; garde-fou
  contre la dérive vers une refonte générale (RSK-008).
- **Propriétaire** : Chef de projet — **Statut** : Actif
- **Historique** : 2026-12-24 — créé (Actif).
  2026-12-25 — Cadrage réalisé (MTT-007, `NOTE_CADRAGE_APP_NATIVE.md`) ; la
  note relève dix risques R1 à R10 (périmètre contractuel, divergence des
  règles de stock, double déduction / double réception, régression desktop,
  double ligne PostgreSQL / MySQL, surface d'attaque, oubli de `can()` ou du
  périmètre site, distribution iOS, compétences, serveur Render en veille),
  rattachés au registre dans la note (§ 11). Engagement décidé le même jour
  par le chef de projet (DEC-011 Flutter, DEC-022 à DEC-026) ; facettes
  détachées : RSK-014 (contractuel), RSK-015 (échéance), RSK-016 (chaîne
  Android). Statut inchangé : Actif.

## RSK-014 — Application native développée sans confirmation écrite du donneur d'ordre

- **Description** : le cahier des charges v3.0 (§11) classe l'application
  native hors périmètre. Le chef de projet a décidé le 2026-12-25 d'avancer
  sans confirmation écrite préalable (avenant ou ordre de service) du
  donneur d'ordre (DEC-022). Le travail engagé pourrait ne pas être reconnu
  contractuellement (risque R1 de la note de cadrage).
- **Probabilité** : À évaluer — **Impact** : À évaluer (non estimés à la
  création)
- **Mesure** : risque **accepté par le chef de projet** le 2026-12-25 ; le
  garder visible dans l'état du chantier ; obtenir la confirmation écrite dès
  que possible (Q-009, point 5).
- **Propriétaire** : Chef de projet — **Statut** : Actif (accepté ;
  « Accepté » n'est pas un statut de la liste du registre)
- **Historique** : 2026-12-25 — créé (Actif, accepté par le chef de projet).

## RSK-015 — Échéance V1 au 2027-01-04 sans API côté ERP

- **Description** : l'échéance V1 est fixée au 2027-01-04 (DEC-022). L'ERP
  n'a aucune API métier (note de cadrage MTT-007) ; l'API `/api/v1` est un
  sujet transverse à réaliser (TRV-015), soumis à accord et à coordination
  (Q-010). Tant que l'API n'existe pas, la V1 livrée à l'échéance est une
  **démonstration sur données simulées** (DEC-026), pas une application
  utilisable en production.
- **Probabilité** : À évaluer — **Impact** : À évaluer (non estimés à la
  création)
- **Mesure** : écrans d'abord derrière une couche d'accès conforme au futur
  contrat `/api/v1` (DEC-026, MTT-011) ; présenter explicitement la V1 comme
  démonstration tant que l'API manque ; lotir l'API (TRV-015).
- **Propriétaire** : Chef de projet — **Statut** : Actif
- **Historique** : 2026-12-25 — créé (Actif).

## RSK-016 — Chaîne de construction Android absente du poste

- **Description** : à la date du choix de technologie (2026-12-25), aucun SDK
  Android n'est installé sur le poste ; le SDK Flutter est en cours
  d'installation dans le profil utilisateur. Sans chaîne Android complète,
  l'APK ne peut pas être produit ni essayé sur appareil.
- **Probabilité** : À évaluer — **Impact** : À évaluer (non estimés à la
  création)
- **Mesure** : compléter l'outillage Android du poste (installation =
  environnement, accord du chef de projet selon les règles du chantier) ;
  vérifier tôt la production d'un APK (MTT-016).
- **Propriétaire** : Chef de projet — **Statut** : Maîtrisé (2026-12-25)
- **Historique** : 2026-12-25 — créé (Actif).
  2026-12-25 — Outillage Android installé sur le poste, licences acceptées par
  le chef de projet le 2026-12-25 : SDK (platform-tools, platforms 35 et 36,
  build-tools 36.0.0, NDK 28.2.13676358, cmake 3.22.1), JDK 21 ; environ
  10 Go. APK de démonstration (debug) produits le 2026-12-25 (v1) et le
  2026-12-26 (v2) : MTT-016. → Maîtrisé. Risque résiduel : essai sur appareil
  réel non fait (RSK-017).

## RSK-017 — Aucun essai sur appareil Android réel avant la démonstration

- **Description** : au 2026-12-26, aucun appareil Android n'a été branché au
  poste. L'application `emuci-mobile` n'a été vérifiée qu'en tests de widgets
  et en simulation de viewport (build web dans Chromium headless). Non
  vérifiés : caméra et scan (`mobile_scanner`), lampe, vibrations, photo du bon
  signé (`image_picker`), ouverture des réglages (canal `MainActivity.kt`),
  installation de l'APK, rendu réel des polices et de la barre du bas
  (DEC-027). Une démonstration le 2027-01-04 sans essai préalable expose à un
  échec en séance.
- **Probabilité** : À évaluer — **Impact** : À évaluer (non estimés à la
  création)
- **Mesure** : installer l'APK sur un appareil Android réel (téléphone, puis
  tablette) avant la démonstration et dérouler les parcours des 3 rôles de la
  V1 (coordinateur de site, magasinier, livreur) ;
  consigner le résultat en distinguant essai réel et simulation.
- **Propriétaire** : Chef de projet — **Statut** : Actif — atténué
  (2026-12-26)
- **Historique** : 2026-12-26 — créé (Actif).
  2026-12-26 — Essais sur appareil réel (téléphone Samsung S23 Ultra,
  Android 17, navigation par gestes) : APK v6 debug PASS et APK de test
  release PASS (détail dans MTT-016). Restent non vérifiés : son du bip, scan
  d'un code de bobine valide, aperçu caméra (noir en capture d'écran), écran
  de démarrage, icône dans le tiroir, « utiliser le code » du verrou, aperçu
  des applications récentes ; aucune tablette essayée (MTT-024). Statut :
  Actif — atténué.
  2026-12-27 — Six profils supplémentaires (MTT-033) : QA sur téléphone réel
  (Samsung S23) PASS avec les APK test.7 (passes 1 et 2) et test.8 ; un
  défaut d'affichage trouvé sur l'appareil a été corrigé. Tablette toujours
  non essayée (émulateur en attente, MTT-024). Statut inchangé.

## RSK-018 — Dépôt `emuci-mobile` sans sauvegarde distante

- **Description** : le dépôt séparé `emuci-mobile` (DEC-025) existe seulement
  sur le poste : aucun remote, rien poussé au 2026-12-26. Une panne ou une
  perte du poste ferait perdre tout le code de l'application (12 commits
  consignés au 2026-12-26, lots 1 à 4b, voir MTT-008).
- **Probabilité** : À évaluer — **Impact** : À évaluer (non estimés à la
  création)
- **Mesure** : décider d'un remote (emplacement, visibilité) et d'un push
  (accord du chef de projet requis, règles Git du nouveau dépôt à compléter,
  DEC-025) ; à défaut, copie de sauvegarde hors du poste.
- **Propriétaire** : Chef de projet — **Statut** : Maîtrisé (2026-12-26)
- **Historique** : 2026-12-26 — créé (Actif).
  2026-12-26 — Dépôt distant créé à la demande du chef de projet :
  `https://github.com/adonko3xBitters/emuci-mobile`, visibilité privée ;
  branche `main` poussée (`d836fe5`) et suivie (`main...origin/main`,
  constaté par le scribe le 2026-12-26). Les branches `feature/corrections`,
  `feature/magasinier`, `feature/livreur` (déjà fusionnées dans `main`)
  restent locales. → Maîtrisé. Risque résiduel : le nom d'utilisateur Windows
  du poste subsiste dans l'historique Git du README (4 lignes d'un ancien
  commit) ; accepté car dépôt privé, réécriture d'historique non faite
  (opération destructive).
  2026-12-26 — Les commits `85b0275`, `8ba80a6`, `d5e426c`, `d566ec9` et
  `6cdea1f` de `main` sont locaux, non poussés (push sur accord du chef de
  projet). Statut inchangé.
  2026-12-26 — Push normal (sans force) de `main` vers le dépôt distant
  privé, sur demande explicite du chef de projet : `d836fe5..6cdea1f`,
  7 commits (`ce815d7`, `e0a69a9`, `85b0275`, `8ba80a6`, `d5e426c`,
  `d566ec9`, `6cdea1f`) ; aucun message de commit ne mentionne d'outil d'IA
  (DEC-007). Plus aucun commit de `main` en attente de push. Statut
  inchangé (Maîtrisé).
  2026-12-27 — Six commits **locaux, non poussés** après `6cdea1f` :
  `6b3c0b0`, `1eef6e2`, `cd41271`, `7b35451`, `e07c66c`, `94d899e` (six
  profils supplémentaires, MTT-033). Push sur accord du chef de projet.
  Statut inchangé (Maîtrisé), à surveiller tant que ces commits ne sont pas
  poussés.
  2026-12-27 — Push approuvé par le chef de projet (outil de questions
  interactives, « Oui, pousser les deux ») ; les six commits ont été poussés
  le 2026-12-27 sur `main` du dépôt distant privé : `6cdea1f..94d899e`. Plus
  aucun commit de `main` en attente de push selon le compte rendu reçu.
  Statut inchangé (Maîtrisé).
  2026-12-28 — Push avec accord du chef de projet (« Oui vas y pousse ») de
  `main` vers le dépôt distant privé : `373e5ae..5ea25ca` (commits de
  MTT-049 à MTT-052). Statut inchangé (Maîtrisé).

## RSK-019 — Règles décidées côté application absentes de l'ERP

- **Description** : le 2026-12-26, le chef de projet a tranché Q-012 pour
  l'application (DEC-035) : ordre 9h → 13h → 18h imposé, journée sans
  production qui bloque ensuite 9h/13h, point rejeté considéré comme fait.
  Ces règles n'existent pas dans l'ERP web ; tant qu'elles ne sont portées
  que par l'application, le web et l'application divergent, et un client de
  l'API pourrait les contourner.
- **Probabilité** : À évaluer — **Impact** : À évaluer (non estimés à la
  création)
- **Mesure** : faire porter ces règles par l'API `/api/v1` (TRV-015) et les
  arbitrer avec le mainteneur de l'ERP (Q-013), en particulier « rejeté =
  fait ».
- **Propriétaire** : Chef de projet — **Statut** : Actif
- **Historique** : 2026-12-26 — créé (Actif).

## RSK-020 — APK de test signé avec la clé debug publique

- **Description** : l'APK de test release `EMUCI-test-1.0.0-test.6.apk`
  (2026-12-26) est signé avec la clé debug, dont la partie privée n'est pas
  secrète : elle n'authentifie pas l'éditeur de l'APK. Données simulées
  seulement.
- **Probabilité** : À évaluer — **Impact** : À évaluer (non estimés à la
  création)
- **Mesure** : diffusion limitée au groupe IT, usage interne de test
  uniquement ; clé de signature de publication à décider avant toute
  diffusion élargie (MTT-025).
- **Propriétaire** : Chef de projet — **Statut** : Actif (diffusion
  limitée au groupe IT)
- **Historique** : 2026-12-26 — créé (Actif).
  2026-12-27 — Les APK `EMUCI-test-1.0.0-test.7.apk` et
  `EMUCI-test-1.0.0-test.8.apk` sont aussi signés avec la clé debug
  (MTT-016). Partage éventuel de test.8 : non décidé. Statut inchangé.

## RSK-021 — XSS stockée sans authentification dans le détail du journal d'audit

- **Description** : relevé par la relecture de sécurité de l'API mobile L0
  (2026-12-27, code existant `upstream/main` `c26ced4`). Un inconnu, sans
  compte, peut enregistrer du HTML dans le journal d'audit en tentant une
  connexion avec une adresse e-mail à partie locale entre guillemets
  (acceptée par `FILTER_VALIDATE_EMAIL`) ; la fenêtre de détail de
  `pages/admin/audit.php` (`viewLog`) l'injecte sans échappement, et la CSP
  autorise `'unsafe-inline'`. Un script s'exécute alors dans la session de
  l'administrateur qui ouvre le détail. Exploitable aujourd'hui sur le web ;
  l'API mobile, qui alimente le même journal par `auth_login()`, ne peut pas
  corriger l'affichage.
- **Probabilité** : À évaluer — **Impact** : Élevé (sévérité haute selon la
  relecture ; non mesuré)
- **Mesure** : proposition au mainteneur de l'ERP (TRV-024 : échapper les
  champs de `viewLog`) ; extension du contrôle d'échappement aux gabarits
  `innerHTML` (TRV-025) ; **prérequis avant toute activation de l'API sur un
  environnement partagé** ; priorité à fixer par le chef de projet.
- **Propriétaire** : Chef de projet — **Statut** : Actif
- **Historique** : 2026-12-27 — créé (Actif).
  2026-12-27 (après-midi) — Second vecteur relevé par la revue de sécurité
  de l'API L0 : `get_ip()` (`includes/auth.php` l. 294-299) recopie
  `X-Forwarded-For` / `X-Real-IP` sans contrôle dans la description
  « Connexion réussie — IP: » (l. 85-86) ; tout utilisateur authentifié peut
  déclencher la XSS via `login.php` dès aujourd'hui (TRV-018). Autres champs
  non échappés dans `viewLog` : `r.user_nom`, `r.module`, `r.ip_address`
  (`pages/admin/audit.php` l. 345-350). L'API mobile neutralise ces
  en-têtes pour ses propres connexions et a corrigé son propre vecteur
  (`device_label`, MTT-054) ; le risque côté web reste entier. Mesure
  complétée : recommandation de l'orchestrateur au chef de projet de
  transmettre TRV-024 rapidement (non transmise à ce jour). Statut
  inchangé : Actif.
  2026-12-28 — Correctif réalisé à la demande du chef de projet
  (`pages/admin/audit.php`, branche `fix/audit-detail-echappement` tirée de
  `upstream/main`, commit `ed4142a` ; QA PASS, revue de sécurité PASS) et
  transmis au mainteneur par la **PR n°1** vers GayeGuy/ERP-EMUCI-V2
  (TRV-024 → Transmis). Le risque sera réduit si la PR est fusionnée puis
  déployée ; il reste **entier sur le web tant qu'elle n'est ni fusionnée
  ni déployée**. Prérequis avant activation de l'API sur un environnement
  partagé : inchangé. Statut inchangé : Actif.

## RSK-022 — Dérive web/API des copies documentées

- **Description** : la règle mixte (DEC-041) fait copier dans l'API mobile
  les règles enfermées dans des pages : blocage de saisie du coordinateur
  (`pages/operations/point_journalier.php`), visibilité des commandes
  `cmd_visible` (`pages/commandes.php`), garde d'accès aux réajustements
  (`pages/validation_stock_matin.php`), chacune marquée
  `@source fichier:ligne@commit` (`c26ced4`). Si le mainteneur de l'ERP
  modifie l'une de ces règles sur le web, l'API peut diverger sans alerte
  (droits ou blocage différents entre le web et l'application).
- **Probabilité** : À évaluer — **Impact** : À évaluer
- **Mesure** : scénarios de comparaison web/API relancés après chaque mise
  à jour depuis `upstream` (DEC-041) ; contrôle des `@source` contre les
  fichiers modifiés ; à terme, extraction vers `includes/` proposée au
  mainteneur (TRV-027).
- **Propriétaire** : Chef de projet — **Statut** : Actif
- **Historique** : 2026-12-28 — créé (Actif), lot L1 (MTT-059).
