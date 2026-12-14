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
