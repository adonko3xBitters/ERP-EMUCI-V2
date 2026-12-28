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
| TRV-016 | Proposition : échec de connexion à la base affiché en HTML avec le message PDO (`get_db()`) | Sécurité / composant partagé | Non fixée (à arbitrer) | À transmettre | 2026-12-27 |
| TRV-017 | Proposition : `audit_log()` ne renseigne pas `user_agent` | Audit | Non fixée (à arbitrer) | À transmettre | 2026-12-27 |
| TRV-018 | Proposition : `get_ip()` fait confiance à `X-Forwarded-For` sans proxy de confiance | Sécurité / audit | Non fixée (à arbitrer) | À transmettre | 2026-12-27 |
| TRV-019 | Proposition : limitation des tentatives de connexion par adresse IP | Authentification / sécurité | Non fixée (à arbitrer) | À transmettre | 2026-12-27 |
| TRV-020 | Proposition : table `sessions` écrite à la connexion mais jamais lue | Sessions / sécurité | Non fixée (à arbitrer) | À transmettre | 2026-12-27 |
| TRV-021 | Proposition : mode sans session ni redirection dans `includes/session.php` pour les API | Authentification / composant partagé | Non fixée (à arbitrer) | À transmettre | 2026-12-27 |
| TRV-022 | Proposition : `php -S` sert toute la racine de l'image (document root non restreint, sans script de routage) | Sécurité / infrastructure | Non fixée (à arbitrer) | À transmettre | 2026-12-27 |
| TRV-023 | Proposition : publication automatique de `main` sur Render sans étape de recette | Déploiement / infrastructure | Non fixée (à arbitrer) | À transmettre | 2026-12-27 |
| TRV-024 | Proposition : XSS stockée sans authentification dans le détail du journal d'audit (`pages/admin/audit.php`, `viewLog`) — sévérité haute | Sécurité | Non fixée (correction demandée par le chef de projet le 2026-12-28) | Transmis (PR n°1 vers GayeGuy/ERP-EMUCI-V2, 2026-12-28 ; en attente de revue du mainteneur) | 2026-12-27 |
| TRV-025 | Proposition : sortie non échappée dans `pages/admin/reglages.php` et contrôle d'échappement aveugle aux gabarits `innerHTML` | Sécurité / CI / qualité | Non fixée (à arbitrer) | À transmettre | 2026-12-27 |
| TRV-026 | Proposition : robustesse du journal d'audit (`h()` sur NULL, « Système » jamais affiché, JSON du détail sans substitution UTF-8 ni `.catch`, dates de filtre non validées) et lecture du journal par le rôle lecteur | Audit / sécurité / habilitations | Non fixée (à arbitrer) | À transmettre | 2026-12-28 |
| TRV-027 | Proposition : extraire vers `includes/` le blocage de saisie de `point_journalier.php` (`includes/point_blocage.php`), la règle `cmd_visible` et la garde de `validation_stock_matin.php` (PR d'extraction au mainteneur) | Règles métier / composant partagé | Non fixée (à arbitrer) | À transmettre | 2026-12-28 |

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
  2026-12-27 — Conséquence précisée par la relecture de sécurité de l'API
  mobile L0 (`upstream/main` `c26ced4`) : `docker/initdb.sh` ne charge pas
  `sql/migration_securite_verrouillage_brute_force.sql` ; sur une base locale
  neuve, les colonnes `users.failed_login_attempts` et `users.locked_until`
  sont absentes → avertissement PHP masqué sur le web et verrouillage contre
  la force brute inopérant en local ; l'API mobile répond 500 sans cette
  migration (prérequis documenté dans `api-mobile/v1/README.md`).
  Proposition au mainteneur de l'ERP : ajouter cette migration à
  `docker/initdb.sh` (dans le cadre du choix (a) ou (b) ci-dessus). Non
  transmise (DEC-040). Statut et priorité inchangés.
  2026-12-28 — Constat des lots API L0/L1 : une base Docker fraîche ne
  contient pas plusieurs migrations nécessaires — livreur / préparation,
  dépôt source (deux migrations), inter-sites, verrouillage contre la force
  brute. Appliquées à la base Docker locale seulement (DEC-042) ;
  `docker/initdb.sh` non modifié. Statut et priorité inchangés.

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
  2026-12-27 (API) — Décisions du chef de projet (DEC-040) : code de l'API
  dans `api-mobile/v1/` du fork (point d'entrée
  `api-mobile/v1/index.php`), sur la branche `feature/mobile-api` tirée de
  `upstream/main` sans suivi d'upstream ; **aucun fichier existant modifié** ;
  `can()`, `current_user()` et `auth_login()` réutilisés tels quels
  derrière une session en mémoire sans cookie (une ligne d'audit web en plus
  à chaque connexion, accepté) ; API éteinte tant que
  `API_MOBILE_ENABLED=1` n'est pas posée sur le serveur ; essais sur Docker
  local avec deux nouvelles tables `api_tokens` et `api_idempotence`
  (PostgreSQL seulement, MySQL reporté, jamais sur Neon) ; écritures des lots
  L2 et suivants : PR d'extraction des règles vers `includes/` à proposer au
  mainteneur de l'ERP (ARCH-001). `ROADMAP_API_V1.md` § 6 points 1 et 2
  remplacés. Faiblesses du code existant relevées par l'analyse
  d'architecture (lecture du code, 2026-12-27), consignées comme
  propositions au mainteneur, non transmises : TRV-016 à TRV-023 et
  ARCH-001 (complété). Point d'attention : l'API dépend du comportement
  actuel de `includes/session.php` sans le modifier (TRV-021). Statut et
  priorité inchangés : Identifié, non fixée.
  2026-12-27 (relecture de sécurité L0) — Constats sur le code existant
  (`upstream/main` `c26ced4`), consignés comme propositions au mainteneur,
  non transmises : TRV-024 (XSS stockée sans authentification dans le
  détail du journal d'audit, sévérité haute, **prérequis avant toute
  activation de l'API sur un environnement partagé**, RSK-021), TRV-025
  (`reglages.php` et contrôle d'échappement) ; compléments à TRV-013
  (migration de verrouillage absente d'`initdb.sh`), TRV-019 (énumération
  de comptes) et TRV-020 (ligne orpheline dans `sessions`). Contrat :
  champ `commentaire_saisi` et point 13 du § 6 de `ROADMAP_API_V1.md`
  (Q-013). Statut et priorité inchangés : Identifié, non fixée.
  2026-12-27 (après-midi) — Lot L0 de l'API réalisé (MTT-054) dans
  `api-mobile/v1/`, branche `feature/mobile-api` (worktree séparé), aucun
  fichier existant modifié, non commité au moment de l'écriture : routes
  `POST /auth/login`, `/auth/refresh`, `/auth/logout`, `GET /me` ; jetons
  option B ; interrupteur `API_MOBILE_ENABLED` ; listes blanches d'adresses
  e-mail et d'appareils ; neutralisation de `X-Forwarded-For` et
  `X-Real-IP` ; 415. Migrations `api_tokens` et `api_idempotence` appliquées
  sur Docker local uniquement (jamais sur Neon). Scénarios 103/0 ; QA PASS
  (17 critères) ; revue de sécurité : FAIL puis cycles 1 et 2, vérification
  finale en cours. Restes : M-1 (Q-013 point 13), purge des jetons, CORS,
  accès depuis le réseau local, tests PHP-FPM (détail : MTT-054). Constats
  sur le code existant complétés : TRV-018 et TRV-024 (second vecteur de
  la XSS d'audit, RSK-021). DEC-040 inchangée. Statut et priorité
  inchangés : Identifié, non fixée.
  2026-12-28 — Application reliée à l'API L0 (MTT-058 : connexion,
  profil, déconnexion, renouvellement sérialisé ; `emuci-mobile`
  `feature/mobile-api-l0` `9a13f42`, non poussé). Lot L1 « lecture »
  réalisé (MTT-059 : 13 routes ; API `01fe705` sur `feature/mobile-api`,
  application `3006732` sur `feature/mobile-api-l1`, non poussés ;
  scénarios L1 129/0, L0 103/0 ; QA, revue et vérification PASS après
  corrections). Essais sur appareil non faits (S23 déconnecté). Décisions
  DEC-041 (règle mixte), DEC-042, DEC-043 (Q-013 point 13), DEC-044 ;
  nouvelle table `api_notifications_lues` (Docker local seulement) ;
  proposition TRV-027 ; risque RSK-022 ; constats web WEB-012 à WEB-014.
  Statut et priorité inchangés : Identifié, non fixée.

## TRV-016 — Proposition : échec de connexion à la base affiché en HTML avec le message PDO

- **Pourquoi** (constat de l'analyse d'architecture, lecture du code,
  2026-12-27) : en cas d'échec de connexion, `get_db()` journalise l'erreur
  puis répond 500 et arrête le script par `die()` avec un bloc HTML qui
  contient le message de l'exception PDO (échappé). Impact : fuite
  d'information vers le client (le message PDO peut décrire l'hôte, la base
  ou l'utilisateur de connexion) ; réponse HTML et non JSON pour les appels
  AJAX et pour l'API ; l'appelant ne peut pas intercepter l'erreur.
- **Modules concernés** : `includes/db.php` l. 127-129 (`upstream/main`,
  vérifié le 2026-12-27).
- **Parcours impactés** : tous, en cas d'indisponibilité de la base.
- **Risques de régression** : faibles ; pages qui supposeraient l'arrêt
  immédiat du script (à vérifier).
- **Alternatives étudiées** : proposition : lever une exception (ou laisser
  remonter la `PDOException`), journaliser le détail par `error_log()`
  (déjà fait), et n'afficher qu'un message générique ; réponse JSON quand la
  requête est un appel AJAX ou API. Autres : À étudier.
- **Stratégie de compatibilité** : À étudier.
- **Stratégie de tests** : base Docker locale arrêtée : vérifier le message
  générique côté page et côté appel AJAX, et le détail dans le journal.
- **Stratégie de déploiement** : proposition au mainteneur de l'ERP (PR ou
  transmission).
- **Stratégie de retour arrière** : retour au code actuel (une fonction).
- **Effort** : À estimer (non fourni par l'analyse) ; changement localisé dans
  une fonction.
- **Lien avec l'API mobile** : l'API (`api-mobile/v1/`) ne modifie pas
  `includes/db.php` ; sans cette correction, une panne de base renvoie à
  l'application du HTML au lieu de l'erreur JSON prévue (`ROADMAP_API_V1.md`
  § 4 : 500 avec message générique, détail au journal).
- **Arbitrages nécessaires** : accord du mainteneur de l'ERP (composant
  partagé).
- **Statut de coordination** : non engagé ; proposition non transmise
  (DEC-040).
- **Priorité** : non fixée (à arbitrer) — **Statut** : À transmettre —
  **Historique** : 2026-12-27 — Consignée comme proposition d'amélioration
  (DEC-040), non appliquée.
  2026-12-28 — Constat confirmé lors du lot L1 de l'API :
  `includes/db.php` l. 129 (`die()`) renvoie en HTML le message PDO (nom
  d'hôte compris) en cas d'échec de connexion. Statut inchangé : À
  transmettre.

## TRV-017 — Proposition : `audit_log()` ne renseigne pas `user_agent`

- **Pourquoi** (constat de l'analyse d'architecture, 2026-12-27) : la table
  `audit_log` a une colonne `user_agent`, mais `audit_log()` n'écrit que
  l'utilisateur, l'action, le module, l'entité, la description et
  `REMOTE_ADDR`. Impact : impossible de distinguer dans le journal le
  navigateur, le téléphone ou l'application à l'origine d'une action.
- **Modules concernés** : `includes/audit.php` l. 5-14 ; colonne existante
  `sql/stockapp_pg.sql` l. 96 (`upstream/main`, vérifié le 2026-12-27).
- **Parcours impactés** : aucun parcours utilisateur ; exploitation du
  journal d'audit (`pages/admin/audit.php`).
- **Risques de régression** : faibles (colonne existante, facultative) ;
  ligne MySQL à aligner (TRV-004).
- **Alternatives étudiées** : proposition : renseigner `user_agent` à partir
  de l'en-tête de la requête, tronqué à 255 caractères. Autres : À étudier.
- **Stratégie de compatibilité** : aucune migration (colonne existante).
- **Stratégie de tests** : action web et action par l'API sur Docker local,
  puis lecture de la colonne.
- **Stratégie de déploiement** : proposition au mainteneur de l'ERP.
- **Stratégie de retour arrière** : retour au code actuel.
- **Effort** : À estimer (non fourni par l'analyse) ; changement localisé dans
  une fonction.
- **Lien avec l'API mobile** : la feuille de route prévoit la mention
  « application mobile » et l'appareil dans l'audit (`ROADMAP_API_V1.md`
  § 2 et § 4) ; la colonne `user_agent` porterait cette information sans
  toucher au texte des descriptions.
- **Arbitrages nécessaires** : accord du mainteneur de l'ERP.
- **Statut de coordination** : non engagé ; proposition non transmise
  (DEC-040).
- **Priorité** : non fixée (à arbitrer) — **Statut** : À transmettre —
  **Historique** : 2026-12-27 — Consignée comme proposition d'amélioration
  (DEC-040), non appliquée.

## TRV-018 — Proposition : `get_ip()` fait confiance à `X-Forwarded-For` sans proxy de confiance

- **Pourquoi** (constat de l'analyse d'architecture, 2026-12-27) : `get_ip()`
  renvoie d'abord l'en-tête `X-Forwarded-For`, puis `X-Real-IP`, puis
  `REMOTE_ADDR`, sans vérifier que la requête vient d'un proxy connu. Un
  client peut donc fournir l'adresse de son choix. Impact : adresse usurpable
  dans la description d'audit de la connexion réussie et dans la table
  `sessions` (seuls usages relevés, `includes/auth.php` l. 81 et 86) ; base
  inutilisable pour une future limitation par adresse (TRV-019).
- **Modules concernés** : `includes/auth.php` l. 295 (`upstream/main`,
  vérifié le 2026-12-27).
- **Parcours impactés** : connexion ; journal d'audit.
- **Risques de régression** : adresse enregistrée différente derrière Render
  si la liste des proxys est mal réglée.
- **Alternatives étudiées** : proposition : ne lire `X-Forwarded-For` que
  lorsque la requête vient d'un proxy de confiance (Render), à partir d'une
  liste configurable, et prendre l'adresse ajoutée par ce proxy ; sinon
  `REMOTE_ADDR`. Autres : À étudier.
- **Stratégie de compatibilité** : À étudier (comportement de l'en-tête chez
  Render à vérifier sur un environnement autorisé).
- **Stratégie de tests** : requêtes avec en-tête forgé sur Docker local.
- **Stratégie de déploiement** : proposition au mainteneur de l'ERP.
- **Stratégie de retour arrière** : retour au code actuel.
- **Effort** : À estimer (non fourni par l'analyse) ; fonction de quelques
  lignes, plus un paramètre de configuration.
- **Lien avec l'API mobile** : la connexion par l'API passe par
  `auth_login()` réutilisé tel quel (DEC-040), donc par `get_ip()` ; l'adresse
  consignée pour les connexions de l'application a la même faiblesse.
- **Arbitrages nécessaires** : accord du mainteneur de l'ERP (sécurité,
  composant partagé).
- **Statut de coordination** : non engagé ; proposition non transmise
  (DEC-040).
- **Priorité** : non fixée (à arbitrer) — **Statut** : À transmettre —
  **Historique** : 2026-12-27 — Consignée comme proposition d'amélioration
  (DEC-040), non appliquée.
  2026-12-27 (après-midi, revue de sécurité de l'API L0) — **Second impact :
  vecteur de XSS.** `get_ip()` (`includes/auth.php` l. 294-299) recopie
  `X-Forwarded-For` ou `X-Real-IP` sans contrôle dans la description d'audit
  « Connexion réussie — IP: » (l. 85-86). Tout utilisateur authentifié peut
  donc, dès aujourd'hui et depuis `login.php`, enregistrer du HTML dans le
  journal d'audit et déclencher la XSS de la fenêtre de détail (TRV-024,
  RSK-021). L'API mobile neutralise ces en-têtes pour ses propres
  connexions ; elle ne corrige pas le web. Statut et priorité inchangés :
  À transmettre, non fixée.

## TRV-019 — Proposition : limitation des tentatives de connexion par adresse IP

- **Pourquoi** (constat de l'analyse d'architecture, 2026-12-27) :
  `auth_login()` verrouille un compte 15 minutes après 5 échecs consécutifs
  sur ce compte ; aucune limite n'existe par adresse IP. Impact : un
  attaquant peut essayer un mot de passe courant sur de nombreux comptes
  sans déclencher de verrouillage, ou verrouiller volontairement des comptes
  connus.
- **Modules concernés** : `includes/auth.php` (`auth_login()`, verrouillage
  l. 29-48, `upstream/main`, vérifié le 2026-12-27).
- **Parcours impactés** : connexion de tous les rôles.
- **Risques de régression** : blocage d'utilisateurs légitimes partageant une
  même adresse (réseau d'un site, proxy) ; dépend d'une adresse fiable
  (TRV-018).
- **Alternatives étudiées** : proposition : compter les échecs par adresse
  sur une fenêtre de temps et répondre « trop de tentatives » au-delà d'un
  seuil. Mécanisme de stockage (table ou autre) : À étudier — un stockage en
  base serait un changement de schéma (accord requis).
- **Stratégie de compatibilité** : À étudier.
- **Stratégie de tests** : rafale d'échecs sur Docker local, sur un et
  plusieurs comptes.
- **Stratégie de déploiement** : proposition au mainteneur de l'ERP.
- **Stratégie de retour arrière** : À étudier.
- **Effort** : À estimer (non fourni par l'analyse).
- **Lien avec l'API mobile** : `POST /auth/login` de l'API expose la même
  connexion ; la feuille de route prévoit un code 429 « trop de tentatives »
  (`ROADMAP_API_V1.md` § 4) que seul le verrouillage par compte alimente
  aujourd'hui.
- **Arbitrages nécessaires** : accord du mainteneur de l'ERP et du chef de
  projet (sécurité ; schéma éventuel).
- **Statut de coordination** : non engagé ; proposition non transmise
  (DEC-040).
- **Priorité** : non fixée (à arbitrer) — **Statut** : À transmettre —
  **Historique** : 2026-12-27 — Consignée comme proposition d'amélioration
  (DEC-040), non appliquée.
  2026-12-27 — Complétée par la relecture de sécurité de l'API mobile L0
  (`upstream/main` `c26ced4`) : **énumération de comptes** — le message de
  verrouillage n'existe que pour un compte réel, et `auth_login()` ne fait
  pas de `password_verify` pour un e-mail inconnu (écart de temps de réponse
  mesurable entre compte existant et inexistant) ; le verrouillage par compte
  permet de bloquer un utilisateur à distance. Proposition complémentaire :
  réponse identique (message et temps, par exemple vérification factice d'un
  mot de passe) pour un e-mail inconnu ; modalités : À étudier. Lien API :
  `POST /auth/login` expose le même comportement. Statut et priorité
  inchangés.

## TRV-020 — Proposition : table `sessions` écrite à la connexion mais jamais lue

- **Pourquoi** (constat de l'analyse d'architecture, 2026-12-27) :
  `auth_login()` enregistre chaque connexion dans la table `sessions`
  (identifiant de session, utilisateur, adresse, navigateur, dernière
  activité), erreurs ignorées (« table sessions optionnelle ») ; aucune
  lecture de cette table n'a été trouvée dans le code PHP de `upstream/main`.
  Impact : données écrites sans usage ; aucune liste des sessions actives ni
  révocation d'une session à distance.
- **Modules concernés** : `includes/auth.php` l. 76-83 (`upstream/main`,
  vérifié le 2026-12-27).
- **Parcours impactés** : connexion ; administration des utilisateurs.
- **Risques de régression** : faibles en cas de suppression de l'écriture ;
  une exploitation (révocation) toucherait `includes/session.php`.
- **Alternatives étudiées** : proposition : (a) supprimer l'écriture (et la
  table, après accord : changement de schéma) ; ou (b) l'exploiter : liste des
  sessions actives par utilisateur et révocation (compte perdu, départ).
  Choix : À étudier.
- **Stratégie de compatibilité** : À étudier.
- **Stratégie de tests** : À étudier.
- **Stratégie de déploiement** : proposition au mainteneur de l'ERP.
- **Stratégie de retour arrière** : À étudier.
- **Effort** : À estimer (non fourni par l'analyse) ; (a) faible, (b) écran
  et contrôle à concevoir.
- **Lien avec l'API mobile** : `auth_login()` étant réutilisé tel quel
  (DEC-040), chaque connexion de l'application écrit aussi dans cette table
  (avec l'identifiant de la session en mémoire ; comportement à vérifier).
  Les jetons de l'application ont leur propre révocation (`api_tokens`) ; une
  option (b) pourrait offrir à l'administrateur un écran commun web et
  application.
- **Arbitrages nécessaires** : accord du mainteneur de l'ERP ; schéma si (a)
  avec suppression de table.
- **Statut de coordination** : non engagé ; proposition non transmise
  (DEC-040).
- **Priorité** : non fixée (à arbitrer) — **Statut** : À transmettre —
  **Historique** : 2026-12-27 — Consignée comme proposition d'amélioration
  (DEC-040), non appliquée.
  2026-12-27 — Complétée par la relecture de sécurité de l'API mobile L0 :
  chaque connexion par l'application ajoute aussi une ligne orpheline dans
  `sessions` (liée à la session en mémoire de l'API), ce qui confirme
  le point « comportement à vérifier » ci-dessus. Statut et priorité
  inchangés.

## TRV-021 — Proposition : mode sans session ni redirection dans `includes/session.php` pour les API

- **Pourquoi** (constat de l'analyse d'architecture, 2026-12-27) :
  `includes/session.php` démarre la session PHP dès son inclusion
  (`session_start`, l. 21) et `require_auth()` (l. 107) répond à un
  non-connecté par une redirection 302 vers `login.php` au lieu d'un 401.
  Impact : un point d'entrée API ne peut pas utiliser ces fonctions sans
  contournement. L'API mobile contourne aujourd'hui par une session en
  mémoire sans cookie (DEC-040) : elle dépend du comportement interne actuel
  de `session.php`, et une modification de ce fichier pourrait la casser
  sans signal (couplage silencieux).
- **Modules concernés** : `includes/session.php` l. 21 et l. 107-109
  (`upstream/main`, vérifié le 2026-12-27).
- **Parcours impactés** : aucun parcours web si le mode est facultatif ;
  tous les appels de l'API.
- **Risques de régression** : composant partagé chargé par toutes les pages.
- **Alternatives étudiées** : proposition : un mode explicite « API » (sans
  démarrage de session ni cookie, utilisateur fourni par l'appelant, erreurs
  401/403 au lieu des redirections), sans changement pour les pages web.
  C'était la recommandation initiale (`ROADMAP_API_V1.md` § 6 point 2),
  remplacée le 2026-12-27 par la session en mémoire pour ne modifier aucun
  fichier existant. Autres : À étudier.
- **Stratégie de compatibilité** : mode activé seulement par les points
  d'entrée API ; pages web inchangées.
- **Stratégie de tests** : matrice de non-régression desktop (MTT-003) ;
  scénarios de l'API sur Docker local.
- **Stratégie de déploiement** : proposition au mainteneur de l'ERP.
- **Stratégie de retour arrière** : l'API garde son contournement actuel.
- **Effort** : À estimer (non fourni par l'analyse).
- **Lien avec l'API mobile** : supprimerait le contournement et le couplage
  silencieux ; en attendant, toute évolution de `session.php` dans
  `upstream/main` est à revérifier par les scénarios de l'API.
- **Arbitrages nécessaires** : accord du mainteneur de l'ERP (composant
  partagé, authentification).
- **Statut de coordination** : non engagé ; proposition non transmise
  (DEC-040).
- **Priorité** : non fixée (à arbitrer) — **Statut** : À transmettre —
  **Historique** : 2026-12-27 — Consignée comme proposition d'amélioration
  (DEC-040), non appliquée.

## TRV-022 — Proposition : `php -S` sert toute la racine de l'image

- **Pourquoi** (constat de l'analyse d'architecture, 2026-12-27, précisé par
  lecture de `.dockerignore`) : le `Dockerfile` copie tout le dépôt dans
  `/var/www/html` (l. 47, `COPY . .`) et lance le serveur intégré PHP avec ce
  dossier comme racine, sans script de routage (l. 55). Le serveur intégré
  ne lit pas `.htaccess` : les blocages qui y figurent (`includes/`,
  `templates/`, `cron/`, `vendor/`) sont sans effet. **Précision** :
  `.dockerignore` exclut déjà de l'image `sql/`, `docs/`, `tools/`, `*.md`,
  `.git`, `.github`, `docker/`, `.env` et quelques fichiers de configuration
  (son en-tête documente ce risque, constaté par le mainteneur) ; le constat
  initial de l'analyse (« `sql/` et `tools/` accessibles par HTTP ») ne vaut
  donc pas pour l'image Render actuelle. Restent servis : les fichiers PHP
  de `includes/`, `templates/`, `cron/` et `cron_mails.php`, exécutables
  directement par URL, et les fichiers non exclus (par exemple
  `composer.json`, `composer.lock`, `render.yaml`, `Dockerfile`). Effet réel
  d'un appel direct à ces scripts : à vérifier (non testé par requête HTTP).
- **Modules concernés** : `Dockerfile` l. 47 et l. 55 ; `.dockerignore` ;
  `.htaccess` (`upstream/main`, vérifié le 2026-12-27).
- **Parcours impactés** : aucun parcours utilisateur ; surface exposée.
- **Risques de régression** : pages ou ressources statiques devenues
  inaccessibles si le routage est trop restrictif.
- **Alternatives étudiées** : proposition : (a) script de routage pour
  `php -S` qui refuse `includes/`, `templates/`, `cron/`, `vendor/` et les
  fichiers de configuration ; ou (b) racine restreinte (dossier public
  dédié), plus structurant. Autres : À étudier.
- **Stratégie de compatibilité** : À étudier.
- **Stratégie de tests** : requêtes directes vers les dossiers concernés sur
  l'image construite en local ; matrice desktop.
- **Stratégie de déploiement** : proposition au mainteneur de l'ERP.
- **Stratégie de retour arrière** : retour à la commande actuelle.
- **Effort** : À estimer (non fourni par l'analyse) ; (a) un fichier de
  routage et une ligne du `Dockerfile`.
- **Lien avec l'API mobile** : `api-mobile/v1/` serait servi de la même
  façon ; ses fichiers internes éventuels seraient eux aussi exécutables par
  URL. Le point d'entrée prévu reste `api-mobile/v1/index.php` ; l'API est
  éteinte par défaut (`API_MOBILE_ENABLED`, DEC-040). Un script de routage
  devrait laisser passer ce point d'entrée.
- **Arbitrages nécessaires** : accord du mainteneur de l'ERP et du chef de
  projet (infrastructure).
- **Statut de coordination** : non engagé ; proposition non transmise
  (DEC-040).
- **Priorité** : non fixée (à arbitrer) — **Statut** : À transmettre —
  **Historique** : 2026-12-27 — Consignée comme proposition d'amélioration
  (DEC-040), non appliquée ; constat initial corrigé par la lecture de
  `.dockerignore`.

## TRV-023 — Proposition : publication automatique de `main` sur Render sans étape de recette

- **Pourquoi** (constat de l'analyse d'architecture, 2026-12-27) :
  `render.yaml` déclare `autoDeploy: true` et un contrôle de santé sur
  `/login.php`. Toute fusion dans `main` est publiée immédiatement, sans
  environnement ni étape de recette intermédiaire ; le contrôle de santé ne
  vérifie que l'affichage de la page de connexion. Impact : une régression
  fusionnée part directement sur le service.
- **Modules concernés** : `render.yaml` l. 14-15 (`upstream/main`, vérifié
  le 2026-12-27) ; hébergement Render (TRV-010).
- **Parcours impactés** : tous, à chaque fusion.
- **Risques de régression** : délai de publication allongé.
- **Alternatives étudiées** : proposition : étape de recette avant
  publication (environnement de recette, publication manuelle ou
  conditionnée à une vérification). Choix : À étudier ; lien avec
  l'environnement de recette (`ROADMAP_API_V1.md` § 6 point 10, Q-001) et
  l'absence de tests (TRV-006).
- **Stratégie de compatibilité** : À étudier.
- **Stratégie de tests** : À étudier.
- **Stratégie de déploiement** : proposition au mainteneur de l'ERP.
- **Stratégie de retour arrière** : remettre `autoDeploy: true`.
- **Effort** : À estimer (non fourni par l'analyse).
- **Lien avec l'API mobile** : une fusion de `api-mobile/` dans `main` serait
  publiée aussitôt ; c'est la raison de l'API éteinte par défaut
  (`API_MOBILE_ENABLED=1`, DEC-040).
- **Arbitrages nécessaires** : accord du mainteneur de l'ERP et du chef de
  projet (infrastructure, déploiement).
- **Statut de coordination** : non engagé ; proposition non transmise
  (DEC-040).
- **Priorité** : non fixée (à arbitrer) — **Statut** : À transmettre —
  **Historique** : 2026-12-27 — Consignée comme proposition d'amélioration
  (DEC-040), non appliquée.

## TRV-024 — Proposition : XSS stockée sans authentification dans le détail du journal d'audit

- **Pourquoi** (constat de la relecture de sécurité de l'API mobile L0,
  2026-12-27, sur le code existant ; **sévérité haute**) : dans
  `pages/admin/audit.php`, la liste échappe bien la description par `h()`
  (l. 299), mais la fenêtre de détail ouverte par le bouton « Voir »
  (`viewLog`, l. 305) est construite avec `r.description` injecté par
  `innerHTML` sans `escHtml` (l. 350). Or `includes/auth.php` l. 52
  journalise « Tentative de connexion échouée pour : » suivi de l'e-mail
  saisi, et `FILTER_VALIDATE_EMAIL` (PHP 8.2) accepte une partie locale entre
  guillemets contenant du HTML (forme `"<svg/onload=…>"@domaine`). Un
  inconnu, **sans authentification**, qui tente une connexion depuis
  `login.php` peut donc faire exécuter du script dans la session d'un
  administrateur qui ouvre le détail de cette ligne d'audit. La politique
  CSP de `templates/header.php` l. 8 autorise `'unsafe-inline'` (et
  `'unsafe-eval'`) : elle ne bloque pas ce cas. Exploitable aujourd'hui sur
  le web.
- **Modules concernés** : `pages/admin/audit.php` l. 299, 305, 350 ;
  `includes/auth.php` l. 52 ; `templates/header.php` l. 8 (`upstream/main`
  `c26ced4`, lignes vérifiées le 2026-12-27).
- **Parcours impactés** : administration (journal d'audit) ; connexion
  (point d'injection).
- **Risques de régression** : faibles ; affichage du détail (texte
  auparavant interprété comme HTML affiché littéralement, à vérifier sur les
  descriptions existantes).
- **Alternatives étudiées** : proposition : échapper `r.description`,
  `r.user_nom`, `r.module` et `r.ip_address` dans `viewLog` (fonction
  `escHtml` déjà définie dans la page, l. 360, et utilisée pour les valeurs
  avant/après, l. 355-356 ; elle n'échappe pas les guillemets, à prendre en
  compte si une valeur est placée dans un attribut). Durcissement de la CSP : À
  étudier séparément (impact sur toutes les pages).
- **Stratégie de compatibilité** : sans migration ; les lignes d'audit déjà
  enregistrées restent en base et deviennent inoffensives à l'affichage.
- **Stratégie de tests** : sur Docker local, tentative de connexion avec une
  adresse de la forme ci-dessus, puis ouverture du détail de la ligne
  d'audit par un administrateur : aucun script exécuté, texte affiché
  littéralement ; liste inchangée. Non exécuté à la date de la fiche.
- **Stratégie de déploiement** : proposition au mainteneur de l'ERP.
- **Stratégie de retour arrière** : retour au code actuel (une fonction
  JavaScript).
- **Effort** : faible (selon la relecture).
- **Lien avec l'API mobile** : `POST /auth/login` de l'API passe par
  `auth_login()` (DEC-040) et alimente le même journal ; l'API filtre ses
  propres champs (correction en cours côté API) mais ne peut pas corriger
  l'affichage de `audit.php`. **Prérequis avant toute activation de l'API
  sur un environnement partagé.** Risque : RSK-021.
- **Arbitrages nécessaires** : priorité à fixer par le chef de projet ;
  accord du mainteneur de l'ERP (sécurité).
- **Statut de coordination** : non engagé ; proposition non transmise
  (DEC-040).
- **Priorité** : non fixée (à arbitrer par le chef de projet ; sévérité
  haute) — **Statut** : À transmettre — **Historique** : 2026-12-27 —
  Consignée comme proposition d'amélioration (DEC-040), non appliquée.
  2026-12-27 (après-midi, revue de sécurité de l'API L0) — **Second vecteur
  d'injection** : `get_ip()` (`includes/auth.php` l. 294-299) recopie
  `X-Forwarded-For` ou `X-Real-IP` sans contrôle dans la description
  « Connexion réussie — IP: » (l. 85-86) ; tout utilisateur authentifié peut
  donc déclencher la XSS de la fenêtre de détail dès aujourd'hui via
  `login.php` (TRV-018). Champs non échappés dans `viewLog` : outre
  `r.description`, aussi `r.user_nom`, `r.module` et `r.ip_address`
  (`pages/admin/audit.php` l. 345-350). La revue de sécurité de l'API L0 a
  aussi relevé un vecteur propre à l'API (`device_label` vers la même
  fenêtre de détail), corrigé côté API au cycle 1 ; l'API neutralise
  `X-Forwarded-For` et `X-Real-IP` pour ses propres connexions (MTT-054).
  **Recommandation de l'orchestrateur au chef de projet : transmettre
  TRV-024 rapidement au mainteneur de l'ERP.** Décision du chef de projet :
  non consignée. Statut inchangé : À transmettre (aucune transmission
  confirmée).
  2026-12-28 — **Correction réalisée et transmise à la demande du chef de
  projet** : correctif dans `pages/admin/audit.php`
  (12 lignes) — échappement de toutes les valeurs de la liste PHP et de la
  fenêtre de détail JavaScript, `escHtml` rendue robuste, classe du badge
  limitée aux actions connues, initiales calculées avec les fonctions
  `mb_*`. Branche `fix/audit-detail-echappement` tirée de `upstream/main`
  (DEC-004), commit `ed4142a`. QA PASS (dont essai dans Edge sans
  interface ; limite : lignes d'audit piégées construites en mémoire,
  l'écriture SQL étant bloquée) ; revue de sécurité PASS. **PR n°1 ouverte
  vers GayeGuy/ERP-EMUCI-V2 le 2026-12-28** à la demande du chef de projet.
  Statut : À transmettre → **Transmis** (PR n°1, en attente de revue du
  mainteneur ; non fusionnée, non déployée). Points préexistants relevés
  par la revue de la PR, hors correctif : TRV-026. Risque : RSK-021
  (toujours actif tant que la PR n'est pas fusionnée et déployée).
- **Statut de coordination (2026-12-28)** : transmis au mainteneur par la
  PR n°1 ; en attente de sa revue.

## TRV-025 — Proposition : sortie non échappée dans `reglages.php` et contrôle d'échappement aveugle aux gabarits `innerHTML`

- **Pourquoi** (constat de la relecture de sécurité de l'API mobile L0,
  2026-12-27) : `tools/controle_echappement.php` échoue (code de retour 1)
  sur `pages/admin/reglages.php` l. 864 (`r.site` dans un gabarit HTML non
  échappé). Le même contrôle ne détecte pas le cas de `pages/admin/audit.php`
  (TRV-024) : il ne couvre pas les gabarits construits en JavaScript et
  injectés par `innerHTML`.
- **Modules concernés** : `pages/admin/reglages.php` l. 864 ;
  `tools/controle_echappement.php` (`upstream/main` `c26ced4`).
- **Parcours impactés** : administration (réglages) ; qualité des
  livraisons.
- **Risques de régression** : faibles pour l'échappement ; contrôle étendu
  susceptible de signaler d'autres fichiers existants (CI rouge, comme
  TRV-003).
- **Alternatives étudiées** : proposition : (a) échapper `r.site` dans
  `reglages.php` ; (b) étendre le contrôle aux gabarits `innerHTML` (valeurs
  interpolées sans fonction d'échappement). Modalités de (b) : À étudier.
- **Stratégie de compatibilité** : sans objet (pas de schéma).
- **Stratégie de tests** : `tools/controle_echappement.php` à code de retour
  0 après (a) ; détection du cas d'`audit.php` par le contrôle étendu avant
  sa correction. Non exécuté à la date de la fiche.
- **Stratégie de déploiement** : proposition au mainteneur de l'ERP.
- **Stratégie de retour arrière** : retour au code actuel.
- **Effort** : À estimer (non fourni par la relecture) ; (a) une ligne.
- **Lien avec l'API mobile** : aucun direct ; le contrôle sert de garde-fou
  aux PR d'extraction prévues (ARCH-001). Lien avec TRV-003 (contrôle non
  branché sur `main` ni sur la CI).
- **Arbitrages nécessaires** : accord du mainteneur de l'ERP (outil et CI
  communs).
- **Statut de coordination** : non engagé ; proposition non transmise
  (DEC-040).
- **Priorité** : non fixée (à arbitrer) — **Statut** : À transmettre —
  **Historique** : 2026-12-27 — Consignée comme proposition d'amélioration
  (DEC-040), non appliquée.
  2026-12-28 — Constat renouvelé lors du lot L1 de l'API :
  `tools/controle_echappement.php` échoue toujours sur
  `pages/admin/reglages.php` l. 864 (préexistant). Statut inchangé : À
  transmettre.

## TRV-026 — Proposition : robustesse du journal d'audit et lecture du journal par le rôle lecteur

- **Pourquoi** (constats de la revue de la PR n°1 de TRV-024, 2026-12-28,
  sur du code **préexistant**, hors du correctif) :
  - (a) `pages/admin/audit.php` l. 302 (et l. 299) : `h()` reçoit NULL
    quand `ip_address` ou `description` vaut NULL → `TypeError` fatale
    possible ; piste : `h($x ?? '')` ;
  - (b) l. 25 et l. 99 : `CONCAT(u.prenom, ' ', u.nom)` renvoie `' '` en
    l'absence d'utilisateur → le libellé « Système » n'est jamais affiché ;
  - (c) `includes/session.php` l. 424 : `json_encode` sans
    `JSON_INVALID_UTF8_SUBSTITUTE` → réponse vide si une valeur contient de
    l'UTF-8 invalide, et fenêtre de détail bloquée sur « Chargement… »
    (pas de `.catch` côté JavaScript) ;
  - (d) l. 87-88 : `date_from` et `date_to` non validées → erreur SQL sur
    une valeur mal formée ;
  - (e) le rôle lecteur peut lire le journal d'audit en local (adresses
    e-mail comprises) : réglage de permissions **à juger par le chef de
    projet** (habilitations).
- **Modules concernés** : `pages/admin/audit.php` (l. 25, 87-88, 99, 299,
  302) ; `includes/session.php` (l. 424, composant partagé) ; table
  `permissions` (rôle lecteur, module du journal d'audit). Numéros de ligne
  tels que relevés par la revue de la PR (version de référence non
  précisée dans le compte rendu).
- **Parcours impactés** : administration (journal d'audit : liste, filtres,
  fenêtre de détail) ; toute réponse JSON passant par `includes/session.php`
  l. 424 (étendue à vérifier).
- **Risques de régression** : (a), (b), (d) faibles ; (c) touche un
  composant partagé (TRV-021) ; (e) retrait d'un droit de lecture : à
  vérifier pour tous les rôles (les modifications de permissions peuvent
  créer des régressions silencieuses : 403, blocs du tableau de bord
  disparus).
- **Alternatives étudiées** : pistes de la revue ci-dessus ; autres : À
  étudier.
- **Stratégie de compatibilité** : sans migration pour (a) à (d) ; (e) :
  modification de données de permissions, à décider.
- **Stratégie de tests** : À étudier (non exécuté à la date de la fiche).
- **Stratégie de déploiement** : proposition au mainteneur de l'ERP.
- **Stratégie de retour arrière** : retour au code et aux permissions
  actuels.
- **Effort** : À estimer.
- **Lien avec l'API mobile** : indirect (l'API alimente le même journal par
  `auth_login()`, DEC-040). Lien avec TRV-024 (même page), TRV-021
  (`includes/session.php`).
- **Arbitrages nécessaires** : (e) décision du chef de projet sur les
  habilitations ; accord du mainteneur de l'ERP pour l'ensemble.
- **Statut de coordination** : non engagé ; proposition non transmise.
- **Priorité** : non fixée (à arbitrer) — **Statut** : À transmettre —
  **Historique** : 2026-12-28 — Créée à partir des constats de la revue de
  la PR n°1 (TRV-024) ; non appliquée.

## TRV-027 — Proposition : extraire vers `includes/` le blocage de saisie, `cmd_visible` et la garde des réajustements

- **Pourquoi** (lot L1 de l'API mobile, 2026-12-28 ; DEC-041, DEC-044) :
  trois règles sensibles sont écrites dans des pages et ne peuvent pas être
  appelées par l'API ; celle-ci en garde des **copies documentées**
  (`@source fichier:ligne@commit`) :
  - blocage de saisie du coordinateur (point à corriger, réception
    attendue, réajustement à traiter, écart GSB) :
    `pages/operations/point_journalier.php` (`_pj_point_a_corriger`,
    `_pj_commande_a_receptionner`, `_pj_reajustement_a_traiter`,
    `_site_bloque_ecart` et messages, l. 102-269 ; ordre de l'action
    `save_point` l. 413-430, `upstream/main` `c26ced4`) ;
  - visibilité des commandes `cmd_visible` : `pages/commandes.php`
    l. 97-112 (`c26ced4`) ;
  - garde d'accès aux réajustements : `pages/validation_stock_matin.php`
    l. 25-31 (`c26ced4`).
- **Proposition** : extraire le blocage vers `includes/point_blocage.php`,
  et extraire de même `cmd_visible` et la garde de
  `validation_stock_matin.php`, pour que le web et l'API appellent la même
  fonction ; PR d'extraction à proposer au mainteneur de l'ERP (DEC-040
  point 5, DEC-044 point 1). La page web garde ses messages et son format.
- **Modules concernés** : fichiers ci-dessus ; `includes/` (nouveau
  fichier).
- **Parcours impactés** : saisie du point journalier, commandes,
  validation du stock du matin (web) ; API mobile (lots L1 et L2).
- **Risques de régression** : modification de pages communes (règles
  métier, habilitations) ; à couvrir par les scénarios de comparaison
  web/API.
- **Alternatives étudiées** : garder les copies documentées (dérive,
  RSK-022) ; tout réécrire côté API (écarté, DEC-041).
- **Stratégie de compatibilité** : comportement web inchangé (extraction à
  l'identique).
- **Stratégie de tests** : scénarios de comparaison web/API relancés avant
  et après extraction (DEC-041). Non exécuté à la date de la fiche.
- **Stratégie de déploiement** : PR au mainteneur de l'ERP, branche tirée
  de `upstream/main` (DEC-004).
- **Stratégie de retour arrière** : retour au code actuel.
- **Effort** : À estimer.
- **Lien avec l'API mobile** : supprime les copies de `api-mobile/v1/src/`
  (`blocage.php`, `acces.php`, `accueil_routes.php`) ; critère du lot L2
  (MTT-065 : blocage recalculé côté serveur à l'écriture). Lien avec
  ARCH-001.
- **Arbitrages nécessaires** : accord du mainteneur de l'ERP ; push et PR
  avec accord du chef de projet.
- **Statut de coordination** : non engagé ; PR à proposer (à faire).
- **Priorité** : non fixée (à arbitrer) — **Statut** : À transmettre —
  **Historique** : 2026-12-28 — Créée (DEC-044 point 1) ; non appliquée,
  non transmise.
