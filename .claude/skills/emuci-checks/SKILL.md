---
name: emuci-checks
description: Catalogue des contrôles réellement exécutables sur ERP EMUCI (lint PHP, échappement XSS, rendu de page en local Docker, audit des permissions, migrations SQL) et vocabulaire de résultat. Préchargé par developer, qa et reviewer.
user-invocable: false
---

# Contrôles ERP EMUCI

Il n'existe **aucune suite de tests automatisés** (pas de PHPUnit). Les
contrôles disponibles sont ceux ci-dessous. Ne pas en inventer d'autres, ne
pas présenter un contrôle non lancé comme réussi.

Vocabulaire obligatoire pour chaque contrôle :
**réussi** (commande lancée, sortie conforme) · **échoué** (commande lancée,
sortie non conforme) · **non exécuté** (choix, avec raison) · **impossible**
(outil/environnement absent, avec la cause exacte) · **non applicable**.
Toujours citer la commande et l'extrait de sortie qui prouve le résultat.

## 1. Syntaxe PHP — toujours, pour chaque .php touché

```bash
php -l chemin/fichier.php
```
Également lancé automatiquement par hook après chaque Edit/Write. PHP local =
8.4, production = **8.2** : refuser toute syntaxe 8.3+ (constantes de classe
typées, `json_validate()`, `#[\Override]`, `mb_str_pad`…).

## 2. Échappement des saisies — toute sortie HTML/JS touchée

```bash
php tools/controle_echappement.php     # sortie 0 = OK, 1 = problème
```
Règles projet : `h()` pour le HTML ; `js_str()` dans un `onclick="…"` (jamais
`h()`) ; `json_encode(..., JSON_HEX_AMP|…)` dans un attribut ; jamais de message
serveur via `innerHTML`. (`tools/verifier.php`, cité dans ce script, n'existe
pas dans le dépôt.)

## 3. Comportement réel d'une page — environnement Docker local

Vérifier d'abord qu'il tourne : `docker compose ps` (lecture seule). S'il ne
tourne pas : contrôle **impossible** (ne pas lancer `docker compose up` sans
accord de l'orchestrateur ; jamais `down -v`).

Rendu d'une page authentifiée (comptes de test : `DEV_LOCAL.md`) :
```bash
J=$(mktemp); O=$(mktemp)
curl -s -c "$J" -o /dev/null http://localhost:8080/login.php
curl -s -b "$J" -c "$J" -H 'X-Requested-With: XMLHttpRequest' -X POST \
     -d 'email=super.dev@local.test&password=devlocal2026' http://localhost:8080/login.php
curl -s -b "$J" -o "$O" -w '%{http_code}\n' http://localhost:8080/pages/<page>.php
grep -c 'Fatal error\|Warning:\|Notice:' "$O"
```
Tester **chaque rôle concerné** (super, gsb, coord, superv, gestop, lecteur) :
un 403 inattendu ou un bloc disparu est une régression. Erreurs PHP :
`docker compose logs --tail 50 app`.

Jamais d'appel à la production (`stockapp-p8us.onrender.com`) ni à Neon /
`.env.recette` : bloqué par hook.

## 4. Permissions — dès qu'un `can()`, `require_permission()`, un module ou la table `permissions` est touché

Point critique du projet (régressions silencieuses : 403, blocs dashboard
disparus). Pour chaque rôle de `CLAUDE.md` + rôles de `PERMISSIONS_CHECKLIST.md` :
- lister les `can('<module>', …)` / `require_permission` impactés (`grep -rn`) ;
- vérifier qu'une ligne `permissions` existe pour chaque rôle censé y accéder
  (migrations `sql/migration_*permission*.sql`) ;
- conclure rôle par rôle : accès attendu / accès obtenu (ou « non vérifiable
  sans base » → impossible).

## 5. SQL et migrations

- Uniquement les helpers `db_query/db_fetch_*` avec paramètres `?` ; jamais de
  concaténation d'entrée utilisateur.
- PostgreSQL (pas MySQL) : `ON CONFLICT`, `ILIKE`, `||`, booléens.
- Nouvelle migration : `sql/migration_<sujet>.sql`, idempotente
  (`IF NOT EXISTS`, `ON CONFLICT DO NOTHING`), non destructive sans décision
  humaine. Elle n'est **jamais** appliquée sur Neon par un agent.
- `notifications.type` ∈ `fin_cycle|stock_bas|alerte_conso|info`.

## 6. Conventions à vérifier en revue

`use PhpOffice\…` en tête de fichier ; alias `XlsxWriter` ; exports PPTX selon
CLAUDE.md ; pas de `<h1>` dans les pages (DESIGN.md) ; couleurs via
`var(--…)`, suffixe `-d` pour du texte sur fond clair ; police ≥ 12px.

## 7. Dépendances

`composer audit` exige `vendor/` (absent en local) : **impossible** ici, couvert
par la CI GitHub `security-ci.yml` après push.
