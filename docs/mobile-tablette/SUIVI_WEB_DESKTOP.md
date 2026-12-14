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
- **Référence commit / PR** : aucune.
- **Résultat des vérifications** : constat par capture automatisée (Chromium,
  simulation de viewport) le 2026-12-14 ; cause confirmée par la QA dans le
  code le 2026-12-14 (lignes ci-dessus). Aucune correction ; conséquence
  fonctionnelle non vérifiée.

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
- **Référence commit / PR** : aucune.
- **Résultat des vérifications** : constat par capture automatisée (Chromium,
  simulation de viewport) le 2026-12-14 ; contrôlé par la QA le 2026-12-14 sur
  `05_reception_site_liste_1440.png`. Mécanisme du rognage non analysé.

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
