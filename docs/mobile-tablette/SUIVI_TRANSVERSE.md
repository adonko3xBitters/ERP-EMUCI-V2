# Registre TRV — sujets transverses

Sujets de catégorie E (TRANSVERSE) : composants partagés ou susceptibles
d'avoir un impact sur plusieurs interfaces. Toute intervention transverse exige
une justification, une analyse et l'accord du chef de projet ; elle n'est
jamais présentée comme une simple modification mobile.

Statuts autorisés : À qualifier, Identifié, À transmettre, Transmis, À arbitrer,
Planifié, En cours, À tester, Corrigé, Validé, Reporté, Abandonné.

Priorités : P0 — Critique ; P1 — Haute ; P2 — Moyenne ; P3 — Faible.

Les secrets ne sont jamais recopiés dans ce registre.

## Synthèse

| ID | Sujet | Domaine | Priorité | Statut | Date |
|---|---|---|---|---|---|
| TRV-001 | Absence de protection CSRF applicative | Sécurité | P1 | Identifié | 2026-12-14 |
| TRV-002 | Secrets : mot de passe admin par défaut, ancien secret dans l'historique | Sécurité | P0 si confirmé, sinon P1 | À qualifier | 2026-12-14 |
| TRV-003 | Contrôle d'échappement non branché sur `main` ni sur sa CI | CI / qualité | P1 | Identifié | 2026-12-14 |
| TRV-004 | Double ligne PostgreSQL / MySQL | Coordination | P1 | Identifié | 2026-12-14 |
| TRV-005 | Migrations SQL jouées à la main, sans table de suivi | Base de données | P2 | Identifié | 2026-12-14 |
| TRV-006 | Aucun test automatisé | Qualité | P1 | Identifié | 2026-12-14 |
| TRV-007 | Délai d'inactivité de 15 min pour les coordinateurs terrain | Sessions | P2 | Identifié | 2026-12-14 |
| TRV-008 | Dépendances front chargées par CDN | Dépendances | P3 | Identifié | 2026-12-14 |
| TRV-009 | `CLAUDE.md` inexact (fichier commun) | Documentation de pilotage | P2 | Identifié | 2026-12-14 |
| TRV-010 | Render en plan free (mise en veille) | Infrastructure | P3 | À qualifier | 2026-12-14 |
| TRV-011 | Zones de conflit avec le chantier web | Coordination | P1 | Identifié | 2026-12-14 |
| TRV-012 | Authentification à deux facteurs (Google Authenticator) | Authentification | P2 | À qualifier | 2026-12-14 |
| TRV-013 | `docker/initdb.sh` : liste de migrations en dur, non à jour (53 chargées, 69 PostgreSQL manquantes) | Environnement local / base de données | P1 | Identifié | 2026-12-14 |
| TRV-014 | Nombre de tables : cahier des charges (114 / 133) contre base locale (103 / 128) | Documentation / base de données | P3 | À qualifier | 2026-12-14 |
| TRV-015 | API pour l'application native (backend commun, authentification, sécurité) | API / authentification / sécurité | Non fixée (à arbitrer) | Identifié | 2026-12-24 |

---

## TRV-001 — Absence de protection CSRF applicative

- **Pourquoi** : les formulaires et les 332 actions AJAX des pages ne portent pas
  de jeton CSRF ; seule la politique SameSite=Lax du cookie de session protège.
  L'ouverture aux téléphones sur le terrain augmente l'exposition.
- **Modules concernés** : toutes les pages à formulaire ou action AJAX ; `includes/session.php`.
- **Parcours impactés** : tous les parcours d'écriture (point journalier, commandes, validations, administration).
- **Risques de régression** : rejet de requêtes légitimes si un jeton manque sur une action.
- **Alternatives étudiées** : À étudier.
- **Stratégie de compatibilité** : À étudier.
- **Stratégie de tests** : À étudier.
- **Stratégie de déploiement** : À étudier.
- **Stratégie de retour arrière** : À étudier.
- **Arbitrages nécessaires** : priorité et calendrier par rapport à l'ouverture terrain.
- **Statut de coordination** : non engagé.
- **Priorité** : P1 — **Statut** : Identifié — **Historique** : 2026-12-14 — Identifié.

## TRV-002 — Secrets exposés ou par défaut

- **Pourquoi** : le cahier des charges signale un mot de passe administrateur par
  défaut et un ancien secret présent dans l'historique Git. L'état réel n'est
  pas vérifié. Ne jamais recopier ces valeurs.
- **Modules concernés** : comptes administrateurs ; historique Git ; fournisseurs d'hébergement.
- **Parcours impactés** : administration ; potentiellement l'ensemble des données.
- **Risques de régression** : aucun pour la vérification ; une rotation de secret
  peut interrompre un service si mal coordonnée.
- **Alternatives étudiées** : À étudier.
- **Stratégie de compatibilité** : À étudier.
- **Stratégie de tests** : À étudier.
- **Stratégie de déploiement** : À étudier.
- **Stratégie de retour arrière** : À étudier.
- **Arbitrages nécessaires** : réponse à Q-004.
- **Statut de coordination** : non engagé.
- **Priorité** : P0 si confirmé, sinon P1 — **Statut** : À qualifier — **Historique** : 2026-12-14 — À qualifier.

## TRV-003 — Contrôle d'échappement non branché sur `main`

- **Pourquoi** : `tools/controle_echappement.php` existe mais n'est appelé ni par
  un outil de `main` ni par la CI `security-ci.yml` ; il ne l'est que sur la
  ligne MySQL (`tools/verifier.php`, présent uniquement sur `RUTHAXELLE/stockapp`
  `vps-mysql`). La CI ne lance pas non plus `php -l`.
- **Modules concernés** : `.github/workflows/security-ci.yml` ; `tools/`.
- **Parcours impactés** : aucun parcours utilisateur ; qualité des livraisons.
- **Risques de régression** : CI rouge sur des fichiers existants non conformes.
- **Alternatives étudiées** : À étudier.
- **Stratégie de compatibilité** : À étudier.
- **Stratégie de tests** : À étudier.
- **Stratégie de déploiement** : À étudier.
- **Stratégie de retour arrière** : À étudier.
- **Arbitrages nécessaires** : accord du collaborateur web (CI commune).
- **Statut de coordination** : non engagé.
- **Priorité** : P1 — **Statut** : Identifié — **Historique** : 2026-12-14 — Identifié.

## TRV-004 — Double ligne PostgreSQL / MySQL

- **Pourquoi** : `GayeGuy/ERP-EMUCI-V2` `main` (PostgreSQL) et
  `RUTHAXELLE/stockapp` `vps-mysql` (MySQL) évoluent en parallèle ; chaque lot
  mobile devra être reporté sur la ligne MySQL.
- **Modules concernés** : tout code contenant du SQL ; migrations.
- **Parcours impactés** : tous ceux touchés par un lot mobile.
- **Risques de régression** : divergence de comportement entre les deux lignes.
- **Alternatives étudiées** : À étudier (voir ARCH-005, DEC-013).
- **Stratégie de compatibilité** : À étudier.
- **Stratégie de tests** : À étudier.
- **Stratégie de déploiement** : À étudier.
- **Stratégie de retour arrière** : À étudier.
- **Arbitrages nécessaires** : Q-002, Q-003 (qui reporte nos lots).
- **Statut de coordination** : non engagé.
- **Priorité** : P1 — **Statut** : Identifié — **Historique** : 2026-12-14 — Identifié.

## TRV-005 — Migrations SQL jouées à la main

- **Pourquoi** : 133 fichiers SQL ; les migrations sont appliquées à la main,
  sans table de suivi ; l'état réel de chaque base est inconnu.
- **Modules concernés** : `sql/` ; bases Neon, VPS et locales.
- **Parcours impactés** : tout lot qui ajoute une migration.
- **Risques de régression** : migration oubliée ou rejouée sur un environnement.
- **Alternatives étudiées** : À étudier (voir ARCH-003).
- **Stratégie de compatibilité** : À étudier.
- **Stratégie de tests** : À étudier.
- **Stratégie de déploiement** : À étudier.
- **Stratégie de retour arrière** : À étudier.
- **Arbitrages nécessaires** : outillage commun aux deux lignes.
- **Statut de coordination** : non engagé.
- **Priorité** : P2 — **Statut** : Identifié — **Historique** : 2026-12-14 — Identifié.

## TRV-006 — Aucun test automatisé

- **Pourquoi** : aucune suite de tests ; des flux déduisent du stock sous
  transaction (95 `db_begin` dans les pages, 64 `FOR UPDATE`).
- **Modules concernés** : point journalier, commandes, inventaires, validations.
- **Parcours impactés** : tous.
- **Risques de régression** : régressions non détectées lors des lots mobiles.
- **Alternatives étudiées** : À étudier (voir ARCH-004).
- **Stratégie de compatibilité** : À étudier.
- **Stratégie de tests** : À étudier.
- **Stratégie de déploiement** : À étudier.
- **Stratégie de retour arrière** : À étudier.
- **Arbitrages nécessaires** : outillage de test (dépendance de développement).
- **Statut de coordination** : non engagé.
- **Priorité** : P1 — **Statut** : Identifié — **Historique** : 2026-12-14 — Identifié.

## TRV-007 — Délai d'inactivité de 15 min pour les coordinateurs terrain

- **Pourquoi** : la session expire après 15 min d'inactivité (8 h pour le
  livreur, `session_delai_inactivite()`). Un coordinateur en saisie terrain
  interrompue peut perdre sa session.
- **Modules concernés** : `includes/session.php`.
- **Parcours impactés** : point journalier et saisies longues sur mobile.
- **Risques de régression** : affaiblissement de la sécurité si le délai est allongé.
- **Alternatives étudiées** : À étudier.
- **Stratégie de compatibilité** : À étudier.
- **Stratégie de tests** : À étudier.
- **Stratégie de déploiement** : À étudier.
- **Stratégie de retour arrière** : À étudier.
- **Arbitrages nécessaires** : arbitrage sécurité / usage (Q-005).
- **Statut de coordination** : non engagé.
- **Priorité** : P2 — **Statut** : Identifié — **Historique** : 2026-12-14 — Identifié.

## TRV-008 — Dépendances front chargées par CDN

- **Pourquoi** : Google Fonts, Phosphor Icons, Chart.js et jsQR sont chargés
  depuis des CDN : poids, disponibilité sur réseau faible, aucun usage hors ligne.
- **Modules concernés** : `templates/header.php` et pages utilisant ces bibliothèques.
- **Parcours impactés** : tous, sur réseau mobile.
- **Risques de régression** : rendu différent si les ressources sont auto-hébergées.
- **Alternatives étudiées** : À étudier.
- **Stratégie de compatibilité** : À étudier.
- **Stratégie de tests** : À étudier.
- **Stratégie de déploiement** : À étudier.
- **Stratégie de retour arrière** : À étudier.
- **Arbitrages nécessaires** : dépend de Q-006 (réseau sur les sites).
- **Statut de coordination** : non engagé.
- **Priorité** : P3 — **Statut** : Identifié — **Historique** : 2026-12-14 — Identifié.

## TRV-009 — `CLAUDE.md` inexact

- **Pourquoi** : `CLAUDE.md` (fichier commun) qualifie Render de production,
  indique que `git push origin main` déploie (faux depuis le fork), cite un
  rôle `gsb` inexistant (slug réel `gestionnaire_stock_bobines`), liste 5 rôles
  sur 17, a un backlog périmé (`fix_columns.php` déjà supprimé) et désigne
  GayeGuy comme `origin`.
- **Modules concernés** : `CLAUDE.md`.
- **Parcours impactés** : aucun parcours utilisateur ; fiabilité du pilotage.
- **Risques de régression** : conflit avec le collaborateur web si modifié unilatéralement.
- **Alternatives étudiées** : section de renvoi ajoutée à la fin dans le fork (DEC-002).
- **Stratégie de compatibilité** : À étudier.
- **Stratégie de tests** : non applicable.
- **Stratégie de déploiement** : proposition au collaborateur web (PR ou transmission).
- **Stratégie de retour arrière** : non applicable.
- **Arbitrages nécessaires** : accord du collaborateur web.
- **Statut de coordination** : non engagé.
- **Priorité** : P2 — **Statut** : Identifié — **Historique** : 2026-12-14 — Identifié.
  2026-12-27 — Complété (constat lors de l'implémentation des profils
  supplémentaires de l'application, DEC-038) : le slug « gsb » n'existe pas,
  le GSB est `gestionnaire_stock_bobines` ; le « PDG » décrit dans
  `CLAUDE.md` (rôle `pdg`) correspond au rôle `lecteur`. Statut et priorité
  inchangés ; `CLAUDE.md` non modifié.

## TRV-010 — Render en plan free

- **Pourquoi** : `render.yaml` déclare le service `erp-emuci` en plan free
  (mise en veille après inactivité). Gênant seulement si Render sert à des
  utilisateurs réels.
- **Modules concernés** : `render.yaml` ; hébergement.
- **Parcours impactés** : premier accès après inactivité.
- **Risques de régression** : À étudier.
- **Alternatives étudiées** : À étudier.
- **Stratégie de compatibilité** : À étudier.
- **Stratégie de tests** : À étudier.
- **Stratégie de déploiement** : À étudier.
- **Stratégie de retour arrière** : À étudier.
- **Arbitrages nécessaires** : Q-001.
- **Statut de coordination** : non engagé.
- **Priorité** : P3 — **Statut** : À qualifier — **Historique** : 2026-12-14 — À qualifier.

## TRV-011 — Zones de conflit avec le chantier web

- **Pourquoi** : les fichiers les plus retouchés par le développeur web
  (`commandes.php` 122 commits, `point_journalier.php` 104, `groupes_config.php`
  94, `templates/header.php` 28) sont aussi ceux que le mobile doit toucher.
- **Modules concernés** : `templates/header.php`, `includes/groupes_config.php`,
  `pages/commandes.php`, `pages/operations/point_journalier.php`.
- **Parcours impactés** : navigation, commandes, point journalier.
- **Risques de régression** : conflits de fusion, écrasement de travaux du collaborateur.
- **Alternatives étudiées** : stratégie retenue à ce stade : code mobile dans
  des fichiers neufs, branchés par quelques lignes dans les fichiers existants.
  Autres alternatives : À étudier.
- **Stratégie de compatibilité** : À étudier.
- **Stratégie de tests** : matrice de non-régression (MTT-003).
- **Stratégie de déploiement** : À étudier.
- **Stratégie de retour arrière** : retrait des quelques lignes de branchement (Hypothèse).
- **Arbitrages nécessaires** : coordination avec le collaborateur web (Q-003).
- **Statut de coordination** : non engagé.
- **Priorité** : P1 — **Statut** : Identifié — **Historique** : 2026-12-14 — Identifié.
  2026-12-24 — Constat (lecture Git) : `templates/header.php` et
  `includes/groupes_config.php` ont été modifiés en amont dans
  `upstream/main` (base `6c580ef`). Les 21 et 23/12, GayeGuy a poussé une
  adaptation téléphone : `032acf4` « menu en tiroir et pages sans
  débordement » (`templates/header.php` +46 lignes et 16 pages), `7e64342`
  « listes en cartes (Commandes, Bobines, Validation du stock, Point
  journalier) », `96cda5f` « Équipements, PMMA et Articles », `800d23e`
  « toutes les listes en cartes », `03dcf80` « fenêtres (popups) adaptées »,
  `e8cb6f0` « Mouvements d'équipements : boutons visibles sur téléphone ». Les
  zones de conflit sont donc activement retouchées pour le mobile par le
  collaborateur web ; coordination à mener à l'étape 4 de DEC-019 (Q-003,
  RSK-011). Statut inchangé.
  2026-12-25 — Constat du rejeu MTT-006 (QA indépendante PASS 8/8), gravité
  LOW : les commits « Téléphone » n'ont aucun effet visible en 1280 et
  1440 px (pas de ☰, pas de cartes) ; le tiroir et les cartes sont sous
  `@media (max-width:768px)` dans `templates/header.php`, mais quelques règles
  CSS sont hors media query (neutres). Surtout, `templates/footer.php`
  (l. 216-275), **composant partagé**, ajoute aussi en desktop une classe et
  des attributs (`cartes-tel`, `data-carte`, `data-label`, `data-tel`) à tous
  les tableaux d'au moins 4 colonnes, et installe un `MutationObserver` sur
  tout le document. Sans effet visible aujourd'hui (aucune règle desktop ne
  cible ces marqueurs) ; une future régression sur ce point ne serait pas vue
  par la matrice visuelle (captures seules). Pas de nouvelle fiche ; statut
  inchangé.

## TRV-012 — Authentification à deux facteurs

- **Pourquoi** : une double authentification compatible Google Authenticator est
  envisagée. Cadrage préalable requis ; ne pas implémenter.
- **Modules concernés** : `includes/session.php`, `login.php`, administration des utilisateurs.
- **Parcours impactés** : connexion de tous les rôles concernés.
- **Risques de régression** : blocage de comptes, perte d'accès terrain.
- **Alternatives étudiées** : À étudier.
- **Stratégie de compatibilité** : À étudier.
- **Stratégie de tests** : À étudier.
- **Stratégie de déploiement** : À étudier.
- **Stratégie de retour arrière** : À étudier.
- **Arbitrages nécessaires** : Q-005 (comptes concernés, MDM).
- **Statut de coordination** : non engagé.
- **Priorité** : P2 — **Statut** : À qualifier — **Historique** : 2026-12-14 — À qualifier.

## TRV-013 — `docker/initdb.sh` : liste de migrations en dur, non à jour

- **Pourquoi** : `docker/initdb.sh` (fichier commun, dernière modification le
  2026-12-09) charge une liste écrite en dur de 53 fichiers SQL. Sur les 133
  fichiers de `sql/`, 69 migrations PostgreSQL n'y figurent pas : rôles
  `livreur` et `magasinier_entrepot`, commandes (livreur, inter-sites, BL, dépôt
  source, équipements), PMMA en cartons, inventaires rivets, PMMA et
  équipements, notifications par mail, verrouillage contre la force brute,
  historique des entrées, coût de revient, traçabilité des endommagements.
  Exclus par conception : fichiers MySQL (`stockapp.sql`,
  `migration_stockapp_complet.sql`, `migration_articles_commandes.sql`,
  `migration_demandes_correction_saisie.sql`, `*_mysql.sql`), scripts
  `recette_*` et `purge_equipements_informatique_20261001.sql`. Constat du
  2026-12-14 : 103 tables après `initdb`, 128 tables et 18 rôles après avoir
  joué les 69 migrations manquantes à la main (base locale uniquement, DEC-005).
- **Modules concernés** : `docker/initdb.sh` ; `sql/`.
- **Parcours impactés** : aucun parcours utilisateur en production ; tout
  diagnostic local (écrans récents en erreur faute de tables ou de colonnes,
  rôles absents) tant que les migrations ne sont pas rejouées.
- **Risques de régression** : environnement local non représentatif de `main` ;
  diagnostic faussé ; modification d'un fichier commun au collaborateur web.
- **Alternatives étudiées** : (a) tenir la liste à jour à chaque nouvelle
  migration ; (b) charger tous les fichiers de `sql/` dans l'ordre de leur
  création dans Git, en excluant les fichiers MySQL et les scripts de recette
  ou de purge. À arbitrer avec le développeur web.
- **Stratégie de compatibilité** : À étudier.
- **Stratégie de tests** : comparer le nombre de tables et de rôles obtenus
  après `initdb` à ceux de la base locale migrée (128 tables, 18 rôles).
- **Stratégie de déploiement** : sans objet en production (environnement local seulement).
- **Stratégie de retour arrière** : À étudier.
- **Arbitrages nécessaires** : choix entre (a) et (b) avec le développeur web ;
  lien avec TRV-005 (migrations jouées à la main) et ARCH-003 (outillage de
  migrations avec table de suivi).
- **Statut de coordination** : non engagé (coordination à prévoir avec le développeur web).
- **Priorité** : P1 — **Statut** : Identifié — **Historique** : 2026-12-14 — Identifié.

## TRV-014 — Nombre de tables : cahier des charges contre base locale

- **Pourquoi** : le cahier des charges annonce 114 tables (§8) et 133 tables
  (§3, v3.0). Mesuré le 2026-12-14 sur la base locale : 103 tables avec la liste
  d'`initdb`, 128 après les 69 migrations manquantes (TRV-013). Écart non
  élucidé : chiffres du cahier des charges, tables créées hors de `sql/`, ou
  fichiers non jouables sous PostgreSQL.
- **Modules concernés** : cahier des charges ; `sql/`.
- **Parcours impactés** : aucun directement ; fiabilité du diagnostic.
- **Risques de régression** : aucun (documentaire).
- **Alternatives étudiées** : À étudier.
- **Stratégie de compatibilité** : non applicable.
- **Stratégie de tests** : À étudier.
- **Stratégie de déploiement** : non applicable.
- **Stratégie de retour arrière** : non applicable.
- **Arbitrages nécessaires** : source du chiffre du cahier des charges (À vérifier).
- **Statut de coordination** : non engagé.
- **Priorité** : P3 — **Statut** : À qualifier — **Historique** : 2026-12-14 — À qualifier.

## TRV-015 — API pour l'application native

- **Pourquoi** : le donneur d'ordre oriente le chantier vers une application
  native (DEC-011, 2026-12-24). Une application native ne peut pas réutiliser
  les pages PHP ni les actions AJAX par session : elle suppose une API côté
  ERP, avec authentification par jeton, contrats et versionnage. Ce socle
  touche le backend commun, l'authentification et la sécurité : ce n'est pas
  une simple modification mobile, l'accord du chef de projet est requis avant
  toute intervention.
- **Modules concernés** : `api/` (endpoints existants, à inventorier en lecture
  seule par MTT-007) ; `includes/session.php` (authentification) ; logique
  métier des pages concernées par les parcours terrain. Liste exacte : À
  établir par le cadrage.
- **Parcours impactés** : parcours terrain à couvrir par l'application (à
  définir par MTT-007) ; potentiellement l'ensemble des parcours si la
  logique métier est extraite (ARCH-001).
- **Risques de régression** : modification de la logique commune au web ;
  nouvelle surface d'attaque (jetons, CORS) ; divergence avec la ligne MySQL
  (TRV-004).
- **Alternatives étudiées** : À étudier (ARCH-002 API v1 versionnée ; réutilisation
  éventuelle des endpoints existants de `api/` : à vérifier).
- **Stratégie de compatibilité** : À étudier.
- **Stratégie de tests** : À étudier (aucun test automatisé, TRV-006).
- **Stratégie de déploiement** : À étudier.
- **Stratégie de retour arrière** : À étudier.
- **Arbitrages nécessaires** : DEC-011 (technologie), DEC-012 (orientation
  SGI), Q-009 (hors ligne, plateformes, périmètre), Q-001 (serveur cible),
  Q-005 (double authentification), coordination avec le collaborateur web
  (Q-003).
- **Statut de coordination** : non engagé.
- **Priorité** : non fixée (à arbitrer) — **Statut** : Identifié —
  **Historique** : 2026-12-24 — Identifié (orientation « application native »,
  DEC-011 ; cadrage prévu par MTT-007, étape 3 de DEC-019 ; risque RSK-013).
  2026-12-25 — Cadrage réalisé (MTT-007, `NOTE_CADRAGE_APP_NATIVE.md`) :
  aucune API métier existante ; options étudiées (a) `/api/v1` dans le
  monolithe avec extraction de services (proposée, conditionnelle), (b) BFF
  séparé, (c) réutilisation des actions AJAX (POC jetable seulement) ;
  authentification par jetons (accès 15 min, rafraîchissement opaque avec
  rotation, `Bearer`) ; ébauche d'endpoints ; tables supposées `api_tokens` et
  `api_idempotence` (schéma : transverse). Décisions du chef de projet :
  application Flutter (DEC-011) développée d'abord sur données simulées,
  l'API étant branchée quand elle existera (DEC-026) ; l'API reste à réaliser
  dans ce sujet, accord requis avant toute intervention. Arbitrages encore
  nécessaires : option backend, serveur cible (Q-001), rôle de GayeGuy
  (Q-010). Statut et priorité inchangés : Identifié, non fixée.
  2026-12-26 — L'application `emuci-mobile` (démonstration sur données
  simulées) couvre le coordinateur de site, le magasinier et le livreur ; son
  dépôt HTTP lève `UnimplementedError` partout (MTT-023). Écarts métier à
  porter au contrat : enlèvement (autorisation N+1, photos des bons de
  sortie, contrôle serveur du scan — MTT-017) ; observations de livraison non
  enregistrées par l'action `livrer` de l'ERP (MTT-018) ; « Signaler » une
  bobine non attendue (MTT-019) ; préparation partielle par ligne (MTT-020) ;
  endommagements du point du jour (MTT-021) ; prise en charge (MTT-022).
  Suite envisagée : API sur une branche `feature/mobile-api` tirée de
  `upstream/main`, en coordination avec GayeGuy ; aucune intervention
  engagée. Statut et priorité inchangés : Identifié, non fixée.
  26/12/2026 : feuille de route `ROADMAP_API_V1.md` rédigée (lots L0–L6,
  10 décisions à arbitrer, reprises en Q-013), à partager avec le mainteneur
  de l'ERP — non transmise. Statut et priorité inchangés : Identifié, non
  fixée.
  2026-12-27 — L'application (données simulées) couvre six profils
  supplémentaires (DEC-038, MTT-033). Endpoints à ajouter au contrat
  (`ROADMAP_API_V1.md` § 3, « Profils supplémentaires ») : supervision des
  points, stock du matin et réponses, validation des commandes, visas,
  achats / FEB, lectures multi-sites ; contrats signalés : champs facultatifs
  du point (`elements_modif`, `justification_superviseur`, `site_nom`,
  `ecart_optoplate`), synthèse des sites à enrichir (import présent, point
  18h validé). Règle D3 alignée sur l'ERP (DEC-039). Écarts : MTT-035,
  MTT-036, MTT-042, MTT-047. Aucune intervention côté ERP. Statut et
  priorité inchangés : Identifié, non fixée.
  2026-12-27 (suite) — Contrat de la synthèse des sites complété
  (`ROADMAP_API_V1.md` § 3 et § 6 point 12 ; application, commit local
  `373e5ae`, non poussé) : champ facultatif `stock_raison_impossible`
  (`"point18h_non_valide"`, `"import_absent"`, `null` ou absent), même règle
  que la fiche du stock du matin (point 18h validé, puis import EMUCI
  présent) à la date du stock indiquée par `stock_statut` ; absent ou inconnu
  → action considérée possible par l'application ; sans ce champ, l'écran
  Sites affichera « À valider » au lieu de « Action impossible ». Point
  ouvert : date du point 18h retenue par la synthèse (dernier point envoyé
  avant la date) et par la fiche du stock du matin (veille) à aligner
  (MTT-048). Aucune intervention côté ERP. Statut et priorité inchangés :
  Identifié, non fixée.
