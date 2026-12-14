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
| MTT-002 | Mesure à l'écran des écrans prioritaires | 1 | P1 | MTT-001, MTT-003 | À faire |
| MTT-003 | Matrice de non-régression desktop initiale | 1 | P1 | MTT-001 | À faire |
| MTT-004 | Confronter l'audit mobile aux mesures | 1 | P2 | MTT-002 | À faire |
| TAB-001 | Écrans candidats au maître-détail en tablette | 1 | P2 | MTT-002 | À faire |

Références transverses utiles à la phase 1 : TRV-011 (zones de conflit),
TRV-006 (aucun test automatisé), TRV-013 (`docker/initdb.sh` non à jour),
TRV-014 (nombre de tables à réconcilier).

Ordre recommandé (2026-12-14) : MTT-003 (captures desktop de référence) avant
toute modification, puis MTT-002.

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
- **Complexité indicative** : moyenne.
- **Statut** : À faire
- **Tests** : la mesure est elle-même le livrable ; méthode et script décrits dans le rapport.
- **Références** : `audits/AUDIT_MOBILE_2026-12.md`, Q-006, RSK-009.
- **Historique** : 2026-12-14 — notes volumétrie et outillage ajoutées ; à réaliser après MTT-003.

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
- **Statut** : À faire
- **Tests** : rejouer la matrice après chaque lot.
- **Références** : directive §20, RSK-003.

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
