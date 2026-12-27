# API mobile v1 — ERP EMUCI

API JSON de l'application mobile. Lot L0 : socle et authentification
(`POST /auth/login`, `POST /auth/refresh`, `POST /auth/logout`, `GET /me`).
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
| `sql/migration_api_mobile_v1_l0.sql` | Tables `api_tokens` et `api_idempotence` (PostgreSQL) |
| `tests/scenarios_l0.php` | Scénarios de recette (ligne de commande uniquement) |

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
l'API éteinte (défaut port 8080). Code de sortie 0 si tout passe.
