# Registre ARCH — opportunités de modernisation

Opportunités significatives de modernisation architecturale ou technologique
identifiées pendant le chantier (directive complémentaire §14). Une opportunité
n'est jamais engagée sans l'accord du chef de projet.

Statuts autorisés : Identifiée, À investiguer, En cours d'étude, À expérimenter,
À arbitrer, Approuvée, Rejetée, Reportée, Planifiée, En cours
d'implémentation, Implémentée, Validée.

Aucun gain n'est inscrit sans mesure. Un champ inconnu porte « À étudier ».

## Synthèse

| ID | Domaine | Opportunité | Statut | Décision associée | Date |
|---|---|---|---|---|---|
| ARCH-001 | Architecture applicative | Extraire la logique métier des pages vers des services de domaine | Identifiée | DEC-040 (PR d'extraction à proposer, 2026-12-27) | 2026-12-14 |
| ARCH-002 | API | API v1 versionnée au-dessus des services | En cours d'étude | DEC-011 | 2026-12-14 |
| ARCH-003 | Base de données | Outillage de migrations avec table de suivi | Identifiée | — | 2026-12-14 |
| ARCH-004 | Qualité | Socle de tests | Identifiée | — | 2026-12-14 |
| ARCH-005 | Base de données | Fin de la double maintenance PostgreSQL / MySQL | À investiguer | DEC-013 | 2026-12-14 |
| ARCH-006 | Intégrations | Isoler les intégrations derrière un adaptateur | Identifiée | — | 2026-12-14 |
| ARCH-007 | Architecture d'ensemble | Orientation SGI : monolithe modulaire et évolution progressive | En cours d'étude | DEC-012 | 2026-12-14 |

---

## ARCH-001 — Extraire la logique métier des pages vers des services de domaine

- **Identifiant** : ARCH-001
- **Date d'identification** : 2026-12-14
- **Domaine concerné** : architecture applicative
- **Constat actuel** : la logique métier et le SQL vivent majoritairement dans les pages.
- **Éléments de preuve** : 1 560 appels SQL dans `pages/` contre 784 dans
  `includes/` ; 332 actions AJAX définies dans les pages ; 1 503 appels
  `json_response` dans 59 pages.
- **Limitation identifiée** : une interface mobile ne peut pas réutiliser les
  règles métier sans dupliquer le code des pages.
- **Cause technique probable ou vérifiée** : PHP sans framework, pages qui
  traitent à la fois l'affichage et les actions (vérifié par comptage).
- **Solution proposée** : extraire progressivement, par domaine, des services
  appelés à la fois par les pages existantes et par les futurs points d'entrée mobiles.
- **Alternatives étudiées** : À étudier.
- **Technologies envisageables** : PHP 8.2 existant (aucune dépendance nouvelle nécessaire a priori). Hypothèse.
- **Bénéfices attendus** : réutilisation par le mobile et l'API ; testabilité.
- **Gains mesurés** : Aucune mesure à ce jour.
- **Impact fonctionnel** : aucun attendu (refactorisation à comportement constant).
- **Impact technique** : élevé sur les fichiers concernés.
- **Impact mobile et tablette** : prérequis probable d'ARCH-002.
- **Impact web desktop** : risque de régression ; zones de conflit (TRV-011).
- **Impact sur les données** : aucun attendu.
- **Impact sur la sécurité** : À étudier.
- **Impact sur l'exploitation** : aucun attendu.
- **Complexité** : élevée.
- **Coûts estimatifs** : À étudier.
- **Risques** : régressions sans tests (TRV-006) ; double report PG/MySQL (TRV-004).
- **Dépendances** : ARCH-004.
- **Stratégie de migration** : domaine par domaine. À étudier.
- **Stratégie de retour arrière** : À étudier.
- **Priorité** : À étudier.
- **Recommandation** : à confronter aux scénarios de la phase 3.
- **Statut** : Identifiée
- **Décision associée** : aucune ; DEC-040 depuis le 2026-12-27 (voir Historique).
- **Historique** : 2026-12-14 — Identifiée.
  2026-12-27 — Complétée comme **proposition d'amélioration destinée au
  mainteneur de l'ERP** (DEC-040 ; pas de nouvelle fiche, sujet identique).
  Constat de l'analyse d'architecture (lecture du code) : les règles
  d'écriture utiles à l'application (enregistrement du point `save_point`,
  validations, commandes) sont écrites dans les pages et non dans
  `includes/`. Impact : l'API mobile (`api-mobile/v1/`, qui ne modifie aucun
  fichier existant) ne peut pas les réutiliser sans les recopier. Proposition :
  extraire ces règles, une action à la fois, en fonctions partagées de
  `includes/` appelées par la page web et par l'API (`ROADMAP_API_V1.md` § 1
  principe 2, § 6 point 3). Prérequis des lots L2 et suivants de l'API ;
  décision du chef de projet du 2026-12-27 : **proposer au mainteneur une PR
  d'extraction** (DEC-040). Effort : À estimer action par action (non fourni
  par l'analyse). Rien n'est transmis ni appliqué ; statut inchangé
  (Identifiée).

## ARCH-002 — API v1 versionnée au-dessus des services

- **Identifiant** : ARCH-002
- **Date d'identification** : 2026-12-14
- **Domaine concerné** : API
- **Constat actuel** : les échanges se font par actions AJAX propres à chaque
  page, sans contrat versionné.
- **Éléments de preuve** : 332 actions AJAX définies dans les pages.
- **Limitation identifiée** : aucun contrat stable pour un client mobile ou un
  autre système.
- **Cause technique probable ou vérifiée** : absence de couche API (vérifié par lecture).
- **Solution proposée** : une API v1 versionnée, adossée aux services d'ARCH-001.
- **Alternatives étudiées** : À étudier.
- **Technologies envisageables** : prérequis commun à toutes les options
  mobiles : PWA, React Native, Flutter, front Next.js, futur SGI.
- **Bénéfices attendus** : client mobile découplé ; interopérabilité.
- **Gains mesurés** : Aucune mesure à ce jour.
- **Impact fonctionnel** : aucun direct.
- **Impact technique** : nouvelle surface à maintenir et à sécuriser.
- **Impact mobile et tablette** : élevé (socle des écrans mobiles).
- **Impact web desktop** : aucun direct si les pages existantes restent inchangées.
- **Impact sur les données** : aucun attendu.
- **Impact sur la sécurité** : authentification de l'API, CSRF (TRV-001). À étudier.
- **Impact sur l'exploitation** : À étudier.
- **Complexité** : élevée.
- **Coûts estimatifs** : À étudier.
- **Risques** : contrat figé trop tôt.
- **Dépendances** : ARCH-001 ; DEC-011.
- **Stratégie de migration** : À étudier.
- **Stratégie de retour arrière** : À étudier.
- **Priorité** : À étudier.
- **Recommandation** : à confronter aux scénarios de la phase 3.
- **Statut** : En cours d'étude
- **Décision associée** : DEC-011.
- **Historique** : 2026-12-14 — En cours d'étude.
  2026-12-24 — Orientation « application native » donnée par le donneur
  d'ordre (DEC-011) : l'API devient un prérequis de l'application ; sujet
  transverse ouvert : TRV-015 ; cadrage en lecture seule : MTT-007. Statut
  inchangé.
  2026-12-25 — Cadrage MTT-007 produit (`NOTE_CADRAGE_APP_NATIVE.md`, ébauche
  d'endpoints `/api/v1`) ; client retenu : application Flutter (DEC-011),
  écrans d'abord sur données simulées conformes au futur contrat (DEC-026).
  Statut inchangé.

## ARCH-003 — Outillage de migrations avec table de suivi

- **Identifiant** : ARCH-003
- **Date d'identification** : 2026-12-14
- **Domaine concerné** : base de données
- **Constat actuel** : 133 fichiers SQL, migrations jouées à la main, sans table de suivi.
- **Éléments de preuve** : contenu de `sql/` ; TRV-005.
- **Limitation identifiée** : état réel des bases inconnu.
- **Cause technique probable ou vérifiée** : absence d'outil (vérifié par lecture).
- **Solution proposée** : table de suivi des migrations appliquées et procédure d'application.
- **Alternatives étudiées** : À étudier.
- **Technologies envisageables** : À étudier.
- **Bénéfices attendus** : environnements reproductibles.
- **Gains mesurés** : Aucune mesure à ce jour.
- **Impact fonctionnel** : aucun.
- **Impact technique** : moyen.
- **Impact mobile et tablette** : indirect (livraison des lots).
- **Impact web desktop** : indirect.
- **Impact sur les données** : ajout d'une table technique. À étudier.
- **Impact sur la sécurité** : aucun attendu.
- **Impact sur l'exploitation** : procédure de déploiement modifiée.
- **Complexité** : moyenne.
- **Coûts estimatifs** : À étudier.
- **Risques** : écart entre l'inventaire initial et la réalité des bases.
- **Dépendances** : TRV-004 (deux moteurs).
- **Stratégie de migration** : À étudier.
- **Stratégie de retour arrière** : À étudier.
- **Priorité** : À étudier.
- **Recommandation** : À étudier.
- **Statut** : Identifiée
- **Décision associée** : aucune.
- **Historique** : 2026-12-14 — Identifiée.

## ARCH-004 — Socle de tests

- **Identifiant** : ARCH-004
- **Date d'identification** : 2026-12-14
- **Domaine concerné** : qualité
- **Constat actuel** : aucun test automatisé.
- **Éléments de preuve** : absence de suite de tests dans le dépôt ; TRV-006.
- **Limitation identifiée** : aucune protection contre les régressions sur les flux de stock.
- **Cause technique probable ou vérifiée** : vérifiée (aucun test présent).
- **Solution proposée** : tests de caractérisation du point journalier et des
  commandes, puis tests au navigateur automatisé.
- **Alternatives étudiées** : À étudier.
- **Technologies envisageables** : À étudier.
- **Bénéfices attendus** : refactorisations (ARCH-001) et lots mobiles plus sûrs.
- **Gains mesurés** : Aucune mesure à ce jour.
- **Impact fonctionnel** : aucun.
- **Impact technique** : dépendances de développement à introduire (accord requis).
- **Impact mobile et tablette** : sécurise les lots.
- **Impact web desktop** : sécurise la non-régression.
- **Impact sur les données** : base de test dédiée.
- **Impact sur la sécurité** : aucun attendu.
- **Impact sur l'exploitation** : intégration éventuelle en CI.
- **Complexité** : moyenne.
- **Coûts estimatifs** : À étudier.
- **Risques** : tests fragiles sur un code fortement couplé.
- **Dépendances** : MTT-001 (environnement local).
- **Stratégie de migration** : non applicable.
- **Stratégie de retour arrière** : non applicable.
- **Priorité** : À étudier.
- **Recommandation** : À étudier.
- **Statut** : Identifiée
- **Décision associée** : aucune.
- **Historique** : 2026-12-14 — Identifiée.

## ARCH-005 — Fin de la double maintenance PostgreSQL / MySQL

- **Identifiant** : ARCH-005
- **Date d'identification** : 2026-12-14
- **Domaine concerné** : base de données
- **Constat actuel** : deux lignes maintenues en parallèle sur deux dépôts.
- **Éléments de preuve** : `GayeGuy/ERP-EMUCI-V2` `main` et `RUTHAXELLE/stockapp`
  `vps-mysql`, même message de commit le 13/12.
- **Limitation identifiée** : chaque évolution est développée deux fois.
- **Cause technique probable ou vérifiée** : décision D4 (production VPS) en attente. Hypothèse.
- **Solution proposée** : À étudier.
- **Alternatives étudiées** : un seul moteur ; couche d'abstraction SQL ; statu quo.
- **Technologies envisageables** : À étudier.
- **Bénéfices attendus** : suppression du report systématique.
- **Gains mesurés** : Aucune mesure à ce jour.
- **Impact fonctionnel** : À étudier.
- **Impact technique** : élevé.
- **Impact mobile et tablette** : réduit le coût de chaque lot.
- **Impact web desktop** : À étudier.
- **Impact sur les données** : migration de données possible (accord requis).
- **Impact sur la sécurité** : À étudier.
- **Impact sur l'exploitation** : élevé.
- **Complexité** : élevée.
- **Coûts estimatifs** : À étudier.
- **Risques** : migration de données ; rupture de service.
- **Dépendances** : Q-002 ; DEC-013.
- **Stratégie de migration** : À étudier.
- **Stratégie de retour arrière** : À étudier.
- **Priorité** : À étudier.
- **Recommandation** : À étudier.
- **Statut** : À investiguer
- **Décision associée** : DEC-013.
- **Historique** : 2026-12-14 — À investiguer.

## ARCH-006 — Isoler les intégrations derrière un adaptateur

- **Identifiant** : ARCH-006
- **Date d'identification** : 2026-12-14
- **Domaine concerné** : intégrations
- **Constat actuel** : DIGIMMAT via « Brique » et API OptoPlate directe
  (lecture seule, identifiants chiffrés en base) ; GLPI pour les tickets des
  demandes ; Sage (références saisies, sans interface).
- **Éléments de preuve** : `includes/brique.php`, `includes/optoplate_direct.php`.
- **Limitation identifiée** : À étudier.
- **Cause technique probable ou vérifiée** : À étudier.
- **Solution proposée** : un adaptateur par système externe ; premier candidat
  à un service séparé.
- **Alternatives étudiées** : À étudier.
- **Technologies envisageables** : À étudier.
- **Bénéfices attendus** : changement de fournisseur ou de version sans toucher au cœur.
- **Gains mesurés** : Aucune mesure à ce jour.
- **Impact fonctionnel** : aucun attendu.
- **Impact technique** : moyen.
- **Impact mobile et tablette** : indirect.
- **Impact web desktop** : aucun attendu.
- **Impact sur les données** : aucun attendu.
- **Impact sur la sécurité** : gestion des identifiants d'intégration. À étudier.
- **Impact sur l'exploitation** : À étudier.
- **Complexité** : À étudier.
- **Coûts estimatifs** : À étudier.
- **Risques** : À étudier.
- **Dépendances** : Q-008.
- **Stratégie de migration** : À étudier.
- **Stratégie de retour arrière** : À étudier.
- **Priorité** : À étudier.
- **Recommandation** : À étudier.
- **Statut** : Identifiée
- **Décision associée** : aucune.
- **Historique** : 2026-12-14 — Identifiée.

## ARCH-007 — Orientation SGI : monolithe modulaire et évolution progressive

- **Identifiant** : ARCH-007
- **Date d'identification** : 2026-12-14
- **Domaine concerné** : architecture d'ensemble
- **Constat actuel** : monolithe PHP sans framework (environ 87 000 lignes PHP,
  90 fichiers dans `pages/`, 37 dans `includes/`, 17 rôles).
- **Éléments de preuve** : comptages du 2026-12-14 ; 95 transactions dans les
  pages, 64 `FOR UPDATE`.
- **Limitation identifiée** : À étudier.
- **Cause technique probable ou vérifiée** : À étudier.
- **Solution proposée** : **Hypothèse de travail, non recommandée
  définitivement, à confronter aux scénarios A à F en phase 3 avec la matrice
  DEC-010.** Piste : monolithe modulaire, évolution progressive (strangler fig).
  Microservices non justifiés à ce stade pour le cœur
  opérations-stock-bobines-inventaires-commandes, en raison d'invariants
  transactionnels forts (64 `FOR UPDATE`, 95 transactions dans les pages).
  Isolables plus tard : intégrations, notifications, reporting/BI, documents.
- **Alternatives étudiées** : scénarios A à F de la directive complémentaire §7 (à étudier en phase 3).
- **Technologies envisageables** : À étudier.
- **Bénéfices attendus** : À étudier.
- **Gains mesurés** : Aucune mesure à ce jour.
- **Impact fonctionnel** : À étudier.
- **Impact technique** : À étudier.
- **Impact mobile et tablette** : À étudier.
- **Impact web desktop** : À étudier.
- **Impact sur les données** : À étudier.
- **Impact sur la sécurité** : À étudier.
- **Impact sur l'exploitation** : À étudier.
- **Complexité** : À étudier.
- **Coûts estimatifs** : À étudier.
- **Risques** : À étudier.
- **Dépendances** : Q-007 ; DEC-010 ; DEC-012.
- **Stratégie de migration** : À étudier.
- **Stratégie de retour arrière** : À étudier.
- **Priorité** : À étudier.
- **Recommandation** : aucune recommandation définitive avant la phase 3.
- **Statut** : En cours d'étude
- **Décision associée** : DEC-012.
- **Historique** : 2026-12-14 — En cours d'étude.
