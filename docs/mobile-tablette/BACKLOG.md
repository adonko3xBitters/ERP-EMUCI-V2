# Backlog du chantier mobile & tablette

Identifiants : MOB (smartphone), TAB (tablette), MTT (mobile et tablette).
Les sujets web et transverses sont référencés par leur identifiant WEB ou TRV,
sans être dupliqués ici. Statuts : À faire, En cours, À tester, Terminé,
Bloqué, Abandonné (Hypothèse : liste à confirmer). Priorités P0 à P3.
Statut ajouté le 2026-12-14 : Réalisé (travail fait et preuves relevées,
sans contrôle par un tiers).

## Synthèse

| ID | Titre | Phase | Priorité | Dépendances | Statut |
|---|---|---|---|---|---|
| MTT-001 | Environnement local de diagnostic | 1 | P1 | — | Réalisé |
| MTT-002 | Mesure à l'écran des écrans prioritaires — allégé (2026-12-24) : écrans terrain, repli web | 1 | P3 (basse priorité depuis le 2026-12-25 ; P1 auparavant) | MTT-001, MTT-003, MTT-006 (ordre recommandé) | À faire |
| MTT-003 | Matrice de non-régression desktop initiale | 1 | P1 | MTT-001 | Réalisé (QA PASS) |
| MTT-004 | Confronter l'audit mobile aux mesures | 1 | P2 | MTT-002 | À faire |
| TAB-001 | Écrans candidats au maître-détail en tablette | 1 | P2 | MTT-002 | À faire |
| MTT-005 | Écarts mineurs de l'outil de capture (`outils/`) | 1 | P3 | — | À faire |
| MTT-006 | Rejeu de la matrice MTT-003 sur `upstream/main` `6c580ef` (nouvelle référence desktop) | 1 | P1 | MTT-001 (remise à niveau, étape 0) | Réalisé (QA PASS 2026-12-25) |
| MTT-007 | Cadrage de l'application native (lecture seule) et note de décision | 1 | P1 | — | Réalisé (2026-12-25, note produite) |
| MTT-008 | Application Flutter : installation du SDK, squelette du dépôt `emuci-mobile`, architecture de l'application | App V1 | À fixer | DEC-011, DEC-025 | En cours |
| MTT-009 | Spécification UX des écrans V1 (coordinateur, livreur, magasinier) | App V1 | À fixer | MTT-007, DEC-023 | En cours |
| MTT-010 | Thème et composants de base de l'application | App V1 | À fixer | MTT-008, MTT-009 | À faire |
| MTT-011 | Couche d'accès aux données conforme au futur `/api/v1`, données simulées et authentification simulée | App V1 | À fixer | MTT-008 ; TRV-015 (branchement réel) | À faire |
| MTT-012 | Écrans du coordinateur de site | App V1 | À fixer | MTT-009, MTT-010, MTT-011 | À faire |
| MTT-013 | Écrans du livreur et du magasinier (préparation, expédition, livraison) | App V1 | À fixer | MTT-009, MTT-010, MTT-011 | À faire |
| MTT-014 | Scan (bobines, préparation, livraison) | App V1 | À fixer | MTT-013 | À faire |
| MTT-015 | Hors ligne niveau 1 et brouillon local | App V1 | À fixer | MTT-011, MTT-012 ; Q-009 | À faire |
| MTT-016 | Production de l'APK Android | App V1 | À fixer | MTT-008 ; RSK-016 | À faire |

Références transverses utiles à la phase 1 : TRV-011 (zones de conflit),
TRV-006 (aucun test automatisé), TRV-013 (`docker/initdb.sh` non à jour),
TRV-014 (nombre de tables à réconcilier).

Ordre recommandé (2026-12-14) : MTT-003 (captures desktop de référence) avant
toute modification, puis MTT-002.

Mise à jour du 2026-12-14 : MTT-003 réalisé (QA PASS) ; prochaine tâche :
MTT-002, après conservation du script de capture (RSK-010).

Mise à jour du 2026-12-14 (suite) : script de capture conservé dans
`docs/mobile-tablette/outils/` (DEC-017, QA PASS 6/6, RSK-010 maîtrisé) ;
prochaine tâche : MTT-002, à partir de `outils/capture.js`.

Mise à jour du 2026-12-24 (plan « Mesurer l'existant », DEC-019 ; full focus
mobile et tablette, orientation application native, DEC-011) — ordre
recommandé :
1. Étape 0 — remise à niveau de la documentation et de l'environnement local
   (reconstruction Docker, 5 nouvelles migrations sur la base locale, comptes) :
   en cours (note dans MTT-001).
2. Étape 1 — MTT-006 : rejeu de la matrice MTT-003 sur `6c580ef`.
3. Étape 2 — MTT-002 allégé : écrans terrain, qualification du repli web.
4. Étape 3 — MTT-007 : cadrage de l'application native, note de décision.
5. Puis : étape 4 coordination avec GayeGuy (Q-003), étape 5 décisions DEC-010
   à DEC-013, étape 6 implémentation par lots (non engagées).
MTT-004, TAB-001 et MTT-005 restent après MTT-002, sans changement.

Mise à jour du 2026-12-25 : étape 0 réalisée le 2026-12-24 (note dans
MTT-001) ; étape 1 réalisée : MTT-006 « Réalisé », QA indépendante PASS (8/8)
le 2026-12-25. Prochaine tâche : MTT-002 allégé (étape 2), puis MTT-007
(étape 3).

Mise à jour du 2026-12-25 (suite) — **bascule vers l'application native
Flutter** : MTT-007 réalisé (`NOTE_CADRAGE_APP_NATIVE.md`) ; décisions du
chef de projet DEC-011 (Flutter), DEC-022 (avancer sans confirmation écrite,
**échéance V1 : 2027-01-04**), DEC-023 (V1 : coordinateur de site, livreur,
magasinier), DEC-024 (notre chantier, Android d'abord, téléphone et
tablette), DEC-025 (dépôt séparé `emuci-mobile`), DEC-026 (écrans d'abord sur
données simulées). Tâches de l'application créées en MTT (téléphone et
tablette) : MTT-008 à MTT-016, toutes visant l'échéance du 2027-01-04 ;
MTT-008 et MTT-009 en cours. Le code de l'application vit dans le dépôt
séparé `emuci-mobile` ; ce backlog en assure le suivi. L'API `/api/v1` côté
ERP n'est pas une tâche de ce backlog : elle reste **TRV-015** (transverse,
accord requis). MTT-002 passe en basse priorité (P3) ; MTT-004 et TAB-001,
qui en dépendent, sont décalés d'autant. Colonne « Phase » des nouvelles
tâches : « App V1 », hors du découpage en phases de la directive (à
réconcilier) ; priorités des nouvelles tâches : À fixer.

---

## MTT-001 — Environnement local de diagnostic

- **Objectif** : disposer d'un environnement local jetable pour mesurer les écrans.
- **Contexte** : l'audit mobile est statique ; DEC-005 autorise Docker local et
  des comptes de test locaux, sans Neon ni production.
- **Périmètre** : `docker compose` local, base locale, comptes de test selon `DEV_LOCAL.md`.
- **Priorité** : P1
- **Dépendances** : aucune.
- **Critères d'acceptation** :
  1. Les conteneurs sont démarrés (`docker compose ps`).
  2. La base est chargée sans erreur bloquante dans le bilan de `docker compose logs db`.
  3. Des comptes de test existent pour chaque rôle prioritaire :
     `coordinateur_site`, `superviseur_operation`, `gestionnaire_stock_bobines`,
     `livreur`, lecteur/PDG, `superadmin`.
  4. Ces comptes sont créés dans la base locale uniquement.
- **Risques** : écart entre le schéma local et la base réelle (migrations jouées
  à la main, TRV-005).
- **Complexité indicative** : faible.
- **Statut** : Réalisé (2026-12-14, sans contrôle par un tiers)
- **Tests** : connexion avec chaque compte ; page d'accueil rendue sans erreur PHP.
- **Preuves (2026-12-14, relevées par l'orchestrateur)** :
  1. `docker compose up -d --build` réussi : conteneurs `app` (port 8080) et
     `db` (port 55432) démarrés ; bilan d'`initdb` : 103 tables créées, 0 erreur.
  2. `docker/initdb.sh` ne charge que 53 fichiers SQL : les 69 migrations
     PostgreSQL manquantes ont été jouées sur la base locale uniquement
     (DEC-005), dans l'ordre de leur création dans Git, 69/69 sans erreur ;
     la base locale compte alors 128 tables et 18 rôles (TRV-013).
  3. Comptes de test créés dans la base locale uniquement, selon `DEV_LOCAL.md`
     (rôles choisis par slug) : `coord` (coordinateur_site, premier site actif),
     `superv` (superviseur_operation), `gsb` (gestionnaire_stock_bobines),
     `livreur`, `magasin` (magasinier_entrepot, premier site actif), `pdg`
     (lecteur), `super` (superadmin). Adresses de la forme
     `<nom>.dev@local.test` ; mot de passe : voir `DEV_LOCAL.md`. Connexion
     réussie pour les 7 comptes (réponse JSON `success:true`), accueil en
     HTTP 200 pour chacun.
- **Écart de représentativité** : base locale peu volumineuse (21 sites,
  1 421 bobines, 16 points journaliers, 7 commandes, 23 équipements, 344 lignes
  de permissions) ; certains écrans peuvent apparaître vides ou peu chargés
  (RSK-009).
- **Références** : `DEV_LOCAL.md`, DEC-005, `HANDOFF.md`, TRV-013.
- **Historique** : 2026-12-14 — Réalisé (preuves ci-dessus ; aucun contrôle par un tiers).
  2026-12-24 — Étape 0 de DEC-019 (remise à niveau) en cours, après le rebase
  de la branche locale sur `upstream/main` `6c580ef` (DEC-018) :
  reconstruction Docker, application sur la base locale uniquement des 5
  nouvelles migrations SQL amont (`achats_25_offre_proforma`, `bons_sortie`,
  `bons_sortie_distribution`, `demandes_plateformes_piece_identite`,
  `equipements_maintenance`), contrôle des comptes de test. Dépendances
  ajoutées en amont dans `composer.json` / `composer.lock` (PHPMailer 7.5.0,
  masterminds/html5 2.13.0). Aucun résultat consigné à ce jour ; statut
  « Réalisé » du 2026-12-14 inchangé.
  2026-12-24 — Étape 0 réalisée : 5 migrations jouées sur la base locale
  uniquement (132 tables, 18 rôles ; permissions inchangées : 60 modules,
  556 lignes) ; dépendances à jour (PHPMailer 7.5.0, masterminds/html5
  2.13.0) ; connexion des 7 comptes de test OK. Piège découvert : le volume
  Docker nommé `vendor` n'est pas repeuplé par `docker compose up --build` ;
  après tout changement de `composer.lock`, relancer `composer install` dans
  le conteneur `app`. Avertissement composer amont : « lock file is not up to
  date with composer.json ». `DEV_LOCAL.md` est à compléter sur ce piège
  (fichier hors du périmètre de la documentation du chantier : signalé). Statut
  inchangé : Réalisé.

## MTT-002 — Mesure à l'écran des écrans prioritaires

- **Objectif** : remplacer les estimations statiques par des mesures.
- **Contexte** : `audits/AUDIT_MOBILE_2026-12.md` n'a mesuré aucun écran.
- **Périmètre** : viewport simulé au navigateur automatisé, par rôle, aux
  largeurs 320, 360, 375, 390, 414, 600, 768, 820, 1024, 1280, 1440 px. Écrans :
  accueil, dashboard, point_journalier (liste et modale), reception_site,
  validation_stock_matin, operations/bobines, commandes (vue livreur et
  préparation), pdg_overview, kpi_dashboard, inventaire_bobines.
- **Priorité** : P1
- **Dépendances** : MTT-001 ; MTT-003 (captures desktop de référence avant toute modification).
- **Critères d'acceptation** : pour chaque écran, rôle et largeur, sont relevés :
  1. le débordement horizontal ;
  2. les cibles tactiles de moins de 44 px ;
  3. les champs sans nom accessible ;
  4. la présence de la navigation ;
  5. des captures rangées dans `rapports/`.
- **Risques** : confondre simulation de viewport et appareil réel ; données de
  test peu représentatives.
- **Note du 2026-12-14 — volumétrie** : la base locale est peu volumineuse
  (21 sites, 1 421 bobines, 16 points journaliers, 7 commandes, 23 équipements) ;
  certains écrans peuvent apparaître vides ou peu chargés, ce qui limite la
  représentativité des mesures (densité réelle des tableaux). À signaler dans
  le rapport de mesure (RSK-009).
- **Note du 2026-12-14 — outillage** : disponibles sur le poste : Node v26.13.1,
  npx 11.20.0, navigateurs Playwright déjà en cache (chromium-1248). La mesure
  se fera par un script hors du dépôt, sans ajouter de dépendance au projet.
- **Note du 2026-12-14 — outillage (retour de MTT-003)** : l'installation de
  Playwright est refusée par le garde-fou d'outillage (« ajout de
  dépendance ») ; le pilotage direct, par le protocole DevTools, du Chromium
  déjà en cache (chromium-1248) fonctionne, via un script Node sans dépendance
  (`capture.js`, utilisé pour MTT-003). Ce script n'existe à ce jour que dans le
  scratchpad de session, éphémère (RSK-010) : le conserver avant de lancer
  MTT-002.
- **Note du 2026-12-14 — outil réutilisable** : le script est désormais
  conservé dans le dépôt, sous `docs/mobile-tablette/outils/` (DEC-017, QA PASS
  6/6) ; il est réutilisable pour MTT-002 (mode d'emploi :
  `outils/README.md`). Il est conçu pour les captures desktop de MTT-003
  (1280 et 1440 px) : les largeurs mobile/tablette et les relevés propres à
  MTT-002 restent à mettre en place. Toujours lancer `--a-sec` d'abord et
  fixer un `CAPTURE_DOSSIER` distinct de `MTT-003_2026-12-14` pour ne pas
  écraser la référence. Écarts mineurs connus : MTT-005.
- **Complexité indicative** : moyenne.
- **Statut** : À faire (prochaine tâche depuis le 2026-12-14)
- **Tests** : la mesure est elle-même le livrable ; méthode et script décrits dans le rapport.
- **Références** : `audits/AUDIT_MOBILE_2026-12.md`, Q-006, RSK-009, RSK-010,
  `MATRICE_NON_REGRESSION.md`.
- **Historique** : 2026-12-14 — notes volumétrie et outillage ajoutées ; à réaliser après MTT-003.
  2026-12-14 — MTT-003 réalisé : MTT-002 devient la prochaine tâche ; note
  outillage (retour de MTT-003) ajoutée.
  2026-12-14 — note « outil réutilisable » ajoutée (script conservé dans
  `outils/`, DEC-017).
  2026-12-24 — **Allégé** (étape 2 de DEC-019) : mesures mobile et tablette
  limitées aux écrans terrain, pour qualifier le repli web, c'est-à-dire
  l'adaptation téléphone poussée par GayeGuy les 21 et 23/12 dans
  `upstream/main` (menu en tiroir, listes en cartes, fenêtres adaptées ;
  tablette non visée explicitement par ces commits). Les mesures portent sur
  le code `6c580ef`, après le rejeu de la référence desktop (MTT-006). Liste
  exacte des écrans terrain et largeurs retenues : non fixées dans le brief
  du 2026-12-24, à préciser au lancement. Statut inchangé : À faire.
  2026-12-25 — MTT-006 réalisé (QA PASS) : MTT-002 allégé devient la
  prochaine tâche. Points à reprendre : comportement aux largeurs mobile et
  tablette de `equipements.php` (WEB-008) et de `commandes.php` (WEB-009,
  WEB-010) ; marqueurs ajoutés par `templates/footer.php` aux tableaux
  (TRV-011). Statut inchangé : À faire.
  2026-12-25 — Confirmé allégé par le chef de projet (repli web) ; priorité
  P1 → **P3** (basse priorité vu l'échéance de l'application au 2027-01-04,
  DEC-019, DEC-022). Statut inchangé : À faire.

## MTT-003 — Matrice de non-régression desktop initiale

- **Objectif** : figer le comportement desktop avant toute modification.
- **Contexte** : aucun test automatisé (TRV-006) ; directive §20.
- **Périmètre** : créer `MATRICE_NON_REGRESSION.md` : parcours desktop de
  référence par rôle, capturés en 1280 et 1440 px.
- **Priorité** : P1
- **Dépendances** : MTT-001.
- **Critères d'acceptation** :
  1. `MATRICE_NON_REGRESSION.md` existe et liste les parcours par rôle.
  2. Chaque parcours a ses captures en 1280 et 1440 px.
  3. Les captures sont réalisées avant toute modification du code.
- **Risques** : parcours incomplets ; données locales différentes de la réalité.
- **Complexité indicative** : moyenne.
- **Statut** : Réalisé (2026-12-14, QA PASS)
- **Tests** : rejouer la matrice après chaque lot.
- **Preuves (2026-12-14)** :
  1. `MATRICE_NON_REGRESSION.md` créé : 37 parcours prioritaires (NR-001 à
     NR-037) et 7 lignes de pages de menu (NR-038 à NR-044), 7 rôles
     (`superadmin` limité à 5 parcours témoins, DEC-015).
  2. 316 captures à 1280 et 1440 px : 106 versionnées (17,8 Mio) dans
     `rapports/MTT-003_2026-12-14/`, 210 hors dépôt (DEC-014) ; manifeste
     `MANIFESTE.csv` (SHA-256, tailles, HTTP, erreurs PHP, débordement).
  3. Exécution sur le commit `6799951`, code applicatif identique à
     `upstream/main` `954feea` : captures faites avant toute modification du code.
  4. 0 erreur PHP, 0 débordement horizontal du document ; 10 requêtes POST
     bloquées par la garde ; aucune écriture métier en base.
  5. QA indépendante : VERDICT PASS, 10/10 critères (316 SHA-256 et tailles
     recalculés conformes au manifeste, aucun orphelin ; 88 + 18 chemins de la
     matrice existants ; diff `954feea..6799951` sans fichier applicatif ; logs
     de l'application depuis 17:33Z : 0 fatal/warning/notice, seuls POST =
     15 `/login.php` ; seules colonnes horodatées modifiées :
     `audit_log.created_at` (15) et `users.last_login` (7) ; gardes 1 et 2
     vérifiées dans le script ; aucun secret ; 8 captures ouvertes et conformes).
     5 écarts mineurs corrigés dans la matrice le 2026-12-14. Reviewer non lancé
     (optionnel : aucun code, SQL ni droit modifié).
  6. Anomalies préexistantes consignées : WEB-005 (cause confirmée), WEB-006 ;
     constat en marge WEB-007 (à qualifier) ; A1 = 403 cohérent avec les droits.
- **Limites** : voir `MATRICE_NON_REGRESSION.md` (simulation de viewport,
  données peu volumineuses, POST bloqués, script de capture éphémère — RSK-010).
- **Références** : directive §20, RSK-003, `MATRICE_NON_REGRESSION.md`,
  DEC-014 à DEC-016.
- **Historique** : 2026-12-14 — Réalisé, QA PASS (preuves ci-dessus).

## MTT-004 — Confronter l'audit mobile aux mesures

- **Objectif** : corriger les chiffres de l'audit mobile statique.
- **Contexte** : l'audit mobile annonce lui-même des chiffres à confirmer.
- **Périmètre** : `audits/AUDIT_MOBILE_2026-12.md` (corrections datées).
- **Priorité** : P2
- **Dépendances** : MTT-002.
- **Critères d'acceptation** :
  1. Chaque chiffre de l'audit est confirmé ou corrigé, avec renvoi au rapport de mesure.
  2. Les corrections sont datées dans un encadré en tête du fichier.
- **Risques** : aucun identifié.
- **Complexité indicative** : faible.
- **Statut** : À faire
- **Tests** : non applicable (documentaire).
- **Références** : MTT-002.

## TAB-001 — Écrans candidats au maître-détail en tablette

- **Objectif** : repérer les écrans qui gagneraient une présentation maître-détail.
- **Contexte** : usages tablette (validation, inventaires, commandes, supervision).
- **Périmètre** : largeurs 768 à 1024 px, portrait et paysage, d'après les mesures de MTT-002.
- **Priorité** : P2
- **Dépendances** : MTT-002.
- **Critères d'acceptation** :
  1. Liste des écrans candidats, avec justification par écran.
  2. Captures portrait et paysage à l'appui.
- **Risques** : proposer des modifications du comportement desktop (accord requis).
- **Complexité indicative** : faible (analyse seule).
- **Statut** : À faire
- **Tests** : non applicable (analyse).
- **Références** : directive §6 catégorie B, MTT-002.

## MTT-005 — Écarts mineurs de l'outil de capture (`outils/`)

- **Objectif** : lever les écarts LOW relevés par la QA sur l'outil de capture
  conservé dans le dépôt (DEC-017).
- **Contexte** : QA indépendante du 2026-12-14 : VERDICT PASS (6/6) ; trois
  écarts LOW acceptés par l'orchestrateur, non corrigés. Outillage du chantier :
  pas de fiche WEB ni TRV.
- **Périmètre** : `docs/mobile-tablette/outils/` (`capture.js`, `analyse.js`).
  1. `analyse.js` lancé sans argument s'arrête sur une trace d'erreur brute
     si `results.json` est absent de l'emplacement par défaut — c'est le cas
     de la référence actuelle, dont le `results.json` n'a pas été conservé dans
     le dépôt.
  2. `DEPOT_DIR` n'est pas contrôlé par la garde 0 (le script y supprime des
     `NN_*.png` ; motif étroit, risque jugé faible).
  3. Message git « fatal: not a git repository » sur la sortie d'erreur si
     `EMUCI_REPO` ne pointe pas vers un dépôt.
  4. (ajouté le 2026-12-25, retour de MTT-006) `analyse.js` : filtrer les
     requêtes vers des hôtes étrangers à l'application — au rejeu MTT-006,
     l'antivirus du poste (Kaspersky) a injecté un script dans les pages HTTP ;
     1013 POST vers un hôte Kaspersky ont été bloqués par la garde 1 (tous hors
     `localhost`), ce qui brouille le décompte des POST bloqués.
  5. (ajouté le 2026-12-25, retour de MTT-006) conservation du script de
     comparaison `compare.js` (comparaison d'images sans dépendance, Chromium /
     canvas), aujourd'hui dans le scratchpad éphémère de session : conservation
     en attente de décision du chef de projet.
- **Priorité** : P3
- **Dépendances** : aucune.
- **Critères d'acceptation** : À compléter (non définis à la création).
- **Risques** : modifier la logique de capture et rendre le rejeu non
  comparable à la référence de MTT-003.
- **Complexité indicative** : faible (estimation).
- **Statut** : À faire
- **Tests** : À compléter.
- **Références** : DEC-017, RSK-010, MTT-002, MTT-003,
  `MATRICE_NON_REGRESSION.md`, `outils/README.md`.
- **Historique** : 2026-12-14 — créé (À faire), écarts LOW de la QA de
  l'outil de capture.
  2026-12-25 — points 4 (filtrage des hôtes étrangers) et 5 (conservation de
  `compare.js`) ajoutés, retour de MTT-006. Statut inchangé : À faire.
  2026-12-25 — Point 5 : décision du chef de projet, `compare.js` conservé
  dans `outils/` (DEC-021) ; créé par le developer (paramétré, gardes,
  `--a-sec`), essai de non-régression conforme (CSV identique hormis
  `image_diff`, 174 images identiques), `outils/README.md` complété ; QA en
  cours, pas de verdict consigné. Points 1 à 4 non traités. Statut inchangé :
  À faire.

## MTT-006 — Rejeu de la matrice MTT-003 sur `upstream/main` `6c580ef`

- **Objectif** : établir une nouvelle référence desktop sur le code actuel et
  détecter d'éventuelles régressions desktop introduites en amont.
- **Contexte** : la référence MTT-003 a été capturée le 2026-12-14 sur un code
  identique à `954feea` ; la branche locale est rebasée sur `6c580ef` (39
  commits de plus, dont l'adaptation téléphone de GayeGuy des 21 et 23/12 ;
  DEC-018). Étape 1 du plan « Mesurer l'existant » (DEC-019) ; RSK-012.
- **Périmètre** : parcours de `MATRICE_NON_REGRESSION.md`, 1280 et 1440 px,
  avec `outils/capture.js` (mode d'emploi `outils/README.md` : `--a-sec`
  d'abord, `CAPTURE_DOSSIER` distinct de `MTT-003_2026-12-14` pour ne pas
  écraser la référence) ; base locale uniquement.
- **Priorité** : P1
- **Dépendances** : remise à niveau de l'environnement local (étape 0 : 5
  nouvelles migrations, comptes ; voir MTT-001).
- **Critères d'acceptation** : À compléter (non définis à la création).
  Attendus exprimés dans le brief du 2026-12-24 : nouvelle référence desktop
  sur `6c580ef` ; écarts par rapport à la référence du 2026-12-14 relevés, et
  régressions desktop venues de l'amont classées préexistantes pour le
  chantier (registre WEB).
- **Risques** : confondre écarts amont et écarts du chantier ; données locales
  peu volumineuses (RSK-009) ; écarts mineurs de l'outil (MTT-005).
- **Complexité indicative** : À compléter.
- **Statut** : Réalisé (2026-12-25, QA indépendante PASS 8/8)
- **Tests** : la capture est elle-même le livrable ; QA indépendante réalisée
  le 2026-12-25 (VERDICT PASS, 8/8).
- **Preuves (rejeu du 2026-12-24, QA du 2026-12-25)** :
  1. Exécution le 2026-12-24 de 13:23:34Z à 13:31:19Z (UTC), avec
     `outils/capture.js`, sur `6eea562` (= `upstream/main` `6c580ef` + 5
     commits de documentation), base locale uniquement ; dossier
     `MTT-006_2026-12-24`.
  2. 314 captures : 106 prioritaires versionnées (17,86 Mio) dans
     `rapports/MTT-006_2026-12-24/<rôle>/`, 208 pages de menu hors dépôt
     (`../captures/MTT-006_2026-12-24/`) ; `MANIFESTE.csv` (commit `6eea562`) ;
     `COMPARAISON.csv` (320 lignes) ; 66 images de différence prioritaires
     (11,39 Mio) et 108 de menu. **Correction du 2026-12-25 (DEC-020)** : les
     66 images de différence prioritaires, d'abord placées dans
     `rapports/MTT-006_2026-12-24/diff/`, ne sont plus versionnées ; les 174
     images de différence sont toutes hors dépôt, dans
     `../captures/MTT-006_2026-12-24/diff/` (SHA-256 vérifiés 66/66 avant
     suppression du dossier du dépôt) ; colonne `image_diff` de
     `COMPARAISON.csv` réécrite en conséquence.
  3. Comparaison sans dépendance (Chromium / canvas, tolérance 16/255 ;
     identique = 0 pixel différent ; mineure = moins de 1 % des pixels et
     Δhauteur ≤ 2 % ; importante sinon). Prioritaires : 40 identiques,
     59 mineures, 7 importantes, 4 non comparées (non exécutées dans les deux
     passes). Menu : 100 identiques, 78 mineures, 30 importantes, 2 disparues
     (`interventions.php` retiré du menu du superviseur par le commit amont
     `0e0357c`, passage à GLPI — voulu).
  4. Aucun changement de code HTTP, aucune erreur PHP, aucun débordement
     horizontal, aucune exception JS nouvelle. Différences expliquées par la
     date (24/12 contre 14/12), les données (journal de connexions) et des
     évolutions fonctionnelles amont (GLPI, bons de sortie, textes d'aide,
     tableaux « à la hauteur de l'écran »).
  5. Base locale : +13 LOGIN (7 capture + 6 curl), `sessions` +13,
     `last_login` ; aucune écriture métier (contrôle QA en lecture seule).
  6. QA indépendante (2026-12-25) : VERDICT PASS 8/8 ; référence MTT-003
     intacte (106 SHA-256 conformes) ; 10 paires recalculées pixel à
     l'identique ; cohérence classe ↔ SHA-256 sur 314/314.
  7. Constats consignés : WEB-008 (régression desktop amont sur
     `equipements.php` à 1280 px, commit `72bc228`, confirmée par la QA) ;
     WEB-009 (5 px de défilement vertical sur `commandes.php`, à qualifier) ;
     WEB-010 (visibilité des commandes du magasinier, règle métier, à
     qualifier) ; WEB-005 et WEB-006 toujours présentes ; TRV-011 complété
     (`templates/footer.php` modifie le DOM des tableaux en desktop, LOW).
     `agents.php` et `inventaire_sessions.php` : absents du menu des 6 rôles
     non admin, aucune ligne de permissions, 403 en accès direct (relevé du
     developer, non revérifié par la QA pour éviter des écritures LOGIN) —
     cohérent, pas d'anomalie.
- **Limites** : exceptions JS de la référence reconstituées depuis
  `MATRICE_NON_REGRESSION.md` (le `results.json` de MTT-003 n'a pas été
  conservé) ; script de comparaison `compare.js` resté dans le scratchpad
  éphémère (conservation en attente de décision, MTT-005) ; antivirus du poste
  injectant un script dans les pages HTTP (1013 POST vers un hôte Kaspersky
  bloqués par la garde 1, sans effet visible) : différence d'environnement à
  noter pour les rejeux ; simulation de viewport, pas d'appareil réel ;
  données peu volumineuses (RSK-009).
- **Références** : MTT-003, `MATRICE_NON_REGRESSION.md` (section « Rejeu du
  2026-12-24 (MTT-006) »), DEC-018, DEC-019, RSK-012, `outils/README.md`,
  WEB-005, WEB-006, WEB-008 à WEB-010, TRV-011.
- **Historique** : 2026-12-24 — créé (À faire).
  2026-12-24 — rejeu exécuté (13:23:34Z → 13:31:19Z).
  2026-12-25 — Réalisé, QA indépendante PASS 8/8 (preuves ci-dessus).
  Fichiers de `rapports/MTT-006_2026-12-24/` non suivis (environ 29 Mio),
  commit en attente de décision du chef de projet.
  2026-12-25 — Stockage décidé (DEC-020) : images de différence déplacées hors
  dépôt, dossier MTT-006 du dépôt ramené à environ 19 Mo ; commit local
  autorisé (sans push) ; `compare.js` conservé dans `outils/` (DEC-021, QA en
  cours). Statut inchangé : Réalisé.

## MTT-007 — Cadrage de l'application native (lecture seule) et note de décision

- **Objectif** : produire une note de décision au chef de projet pour
  l'application native demandée par le donneur d'ordre (DEC-011).
- **Contexte** : étape 3 du plan « Mesurer l'existant » (DEC-019), réorientée
  par l'orchestrateur le 2026-12-24 à la suite du choix natif. Aucune
  modification de code.
- **Périmètre** : en lecture seule : parcours terrain à couvrir ; endpoints
  existants de `api/` ; authentification (jeton) ; besoin hors ligne.
  Alimente DEC-011 (technologie), TRV-015 (API), ARCH-002, Q-009.
- **Priorité** : P1
- **Dépendances** : aucune bloquante ; placé après MTT-002 dans l'ordre
  recommandé (le repli web mesuré éclaire le cadrage).
- **Critères d'acceptation** : À compléter (non définis à la création).
  Attendu exprimé : une note de décision couvrant les quatre points du
  périmètre, remise au chef de projet.
- **Risques** : dérive vers une conception détaillée ou une refonte (RSK-008,
  RSK-013) ; choix technologique présenté comme acquis sans décision.
- **Complexité indicative** : À compléter.
- **Statut** : Réalisé (2026-12-25, note produite ; sans contrôle par un tiers)
- **Tests** : non applicable (analyse).
- **Preuves (2026-12-25)** : note de cadrage rédigée par l'architecte (statut
  de sortie READY), consignée dans `NOTE_CADRAGE_APP_NATIVE.md` : écart
  contractuel §11 ; existant de `api/` (aucune API métier) et couplage des
  actions AJAX à la session ; parcours terrain par rôle ; options backend (a)
  `/api/v1` dans le monolithe (proposée, conditionnelle), (b) BFF, (c) actions
  AJAX (POC jetable) ; authentification par jetons ; hors ligne (V1 proposée :
  niveau 1 + brouillon local) ; grille technologique ; ébauche d'endpoints ;
  migrations supposées ; plan en 7 étapes ; risques R1 à R10 ; questions
  restantes. Les quatre points du périmètre sont couverts.
- **Suites** : décisions du chef de projet du même jour (DEC-011 Flutter,
  DEC-022 à DEC-026) ; tâches de l'application MTT-008 à MTT-016 ; Q-009
  partiellement répondue, Q-010 et Q-011 créées ; RSK-014 à RSK-016 créés.
- **Références** : DEC-011, DEC-012, DEC-019, TRV-015, ARCH-002, Q-001,
  Q-005, Q-006, Q-009, RSK-013, `audits/AUDIT_MOBILE_2026-12.md`,
  `NOTE_CADRAGE_APP_NATIVE.md`.
- **Historique** : 2026-12-24 — créé (À faire).
  2026-12-25 — Réalisé avant MTT-002 (ordre inversé par la bascule vers
  l'application native) : note produite (preuves ci-dessus).

## MTT-008 — Application Flutter : SDK, squelette du dépôt `emuci-mobile`, architecture

- **Objectif** : disposer d'un projet Flutter initialisé et d'une architecture
  d'application documentée.
- **Contexte** : DEC-011 (Flutter), DEC-024 (Android d'abord), DEC-025 (dépôt
  séparé `emuci-mobile`, à côté du dépôt ERP). Aucun SDK Android sur le poste
  à la date du choix (RSK-016).
- **Périmètre** : installation du SDK Flutter dans le profil utilisateur du
  poste ; squelette du projet dans `emuci-mobile` ; architecture de
  l'application (organisation du code, couche d'accès aux données — MTT-011).
- **Priorité** : À fixer (échéance V1 : 2027-01-04)
- **Dépendances** : DEC-011, DEC-025.
- **Critères d'acceptation** : À compléter.
- **Risques** : RSK-016 (chaîne Android absente).
- **Complexité indicative** : À compléter.
- **Statut** : En cours (travaux lancés le 2026-12-25 ; installation du SDK
  Flutter en cours)
- **Tests** : À compléter.
- **Références** : DEC-011, DEC-024, DEC-025, `NOTE_CADRAGE_APP_NATIVE.md`.
- **Historique** : 2026-12-25 — créé (En cours).

## MTT-009 — Spécification UX des écrans V1

- **Objectif** : spécifier les écrans de la V1 pour les trois rôles retenus.
- **Contexte** : DEC-023 (coordinateur de site, livreur, magasinier) ;
  parcours terrain de la note de cadrage (§ 3).
- **Périmètre** : écrans du coordinateur (point journalier, réception et
  litige, corrections, consultation) et du livreur / magasinier (préparer,
  scanner, expédier, livrer) ; téléphone et tablette Android.
- **Priorité** : À fixer (échéance V1 : 2027-01-04)
- **Dépendances** : MTT-007, DEC-023.
- **Critères d'acceptation** : À compléter.
- **Risques** : écart entre les écrans et les règles métier du web
  (règles de stock dans les pages, note de cadrage § 2).
- **Complexité indicative** : À compléter.
- **Statut** : En cours (lancée le 2026-12-25)
- **Tests** : non applicable (spécification).
- **Références** : DEC-023, `NOTE_CADRAGE_APP_NATIVE.md`.
- **Historique** : 2026-12-25 — créé (En cours).

## MTT-010 — Thème et composants de base de l'application

- **Objectif** : thème et composants communs de l'application Flutter.
- **Contexte** : DEC-011 ; charte de l'ERP (variables de couleur de
  `templates/header.php`) : À vérifier comme référence.
- **Périmètre** : À compléter.
- **Priorité** : À fixer (échéance V1 : 2027-01-04)
- **Dépendances** : MTT-008, MTT-009.
- **Critères d'acceptation** : À compléter.
- **Risques** : À compléter.
- **Complexité indicative** : À compléter.
- **Statut** : À faire
- **Tests** : À compléter.
- **Références** : DEC-011.
- **Historique** : 2026-12-25 — créé (À faire).

## MTT-011 — Couche d'accès aux données conforme au futur `/api/v1`

- **Objectif** : permettre aux écrans de fonctionner sur données simulées,
  puis de passer à l'API réelle sans les réécrire.
- **Contexte** : DEC-026 ; ébauche du contrat `/api/v1` (note de cadrage § 8 :
  auth, `me`, stock du site, points, réceptions, corrections, notifications ;
  erreurs `{error:{code,message}}`) ; endpoints des commandes à ajouter pour
  le livreur et le magasinier (DEC-023).
- **Périmètre** : couche d'accès, jeu de données simulées, authentification
  simulée (schéma cible : jeton d'accès court + rafraîchissement, `Bearer`).
- **Priorité** : À fixer (échéance V1 : 2027-01-04)
- **Dépendances** : MTT-008 ; branchement réel : TRV-015.
- **Critères d'acceptation** : À compléter.
- **Risques** : contrat figé trop tôt (ARCH-002) ; RSK-015.
- **Complexité indicative** : À compléter.
- **Statut** : À faire
- **Tests** : À compléter.
- **Références** : DEC-026, TRV-015, ARCH-002, `NOTE_CADRAGE_APP_NATIVE.md`.
- **Historique** : 2026-12-25 — créé (À faire).

## MTT-012 — Écrans du coordinateur de site

- **Objectif** : écrans V1 du coordinateur de site.
- **Contexte** : DEC-023 ; parcours : point journalier, réception et litige,
  corrections, consultation.
- **Périmètre** : À préciser par MTT-009.
- **Priorité** : À fixer (échéance V1 : 2027-01-04)
- **Dépendances** : MTT-009, MTT-010, MTT-011.
- **Critères d'acceptation** : À compléter.
- **Risques** : aucun calcul de stock côté client ; double déduction (note de
  cadrage § 6).
- **Complexité indicative** : À compléter.
- **Statut** : À faire
- **Tests** : À compléter.
- **Références** : DEC-023, DEC-026.
- **Historique** : 2026-12-25 — créé (À faire).

## MTT-013 — Écrans du livreur et du magasinier

- **Objectif** : écrans V1 du livreur et du magasinier.
- **Contexte** : DEC-023 ; parcours : préparation, expédition, livraison.
- **Périmètre** : À préciser par MTT-009. Point d'attention : WEB-010
  (visibilité des commandes du magasinier, règle métier à qualifier).
- **Priorité** : À fixer (échéance V1 : 2027-01-04)
- **Dépendances** : MTT-009, MTT-010, MTT-011.
- **Critères d'acceptation** : À compléter.
- **Risques** : À compléter.
- **Complexité indicative** : À compléter.
- **Statut** : À faire
- **Tests** : À compléter.
- **Références** : DEC-023, WEB-010.
- **Historique** : 2026-12-25 — créé (À faire).

## MTT-014 — Scan

- **Objectif** : scan dans l'application (préparation, livraison ; bobines).
- **Contexte** : DEC-023 ; `scan_bobine` renvoie déjà du JSON côté ERP (note
  de cadrage § 2).
- **Périmètre** : À compléter (type de code, appareil photo ou douchette : À
  vérifier).
- **Priorité** : À fixer (échéance V1 : 2027-01-04)
- **Dépendances** : MTT-013.
- **Critères d'acceptation** : À compléter.
- **Risques** : ajout d'une dépendance Flutter de scan (dépendance : accord
  selon les règles du chantier).
- **Complexité indicative** : À compléter.
- **Statut** : À faire
- **Tests** : essai sur appareil réel nécessaire (à distinguer d'une
  simulation).
- **Références** : DEC-023, `NOTE_CADRAGE_APP_NATIVE.md`.
- **Historique** : 2026-12-25 — créé (À faire).

## MTT-015 — Hors ligne niveau 1 et brouillon local

- **Objectif** : hors ligne de niveau 1 avec brouillon local, selon la
  proposition de la note de cadrage (§ 6).
- **Contexte** : besoin hors ligne non confirmé par le donneur d'ordre
  (Q-009, point 3).
- **Périmètre** : À compléter ; exigences de la note : idempotence, validation
  serveur, aucun calcul de stock côté client.
- **Priorité** : À fixer (échéance V1 : 2027-01-04)
- **Dépendances** : MTT-011, MTT-012 ; Q-009.
- **Critères d'acceptation** : À compléter.
- **Risques** : double déduction / double réception (R3 de la note) ;
  idempotence côté serveur dépendante de TRV-015 (table `api_idempotence`
  supposée).
- **Complexité indicative** : À compléter.
- **Statut** : À faire
- **Tests** : À compléter.
- **Références** : Q-009, TRV-015, `NOTE_CADRAGE_APP_NATIVE.md`.
- **Historique** : 2026-12-25 — créé (À faire).

## MTT-016 — Production de l'APK Android

- **Objectif** : produire un APK installable pour la démonstration V1.
- **Contexte** : DEC-024 (Android d'abord) ; aucun SDK Android sur le poste à
  la date du choix (RSK-016) ; distribution non décidée (Q-009, point 4).
- **Périmètre** : À compléter.
- **Priorité** : À fixer (échéance V1 : 2027-01-04)
- **Dépendances** : MTT-008 ; RSK-016.
- **Critères d'acceptation** : À compléter.
- **Risques** : RSK-016.
- **Complexité indicative** : À compléter.
- **Statut** : À faire
- **Tests** : installation sur appareil Android réel : À compléter.
- **Références** : DEC-024, RSK-016, Q-009.
- **Historique** : 2026-12-25 — créé (À faire).
