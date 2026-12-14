# Audit de l'existant — ERP EMUCI

> Date : 2026-12-14 · Méthode : lecture du code, de l'historique Git, de la
> documentation du dépôt et des dépôts GitHub liés (API `gh`, lecture seule).
> Aucun rendu réel ni accès aux bases (Neon, MySQL) : l'état des données et
> des migrations réellement appliquées n'est **pas** vérifié.
> Audit mobile séparé : `docs/mobile-tablette/audits/AUDIT_MOBILE_2026-12.md`.

> **Corrections du 2026-12-14** (après vérification des branches distantes) :
> - Section 3 : il était écrit que la branche `vps-mysql` n'existait que sur
>   `RUTHAXELLE/stockapp`. C'est inexact : `GayeGuy/ERP-EMUCI-V2` possède aussi
>   `vps-mysql` (abandonnée depuis le 31/08, 369 commits de retard sur `main`),
>   ainsi que `vps` et `vps-mysql-catchup`. La ligne MySQL active est
>   `RUTHAXELLE/stockapp` `vps-mysql`.
> - Section 3 : précision que `verifier.php` et les autres outils cités ne sont
>   présents que sur `RUTHAXELLE/stockapp` `vps-mysql`.
> - En-tête : lien vers l'audit mobile mis à jour (nouveau chemin
>   `docs/mobile-tablette/audits/`).
> - Section 6 (Qualité et outillage), ligne « Garde-fou d'échappement » : la
>   mention « (seulement sur `vps-mysql`) » devient « (seulement sur
>   `RUTHAXELLE/stockapp` `vps-mysql`) », `GayeGuy/ERP-EMUCI-V2` ayant aussi une
>   branche `vps-mysql` (abandonnée).

## 1. Le produit en une page

ERP interne d'EMU-CI pour le projet **NSIIV** (Nouveau Système d'Immatriculation
des Véhicules) : pose de plaques sur **21 sites**, et chaîne de stock qui
l'alimente (bobines de film, rivets, PMMA, articles, équipements), plus un
circuit d'achats et des demandes internes.

Objectifs déclarés (`docs/CAHIER_DES_CHARGES.md` §2) : saisir la production à la
source (O1), rendre le stock vérifiable par inventaire (O2), tracer les
demandes internes (O3), encadrer la dépense (O4), une vue par métier sans 403
(O5), une trace opposable (O6), une lecture consolidée pour la direction (O7),
anticiper les ruptures (O8).

Volumétrie : 90 fichiers PHP dans `pages/` (dont 18 écrans Achats), 37 fichiers
`includes/`, ~87 000 lignes PHP, 17 rôles, 10 groupes de menus, 133 fichiers SQL
(schéma + migrations), 114 à 133 tables selon la source.

## 2. Historique

| Mois | Commits | Faits marquants |
|---|---|---|
| 2026-06 | 149 | Démarrage (Ruth Axelle DON), MySQL |
| 2026-07 | 239 | Arrivée de GayeGuy ; migration MySQL → PostgreSQL/Neon + Render (21/07) ; audit des permissions |
| 2026-08 | 378 | Pic d'activité : accessibilité, thème sombre, Achats (blocs 0 à 4), KPI |
| 2026-09 | 77 | Inventaires et écarts, cahier des charges v1 → v2, scission équipements IT/opérationnels |
| 2026-10 | 117 | Validation du stock, OptoPlate, observations |
| 2026-11 | 124 | Commandes de site, mails, revue de sécurité en 7 étapes (30/11) |
| 2026-12 | 52 | Commandes (inter-sites, livreur, scan, BL), PMMA en cartons, sorties diverses |

1 136 commits sur `main`. Contributeurs : GayeGuy (717), Ruth Axelle DON (413),
Claude (5), adonko3xBitters (1 : système multi-agents, 14/12).
Depuis la v3.0 du cahier des charges (commit `5866232`, 19/11) : 92 commits, dont
20 sur les commandes, 9 sur le point journalier, 7 de sécurité.

Fichiers les plus retouchés : `commandes.php` (122 commits), `point_journalier.php` (104),
`groupes_config.php` (94), `pdg_overview.php` (81), `validation_stock_matin.php` (68).

## 3. Dépôts et environnements — point critique

Trois dépôts GitHub coexistent :

| Dépôt | Rôle constaté | Dernière activité |
|---|---|---|
| `GayeGuy/ERP-EMUCI-V2` | **Dépôt de référence** (non fork). Render déploie depuis `main` | 14/12, `954feea` |
| `adonko3xBitters/ERP-EMUCI-V2` | **Fork** de GayeGuy = `origin` de la copie locale. `main` = GayeGuy + 1 commit (système multi-agents) | 14/12, `8b992d3` |
| `RUTHAXELLE/stockapp` | Dépôt d'origine. `main` figé au 21/09 ; branche **`vps-mysql` active** (437 commits d'avance sur son `main`) | 13/12 |

Constats :
- `CLAUDE.md` affirme que `git push origin main` déploie : **faux pour cette copie**,
  `origin` étant le fork. Un push ne déploie pas, et la référence reste GayeGuy.
- Le cahier des charges (§6.2) classe **Render + Neon en recette** et la **production
  cible sur VPS (Apache, PHP 8.4, MySQL 8, branche `vps-mysql`)**. `CLAUDE.md`
  appelle Render « Production ». La décision D4 (livraison de la production VPS) est « en attente ».
- `GayeGuy/ERP-EMUCI-V2` possède une branche `vps-mysql` **abandonnée** (dernier commit
  le 31/08, 369 commits de retard sur `main`), ainsi que `vps` (27/07) et
  `vps-mysql-catchup` (27/08). La **ligne MySQL active** est `RUTHAXELLE/stockapp` `vps-mysql`.
  Les fonctionnalités semblent développées sur GayeGuy (PostgreSQL) puis reportées sur
  `vps-mysql` (MySQL) : même message de commit des deux côtés le 13/12.
  **Double maintenance de deux moteurs SQL** sur deux dépôts.
- `RUTHAXELLE/stockapp` `vps-mysql` (et elle seule) contient des outils absents du
  dépôt de référence : `verifier.php`,
  `verifier_vps.sh`, `rendre_page.php`, `creer_superadmin.php`, `vsm_rattrapage.php`,
  `historique_optoplate.php`, `fiche_mise_a_jour.sh`.
- Render : plan **free** (mise en veille après inactivité), région Frankfurt, `autoDeploy`.
- Mails : GitHub Actions planifié toutes les 5 min (`envoyer-mails.yml` →
  `.github/scripts/envoyer_mails.py`), qui appelle l'application avec `CRON_TOKEN`.

## 4. Périmètre fonctionnel

| Domaine | Écrans principaux | Maturité constatée |
|---|---|---|
| Tableau de bord | `dashboard`, `pdg_overview` (vue exécutive, référence de style), `kpi_dashboard` (7 familles, comparaison de périodes) | Riche, retravaillé souvent |
| Opérations | `operations/point_journalier` (saisie coordinateur, validation 18h, comparaison OptoPlate), `point_emuci`, `import_emuci`, `observations` | Cœur métier, le plus sensible (stock déduit à la validation) |
| Bobines | `commandes_bobines`, `validation_stock_matin`, `rapports_gsb`, `stock_bobines_vue`, `tracabilite_endommagements`, `operations/bobines` | Mature ; flux de correction GSB ↔ coordinateur |
| Stock | `equipements` (IT / opérationnel), `articles`, `pmma` (cartons numérotés), `commandes` (circuit complet : préparation, partage entre dépôts, livreur, scan QR, BL, réception, écarts), `mouvements_equipements`, `historique_entrees` | Commandes = chantier le plus actif en décembre |
| Inventaire | `inventaire_sessions`, `inventaire_{bobines,rivets,pmma,equipements}`, `ecarts_*`, `inventaire_export` | Complet sur 4 natures ; validation par fonction |
| Informatique | `interventions`, `rapport_journalier`, `affectations_it`, `affectations` | Stable |
| Rapports | `resume_superviseur`, `rapports`, `export`, `simulation_stocks` (lecture seule) | Stable |
| Demandes internes | `demandes*`, `agents` | Stable |
| Achats | 18 écrans `achats/*` : FEB, visas par palier, N+1, budget, fournisseurs, réceptions, stock département | Livré ; **valeurs de paramétrage provisoires** à ajuster avant la mise en service (CDC §12.2) |
| Administration | `users`, `permissions` (matrice rôle × module × 5 droits), `audit`, `delegations`, `sites`, `departements`, `nomenclatures`, `referentiels_operations`, `mails`, `reglages` | Complet |

Habilitations : table `permissions` + exceptions codées dans `can()`
(`includes/session.php`) : admin/superadmin, sessions d'inventaire par délégation,
N+1 d'un gestionnaire de stock, sous-rôles `support_it`, délégations du
`gestionnaire_operation`, fonctions métier (Acheteur, Magasin, Valider inventaire)
avec rôles de repli.

## 5. Architecture

- PHP 8.2 sans framework, un fichier par écran (HTML + CSS + JS + SQL + actions AJAX).
  Pas de routeur, pas d'ORM, pas de couche service hors `includes/`.
- Accès base par `db_*` ; configuration par variables d'environnement ;
  en-têtes de sécurité et cookie de session corrects (`session.php`).
- Fichiers monolithiques : `commandes.php` 6 023 lignes, `point_journalier.php` 4 658,
  `validation_stock_matin.php` 2 897, `includes/achats.php` 2 863, `pdg_overview.php` 2 329.
- Exports : PhpSpreadsheet, Dompdf, PPTX en ZipArchive natif.
- Dépendances front par CDN : Google Fonts, Phosphor, Chart.js, jsQR.
- Développement local : `docker compose` (app + PostgreSQL 16, base jetable), cf. `DEV_LOCAL.md`.

## 6. Qualité et outillage

| Sujet | Constat |
|---|---|
| Tests automatisés | **Aucun** (ni PHPUnit ni tests d'intégration) |
| CI | Semgrep **non bloquant** + `composer audit`. Ne lance ni `php -l` ni `controle_echappement.php` |
| Garde-fou d'échappement | Le commit `0a14257` (30/11) l'annonce « branché sur `tools/verifier.php` et la CI » : **ces fichiers n'existent pas dans ce dépôt** (seulement sur `RUTHAXELLE/stockapp` `vps-mysql`) |
| Migrations | 133 fichiers SQL à plat, joués à la main, sans table de suivi. Détection a posteriori par `tools/inventaire_migrations.php` |
| Duplication | Ex. `toast()` défini dans `footer.php` et 5 copies locales ; CSS largement redéfini par page (5 083 styles en ligne) |
| Versions PHP | Prod Render 8.2, VPS cible 8.4, poste local 8.4 |

## 7. Sécurité

Acquis : bcrypt coût 12, verrouillage après 5 échecs (15 min), expiration après
15 min d'inactivité, cookie `HttpOnly`/`SameSite=Lax`/`Secure` derrière proxy, en-têtes
de sécurité, téléversements vérifiés sur le contenu, revue XSS complète le 30/11
(`h()`, `js_str()`, `echapper()`, `afficherAlerte()`), droits d'écriture vérifiés action par action.

Ouvert :
- **Pas de protection CSRF applicative** (gravité élevée selon le CDC lui-même).
- **Mot de passe admin par défaut** et **ancien secret MySQL Railway** dans l'historique Git.
- Le garde-fou d'échappement n'est pas actif dans la CI du dépôt de référence.

## 8. Documentation

Riche : `docs/CAHIER_DES_CHARGES.md` (v3.0, 19/11, écarts signalés), `SPECIFICATION.md`,
`MANUEL_UTILISATION.md`, versions PDF/HTML pour la direction dans `docs/partage/`,
`DESIGN.md`, `PRODUCT.md`.

Désynchronisée :
- `CLAUDE.md` (état au 30/07) : dépôt, cible de production, rôles (`gsb` au lieu de
  `gestionnaire_stock_bobines`, 5 rôles listés sur 17), backlog (`fix_columns.php` déjà supprimé).
- `PERMISSIONS_CHECKLIST.md` (25/07) : `can_export` « non créés », état réel inconnu.
- Le CDC v3.0 ne couvre pas les 92 commits postérieurs (livreur, scan, partage entre dépôts, sorties diverses, PMMA en cartons).

## 9. Risques prioritaires

| # | Risque | Gravité |
|---|---|---|
| R1 | Cible de production floue (Render/Neon ou VPS/MySQL) et code en double sur deux moteurs et deux dépôts | Élevée |
| R2 | Pas de CSRF | Élevée |
| R3 | Secrets : mot de passe admin par défaut, secret Railway dans l'historique | Élevée |
| R4 | Aucun test automatisé sur des flux qui modifient le stock (point 18h, commandes, inventaires) | Élevée |
| R5 | Migrations manuelles non tracées, à jouer sur deux moteurs | Moyenne |
| R6 | Fichiers monolithiques très retouchés (`commandes.php`, `point_journalier.php`) | Moyenne |
| R7 | Documentation de pilotage (`CLAUDE.md`) fausse sur le dépôt et le déploiement | Moyenne |
| R8 | Usage mobile requis (CDC D2, CA-9) mais non couvert | Moyenne |
| R9 | Render en plan free (mise en veille) si Render sert à des utilisateurs réels | À clarifier |

## 10. Questions à poser à l'équipe

1. Où tournent réellement les utilisateurs aujourd'hui : Render/Neon, VPS, ou les deux ?
   Combien de sites sont en production réelle (pilotes selon D1) ?
2. Quel dépôt et quelle branche font foi ? Qui reporte les évolutions vers `vps-mysql`, et comment ?
3. Le moteur cible reste-t-il MySQL ? (Si oui, PostgreSQL ne sert plus qu'à la recette.)
4. Le mot de passe admin a-t-il été changé, et le secret Railway révoqué ?
5. Mon fork (`adonko3xBitters`) : quel circuit pour proposer des changements (PR vers GayeGuy ?)
6. Les signataires de recette par métier (D3) sont-ils désignés ?

## 11. Recommandations pour démarrer

1. Clarifier R1 avec l'équipe avant tout chantier, y compris le mobile.
2. Corriger `CLAUDE.md` (dépôts, environnements, rôles, backlog) pour que les outils et les nouveaux arrivants ne partent pas d'informations fausses.
3. Rapatrier ou recréer `tools/verifier.php` sur le dépôt de référence et brancher `php -l` + `controle_echappement.php` dans la CI.
4. Traiter R2 et R3 (CSRF, secrets).
5. Poser un premier filet de tests sur le point journalier et les commandes avant de les retoucher (y compris pour le mobile).
