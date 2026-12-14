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
