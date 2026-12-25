# Outils du chantier mobile & tablette

Scripts de rejeu de la matrice de non-régression desktop (MTT-003, risque RSK-010).
Lecture seule sur l'application : aucune écriture en base n'est déclenchée volontairement.

| Fichier | Rôle |
|---|---|
| `capture.js` | Captures pleine page à 1280×800 et 1440×900, rôle par rôle, + manifeste CSV |
| `analyse.js` | Synthèse texte du `results.json` produit par `capture.js` |
| `compare.js` | Comparaison pixel à pixel de deux exécutions de `capture.js` (référence / nouvelle) + CSV de comparaison |

## Prérequis

- **Node ≥ 22** (WebSocket et `fetch` natifs). Aucune dépendance npm : pas de `package.json`, pas de `node_modules`.
- **Chromium** : celui du cache Playwright (détecté automatiquement dans `%LOCALAPPDATA%/ms-playwright`,
  `~/.cache/ms-playwright` ou `PLAYWRIGHT_BROWSERS_PATH`, version la plus récente) ou tout Chrome via `CHROME_PATH`.
- **Environnement Docker local démarré** (`docker compose ps`), base de développement avec les comptes `*.dev@local.test`.
- `DEV_LOCAL.md` à la racine du dépôt (le mot de passe des comptes de test y est lu à l'exécution,
  jamais recopié) — ou variable `EMUCI_DEV_PASSWORD`.

## Variables et arguments

| Variable | Défaut |
|---|---|
| `BASE_URL` | `http://localhost:8080` — **seuls `localhost` et `127.0.0.1` sont acceptés** |
| `CHROME_PATH` | détection du cache Playwright |
| `CAPTURE_DOSSIER` | `MTT-003_2026-12-14` |
| `DEPOT_DIR` (sortie versionnée) | `docs/mobile-tablette/rapports/<CAPTURE_DOSSIER>/` |
| `HORS_DEPOT_DIR` (sortie non versionnée) | `../captures/<CAPTURE_DOSSIER>/` relatif à la racine du dépôt |
| `TRAVAIL_DIR` (profils Chromium, `results.json`) | `<HORS_DEPOT_DIR>/_travail/` |
| `COMMIT` (colonne du manifeste) | `git rev-parse --short HEAD` |
| `EMUCI_DEV_PASSWORD` | lu dans `DEV_LOCAL.md` |
| `EMUCI_REPO` | racine déduite de l'emplacement du script |

Arguments de `capture.js` :
- 1er argument facultatif : liste de rôles séparés par des virgules (ex. `livreur,lecteur`) ; défaut : tous ;
- `--a-sec` : vérifie configuration et gardes, affiche les chemins résolus, **n'ouvre aucun navigateur et n'écrit rien**.

## Lancement

Depuis la racine du dépôt :

```bash
node docs/mobile-tablette/outils/capture.js --a-sec     # contrôle préalable
node docs/mobile-tablette/outils/capture.js             # rejeu complet (tous les rôles)
node docs/mobile-tablette/outils/capture.js livreur     # un seul rôle
node docs/mobile-tablette/outils/analyse.js             # synthèse de results.json
```

**Attention :** un rejeu complet avec les défauts **réécrit les PNG de référence et `MANIFESTE.csv`**
de `rapports/MTT-003_2026-12-14/`. Pour comparer sans écraser la référence, fixer un autre
`CAPTURE_DOSSIER` (ex. `MTT-xxx_AAAA-MM-JJ`). Un rejeu limité à certains rôles réécrit le manifeste
avec ces seuls rôles.

## Ordre de parcours à respecter

Les rôles sont parcourus dans l'ordre fixe du tableau `ROLES` ; pour chaque rôle :
connexion → parcours prioritaires (1280 puis 1440) → relevé du menu → pages du menu (1280 puis 1440).
Le relevé du menu suit les liens `?set_groupe=…` de `accueil.php`, qui **modifient le groupe de menu
mémorisé en session** : c'est pourquoi les parcours prioritaires sont capturés avant le menu, et
chaque rôle utilise un profil Chromium neuf (session vierge). Ne pas réordonner ces étapes, sinon
les captures prioritaires ne sont plus comparables à la référence.

## Sorties

- `DEPOT_DIR/<rôle>/NN_<page>[_<état>]_<largeur>.png` (+ `_vp.png` pour les modales), plafonnées à 60 Mo ;
- `DEPOT_DIR/MANIFESTE.csv` : `role,type,nn,url,etat,interaction,largeur,fichier,emplacement,sha256,octets,code_http,erreurs_php,debordement_h,horodatage,commit` ;
- `HORS_DEPOT_DIR/<rôle>/MNN_<page>_<largeur>.png` : pages du menu (non versionnées) ;
- `TRAVAIL_DIR/results.json` : détail (codes HTTP, redirections, erreurs PHP, débordements, requêtes bloquées) ;
- avant chaque rôle, les anciens PNG `NN_*`/`MNN_*` du rôle sont supprimés dans les deux dossiers de sortie.

## Gardes de sûreté

- **Garde 0** : refus de démarrer si l'hôte de `BASE_URL` n'est pas `localhost`/`127.0.0.1` ;
  refus si `HORS_DEPOT_DIR` ou `TRAVAIL_DIR` est dans le dépôt.
- **Garde 1** : toute requête non-GET est annulée, sauf le `POST /login.php` de connexion.
- **Garde 2** : filtrage des navigations et XHR/fetch du même hôte (logout, `/api/`, `/uploads/`,
  fichiers, scripts PHP racine, paramètres d'export ou d'action, scripts d'export sous `pages/`, hors `pages/`).
- Clics refusés sur les boutons de soumission et les libellés valider/enregistrer/supprimer/livrer/réceptionner ;
  téléchargements refusés.

**Ne jamais viser Neon ni la production**, même en lecture : base Docker locale uniquement.

## compare.js — comparaison de deux exécutions

Compare une exécution de référence (par défaut MTT-003) et une nouvelle exécution (par défaut MTT-006)
de `capture.js`. Utilisé pour MTT-006. N'interroge pas l'application : il ne lit que les manifestes,
les captures et le `results.json` de la nouvelle exécution.

### Prérequis

- **Node ≥ 22**, aucune dépendance npm.
- **Chromium** : même détection que `capture.js` (cache Playwright ou `CHROME_PATH`). Il sert uniquement
  à décoder et comparer les PNG (canvas) ; il est piloté par le protocole DevTools sur `127.0.0.1`,
  ouvre `about:blank` et reçoit les images en `data:` URL : aucune requête réseau extérieure.
- Les deux exécutions à comparer : `MANIFESTE.csv` + captures versionnées, captures non versionnées,
  et si possible le `results.json` de la nouvelle exécution.
- Docker n'est **pas** nécessaire.

### Variables

Chemins relatifs résolus depuis le répertoire courant ; défauts calculés depuis la racine du dépôt.

| Variable | Défaut |
|---|---|
| `REF_DOSSIER` / `NEW_DOSSIER` | `MTT-003_2026-12-14` / `MTT-006_2026-12-24` (servent seulement aux défauts ci-dessous) |
| `REF_DEPOT` / `NEW_DEPOT` | `docs/mobile-tablette/rapports/<DOSSIER>/` (contient `MANIFESTE.csv`) |
| `REF_HORS` / `NEW_HORS` | `../captures/<DOSSIER>/` relatif à la racine du dépôt |
| `RESULTS_NEW` | `<NEW_HORS>/_travail/results.json` (absent : colonne `exceptions_js_new` vide) |
| `DIFF_HORS` | `<NEW_HORS>/diff/` — images de différence, **hors dépôt obligatoirement** |
| `DIFF_DEPOT` | **désactivé** ; s'il est défini, les images de différence des parcours prioritaires y sont écrites (celles des pages du menu restent dans `DIFF_HORS`) |
| `OUT_CSV` | `<NEW_DEPOT>/COMPARAISON.csv` |
| `OUT_JSON` | `<NEW_HORS>/_travail/comparaison.json` — **hors dépôt obligatoirement** |
| `TOL` | `16` (écart maximal toléré par canal R, G, B) |
| `SEUIL_PCT` / `SEUIL_H` | `1` / `2` (voir classes) |
| `CHROME_PATH` | détection du cache Playwright |
| `EMUCI_REPO` | racine déduite de l'emplacement du script |

Argument : `--a-sec` affiche la configuration résolue et vérifie les gardes, **ne lance pas Chromium et n'écrit rien**.

### Commande type (MTT-003 contre MTT-006)

Depuis la racine du dépôt :

```bash
node docs/mobile-tablette/outils/compare.js --a-sec   # contrôle préalable
node docs/mobile-tablette/outils/compare.js           # MTT-003 (référence) contre MTT-006 (nouvelle)
# autre couple d'exécutions :
REF_DOSSIER=MTT-006_2026-12-24 NEW_DOSSIER=MTT-xxx_AAAA-MM-JJ node docs/mobile-tablette/outils/compare.js
# vérification sans toucher aux sorties existantes :
OUT_CSV=/chemin/temp/COMPARAISON.csv OUT_JSON=/chemin/temp/comparaison.json DIFF_HORS=/chemin/temp/diff \
  node docs/mobile-tablette/outils/compare.js
```

Avec les défauts, un lancement **réécrit** `COMPARAISON.csv` de la nouvelle exécution, son `comparaison.json`
et ses images de différence.

### Appariement, mesure, classes

- Appariement : parcours prioritaires par rôle + nom de fichier (non exécutés : rôle + numéro + état + largeur) ;
  pages du menu par rôle + URL + largeur (le numéro `MNN` peut changer si le menu change).
- SHA-256 identiques : pas de décodage, 0 % de différence. Sinon, un pixel est différent si l'écart sur R, G
  ou B dépasse `TOL` ; la zone hors recouvrement (hauteurs ou largeurs différentes) compte comme différente.
- Colonnes : `pct_pixels_diff` (sur la surface maximale), `pct_pixels_diff_zone_commune`,
  `pixels_diff_exacts_zone_commune` (écart > 0, sans tolérance), `delta_hauteur`, codes HTTP, erreurs PHP,
  débordement, exceptions JS ; la liste des liens de menu ajoutés ou retirés est dans le JSON (`menuDiff`).
- Classes : `identique` (0 pixel différent) ; `mineure` (< `SEUIL_PCT` % de pixels différents et
  |Δ hauteur| ≤ `SEUIL_H` % de la hauteur de référence) ; `importante` (sinon) ; `nouveau`, `disparu`,
  `non_compare` (capture absente ou non exécutée d'un côté).
- Image de différence (`<rôle>/<capture>_diff.png`) : rouge = différent, magenta = hors zone commune,
  gris clair = nouvelle capture atténuée. La colonne `image_diff` donne son chemin relatif à la racine du dépôt
  (ex. `../captures/MTT-006_2026-12-24/diff/<rôle>/…_diff.png`).

### Sorties et gardes

- `OUT_CSV` (versionné par défaut), `OUT_JSON` et `DIFF_HORS` (hors dépôt) ; profil Chromium jetable dans le
  dossier temporaire du système, supprimé en fin d'exécution.
- Lecture seule sur les captures et les manifestes.
- Refus (code 3) : toute sortie (`OUT_CSV`, `OUT_JSON`, `DIFF_HORS`, `DIFF_DEPOT`) dans un dossier de référence
  `REF_*` ; `OUT_JSON` ou `DIFF_HORS` dans le dépôt ; `DIFF_*` égal à un dossier de captures ; `OUT_CSV`
  nommé `MANIFESTE.csv`.

### Limites

- **Exceptions JS de la référence MTT-003 reconstituées** : le `results.json` de MTT-003 n'a pas été conservé ;
  la colonne `exceptions_js_ref` est remplie par des règles fixes reprises de `MATRICE_NON_REGRESSION.md`
  (NR-004, NR-006, NR-016, A2), marquées `[MATRICE …]`. Pour une autre référence, ces règles (fonction `excRef`)
  sont à remplacer par la lecture de son `results.json`.
- La comparaison est purement visuelle (pixels) : elle ne juge pas si une différence est voulue ;
  l'analyse des lignes `mineure`/`importante` reste manuelle.
- Le rendu dépend de la version de Chromium et des polices du poste : comparer des exécutions faites
  sur le même poste avec le même Chromium.
