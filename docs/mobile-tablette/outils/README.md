# Outils du chantier mobile & tablette

Scripts de rejeu de la matrice de non-régression desktop (MTT-003, risque RSK-010).
Lecture seule sur l'application : aucune écriture en base n'est déclenchée volontairement.

| Fichier | Rôle |
|---|---|
| `capture.js` | Captures pleine page à 1280×800 et 1440×900, rôle par rôle, + manifeste CSV |
| `analyse.js` | Synthèse texte du `results.json` produit par `capture.js` |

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
