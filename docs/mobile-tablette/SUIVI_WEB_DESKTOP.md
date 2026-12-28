# Registre WEB — sujets web desktop

Registre des sujets de catégorie D (WEB_DESKTOP) identifiés pendant le chantier
mobile & tablette. Ils ne sont pas traités par défaut ; ils sont consignés pour
le collaborateur web. Le chef de projet peut décider d'en traiter certains.

Statuts autorisés : À qualifier, Identifié, À transmettre, Transmis, À arbitrer,
Planifié, En cours, À tester, Corrigé, Validé, Reporté, Abandonné.

Priorités : P0 — Critique ; P1 — Haute ; P2 — Moyenne ; P3 — Faible.

Règles : ne jamais réutiliser un identifiant ; ne jamais supprimer un élément
corrigé ; conserver l'historique des statuts ; « Transmis » seulement après
confirmation du chef de projet ; aucun secret ni donnée personnelle.

## Synthèse

| ID | Module | Sujet | Nature | Priorité | Statut | Responsable | Date |
|---|---|---|---|---|---|---|---|
| WEB-001 | Documentation | Documentation fonctionnelle non à jour (v3.0 du 19/11) | Dette technique (documentation) | P3 | Identifié | Non attribué | 2026-12-14 |
| WEB-002 | Permissions | Droits `can_export` signalés « non créés » dans `PERMISSIONS_CHECKLIST.md` | Anomalie (à qualifier) | P2 | Identifié | Non attribué | 2026-12-14 |
| WEB-003 | Interface commune | Fonction `toast()` dupliquée localement | Dette technique | P3 | Identifié | Non attribué | 2026-12-14 |
| WEB-004 | Interface commune | `outline:none` locaux redondants avec le `:focus-visible` global | Dette technique | P3 | Identifié | Non attribué | 2026-12-14 |
| WEB-005 | Équipements | Exception JS au chargement de `equipements.php` (catégories informatique et opérationnel) | Anomalie préexistante | À définir | Identifié | Non attribué | 2026-12-14 |
| WEB-006 | Réceptions | Tableau de `reception_site.php` coupé à droite (colonne Actions) en desktop | Anomalie préexistante | À définir | Identifié | Non attribué | 2026-12-14 |
| WEB-007 | Permissions / Supervision | `magasinier_entrepot` : `pdg_overview` en `can_read = 0` en base, mais présent dans le menu et accessible (HTTP 200) | Anomalie possible (à qualifier) | À définir | À qualifier | Non attribué | 2026-12-14 |
| WEB-008 | Équipements | Tuiles KPI de `equipements.php` à 1280 px : libellé « OPÉRATIONNELS » qui franchit la bordure de sa tuile (régression amont, commit `72bc228`) | Régression desktop amont (préexistante pour le chantier) | À définir | Identifié | Non attribué | 2026-12-25 |
| WEB-009 | Commandes | `commandes.php` : page plus haute que la fenêtre de 5 px (défilement vertical résiduel) | Anomalie possible (à qualifier) | À définir | À qualifier | Non attribué | 2026-12-25 |
| WEB-010 | Commandes / Règle métier | `magasinier_entrepot` voit désormais 6 commandes (datées de juin) sur `commandes.php` au lieu de « Aucune commande » | Changement de règle de visibilité (à qualifier) | À définir | À qualifier | Non attribué | 2026-12-25 |
| WEB-011 | Notifications | `notif_mark_read` (`includes/notifications.php:20`) marque lue pour tous les utilisateurs une notification diffusée à tous (`user_id` NULL) | Anomalie (constatée en lecture de code) | À définir | Identifié | Non attribué | 2026-12-26 |
| WEB-012 | Points journaliers / Habilitations | `point_journalier.php` : actions AJAX `get_bobines_site`, `get_stock_pmma`, `get_stock_rivets` sans contrôle du site (un coordinateur peut lire le stock d'un autre site) | Anomalie (constatée en lecture de code) | À définir | Identifié | Non attribué | 2026-12-28 |
| WEB-013 | Points journaliers / Habilitations | `point_journalier.php` : action AJAX `get_corrections_coord` sans contrôle du site | Anomalie (constatée en lecture de code) | À définir | Identifié | Non attribué | 2026-12-28 |
| WEB-014 | Réceptions | `reception_site.php` l. 231-233 : entier casté interpolé dans le SQL au lieu d'un paramètre (convention) | Dette technique (convention) | À définir | Identifié | Non attribué | 2026-12-28 |

---

## WEB-001 — Documentation fonctionnelle non à jour

- **Identifiant** : WEB-001
- **Titre** : Documentation fonctionnelle non à jour
- **Date d'identification** : 2026-12-14
- **Module concerné** : documentation du projet
- **Écran ou fonctionnalité** : `docs/CAHIER_DES_CHARGES.md`, `docs/SPECIFICATION.md`, `docs/MANUEL_UTILISATION.md`
- **Nature** : dette technique (documentation)
- **Description du constat** : cahier des charges, spécification et manuel sont
  en version 3.0 du 19/11 ; 92 commits postérieurs ne sont pas intégrés
  (livreur, scan, partage entre dépôts, sorties diverses, PMMA en cartons).
- **Comportement actuel** : la documentation décrit un état antérieur de l'application.
- **Comportement attendu** : documentation alignée sur les fonctionnalités en service.
- **Étapes de reproduction** : comparer la date et le contenu des trois documents
  à l'historique Git postérieur au 19/11.
- **Fichiers et fonctions concernés** : les trois documents cités.
- **Éléments de preuve** : audit `audits/AUDIT_EXISTANT_2026-12.md` ; historique Git.
- **Impact fonctionnel** : formation et recette fondées sur une description incomplète.
- **Impact technique** : faible.
- **Impact mobile et tablette** : le cadrage de la phase 2 ne peut pas s'appuyer
  sur ces documents seuls ; il faudra croiser avec le code.
- **Gravité** : faible
- **Priorité** : P3
- **Recommandation** : mise à jour par le collaborateur web, par fonctionnalité livrée.
- **Dépendances éventuelles** : aucune.
- **Responsable pressenti** : Non attribué
- **Statut** : Identifié
- **Historique des actions** : 2026-12-14 — Identifié.
- **Référence commit / PR** : aucune.
- **Résultat des vérifications** : aucune vérification au-delà du constat de dates.

## WEB-002 — Droits `can_export` signalés « non créés »

- **Identifiant** : WEB-002
- **Titre** : Droits `can_export` signalés « non créés » dans `PERMISSIONS_CHECKLIST.md`
- **Date d'identification** : 2026-12-14
- **Module concerné** : permissions
- **Écran ou fonctionnalité** : exports PMMA, rivets, rapports journaliers (d'après la checklist)
- **Nature** : anomalie (à qualifier)
- **Description du constat** : `PERMISSIONS_CHECKLIST.md` (25/07) indique des
  droits `can_export` « non créés » (`pmma`, `rivets`, `rapport_journalier`).
  L'état réel en base est inconnu.
- **Comportement actuel** : À vérifier.
- **Comportement attendu** : chaque export protégé par un droit existant et
  attribué aux rôles prévus.
- **Étapes de reproduction** : À compléter (nécessite une base, au minimum locale).
- **Fichiers et fonctions concernés** : `PERMISSIONS_CHECKLIST.md` ; table
  `permissions` ; appels `can()` des pages d'export (À vérifier).
- **Éléments de preuve** : `PERMISSIONS_CHECKLIST.md`, lignes 9 à 12.
- **Impact fonctionnel** : export refusé ou autorisé à tort selon l'état réel. À vérifier.
- **Impact technique** : faible si seule une ligne de permission manque.
- **Impact mobile et tablette** : aucun direct identifié.
- **Gravité** : moyenne (à qualifier)
- **Priorité** : P2
- **Recommandation** : vérifier sur la base locale en phase 1, puis transmettre.
- **Dépendances éventuelles** : MTT-001 (base locale).
- **Responsable pressenti** : Non attribué
- **Statut** : Identifié
- **Historique des actions** : 2026-12-14 — Identifié.
- **Référence commit / PR** : aucune.
- **Résultat des vérifications** : aucune (pas de base disponible le 2026-12-14).

## WEB-003 — Fonction `toast()` dupliquée localement

- **Identifiant** : WEB-003
- **Titre** : Fonction `toast()` dupliquée localement
- **Date d'identification** : 2026-12-14
- **Module concerné** : interface commune
- **Écran ou fonctionnalité** : notifications éphémères (toast)
- **Nature** : dette technique
- **Description du constat** : `toast()` est définie dans `templates/footer.php`
  et redéfinie localement dans des pages. L'audit cite 5 copies locales
  (`inventaire_detail*`, `operations/bobines.php`). Une recherche du 2026-12-14
  (`grep "function toast"` dans `pages/`) trouve 18 définitions locales, de
  formes variables ; le décompte exact des copies réellement redondantes est À vérifier.
- **Comportement actuel** : rendu et durée des toasts variables selon les pages.
- **Comportement attendu** : une seule implémentation commune.
- **Étapes de reproduction** : `grep -rn "function toast" pages templates`.
- **Fichiers et fonctions concernés** : `templates/footer.php` ;
  `pages/inventaire_detail.php`, `pages/inventaire_detail_equipements.php`,
  `pages/inventaire_detail_pmma.php`, `pages/inventaire_detail_rivets.php`,
  `pages/operations/bobines.php`, et autres pages relevées par la recherche.
- **Éléments de preuve** : sortie de la recherche ci-dessus.
- **Impact fonctionnel** : faible (incohérence visuelle).
- **Impact technique** : maintenance multipliée.
- **Impact mobile et tablette** : positionnement fixe en haut à droite à vérifier
  sur petit écran (MTT-002).
- **Gravité** : faible
- **Priorité** : P3
- **Recommandation** : supprimer les copies locales au profit de la version commune, page par page.
- **Dépendances éventuelles** : aucune.
- **Responsable pressenti** : Non attribué
- **Statut** : Identifié
- **Historique des actions** : 2026-12-14 — Identifié.
- **Référence commit / PR** : aucune.
- **Résultat des vérifications** : recherche textuelle seulement, aucun rendu.

## WEB-004 — `outline:none` locaux redondants

- **Identifiant** : WEB-004
- **Titre** : `outline:none` locaux redondants avec le `:focus-visible` global
- **Date d'identification** : 2026-12-14
- **Module concerné** : interface commune
- **Écran ou fonctionnalité** : focus clavier des champs et boutons
- **Nature** : dette technique
- **Description du constat** : de nombreuses pages déclarent `outline:none`
  localement alors que `templates/header.php` définit un `:focus-visible`
  global ; `DESIGN.md` (règle 3) proscrit les `outline:none` locaux sans repli
  et indique que le bloc global en neutralise déjà l'effet.
- **Comportement actuel** : focus visible au clavier selon `DESIGN.md` ; CSS redondant.
- **Comportement attendu** : pas d'`outline:none` local sans repli.
- **Étapes de reproduction** : `grep -rn "outline: *none" pages templates includes`.
- **Fichiers et fonctions concernés** : `templates/header.php` ; une trentaine de
  fichiers de `pages/` (75 lignes relevées le 2026-12-14).
- **Éléments de preuve** : `DESIGN.md` ; sortie de la recherche ci-dessus.
- **Impact fonctionnel** : aucun constaté.
- **Impact technique** : faible (bruit CSS).
- **Impact mobile et tablette** : aucun direct identifié.
- **Gravité** : faible
- **Priorité** : P3
- **Recommandation** : nettoyage au fil des modifications des pages concernées.
- **Dépendances éventuelles** : aucune.
- **Responsable pressenti** : Non attribué
- **Statut** : Identifié
- **Historique des actions** : 2026-12-14 — Identifié.
- **Référence commit / PR** : aucune.
- **Résultat des vérifications** : recherche textuelle seulement, aucun rendu.

## WEB-005 — Exception JS au chargement de `equipements.php`

- **Identifiant** : WEB-005
- **Titre** : Exception JS au chargement de `equipements.php` (catégories informatique et opérationnel)
- **Date d'identification** : 2026-12-14
- **Module concerné** : équipements
- **Écran ou fonctionnalité** : `pages/equipements.php?categorie=informatique` et
  `pages/equipements.php?categorie=operationnel`
- **Nature** : anomalie préexistante (constatée sur la référence `6799951`,
  avant toute modification du chantier)
- **Description du constat** : au chargement de la page, exception JavaScript
  « TypeError: Cannot read properties of null (reading 'addEventListener') ».
  Constatée pour les rôles coordinateur de site, superviseur opération et
  gestionnaire stock bobines, à 1280 et à 1440 px. Aucune requête n'a été
  bloquée par l'outil de capture sur ces pages : l'exception n'est pas un
  effet de la méthode. Cause confirmée par la QA le 2026-12-14 (voir
  « Fichiers et fonctions concernés »).
- **Comportement actuel** : exception JS levée au chargement ; HTTP 200 ;
  conséquence fonctionnelle non vérifiée.
- **Comportement attendu** : chargement sans exception JS.
- **Étapes de reproduction** : se connecter avec l'un des trois rôles cités
  sur l'application locale ; ouvrir l'une des deux URL ; observer la console.
- **Fichiers et fonctions concernés** : `pages/equipements.php`. Cause
  confirmée par la QA dans le code (2026-12-14) : le `<select id="eNom_id">`
  (l. 1193) est dans le bloc `if($can_create || $can_update)` (l. 1172-1272),
  mais le script l. 1385
  `document.getElementById('eNom_id').addEventListener(...)` n'est pas
  conditionné ; pour les rôles sans droit de création ni de modification sur
  les équipements, l'élément est absent et l'appel lève un TypeError.
  Préexistante.
- **Éléments de preuve** : `rapports/MTT-003_2026-12-14/MANIFESTE.csv` (lignes
  `menu` des trois rôles) ; captures hors dépôt
  `../captures/MTT-003_2026-12-14/coordinateur_site/M05_equipements_categorie-informatique_{1280,1440}.png`,
  `…/coordinateur_site/M06_equipements_categorie-operationnel_{1280,1440}.png`,
  `…/superviseur_operation/M10_equipements_categorie-informatique_{1280,1440}.png`,
  `…/superviseur_operation/M11_equipements_categorie-operationnel_{1280,1440}.png`,
  `…/gestionnaire_stock_bobines/M07_equipements_categorie-informatique_{1280,1440}.png`,
  `…/gestionnaire_stock_bobines/M08_equipements_categorie-operationnel_{1280,1440}.png` ;
  `MATRICE_NON_REGRESSION.md` (A2, NR-038 à NR-040).
- **Impact fonctionnel** : À vérifier (dépend du code qui ne s'exécute pas
  après l'exception).
- **Impact technique** : À vérifier.
- **Impact mobile et tablette** : aucun direct identifié ; l'exception sera
  présente sur toutes les largeurs si elle ne dépend pas du viewport (hypothèse).
- **Gravité** : à qualifier
- **Priorité** : À définir
- **Recommandation** : analyse de la cause par le collaborateur web.
- **Dépendances éventuelles** : aucune.
- **Responsable pressenti** : Non attribué
- **Statut** : Identifié (non transmis)
- **Historique des actions** : 2026-12-14 — Identifié (source : MTT-003).
  2026-12-14 — cause confirmée dans le code par la QA indépendante de MTT-003.
  2026-12-24 — toujours présente au rejeu MTT-006 (code `6eea562` =
  `upstream/main` `6c580ef` + 5 commits de documentation ; QA indépendante
  PASS le 2026-12-25). Numéros de ligne à jour dans `pages/equipements.php` :
  bloc `if($can_create || $can_update)` à partir de la l. 1416, `<select
  id="eNom_id">` l. 1437, appel non conditionné
  `document.getElementById('eNom_id').addEventListener(...)` l. 1629. Statut
  inchangé.
- **Référence commit / PR** : aucune.
- **Résultat des vérifications** : constat par capture automatisée (Chromium,
  simulation de viewport) le 2026-12-14 ; cause confirmée par la QA dans le
  code le 2026-12-14 (lignes ci-dessus). Aucune correction ; conséquence
  fonctionnelle non vérifiée. Rejeu MTT-006 du 2026-12-24 : exception toujours
  levée (aucune exception JS nouvelle ; voir
  `rapports/MTT-006_2026-12-24/COMPARAISON.csv`).

## WEB-006 — Tableau de `reception_site.php` coupé à droite en desktop

- **Identifiant** : WEB-006
- **Titre** : Tableau de `reception_site.php` coupé à droite (colonne Actions) en desktop
- **Date d'identification** : 2026-12-14
- **Module concerné** : réceptions de commandes
- **Écran ou fonctionnalité** : `pages/reception_site.php`, liste des réceptions
- **Nature** : anomalie préexistante (constatée sur la référence `6799951`,
  avant toute modification du chantier)
- **Description du constat** : le tableau est coupé à droite : la colonne
  Actions est tronquée et le bouton « Litige » rogné, à 1280 et à 1440 px.
  Aucun débordement horizontal du document n'a été relevé (le rognage est
  interne au tableau ou à son conteneur ; mécanisme : À vérifier).
- **Comportement actuel** : colonne Actions partiellement invisible.
- **Comportement attendu** : toutes les colonnes et actions visibles ou
  accessibles en desktop.
- **Étapes de reproduction** : se connecter en coordinateur de site sur
  l'application locale ; ouvrir `/pages/reception_site.php` à 1280 ou 1440 px.
- **Fichiers et fonctions concernés** : `pages/reception_site.php` (style du
  tableau ou de son conteneur : À vérifier).
- **Éléments de preuve** : `rapports/MTT-003_2026-12-14/coordinateur_site/05_reception_site_liste_1280.png`,
  `rapports/MTT-003_2026-12-14/coordinateur_site/05_reception_site_liste_1440.png` ;
  `MATRICE_NON_REGRESSION.md` (A3, NR-005).
- **Impact fonctionnel** : accès au bouton « Litige » gêné (étendue exacte : À vérifier).
- **Impact technique** : À vérifier.
- **Impact mobile et tablette** : écran du coordinateur de site, dans le
  périmètre de MTT-002 ; le rognage risque d'être plus marqué aux petites
  largeurs (hypothèse, non mesurée). Toute correction mobile de cet écran
  devra éviter de masquer ou de traiter implicitement cette anomalie desktop
  sans arbitrage.
- **Gravité** : à qualifier
- **Priorité** : À définir
- **Recommandation** : transmettre au collaborateur web après arbitrage du
  chef de projet.
- **Dépendances éventuelles** : MTT-002 (mesure du même écran aux petites largeurs).
- **Responsable pressenti** : Non attribué
- **Statut** : Identifié (non transmis)
- **Historique des actions** : 2026-12-14 — Identifié (source : MTT-003).
  2026-12-14 — constat contrôlé par la QA indépendante de MTT-003.
  2026-12-24 — toujours présente au rejeu MTT-006 (code `6eea562`) : rendu
  identique à la référence (même SHA-256), QA indépendante PASS le
  2026-12-25. Statut inchangé.
- **Référence commit / PR** : aucune.
- **Résultat des vérifications** : constat par capture automatisée (Chromium,
  simulation de viewport) le 2026-12-14 ; contrôlé par la QA le 2026-12-14 sur
  `05_reception_site_liste_1440.png`. Mécanisme du rognage non analysé.
  Rejeu MTT-006 du 2026-12-24 : captures identiques
  (`rapports/MTT-006_2026-12-24/coordinateur_site/05_reception_site_liste_{1280,1440}.png`,
  `COMPARAISON.csv`).

## WEB-007 — `pdg_overview` accessible à `magasinier_entrepot` malgré `can_read = 0`

- **Identifiant** : WEB-007
- **Titre** : `magasinier_entrepot` : `pdg_overview` en `can_read = 0` en base,
  mais présent dans le menu et accessible (HTTP 200)
- **Date d'identification** : 2026-12-14
- **Module concerné** : permissions ; supervision (vue exécutive)
- **Écran ou fonctionnalité** : `pages/pdg_overview.php` ; menu du rôle
  `magasinier_entrepot`
- **Nature** : anomalie possible (à qualifier) — incohérence éventuelle entre
  menu, table `permissions` et contrôle d'accès de la page. Touche aux
  habilitations.
- **Description du constat** : constat fait en marge par la QA indépendante de
  MTT-003, non analysé. En base locale, les permissions de
  `magasinier_entrepot` se limitent à `commandes` (`can_read` 1) et
  `pdg_overview` (`can_read` 0). Pourtant la page `pdg_overview.php` figure dans
  le menu du rôle et répond HTTP 200 (capture M02 du relevé de menu).
- **Comportement actuel** : page affichée (HTTP 200) pour le rôle.
- **Comportement attendu** : À qualifier — selon les habilitations prévues pour
  le rôle, soit le droit en base est à mettre en cohérence, soit l'accès et le
  menu sont à restreindre. Aucune hypothèse retenue.
- **Étapes de reproduction** : se connecter avec le compte de test
  `magasinier_entrepot` sur l'application locale ; ouvrir
  `/pages/pdg_overview.php` ; comparer avec la ligne `pdg_overview` du rôle dans
  la table `permissions` de la base locale.
- **Fichiers et fonctions concernés** : `pages/pdg_overview.php` (contrôle
  d'accès : À vérifier) ; `includes/groupes_config.php` (menu : À vérifier) ;
  table `permissions`.
- **Éléments de preuve** : `rapports/MTT-003_2026-12-14/MANIFESTE.csv` (lignes
  `magasinier_entrepot`, `menu`, `M02`, `/pages/pdg_overview.php`, HTTP 200, à
  1280 et 1440) ; captures hors dépôt
  `../captures/MTT-003_2026-12-14/magasinier_entrepot/M02_pdg_overview_{1280,1440}.png` ;
  `MATRICE_NON_REGRESSION.md` (NR-042, Limites).
- **Impact fonctionnel** : À vérifier (accès éventuellement plus large que
  prévu à une vue de supervision globale).
- **Impact technique** : À vérifier.
- **Impact mobile et tablette** : aucun direct identifié.
- **Gravité** : à qualifier
- **Priorité** : À définir
- **Recommandation** : qualifier l'écart (menu, droit en base, contrôle de la
  page) avec les habilitations prévues pour le rôle. Toute correction touche
  aux habilitations et exige l'accord du chef de projet.
- **Dépendances éventuelles** : WEB-002 (état des droits en base, sujet
  voisin, non identique).
- **Responsable pressenti** : Non attribué
- **Statut** : À qualifier (non transmis)
- **Historique des actions** : 2026-12-14 — À qualifier (source : QA de MTT-003, constat en marge).
- **Référence commit / PR** : aucune.
- **Résultat des vérifications** : lecture de la table `permissions` en base
  locale et code HTTP relevé par l'outil de capture (2026-12-14) ; cause non
  analysée.

## WEB-008 — Tuiles KPI de `equipements.php` : libellé qui déborde de sa tuile à 1280 px

- **Identifiant** : WEB-008
- **Titre** : tuiles KPI de `equipements.php` à 1280 px : libellé
  « OPÉRATIONNELS » qui franchit la bordure de sa tuile
- **Date d'identification** : 2026-12-24 (rejeu MTT-006) ; confirmé par la QA
  indépendante le 2026-12-25
- **Module concerné** : équipements
- **Écran ou fonctionnalité** : `pages/equipements.php` (catégories
  informatique et opérationnel), rangée de tuiles KPI en tête de page
- **Nature** : régression desktop **amont**, préexistante pour le chantier
  (non introduite par le chantier mobile & tablette)
- **Description du constat** : à 1280 px, les 8 tuiles KPI tiennent sur une
  seule ligne (au lieu de 6 + 2 dans la référence MTT-003) ; le libellé
  « OPÉRATIONNELS » franchit la bordure de sa tuile jusqu'au bord de la tuile
  suivante. Rendu correct à 1440 px.
- **Comportement actuel** : libellé qui déborde de sa tuile à 1280 px.
- **Comportement attendu** : chaque libellé contenu dans sa tuile à toutes les
  largeurs desktop (comme dans la référence MTT-003).
- **Étapes de reproduction** : se connecter (par ex. gestionnaire stock
  bobines ou coordinateur de site) sur l'application locale ; ouvrir
  `/pages/equipements.php?categorie=informatique` ou `?categorie=operationnel`
  à 1280 px de large.
- **Fichiers et fonctions concernés** : `pages/equipements.php`, l. 843 :
  `.equip-kpis` passé de `minmax(140px,1fr)` à `minmax(108px,1fr)` par le
  commit `72bc228` de GayeGuy du 2026-12-18 « Équipements : tableau à la
  hauteur de l'écran » (pas un commit de l'adaptation « Téléphone »).
- **Éléments de preuve** : captures hors dépôt
  `../captures/MTT-006_2026-12-24/gestionnaire_stock_bobines/M07_equipements_categorie-informatique_1280.png`,
  `../captures/MTT-006_2026-12-24/coordinateur_site/M06_equipements_categorie-operationnel_1280.png` ;
  captures de référence correspondantes `../captures/MTT-003_2026-12-14/…`
  (mêmes noms) ; `rapports/MTT-006_2026-12-24/COMPARAISON.csv` (lignes
  `equipements.php`, classe « importante ») ; `MATRICE_NON_REGRESSION.md`
  (section « Rejeu du 2026-12-24 (MTT-006) »).
- **Impact fonctionnel** : faible (lisibilité d'un libellé).
- **Impact technique** : faible (une règle CSS locale).
- **Impact mobile et tablette** : à vérifier aux largeurs tablette (MTT-002) ;
  la même grille s'applique sous 1280 px (hypothèse, non mesurée).
- **Gravité** : faible
- **Priorité** : À définir
- **Recommandation** : transmettre au collaborateur web après arbitrage du
  chef de projet ; ne pas corriger dans le chantier sans accord (sujet
  WEB_DESKTOP).
- **Dépendances éventuelles** : WEB-005 (même page, sujet distinct).
- **Responsable pressenti** : Non attribué
- **Statut** : Identifié (non transmis)
- **Historique des actions** : 2026-12-25 — Identifié (source : MTT-006,
  rejeu du 2026-12-24 ; régression confirmée par la QA indépendante, VERDICT
  PASS 8/8, le 2026-12-25).
- **Référence commit / PR** : commit amont en cause `72bc228` ; aucune
  correction.
- **Résultat des vérifications** : comparaison des captures MTT-006 / MTT-003
  (Chromium, simulation de viewport) ; constat confirmé par la QA le
  2026-12-25 ; cause relevée dans le code (l. 843) et l'historique Git.
  Aucun essai sur appareil réel.

## WEB-009 — `commandes.php` : page plus haute que la fenêtre de 5 px

- **Identifiant** : WEB-009
- **Titre** : `commandes.php` : page plus haute que la fenêtre de 5 px
  (défilement vertical résiduel)
- **Date d'identification** : 2026-12-24 (rejeu MTT-006)
- **Module concerné** : commandes
- **Écran ou fonctionnalité** : `pages/commandes.php`, liste des commandes
- **Nature** : anomalie possible (à qualifier) ; origine amont présumée,
  préexistante pour le chantier
- **Description du constat** : la page mesure 805 px pour une fenêtre de
  800 px à 1280 px (rôles coordinateur de site, superviseur opération,
  gestionnaire stock bobines, magasinier entrepôt), et 905 px pour 900 px à
  1440 px (superviseur opération) : 5 px de défilement vertical. Ni débordement
  horizontal ni erreur.
- **Comportement actuel** : 5 px de défilement vertical résiduel.
- **Comportement attendu** : À qualifier (page ajustée à la hauteur de
  l'écran sans défilement résiduel, si c'est l'intention du commit amont).
- **Étapes de reproduction** : ouvrir `/pages/commandes.php` avec l'un des
  rôles cités, fenêtre 1280×800 ; comparer la hauteur du document à celle de
  la fenêtre.
- **Fichiers et fonctions concernés** : `pages/commandes.php` ; hypothèse
  **non vérifiée** : attribut `data-remplir-ecran="24"` (l. 3604), introduit
  par le commit `e499d63` du 2026-12-21 « Commandes : liste à la hauteur de
  l'écran ».
- **Éléments de preuve** : `rapports/MTT-006_2026-12-24/COMPARAISON.csv`
  (colonnes `hauteur_ref` / `hauteur_new` / `delta_hauteur` des lignes
  `commandes.php`) ; image de différence
  `../captures/MTT-006_2026-12-24/diff/magasinier_entrepot/01_commandes_1280_diff.png`
  (hors dépôt, relatif à la racine du dépôt ; chemin corrigé le 2026-12-25,
  DEC-020).
- **Impact fonctionnel** : négligeable (hypothèse).
- **Impact technique** : faible.
- **Impact mobile et tablette** : à vérifier dans MTT-002 (écran terrain).
- **Gravité** : faible (à qualifier)
- **Priorité** : À définir
- **Recommandation** : qualifier la cause ; transmettre au collaborateur web
  après arbitrage du chef de projet.
- **Dépendances éventuelles** : TRV-011 (zone de conflit `commandes.php`).
- **Responsable pressenti** : Non attribué
- **Statut** : À qualifier (non transmis)
- **Historique des actions** : 2026-12-25 — À qualifier (source : MTT-006,
  rejeu du 2026-12-24 ; QA indépendante PASS 8/8 le 2026-12-25).
- **Référence commit / PR** : `e499d63` (hypothèse non vérifiée) ; aucune
  correction.
- **Résultat des vérifications** : hauteurs relevées par l'outil de capture
  (Chromium, simulation de viewport) ; cause non vérifiée.

## WEB-010 — `magasinier_entrepot` : changement de visibilité des commandes

- **Identifiant** : WEB-010
- **Titre** : `magasinier_entrepot` voit désormais 6 commandes (datées de
  juin) sur `commandes.php` au lieu de « Aucune commande »
- **Date d'identification** : 2026-12-24 (rejeu MTT-006)
- **Module concerné** : commandes ; règle métier de visibilité
- **Écran ou fonctionnalité** : `pages/commandes.php`, vue préparation du rôle
  `magasinier_entrepot`
- **Nature** : changement de règle de visibilité en amont (à qualifier) ;
  touche une **règle métier** — toute action exige l'accord du chef de projet
- **Description du constat** : dans la référence MTT-003 (2026-12-14), la page
  affichait « Aucune commande » pour le rôle ; au rejeu MTT-006 (code
  `6eea562`, base locale complétée par les 5 migrations de l'étape 0), elle
  affiche 6 commandes datées de juin. Cause
  non vérifiée (changement de règle de visibilité en amont présumé).
- **Comportement actuel** : 6 commandes visibles pour le rôle.
- **Comportement attendu** : À qualifier — selon la règle métier voulue par
  l'amont. Aucune hypothèse retenue.
- **Étapes de reproduction** : se connecter avec le compte de test
  `magasinier_entrepot` sur l'application locale ; ouvrir
  `/pages/commandes.php` ; comparer avec la capture de référence MTT-003.
- **Fichiers et fonctions concernés** : `pages/commandes.php` (requête de
  liste : À vérifier) ; commits amont entre `954feea` et `6c580ef` : À
  identifier.
- **Éléments de preuve** :
  `rapports/MTT-006_2026-12-24/magasinier_entrepot/01_commandes_{1280,1440}.png`
  contre `rapports/MTT-003_2026-12-14/magasinier_entrepot/01_commandes_{1280,1440}.png` ;
  images de différence
  `../captures/MTT-006_2026-12-24/diff/magasinier_entrepot/01_commandes_{1280,1440}_diff.png`
  (hors dépôt, relatif à la racine du dépôt ; chemin corrigé le 2026-12-25,
  DEC-020) ;
  `COMPARAISON.csv` (classe « importante »).
- **Impact fonctionnel** : À vérifier (périmètre de visibilité des commandes
  du rôle).
- **Impact technique** : À vérifier.
- **Impact mobile et tablette** : écran de préparation, potentiellement dans
  le périmètre du repli web (MTT-002) ; la règle de visibilité s'applique à
  toutes les largeurs.
- **Gravité** : à qualifier
- **Priorité** : À définir
- **Recommandation** : faire confirmer la règle de visibilité par le
  collaborateur web (via le chef de projet) ; ne rien modifier dans le
  chantier (règle métier).
- **Dépendances éventuelles** : WEB-007 (autre sujet d'habilitation du même
  rôle, non identique) ; TRV-011 (`commandes.php`).
- **Responsable pressenti** : Non attribué
- **Statut** : À qualifier (non transmis)
- **Historique des actions** : 2026-12-25 — À qualifier (source : MTT-006,
  rejeu du 2026-12-24 ; QA indépendante PASS 8/8 le 2026-12-25).
- **Référence commit / PR** : aucune (commit en cause non identifié).
- **Résultat des vérifications** : comparaison des captures (Chromium,
  simulation de viewport) ; cause non vérifiée.

## WEB-011 — Notification diffusée à tous marquée lue pour tous

- **Identifiant** : WEB-011
- **Titre** : `notif_mark_read` (`includes/notifications.php:20`) marque lue
  pour tous les utilisateurs une notification diffusée à tous (`user_id` NULL)
- **Date d'identification** : 2026-12-26 (rédaction de la feuille de route
  `ROADMAP_API_V1.md`, inventaire des notifications)
- **Module concerné** : notifications in-app
- **Écran ou fonctionnalité** : marquage « lu » des notifications
- **Nature** : anomalie constatée en lecture de code (non reproduite en
  exécution)
- **Description du constat** : la requête de `notif_mark_read` est
  `UPDATE notifications SET lu = 1 WHERE id = ? AND (user_id = ? OR user_id IS
  NULL)`. L'état « lu » est une colonne de la notification elle-même : une
  notification diffusée à tous (`user_id` NULL) lue par un utilisateur devient
  lue pour tous les autres. Même construction constatée dans
  `notif_mark_all_read` (ligne 23 du même fichier).
- **Comportement actuel** : d'après le code, un seul utilisateur qui lit une
  notification diffusée la fait disparaître des non lues de tous
  (`notif_get_unread` filtre sur `lu = 0`).
- **Comportement attendu** : À qualifier par le mainteneur de l'ERP (état
  « lu » propre à chaque utilisateur, probablement).
- **Étapes de reproduction** : non exécutées (constat en lecture seule).
- **Fichiers et fonctions concernés** : `includes/notifications.php` :
  `notif_mark_read` (ligne 20), `notif_mark_all_read` (ligne 23),
  `notif_get_unread`.
- **Éléments de preuve** : lecture du fichier sur la branche
  `docs/mobile-tablette` (dernier commit touchant le fichier : `e180ce1`).
- **Impact fonctionnel** : notifications diffusées potentiellement non vues
  par une partie des destinataires.
- **Impact technique** : une correction propre supposerait probablement un
  état de lecture par utilisateur (schéma : transverse, accord requis) — À
  vérifier.
- **Impact mobile et tablette** : l'endpoint `POST /notifications/{id}/lue`
  de la feuille de route (lot L1) réutiliserait cette fonction et hériterait
  du défaut.
- **Gravité** : à qualifier
- **Priorité** : À définir
- **Recommandation** : signaler au mainteneur de l'ERP via le chef de
  projet ; ne rien modifier dans le chantier.
- **Dépendances éventuelles** : TRV-015 (API, lot L1).
- **Responsable pressenti** : Non attribué
- **Statut** : Identifié (non corrigé, non transmis)
- **Historique des actions** : 2026-12-26 — Identifié (constat en lecture de
  code lors de la feuille de route de l'API).
  2026-12-28 — L'API mobile (lot L1, MTT-059) ne réutilise pas
  `notif_mark_read` : état de lecture par utilisateur dans la table
  `api_notifications_lues` (DEC-044, migration locale seulement). Le web
  est inchangé : le défaut subsiste côté web. Statut inchangé : Identifié
  (non corrigé, non transmis).
- **Référence commit / PR** : aucune.
- **Résultat des vérifications** : lecture du code uniquement ; aucun test
  d'exécution.

## WEB-012 — Stock d'un autre site lisible par un coordinateur (actions AJAX de `point_journalier.php`)

- **Identifiant** : WEB-012
- **Titre** : actions AJAX `get_bobines_site`, `get_stock_pmma`,
  `get_stock_rivets` de `pages/operations/point_journalier.php` sans
  contrôle du site
- **Date d'identification** : 2026-12-28 (lot L1 de l'API mobile, MTT-059)
- **Module concerné** : points journaliers
- **Écran ou fonctionnalité** : saisie du point journalier (chargement du
  stock du site)
- **Nature** : anomalie d'habilitation constatée en lecture de code (non
  reproduite en exécution sur le web)
- **Description du constat** : les actions `get_bobines_site`
  (l. 864-884), `get_stock_pmma` (l. 888-895) et `get_stock_rivets`
  (l. 923-928) reçoivent un `site_id` sans vérifier qu'il s'agit du site du
  coordinateur : un coordinateur peut lire le stock d'un autre site.
- **Comportement actuel** : d'après le code, stock de n'importe quel site
  renvoyé.
- **Comportement attendu** : À qualifier par le mainteneur de l'ERP
  (coordinateur limité à son site, probablement, comme dans l'API).
- **Étapes de reproduction** : non exécutées (constat en lecture seule).
- **Fichiers et fonctions concernés** : `pages/operations/point_journalier.php`
  l. 864-884, 888-895, 923-928 (`upstream/main` `c26ced4`).
- **Éléments de preuve** : lecture du code ; numéros de ligne vérifiés sur
  la branche `docs/mobile-tablette` le 2026-12-28.
- **Impact fonctionnel** : lecture de données d'un autre site.
- **Impact technique** : à qualifier.
- **Impact mobile et tablette** : aucun ; l'API mobile limite le
  coordinateur à son site (MTT-059).
- **Gravité** : à qualifier
- **Priorité** : À définir
- **Recommandation** : signaler au mainteneur de l'ERP via le chef de
  projet ; ne rien modifier dans le chantier.
- **Dépendances éventuelles** : WEB-013 (même défaut) ; DEC-040.
- **Responsable pressenti** : Non attribué
- **Statut** : Identifié (non corrigé, non transmis)
- **Historique des actions** : 2026-12-28 — Identifié (lot L1 de l'API).
- **Référence commit / PR** : aucune.
- **Résultat des vérifications** : lecture du code uniquement ; aucun test
  d'exécution sur le web.

## WEB-013 — Corrections d'un autre site lisibles par un coordinateur (`get_corrections_coord`)

- **Identifiant** : WEB-013
- **Titre** : action AJAX `get_corrections_coord` de
  `pages/operations/point_journalier.php` sans contrôle du site
- **Date d'identification** : 2026-12-28 (lot L1 de l'API mobile, MTT-059)
- **Module concerné** : points journaliers / corrections de bobines
- **Écran ou fonctionnalité** : corrections demandées par le GSB, côté
  coordinateur
- **Nature** : anomalie d'habilitation constatée en lecture de code (non
  reproduite en exécution sur le web)
- **Description du constat** : l'action `get_corrections_coord`
  (l. 1247-1261) présente le même défaut que WEB-012 : pas de contrôle que
  le site demandé est celui du coordinateur.
- **Comportement actuel** : d'après le code, corrections de n'importe quel
  site renvoyées.
- **Comportement attendu** : À qualifier par le mainteneur de l'ERP.
- **Étapes de reproduction** : non exécutées (constat en lecture seule).
- **Fichiers et fonctions concernés** : `pages/operations/point_journalier.php`
  l. 1247-1261 (`upstream/main` `c26ced4`).
- **Éléments de preuve** : lecture du code ; ligne vérifiée sur la branche
  `docs/mobile-tablette` le 2026-12-28. L'API copie cette lecture avec
  contrôle du site (`@source pages/operations/point_journalier.php:1247-1261@c26ced4`).
- **Impact fonctionnel** : lecture de données d'un autre site.
- **Impact technique** : à qualifier.
- **Impact mobile et tablette** : aucun (API limitée au site du
  coordinateur).
- **Gravité** : à qualifier
- **Priorité** : À définir
- **Recommandation** : signaler au mainteneur via le chef de projet.
- **Dépendances éventuelles** : WEB-012.
- **Responsable pressenti** : Non attribué
- **Statut** : Identifié (non corrigé, non transmis)
- **Historique des actions** : 2026-12-28 — Identifié (lot L1 de l'API).
- **Référence commit / PR** : aucune.
- **Résultat des vérifications** : lecture du code uniquement.

## WEB-014 — `reception_site.php` : entier interpolé dans le SQL

- **Identifiant** : WEB-014
- **Titre** : `pages/reception_site.php` l. 231-233 : `$f_site` (entier
  casté) interpolé dans les requêtes des indicateurs
- **Date d'identification** : 2026-12-28 (lot L1 de l'API mobile, MTT-059)
- **Module concerné** : réceptions
- **Écran ou fonctionnalité** : indicateurs (en attente, réceptionnées,
  litiges)
- **Nature** : dette technique (convention : requêtes paramétrées)
- **Description du constat** : trois requêtes `COUNT(*)` concatènent
  `site_id=$f_site` au lieu de passer un paramètre. La valeur est un entier
  casté : écart de convention, sans injection identifiée.
- **Comportement actuel** : fonctionnel.
- **Comportement attendu** : requêtes paramétrées (convention).
- **Étapes de reproduction** : sans objet.
- **Fichiers et fonctions concernés** : `pages/reception_site.php`
  l. 231-233.
- **Éléments de preuve** : lecture du code, lignes vérifiées sur la branche
  `docs/mobile-tablette` le 2026-12-28.
- **Impact fonctionnel** : aucun.
- **Impact technique** : cohérence des conventions.
- **Impact mobile et tablette** : aucun.
- **Gravité** : faible
- **Priorité** : À définir
- **Recommandation** : signaler au mainteneur via le chef de projet.
- **Dépendances éventuelles** : aucune.
- **Responsable pressenti** : Non attribué
- **Statut** : Identifié (non corrigé, non transmis)
- **Historique des actions** : 2026-12-28 — Identifié (lot L1 de l'API).
- **Référence commit / PR** : aucune.
- **Résultat des vérifications** : lecture du code uniquement.
