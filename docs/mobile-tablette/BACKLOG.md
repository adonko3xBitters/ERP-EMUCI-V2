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
| MTT-008 | Application Flutter : installation du SDK, squelette du dépôt `emuci-mobile`, architecture de l'application | App V1 | À fixer | DEC-011, DEC-025 | Réalisé (2026-12-25/26) |
| MTT-009 | Spécification UX des écrans V1 (coordinateur, livreur, magasinier) | App V1 | À fixer | MTT-007, DEC-023 | En cours (aucune preuve de clôture consignée) |
| MTT-010 | Thème et composants de base de l'application | App V1 | À fixer | MTT-008, MTT-009 | Réalisé (QA PASS, lot 1) |
| MTT-011 | Couche d'accès aux données conforme au futur `/api/v1`, données simulées et authentification simulée | App V1 | À fixer | MTT-008 ; TRV-015 (branchement réel) | Réalisé pour les données simulées (QA PASS, lot 1) ; branchement réel : MTT-023 |
| MTT-012 | Écrans du coordinateur de site | App V1 | À fixer | MTT-009, MTT-010, MTT-011 | Réalisé (QA PASS, simulation ; appareil réel non essayé) |
| MTT-013 | Écrans du livreur et du magasinier (préparation, expédition, livraison) | App V1 | À fixer | MTT-009, MTT-010, MTT-011 | Réalisé (QA PASS, simulation ; appareil réel non essayé) |
| MTT-014 | Scan (bobines, préparation, livraison) | App V1 | À fixer | MTT-013 | À tester (implémenté ; essai sur appareil réel requis) |
| MTT-015 | Hors ligne niveau 1 et brouillon local | App V1 | À fixer | MTT-011, MTT-012 ; Q-009 | En cours (brouillon local du point du jour réalisé) |
| MTT-016 | Production de l'APK Android | App V1 | À fixer | MTT-008 ; RSK-016 | À tester (APK v1 à v6 et APK de test produits ; essais sur téléphone réel PASS v6 et APK de test le 2026-12-26 ; APK test.7 et test.8 PASS sur téléphone réel le 2026-12-27 ; points non vérifiés, tablette non essayée ; test.8 à partager au groupe IT par le chef de projet, non confirmé ; APK test.9 PASS sur téléphone réel le 2026-12-27, à partager par le chef de projet à la place de test.8, non confirmé ; APK test.10 installée sur le S23 le 2026-12-28, essai sur appareil PASS en passe 2, à partager par le chef de projet, non confirmé) |
| MTT-017 | Écart app/ERP — enlèvement : autorisation N+1, photos des bons de sortie, contrôle du scan côté serveur | App V1 / API | À fixer | TRV-015 | À faire |
| MTT-018 | Écart app/ERP — observations de livraison non enregistrées par l'action `livrer` de l'ERP | App V1 / API | À fixer | TRV-015 | À faire |
| MTT-019 | Écart app/ERP — « Signaler » une bobine non attendue : local seulement | App V1 / API | À fixer | TRV-015 | À faire |
| MTT-020 | Écart app/ERP — préparation partielle (préparer par ligne) non gérée | App V1 / API | À fixer | TRV-015 | À faire |
| MTT-021 | Écart app/ERP — endommagements simplifiés dans le point du jour | App V1 / API | À fixer | TRV-015 | À faire |
| MTT-022 | Écart app/ERP — prise en charge (PEC) non traitée | App V1 / API | À fixer | TRV-015 ; DEC-023 (périmètre) | À faire |
| MTT-023 | Branchement de l'application sur `/api/v1` (`HttpRepository` non implémenté) | App V1 / API | À fixer | TRV-015, MTT-011 | En cours (2026-12-28 : L0 MTT-058 et L1 MTT-059 réalisés, essai sur appareil PASS le même jour ; écritures L2+ à faire) |
| MTT-024 | Vérification tablette sur émulateur Android | App V1 | À fixer | MTT-016 ; licence éventuelle à accepter par le chef de projet | À faire |
| MTT-025 | Clé de signature de publication de l'APK | App V1 | À fixer | MTT-016 ; RSK-020 ; décision du chef de projet | À faire |
| MTT-026 | Son, vibration et bip au scan à vérifier à l'oreille sur appareil réel | App V1 | À fixer | MTT-014 ; DEC-032 | À faire |
| MTT-027 | « 0,1 » affiché « 0, 1 » (police) | App V1 | À fixer (sévérité basse) | MTT-010 | À faire |
| MTT-028 | Icône du magasinier dupliquée | App V1 | À fixer (sévérité basse) | MTT-013 | À faire |
| MTT-029 | Écran opaque du verrou visible sur le volet de notifications et en écran partagé | App V1 | À fixer (sévérité basse) | DEC-030 | À faire |
| MTT-030 | Observateur de navigation absent des branches du shell | App V1 | À fixer (sévérité basse, futur) | MTT-008 | À faire |
| MTT-031 | Message M20 « le superviseur la confirmera » à revérifier avec l'API réelle | App V1 / API | À fixer | DEC-031 ; MTT-023 | À faire |
| MTT-032 | Écart mock/ERP (H8) : déduction du stock à la soumission (mock) au lieu de la validation (ERP) | App V1 / API | À fixer (sévérité basse) | MTT-011 ; MTT-023 | Réalisé (2026-12-27, D3 — DEC-039, Validée le 2026-12-27, Q-014) |
| MTT-033 | Application : six profils supplémentaires (superviseur d'opération, GSB, gestionnaire d'opération, gestionnaire de stock, superviseur achat, lecteur/PDG) | App V1 | À fixer | DEC-038, DEC-039 ; MTT-011 | Réalisé (2026-12-27 : 662 tests verts, revue PASS, QA sur téléphone réel PASS ; commits poussés le 2026-12-27, `6cdea1f..94d899e`) |
| MTT-034 | Libellé « Écart autorisé » (application) au lieu de « Avec écart » (ERP) — à valider | App V1 | À fixer | MTT-033 ; Q-014 | Réalisé (2026-12-27 : libellé retenu par le chef de projet, Q-014) |
| MTT-035 | Révision d'une décision du GSB : la démonstration restaure le stock et retire la correction, l'ERP non | App V1 / API | À fixer | MTT-033 ; TRV-015 ; Q-013 | À faire (à trancher pour l'API v1) |
| MTT-036 | Sud/Est : écran Sites « À valider » contre Stock matin « Action impossible » | App V1 / API | À fixer | MTT-033 ; TRV-015 | Réalisé (2026-12-27, commit `373e5ae` poussé le 2026-12-27, 669 tests verts, revue PASS ; QA ciblée PASS ; QA sur téléphone réel PASS, APK n°9 ; contrat API : `stock_raison_impossible`) |
| MTT-037 | « Conforme (automatique) » affiché après une validation manuelle | App V1 | À fixer | MTT-033 | Réalisé (2026-12-27, commit `373e5ae` poussé le 2026-12-27, 669 tests verts, revue PASS ; QA ciblée PASS ; QA sur téléphone réel PASS, APK n°9) |
| MTT-038 | Message « Indiquez un commentaire » restant après enregistrement | App V1 | À fixer | MTT-033 | Réalisé (2026-12-27, commit `373e5ae` poussé le 2026-12-27, 669 tests verts, revue PASS ; QA ciblée PASS ; QA sur téléphone réel PASS, APK n°9) |
| MTT-039 | Couleur de « Écart autorisé » différente entre Stock matin et Sites | App V1 | À fixer | MTT-033 | Réalisé (2026-12-27, commit `373e5ae` poussé le 2026-12-27, 669 tests verts, revue PASS ; QA ciblée PASS ; QA sur téléphone réel PASS, APK n°9) |
| MTT-040 | Encadré de confirmation en couleur d'avertissement (composant partagé) | App V1 | À fixer | MTT-033 | Réalisé (2026-12-27, commit `373e5ae` poussé le 2026-12-27, 669 tests verts, revue PASS ; QA ciblée PASS ; QA sur téléphone réel PASS, APK n°9) |
| MTT-041 | Réponse du coordinateur masquée en cas de second réajustement | App V1 | À fixer | MTT-033 | À faire |
| MTT-042 | Simulateur : lectures de commandes non gardées par rôle | App V1 | À fixer | MTT-033 ; MTT-011 | À faire |
| MTT-043 | Magasinier et livreur : droit technique d'écriture sur points et réceptions (hérité, non utilisé) | App V1 | À fixer | MTT-033 | À faire |
| MTT-044 | Superviseur : barre du bas à 3 destinations directes + « Plus » sur 360–412 dp | App V1 | À fixer | MTT-033 ; DEC-027 | À faire |
| MTT-045 | Données de démonstration construites au démarrage ; date du stock figée après minuit | App V1 | À fixer | MTT-033 ; MTT-011 | À faire |
| MTT-046 | Libellé FEB « Visa Direction Générale » (application) contre « Visa PDG » (ERP) — à vérifier | App V1 | À fixer | MTT-033 ; Q-014 | À faire |
| MTT-047 | Achats : section « En validation » limitée à l'acheteur (ERP : admin) | App V1 / API | À fixer | MTT-033 | À faire |
| MTT-048 | Date du point 18h : synthèse des sites (dernier point envoyé avant la date) contre fiche du stock du matin (veille) | App V1 / API | À fixer | MTT-036 ; TRV-015 | À faire |
| MTT-049 | Commentaire du GSB vide après enregistrement (aide « Obligatoire… ») : ressaisie en cas de révision — à confirmer | App V1 | À fixer | MTT-038 | Réalisé (2026-12-27, commits `b9b5ecd` et `5ea25ca` poussés le 2026-12-28, 685 tests verts, QA PASS, revue PASS ; essai sur appareil PASS le 2026-12-28, APK n°10) |
| MTT-050 | Accueil des profils de consultation : « Points du jour : 0 » et « Engins aujourd'hui : 0 » sur l'appareil, valeurs non nulles en tests simulés — à investiguer | App V1 | À fixer | MTT-033 | Réalisé (2026-12-27, commits `b9b5ecd` et `5ea25ca` poussés le 2026-12-28, 685 tests verts, QA PASS, revue PASS ; essai sur appareil PASS le 2026-12-28, APK n°10) |
| MTT-051 | Tests à ajouter : écran Sites à 200 % avec « Action impossible » ; couleur de l'encadré « Décision enregistrée » | App V1 | À fixer (sévérité basse) | MTT-036 ; MTT-040 | Réalisé (2026-12-27, commits `b9b5ecd` et `5ea25ca` poussés le 2026-12-28, 685 tests verts, QA PASS, revue PASS) |
| MTT-052 | Rangement : import mutuel entre l'écran Sites et l'écran de synthèse d'un site ; style du texte de raison | App V1 | À fixer (sévérité basse) | MTT-036 | Réalisé (2026-12-27, commits `b9b5ecd` et `5ea25ca` poussés le 2026-12-28, 685 tests verts, QA PASS, revue PASS) |
| MTT-053 | Garde anti-double envoi du GSB levée à tort si la relecture renvoie une copie de cache antérieure à la décision | App V1 (lot HTTP) | À fixer (sévérité basse) | MTT-049 ; MTT-023 | À faire |
| MTT-054 | API mobile v1 — L0 socle + authentification (`api-mobile/v1/`, branche `feature/mobile-api`) | API | À fixer | TRV-015 ; DEC-040 ; Q-013 | Réalisé (2026-12-27 ; QA PASS 17 critères ; revue de vérification du cycle 2 PASS, aucun constat sur le périmètre ; M-A et L-A corrigés ; scénarios 103/0 ; commit `98410f6` poussé le 2026-12-28 sur le fork, nouvelle branche `feature/mobile-api`) |
| MTT-055 | Message temporaire « Décision enregistrée… » recouvrant brièvement le bouton du GSB | App V1 | À fixer (sévérité basse) | MTT-049 | À faire |
| MTT-056 | Quitter la fiche du stock du matin avec un commentaire modifié non enregistré : aucune demande de confirmation | App V1 | À fixer (sévérité basse) | MTT-049 | À faire |
| MTT-057 | Statut d'une décision mixte du GSB = « Écart autorisé » (priorité du simulateur refuse > autorise_ecart > reajuste) — à confirmer avec le métier / l'ERP | App V1 / API | À fixer | MTT-034 ; TRV-015 | À faire |
| MTT-058 | Application ↔ API L0 : connexion, profil, déconnexion en mode serveur ; renouvellement du jeton sérialisé ; identité d'appareil | App V1 / API | À fixer | MTT-054 ; MTT-023 ; DEC-042 ; DEC-043 | Réalisé (2026-12-28, commit local `9a13f42` sur `feature/mobile-api-l0`, non poussé ; 731 tests ; relecture FAIL HIGH corrigée, vérification PASS ; essai sur appareil non fait à la création, S23 déconnecté) ; Réalisé, essai appareil PASS (2026-12-28, S23, version debug serveur « 1.0.0-api-l1 » ; QA PASS ; réouverture : reprise de session, redémarrage à froid non prouvé ; non poussé) |
| MTT-059 | API L1 « lecture » (13 routes) et branchement de l'application | API / App V1 | À fixer | MTT-054 ; MTT-058 ; DEC-041 ; DEC-044 | Réalisé (2026-12-28, API `01fe705` sur `feature/mobile-api` et application `3006732` sur `feature/mobile-api-l1`, non poussés ; scénarios L1 129/0, L0 103/0 ; 750 tests ; QA FAIL HIGH corrigé, revue PASS + MEDIUM corrigé, vérification PASS ; essai sur appareil non fait à la création) ; Réalisé, essai appareil PASS (2026-12-28, S23, 9 profils sans plantage ; accueils non reliés attendus, lots suivants ; non poussé) |
| MTT-060 | Pastille des notifications pouvant rester allumée au-delà de 50 notifications | App V1 / API | À fixer (LOW, à arbitrer) | MTT-059 | À faire |
| MTT-061 | `TypePoint` sans valeur « historique » (affiché « Point ») | App V1 | À fixer | MTT-059 | À faire |
| MTT-062 | `StatutCorrection` ne connaît pas `coord_repond`, `valide`, `annule` | App V1 | À fixer | MTT-059 (liste complète des corrections, L4) | À faire |
| MTT-063 | Commandes inter-sites fournies par le site du coordinateur non renvoyées par l'API (moins que le web) | API | À fixer | MTT-059 | À faire (écart documenté) |
| MTT-064 | Fichiers `fichier_fiche` et `photo_livraison` non téléchargeables par l'application (route protégée par jeton à prévoir) | API / App V1 | À fixer | MTT-059 | À faire |
| MTT-065 | Lot L2 : écriture du point journalier (critère : blocage recalculé côté serveur ; l'application ne se débloque pas si le blocage n'a pas pu être lu) | API / App V1 | À fixer | MTT-059 ; TRV-027 ; DEC-041 | À faire |
| MTT-066 | Messages de blocage repris du web (« sur cette page », « menu Commandes ») à adapter au mobile | API / App V1 | À fixer | MTT-059 | À faire |
| MTT-067 | Proposition d'activer l'empreinte affichée aussi pour un profil non pris en charge (super-admin, écran « Utilisez l'application web ») | App V1 | À fixer (LOW) | MTT-058 | À faire |
| MTT-068 | À vérifier : Point du jour / rivets en cache (~15 min) sans rechargement visible à l'ouverture ; « Points du mois » ouvert sur juin 2026 plutôt que le mois courant | App V1 / API | À fixer (LOW, à vérifier) | MTT-059 | À faire |
| MTT-069 | Information : chaque connexion mobile écrit 2 lignes d'audit (connexion web + « [Application mobile] »), `user_agent` vide | API / Audit | Information (à évaluer avec TRV-017) | MTT-058 ; TRV-017 ; DEC-040 | À faire |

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

Mise à jour du 2026-12-26 — application `emuci-mobile` (dépôt local, non
poussé, aucun remote ; démonstration sur données simulées) : lots 1 à 4b
réalisés, fusionnés et contrôlés par une QA d'ensemble (FAIL cosmétique,
puis PASS après 2 cycles de correction, `95f3265`) ; 269 tests verts,
`flutter analyze` 0 issue. MTT-008, MTT-010 à MTT-013 → Réalisé ; MTT-014
et MTT-016 → À tester (essai sur appareil réel non fait, RSK-017) ;
MTT-015 → En cours ; MTT-009 inchangé (aucune preuve de clôture fournie).
Écarts métier connus entre l'application et l'ERP, à porter au contrat
`/api/v1` (TRV-015) : MTT-017 à MTT-022 ; branchement de l'API : MTT-023.
Le détail des commits figure dans MTT-008.

Mise à jour du 2026-12-26 (suite) : correction du libellé « Système » coupé
dans Profil > Thème à 360 dp (`d836fe5`, QA PASS, 276 tests verts ; MTT-010),
non incluse dans l'APK v3 ; empreinte de l'APK v3 consignée (MTT-016, statut
À tester inchangé) ; DEC-028 → Validée ; dépôt `emuci-mobile` poussé vers un
dépôt distant privé (RSK-018 → Maîtrisé). Question de règle métier sur
l'ordre des créneaux du point du jour : Q-012.

Mise à jour du 2026-12-26 (suite 2) — `emuci-mobile`, commits locaux non
poussés après `d836fe5` : `85b0275`, `8ba80a6`, `d5e426c`, `d566ec9`,
`6cdea1f` ; 481 tests verts, `flutter analyze` 0. Décisions DEC-031 à
DEC-037 ; Q-012 répondue (DEC-035). Essais sur téléphone réel PASS (APK v6
et APK de test, MTT-016). Nouvelles tâches : MTT-024 à MTT-032.
Complément du 2026-12-26 : ces commits ont ensuite été poussés (push normal,
sans force, sur demande explicite du chef de projet) : `d836fe5..6cdea1f`,
7 commits (`ce815d7`, `e0a69a9` et les 5 ci-dessus) ; aucun ne mentionne
d'outil d'IA (RSK-018).

Mise à jour du 2026-12-27 — six profils supplémentaires dans `emuci-mobile`
(DEC-038, demande du chef de projet, « Je ne veux aucune régression ! ») :
MTT-033 réalisé (662 tests verts ; sonde de non-régression identique à
`6cdea1f` hors effet de D3 ; revue PASS après correction de 2 FAIL ; QA sur
téléphone réel PASS, APK test.7 et test.8). Commits locaux, non poussés après
`6cdea1f` : `6b3c0b0`, `1eef6e2`, `cd41271`, `7b35451`, `e07c66c`,
`94d899e`. MTT-032 traité par D3 (DEC-039, confirmation attendue, Q-014).
Écarts et points ouverts : MTT-034 à MTT-047.

Mise à jour du 2026-12-27 (suite) — réponses du chef de projet (outil de
questions interactives) : D3 confirmée (DEC-039 → Validée) ; libellé
« Écart autorisé » retenu (MTT-034 → Réalisé) ; push approuvé : les 6
commits de `emuci-mobile` ont été poussés le 2026-12-27
(`6cdea1f..94d899e`, RSK-018). Suite choisie : correction des défauts
mineurs MTT-036 à MTT-040 (→ En cours) et partage de l'APK n°8 au groupe IT
par le chef de projet (MTT-016, non confirmé). Non retenus pour l'instant :
MTT-044 (libellés du superviseur) et MTT-024 (tablette sur émulateur),
toujours À faire.

Mise à jour du 2026-12-27 (suite 2) — défauts mineurs MTT-036 à MTT-040
corrigés dans `emuci-mobile` (commit `373e5ae`, poussé le 2026-12-27 ; 669 tests
verts ; revue PASS) → Réalisé. QA ciblée en cours ; essai sur appareil à
faire avec l'APK n°9. Contrat de la synthèse des sites complété
(`stock_raison_impossible`, `ROADMAP_API_V1.md` § 3 ; TRV-015). Nouveau point
ouvert : MTT-048 (date du point 18h entre synthèse des sites et fiche du
stock du matin).

Mise à jour du 2026-12-27 (suite 3) — QA ciblée des corrections MTT-036 à
MTT-040 PASS (669 tests, `flutter analyze` 0) ; revue PASS ; QA sur
téléphone réel (Samsung S23) de l'APK n°9 (`EMUCI-test-1.0.0-test.9.apk`,
construit sur `373e5ae`, poussé le 2026-12-27) PASS. MTT-036 à MTT-040 restent
« Réalisé », désormais avec QA et essai sur appareil (commit poussé le 2026-12-27,
aucune validation du chef de projet). APK n°9 à partager par le chef de
projet à la place de l'APK n°8 (MTT-016, non confirmé). Nouveaux points
mineurs : MTT-049 à MTT-052.

Mise à jour du 2026-12-27 (après-midi) — points mineurs MTT-049 à MTT-052
corrigés dans `emuci-mobile` (commits locaux `b9b5ecd` et `5ea25ca`, non
poussés ; 685 tests verts ; QA PASS ; revue PASS après un cycle de
correction puis vérification PASS) → Réalisé. Essai sur appareil non fait
(Samsung S23 débranché). Nouveau point : MTT-053 (garde anti-double envoi et
copie de cache, lot HTTP). API mobile v1, lot L0 (socle et authentification,
`api-mobile/v1/`, branche `feature/mobile-api`, non commité) : MTT-054 →
Réalisé (QA PASS ; revue de sécurité : vérification finale du cycle 2 en
cours au moment de l'écriture).
Complément du 2026-12-27 : revue de vérification du cycle 2 de MTT-054 PASS,
aucun constat sur le périmètre ; M-A et L-A corrigés ; scénarios 103/0 ;
commit local `98410f6` sur `feature/mobile-api` (seuls des fichiers sous
`api-mobile/v1/`), non poussé. Commits de MTT-049 à MTT-052 : `b9b5ecd` =
MTT-049 (préremplissage initial), MTT-050, MTT-051, MTT-052 ; `5ea25ca` =
cycle de correction de MTT-049.

Mise à jour du 2026-12-28 — Pushs avec accord du chef de projet :
`emuci-mobile` `main` `373e5ae..5ea25ca` (MTT-049 à MTT-052) ; fork de
l'ERP, nouvelle branche `feature/mobile-api` (`98410f6`, MTT-054). APK n°10
(`EMUCI-test-1.0.0-test.10.apk`) installée sur le S23 ; essai sur appareil
PASS en passe 2 pour MTT-049 et MTT-050 (détail : MTT-016) ; APK n°10 à
partager par le chef de projet (non confirmé). Nouveaux points mineurs :
MTT-055 (message temporaire sur le bouton), MTT-056 (pas de confirmation en
quittant la fiche), MTT-057 (statut d'une décision mixte, à confirmer).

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
- **Statut** : Réalisé (2026-12-25/26 ; squelette et socle contrôlés par la QA
  du lot 1 ; documentation d'architecture : non fournie au scribe)
- **Tests** : au 2026-12-26 (`95f3265`) : 269 tests verts, `flutter analyze`
  0 issue (résultats rapportés par l'orchestrateur).
- **Preuves (2026-12-26)** — dépôt `emuci-mobile`, branche `main`, commits
  locaux (aucun remote, rien poussé ; commits faits par l'orchestrateur, le
  garde-fou empêchant les agents developer de commiter ou fusionner) :
  - `bc65403` squelette ;
  - `586f421` lot 1 : socle, thème, connexion, accueil par rôle, stock,
    notifications — QA PASS ;
  - `39605a9` lot 2 : point du jour (saisie en 6 étapes, brouillon local,
    valider / soumettre, bloqué, sans production) — QA PASS ;
  - `001bd52` lot 3a : réceptions (fiche signée obligatoire comme dans l'ERP,
    litige, messages) — QA FAIL puis PASS après 1 cycle (puce illisible
    corrigée dans le thème) ;
  - branches parallèles (git worktree) : `feature/corrections` `3f1041c`
    (lot 3b : corrections et réajustements), `feature/magasinier` `7b2a03c`
    (lot 4a : préparation, scanner partagé `mobile_scanner`, expédition,
    historique), `feature/livreur` `900b679` (lot 4b : enlèvement avec scan,
    livraison avec photo du bon signé obligatoire comme dans l'ERP) ;
  - fusions `b124e7f`, `80bf207`, `7435c9d` ;
  - `c326d14` écarts post-fusion : motif obligatoire par bobine pour les
    réajustements (comme dans l'ERP), compteurs corrections + réajustements,
    contraste d'onglet ;
  - `95f3265` finitions après QA d'ensemble (FAIL cosmétique → 2 cycles →
    PASS) : libellés, pluriels, identifiants insécables, messages hors ligne
    homogènes, bouton désactivé avec raison partout, glyphes présents dans les
    polices embarquées (test cmap) ;
  - `d836fe5` (2026-12-26) : sélecteur de thème sans libellé coupé à 360 dp
    (MTT-010) ; README sans chemin personnel (`%USERPROFILE%`,
    `%LOCALAPPDATA%`) — 276 tests verts, `flutter analyze` 0 issue (QA PASS).
  Remote (2026-12-26, à la demande du chef de projet) :
  `https://github.com/adonko3xBitters/emuci-mobile`, privé ; `main` poussée
  (`d836fe5`) et suivie ; branches `feature/*` restées locales (RSK-018 →
  Maîtrisé).
  Rôles couverts : `coordinateur_site`, magasinier, livreur ; tout autre rôle
  → écran « utilisez l'application web ». Dépendances : DEC-028. Navigation
  du coordinateur sous 412 dp : DEC-027.
- **Limites** : aucun essai sur appareil réel (RSK-017) ; rendus vérifiés en
  simulation de viewport (build web, Chromium headless) et tests de widgets.
- **Références** : DEC-011, DEC-024, DEC-025, DEC-027, DEC-028,
  `NOTE_CADRAGE_APP_NATIVE.md`.
- **Historique** : 2026-12-25 — créé (En cours).
  2026-12-26 — Réalisé (preuves ci-dessus).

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
  2026-12-26 — Les écrans des lots 1 à 4b sont réalisés (MTT-012, MTT-013) ;
  aucune preuve de clôture de la spécification elle-même (document, emplacement)
  n'a été fournie : statut laissé En cours, à confirmer.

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
- **Statut** : Réalisé (2026-12-25, lot 1, QA PASS)
- **Tests** : QA du lot 1 PASS ; QA du lot 3a : puce illisible corrigée dans
  le thème ; `c326d14` : contraste d'onglet ; `95f3265` : glyphes présents
  dans les polices embarquées (test cmap).
- **Références** : DEC-011 ; preuves : MTT-008.
- **Historique** : 2026-12-25 — créé (À faire).
  2026-12-26 — Réalisé (lot 1 `586f421`, QA PASS ; retouches `001bd52`,
  `c326d14`, `95f3265`).
  2026-12-26 — Correction d'un défaut LOW relevé par la QA du lot 2 et
  présent dans l'APK v3 : libellé « Système » coupé dans Profil > Thème à
  360 dp. Commit `emuci-mobile` `d836fe5` (« Profil : sélecteur de thème sans
  libellé coupé sur petit écran ; README sans chemin personnel ») : le
  sélecteur mesure ses libellés et s'affiche en ligne avec icônes, en ligne
  sans icônes, ou en colonne à grande taille de texte ; 7 tests ajoutés
  (`test/widget/theme_selector_test.dart`). QA PASS : `flutter analyze`
  0 issue, 276 tests verts. Limites : vérifié par tests de widgets
  uniquement, pas de rendu réel ; l'APK v3 ne contient pas cette correction
  (prochain APK, MTT-016). LOW acceptés : libellés dupliqués entre la liste
  mesurée et les segments ; marges 32/26 dp en constantes. Statut inchangé.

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
- **Statut** : Réalisé pour les données simulées et l'authentification
  simulée (lot 1, QA PASS) ; le dépôt HTTP (`HttpRepository`) lève
  `UnimplementedError` partout, l'API n'existant pas : branchement réel suivi
  par MTT-023.
- **Tests** : QA du lot 1 PASS ; 269 tests verts au 2026-12-26 (`95f3265`).
- **Références** : DEC-026, TRV-015, ARCH-002, `NOTE_CADRAGE_APP_NATIVE.md` ;
  preuves : MTT-008.
- **Historique** : 2026-12-25 — créé (À faire).
  2026-12-26 — Réalisé pour les données simulées (lot 1 `586f421`).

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
- **Statut** : Réalisé (2026-12-26, QA PASS ; démonstration sur données
  simulées ; appareil réel non essayé)
- **Tests** : QA PASS des lots 1, 2 et 3a (3a après 1 cycle) ; QA d'ensemble
  PASS après 2 cycles (`95f3265`) ; tests de widgets et simulation de
  viewport uniquement (RSK-017).
- **Réalisé** : accueil par rôle, stock, notifications (lot 1) ; point du jour
  en 6 étapes avec brouillon local, valider / soumettre, état bloqué, sans
  production (lot 2) ; réceptions avec fiche signée obligatoire comme dans
  l'ERP, litige, messages (lot 3a) ; corrections et réajustements avec motif
  obligatoire par bobine comme dans l'ERP (lot 3b, `c326d14`). Barre du bas
  sous 412 dp : DEC-027.
- **Écarts connus** : endommagements simplifiés dans le point du jour
  (MTT-021) ; prise en charge non traitée (MTT-022).
- **Références** : DEC-023, DEC-026, DEC-027 ; preuves : MTT-008.
- **Historique** : 2026-12-25 — créé (À faire).
  2026-12-26 — Réalisé (lots 2, 3a, 3b).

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
- **Statut** : Réalisé (2026-12-26, QA d'ensemble PASS ; démonstration sur
  données simulées ; appareil réel non essayé)
- **Tests** : QA d'ensemble PASS après 2 cycles (`95f3265`) ; tests de
  widgets et simulation de viewport uniquement ; photo du bon signé
  (`image_picker`) non vérifiée sur appareil (RSK-017).
- **Réalisé** : magasinier (lot 4a, `7b2a03c`) : préparation, scan,
  expédition, historique ; livreur (lot 4b, `900b679`) : enlèvement avec scan,
  livraison avec photo du bon signé obligatoire comme dans l'ERP.
- **Écarts connus** : MTT-017 (enlèvement), MTT-018 (observations de
  livraison), MTT-019 (« Signaler »), MTT-020 (préparation partielle).
- **Références** : DEC-023, DEC-028, WEB-010 ; preuves : MTT-008.
- **Historique** : 2026-12-25 — créé (À faire).
  2026-12-26 — Réalisé (lots 4a et 4b).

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
- **Statut** : À tester (implémenté le 2026-12-26 : scanner partagé
  `mobile_scanner` utilisé par la préparation et l'enlèvement ; aucun essai
  sur appareil réel)
- **Tests** : essai sur appareil réel nécessaire (à distinguer d'une
  simulation). Au 2026-12-26 : caméra, lampe et vibrations non vérifiées
  (aucun appareil branché, RSK-017) ; le contrôle du scan d'enlèvement est
  fait côté client seulement (MTT-017).
- **Références** : DEC-023, DEC-028, `NOTE_CADRAGE_APP_NATIVE.md`.
- **Historique** : 2026-12-25 — créé (À faire).
  2026-12-26 — À tester (lots 4a `7b2a03c` et 4b `900b679`).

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
- **Statut** : En cours (brouillon local du point du jour réalisé au lot 2 ;
  messages hors ligne homogénéisés en `95f3265` ; périmètre du hors ligne
  niveau 1 non confirmé, Q-009)
- **Tests** : QA du lot 2 PASS (détail du contrôle du brouillon non fourni).
- **Références** : Q-009, TRV-015, `NOTE_CADRAGE_APP_NATIVE.md`.
- **Historique** : 2026-12-25 — créé (À faire).
  2026-12-26 — En cours (brouillon local, lot 2 `39605a9`).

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
- **Statut** : À tester (APK de démonstration produits ; aucune installation
  sur appareil réel)
- **Tests** : installation sur appareil Android réel : non faite au
  2026-12-26 (aucun appareil branché, RSK-017).
- **Preuves** : APK de démonstration en mode debug, sur données simulées,
  rangés dans `livrables/` hors dépôt :
  - v1 — 2026-12-25 — lots 1 et 2 — SHA-256 `3d2b03a5…0694f` ;
  - v2 — 2026-12-26 — 4 rôles — SHA-256 `4279afd5…670c1a` ;
  - v3 — 2026-12-26 — `emuci-mobile-demo-debug-2026-12-26-v3.apk`, construit
    sur `95f3265` — SHA-256
    `41181a9935fae31470f0484e40491a88d695cc692d020ab518e537b4a5e2e9e8`.
    Ne contient pas la correction du libellé « Système » (`d836fe5`, voir
    MTT-010) : à embarquer dans le prochain APK.
  Outillage Android installé le 2026-12-25 (RSK-016 → Maîtrisé).
- **Références** : DEC-024, RSK-016, RSK-017, Q-009.
- **Historique** : 2026-12-25 — créé (À faire).
  2026-12-26 — À tester (APK v1 et v2 produits ; v3 à compléter).
  2026-12-26 — Empreinte de l'APK v3 consignée (remplace « à compléter ») ;
  statut inchangé (À tester, aucun essai sur appareil réel).
  2026-12-26 — Nouveaux livrables (dossier `livrables/` hors dépôt) :
  - v4 debug — SHA-256 `6b7dab63…1704871` ;
  - v5 debug (`8ba80a6`) — SHA-256
    `a9d6bbc3663115b0c9b47f4ce3d2fa1c122af244c30323623d41f22150233d61` ;
  - v6 debug (`d566ec9`) — SHA-256
    `5982af27e0a4c058f1d3d3e0e38ee4d84f8a9a56e61a38affd811f0f8cd21346` ;
  - APK de test release `EMUCI-test-1.0.0-test.6.apk` (`6cdea1f`,
    versionCode 6, 73,7 Mo, R8, données simulées, signé avec la clé debug —
    usage interne au groupe IT uniquement, RSK-020 ; clé de publication :
    MTT-025) — SHA-256
    `7c6974cf9abef825dc336292c8f0d24f0467896606ad7346d06f931ab9b9e91e`.
  Essais sur appareil réel (Samsung S23 Ultra, Android 17, navigation par
  gestes) : v6 PASS (connexion, notifications puis proposition du verrou non
  superposées, accueil, aides, Profil, brouillon, empreinte : activation,
  verrou après plus de 5 min, annulation sans révéler le contenu,
  déverrouillage) ; APK de test PASS (version affichée, rappels programmés
  12h45/17h45 sous R8, session conservée et verrou à l'ouverture, saisie,
  scanner ouvert et code inconnu refusé, appareil photo du livreur, 0 crash).
  Non vérifiés : son du bip, code de bobine valide, aperçu caméra (noir en
  capture), écran de démarrage, icône dans le tiroir, « utiliser le code »,
  aperçu des applications récentes ; tablette (MTT-024). Statut : À tester
  (inchangé, points non vérifiés). Diffusion de l'APK de test au groupe IT
  par le chef de projet : prévue, non confirmée au 2026-12-26.
  2026-12-27 — Nouveaux APK de test (six profils supplémentaires, MTT-033),
  release R8 universels, signés avec la clé debug (RSK-020), dossier
  `livrables/` hors dépôt :
  - `EMUCI-test-1.0.0-test.7.apk` — 78 990 210 octets, versionName système
    1.0.0 — SHA-256
    `01619475e3913bbf1646185965e8e59382632ed35fd7be452efffc25702ec731` ;
  - `EMUCI-test-1.0.0-test.8.apk` — 78 990 218 octets, versionCode 8,
    versionName 1.0.0-test.8 — SHA-256
    `8156c41b24b9ef815faf1dbed515e2030da0137ea94ec9ca57db23babfd5b947`.
  QA sur téléphone réel (Samsung S23) : test.7 (passes 1 et 2) PASS, test.8
  PASS (détail : MTT-033). Tablette toujours non essayée (MTT-024). Partage
  éventuel de test.8 : non décidé. Statut inchangé : À tester.
  2026-12-27 — Partage de l'APK n°8 (`EMUCI-test-1.0.0-test.8.apk`) au
  groupe WhatsApp IT retenu par le chef de projet (outil de questions
  interactives) : **à partager par le chef de projet** ; partage non
  confirmé à ce jour (pas de « Transmis »). Statut inchangé : À tester.
  2026-12-27 — Nouvel APK de test (corrections mineures MTT-036 à MTT-040),
  release R8 universel, signé avec la clé debug (RSK-020), dossier
  `livrables/` hors dépôt :
  - `EMUCI-test-1.0.0-test.9.apk` — 78 990 218 octets, versionCode 9,
    versionName 1.0.0-test.9, construit sur le commit `373e5ae` de
    `emuci-mobile` (poussé le 2026-12-27) — SHA-256
    `d3f785fc0c68e725cc8ac6cb9d6a19743c908fb5b4e7ff9baee8863325d6695a`.
  QA sur téléphone réel (Samsung S23) PASS : version affichée ; décision du
  GSB sur Centre (message neutre « Pour réviser la décision, modifiez un
  choix ci-dessus. », encadré « Décision enregistrée » vert, statut « Écart
  autorisé », « 2 écarts décidés ») ; écran Sites, Sud et Est en « Action
  impossible » avec la raison ; aucune mention « (automatique) » ; accueil du
  coordinateur normal ; 0 plantage. Constat de procédure : à chaque premier
  lancement après installation, le verrou de l'application attend
  l'empreinte du chef de projet ; une QA a expiré deux fois avant l'empreinte
  (attente de 3 min). Points mineurs relevés : MTT-049 à MTT-052. L'APK n°9
  est **à partager par le chef de projet à la place de l'APK n°8** ; partage
  non confirmé (pas de « Transmis »). Tablette toujours non essayée
  (MTT-024). Statut inchangé : À tester.
  2026-12-28 — Nouvel APK de test (corrections MTT-049 à MTT-052), dossier
  `livrables/` hors dépôt :
  - `EMUCI-test-1.0.0-test.10.apk` — 78 990 222 octets, versionCode 10,
    versionName 1.0.0-test.10 — SHA-256
    `93e9d185097e06214d188ff8c364f6e719b11d46b29ed61762ce5447b9c231af`.
  Installée sur le Samsung S23 (débogage sans fil par Wi-Fi) le 2026-12-28
  à 08:31. Essai sur appareil :
  - passe 1 : **FAIL de protocole**, sans défaut de l'application —
    application démarrée à 08:50, avant 9h, donc compteurs à 0 attendus
    (MTT-050) ; écran passé en veille, téléphone sur batterie.
    Non-régression coordinateur, magasinier et livreur PASS ; écran Sites,
    « Action impossible » lisible à la taille de texte actuelle ;
  - passe 2 : **PASS**, après fermeture et réouverture de l'application par
    le chef de projet à 09:31, téléphone sur secteur : gestionnaire des
    opérations, « Points du jour » 3 et « Engins » 40 (13 + 16 + 11,
    cohérent avec les écrans Points et Sites) ; direction, « Engins » 40 ;
    GSB, décision mixte sur Centre : encadré vert « Décision enregistrée »
    (couleur vue sur capture), commentaire « 1 réajustée(s) · 1 écart(s)
    autorisé(s) — essai QA », champ prérempli avec « essai QA » seul,
    bouton inactif avec la phrase de révision, ajout de « bis » → bouton
    actif, champ vidé → bouton inactif avec message, retour sur la fiche →
    champ prérempli ; accueil du coordinateur normal.
  Constats mineurs : MTT-055, MTT-056, MTT-057. L'APK n°10 est **à partager
  par le chef de projet** ; partage non confirmé (pas de « Transmis »).
  Tablette toujours non essayée (MTT-024). Statut inchangé : À tester.

## MTT-017 — Écart app/ERP : enlèvement (autorisation N+1, photos des bons de sortie, scan)

- **Objectif** : aligner l'enlèvement du livreur sur l'ERP.
- **Contexte** : écart relevé le 2026-12-26 sur le lot 4b de `emuci-mobile`.
  L'autorisation N+1 et les photos des bons de sortie ne sont pas modélisées
  dans l'application ; le scan d'enlèvement n'est contrôlé que côté client.
- **Périmètre** : contrat `/api/v1` (TRV-015) : autorisation N+1, photos des
  bons de sortie, contrôle serveur des bobines scannées ; écrans à adapter.
- **Priorité** : À fixer
- **Dépendances** : TRV-015 (accord requis), MTT-013, MTT-014.
- **Critères d'acceptation** : À compléter.
- **Risques** : règle métier contournable tant que le contrôle reste côté
  client.
- **Complexité indicative** : À compléter.
- **Statut** : À faire
- **Tests** : À compléter.
- **Références** : TRV-015, MTT-013, MTT-014.
- **Historique** : 2026-12-26 — créé (À faire).

## MTT-018 — Écart app/ERP : observations de livraison

- **Objectif** : enregistrer les observations saisies à la livraison.
- **Contexte** : écart relevé le 2026-12-26 : l'action `livrer` de l'ERP
  n'enregistre pas les observations de livraison ; celles de l'application
  n'ont donc pas de destination côté serveur.
- **Périmètre** : contrat `/api/v1` (TRV-015) ; toute évolution de l'action
  `livrer` de l'ERP touche le backend commun (transverse, accord requis).
- **Priorité** : À fixer
- **Dépendances** : TRV-015, MTT-013.
- **Critères d'acceptation** : À compléter.
- **Risques** : À compléter.
- **Complexité indicative** : À compléter.
- **Statut** : À faire
- **Tests** : À compléter.
- **Références** : TRV-015, MTT-013.
- **Historique** : 2026-12-26 — créé (À faire).

## MTT-019 — Écart app/ERP : « Signaler » une bobine non attendue

- **Objectif** : transmettre au serveur le signalement d'une bobine non
  attendue.
- **Contexte** : écart relevé le 2026-12-26 : l'action « Signaler » de
  l'application reste locale.
- **Périmètre** : contrat `/api/v1` (TRV-015).
- **Priorité** : À fixer
- **Dépendances** : TRV-015, MTT-013.
- **Critères d'acceptation** : À compléter.
- **Risques** : À compléter.
- **Complexité indicative** : À compléter.
- **Statut** : À faire
- **Tests** : À compléter.
- **Références** : TRV-015, MTT-013.
- **Historique** : 2026-12-26 — créé (À faire).

## MTT-020 — Écart app/ERP : préparation partielle par ligne

- **Objectif** : permettre la préparation partielle d'une commande, comme
  l'action de préparation par ligne de l'ERP.
- **Contexte** : écart relevé le 2026-12-26 sur le lot 4a : la préparation
  partielle (préparer par ligne) n'est pas gérée par l'application.
- **Périmètre** : écrans du magasinier ; contrat `/api/v1` (TRV-015).
- **Priorité** : À fixer
- **Dépendances** : TRV-015, MTT-013.
- **Critères d'acceptation** : À compléter.
- **Risques** : À compléter.
- **Complexité indicative** : À compléter.
- **Statut** : À faire
- **Tests** : À compléter.
- **Références** : TRV-015, MTT-013.
- **Historique** : 2026-12-26 — créé (À faire).

## MTT-021 — Écart app/ERP : endommagements dans le point du jour

- **Objectif** : aligner la saisie des endommagements du point du jour sur
  l'ERP.
- **Contexte** : écart relevé le 2026-12-26 : les endommagements sont
  simplifiés dans le point du jour de l'application (lot 2) ; détail de
  l'écart non fourni.
- **Périmètre** : À compléter ; contrat `/api/v1` (TRV-015).
- **Priorité** : À fixer
- **Dépendances** : TRV-015, MTT-012.
- **Critères d'acceptation** : À compléter.
- **Risques** : écart de règle de stock entre l'application et le web.
- **Complexité indicative** : À compléter.
- **Statut** : À faire
- **Tests** : À compléter.
- **Références** : TRV-015, MTT-012.
- **Historique** : 2026-12-26 — créé (À faire).

## MTT-022 — Écart app/ERP : prise en charge (PEC) non traitée

- **Objectif** : décider si la prise en charge (PEC) entre dans l'application
  et, le cas échéant, la traiter.
- **Contexte** : écart relevé le 2026-12-26 : la PEC n'est pas traitée par
  l'application.
- **Périmètre** : À compléter (inclusion dans la V1 : arbitrage du chef de
  projet, DEC-023) ; contrat `/api/v1` (TRV-015).
- **Priorité** : À fixer
- **Dépendances** : TRV-015 ; DEC-023.
- **Critères d'acceptation** : À compléter.
- **Risques** : À compléter.
- **Complexité indicative** : À compléter.
- **Statut** : À faire
- **Tests** : À compléter.
- **Références** : TRV-015, DEC-023, MTT-012.
- **Historique** : 2026-12-26 — créé (À faire).

## MTT-023 — Branchement de l'application sur `/api/v1`

- **Objectif** : remplacer les données simulées par l'API réelle de l'ERP.
- **Contexte** : au 2026-12-26, toutes les méthodes du dépôt HTTP
  (`HttpRepository`) de `emuci-mobile` lèvent `UnimplementedError` : l'API
  n'existe pas (TRV-015). Suite prévue : API `/api/v1` sur une branche
  `feature/mobile-api` tirée de `upstream/main`, en coordination avec GayeGuy
  (Q-010).
- **Périmètre** : implémentation du dépôt HTTP selon le contrat ; intégration
  des écarts MTT-017 à MTT-022.
- **Priorité** : À fixer
- **Dépendances** : TRV-015 (accord requis), MTT-011.
- **Critères d'acceptation** : À compléter.
- **Risques** : RSK-015.
- **Complexité indicative** : À compléter.
- **Statut** : En cours (depuis le 2026-12-28)
- **Tests** : À compléter.
- **Références** : TRV-015, MTT-011, RSK-015, Q-010, MTT-058, MTT-059.
- **Historique** : 2026-12-26 — créé (À faire).
  2026-12-28 — Lot « App ↔ API L0 » (MTT-058) et lot L1 « lecture »
  (MTT-059) réalisés sur des branches locales de `emuci-mobile`, non
  poussées ; essai sur appareil non fait. Écritures (L2 et suivants) à
  faire (MTT-065). Statut : À faire → En cours.

## MTT-024 — Vérification tablette sur émulateur Android

- **Objectif** : vérifier l'application sur un format tablette.
- **Contexte** : aucune tablette physique disponible ; vérification sur
  émulateur demandée par le chef de projet le 2026-12-26. Émulateur et image
  système non installés au 2026-12-26.
- **Périmètre** : installation de l'émulateur et d'une image système
  tablette ; parcours des 3 rôles de la V1. Mémoire du poste à surveiller ;
  toute licence est à accepter par le chef de projet.
- **Priorité** : À fixer
- **Dépendances** : MTT-016.
- **Critères d'acceptation** : À compléter.
- **Risques** : RSK-017 ; essai sur émulateur à distinguer d'un essai sur
  tablette réelle.
- **Complexité indicative** : À compléter.
- **Statut** : À faire
- **Tests** : À compléter.
- **Références** : DEC-024, RSK-017, TAB-001.
- **Historique** : 2026-12-26 — créé (À faire).
  2026-12-27 — Toujours en attente ; à faire aussi pour les six profils
  supplémentaires (MTT-033). Statut inchangé.
  2026-12-27 — Non retenu pour l'instant par le chef de projet (suite
  choisie : défauts mineurs et partage de l'APK n°8). Statut inchangé :
  À faire.

## MTT-025 — Clé de signature de publication de l'APK

- **Objectif** : signer les APK diffusés avec une clé de publication propre.
- **Contexte** : l'APK de test du 2026-12-26 est signé avec la clé debug
  (RSK-020) ; la clé de publication est une décision future du chef de
  projet.
- **Périmètre** : À compléter (création, conservation hors dépôt, sans
  secret dans la documentation).
- **Priorité** : À fixer
- **Dépendances** : MTT-016 ; décision du chef de projet.
- **Critères d'acceptation** : À compléter.
- **Risques** : RSK-020.
- **Complexité indicative** : À compléter.
- **Statut** : À faire
- **Tests** : À compléter.
- **Références** : MTT-016, RSK-020.
- **Historique** : 2026-12-26 — créé (À faire).

## MTT-026 — Son, vibration et bip au scan à vérifier sur appareil réel

- **Objectif** : confirmer à l'oreille le bip au scan, le son et les
  vibrations.
- **Contexte** : bip au scan implémenté (`8ba80a6`, DEC-032) ; non vérifié
  lors des essais réels du 2026-12-26.
- **Périmètre** : essai sur appareil réel avec un code de bobine valide.
- **Priorité** : À fixer
- **Dépendances** : MTT-014 ; DEC-032.
- **Critères d'acceptation** : À compléter.
- **Risques** : RSK-017.
- **Complexité indicative** : À compléter.
- **Statut** : À faire
- **Tests** : À compléter.
- **Références** : MTT-014, DEC-032, DEC-033.
- **Historique** : 2026-12-26 — créé (À faire).

## MTT-027 — « 0,1 » affiché « 0, 1 »

- **Objectif** : afficher les décimales sans espace parasite.
- **Contexte** : constat du 2026-12-26 : « 0,1 » apparaît comme « 0, 1 »
  (cause supposée : police). Sévérité basse.
- **Périmètre** : À compléter.
- **Priorité** : À fixer (sévérité basse)
- **Dépendances** : MTT-010.
- **Critères d'acceptation** : À compléter.
- **Risques** : À compléter.
- **Complexité indicative** : À compléter.
- **Statut** : À faire
- **Tests** : À compléter.
- **Références** : MTT-010.
- **Historique** : 2026-12-26 — créé (À faire).

## MTT-028 — Icône du magasinier dupliquée

- **Objectif** : supprimer la duplication de l'icône du magasinier.
- **Contexte** : constat du 2026-12-26 ; détail non fourni. Sévérité basse.
- **Périmètre** : À compléter.
- **Priorité** : À fixer (sévérité basse)
- **Dépendances** : MTT-013.
- **Critères d'acceptation** : À compléter.
- **Risques** : À compléter.
- **Complexité indicative** : À compléter.
- **Statut** : À faire
- **Tests** : À compléter.
- **Références** : MTT-013.
- **Historique** : 2026-12-26 — créé (À faire).

## MTT-029 — Écran opaque du verrou visible sur le volet de notifications et en écran partagé

- **Objectif** : limiter l'écran opaque au seul aperçu des applications
  récentes.
- **Contexte** : effet de bord du correctif de DEC-030 (`d566ec9`) relevé le
  2026-12-26. Sévérité basse.
- **Périmètre** : À compléter.
- **Priorité** : À fixer (sévérité basse)
- **Dépendances** : DEC-030.
- **Critères d'acceptation** : À compléter.
- **Risques** : À compléter.
- **Complexité indicative** : À compléter.
- **Statut** : À faire
- **Tests** : À compléter.
- **Références** : DEC-030.
- **Historique** : 2026-12-26 — créé (À faire).

## MTT-030 — Observateur de navigation absent des branches du shell

- **Objectif** : ajouter l'observateur de navigation aux branches du shell.
- **Contexte** : constat du 2026-12-26 ; sujet futur, sévérité basse.
- **Périmètre** : À compléter.
- **Priorité** : À fixer (sévérité basse, futur)
- **Dépendances** : MTT-008.
- **Critères d'acceptation** : À compléter.
- **Risques** : À compléter.
- **Complexité indicative** : À compléter.
- **Statut** : À faire
- **Tests** : À compléter.
- **Références** : MTT-008.
- **Historique** : 2026-12-26 — créé (À faire).

## MTT-031 — Message M20 à revérifier avec l'API réelle

- **Objectif** : confirmer que le message M20 « le superviseur la
  confirmera » correspond au circuit réel de l'ERP.
- **Contexte** : catalogue de messages (`8ba80a6`, DEC-031) écrit sur
  données simulées.
- **Périmètre** : relecture du message au branchement de l'API.
- **Priorité** : À fixer
- **Dépendances** : DEC-031 ; MTT-023.
- **Critères d'acceptation** : À compléter.
- **Risques** : message trompeur pour l'utilisateur si le circuit diffère.
- **Complexité indicative** : À compléter.
- **Statut** : À faire
- **Tests** : À compléter.
- **Références** : DEC-031, MTT-023, TRV-015.
- **Historique** : 2026-12-26 — créé (À faire).

## MTT-032 — Écart mock/ERP (H8) : moment de la déduction du stock

- **Objectif** : aligner les données simulées sur l'ERP.
- **Contexte** : constat du 2026-12-26 (H8) : le mock déduit le stock à la
  soumission du point, l'ERP à la validation. Sévérité basse.
- **Périmètre** : données simulées ; à vérifier au branchement de l'API.
- **Priorité** : À fixer (sévérité basse)
- **Dépendances** : MTT-011 ; MTT-023.
- **Critères d'acceptation** : À compléter.
- **Risques** : démonstration montrant un comportement de stock différent
  de l'ERP.
- **Complexité indicative** : À compléter.
- **Statut** : Réalisé (2026-12-27, données simulées ; D3 confirmée par le
  chef de projet le 2026-12-27, DEC-039 Validée)
- **Tests** : 662 tests verts ; sonde de non-régression indépendante (voir
  MTT-033).
- **Références** : MTT-011, MTT-023, TRV-015, DEC-039, Q-014.
- **Historique** : 2026-12-26 — créé (À faire).
  2026-12-27 — Réalisé dans `emuci-mobile` (D3, DEC-039) : point 18h sans
  écart validé et stock déduit une fois ; avec écart, attente du superviseur
  sans déduction ; déduction à la validation du superviseur. Confirmation du
  chef de projet attendue (Q-014). À revérifier au branchement de l'API
  (MTT-023).
  2026-12-27 — D3 confirmée par le chef de projet (« Oui, comme l'ERP »,
  Q-014) : DEC-039 → Validée. Statut inchangé (Réalisé) ; à revérifier au
  branchement de l'API (MTT-023).

## MTT-033 — Application : six profils supplémentaires

- **Objectif** : ouvrir l'application `emuci-mobile` (données simulées) aux
  profils `superviseur_operation`, `gestionnaire_stock_bobines`,
  `gestionnaire_operation`, `gestionnaire_stock`, `superviseur_achat` et
  `lecteur` (PDG), sans aucune régression pour les profils existants.
- **Contexte** : demande du chef de projet, intérêt fort pour le superviseur
  et le GSB ; « Je ne veux aucune régression ! » (DEC-038).
- **Périmètre** : stock du matin validable comme l'ERP (GSB, superviseur,
  gestionnaire de stock) ; supervision des points ; commandes du superviseur
  (décision globale valider / rejeter) ; visas du PDG (demandes internes et
  FEB à l'étape `dg`) ; achats (file des FEB, prise en charge, restitution) ;
  consultation pour le gestionnaire d'opération ; règle D3 (DEC-039).
- **Priorité** : À fixer
- **Dépendances** : DEC-038, DEC-039, MTT-011.
- **Critères d'acceptation** : non-régression des comptes existants ;
  fonctions arbitrées par le chef de projet disponibles (DEC-038).
- **Risques** : RSK-003 (flux qui déduisent du stock), RSK-017.
- **Complexité indicative** : À compléter.
- **Statut** : Réalisé (2026-12-27)
- **Tests** :
  - 662 tests verts ;
  - sonde de non-régression indépendante : comptes coord, coord.bloque,
    magasinier et livreur, à 08:10, 14:30 et 18:40 : comportement identique
    à `6cdea1f` hors effet de D3 ;
  - revues : 2 FAIL au premier passage — double réajustement du stock du
    matin en cas de changement de décision ; fonctions du coordinateur
    ouvertes aux nouveaux rôles côté simulateur — corrigés ; revue de
    vérification PASS ;
  - QA sur téléphone réel (Samsung S23) : APK test.7 (passes 1 et 2) et
    test.8 PASS. Défaut trouvé sur l'appareil : décision du GSB enregistrée
    mais affichage trompeur (« Avec écart », formulaire vide) → corrigé
    (libellé « Écart autorisé », « N écarts décidés », encadré « Décision
    enregistrée ») ;
  - tablette non vérifiée (MTT-024, émulateur en attente).
- **Preuves** : commits `emuci-mobile`, **locaux, non poussés** après
  `6cdea1f` : `6b3c0b0` (socle des 6 profils), `1eef6e2` (ancrages par lot),
  `cd41271` (6 lots), `7b35451` (intégration), `e07c66c` (correction du
  cycle 1), `94d899e` (affichage du stock du matin). APK test.7 et test.8 :
  MTT-016.
- **Références** : DEC-038, DEC-039, Q-014, MTT-034 à MTT-047, TRV-015,
  `ROADMAP_API_V1.md`.
- **Historique** : 2026-12-27 — créé et Réalisé (preuves ci-dessus). Push de
  `emuci-mobile` : sur accord du chef de projet.
  2026-12-27 — Push approuvé par le chef de projet (« Oui, pousser les
  deux ») ; les 6 commits ci-dessus ont été poussés le 2026-12-27 sur `main`
  du dépôt privé `emuci-mobile` (`6cdea1f..94d899e`, RSK-018). D3 confirmée
  (DEC-039 Validée) ; libellé « Écart autorisé » retenu (MTT-034). Statut
  inchangé : Réalisé.

## MTT-034 — Libellé « Écart autorisé » au lieu de « Avec écart »

- **Objectif** : valider ou corriger le libellé de la décision du GSB.
- **Contexte** : correction du défaut trouvé sur appareil (MTT-033) :
  l'application affiche « Écart autorisé » là où l'ERP affiche « Avec
  écart ». Écart arbitré lors de la correction, à valider (Q-014).
- **Périmètre** : libellé du stock du matin et de l'écran Sites.
- **Priorité** : À fixer
- **Dépendances** : MTT-033 ; Q-014.
- **Critères d'acceptation** : libellé confirmé par le chef de projet.
- **Risques** : vocabulaire différent entre web et application.
- **Complexité indicative** : À compléter.
- **Statut** : Réalisé (2026-12-27 : libellé « Écart autorisé » retenu par
  le chef de projet, Q-014 ; déjà présent dans `94d899e`)
- **Tests** : QA sur téléphone réel de l'APK test.8 (MTT-033) ; aucun test
  spécifique supplémentaire.
- **Références** : MTT-033, MTT-039, Q-014, DEC-038.
- **Historique** : 2026-12-27 — créé (À faire).
  2026-12-27 — Réponse du chef de projet (outil de questions interactives,
  Q-014) : « Écart autorisé » retenu sur mobile, au lieu de « Avec écart »
  (ERP), que les testeurs prenaient pour « rien n'est fait ». Consigné dans
  DEC-038 (historique). Web non concerné. Statut : À faire → Réalisé.

## MTT-035 — Révision d'une décision du GSB : comportement démonstration contre ERP

- **Objectif** : aligner la révision d'une décision du GSB sur le stock du
  matin entre la démonstration et l'API v1.
- **Contexte** : quand une décision du GSB est révisée, la démonstration
  restaure le stock et retire la correction ; l'ERP ne le fait pas.
- **Périmètre** : contrat `/api/v1` (TRV-015) ; données simulées.
- **Priorité** : À fixer
- **Dépendances** : MTT-033 ; TRV-015 ; Q-013 (point 11).
- **Critères d'acceptation** : règle tranchée pour l'API v1 et appliquée au
  simulateur.
- **Risques** : RSK-003 ; démonstration différente de l'ERP.
- **Complexité indicative** : À compléter.
- **Statut** : À faire (à trancher pour l'API v1)
- **Tests** : À compléter.
- **Références** : `ROADMAP_API_V1.md` § 6, Q-013.
- **Historique** : 2026-12-27 — créé (À faire).

## MTT-036 — Sud/Est : « À valider » dans Sites, « Action impossible » dans Stock matin

- **Objectif** : rendre cohérents l'écran Sites et l'écran Stock matin.
- **Contexte** : pour les sites Sud et Est (données de démonstration),
  l'écran Sites indique « À valider » alors que Stock matin indique « Action
  impossible ». La correction exige d'enrichir la synthèse des sites (import
  présent, point 18h validé), donc le contrat de l'API.
- **Périmètre** : synthèse des sites ; contrat `/api/v1`.
- **Priorité** : À fixer
- **Dépendances** : MTT-033 ; TRV-015 ; Q-013 (point 12).
- **Critères d'acceptation** : même état affiché sur les deux écrans.
- **Risques** : action proposée puis refusée à l'utilisateur.
- **Complexité indicative** : À compléter.
- **Statut** : Réalisé (2026-12-27)
- **Tests** : 669 tests verts ; revue PASS ; QA ciblée PASS (669 tests,
  analyze 0) ; QA sur téléphone réel PASS (APK n°9, 2026-12-27 : Sud et Est
  en « Action impossible » avec la raison sur l'écran Sites).
- **Références** : `ROADMAP_API_V1.md` § 3 (profils supplémentaires) ;
  TRV-015 ; MTT-048.
- **Historique** : 2026-12-27 — créé (À faire).
  2026-12-27 — Correction retenue par le chef de projet (« Corriger les
  défauts mineurs », outil de questions interactives). Statut : À faire →
  En cours.
  2026-12-27 — Corrigé dans `emuci-mobile` (commit local `373e5ae`, non
  poussé ; 669 tests verts ; revue PASS). La synthèse des sites porte un
  champ facultatif `stock_raison_impossible` (`"point18h_non_valide"`,
  `"import_absent"`, `null` ou absent), même règle que la fiche du stock du
  matin, appliquée à la date du stock indiquée par `stock_statut` ; absent
  ou inconnu → action considérée possible. Sans ce champ côté API, l'écran
  Sites affichera « À valider » au lieu de « Action impossible ». Effets
  visibles sur l'écran Sites : icône de « À valider » changée. Point
  ouvert sur la date du point 18h retenue : MTT-048. Statut : En cours →
  Réalisé (QA ciblée en cours ; appareil : APK n°9).
  2026-12-27 — QA ciblée PASS (669 tests, analyze 0) ; QA sur téléphone réel
  (Samsung S23, APK n°9) PASS. Statut : Réalisé (avec QA et essai sur
  appareil ; commit `373e5ae` non poussé ; aucune validation du chef de
  projet). Suites : MTT-051 (test à 200 %), MTT-052 (rangement).
  2026-12-27 — Commit `373e5ae` poussé sur le dépôt privé `emuci-mobile`
  (`main`, `94d899e..373e5ae`, avance rapide), sur accord du chef de projet
  (« oui pousse »). Statut inchangé : Réalisé.

## MTT-037 — « Conforme (automatique) » après une validation manuelle

- **Objectif** : afficher le bon statut après une validation manuelle du
  stock du matin.
- **Contexte** : point ouvert relevé le 2026-12-27 (MTT-033).
- **Périmètre** : À compléter.
- **Priorité** : À fixer
- **Dépendances** : MTT-033.
- **Critères d'acceptation** : À compléter.
- **Risques** : statut trompeur.
- **Complexité indicative** : À compléter.
- **Statut** : Réalisé (2026-12-27)
- **Tests** : 669 tests verts ; revue PASS ; QA ciblée PASS (669 tests,
  analyze 0) ; QA sur téléphone réel PASS (APK n°9, 2026-12-27 : aucune
  mention « (automatique) »).
- **Références** : MTT-033.
- **Historique** : 2026-12-27 — créé (À faire).
  2026-12-27 — Correction retenue par le chef de projet (« Corriger les
  défauts mineurs », outil de questions interactives). Statut : À faire →
  En cours.
  2026-12-27 — Corrigé dans `emuci-mobile` (commit local `373e5ae`, non
  poussé ; 669 tests verts ; revue PASS). Écart assumé : la mention
  « (automatique) » n'est plus affichée, car `valide_auto` est aussi posé
  par le bouton manuel « Valider le stock » (comme l'action `valider_auto`
  de l'ERP). Statut : En cours → Réalisé (QA ciblée en cours ; appareil :
  APK n°9).
  2026-12-27 — QA ciblée PASS (669 tests, analyze 0) ; QA sur téléphone réel
  (Samsung S23, APK n°9) PASS. Statut : Réalisé (avec QA et essai sur
  appareil ; commit `373e5ae` non poussé ; aucune validation du chef de
  projet).
  2026-12-27 — Commit `373e5ae` poussé sur le dépôt privé `emuci-mobile`
  (`main`, `94d899e..373e5ae`, avance rapide), sur accord du chef de projet
  (« oui pousse »). Statut inchangé : Réalisé.

## MTT-038 — Message « Indiquez un commentaire » restant après enregistrement

- **Objectif** : effacer le message de saisie une fois l'enregistrement fait.
- **Contexte** : point ouvert relevé le 2026-12-27 (MTT-033).
- **Périmètre** : À compléter.
- **Priorité** : À fixer
- **Dépendances** : MTT-033.
- **Critères d'acceptation** : À compléter.
- **Risques** : message trompeur.
- **Complexité indicative** : À compléter.
- **Statut** : Réalisé (2026-12-27)
- **Tests** : 669 tests verts ; revue PASS ; QA ciblée PASS (669 tests,
  analyze 0) ; QA sur téléphone réel PASS (APK n°9, 2026-12-27 : message
  neutre « Pour réviser la décision, modifiez un choix ci-dessus. » après
  enregistrement).
- **Références** : MTT-033 ; MTT-049.
- **Historique** : 2026-12-27 — créé (À faire).
  2026-12-27 — Correction retenue par le chef de projet (« Corriger les
  défauts mineurs », outil de questions interactives). Statut : À faire →
  En cours.
  2026-12-27 — Corrigé dans `emuci-mobile` (commit local `373e5ae`, non
  poussé ; 669 tests verts ; revue PASS). Statut : En cours → Réalisé (QA
  ciblée en cours ; appareil : APK n°9).
  2026-12-27 — QA ciblée PASS (669 tests, analyze 0) ; QA sur téléphone réel
  (Samsung S23, APK n°9) PASS. Statut : Réalisé (avec QA et essai sur
  appareil ; commit `373e5ae` non poussé ; aucune validation du chef de
  projet). Point voisin relevé : champ commentaire vide après
  enregistrement (MTT-049).
  2026-12-27 — Commit `373e5ae` poussé sur le dépôt privé `emuci-mobile`
  (`main`, `94d899e..373e5ae`, avance rapide), sur accord du chef de projet
  (« oui pousse »). Statut inchangé : Réalisé.

## MTT-039 — Couleur de « Écart autorisé » différente entre Stock matin et Sites

- **Objectif** : une même couleur pour un même statut.
- **Contexte** : point ouvert relevé le 2026-12-27 (MTT-033).
- **Périmètre** : À compléter.
- **Priorité** : À fixer
- **Dépendances** : MTT-033 ; MTT-034.
- **Critères d'acceptation** : À compléter.
- **Risques** : À compléter.
- **Complexité indicative** : À compléter.
- **Statut** : Réalisé (2026-12-27)
- **Tests** : 669 tests verts ; revue PASS ; QA ciblée PASS (669 tests,
  analyze 0) ; QA sur téléphone réel PASS (APK n°9, 2026-12-27 : statut
  « Écart autorisé », « 2 écarts décidés »).
- **Références** : MTT-033, MTT-034.
- **Historique** : 2026-12-27 — créé (À faire).
  2026-12-27 — Correction retenue par le chef de projet (« Corriger les
  défauts mineurs », outil de questions interactives) ; libellé « Écart
  autorisé » confirmé (MTT-034). Statut : À faire → En cours.
  2026-12-27 — Corrigé dans `emuci-mobile` (commit local `373e5ae`, non
  poussé ; 669 tests verts ; revue PASS). Effet visible sur l'écran Sites :
  « Écart autorisé » en couleur principale. Statut : En cours → Réalisé (QA
  ciblée en cours ; appareil : APK n°9).
  2026-12-27 — QA ciblée PASS (669 tests, analyze 0) ; QA sur téléphone réel
  (Samsung S23, APK n°9) PASS. Statut : Réalisé (avec QA et essai sur
  appareil ; commit `373e5ae` non poussé ; aucune validation du chef de
  projet).
  2026-12-27 — Commit `373e5ae` poussé sur le dépôt privé `emuci-mobile`
  (`main`, `94d899e..373e5ae`, avance rapide), sur accord du chef de projet
  (« oui pousse »). Statut inchangé : Réalisé.

## MTT-040 — Encadré de confirmation en couleur d'avertissement

- **Objectif** : afficher l'encadré « Décision enregistrée » dans une couleur
  de confirmation.
- **Contexte** : point ouvert relevé le 2026-12-27 (MTT-033) ; l'encadré est
  un composant partagé de l'application (modification à mesurer sur tous les
  écrans qui l'utilisent).
- **Périmètre** : À compléter.
- **Priorité** : À fixer
- **Dépendances** : MTT-033.
- **Critères d'acceptation** : À compléter.
- **Risques** : régression visuelle sur les autres écrans utilisant le
  composant.
- **Complexité indicative** : À compléter.
- **Statut** : Réalisé (2026-12-27)
- **Tests** : 669 tests verts ; revue PASS ; QA ciblée PASS (669 tests,
  analyze 0) ; QA sur téléphone réel PASS (APK n°9, 2026-12-27 : encadré
  « Décision enregistrée » vert). Couleur de l'encadré non vérifiée par un
  test automatisé (MTT-051).
- **Références** : MTT-033 ; MTT-051.
- **Historique** : 2026-12-27 — créé (À faire).
  2026-12-27 — Correction retenue par le chef de projet (« Corriger les
  défauts mineurs », outil de questions interactives). Statut : À faire →
  En cours.
  2026-12-27 — Corrigé dans `emuci-mobile` (commit local `373e5ae`, non
  poussé ; 669 tests verts ; revue PASS). Statut : En cours → Réalisé (QA
  ciblée en cours ; appareil : APK n°9).
  2026-12-27 — QA ciblée PASS (669 tests, analyze 0) ; QA sur téléphone réel
  (Samsung S23, APK n°9) PASS. Statut : Réalisé (avec QA et essai sur
  appareil ; commit `373e5ae` non poussé ; aucune validation du chef de
  projet).
  2026-12-27 — Commit `373e5ae` poussé sur le dépôt privé `emuci-mobile`
  (`main`, `94d899e..373e5ae`, avance rapide), sur accord du chef de projet
  (« oui pousse »). Statut inchangé : Réalisé.

## MTT-041 — Réponse du coordinateur masquée en cas de second réajustement

- **Objectif** : conserver la réponse du coordinateur visible quand un second
  réajustement est fait.
- **Contexte** : point ouvert relevé le 2026-12-27 (MTT-033).
- **Périmètre** : À compléter.
- **Priorité** : À fixer
- **Dépendances** : MTT-033.
- **Critères d'acceptation** : À compléter.
- **Risques** : perte d'information pour le GSB.
- **Complexité indicative** : À compléter.
- **Statut** : À faire
- **Tests** : À compléter.
- **Références** : MTT-033.
- **Historique** : 2026-12-27 — créé (À faire).

## MTT-042 — Simulateur : lectures de commandes non gardées par rôle

- **Objectif** : filtrer par rôle les lectures de commandes du simulateur.
- **Contexte** : point ouvert relevé le 2026-12-27 (MTT-033) ; côté serveur,
  le contrôle reviendra à l'API.
- **Périmètre** : données simulées.
- **Priorité** : À fixer
- **Dépendances** : MTT-033 ; MTT-011.
- **Critères d'acceptation** : À compléter.
- **Risques** : démonstration plus permissive que l'ERP.
- **Complexité indicative** : À compléter.
- **Statut** : À faire
- **Tests** : À compléter.
- **Références** : MTT-033, TRV-015.
- **Historique** : 2026-12-27 — créé (À faire).

## MTT-043 — Magasinier et livreur : droit technique d'écriture hérité

- **Objectif** : retirer au magasinier et au livreur le droit technique
  d'écriture sur les points et les réceptions dans l'application.
- **Contexte** : point ouvert relevé le 2026-12-27 (MTT-033) : droit hérité,
  non utilisé par leurs écrans.
- **Périmètre** : application (simulateur).
- **Priorité** : À fixer
- **Dépendances** : MTT-033.
- **Critères d'acceptation** : À compléter.
- **Risques** : écart avec les habilitations de l'ERP.
- **Complexité indicative** : À compléter.
- **Statut** : À faire
- **Tests** : À compléter.
- **Références** : MTT-033.
- **Historique** : 2026-12-27 — créé (À faire).

## MTT-044 — Superviseur : barre du bas à 3 destinations directes sur 360–412 dp

- **Objectif** : améliorer la navigation du superviseur sur petit écran.
- **Contexte** : sur 360–412 dp, la barre du bas du superviseur offre 3
  destinations directes et « Plus » (Commandes, Sites) ; raccourcir les
  libellés permettrait 5 destinations directes. Point ouvert du 2026-12-27.
- **Périmètre** : barre du bas du superviseur.
- **Priorité** : À fixer
- **Dépendances** : MTT-033 ; DEC-027 (même logique pour le coordinateur).
- **Critères d'acceptation** : À compléter.
- **Risques** : À compléter.
- **Complexité indicative** : À compléter.
- **Statut** : À faire
- **Tests** : À compléter.
- **Références** : MTT-033, DEC-027.
- **Historique** : 2026-12-27 — créé (À faire).
  2026-12-27 — Non retenu pour l'instant par le chef de projet (suite
  choisie : défauts mineurs et partage de l'APK n°8). Statut inchangé :
  À faire.

## MTT-045 — Données de démonstration construites au démarrage ; date figée après minuit

- **Objectif** : garder une démonstration cohérente d'un jour à l'autre.
- **Contexte** : les données de démonstration sont construites au démarrage
  de l'application : le lendemain, les sites apparaissent en « point 18h non
  validé » ; si l'application reste ouverte après minuit, la date du stock
  reste figée. Point ouvert du 2026-12-27.
- **Périmètre** : données simulées.
- **Priorité** : À fixer
- **Dépendances** : MTT-033 ; MTT-011.
- **Critères d'acceptation** : À compléter.
- **Risques** : démonstration du 2027-01-04 perturbée selon l'heure ou le
  jour de préparation.
- **Complexité indicative** : À compléter.
- **Statut** : À faire
- **Tests** : À compléter.
- **Références** : MTT-033, RSK-015.
- **Historique** : 2026-12-27 — créé (À faire).

## MTT-046 — Libellé FEB « Visa Direction Générale » contre « Visa PDG »

- **Objectif** : vérifier le libellé de l'étape de visa des FEB.
- **Contexte** : l'application affiche « Visa Direction Générale », l'ERP
  « Visa PDG ». À vérifier (Q-014). Point ouvert du 2026-12-27.
- **Périmètre** : écran des visas du lecteur (PDG).
- **Priorité** : À fixer
- **Dépendances** : MTT-033 ; Q-014.
- **Critères d'acceptation** : À compléter.
- **Risques** : vocabulaire différent entre web et application.
- **Complexité indicative** : À compléter.
- **Statut** : À faire
- **Tests** : À compléter.
- **Références** : MTT-033, Q-014.
- **Historique** : 2026-12-27 — créé (À faire).

## MTT-047 — Achats : section « En validation » limitée à l'acheteur

- **Objectif** : aligner la visibilité de la section « En validation » des
  achats sur l'ERP.
- **Contexte** : dans l'application, la section est limitée à l'acheteur ;
  dans l'ERP, elle concerne l'admin. Point ouvert du 2026-12-27.
- **Périmètre** : écran des achats ; contrat `/api/v1`.
- **Priorité** : À fixer
- **Dépendances** : MTT-033.
- **Critères d'acceptation** : À compléter.
- **Risques** : écart d'habilitation entre web et application.
- **Complexité indicative** : À compléter.
- **Statut** : À faire
- **Tests** : À compléter.
- **Références** : MTT-033, TRV-015.
- **Historique** : 2026-12-27 — créé (À faire).

## MTT-048 — Date du point 18h : synthèse des sites contre fiche du stock du matin

- **Objectif** : retenir la même date de point 18h dans la synthèse des sites
  et dans la fiche du stock du matin.
- **Contexte** : point ouvert relevé le 2026-12-27 lors de la correction de
  MTT-036 (commit local `373e5ae` de `emuci-mobile`). La synthèse des sites
  prend le dernier point 18h envoyé avant la date ; la fiche du stock du
  matin prend toujours la veille. Les dates peuvent donc différer si un site
  n'a pas de point la veille ; ce cas est absent des données de
  démonstration.
- **Périmètre** : synthèse des sites et fiche du stock du matin
  (application) ; contrat `/api/v1`.
- **Priorité** : À fixer
- **Dépendances** : MTT-036 ; TRV-015.
- **Critères d'acceptation** : À compléter (règle de date à aligner).
- **Risques** : statut « Action impossible » ou « À valider » différent
  entre les deux écrans pour un site sans point la veille.
- **Complexité indicative** : À compléter.
- **Statut** : À faire
- **Tests** : À compléter.
- **Références** : MTT-036, TRV-015, `ROADMAP_API_V1.md` § 3 et § 6
  (point 12).
- **Historique** : 2026-12-27 — créé (À faire).

## MTT-049 — Commentaire du GSB vide après enregistrement de la décision

- **Objectif** : clarifier le comportement du champ commentaire après
  l'enregistrement d'une décision du GSB.
- **Contexte** : relevé le 2026-12-27 lors de la QA de l'APK n°9 (MTT-038) :
  après enregistrement, le champ commentaire revient vide avec l'aide
  « Obligatoire… » ; en cas de révision, le GSB doit ressaisir un
  commentaire (comportement à confirmer).
- **Périmètre** : écran Stock matin du GSB (application).
- **Priorité** : À fixer
- **Dépendances** : MTT-038.
- **Critères d'acceptation** : après enregistrement, le champ commentaire
  est prérempli avec le texte saisi par le GSB (champ `commentaire_saisi`,
  distinct du commentaire composé par l'ERP, `validation_stock_matin.php`
  l. 498) ; une révision est reconnue quand un choix est différent **ou** le
  commentaire est différent (aligné sur l'ERP) ; phrase affichée « Pour
  réviser la décision, modifiez un choix ou le commentaire. » ; garde
  anti-double envoi pendant le rechargement ; commentaire vide bloqué.
- **Risques** : aide « Obligatoire… » perçue comme une erreur après un
  enregistrement réussi. Limite connue : la garde anti-double envoi peut
  tomber si la relecture renvoie une copie de cache (MTT-053, lot HTTP).
- **Complexité indicative** : À compléter.
- **Statut** : Réalisé (2026-12-27)
- **Tests** : 685 tests verts ; QA PASS ; revue PASS (cycle de correction 1
  puis vérification PASS). Essai sur appareil non fait le 2026-12-27
  (Samsung S23 débranché) ; essai sur appareil PASS le 2026-12-28 (APK
  n°10, voir l'historique).
- **Références** : MTT-038, MTT-016 (APK n°9), MTT-053 ; contrat
  `commentaire_saisi` (`ROADMAP_API_V1.md`, TRV-015).
- **Historique** : 2026-12-27 — créé (À faire).
  2026-12-27 — Corrigé dans `emuci-mobile` (commits locaux `b9b5ecd` et
  `5ea25ca`, non poussés ; 685 tests verts ; QA PASS ; revue PASS). Statut :
  À faire → Réalisé (essai sur appareil non fait ; aucune validation du chef
  de projet).
  2026-12-27 — Précision sur les commits : `b9b5ecd` = préremplissage
  initial (avec MTT-050, MTT-051, MTT-052) ; `5ea25ca` = cycle de correction
  de MTT-049 (garde anti-double envoi, `commentaire_saisi`, révision
  reconnue sur le commentaire).
  2026-12-28 — Commits poussés avec accord du chef de projet
  (`emuci-mobile` `main` `373e5ae..5ea25ca`). **Essai sur appareil PASS**
  (Samsung S23, APK n°10, passe 2, détail : MTT-016) : décision mixte sur
  Centre, encadré vert « Décision enregistrée », champ prérempli avec le
  seul texte saisi (« essai QA »), bouton inactif avec la phrase de
  révision, actif après modification du commentaire, inactif avec message
  quand le champ est vide, préremplissage conservé au retour sur la fiche.
  Constats mineurs : MTT-055, MTT-056, MTT-057. Statut inchangé : Réalisé
  (aucune validation du chef de projet).

## MTT-050 — Accueil des profils de consultation : compteurs à 0 sur l'appareil

- **Objectif** : comprendre pourquoi l'accueil des profils de consultation
  affiche des compteurs nuls sur l'appareil.
- **Contexte** : sur l'appareil, l'accueil des profils de
  consultation affichait « Points du jour : 0 » et « Engins aujourd'hui :
  0 », alors que les tests simulés donnent des valeurs non nulles. Observé
  le 2026-12-27 vers 11h, avec des données de démonstration conservées.
  Cause non établie : à investiguer.
  Cause établie le 2026-12-27 : le jeu de démonstration ne contenait aucun
  point du jour avant 13h (seul le site Nord avait des points du jour, sur
  un créneau postérieur à l'heure d'observation).
- **Périmètre** : accueil des profils de consultation (application).
- **Priorité** : À fixer
- **Dépendances** : MTT-033.
- **Critères d'acceptation** : les sites Est, Ouest et Centre reçoivent des
  points 9h et 13h au statut « suivi » selon l'heure de lancement, placés en
  fin de liste ; « Engins aujourd'hui » exclut les brouillons ; à 11h05 :
  3 points et 40 engins ; avant 9h et après minuit : 0 (aucun créneau
  commencé). Limite : données figées à l'heure de lancement (relancer
  l'application pour obtenir les points de 13h ; voir aussi MTT-045).
- **Risques** : démonstration trompeuse (activité du jour présentée comme
  nulle).
- **Complexité indicative** : À compléter.
- **Statut** : Réalisé (2026-12-27)
- **Tests** : `accueil_compteurs_horloge_test` (8 tests) ; 685 tests verts ;
  QA PASS ; revue PASS (cycle de correction 1 puis vérification PASS). Essai
  sur appareil non fait le 2026-12-27 (Samsung S23 débranché) ; essai sur
  appareil PASS le 2026-12-28 (APK n°10, voir l'historique).
- **Références** : MTT-033, MTT-016, MTT-045.
- **Historique** : 2026-12-27 — créé (À faire).
  2026-12-27 — Cause établie et corrigée dans `emuci-mobile` (commits
  locaux `b9b5ecd` et `5ea25ca`, non poussés ; 685 tests verts ; QA PASS ;
  revue PASS). Statut : À faire → Réalisé (essai sur appareil non fait ;
  aucune validation du chef de projet).
  2026-12-27 — Précision sur les commits : MTT-050 est dans `b9b5ecd` ;
  `5ea25ca` est le cycle de correction de MTT-049.
  2026-12-28 — Commits poussés avec accord du chef de projet
  (`emuci-mobile` `main` `373e5ae..5ea25ca`). **Essai sur appareil PASS**
  (Samsung S23, APK n°10, détail : MTT-016) : passe 1 à 08:50 avec
  compteurs à 0, attendu avant 9h (FAIL de protocole, pas un défaut) ;
  passe 2 après fermeture et réouverture à 09:31 : gestionnaire des
  opérations « Points du jour » 3 et « Engins » 40 (13 + 16 + 11, cohérent
  avec Points et Sites), direction « Engins » 40. Limite connue rappelée :
  données figées à l'heure du premier démarrage de l'application (MTT-045).
  Statut inchangé : Réalisé (aucune validation du chef de projet).

## MTT-051 — Tests à ajouter : Sites à 200 % et couleur de l'encadré

- **Objectif** : compléter les tests automatisés des corrections MTT-036 et
  MTT-040.
- **Contexte** : relevé le 2026-12-27 : tests manquants pour l'écran Sites à
  200 % avec « Action impossible », et pour la couleur de l'encadré
  « Décision enregistrée ».
- **Périmètre** : tests de l'application.
- **Priorité** : À fixer (sévérité basse)
- **Dépendances** : MTT-036 ; MTT-040.
- **Critères d'acceptation** : tests de l'écran Sites à 200 % pour Sud et
  Est (« Action impossible »), en liste et en détail ; test de la couleur de
  l'encadré « Décision enregistrée ».
- **Risques** : régression non détectée sur grand texte ou sur la couleur du
  composant partagé.
- **Complexité indicative** : À compléter.
- **Statut** : Réalisé (2026-12-27)
- **Tests** : tests ajoutés (ci-dessus) ; 685 tests verts ; QA PASS ; revue
  PASS (cycle de correction 1 puis vérification PASS).
- **Références** : MTT-036, MTT-040.
- **Historique** : 2026-12-27 — créé (À faire).
  2026-12-27 — Tests ajoutés dans `emuci-mobile` (commits locaux `b9b5ecd`
  et `5ea25ca`, non poussés). Statut : À faire → Réalisé.
  2026-12-27 — Précision sur les commits : MTT-051 est dans `b9b5ecd` ;
  `5ea25ca` est le cycle de correction de MTT-049.

## MTT-052 — Rangement : import mutuel entre écrans, style du texte de raison

- **Objectif** : ranger le code touché par MTT-036.
- **Contexte** : relevé le 2026-12-27 : import mutuel entre `sites_screen`
  et `site_synthese_screen` ; style du texte de raison (« Action
  impossible ») à reprendre.
- **Périmètre** : code de l'application (écran Sites, synthèse d'un site).
- **Priorité** : À fixer (sévérité basse)
- **Dépendances** : MTT-036.
- **Critères d'acceptation** : `valeurStockMatin` déplacé dans
  `lecture_widgets.dart` (fin de l'import mutuel) ; texte de raison affiché
  avec `ValeurTexte`.
- **Risques** : À compléter.
- **Complexité indicative** : À compléter.
- **Statut** : Réalisé (2026-12-27)
- **Tests** : 685 tests verts ; QA PASS ; revue PASS (cycle de correction 1
  puis vérification PASS).
- **Références** : MTT-036.
- **Historique** : 2026-12-27 — créé (À faire).
  2026-12-27 — Rangement fait dans `emuci-mobile` (commits locaux `b9b5ecd`
  et `5ea25ca`, non poussés). Statut : À faire → Réalisé.
  2026-12-27 — Précision sur les commits : MTT-052 est dans `b9b5ecd` ;
  `5ea25ca` est le cycle de correction de MTT-049.

## MTT-053 — Garde anti-double envoi levée sur une copie de cache

- **Objectif** : empêcher un second envoi de la décision du GSB quand la
  relecture après action renvoie une copie de cache.
- **Contexte** : relevé le 2026-12-27 lors de la correction de MTT-049. La
  garde anti-double envoi tombe si la relecture renvoie une copie de cache
  antérieure à la décision (`cached_read.dart` l. 57-59, sur
  `NetworkException`). Sans effet sur les données simulées ; concerne le
  branchement sur l'API (lot HTTP).
- **Périmètre** : application (lecture avec cache, écran Stock matin du
  GSB).
- **Priorité** : À fixer (sévérité basse)
- **Dépendances** : MTT-049 ; MTT-023.
- **Critères d'acceptation** : ne lever la garde que si la fiche relue n'est
  pas issue du cache, ou invalider le cache du site après une action (piste
  à choisir).
- **Risques** : double envoi ou décision affichée périmée en réseau
  instable.
- **Complexité indicative** : À compléter.
- **Statut** : À faire
- **Tests** : À compléter.
- **Références** : MTT-049, MTT-023, TRV-015.
- **Historique** : 2026-12-27 — créé (À faire).

## MTT-054 — API mobile v1 — L0 socle + authentification

- **Objectif** : réaliser le lot L0 de l'API mobile (socle et
  authentification) selon `ROADMAP_API_V1.md` et DEC-040.
- **Contexte** : code dans `api-mobile/v1/` du fork de l'ERP, branche
  `feature/mobile-api` (worktree séparé) ; aucun fichier existant modifié ;
  non commité au moment de l'écriture (2026-12-27), puis commit local
  `98410f6` (2026-12-27, non poussé). Le sujet transverse
  reste TRV-015.
- **Périmètre** : routes `POST /auth/login`, `POST /auth/refresh`,
  `POST /auth/logout` (par `Bearer` ou `refresh_token`), `GET /me` ; jetons
  selon l'option B ; interrupteur `API_MOBILE_ENABLED` ; listes blanches
  d'adresses e-mail et d'appareils ; neutralisation des en-têtes
  `X-Forwarded-For` et `X-Real-IP` ; réponse 415 sur type de contenu non
  accepté ; migration `api_tokens` (colonne `famille_debut`, index sur
  `expires_at`) et `api_idempotence`, appliquée **sur Docker local
  uniquement**, ainsi que la migration existante de verrouillage des
  connexions (non chargée par `initdb.sh`, TRV-013) en local.
- **Priorité** : À fixer
- **Dépendances** : TRV-015 ; DEC-040 ; Q-013.
- **Critères d'acceptation** : 17 critères de QA (détail dans le compte
  rendu de QA, non reproduit ici).
- **Risques** : RSK-021 (XSS de la fenêtre de détail du journal d'audit,
  TRV-024) ; activation sur un environnement partagé subordonnée à TRV-024.
- **Complexité indicative** : À compléter.
- **Statut** : Réalisé (2026-12-27 ; revue de vérification du cycle 2 PASS ;
  commit local `98410f6` sur `feature/mobile-api`, non poussé)
- **Tests** : scénarios 103 réussis / 0 échec ; QA PASS (17 critères) ;
  revue de sécurité FAIL (XSS stockée via `device_label` vers la fenêtre de
  détail du journal d'audit) → cycle de correction 1 → vérification PASS
  avec la remarque M-A (`X-Forwarded-For`) → cycle de correction 2 →
  revue de vérification du cycle 2 PASS (2026-12-27), aucun constat sur le
  périmètre. Corrigés : M-A (en-têtes `X-Forwarded-For` et `X-Real-IP`
  neutralisés avant `auth_login`, `index.php`) et L-A (listes blanches
  réappliquées dans `api_audit`). Scénarios 103/0.
- **Hors périmètre signalé (LOW)** : `get_ip()` de l'ERP accepte toujours
  une adresse IP valide mais fausse (intégrité du journal d'audit, TRV-018).
- **Restes** : M-1 fenêtre de grâce du rafraîchissement (Q-013 point 13) ;
  L-3 avertissements PHP de l'ERP transformés en 500 (choix volontaire) ;
  purge des jetons ; CORS ; accès depuis le réseau local (port non publié
  sans modifier `docker-compose.yml`) ; test avec la colonne
  `sites.operation` ; tests sous PHP-FPM.
- **Références** : TRV-015, DEC-040, Q-013, TRV-013, TRV-018, TRV-024,
  RSK-021, `ROADMAP_API_V1.md`, MTT-023.
- **Historique** : 2026-12-27 — créé (Réalisé, non commité ; vérification
  finale de la revue de sécurité du cycle 2 en cours).
  2026-12-27 — revue de vérification du cycle 2 PASS (aucun constat sur le
  périmètre) ; M-A et L-A corrigés ; scénarios 103/0 ; commit local
  `98410f6` sur `feature/mobile-api` (seuls des fichiers sous
  `api-mobile/v1/`), non poussé.
  2026-12-28 — Poussé avec accord du chef de projet (« Oui vas y pousse »)
  sur le fork de l'ERP : nouvelle branche `feature/mobile-api` (`98410f6`).
  Aucun nouveau commit sur `upstream/main` (`c26ced4`), pas de rebase
  nécessaire. Aucune PR. Activation sur un environnement partagé toujours
  subordonnée à TRV-024 (PR n°1 transmise, non fusionnée ; RSK-021).
  Statut inchangé : Réalisé.

## MTT-055 — Message temporaire « Décision enregistrée… » recouvrant le bouton

- **Objectif** : éviter que le message temporaire de confirmation masque le
  bouton de la décision du GSB.
- **Contexte** : relevé le 2026-12-28 lors de l'essai sur appareil de l'APK
  n°10 (Samsung S23, MTT-016) : le message temporaire « Décision
  enregistrée… » recouvre brièvement le bouton.
- **Périmètre** : écran Stock matin du GSB (application).
- **Priorité** : À fixer (sévérité basse)
- **Dépendances** : MTT-049.
- **Critères d'acceptation** : À compléter.
- **Risques** : action masquée quelques instants après l'enregistrement.
- **Complexité indicative** : À compléter.
- **Statut** : À faire
- **Tests** : À compléter.
- **Références** : MTT-049, MTT-016 (APK n°10).
- **Historique** : 2026-12-28 — créé (À faire).

## MTT-056 — Aucune confirmation en quittant la fiche avec un commentaire modifié non enregistré

- **Objectif** : décider s'il faut prévenir le GSB qui quitte la fiche du
  stock du matin avec un commentaire modifié non enregistré.
- **Contexte** : relevé le 2026-12-28 lors de l'essai sur appareil de l'APK
  n°10 (MTT-016) : quitter la fiche avec un commentaire modifié non
  enregistré ne demande pas de confirmation.
- **Périmètre** : écran Stock matin du GSB (application).
- **Priorité** : À fixer (sévérité basse)
- **Dépendances** : MTT-049.
- **Critères d'acceptation** : À compléter (comportement à décider).
- **Risques** : perte possible d'une saisie non enregistrée (à vérifier).
- **Complexité indicative** : À compléter.
- **Statut** : À faire
- **Tests** : À compléter.
- **Références** : MTT-049, MTT-016 (APK n°10).
- **Historique** : 2026-12-28 — créé (À faire).

## MTT-057 — Statut d'une décision mixte du GSB : « Écart autorisé » à confirmer

- **Objectif** : confirmer le statut affiché pour une décision mixte du GSB
  (lignes réajustées et écarts autorisés dans la même décision).
- **Contexte** : relevé le 2026-12-28 lors de l'essai sur appareil de l'APK
  n°10 (MTT-016) : une décision mixte sur Centre (1 réajustée, 1 écart
  autorisé) prend le statut « Écart autorisé ». Dans le simulateur, la
  priorité est refuse > autorise_ecart > reajuste. Règle à confirmer avec
  le métier et avec le comportement de l'ERP.
- **Périmètre** : simulateur de l'application ; contrat `/api/v1`
  (TRV-015).
- **Priorité** : À fixer
- **Dépendances** : MTT-034 ; TRV-015.
- **Critères d'acceptation** : règle confirmée (métier / ERP) et appliquée
  au simulateur et au contrat.
- **Risques** : statut différent entre l'application et l'ERP.
- **Complexité indicative** : À compléter.
- **Statut** : À faire
- **Tests** : À compléter.
- **Références** : MTT-034, MTT-049, MTT-016, `ROADMAP_API_V1.md`, TRV-015.
- **Historique** : 2026-12-28 — créé (À faire).

## MTT-058 — Application ↔ API L0 : connexion, profil, déconnexion en mode serveur

- **Objectif** : brancher l'authentification de l'application sur l'API
  mobile L0 (MTT-054).
- **Contexte** : dépôt `emuci-mobile`, branche locale
  `feature/mobile-api-l0`, commit `9a13f42` (2026-12-28, non poussé).
  Décisions : DEC-042, DEC-043.
- **Périmètre** : connexion, profil et déconnexion en mode serveur ;
  renouvellement du jeton **sérialisé** (une seule requête de renouvellement
  à la fois, compteur de génération de session) ; identité d'appareil
  (identifiant aléatoire conservé + modèle réel) ; messages d'erreur en
  français ; trafic en clair autorisé **seulement en version de débogage**
  vers `127.0.0.1` / `localhost`.
- **Priorité** : À fixer
- **Dépendances** : MTT-054, MTT-023, DEC-042, DEC-043.
- **Critères d'acceptation** : À compléter (non fournis dans le brief).
- **Risques** : RSK-017 (pas d'essai sur appareil de ce lot).
- **Complexité indicative** : À compléter.
- **Statut** : Réalisé, essai appareil PASS (2026-12-28 ; à la création :
  essai sur appareil non fait, S23 déconnecté ; essai fait le jour même,
  voir Historique)
- **Tests** : relecture FAIL HIGH (course pendant le renouvellement du
  jeton) → corrigée ; vérification PASS avec 2 LOW corrigés ; 731 tests.
  Une version de débogage « serveur » est compilée, à installer sur le S23
  dès sa reconnexion (`adb reverse`, port `tcp:8081`, vers l'API locale,
  DEC-042).
- **Restes** : essai sur appareil L0 avec les comptes de test ; puis
  réinstaller l'APK de démonstration n°10 (MTT-016) ; push de la branche
  avec accord du chef de projet.
- **Références** : MTT-054, MTT-023, MTT-059, MTT-067, MTT-069, DEC-042,
  DEC-043, Q-013.
- **Historique** : 2026-12-28 — créé (Réalisé, non poussé, appareil non
  testé).
  2026-12-28 — Essai sur appareil réel, 19:09-19:41, Samsung S23 Ultra
  (débogage sans fil, `adb reverse tcp:8081` vers l'API locale), version
  debug serveur « 1.0.0-api-l1 » (versionCode 11, application `3006732`
  sur `feature/mobile-api-l1` ; API `01fe705`) installée par-dessus l'APK
  de démonstration n°10 (versionCode 10). **Verdict QA : PASS.** Volet L0 :
  mauvais mot de passe → « Identifiant ou mot de passe incorrect » ; audit :
  modèle réel « samsung SM-S918B » dans la description des connexions et
  déconnexions ; renouvellement naturel du jeton après 15 min, une seule
  rotation, ancienne paire révoquée, sans déconnexion ; réouverture :
  session conservée ; déconnexion : famille de jetons révoquée ; réseau
  coupé → « Connexion au serveur impossible. Vérifiez le réseau. ».
  **Limite** : la réouverture prouve une reprise, pas un redémarrage à
  froid (arrêt forcé de l'application non autorisé). Base locale remise en
  état. Une première tentative a été interrompue (appel vidéo en cours sur
  le téléphone, l'agent s'est arrêté sans interagir), puis une fin de
  session ; reprise sans perte. Constats ouverts : MTT-067, MTT-069.
  Statut : Réalisé → Réalisé, essai appareil PASS (non poussé).

## MTT-059 — API L1 « lecture » et branchement de l'application

- **Objectif** : réaliser le lot L1 (lecture seule) de l'API mobile et le
  brancher dans l'application.
- **Contexte** : API, commit `01fe705` sur `feature/mobile-api` du fork de
  l'ERP (non poussé ; seuls des fichiers sous `api-mobile/v1/`) ;
  application, commit `3006732` sur la branche locale
  `feature/mobile-api-l1` de `emuci-mobile` (non poussé). Décisions :
  DEC-041, DEC-044.
- **Périmètre** : 13 routes — notifications (liste, lue, tout-lu ; état de
  lecture par utilisateur, table `api_notifications_lues`, migration dans
  `api-mobile/v1/sql/` appliquée en local seulement ; texte brut, balises
  retirées) ; stock du site (bobines, PMMA, rivets) ; points (liste avec
  `date` ou `mois`, détail) ; blocage de saisie ; accueil du coordinateur
  (corrections, réajustements, réceptions, commandes). Droits alignés sur le
  web : commandes selon la règle `cmd_visible` copiée
  (`pages/commandes.php`) ; réajustements selon la garde copiée de
  `pages/validation_stock_matin.php` ; coordinateur limité à son site ;
  point d'un autre site → 404. Contrats : `ROADMAP_API_V1.md` § 3.
- **Priorité** : À fixer
- **Dépendances** : MTT-054, MTT-058, DEC-041, DEC-044, TRV-027.
- **Critères d'acceptation** : À compléter (non fournis dans le brief).
- **Risques** : RSK-022 (dérive des copies documentées) ; RSK-021
  (activation sur un environnement partagé).
- **Complexité indicative** : À compléter.
- **Statut** : Réalisé, essai appareil PASS (2026-12-28 ; à la création :
  essai sur appareil non fait ; essai fait le jour même, voir Historique)
- **Tests** : scénarios L1 129/0, L0 103/0 ; application 750 tests.
  Cycles : QA FAIL HIGH (livreur et magasinier voyaient toutes les
  commandes) → corrigé ; revue PASS + MEDIUM (droit des réajustements) →
  corrigé ; vérification PASS.
- **Restes** : MTT-060 à MTT-066 ; PR d'extraction à proposer au
  mainteneur (TRV-027) ; push avec accord du chef de projet ; essai sur
  appareil.
- **Références** : TRV-015, DEC-041, DEC-044, WEB-011, WEB-012, WEB-013,
  TRV-027, RSK-022, MTT-068, `ROADMAP_API_V1.md`.
- **Historique** : 2026-12-28 — créé (Réalisé, non poussé, appareil non
  testé).
  2026-12-28 — Essai sur appareil réel (même session que MTT-058 : S23
  Ultra, 19:09-19:41, version debug serveur « 1.0.0-api-l1 »,
  versionCode 11). **Verdict QA : PASS.** Accueil coordinateur réel (nom,
  site GUICHET UNIQUE ABIDJAN, blocage réel « stock du 01/06/2026 non validé
  par le GSB », 2 réceptions à confirmer) ; stock (bobines et rivets
  identiques à la base) ; notifications sans balise HTML ; historique des
  points par mois. 9 profils sans plantage : coordinateur et gestionnaire
  des opérations ont un accueil relié ; superviseur, GSB, lecteur,
  gestionnaire de stock, superviseur achats, livreur (« À récupérer ») et
  magasinier (« À préparer ») affichent « Cette fonction n'est pas encore
  reliée au serveur » — **attendu** : ces lectures relèvent des lots
  suivants (DEC-044 ne couvre que l'accueil coordinateur ; commandes sans
  site = L5) ; super-admin → « Utilisez l'application web ». Constat
  ouvert : MTT-068. Statut : Réalisé → Réalisé, essai appareil PASS (non
  poussé).

## MTT-060 — Pastille des notifications au-delà de 50 notifications

- **Objectif** : éviter une pastille de notifications non lues qui reste
  allumée.
- **Contexte** : relevé lors du lot L1 (2026-12-28) : `GET /notifications`
  renvoie les 50 dernières ; au-delà, la pastille peut rester allumée.
- **Priorité** : À fixer (LOW, à arbitrer) — **Dépendances** : MTT-059.
- **Critères d'acceptation** : À compléter.
- **Statut** : À faire — **Références** : MTT-059, DEC-044.
- **Historique** : 2026-12-28 — créé (À faire).

## MTT-061 — `TypePoint` sans valeur « historique »

- **Objectif** : afficher correctement un point de type « historique ».
- **Contexte** : relevé lors du lot L1 (2026-12-28) : l'énumération
  `TypePoint` de l'application n'a pas de valeur « historique » ; un tel
  point s'affiche « Point ».
- **Priorité** : À fixer — **Dépendances** : MTT-059.
- **Critères d'acceptation** : À compléter.
- **Statut** : À faire — **Références** : MTT-059.
- **Historique** : 2026-12-28 — créé (À faire).

## MTT-062 — `StatutCorrection` incomplet

- **Objectif** : prendre en charge les statuts `coord_repond`, `valide` et
  `annule` des corrections de bobines.
- **Contexte** : relevé lors du lot L1 (2026-12-28) ; à traiter quand la
  liste complète des corrections sera reliée.
- **Priorité** : À fixer — **Dépendances** : MTT-059.
- **Critères d'acceptation** : À compléter.
- **Statut** : À faire — **Références** : MTT-059.
- **Historique** : 2026-12-28 — créé (À faire).

## MTT-063 — Commandes inter-sites fournies par le site du coordinateur non renvoyées

- **Objectif** : décider s'il faut renvoyer au coordinateur les commandes
  inter-sites que son site fournit.
- **Contexte** : lot L1 (2026-12-28) : l'API en renvoie moins que le web ;
  écart documenté.
- **Priorité** : À fixer — **Dépendances** : MTT-059.
- **Critères d'acceptation** : À compléter.
- **Statut** : À faire — **Références** : MTT-059.
- **Historique** : 2026-12-28 — créé (À faire).

## MTT-064 — Fichiers `fichier_fiche` et `photo_livraison` non téléchargeables

- **Objectif** : permettre à l'application d'ouvrir ces fichiers.
- **Contexte** : lot L1 (2026-12-28) : fichiers non téléchargeables par
  l'application ; route protégée par jeton à prévoir.
- **Priorité** : À fixer — **Dépendances** : MTT-059.
- **Critères d'acceptation** : À compléter.
- **Statut** : À faire — **Références** : MTT-059.
- **Historique** : 2026-12-28 — créé (À faire).

## MTT-065 — Lot L2 : écriture du point journalier

- **Objectif** : réaliser l'écriture du point journalier par l'API et
  l'application.
- **Contexte** : suite du lot L1 (MTT-059) ; règle mixte DEC-041.
- **Critères d'acceptation** (relevés lors du lot L1, 2026-12-28) : la route
  d'écriture d'un point **recalcule le blocage côté serveur** ;
  l'application **ne se débloque pas** si le blocage n'a pas pu être lu.
  Autres : À compléter.
- **Priorité** : À fixer — **Dépendances** : MTT-059, TRV-027, DEC-041.
- **Statut** : À faire — **Références** : `ROADMAP_API_V1.md` § 3 et § 5.
- **Historique** : 2026-12-28 — créé (À faire).

## MTT-066 — Messages de blocage à adapter au mobile

- **Objectif** : adapter les messages de blocage repris du web
  (« sur cette page », « menu Commandes ») au contexte de l'application.
- **Contexte** : lot L1 (2026-12-28) : messages copiés du web (DEC-044).
- **Priorité** : À fixer (plus tard) — **Dépendances** : MTT-059.
- **Critères d'acceptation** : À compléter.
- **Statut** : À faire — **Références** : MTT-059, DEC-044.
- **Historique** : 2026-12-28 — créé (À faire).

## MTT-067 — Proposition d'empreinte affichée pour un profil non pris en charge

- **Objectif** : ne pas proposer l'activation de l'empreinte à un profil
  que l'application ne prend pas en charge.
- **Contexte** : essai sur appareil réel du 2026-12-28 (MTT-058) : avec le
  profil super-admin, l'application affiche l'écran « Utilisez l'application
  web », mais la proposition d'activer l'empreinte s'affiche aussi.
- **Priorité** : À fixer (LOW) — **Dépendances** : MTT-058.
- **Critères d'acceptation** : À compléter.
- **Statut** : À faire — **Références** : MTT-058.
- **Historique** : 2026-12-28 — créé (À faire).

## MTT-068 — Données en cache à l'ouverture du Point du jour et mois initial de « Points du mois »

- **Objectif** : vérifier, puis corriger si besoin, la fraîcheur des données
  affichées à l'ouverture des écrans et le mois proposé par défaut.
- **Contexte** : essai sur appareil réel du 2026-12-28 (MTT-059) : Point du
  jour et rivets affichent des données en cache d'environ 15 min sans
  rechargement visible à l'ouverture de l'écran ; « Points du mois » s'ouvre
  sur juin 2026 (peut-être le dernier mois avec données — non vérifié)
  plutôt que sur le mois courant.
- **Priorité** : À fixer (LOW, à vérifier) — **Dépendances** : MTT-059.
- **Critères d'acceptation** : À compléter.
- **Statut** : À faire — **Références** : MTT-059, MTT-053, DEC-044.
- **Historique** : 2026-12-28 — créé (À faire).

## MTT-069 — Deux lignes d'audit par connexion mobile, `user_agent` vide

- **Objectif** : évaluer la trace d'audit laissée par une connexion depuis
  l'application.
- **Contexte** : essai sur appareil réel du 2026-12-28 (MTT-058) : chaque
  connexion mobile écrit 2 lignes d'audit (la connexion web standard et une
  ligne « [Application mobile] ») ; la colonne `user_agent` est vide. La
  ligne web en plus avait été acceptée par DEC-040 (TRV-015) ; le
  `user_agent` vide rejoint la proposition TRV-017 (`audit_log()` ne
  renseigne pas `user_agent`).
- **Priorité** : Information (à évaluer avec TRV-017) — **Dépendances** :
  MTT-058, TRV-017, DEC-040.
- **Critères d'acceptation** : À compléter.
- **Statut** : À faire — **Références** : MTT-058, TRV-015, TRV-017,
  DEC-040.
- **Historique** : 2026-12-28 — créé (À faire).
