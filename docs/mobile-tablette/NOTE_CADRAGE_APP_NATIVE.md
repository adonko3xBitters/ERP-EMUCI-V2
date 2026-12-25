# Note de cadrage — application native (MTT-007)

- **Date** : 2026-12-25
- **Auteur** : agent architecte du chantier (statut de sortie READY), étude en
  lecture seule ; consignée par le `scribe` sous forme de résumé fidèle.
- **Tâche** : MTT-007 (étape 3 de DEC-019, réorientée vers le cadrage natif).
- **Statut** : note produite ; pas de contrôle par un tiers (ni QA ni
  reviewer : document d'analyse).
- **Décisions prises depuis par le chef de projet (2026-12-25)** : voir
  § « Arbitrages déjà rendus » ; DEC-011, DEC-022 à DEC-026.

---

## 1. Écart contractuel

Le cahier des charges v3.0 (§11) classe l'application native **hors
périmètre**. Interrogé sur une confirmation écrite du donneur d'ordre (avenant
ou ordre de service) avant d'engager du code, le chef de projet a répondu, le
2026-12-25 : « Commence déjà par les écrans et quand les API seront
disponibles, on les implémentera. Il n'y a pas de temps à perdre. J'ai une
deadline pour le 4 janvier 2027. »

Conséquence consignée : décision d'avancer **sans confirmation écrite
préalable** (DEC-022) ; risque contractuel accepté par le chef de projet, à
garder visible (RSK-014) ; échéance V1 : **2027-01-04** (RSK-015).

## 2. Existant côté ERP (lecture seule)

### Endpoints de `api/`

| Fichier | État |
|---|---|
| `api/equipements.php` | Retiré (répond 410) |
| `api/notifications.php` | Actions `get`, `mark_read`, `mark_all` ; JSON ; session obligatoire |
| `api/export.php` | Exports XLSX |

**Aucune API métier.**

### Couplage des actions AJAX à la session

- Les actions AJAX des pages reposent sur la session PHP : cookie `httponly`,
  `SameSite=Lax`, `secure` ; durée 8 h ; inactivité 15 min (8 h pour le
  livreur).
- `require_auth` répond par une redirection 302 vers la page de connexion, pas
  par un 401.
- En-tête `X-Requested-With` requis.
- Règles métier dans les pages (exemple : `save_point` du point journalier,
  environ 550 lignes, en transaction, avec `FOR UPDATE`).
- Pas de contrat, pas de CORS, pas d'authentification `Bearer`, pas de CSRF.

### Réutilisable

- `can()` ne dépend que de `$_SESSION['user_id']` : une couche jeton qui
  établit le même `user_id` conserve les droits existants.
- `auth_login()` : verrouillage après 5 échecs pendant 15 min,
  `must_change_password`.
- Précédents de jetons dans le code : `X-Cron-Token`, client JWT « Brique ».
- `scan_bobine` renvoie déjà du JSON.
- Clé naturelle du point journalier : (`site_id`, `date_point`, `type_point`).

## 3. Parcours terrain par rôle

| Rôle | Parcours |
|---|---|
| Coordinateur de site | Point journalier ; réception et litige ; corrections ; consultation |
| Livreur / magasinier | Préparer, scanner, expédier, livrer |
| Superviseur, GSB, PDG | Parcours recensés par la note ; restent sur le web pour la V1 (DEC-023) |

## 4. Options backend

Toutes les options sont **transverses** (TRV-015, accord requis).

| Option | Description | Position de la note |
|---|---|---|
| (a) | `/api/v1` dans le monolithe, avec extraction de services | Proposée, conditionnelle |
| (b) | BFF séparé | Alternative |
| (c) | Réutiliser les actions AJAX existantes | POC jetable seulement |

## 5. Authentification proposée

- Jeton d'accès de 15 min + jeton de rafraîchissement opaque d'environ 30 jours,
  avec rotation, haché en base, lié à l'appareil.
- Révocation ; stockage dans le Keystore Android ; procédure « appareil
  perdu » ; verrouillage local de l'application.
- En-tête `Authorization: Bearer`, pas de cookie.

## 6. Hors ligne

- Niveaux 0, 1 et 2 définis par la note.
- **V1 proposée : niveau 1 + brouillon local.**
- Exigences : idempotence des envois, validation côté serveur, aucun calcul de
  stock côté client, vigilance sur la double déduction (précédent corrigé dans
  `point_journalier.php`).

## 7. Technologie

La note comportait une grille comparative (Flutter, React Native, natif).
**Tranché depuis : Flutter** (DEC-011, 2026-12-25).

## 8. Ébauche du contrat `/api/v1`

- `auth` : `login`, `refresh`, `logout`
- `me`
- `sites/{id}/stock`
- `points`
- `receptions`
- `corrections`
- `notifications`
- Erreurs : corps `{error:{code,message}}` ; codes 401, 403, 409, 422.

Ébauche, non figée : à détailler en spécification (étape 1 du plan).

## 9. Migrations futures supposées

Tables `api_tokens` et `api_idempotence` (hypothèse de la note). Toute
modification du schéma est **transverse** (accord du chef de projet requis).

## 10. Plan proposé

| Étape | Contenu |
|---|---|
| 0 | Consigner (la présente note) |
| 1 | Spécification et maquettes |
| 2 | Décisions |
| 3 | POC |
| 4 | Extraction du point journalier |
| 5 | V1 |
| 6 | V2 |

Démarche retenue le 2026-12-25 (DEC-026) : écrans d'abord sur données
simulées, derrière une couche d'accès conforme au futur contrat `/api/v1` ;
branchement de l'API quand elle existera (TRV-015).

## 11. Risques relevés par la note

| Réf. | Risque | Report au registre |
|---|---|---|
| R1 | Périmètre contractuel (§11) | RSK-014 (et RSK-013) |
| R2 | Divergence des règles de stock entre web et API | RSK-013 (à suivre) |
| R3 | Double déduction / double réception | RSK-003, RSK-013 (à suivre) |
| R4 | Régression desktop | RSK-003 ; matrice MTT-006 |
| R5 | Double ligne PostgreSQL / MySQL | RSK-001 |
| R6 | Surface d'attaque (jetons, API) | RSK-013 (à suivre) |
| R7 | Oubli de `can()` ou du périmètre site dans l'API | RSK-013 (à suivre) |
| R8 | Distribution iOS | Atténué par le choix « Android d'abord » (DEC-024) |
| R9 | Compétences | DEC-024 (développement par le chantier) |
| R10 | Serveur Render en veille | RSK-006 |

La colonne « Report au registre » est un rattachement documentaire fait par
le `scribe`, pas une analyse de la note.

## 12. Questions pour le donneur d'ordre

Restent ouvertes (voir `QUESTIONS_OUVERTES.md`, Q-009 et suivantes) :

- parc d'appareils ; réseau terrain des 21 sites (Q-006) ;
- hors ligne requis (Q-009) ;
- distribution : Play Store, distribution privée ou MDM (Q-009, Q-005) ;
- serveur cible (Render/PostgreSQL ou VPS MySQL) et ligne de l'API (Q-001,
  Q-002, Q-009) ;
- rôle de GayeGuy dans l'extraction des services (Q-010) ;
- budget (Q-011) ;
- sécurité : verrouillage local, double authentification (Q-005, Q-009).

## Arbitrages déjà rendus (chef de projet, 2026-12-25)

| Sujet | Réponse | Décision |
|---|---|---|
| Équipe de développement | Notre chantier | DEC-024 |
| Plateformes | Android d'abord (téléphone et tablette) | DEC-024 |
| Périmètre V1 | Élargi : coordinateur de site + livreur + magasinier | DEC-023 |
| Technologie | Flutter | DEC-011 |
| Emplacement du code | Dépôt séparé `emuci-mobile`, à côté du dépôt ERP | DEC-025 |
| Confirmation écrite du changement de périmètre | Avancer sans attendre ; échéance 2027-01-04 | DEC-022 |
| Démarche | Écrans d'abord sur données simulées | DEC-026 |
