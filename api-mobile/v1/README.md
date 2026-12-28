# API mobile v1 — ERP EMUCI

API JSON de l'application mobile. Lot L0 : socle et authentification
(`POST /auth/login`, `POST /auth/refresh`, `POST /auth/logout`, `GET /me`).
Lot L1 : lectures (voir « Lot L1 » plus bas).
Contrat détaillé : [`openapi.yaml`](openapi.yaml).

Tout est contenu dans `api-mobile/v1/` : **aucun fichier existant de l'ERP
n'est modifié**. Le code de l'ERP est réutilisé tel quel (`auth_login()`,
`current_user()`, `can()`, `audit_log()`), chargé derrière une session PHP en
mémoire, sans cookie, qui disparaît avec la requête.

## Organisation

| Fichier | Rôle |
|---|---|
| `index.php` | Contrôleur unique : interrupteur, routage, méthodes |
| `src/http.php` | Réponses JSON, format d'erreur, gestionnaires d'erreurs globaux |
| `src/bootstrap.php` | Session mémoire sans cookie + chargement des `includes/` de l'ERP |
| `src/tokens.php` | Émission, vérification, révocation des jetons |
| `src/auth_routes.php` | Les quatre routes du lot L0 |
| `src/acces.php` | L1 : droits (`can()`), périmètre de site, paramètres de requête |
| `src/blocage.php` | L1 : copie documentée des règles de blocage de `pages/operations/point_journalier.php` |
| `src/lecture_routes.php` | L1a : notifications, stock du site, points, blocage |
| `src/accueil_routes.php` | L1b : corrections, réajustements, réceptions, commandes (accueil du coordinateur) |
| `sql/migration_api_mobile_v1_l0.sql` | Tables `api_tokens` et `api_idempotence` (PostgreSQL) |
| `sql/migration_api_mobile_v1_l1.sql` | Table `api_notifications_lues` (lecture par utilisateur) |
| `tests/scenarios_l0.php` | Scénarios de recette L0 (ligne de commande uniquement) |
| `tests/scenarios_l1.php` | Scénarios de recette L1 : matrice des droits, comparaisons web/API, blocage |

Les fichiers de `src/` et `tests/` renvoient une réponse vide s'ils sont
appelés directement par HTTP.

## URL de base

```
http://<IP LAN>:8080/api-mobile/v1/index.php
```

La route suit `index.php` : `…/index.php/auth/login`, `…/index.php/me`.
Repli si le serveur ne transmet pas `PATH_INFO` : `…/index.php?route=/me`.
Avec `php -S` (Docker local, Render), `PATH_INFO` et l'en-tête
`Authorization` sont bien transmis (vérifié le 2026-12-27).

## Activation (interrupteur)

L'API répond **404 à tout** tant que la variable d'environnement
`API_MOBILE_ENABLED=1` n'est pas posée sur le serveur — sans même lire la
base. Si le dossier est un jour fusionné dans le dépôt de référence, Render
le publiera donc éteint. En mode recette Achats (`RECETTE_ACHATS=1`), elle
répond 503 `api_disabled`.

### En local, sans modifier `docker-compose.yml`

`docker-compose.yml` ne transmet pas `API_MOBILE_ENABLED` au service `app`.
Le serveur principal (port 8080) reste donc éteint côté API. On lance un
second serveur PHP dans le même conteneur, avec la variable, sur le port 8081 :

```bash
docker compose up -d
docker compose exec -d -e API_MOBILE_ENABLED=1 app \
    sh -c 'php -d variables_order=EGPCS -S 0.0.0.0:8081 -t /var/www/html 2>/tmp/api8081.log'
```

Sous Git Bash (Windows), préfixer par `MSYS_NO_PATHCONV=1` pour que
`/var/www/html` ne soit pas réécrit en chemin Windows.

Le port 8081 n'est pas publié par `docker-compose.yml` : il n'est joignable
que depuis le conteneur (`http://127.0.0.1:8081/api-mobile/v1/index.php`).
Pour l'atteindre depuis un téléphone du réseau local, il faut publier le
port ou poser la variable sur le service `app` — modification de
`docker-compose.yml` à décider par le chef de projet (hors lot L0).

### Sous PHP-FPM (futur VPS)

PHP-FPM vide l'environnement des workers par défaut (`clear_env = yes`) :
`getenv('API_MOBILE_ENABLED')` y vaut `false` et l'API reste éteinte. Dans
le pool (`www.conf`), poser soit `env[API_MOBILE_ENABLED] = 1`, soit
`clear_env = no` (qui transmet tout l'environnement du service). Même
remarque pour les variables de base de données lues par `includes/db.php`.

Journal des erreurs de ce serveur : `docker compose exec app cat /tmp/api8081.log`.

## Migration (base Docker locale uniquement)

```bash
docker compose exec -T db psql -U postgres -d stockapp -v ON_ERROR_STOP=1 \
    < api-mobile/v1/sql/migration_api_mobile_v1_l0.sql
```

Idempotente (`IF NOT EXISTS`) et non destructive. **Ne jamais l'appliquer
sur Neon ni en production sans décision du chef de projet.**

Elle a été complétée après la revue de sécurité (index sur `expires_at`,
colonne `famille_debut`) : la rejouer sur une base locale qui avait déjà la
première version, elle ajoute la colonne et la renseigne.

Prérequis **obligatoire** : colonnes `users.failed_login_attempts` / `users.locked_until`
(`sql/migration_securite_verrouillage_brute_force.sql`, migration de l'ERP).
Le script d'initialisation de la base Docker (`docker/initdb.sh`) ne la
charge pas : sur une base locale neuve, l'appliquer avec la même commande,
sinon `auth_login()` lève un avertissement et la connexion répond 500.

Lot L1 : `sql/migration_api_mobile_v1_l1.sql` (même commande), idempotente,
ne crée que la table `api_notifications_lues`.

## Jetons

- Jeton = 32 octets aléatoires en base64url (43 caractères). Seule son
  empreinte SHA-256 est stockée.
- Accès : 15 minutes. Rafraîchissement : à usage unique (rotation),
  expire après 7 jours sans usage, au plus 30 jours après la connexion.
- Réutiliser un jeton de rafraîchissement déjà consommé révoque toute la
  session (famille) et laisse une trace dans le journal d'audit.
  L'application doit donc **sérialiser** ses appels à `/auth/refresh` : un
  seul rafraîchissement en vol à la fois, les autres requêtes qui reçoivent
  `token_expired` attendent son résultat au lieu d'en lancer un second.
  Aucune fenêtre de grâce n'est tolérée côté serveur (choix strict, à
  confirmer par le chef de projet).
- Plafond de 30 jours compté depuis `api_tokens.famille_debut` (date de la
  connexion d'origine, recopiée à chaque rotation).
- Déconnexion : de préférence `POST /auth/logout` avec le corps
  `{"refresh_token": …}`, qui fonctionne même si le jeton d'accès a expiré.
- Tout POST avec corps exige `Content-Type: application/json` (sinon 415).
- `email`, `device_id` et `device_label` sont filtrés par liste blanche
  (400 sinon) : ils sont écrits dans le journal d'audit de l'ERP, dont la
  page d'affichage n'échappe pas la description.
- Adresse IP journalisée : `auth_login()` écrit `get_ip()` de l'ERP, qui lit
  `X-Forwarded-For` puis `X-Real-IP` sans contrôle. Avant toute route,
  `index.php` ne conserve de ces deux en-têtes que la **première adresse**,
  et seulement si c'est une IP valide (`FILTER_VALIDATE_IP`) ; sinon l'en-tête
  est retiré (repli sur l'en-tête suivant puis `REMOTE_ADDR`). Derrière le
  proxy Render, qui ajoute l'adresse vue à la fin de `X-Forwarded-For`
  (`client, proxy…`), c'est donc l'adresse déclarée par le client qui est
  journalisée : elle reste falsifiable (valeur indicative, pas une preuve),
  mais ne peut plus contenir de HTML. `X-Client-IP` n'est pas lu par
  `get_ip()` et n'est pas traité.
- Mot de passe changé, compte désactivé dans l'ERP → `token_revoked` à la
  requête suivante. Mot de passe à changer → 403 `password_change_required`.
- Connexion par `auth_login()` : même compteur d'échecs et même verrou
  (5 échecs → 15 min) que le web. Chaque connexion laisse la ligne d'audit
  du web **et** une ligne `[Application mobile] … — appareil <libellé> (<id>)`.

## Scénarios de recette

À lancer dans le conteneur (ils préparent et vérifient les états en base
locale ; ils refusent une base `sslmode=require` ou un hôte Neon). Comptes
`*.dev@local.test` : voir `DEV_LOCAL.md`. Le mot de passe est passé par
variable d'environnement, jamais écrit dans un fichier :

```bash
docker compose exec -T -e API_TEST_PASSWORD='<mot de passe des comptes de test>' \
    app php api-mobile/v1/tests/scenarios_l0.php
```

Arguments facultatifs : URL de l'API active (défaut port 8081) et URL de
l'API éteinte (défaut port 8080). Lancé depuis le conteneur alors que l'API
active tourne sur la machine hôte, passer les **deux URL complètes**,
jusqu'à `…/api-mobile/v1/index.php` (une URL de site seule ne suffit pas) :

```bash
docker compose exec -T -e API_TEST_PASSWORD='<mot de passe des comptes de test>' \
    app php api-mobile/v1/tests/scenarios_l0.php \
    http://host.docker.internal:8081/api-mobile/v1/index.php \
    http://127.0.0.1:8080/api-mobile/v1/index.php
```

Code de sortie 0 si tout passe.

Lot L1 (l'API de la machine hôte n'est pas joignable par `127.0.0.1` depuis
le conteneur : passer `host.docker.internal`) :

```bash
docker compose exec -T -e API_TEST_PASSWORD='<mot de passe des comptes de test>' \
    app php api-mobile/v1/tests/scenarios_l1.php \
    http://host.docker.internal:8081/api-mobile/v1/index.php http://127.0.0.1:8080
```

Le script crée puis supprime des lignes de test (notifications, point
rejeté, commandes et lignes de commande, corrections, validation du stock) sur le site du
coordinateur de test, et vérifie que l'état final est identique à l'état
initial. Il appelle l'action web `save_point` UNIQUEMENT quand l'API annonce
un blocage (le web refuse alors avant toute écriture ; une écriture
inattendue serait détectée, supprimée et comptée en échec).

## Lot L1 — lectures

Règle mixte (DEC-041) : droits par `can()` de l'ERP ; fonctions métier de
`includes/` appelées telles quelles (`cmdbob_sql_libre`, `cmdbob_actif`,
`notif_mark_read`, `pj_est_valide_auto`, `cflux_livreur_actif`,
`inv_bobines_recompte_apres`, `_pj_sans_prod_ok`, `db_colonne_existe`) ;
requêtes de lecture simples recopiées des pages web avec leur source ;
règles de blocage copiées de `pages/operations/point_journalier.php`
(`@source …@c26ced4` en tête de chaque fonction de `src/blocage.php`).

Ordre des contrôles : jeton (401) → droit du module (403 `forbidden`) →
site existant et actif (404 `site_not_found`) → coordinateur hors de son
site ou sans site (403 `site_forbidden`) → paramètres (400 `invalid_request`).
Les autres rôles ayant le droit du module lisent tous les sites (comme
`_pj_site_autorise` et `$site_force` sur le web).

### Correspondance web / API

| Route API | Droit | Source web | Écarts volontaires |
|---|---|---|---|
| `GET /notifications[?non_lues=1]` | connecté | `api/notifications.php?action=get` (`notif_get_unread`, 20 non lues) | 50 dernières, lues comprises sauf `non_lues=1` ; lecture des diffusées propre à l'utilisateur ; titre et message en texte brut (HTML retiré) |
| `POST /notifications/{id}/lue` | connecté | `api/notifications.php` `mark_read` | diffusée : `api_notifications_lues` seulement (le web la marque lue pour tous, WEB-011) ; 404 si non visible |
| `POST /notifications/tout-lu` | connecté | `mark_all` (`notif_mark_all_read`) | n'appelle pas `notif_mark_all_read` (qui touche les diffusées pour tous) ; diffusées limitées aux 50 de la liste |
| `GET /sites/{id}/bobines` | operations.read | `point_journalier.php` `get_bobines_site` (l.864-884) | sans le cas « point rouvert » ; contrôle de site ajouté (absent du web) |
| `GET /sites/{id}/pmma` | operations.read | `get_stock_pmma` (l.888-895) | contrôle de site ajouté |
| `GET /sites/{id}/rivets` | operations.read | `get_stock_rivets` (l.923-928) | contrôle de site ajouté |
| `GET /sites/{id}/points` (`?date=` ou `?mois=`) | operations.read | liste de la page (historique) | un jour, un mois, ou 31 jours ; brouillons au seul coordinateur |
| `GET /points/{id}` | operations.read | `load_point` (l.948-961) + `get_point_detail` (l.931-946) | brouillon : 404 hors coordinateur ; coordinateur, point d'un autre site : 404 `not_found` |
| `GET /sites/{id}/blocage?date=` | operations.read + coordinateur_site | `save_point` (l.413-430) | message sans émoji ; code, date de stock, `autres`, `sauf_sans_production` |
| `GET /sites/{id}/corrections?statut=` | operations.read | `get_corrections_coord` (l.1247-1261) | filtre de statut ; sans statut : toutes |
| `GET /sites/{id}/reajustements` | validation_stock.create, ou support_it + gestionnaire_bobines, ou coordinateur_site (garde de `validation_stock_matin.php` l.25-31) | `validation_stock_matin.php` vue coordinateur (l.1140-1167) | une entrée par jour réajusté, tous jours confondus |
| `GET /sites/{id}/receptions?statut=` | receptions.read | `reception_site.php` liste (l.211-228) + messages (l.188-193) | libellé calculé comme l'affichage web |
| `GET /sites/{id}/commandes?statut=` | commandes.read | `commandes.php` liste (l.2408-2423) + `cmd_visible` (l.97-112, copié : `api_commande_visible`) | sans prix ; commandes destinées au site ; livreur : les siennes ; magasinier : celles de son entrepôt ; inter-sites fournies par le site non renvoyées ; N+1 sans droit du module : 403 |
