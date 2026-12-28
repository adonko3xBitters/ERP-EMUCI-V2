# Questions ouvertes

Statuts : Ouverte, Partiellement répondue, Répondue, Sans objet. Les questions
sont posées au chef de projet par lots, via l'outil de questions interactives
(DEC-006). Une réponse est consignée dans la fiche avec sa date ; l'identifiant
n'est jamais réutilisé.

Note du 2026-12-14 : statut « Partiellement répondue » ajouté, pour une question
dont une partie seulement a reçu une réponse ; les parties restantes sont
listées dans la fiche.

## Synthèse

| ID | Sujet | Destinataire pressenti | Statut | Date |
|---|---|---|---|---|
| Q-001 | Environnement réel des utilisateurs | Chef de projet | Ouverte | 2026-12-14 |
| Q-002 | Ligne de production et avenir de PostgreSQL | Chef de projet / collaborateur web | Ouverte | 2026-12-14 |
| Q-003 | Collaborateur web et circuit de PR | Chef de projet | Partiellement répondue | 2026-12-14 |
| Q-004 | État des secrets exposés | Chef de projet / collaborateur web | Ouverte | 2026-12-14 |
| Q-005 | Double authentification et MDM | Chef de projet | Ouverte | 2026-12-14 |
| Q-006 | Appareils, réseau et utilisateurs terrain | Chef de projet / métier | Ouverte | 2026-12-14 |
| Q-007 | Modules SGI à venir | Chef de projet / direction | Ouverte | 2026-12-14 |
| Q-008 | État des intégrations | Chef de projet / responsables des intégrations | Ouverte | 2026-12-14 |
| Q-009 | Application native : technologie, plateformes, hors ligne et périmètre | Chef de projet / donneur d'ordre | Partiellement répondue (2026-12-25) | 2026-12-24 |
| Q-010 | Rôle de GayeGuy dans l'extraction des services et l'API `/api/v1` | Chef de projet / collaborateur web | Ouverte | 2026-12-25 |
| Q-011 | Budget de l'application native | Chef de projet / donneur d'ordre | Ouverte | 2026-12-25 |
| Q-012 | Ordre 9h → 13h → 18h imposé dans la saisie du point du jour ? | Chef de projet | Répondue (2026-12-26, DEC-035 ; côté serveur : Q-013) | 2026-12-26 |
| Q-013 | API `/api/v1` : décisions de la feuille de route `ROADMAP_API_V1.md` (§ 6) | Chef de projet / mainteneur de l'ERP | Partiellement répondue (complétée le 2026-12-27 : points 11, 12 et 13 ; point 13 répondu le 2026-12-28, DEC-043) | 2026-12-26 |
| Q-014 | Profils supplémentaires de l'application : confirmer D3 (DEC-039), les arbitrages de l'orchestrateur (DEC-038) et les écarts de libellé | Chef de projet | Partiellement répondue (2026-12-27 : points 1 et 3 ; points 2 et 4 ouverts) | 2026-12-27 |

---

## Q-001 — Environnement réel des utilisateurs

- **Question** : où travaillent réellement les utilisateurs (Render/Neon, VPS
  MySQL, les deux) ? Quelle URL ? Combien de sites sont en service ?
- **Date** : 2026-12-14
- **Destinataire pressenti** : chef de projet
- **Impact sur le chantier** : détermine la ligne sur laquelle livrer en premier,
  la pertinence de TRV-010 (Render free) et les conditions de recette.
- **Statut** : Ouverte
- **Historique** : 2026-12-14 — Posée au chef de projet : environnement réel
  inconnu de lui à ce jour ; reste ouverte, à poser à l'équipe. Sans effet sur
  la phase 1 : elle mesure la ligne PostgreSQL (`main` de GayeGuy), suffisante
  pour l'interface puisque les écrans sont communs aux deux lignes.
  2026-12-24 — Impact élargi par l'orientation « application native »
  (DEC-011) : une application native doit appeler une API sur un serveur
  désigné ; l'environnement réel conditionne donc aussi la cible de l'API
  (TRV-015, Q-009). Toujours ouverte.
  2026-12-25 — Reprise par la note de cadrage MTT-007 (serveur cible de l'API :
  Render/PostgreSQL ou VPS MySQL ; ligne de l'API) ; à traiter avec Q-009.
  Toujours ouverte.
  2026-12-26 — Reprise par la feuille de route `ROADMAP_API_V1.md` (§ 6,
  point 10 ; Q-013) : environnement de recette de l'API au-delà du Docker
  local, et qui déploie. Toujours ouverte.

## Q-002 — Ligne de production et avenir de PostgreSQL

- **Question** : la branche `vps-mysql` de `RUTHAXELLE/stockapp` est-elle la
  ligne de production ? PostgreSQL est-il appelé à disparaître ?
- **Date** : 2026-12-14
- **Destinataire pressenti** : chef de projet, collaborateur web
- **Impact sur le chantier** : coût de report de chaque lot (TRV-004, RSK-001),
  décision DEC-013, opportunité ARCH-005.
- **Statut** : Ouverte

## Q-003 — Collaborateur web et circuit de PR

- **Question** : le collaborateur web est-il GayeGuy ? Accepte-t-il des PR
  depuis le fork, avec quelle relecture ? Qui reporte nos lots sur la ligne MySQL ?
- **Date** : 2026-12-14
- **Destinataire pressenti** : chef de projet
- **Impact sur le chantier** : faisabilité de la livraison (RSK-004), stratégie
  de branches (DEC-004), coordination des zones de conflit (TRV-011).
- **Réponse partielle (2026-12-14)** : le collaborateur web est **GayeGuy**.
  Restent ouverts : accepte-t-il des PR depuis le fork, avec quelle relecture ?
  Qui reporte nos lots sur la ligne MySQL ?
- **Statut** : Partiellement répondue
- **Historique** : 2026-12-14 — Partiellement répondue par le chef de projet
  (identité du collaborateur web : GayeGuy) ; circuit de PR et report sur la
  ligne MySQL toujours ouverts.
  2026-12-24 — Coordination devenue nécessaire : GayeGuy a poussé dans
  `upstream/main`, les 21 et 23/12, une adaptation téléphone (menu en tiroir,
  listes en cartes, fenêtres adaptées ; `templates/header.php`,
  `includes/groupes_config.php` et une vingtaine de pages modifiés ; tablette
  non visée explicitement). Points à traiter avec lui (étape 4 de DEC-019) :
  partage des rôles entre son adaptation web et le chantier (application
  native, DEC-011) ; acceptation de PR depuis le fork et relecture ; conflits
  sur `header.php` et `groupes_config.php` (TRV-011) ; report sur la ligne
  MySQL. Risque associé : RSK-011. Statut inchangé : Partiellement répondue.

## Q-004 — État des secrets exposés

- **Question** : le mot de passe administrateur par défaut a-t-il été changé ?
  L'ancien secret Railway présent dans l'historique Git a-t-il été révoqué ?
- **Date** : 2026-12-14
- **Destinataire pressenti** : chef de projet, collaborateur web
- **Impact sur le chantier** : condition préalable à l'ouverture terrain
  (TRV-002, RSK-005). Ne jamais recopier ces secrets dans la documentation.
- **Statut** : Ouverte

## Q-005 — Double authentification et MDM

- **Question** : pour quels comptes la double authentification est-elle
  attendue ? Les téléphones sont-ils gérés par un MDM ?
- **Date** : 2026-12-14
- **Destinataire pressenti** : chef de projet
- **Impact sur le chantier** : cadrage de TRV-012, délai d'inactivité (TRV-007),
  choix de technologie mobile (DEC-011).
- **Statut** : Ouverte
- **Historique** : 2026-12-25 — Reprise par la note de cadrage MTT-007 :
  distribution par MDM, verrouillage local de l'application, double
  authentification ; la technologie est désormais tranchée (Flutter,
  DEC-011). Toujours ouverte.

## Q-006 — Appareils, réseau et utilisateurs terrain

- **Question** : quels appareils réels sont utilisés ? Quel réseau sur les
  sites ? Téléphones personnels ou fournis ? Combien d'utilisateurs par rôle ?
- **Date** : 2026-12-14
- **Destinataire pressenti** : chef de projet, métier
- **Impact sur le chantier** : largeurs prioritaires de MTT-002, besoin de mode
  hors ligne, poids des pages (TRV-008), choix DEC-011.
- **Statut** : Ouverte
- **Historique** : 2026-12-24 — Avec l'orientation « application native »
  (DEC-011), la répartition Android / iOS du parc devient déterminante pour le
  choix technologique ; volet traité avec Q-009. Toujours ouverte.
  2026-12-25 — Plateforme fixée sans attendre le parc réel : Android d'abord
  (DEC-024). Parc d'appareils et réseau terrain des 21 sites restent à
  connaître (note de cadrage MTT-007, besoin hors ligne). Toujours ouverte.

## Q-007 — Modules SGI à venir

- **Question** : quels modules SGI sont prévus, avec quelle échéance, quelle
  équipe et quelles compétences disponibles ?
- **Date** : 2026-12-14
- **Destinataire pressenti** : chef de projet, direction
- **Impact sur le chantier** : DEC-012, ARCH-007, critère « compétences » de DEC-010.
- **Statut** : Ouverte

## Q-008 — État des intégrations

- **Question** : quel est l'état et qui sont les responsables des intégrations
  DIGIMMAT, GLPI et Sage X3 ?
- **Date** : 2026-12-14
- **Destinataire pressenti** : chef de projet, responsables des intégrations
- **Impact sur le chantier** : ARCH-006, contraintes de l'API (ARCH-002).
- **Statut** : Ouverte

## Q-009 — Application native : technologie, plateformes, hors ligne et périmètre

- **Question** : pour l'application native demandée par le donneur d'ordre
  (DEC-011, 2026-12-24) :
  1. quelle technologie (Flutter, React Native, natif Kotlin + Swift, …) et
     avec quelles compétences disponibles pour la maintenir ?
  2. quelles plateformes cibles (Android, iOS, les deux), d'après le parc réel
     (Q-006) ; téléphones et tablettes ?
  3. quel besoin hors ligne (consultation seule, saisie différée du point
     journalier ou de la réception, aucun) ?
  4. quel mode de distribution (magasins d'applications, MDM — Q-005) ?
  5. le cahier des charges v3.0 (§11) range l'application native hors
     périmètre : l'orientation du donneur d'ordre vaut-elle avenant au
     périmètre ?
- **Date** : 2026-12-24
- **Destinataire pressenti** : chef de projet, donneur d'ordre
- **Impact sur le chantier** : DEC-011 (choix technologique), TRV-015 (API pour
  l'application native, authentification par jeton), ARCH-002, RSK-013,
  cadrage MTT-007. Liens : Q-001 (serveur cible de l'API), Q-005, Q-006.
- **Réponses partielles (2026-12-25, chef de projet, outil de questions)** :
  - point 1 : technologie **Flutter** (DEC-011) ; développement et maintenance
    par notre chantier (DEC-024) ;
  - point 2 : **Android d'abord**, téléphone et tablette (DEC-024) ;
  - périmètre V1 : élargi au coordinateur de site, au livreur et au magasinier
    (DEC-023) ;
  - point 5 : pas de réponse sur la valeur d'avenant ; le chef de projet
    décide d'avancer sans confirmation écrite préalable, échéance V1 au
    2027-01-04 (DEC-022, risque RSK-014).
- **Parties restantes** (reprises de la note de cadrage
  `NOTE_CADRAGE_APP_NATIVE.md`, § 12) :
  - point 3 : hors ligne requis ? (la note propose pour la V1 le niveau 1 +
    brouillon local : proposition, non validée) ;
  - point 4 : distribution (Play Store, distribution privée, MDM — Q-005) ;
  - point 5 : confirmation du changement de périmètre par le donneur d'ordre ;
  - parc d'appareils et réseau terrain des 21 sites (Q-006) ;
  - serveur cible de l'API (Render/PostgreSQL ou VPS MySQL) et ligne de l'API
    (Q-001, Q-002) ;
  - sécurité : verrouillage local de l'application, double authentification
    (Q-005) ;
  - rôle de GayeGuy dans l'extraction (Q-010) ; budget (Q-011).
- **Statut** : Partiellement répondue
- **Historique** : 2026-12-24 — créée ; à poser par lot via l'outil de
  questions interactives (DEC-006), de préférence après la note de cadrage
  (MTT-007).
  2026-12-25 — Ouverte → Partiellement répondue (réponses ci-dessus) ; note de
  cadrage MTT-007 produite ; Q-010 et Q-011 créées pour les questions
  restantes sans fiche existante.

## Q-010 — Rôle de GayeGuy dans l'extraction des services et l'API `/api/v1`

- **Question** : quel rôle le collaborateur web (GayeGuy) prend-il dans
  l'extraction des services métier (point journalier, réception, commandes)
  et dans la réalisation de l'API `/api/v1` côté ERP (TRV-015) : réalisation,
  relecture, simple information ?
- **Date** : 2026-12-25
- **Destinataire pressenti** : chef de projet, collaborateur web
- **Impact sur le chantier** : faisabilité et délai de l'API (TRV-015,
  RSK-015), conflits sur les zones très retouchées (TRV-011, RSK-002,
  RSK-011), circuit de PR (Q-003, RSK-004).
- **Statut** : Ouverte
- **Historique** : 2026-12-25 — créée (question restante de la note de
  cadrage MTT-007).
  2026-12-26 — Feuille de route `ROADMAP_API_V1.md` rédigée pour être
  partagée avec le mainteneur de l'ERP (hypothèse de calendrier : relecture
  de chaque PR par le mainteneur sous 2–3 jours ouvrés) ; décisions
  techniques à arbitrer avec lui regroupées en Q-013. Non transmise ;
  toujours ouverte.

## Q-011 — Budget de l'application native

- **Question** : quel budget est prévu pour l'application native ?
- **Date** : 2026-12-25
- **Destinataire pressenti** : chef de projet, donneur d'ordre
- **Impact sur le chantier** : distribution (Q-009, point 4), appareils de
  test, hébergement de l'API (Q-001, RSK-006). Postes de dépense précis : À
  compléter.
- **Statut** : Ouverte
- **Historique** : 2026-12-25 — créée (question restante de la note de
  cadrage MTT-007).

## Q-012 — Ordre 9h → 13h → 18h imposé dans la saisie du point du jour ?

- **Question** : faut-il imposer l'ordre 9h → 13h → 18h dans la saisie du
  point du jour de l'application ? Aujourd'hui l'application `emuci-mobile`
  ne l'impose pas.
- **Date** : 2026-12-26
- **Destinataire pressenti** : chef de projet (règle métier, décision du chef
  de projet)
- **Impact sur le chantier** : écran du point du jour du coordinateur
  (MTT-012) ; règle métier à aligner sur l'ERP et sur le futur contrat
  `/api/v1` (TRV-015). Comportement de l'ERP sur ce point : À vérifier.
- **Statut** : Répondue (2026-12-26, pour l'application ; côté serveur : Q-013)
- **Historique** : 2026-12-26 — créée.
  2026-12-26 — Complétée par la feuille de route `ROADMAP_API_V1.md` (§ 6,
  point 7 ; Q-013) : selon l'analyse de l'architect, l'ordre 9h → 13h → 18h
  et la journée sans production bloquant 9h/13h sont absents de l'ERP.
  Question complémentaire, côté serveur : règle placée dans la fonction
  partagée, donc aussi sur le web (change le desktop : accord requis,
  recommandation de l'architect), ou dans l'API seule (écart web/app
  accepté) ? Toujours ouverte.
  2026-12-26 — Répondue pour l'application par le chef de projet (outil de
  questions) : ordre 9h → 13h → 18h imposé dans l'app ; journée sans
  production qui bloque ensuite 9h/13h ; point rejeté = fait (DEC-035). Le
  placement côté serveur reste à arbitrer avec le mainteneur de l'ERP
  (Q-013, RSK-019). Statut → Répondue.

## Q-013 — API `/api/v1` : décisions de la feuille de route (§ 6)

- **Question** : arbitrer les décisions du § 6 de `ROADMAP_API_V1.md`
  (recommandations de l'architect entre parenthèses ; aucune n'est prise) :
  1. routage (contrôleur unique `api/v1/index.php`, sans toucher Dockerfile ni
     serveur web ; alternative : script de routage + règle Nginx) ;
  2. mode API sans session (constante `API_MODE` avant `session.php` :
     composant partagé modifié) ;
  3. extraction des règles métier des pages vers `includes/` (une action à la
     fois, la page web garde messages et format) ;
  4. authentification (option B : jeton d'accès 15 min + jeton de
     rafraîchissement opaque avec rotation ; table `api_tokens` : schéma) ;
  5. idempotence (table `api_idempotence`, purge 48 h : schéma) ;
  6. point rejeté : l'ERP bloque les autres points du site tant qu'un point
     rejeté n'est pas corrigé et validé, l'app le considère « fait »
     (recommandation de l'architect : garder la règle ERP et aligner l'app).
     **À réarbitrer** : le chef de projet avait décidé « rejeté = fait » côté
     app le 26/12/2026 ;
  7. ordre des créneaux et journée sans production côté serveur : web aussi ou
     API seule (détail en Q-012) ;
  8. écarts commandes (`notes_livraison` : oui, colonne existante ;
     « signaler » une bobine : notification au GSB ; PEC : hors V1 ;
     MTT-017 à MTT-022) ;
  9. rôles API V1 (coordinateur de site, magasinier d'entrepôt, livreur,
     admin pour les tests ; les autres renvoyés vers le web) ;
  10. environnement de recette au-delà du Docker local et qui déploie (Q-001).
- **Date** : 2026-12-26
- **Destinataire pressenti** : chef de projet, mainteneur de l'ERP
- **Impact sur le chantier** : démarrage du lot L0 (décisions 1 à 5) et du lot
  L2 (décisions 6 et 7) de la feuille de route ; TRV-015 ; règles métier
  partagées web/app ; Q-010 (rôle du mainteneur), Q-012, Q-001.
- **Statut** : Partiellement répondue (point 13 répondu le 2026-12-28, DEC-043)
- **Historique** : 2026-12-26 — créée à partir du § 6 de `ROADMAP_API_V1.md`
  (architect : STATUS READY) ; non transmise.
  2026-12-27 — Complétée (§ 6 de la feuille de route) : point 9 à revoir,
  l'application couvre désormais neuf profils (DEC-038) ; point 11 ajouté :
  révision d'une décision du GSB sur le stock du matin — la démonstration
  restaure le stock et retire la correction, l'ERP non (MTT-035) ; point 12
  ajouté : enrichir la synthèse des sites (import présent, point 18h validé,
  MTT-036). Statut inchangé : Ouverte.
  2026-12-27 — Complétée par la relecture de sécurité de l'API L0 : point 13
  ajouté (question M-1) — fenêtre de grâce de 10 à 30 s pour un
  rafraîchissement rejoué ; aujourd'hui toute la session est révoquée, et
  l'application devra sérialiser ses rafraîchissements
  (`ROADMAP_API_V1.md` § 6 point 13). Statut inchangé : Ouverte.
  2026-12-28 — **Point 13 répondu** par le chef de projet : rotation
  stricte (pas de fenêtre de grâce), application prudente (une seule
  requête de renouvellement à la fois) — DEC-043 ; implémenté côté
  application (MTT-058). Autres points : inchangés. Statut : Ouverte →
  Partiellement répondue.

## Q-014 — Profils supplémentaires : confirmations attendues du chef de projet

- **Question** : confirmer ou corriger les choix faits lors de
  l'implémentation des six profils supplémentaires (DEC-038) :
  1. D3 (DEC-039) : point 18h sans écart validé et stock déduit une fois ;
     avec écart, attente du superviseur sans déduction ; déduction à la
     validation du superviseur. Effet visible : le stock du coordinateur
     reste inchangé jusqu'à la validation ;
  2. arbitrages de l'orchestrateur : décision globale valider / rejeter des
     commandes par le superviseur (ligne par ligne en P2) ; visas du PDG
     limités aux demandes internes et aux FEB à l'étape `dg` ; achats limités
     à la file des FEB, à la prise en charge et à la restitution ;
  3. libellé « Écart autorisé » dans l'application au lieu de « Avec écart »
     (ERP) — MTT-034 ;
  4. libellé FEB « Visa Direction Générale » (application) contre
     « Visa PDG » (ERP) — à vérifier, MTT-046.
- **Date** : 2026-12-27
- **Destinataire pressenti** : chef de projet
- **Impact sur le chantier** : comportement de la démonstration du
  2027-01-04 ; contrat `/api/v1` (TRV-015) ; MTT-033 à MTT-047.
- **Réponses** (chef de projet, 2026-12-27, outil de questions interactives) :
  - point 1 (D3) : « Oui, comme l'ERP » — le stock du coordinateur baisse
    quand le superviseur valide un point 18h avec écart, et non plus à la
    soumission. DEC-039 → Validée ;
  - point 3 : libellé « Écart autorisé » retenu dans l'application (au lieu
    de « Avec écart », que les testeurs prenaient pour « rien n'est fait »).
    Consigné dans DEC-038 (historique) et MTT-034.
- **Parties restantes** : point 2 (arbitrages de l'orchestrateur) ; point 4
  (libellé « Visa Direction Générale », MTT-046).
- **Statut** : Partiellement répondue
- **Historique** : 2026-12-27 — créée ; à poser par l'outil de questions
  interactives (DEC-006), non posée à la date de création.
  2026-12-27 — Points 1 et 3 posés et répondus (voir Réponses) ; points 2 et
  4 restent ouverts. Statut : Ouverte → Partiellement répondue.
