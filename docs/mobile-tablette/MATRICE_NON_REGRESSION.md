# Matrice de non-régression desktop

Matrice exigée par la directive (§20). Elle fige le comportement desktop de
référence avant toute modification du chantier mobile & tablette (MTT-003), et
doit être rejouée après chaque lot.

> **Statut du document** : référence établie par le developer le 2026-12-14 ;
> **QA PASS le 2026-12-14** (QA indépendante, 10/10 critères réussis : intégrité
> des 316 captures contre le manifeste, chemins de preuve, absence de fichier
> applicatif modifié, journaux de l'application, absence d'écriture métier,
> gardes, absence de secret, contrôle visuel de 8 captures). Les 5 écarts
> mineurs relevés par la QA sont corrigés dans ce document (2026-12-14).
>
> **Mise à jour du 2026-12-25** : matrice rejouée le 2026-12-24 sur `6eea562`
> (MTT-006, QA indépendante PASS 8/8 le 2026-12-25). **Référence desktop
> courante pour les futurs lots : MTT-006** (voir la section « Rejeu du
> 2026-12-24 (MTT-006) » en fin de document). Les tableaux ci-dessous restent
> ceux de la référence MTT-003, état avant les commits amont du 15 au 23/12.

## En-tête

| Élément | Valeur |
|---|---|
| Lot | MTT-003 — Matrice de non-régression desktop initiale |
| Date d'exécution | 2026-12-14, de 17:47:22Z à 17:54:54Z (UTC) |
| Commit de référence | `6799951` (branche `docs/mobile-tablette`) ; code applicatif identique à `upstream/main` `954feea` — seuls `docs/`, `.claude/`, `CLAUDE.md` et `.gitignore` diffèrent |
| Environnement | application Docker locale `http://localhost:8080`, base locale (128 tables) ; ni Neon ni production |
| Outil | script Node sans dépendance pilotant Chromium 156.0.8078.4 (`chromium-1248`, cache Playwright) par le protocole DevTools ; **Playwright non utilisé** |
| Largeurs | 1280×800 et 1440×900, `deviceScaleFactor` 1, capture pleine page ; modales : pleine page + viewport (suffixe `_vp`) ; animations coupées |
| Captures versionnées | `docs/mobile-tablette/rapports/MTT-003_2026-12-14/<rôle>/` — 106 PNG, 17,8 Mio (parcours prioritaires) |
| Captures hors dépôt | `../captures/MTT-003_2026-12-14/<rôle>/` (dossier frère du dépôt, sur le poste de travail local) — 210 PNG (pages de menu) ; DEC-014 |
| Manifeste | `docs/mobile-tablette/rapports/MTT-003_2026-12-14/MANIFESTE.csv` (353 lignes de données + en-tête : 316 captures + 37 lignes `non_execute`) : rôle, type, URL, état, interaction, largeur, fichier, emplacement, SHA-256, octets, code HTTP, erreurs PHP, débordement horizontal, horodatage, commit |
| Bilan global | 316 captures ; 0 erreur PHP ; 0 débordement horizontal du document |

### Sûreté de l'exécution

- **Garde 1** : toute requête non-GET est annulée, sauf le POST de connexion.
- **Garde 2** : liens exclus — `logout`, fichiers `.php` à la racine hors
  `index.php` et `login.php`, `/api/*`, paramètres `export`, `action`,
  `delete`…, et 5 scripts de génération de fichier
  (`point_journalier_export.php`, `point_pdf.php`, `point_periode_pdf.php`,
  `fichier.php`, `inventaire_detail_export.php`).
- Aucun clic de soumission.
- `pages/inventaire_export.php` (pages de menu du superviseur et du
  gestionnaire stock bobines) n'est qu'un formulaire sans paramètre `export=` :
  le téléchargement n'a lieu qu'avec `?export=` ; sa capture n'a donc déclenché
  aucun export (vérifié par la QA le 2026-12-14).
- Compteurs de la base avant/après : aucune écriture métier. Seules évolutions :
  `audit_log` +15 (LOGIN), `sessions` +15, `users.last_login` (7 comptes) — dues
  aux connexions.
- Intervalle couvert par ces compteurs : 17:33Z → 17:55Z. Il comprend une
  première exécution, remplacée (terminée à 17:47:11Z), une connexion d'essai
  (17:35:59Z) et l'exécution retenue (17:47:22Z → 17:54:54Z). Les 15 LOGIN se
  répartissent en 7 + 7 + 1. L'absence d'écriture métier est vérifiée sur
  l'ensemble de l'intervalle : la requête de la QA sur toutes les colonnes
  horodatées ne trouve que `audit_log.created_at` (15) et `users.last_login` (7).
- 10 requêtes POST bloquées par la garde 1 : 6 sur `point_journalier.php` et 2
  sur `reception_site.php` (coordinateur de site), 2 sur `operations/bobines.php`
  (gestionnaire stock bobines).

### Périmètre des rôles

7 rôles : `coordinateur_site`, `superviseur_operation`,
`gestionnaire_stock_bobines`, `livreur`, `magasinier_entrepot`, `lecteur`,
`superadmin`. Le `superadmin` est limité à 5 parcours témoins (DEC-015).

## Procédure de rejeu

1. Se placer sur le commit à comparer (après un lot) ; pour reproduire la
   référence elle-même : `git checkout 6799951`.
2. Démarrer l'application Docker locale sur `http://localhost:8080` avec **la
   même base locale** (même jeu de données, même état de validation des stocks).
   Les écrans dépendent de la date du jour et de l'état des données (voir Limites).
3. Relancer le script de capture avec les mêmes comptes de test locaux, les
   mêmes largeurs, les mêmes gardes et la même liste de parcours, **dans le
   même ordre de parcours** : le relevé de menu navigue sur
   `accueil.php?set_groupe=…`, qui change le groupe de menu en session ; la
   barre latérale capturée dépend donc de l'ordre de parcours. Ces navigations
   ne figurent pas dans le manifeste.
   **Outil (mis à jour le 2026-12-14, DEC-017)** : le script de capture est
   conservé dans le dépôt, sous `docs/mobile-tablette/outils/` (`capture.js`,
   `analyse.js`) ; prérequis, variables, gardes et commandes sont décrits dans
   `docs/mobile-tablette/outils/README.md`, qui fait foi. En résumé, depuis la
   racine du dépôt :
   - lancer d'abord `node docs/mobile-tablette/outils/capture.js --a-sec`
     (contrôle de la configuration et des gardes, sans navigateur ni écriture) ;
   - puis `node docs/mobile-tablette/outils/capture.js`, **en fixant un
     `CAPTURE_DOSSIER` différent** de `MTT-003_2026-12-14` (ex.
     `MTT-xxx_AAAA-MM-JJ`) : avec les valeurs par défaut, le rejeu réécrit les
     PNG de référence et `MANIFESTE.csv`.
   Logique de capture (gardes 1 et 2, parcours, largeurs, nommage, manifeste)
   inchangée par rapport à l'exécution de référence (QA PASS du 2026-12-14) ;
   seule différence voulue : la colonne `commit` du manifeste suit désormais
   `HEAD` (forçable par la variable `COMMIT`). Le dossier `outils/` n'existe pas
   dans le commit `6799951` : pour un rejeu sur ce commit, le script doit être
   pris depuis une version de la branche qui le contient.
4. Contrôler l'intégrité des captures de référence en recalculant leur SHA-256
   et en le comparant à la colonne `sha256` du manifeste.
5. Comparer chaque nouvelle capture à la capture de référence de même nom
   (même rôle, même parcours, même largeur) ; consigner toute différence dans la
   colonne Résultat avec sa classification (préexistante / nouvellement
   introduite / amélioration facultative / évolution demandée).

## Matrice

Chemins de preuve relatifs à `docs/mobile-tablette/rapports/MTT-003_2026-12-14/`.
Pour chaque ligne exécutée : HTTP, erreurs PHP et débordement horizontal sont
relevés dans le manifeste (sauf mention, HTTP 200, aucune erreur PHP, pas de
débordement). Test mobile et Test tablette relèvent de MTT-002.

### Parcours prioritaires (captures versionnées)

| ID | Module | Fonctionnalité | Profil | Parcours | Comportement initial | Comportement attendu | Test desktop | Test mobile | Test tablette | Résultat | Preuve | Anomalie éventuelle |
|---|---|---|---|---|---|---|---|---|---|---|---|---|
| NR-001 | Accueil | Page d'accueil | coordinateur_site | 01 — `/pages/accueil.php` | Page affichée, HTTP 200 | Identique à la référence | 1280 et 1440, 2026-12-14 | à faire (MTT-002) | à faire (MTT-002) | Référence établie | `coordinateur_site/01_accueil_1280.png`, `coordinateur_site/01_accueil_1440.png` | Aucune relevée |
| NR-002 | Opérations | Point journalier — liste | coordinateur_site | 02 — `/pages/operations/point_journalier.php` | Liste affichée, HTTP 200 | Identique à la référence | 1280 et 1440, 2026-12-14 | à faire (MTT-002) | à faire (MTT-002) | Référence établie | `coordinateur_site/02_point_journalier_liste_1280.png`, `coordinateur_site/02_point_journalier_liste_1440.png` | Aucune relevée |
| NR-003 | Opérations | Point journalier — modale « Nouveau point » | coordinateur_site | 03 — clic `openPointForm()` | Bouton absent : saisie bloquée (stock du 01/06/2026 non validé par le GSB dans les données locales) | Modale ouverte quand la saisie est autorisée | non exécuté (bouton absent, état des données locales) | à faire (MTT-002) | à faire (MTT-002) | Non exécuté (sélecteur absent) | aucune capture (manifeste : `non_execute`) | Aucune (état des données, pas une anomalie constatée) |
| NR-004 | Opérations | Point journalier — modale « Journée sans production » | coordinateur_site | 04 — clic `openPointFormSansProd()` | Modale ouverte, état dégradé : exception JS « TypeError: Cannot read properties of undefined (reading 'gonflable') » ; le POST de chargement est bloqué par la garde 1 | Modale complète, sans exception | 1280 et 1440 (pleine page + viewport), 2026-12-14 | à faire (MTT-002) | à faire (MTT-002) | Référence établie, état dégradé (limite de méthode) | `coordinateur_site/04_point_journalier_modale_sans_prod_1280.png`, `coordinateur_site/04_point_journalier_modale_sans_prod_1280_vp.png`, `coordinateur_site/04_point_journalier_modale_sans_prod_1440.png`, `coordinateur_site/04_point_journalier_modale_sans_prod_1440_vp.png` | Aucune imputée à l'application (POST bloqué par la méthode) |
| NR-005 | Réceptions | Réceptions de commandes — liste | coordinateur_site | 05 — `/pages/reception_site.php` | Liste affichée ; tableau coupé à droite (colonne Actions, bouton « Litige » rogné) aux deux largeurs | Identique à la référence (aucune aggravation) | 1280 et 1440, 2026-12-14 | à faire (MTT-002) | à faire (MTT-002) | Référence établie | `coordinateur_site/05_reception_site_liste_1280.png`, `coordinateur_site/05_reception_site_liste_1440.png` | A3 — préexistante (WEB-006) |
| NR-006 | Réceptions | Réceptions de commandes — détail | coordinateur_site | 05 — clic `openDetail(…)` | Modale « Détail réception » restée sur « Chargement… » (« TypeError: Failed to fetch ») : POST de chargement bloqué par la garde 1 | Détail chargé | 1280 et 1440 (pleine page + viewport), 2026-12-14 | à faire (MTT-002) | à faire (MTT-002) | Référence établie, état dégradé (limite de méthode) | `coordinateur_site/05_reception_site_detail_1280.png`, `coordinateur_site/05_reception_site_detail_1280_vp.png`, `coordinateur_site/05_reception_site_detail_1440.png`, `coordinateur_site/05_reception_site_detail_1440_vp.png` | Aucune imputée à l'application (POST bloqué par la méthode) |
| NR-007 | Stock bobines | Validation stock jour | coordinateur_site | 06 — `/pages/validation_stock_matin.php` | Page affichée, HTTP 200 | Identique à la référence | 1280 et 1440, 2026-12-14 | à faire (MTT-002) | à faire (MTT-002) | Référence établie | `coordinateur_site/06_validation_stock_matin_1280.png`, `coordinateur_site/06_validation_stock_matin_1440.png` | Aucune relevée |
| NR-008 | Stock bobines | Mes bobines | coordinateur_site | 07 — `/pages/operations/bobines.php` (`/pages/bobines.php` renvoie 404 ; la page réelle est sous `operations/`) | Page affichée, HTTP 200 | Identique à la référence | 1280 et 1440, 2026-12-14 | à faire (MTT-002) | à faire (MTT-002) | Référence établie | `coordinateur_site/07_bobines_1280.png`, `coordinateur_site/07_bobines_1440.png` | Aucune relevée |
| NR-009 | Stock bobines | Validation stock jour — onglet « En cours » | superviseur_operation | 01 — clic `#tab-btn-encours` | Onglet affiché, HTTP 200 | Identique à la référence | 1280 et 1440, 2026-12-14 | à faire (MTT-002) | à faire (MTT-002) | Référence établie | `superviseur_operation/01_validation_stock_matin_encours_1280.png`, `superviseur_operation/01_validation_stock_matin_encours_1440.png` | Aucune relevée |
| NR-010 | Stock bobines | Validation stock jour — onglet « Historique » | superviseur_operation | 02 — clic `#tab-btn-historique` | Onglet affiché, HTTP 200 | Identique à la référence | 1280 et 1440, 2026-12-14 | à faire (MTT-002) | à faire (MTT-002) | Référence établie | `superviseur_operation/02_validation_stock_matin_historique_1280.png`, `superviseur_operation/02_validation_stock_matin_historique_1440.png` | Aucune relevée |
| NR-011 | Opérations | Point journalier | superviseur_operation | 03 — `/pages/operations/point_journalier.php` | Page affichée, HTTP 200 | Identique à la référence | 1280 et 1440, 2026-12-14 | à faire (MTT-002) | à faire (MTT-002) | Référence établie | `superviseur_operation/03_point_journalier_1280.png`, `superviseur_operation/03_point_journalier_1440.png` | Aucune relevée |
| NR-012 | Rapports | Résumé superviseur — vue journalière | superviseur_operation | 04 — `/pages/resume_superviseur.php?vue=journalier` | Page affichée, HTTP 200 | Identique à la référence | 1280 et 1440, 2026-12-14 | à faire (MTT-002) | à faire (MTT-002) | Référence établie | `superviseur_operation/04_resume_superviseur_journalier_1280.png`, `superviseur_operation/04_resume_superviseur_journalier_1440.png` | Aucune relevée |
| NR-013 | Rapports | Résumé superviseur — vue mensuelle | superviseur_operation | 05 — `/pages/resume_superviseur.php?vue=mensuel` | Page affichée, HTTP 200 | Identique à la référence | 1280 et 1440, 2026-12-14 | à faire (MTT-002) | à faire (MTT-002) | Référence établie | `superviseur_operation/05_resume_superviseur_mensuel_1280.png`, `superviseur_operation/05_resume_superviseur_mensuel_1440.png` | Aucune relevée |
| NR-014 | Accueil | Accueil et tableau de bord | superviseur_operation | 06 — `/pages/accueil.php` puis `/pages/dashboard.php` | Pages affichées, HTTP 200 | Identique à la référence | 1280 et 1440, 2026-12-14 | à faire (MTT-002) | à faire (MTT-002) | Référence établie | `superviseur_operation/06_accueil_1280.png`, `superviseur_operation/06_accueil_1440.png`, `superviseur_operation/06_dashboard_1280.png`, `superviseur_operation/06_dashboard_1440.png` | Aucune relevée |
| NR-015 | Stock bobines | Gestion des bobines — onglet liste (actif par défaut) | gestionnaire_stock_bobines | 01 — `/pages/operations/bobines.php` (`/pages/bobines.php` renvoie 404) | Page affichée, HTTP 200 | Identique à la référence | 1280 et 1440, 2026-12-14 | à faire (MTT-002) | à faire (MTT-002) | Référence établie | `gestionnaire_stock_bobines/01_bobines_1280.png`, `gestionnaire_stock_bobines/01_bobines_1440.png` | Aucune relevée |
| NR-016 | Stock bobines | Gestion des bobines — 9 autres onglets (en cours, en stock, retirée, perdue, absente, écarts, nouvelle, import, demandes) | gestionnaire_stock_bobines | 02 — clics `showTab(…)` | Onglets affichés ; onglet « Écarts » en état dégradé (« TypeError: Failed to fetch ») : POST de chargement bloqué par la garde 1 | Identique à la référence ; onglet Écarts chargé | 1280 et 1440, 2026-12-14 | à faire (MTT-002) | à faire (MTT-002) | Référence établie ; onglet Écarts en état dégradé (limite de méthode) | `gestionnaire_stock_bobines/02_bobines_onglet_{en_cours,en_stock,retiree,perdue,absente,ecarts,nouvelle,import,demandes}_{1280,1440}.png` (18 fichiers, détail dans le manifeste) | Aucune imputée à l'application (POST bloqué par la méthode) |
| NR-017 | Stock bobines | Commandes bobines | gestionnaire_stock_bobines | 03 — `/pages/commandes_bobines.php` | Page affichée, HTTP 200 | Identique à la référence | 1280 et 1440, 2026-12-14 | à faire (MTT-002) | à faire (MTT-002) | Référence établie | `gestionnaire_stock_bobines/03_commandes_bobines_1280.png`, `gestionnaire_stock_bobines/03_commandes_bobines_1440.png` | Aucune relevée |
| NR-018 | Stock bobines | Vue stock par site | gestionnaire_stock_bobines | 04 — `/pages/stock_bobines_vue.php` | Page affichée, HTTP 200 | Identique à la référence | 1280 et 1440, 2026-12-14 | à faire (MTT-002) | à faire (MTT-002) | Référence établie | `gestionnaire_stock_bobines/04_stock_bobines_vue_1280.png`, `gestionnaire_stock_bobines/04_stock_bobines_vue_1440.png` | Aucune relevée |
| NR-019 | Inventaire | Inventaire bobines | gestionnaire_stock_bobines | 05 — `/pages/inventaire_bobines.php` | Page affichée, HTTP 200 | Identique à la référence | 1280 et 1440, 2026-12-14 | à faire (MTT-002) | à faire (MTT-002) | Référence établie | `gestionnaire_stock_bobines/05_inventaire_bobines_1280.png`, `gestionnaire_stock_bobines/05_inventaire_bobines_1440.png` | Aucune relevée |
| NR-020 | Rapports | Rapports & exports GSB (affichage seul, aucun export déclenché) | gestionnaire_stock_bobines | 06 — `/pages/rapports_gsb.php` | Page affichée, HTTP 200 | Identique à la référence | 1280 et 1440, 2026-12-14 | à faire (MTT-002) | à faire (MTT-002) | Référence établie | `gestionnaire_stock_bobines/06_rapports_gsb_1280.png`, `gestionnaire_stock_bobines/06_rapports_gsb_1440.png` | Aucune relevée |
| NR-021 | Stock bobines | Validation stock jour — onglets « En cours » et « Historique » | gestionnaire_stock_bobines | 07 — clics `#tab-btn-encours`, `#tab-btn-historique` | Onglets affichés, HTTP 200 | Identique à la référence | 1280 et 1440, 2026-12-14 | à faire (MTT-002) | à faire (MTT-002) | Référence établie | `gestionnaire_stock_bobines/07_validation_stock_matin_encours_1280.png`, `gestionnaire_stock_bobines/07_validation_stock_matin_encours_1440.png`, `gestionnaire_stock_bobines/07_validation_stock_matin_historique_1280.png`, `gestionnaire_stock_bobines/07_validation_stock_matin_historique_1440.png` | Aucune relevée |
| NR-022 | Commandes | Commandes (vue livreur) | livreur | 01 — `/pages/commandes.php` | Page affichée, HTTP 200 | Identique à la référence | 1280 et 1440, 2026-12-14 | à faire (MTT-002) | à faire (MTT-002) | Référence établie | `livreur/01_commandes_1280.png`, `livreur/01_commandes_1440.png` | Aucune relevée |
| NR-023 | Accueil | Page d'accueil | livreur | 02 — `/pages/accueil.php` | Page affichée, HTTP 200 | Identique à la référence | 1280 et 1440, 2026-12-14 | à faire (MTT-002) | à faire (MTT-002) | Référence établie | `livreur/02_accueil_1280.png`, `livreur/02_accueil_1440.png` | Aucune relevée |
| NR-024 | Commandes | Commandes (préparation) | magasinier_entrepot | 01 — `/pages/commandes.php` | Page affichée, HTTP 200 | Identique à la référence | 1280 et 1440, 2026-12-14 | à faire (MTT-002) | à faire (MTT-002) | Référence établie | `magasinier_entrepot/01_commandes_1280.png`, `magasinier_entrepot/01_commandes_1440.png` | Aucune relevée |
| NR-025 | Stock bobines | Commandes bobines | magasinier_entrepot | 02 — `/pages/commandes_bobines.php` (page absente du menu du rôle) | HTTP 403 « Accès refusé » | 403 (cohérent avec les droits du rôle, QA 2026-12-14) | 1280 et 1440, 2026-12-14 | à faire (MTT-002) | à faire (MTT-002) | Référence établie (403) | `magasinier_entrepot/02_commandes_bobines_1280.png`, `magasinier_entrepot/02_commandes_bobines_1440.png` | A1 — 403 cohérent avec les droits (QA), pas une anomalie |
| NR-026 | Stock | Articles | magasinier_entrepot | 03 — `/pages/articles.php` (page absente du menu du rôle) | HTTP 403 « Accès refusé » | 403 (cohérent avec les droits du rôle, QA 2026-12-14 : `articles.php` exige `consommables`/`can_read`) | 1280 et 1440, 2026-12-14 | à faire (MTT-002) | à faire (MTT-002) | Référence établie (403) | `magasinier_entrepot/03_articles_sans_onglet_1280.png`, `magasinier_entrepot/03_articles_sans_onglet_1440.png` | A1 — 403 cohérent avec les droits (QA), pas une anomalie |
| NR-027 | Accueil | Page d'accueil | magasinier_entrepot | 04 — `/pages/accueil.php` | Page affichée, HTTP 200 | Identique à la référence | 1280 et 1440, 2026-12-14 | à faire (MTT-002) | à faire (MTT-002) | Référence établie | `magasinier_entrepot/04_accueil_1280.png`, `magasinier_entrepot/04_accueil_1440.png` | Aucune relevée |
| NR-028 | Supervision | Vue exécutive (PDG) | lecteur | 01 — `/pages/pdg_overview.php` | Page affichée, HTTP 200 | Identique à la référence | 1280 et 1440, 2026-12-14 | à faire (MTT-002) | à faire (MTT-002) | Référence établie | `lecteur/01_pdg_overview_1280.png`, `lecteur/01_pdg_overview_1440.png` | Aucune relevée |
| NR-029 | Supervision | Vue exécutive — modale « Films utilisés par type de bobine » | lecteur | 02 — clic `openFilmsModal(…)` | Modale ouverte, HTTP 200 | Identique à la référence | 1280 et 1440 (pleine page + viewport), 2026-12-14 | à faire (MTT-002) | à faire (MTT-002) | Référence établie | `lecteur/02_pdg_overview_modale_films_1280.png`, `lecteur/02_pdg_overview_modale_films_1280_vp.png`, `lecteur/02_pdg_overview_modale_films_1440.png`, `lecteur/02_pdg_overview_modale_films_1440_vp.png` | Aucune relevée |
| NR-030 | Supervision | Vue exécutive — modale « Stock PMMA par type » | lecteur | 03 — clic `openPmmaModal(…)` | Modale ouverte, HTTP 200 | Identique à la référence | 1280 et 1440 (pleine page + viewport), 2026-12-14 | à faire (MTT-002) | à faire (MTT-002) | Référence établie | `lecteur/03_pdg_overview_modale_pmma_1280.png`, `lecteur/03_pdg_overview_modale_pmma_1280_vp.png`, `lecteur/03_pdg_overview_modale_pmma_1440.png`, `lecteur/03_pdg_overview_modale_pmma_1440_vp.png` | Aucune relevée |
| NR-031 | Supervision | Dashboard KPI | lecteur | 04 — `/pages/kpi_dashboard.php` | Page affichée, HTTP 200 | Identique à la référence | 1280 et 1440, 2026-12-14 | à faire (MTT-002) | à faire (MTT-002) | Référence établie | `lecteur/04_kpi_dashboard_1280.png`, `lecteur/04_kpi_dashboard_1440.png` | Aucune relevée |
| NR-032 | Accueil | Accueil et tableau de bord | lecteur | 05 — `/pages/accueil.php` puis `/pages/dashboard.php` | Pages affichées, HTTP 200 | Identique à la référence | 1280 et 1440, 2026-12-14 | à faire (MTT-002) | à faire (MTT-002) | Référence établie | `lecteur/05_accueil_1280.png`, `lecteur/05_accueil_1440.png`, `lecteur/05_dashboard_1280.png`, `lecteur/05_dashboard_1440.png` | Aucune relevée |
| NR-033 | Accueil | Accueil et tableau de bord (témoin) | superadmin | 01 — `/pages/accueil.php` puis `/pages/dashboard.php` | Pages affichées, HTTP 200 | Identique à la référence | 1280 et 1440, 2026-12-14 | à faire (MTT-002) | à faire (MTT-002) | Référence établie | `superadmin/01_accueil_1280.png`, `superadmin/01_accueil_1440.png`, `superadmin/01_dashboard_1280.png`, `superadmin/01_dashboard_1440.png` | Aucune relevée |
| NR-034 | Administration | Gestion des utilisateurs (témoin) | superadmin | 02 — `/pages/admin/users.php` | Page affichée, HTTP 200 | Identique à la référence | 1280 et 1440, 2026-12-14 | à faire (MTT-002) | à faire (MTT-002) | Référence établie | `superadmin/02_users_1280.png`, `superadmin/02_users_1440.png` | Aucune relevée |
| NR-035 | Administration | Modale « Nouvel utilisateur » (ouverte, non soumise) (témoin) | superadmin | 03 — clic `openMU(…)` | Modale ouverte, HTTP 200 | Identique à la référence | 1280 et 1440 (pleine page + viewport), 2026-12-14 | à faire (MTT-002) | à faire (MTT-002) | Référence établie | `superadmin/03_users_modale_utilisateur_1280.png`, `superadmin/03_users_modale_utilisateur_1280_vp.png`, `superadmin/03_users_modale_utilisateur_1440.png`, `superadmin/03_users_modale_utilisateur_1440_vp.png` | Aucune relevée |
| NR-036 | Administration | Permissions & rôles (témoin) | superadmin | 04 — `/pages/admin/permissions.php` | Page affichée, HTTP 200 | Identique à la référence | 1280 et 1440, 2026-12-14 | à faire (MTT-002) | à faire (MTT-002) | Référence établie | `superadmin/04_permissions_1280.png`, `superadmin/04_permissions_1440.png` | Aucune relevée |
| NR-037 | Administration | Journal d'audit (témoin) | superadmin | 05 — `/pages/admin/audit.php` | Page affichée, HTTP 200 | Identique à la référence | 1280 et 1440, 2026-12-14 | à faire (MTT-002) | à faire (MTT-002) | Référence établie | `superadmin/05_audit_1280.png`, `superadmin/05_audit_1440.png` | Aucune relevée |

### Pages de menu (captures hors dépôt)

Une ligne par rôle. Liste des pages, codes HTTP et noms de fichiers : lignes
`type = menu` du manifeste. Captures dans `../captures/MTT-003_2026-12-14/<rôle>/`
(hors dépôt, DEC-014). Les liens déjà couverts par un parcours prioritaire,
`javascript:void(0)` et `logout` ne sont pas recapturés.

| ID | Module | Fonctionnalité | Profil | Parcours | Comportement initial | Comportement attendu | Test desktop | Test mobile | Test tablette | Résultat | Preuve | Anomalie éventuelle |
|---|---|---|---|---|---|---|---|---|---|---|---|---|
| NR-038 | Tous modules du menu | Pages de menu du rôle | coordinateur_site | 25 pages de menu (M01 à M25), affichage seul | HTTP 200 sur les 25 ; exception JS au chargement sur `equipements.php?categorie=informatique` (M05) et `?categorie=operationnel` (M06) | Identique à la référence | 1280 et 1440, 2026-12-14 (50 captures) | à faire (MTT-002) | à faire (MTT-002) | Référence établie | manifeste (`coordinateur_site`, `menu`) ; captures hors dépôt | A2 — préexistante (WEB-005) |
| NR-039 | Tous modules du menu | Pages de menu du rôle | superviseur_operation | 35 pages de menu (M01 à M35), affichage seul | HTTP 200 sur les 35 ; exception JS au chargement sur M10 et M11 (`equipements.php`) | Identique à la référence | 1280 et 1440, 2026-12-14 (70 captures) | à faire (MTT-002) | à faire (MTT-002) | Référence établie | manifeste (`superviseur_operation`, `menu`) ; captures hors dépôt | A2 — préexistante (WEB-005) |
| NR-040 | Tous modules du menu | Pages de menu du rôle | gestionnaire_stock_bobines | 29 pages de menu (M01 à M29), affichage seul | HTTP 200 sur les 29 ; exception JS au chargement sur M07 et M08 (`equipements.php`) | Identique à la référence | 1280 et 1440, 2026-12-14 (58 captures) | à faire (MTT-002) | à faire (MTT-002) | Référence établie | manifeste (`gestionnaire_stock_bobines`, `menu`) ; captures hors dépôt | A2 — préexistante (WEB-005) |
| NR-041 | Tous modules du menu | Pages de menu du rôle | livreur | 3 pages de menu (M01 à M03), affichage seul | HTTP 200 sur les 3 | Identique à la référence | 1280 et 1440, 2026-12-14 (6 captures) | à faire (MTT-002) | à faire (MTT-002) | Référence établie | manifeste (`livreur`, `menu`) ; captures hors dépôt | Aucune relevée |
| NR-042 | Tous modules du menu | Pages de menu du rôle | magasinier_entrepot | 3 pages de menu (M01 à M03 : mon profil, vue exécutive, archives des BL ; commandes couvert par NR-024), affichage seul | HTTP 200 sur les 3 | Identique à la référence | 1280 et 1440, 2026-12-14 (6 captures) | à faire (MTT-002) | à faire (MTT-002) | Référence établie | manifeste (`magasinier_entrepot`, `menu`) ; captures hors dépôt | M02 (`pdg_overview.php`) en HTTP 200 alors que `can_read = 0` en base : constat QA en marge, à qualifier (WEB-007) |
| NR-043 | Tous modules du menu | Pages de menu du rôle | lecteur | 10 pages de menu (M01 à M10), affichage seul | HTTP 200 sur les 10 | Identique à la référence | 1280 et 1440, 2026-12-14 (20 captures) | à faire (MTT-002) | à faire (MTT-002) | Référence établie | manifeste (`lecteur`, `menu`) ; captures hors dépôt | Aucune relevée |
| NR-044 | — | Pages de menu du rôle | superadmin | non exécuté (limité à 5 parcours témoins, DEC-015) | — | — | non exécuté | à faire (MTT-002) | à faire (MTT-002) | Non exécuté (arbitrage DEC-015) | aucune | — |

Total : 210 captures de pages de menu, toutes hors dépôt.

## Anomalies préexistantes (référence `6799951`)

Constats faits sur le code de référence, **avant toute modification du
chantier** : aucune n'est une anomalie nouvellement introduite. Rien n'a été
corrigé.

| Réf. | Constat | Classification | Suite |
|---|---|---|---|
| A1 | `magasinier_entrepot` : HTTP 403 sur `pages/commandes_bobines.php` et `pages/articles.php`. Ces pages ne figurent pas dans le menu du rôle (menu : commandes, pdg_overview, commandes_bl, mon_profil). | **403 cohérent avec les droits (QA), pas une anomalie** (QA 2026-12-14) : en base, les permissions de `magasinier_entrepot` se limitent à `commandes` (`can_read` 1) et `pdg_overview` (`can_read` 0) ; `articles.php` exige `consommables`/`can_read`. L'écart venait de l'hypothèse de parcours du plan. | Pas de fiche de registre. Lignes NR-025, NR-026. Constat en marge sur `pdg_overview` : WEB-007. |
| A2 | `pages/equipements.php?categorie=informatique` et `?categorie=operationnel` : exception JS au chargement « TypeError: Cannot read properties of null (reading 'addEventListener') », pour coordinateur, superviseur et GSB, aux deux largeurs ; aucune requête bloquée sur ces pages. Cause confirmée par la QA (2026-12-14) : le `<select id="eNom_id">` (l. 1193) est dans le bloc `if($can_create \|\| $can_update)` (l. 1172-1272), mais le script l. 1385 (`document.getElementById('eNom_id').addEventListener(...)`) n'est pas conditionné → TypeError pour les rôles sans création ni modification sur les équipements. | Préexistante (WEB_DESKTOP). | WEB-005. Lignes NR-038 à NR-040. |
| A3 | `pages/reception_site.php` : tableau coupé à droite (colonne Actions, bouton « Litige » rogné) à 1280 et à 1440. | Préexistante (WEB_DESKTOP). | WEB-006. Ligne NR-005. |

Artefact de capture, **non retenu comme anomalie** : la barre latérale fixe
(hauteur 100vh) s'arrête à la hauteur du viewport sur les captures pleine page.

## Limites

- **Simulation de viewport, pas d'appareil réel** : captures produites par un
  navigateur automatisé (Chromium) ; aucun essai sur poste utilisateur réel.
- **Données peu volumineuses (RSK-009)** : base locale peu chargée ; densité
  des tableaux et longueur des listes non représentatives du terrain.
- **POST bloqués** : la garde 1 empêche les chargements asynchrones en POST ;
  les modales et onglets concernés (NR-004, NR-006, onglet Écarts de NR-016)
  sont figés en état dégradé (« Chargement… » ou exception JS). Leur rendu
  chargé n'est pas couvert par la référence.
- **Dépendance à la date et à l'état des données** : la modale « Nouveau point »
  (NR-003) n'a pas pu être capturée (saisie bloquée tant que le stock du
  01/06/2026 n'est pas validé dans les données locales) ; les libellés de
  période (ex. « Décembre 2026 ») varient avec la date. Un rejeu doit utiliser
  la même base, et les écarts liés à la date sont à distinguer des régressions.
- **Vue des corrections du coordinateur vide** : acceptée vide par le chef de
  projet (DEC-016).
- **Rejouabilité** : ~~le script de capture se trouve dans le scratchpad de
  session, éphémère ; il doit être conservé ou reconstitué hors de ce répertoire
  (RSK-010).~~ Levée le 2026-12-14 : script conservé dans
  `docs/mobile-tablette/outils/` (DEC-017, QA PASS 6/6) ; RSK-010 maîtrisé.
  Limite résiduelle : le `results.json` de l'exécution de référence n'a pas été
  conservé dans le dépôt et n'est pas à l'emplacement par défaut ;
  `analyse.js` lancé sans argument s'arrête alors sur une trace d'erreur brute
  (écart LOW accepté, MTT-005).
- **État de session du menu** : le relevé de menu navigue sur
  `accueil.php?set_groupe=…`, qui change le groupe de menu en session ; la barre
  latérale capturée dépend de l'ordre de parcours. Un rejeu doit suivre le même
  ordre. Ces navigations ne figurent pas dans le manifeste.
- **Playwright non utilisé** : son installation a été refusée par le garde-fou
  d'outillage (« ajout de dépendance ») ; un script Node sans dépendance a été
  utilisé à la place.
- **Captures non compressées** (PNG bruts, 17,8 Mio pour les 106 captures
  versionnées).
- **Contrôle QA** : QA PASS le 2026-12-14 (10/10 critères). Constat en marge,
  non analysé : `magasinier_entrepot` a `pdg_overview` en `can_read = 0` en
  base, mais la page figure dans son menu et répond HTTP 200 (capture M02, hors
  dépôt) — à qualifier (WEB-007).

## Rejeu du 2026-12-24 (MTT-006)

### En-tête du rejeu

| Élément | Valeur |
|---|---|
| Lot | MTT-006 — rejeu de la matrice MTT-003 sur le code actuel |
| Date d'exécution | 2026-12-24, de 13:23:34Z à 13:31:19Z (UTC) |
| Commit | `6eea562` (branche `docs/mobile-tablette`) = `upstream/main` `6c580ef` + 5 commits de documentation |
| Environnement | application Docker locale, base locale remise à niveau (étape 0 : 5 migrations, 132 tables, 18 rôles, permissions inchangées) ; ni Neon ni production |
| Outil | `docs/mobile-tablette/outils/capture.js` (largeurs 1280 et 1440 px) |
| Captures versionnées | `docs/mobile-tablette/rapports/MTT-006_2026-12-24/<rôle>/` — 106 PNG prioritaires, 17,86 Mio |
| Captures hors dépôt | `../captures/MTT-006_2026-12-24/<rôle>/` — 208 PNG (pages de menu) |
| Manifeste | `rapports/MTT-006_2026-12-24/MANIFESTE.csv` (commit `6eea562`) |
| Comparaison | `rapports/MTT-006_2026-12-24/COMPARAISON.csv` (320 lignes) ; images de différence : 174 (66 prioritaires, 11,39 Mio, et 108 de menu), **toutes hors dépôt** dans `../captures/MTT-006_2026-12-24/diff/` depuis le 2026-12-25 (DEC-020 ; les 66 prioritaires étaient d'abord dans `rapports/MTT-006_2026-12-24/diff/`, SHA-256 vérifiés 66/66 avant suppression ; colonne `image_diff` du CSV réécrite) |
| Contrôle | QA indépendante, VERDICT PASS 8/8 (2026-12-25) |

### Méthode de comparaison

Comparaison image par image avec la capture de référence MTT-003 de même nom,
sans dépendance (Chromium / canvas), tolérance 16/255 par canal. Classes :
**identique** = 0 pixel différent ; **mineure** = moins de 1 % des pixels
différents et Δhauteur ≤ 2 % ; **importante** sinon. Intégrité de la
référence MTT-003 recontrôlée par la QA : 106 SHA-256 conformes. QA : 10
paires recalculées pixel à l'identique ; cohérence classe ↔ SHA-256 sur
314/314.

### Résultat

| Ensemble | Identiques | Mineures | Importantes | Autres |
|---|---|---|---|---|
| Parcours prioritaires | 40 | 59 | 7 | 4 non comparées (non exécutées dans les deux passes) |
| Pages de menu | 100 | 78 | 30 | 2 disparues : `interventions.php` retiré du menu du superviseur par le commit amont `0e0357c` (passage à GLPI, voulu) |

- Aucun changement de code HTTP, aucune erreur PHP, aucun débordement
  horizontal, aucune exception JS nouvelle.
- Différences expliquées par la date (24/12 contre 14/12), les données
  (journal de connexions) et des évolutions fonctionnelles amont (GLPI, bons
  de sortie, textes d'aide, tableaux « à la hauteur de l'écran »).
- Commits « Téléphone » de GayeGuy : aucun effet visible à 1280 et 1440 px
  (pas de ☰, pas de cartes). Marqueurs ajoutés en desktop aux tableaux par
  `templates/footer.php`, sans effet visible : TRV-011 (LOW ; non détectable
  par une matrice purement visuelle).
- Détail ligne à ligne : `COMPARAISON.csv`.

### Constats

| Réf. | Constat | Classification | Suite |
|---|---|---|---|
| B1 | `pages/equipements.php` à 1280 px : libellé de tuile « OPÉRATIONNELS » qui franchit la bordure de sa tuile (8 tuiles sur une ligne au lieu de 6 + 2) ; correct à 1440. Cause : `.equip-kpis` `minmax(140px→108px)` (l. 843), commit amont `72bc228` du 18/12. | **Régression desktop amont**, préexistante pour le chantier (confirmée par la QA) | WEB-008 |
| B2 | `pages/commandes.php` : document de 805 px pour une fenêtre de 800 (et 905 pour 900 à 1440, superviseur) : 5 px de défilement vertical (coordinateur, superviseur, GSB, magasinier). Hypothèse non vérifiée : `data-remplir-ecran="24"` (commit `e499d63`). | À qualifier | WEB-009 |
| B3 | `magasinier_entrepot` : 6 commandes (datées de juin) visibles sur `commandes.php` au lieu de « Aucune commande ». | À qualifier (règle métier) | WEB-010 |
| A2 | Exception JS au chargement d'`equipements.php` toujours présente. | Préexistante | WEB-005 |
| A3 | Tableau de `reception_site.php` coupé à droite, rendu identique à la référence. | Préexistante | WEB-006 |
| — | `agents.php` et `inventaire_sessions.php` : absents du menu des 6 rôles non admin, aucune ligne de permissions, 403 en accès direct (relevé du developer, non revérifié par la QA). | Cohérent, pas une anomalie | aucune |

### Sûreté du rejeu

- Base locale : +13 LOGIN (7 par la capture, 6 par des contrôles `curl`),
  `sessions` +13, `users.last_login` ; aucune écriture métier (contrôle QA en
  lecture seule).
- Environnement du poste : l'antivirus (Kaspersky) injecte un script dans les
  pages HTTP ; 1013 POST vers un hôte Kaspersky ont été bloqués par la garde 1
  (tous hors `localhost`, vérifié par la QA), sans effet visible. Différence
  d'environnement à prendre en compte dans les rejeux (filtrage prévu :
  MTT-005).

### Nouvelle référence

- **Référence desktop courante pour les futurs lots : MTT-006**
  (`rapports/MTT-006_2026-12-24/`, commit `6eea562`). Un lot du chantier se
  compare désormais à MTT-006 (procédure de rejeu ci-dessus inchangée, avec un
  `CAPTURE_DOSSIER` distinct de `MTT-003_2026-12-14` et de
  `MTT-006_2026-12-24`).
- La référence MTT-003 (`6799951`, code `954feea`) est conservée : elle
  documente l'état avant les commits amont du 15 au 23/12.

### Limites du rejeu

- Exceptions JS de la référence reconstituées depuis ce document (le
  `results.json` de MTT-003 n'a pas été conservé).
- Script de comparaison `compare.js` resté dans le scratchpad éphémère de
  session ; conservation en attente de décision du chef de projet (MTT-005).
  Mise à jour du 2026-12-25 : conservé dans `outils/compare.js` (DEC-021) ;
  QA en cours.
- `rapports/MTT-006_2026-12-24/` non suivi par Git à la date de cette
  section (environ 29 Mio) ; commit en attente de décision du chef de projet.
  Mise à jour du 2026-12-25 : images de différence déplacées hors dépôt,
  dossier ramené à environ 19 Mo ; commit local autorisé, sans push
  (DEC-020).
- Simulation de viewport, pas d'appareil réel ; données peu volumineuses
  (RSK-009).
