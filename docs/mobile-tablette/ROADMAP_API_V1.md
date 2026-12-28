# Feuille de route — API ERP `/api/v1` pour l'application mobile EMUCI

*Version 1 — 26/12/2026 — document de travail, à partager avec le mainteneur de l'ERP*

> **Statut : proposition, rien n'est engagé.** Les décisions du § 6 sont à
> arbitrer avec le mainteneur de l'ERP et le chef de projet. Aucune ligne de
> code ni aucune migration n'est écrite côté ERP à la date de ce document.
> Suivi : TRV-015 (`SUIVI_TRANSVERSE.md`) ; décisions à arbitrer : Q-013
> (`QUESTIONS_OUVERTES.md`).
>
> *Complément du 27/12/2026* : l'application couvre désormais six profils
> supplémentaires (DEC-038) ; endpoints et contrats correspondants ajoutés au
> § 3 (« Profils supplémentaires »), points 11 et 12 ajoutés au § 6. Même
> statut : proposition, rien n'est engagé.
>
> *Complément du 27/12/2026 (DEC-040)* : décisions du chef de projet sur le
> socle. Code de l'API dans `api-mobile/v1/` du fork, branche
> `feature/mobile-api` ; point d'entrée `api-mobile/v1/index.php` ; les
> chemins de ce document (`/auth/login`, `/me`, …) se lisent désormais
> `…/api-mobile/v1/index.php/auth/login`, etc. Aucun fichier existant de
> l'ERP n'est modifié : `can()`, `current_user()` et `auth_login()` sont
> réutilisés tels quels derrière une session en mémoire sans cookie ; API
> éteinte tant que `API_MOBILE_ENABLED=1` n'est pas posée ; tables
> `api_tokens` et `api_idempotence` sur Docker local, PostgreSQL seulement.
> Points 1 et 2 du § 6 remplacés ; points 3 à 5 complétés. Les faiblesses du
> code existant sont consignées comme propositions au mainteneur
> (TRV-016 à TRV-023, ARCH-001).

## 1. Objectif et principes

Objectif : faire passer l'application mobile (coordinateur de site, magasinier,
livreur) des données de démonstration aux données réelles de l'ERP, lot par
lot, sans rien casser sur l'application web.

Principes :

1. Un contrat versionné `/api/v1`, en JSON, décrit dans un fichier OpenAPI qui
   fait foi. Un ajout reste en v1 ; un changement incompatible passe en v2.
2. Une seule implémentation des règles métier : les règles écrites aujourd'hui
   dans les pages PHP sont extraites en fonctions de `includes/` ; la page web
   et l'API appellent la même fonction ; aucune règle recopiée.
3. Aucune régression desktop : extraction une action à la fois, matrice de
   non-régression desktop (MTT-003) rejouée, comportement de la page identique.
4. Droits inchangés : `can()` et les contrôles de site s'appliquent tels quels ;
   aucune nouvelle ligne de permissions pour la V1.
5. Le serveur fait autorité : l'app vérifie pour le confort, le serveur
   revérifie tout ; aucun calcul de stock sur le téléphone.
6. Petits lots livrables : chaque lot fait passer un ou plusieurs écrans des
   données simulées aux données réelles.

## 2. Authentification mobile

Constat : l'ERP authentifie par session PHP et cookie, et répond à un
non-connecté par une redirection, pas un 401. Une app native a besoin d'un
jeton.

| Option | Principe | Avantages | Inconvénients |
|---|---|---|---|
| A. Jeton unique longue durée | jeton opaque valable N jours | très simple | jeton volé valable longtemps ; pas de rotation |
| **B. Jeton d'accès court + jeton de rafraîchissement opaque (recommandée)** | accès 15 min ; rafraîchissement 30 j max, expiré après 7 j sans usage, renouvelé à chaque usage ; hachés SHA-256 en base | révocation immédiate ; vol détectable (un jeton de rafraîchissement réutilisé révoque toute la famille) ; aucune bibliothèque | une lecture en base par requête (index) |
| C. JWT signé + rafraîchissement | accès sans état | pas de lecture en base | révocation tardive ; secret de signature ; code crypto à maintenir |

Recommandation : B (15 min alignées sur l'inactivité web).

Fonctionnement :

- `POST /auth/login` `{email, password, device_id, device_label}` : même
  verrouillage que le web (5 échecs, 15 min), extrait de la connexion existante
  sans la partie session ; réponse `{access_token, expires_in, refresh_token,
  user}` ; mot de passe à changer → `403 password_change_required`
  (« changez votre mot de passe sur le site web »).
- `POST /auth/refresh` → nouvelle paire, ancienne invalidée.
- `POST /auth/logout` → 204, révoque l'appareil.
- Révocation automatique : changement/réinitialisation du mot de passe, compte
  désactivé.
- Appareil perdu : révocation de tous les jetons d'un utilisateur (écran
  d'admin web plus tard ; en attendant, changement de mot de passe).
- Audit : connexion, déconnexion, révocation, mention « application mobile » +
  appareil.

Côté app : jetons dans le Keystore Android (déjà prévu). Déverrouillage par le
moyen du téléphone (empreinte, code, schéma), proposé et activable,
verrouillage à l'ouverture et après 5 min en arrière-plan : local, protège
l'accès à l'app et au jeton, sans appel serveur. La dépendance d'authentification
locale est **validée par le chef de projet le 26/12/2026** (bibliothèque
`local_auth`, déverrouillage par le moyen du téléphone, proposé et activable,
à l'ouverture et après 5 min en arrière-plan) ; en cours d'implémentation pour
la démo (DEC-030). Elle ne demande rien à l'ERP.

Schéma : nouvelle table `api_tokens` (id, user_id → users en cascade, famille
uuid, type access|refresh, token_hash unique, device_id, device_label,
expires_at, last_used_at, revoked_at, created_at). Migration idempotente, non
destructive, à valider avant écriture, jamais appliquée par nous en production.

## 3. Inventaire des endpoints par lot

Chemins relatifs à `/api/v1`. 403 hors du rôle prévu, et 403 quand un
coordinateur interroge un autre site.
*Complément du 27/12/2026 (DEC-040)* : base réelle
`/api-mobile/v1/index.php` (par exemple `/api-mobile/v1/index.php/me`).
Pour `POST /auth/login`, `auth_login()` est réutilisé tel quel (session en
mémoire sans cookie), et non extrait.

### Authentification et profil (L0)

| Méthode et chemin | Rôles | Entrée → sortie | Règle ERP réutilisée | Écart |
|---|---|---|---|---|
| POST /auth/login | comptes actifs | email, mot de passe, appareil → jetons + utilisateur | auth_login (vérification et verrouillage, à extraire) | séparer vérification et session |
| POST /auth/refresh | — | jeton de rafraîchissement → nouvelle paire | nouveau | table api_tokens |
| POST /auth/logout | connecté | → 204 | audit_log | — |
| GET /me | connecté | {id, nom, prenom, email, role_slug, site_id, site_nom, site_operation, droits{}} | current_user() | droits : résumé de can() sur les modules utiles |

### Accueil

Calculé dans l'app à partir des autres endpoints : aucun endpoint dédié en V1.
Option plus tard : `GET /me/accueil` si la lenteur du réseau terrain le
justifie.

### Stock du site (L1)

| Méthode et chemin | Rôles | Sortie | Règle réutilisée | Écart |
|---|---|---|---|---|
| GET /sites/{id}/bobines | coordinateur (son site), superviseur, admin | bobines en stock ou entamées | get_bobines_site | extraction dans includes/ |
| GET /sites/{id}/pmma | idem | stock PMMA | get_stock_pmma | idem |
| GET /sites/{id}/rivets | idem | {gonflable, eclate} | get_stock_rivets | idem |

Droit : operations en lecture + contrôle du site.

### Notifications (L1)

| Méthode et chemin | Sortie | Règle réutilisée | Écart |
|---|---|---|---|
| GET /notifications?non_lues=1 | {items:[{id, titre, message, lien, cible, lu, created_at}]} | notif_get_unread | lister aussi les lues récentes ; lu en booléen ; cible (type d'objet + id) à ajouter, lien pointant vers le web |
| POST /notifications/{id}/lue | 204 | notif_mark_read | défaut web : une notification diffusée à tous est marquée lue pour tous (WEB-011) |
| POST /notifications/tout-lu | 204 | notif_mark_all_read | — |

### Point journalier (lecture L1, écriture L2)

| Méthode et chemin | Rôles | Entrée → sortie | Règle réutilisée | Écart |
|---|---|---|---|---|
| GET /sites/{id}/points?date= | coordinateur, superviseur | liste, la plus récente d'abord | get_point, load_point | extraction |
| GET /points/{id} | idem | point complet (véhicules, duplicatas, films, PMMA, rivets, endommagements, sans production, observations, statut, motif de rejet) | get_point_detail | idem |
| GET /sites/{id}/blocage?date= | coordinateur | null ou {code, message, date_stock} | _site_bloque_ecart, _pj_point_a_corriger, _pj_commande_a_receptionner, _pj_reajustement_a_traiter | codes ecart_gsb, point_a_corriger, reception_attendue, reajustement_attendu, ordre_creneaux (l'app ne connaît que « stock non validé ») |
| POST /points (crée/met à jour le brouillon par site + date + créneau), PUT /points/{id} | coordinateur (operations création, son site) | point JSON → brouillon | save_point → pj_enregistrer() | ordre 9h→13h→18h ; sans production bloque 9h/13h ; endommagements par bobine (MTT-021) ; point rejeté (§ 6) |
| POST /points/{id}/valider | auteur (9h/13h) | → validé | valider_point_coord | extraction |
| POST /points/{id}/soumettre | auteur (18h) | → en_attente_validation ou validé automatiquement | soumettre_point + pj_valider_auto | extraction ; notification au superviseur conservée |
| DELETE /points/{id} (option) | auteur, brouillon | 204 | supprimer_brouillon | — |
| PEC accepter / contester | coordinateur | — | pec_accepter, pec_contester | hors V1 sauf décision (MTT-022, DEC-023) |

Le brouillon serveur = statut brouillon en base ; le brouillon local reste sur
le téléphone tant qu'il n'est pas envoyé.

### Réceptions (L3)

| Méthode et chemin | Entrée → sortie | Règle réutilisée | Écart |
|---|---|---|---|
| GET /sites/{id}/receptions | liste | listing page réceptions | extraction |
| GET /receptions/{id} | détail + messages | get_detail | — |
| POST /receptions/{id}/receptionner (multipart : notes, fichier_fiche) | → reçue | receptionner + upload_document (fiche obligatoire, 10 Mo, jpg/png/webp/pdf) | — |
| POST /receptions/{id}/litige | {motif} | litige (receptions modification) | — |
| POST /receptions/{id}/messages | {message} | add_message | — |
| GET /fichiers/{type}/{nom} (option) | image | archive de fichiers | réservé au site concerné |

### Corrections et réajustements (L4)

| Méthode et chemin | Entrée → sortie | Règle réutilisée | Écart |
|---|---|---|---|
| GET /sites/{id}/corrections?statut= | à traiter + historique | get_corrections_coord | extraction |
| POST /corrections/{id}/reponse | {reponse: approuvee \| contreproposee \| refusee, films_final?, reponse_coord?} | repondre_correction | les deux méthodes de l'app pointent ici |
| GET /sites/{id}/reajustements | réajustements du stock du matin | validations_stock_matin (reajuste) | listing à extraire |
| POST /sites/{id}/reajustements/{date}/reponse | {bobines:[{bobine_id, films_correct, motif}]} | coord_repond_reajust | extraction |

### Commandes : magasinier, livreur, coordinateur (L5)

| Méthode et chemin | Rôles | Entrée → sortie | Règle réutilisée | Écart |
|---|---|---|---|---|
| GET /commandes?statut= | magasinier (son entrepôt), livreur (ses commandes), coordinateur (son site) | liste | cflux_sql_concerne_entrepot, filtres page commandes | extraction du listing par rôle |
| GET /commandes/{id} | idem | commande, lignes, bobines, autorisation d'enlèvement, bons de sortie | get_detail, get_lignes, cflux_enlevement_autorise | exposer autorisation N+1 et bons de sortie (MTT-017) |
| GET /bobines/scan?numero= | magasinier, coordinateur, GSB | {numero, type_code, statut, lieu, a_entrepot, depot_id, films, reservee_pour} | scan_bobine (déjà JSON, mêmes champs que l'app) | — |
| POST /commandes/{id}/lignes/{ligne}/bobines | magasinier | {numeros:[…]} | assigner_bobines | — |
| POST /commandes/{id}/preparer | magasinier | {lignes:[{ligne_id, preparer, quantite?, motif_ecart?}]} | preparer + cflux_peut_preparer / cflux_verifier_prete | l'ERP gère déjà la préparation ligne par ligne : l'app doit s'aligner (MTT-020) |
| POST /bobines/signalements (à décider) | magasinier | {numero, commande_id, commentaire} | aucune | MTT-019 : inexistant dans l'ERP (proposition : notification au GSB) |
| POST /commandes/{id}/enlever (multipart : photos des bons de sortie) | livreur désigné | → en_cours_livraison | recuperer : bs_recevoir_photos, bs_controler, cflux_enlever, bs_signer | MTT-017 : l'app ne gère ni photos ni attente d'autorisation |
| POST /commandes/{id}/livrer (multipart : photo_livraison, notes_livraison) | livreur désigné | → livree_site | livrer | MTT-018 : la colonne notes_livraison existe mais n'est pas écrite (petit ajout, sans migration) |
| POST /commandes/{id}/receptionner | coordinateur / réceptionnaire | {lignes:[{ligne_id, quantite_recue, motif?}]} | receptionner + rcp_preparer / rcp_appliquer | extraction |

### Profils supplémentaires (ajout du 27/12/2026, lot à placer)

Besoins de l'application pour les profils de DEC-038 (superviseur
d'opération, GSB, gestionnaire d'opération, gestionnaire de stock,
superviseur achat, lecteur/PDG). **Chemins indicatifs**, à confronter au code
de l'ERP : les fonctions ERP à réutiliser ne sont pas encore identifiées
(« à identifier »). Droits : ceux de l'ERP, contrôlés par `can()` ; aucune
nouvelle ligne de permissions.

| Méthode et chemin (indicatif) | Rôles (selon arbitrages) | Entrée → sortie | Règle ERP réutilisée | Écart / remarque |
|---|---|---|---|---|
| GET /points?statut=en_attente_validation&site=&date= | superviseur d'opération | points de plusieurs sites à valider | à identifier | lecture multi-sites |
| POST /points/{id}/valider-superviseur | superviseur d'opération | {justification_superviseur?} → validé, stock déduit | à identifier | règle D3 (DEC-039) : seule la validation du superviseur déduit le stock d'un point avec écart |
| GET /stock-matin?date= | GSB, superviseur d'opération, gestionnaire de stock | état du stock du matin par site, réponses des coordinateurs | à identifier | statuts Conforme / Avec écart / Réajusté / Bloqué ; libellé de l'app « Écart autorisé » retenu par le chef de projet le 2026-12-27 (MTT-034, Q-014) |
| POST /stock-matin/{site}/{date}/decision | idem | décision par bobine (écart autorisé, réajustement, commentaire) | à identifier | révision d'une décision : comportement à trancher (§ 6, point 11 ; MTT-035) ; pas de double réajustement |
| GET /stock-matin/{site}/{date}/reponses | idem | réponses du coordinateur aux réajustements | à identifier | réponse à conserver après un second réajustement (MTT-041) |
| POST /commandes/{id}/valider, POST /commandes/{id}/rejeter | superviseur d'opération | {motif?} → décision globale | à identifier | décision ligne par ligne = P2 (arbitrage de l'orchestrateur, DEC-038) |
| GET /visas | lecteur (PDG) | demandes internes et FEB à l'étape `dg` | à identifier | libellé « Visa PDG » (ERP) contre « Visa Direction Générale » (app) : MTT-046 |
| POST /demandes-internes/{id}/visa, POST /feb/{id}/visa | lecteur (PDG) | {decision: vise \| refuse, motif?} | à identifier | — |
| GET /feb?file= | superviseur achat | file des FEB, section « En validation » | à identifier | visibilité « En validation » : ERP admin, app acheteur (MTT-047) |
| POST /feb/{id}/prise-en-charge, POST /feb/{id}/restitution | superviseur achat | → FEB prise en charge / restituée | à identifier | arbitrage, offres et validation restent sur le web (DEC-038) |
| GET /sites/synthese?date= | superviseur d'opération, GSB, gestionnaire de stock, gestionnaire d'opération, lecteur | par site : stock, statut du stock du matin, **import présent**, **point 18h validé** | à identifier | synthèse à enrichir (MTT-036 : « À valider » contre « Action impossible ») ; champ facultatif `stock_raison_impossible` (ajout du 27/12/2026, voir ci-dessous) ; date du point 18h à aligner sur la fiche du stock du matin (MTT-048) |

Contrats signalés par l'application :

- **Point** (`GET /points/{id}` et listes) : champs facultatifs
  `elements_modif`, `justification_superviseur`, `site_nom`,
  `ecart_optoplate`.
- **Synthèse des sites** : ajouter « import présent » et « point 18h
  validé ».
  Complément du 27/12/2026 (application, commit local `373e5ae`, non
  poussé) : nouveau champ facultatif par site `stock_raison_impossible`,
  valeurs `"point18h_non_valide"`, `"import_absent"`, `null` ou champ
  absent. Même règle que la fiche du stock du matin (point 18h validé, puis
  import EMUCI présent), appliquée à la date du stock indiquée par
  `stock_statut`. Valeur absente ou inconnue : l'application considère
  l'action possible (repli sans erreur). Si l'API n'envoie pas ce champ,
  l'écran Sites affichera « À valider » au lieu de « Action impossible ».
  Point ouvert : la synthèse prend le dernier point 18h envoyé avant la
  date, la fiche du stock du matin toujours la veille (MTT-048).
- **Fiche du stock du matin d'un site** (ajout du 27/12/2026) : champ
  facultatif `commentaire_saisi` — texte brut saisi par le GSB, distinct de
  `commentaire`, qui est composé par l'ERP (`pages/validation_stock_matin.php`
  l. 498 : `$mixte ? implode(' · ', $parts) . " — $commentaire" :
  $commentaire`, `upstream/main` `c26ced4`).
- **Lectures multi-sites** : les profils de supervision lisent plusieurs
  sites ; le contrôle de site du coordinateur ne s'applique pas à eux, le
  contrôle par `can()` si.

### Notifications push (L6, optionnel)

Option : FCM, table des appareils, compte de service Google. En attendant,
l'app interroge les notifications à l'ouverture et au retour au premier plan ;
ses rappels locaux existent déjà.

### Contrats L1 réalisés (complément du 28/12/2026)

Lot L1 réalisé (MTT-059 ; API `01fe705` sur `feature/mobile-api`, non
poussé ; contrat de référence : `api-mobile/v1/openapi.yaml` de ce commit).
Règle de réutilisation : DEC-041 ; choix du lot : DEC-044. Les tableaux
ci-dessus restent l'inventaire initial ; en cas d'écart, ce complément fait
foi. 13 routes :

| Méthode et chemin | Droit | Contrat réel |
|---|---|---|
| GET /notifications?non_lues=0\|1 | connecté | 50 dernières visibles (personnelles + diffusées) ; état de lecture **propre à l'utilisateur** (table `api_notifications_lues`) ; texte brut (balises retirées) |
| POST /notifications/{id}/lue | connecté | marque lue pour l'utilisateur seul (corps vide accepté) ; `notif_mark_read` non utilisé (WEB-011) |
| POST /notifications/tout-lu | connecté | marque lues, pour l'utilisateur seul, ses notifications personnelles et les diffusées de la liste (50 dernières) |
| GET /sites/{id}/bobines | operations.read | bobines en utilisation et non réservées du site |
| GET /sites/{id}/pmma | operations.read | stock PMMA, quantités > 0 |
| GET /sites/{id}/rivets | operations.read | stock de rivets |
| GET /sites/{id}/points?date=\|mois= | operations.read | `date` (un jour) **ou** `mois` (`AAAA-MM`), exclusifs ; sans paramètre : 31 derniers jours ; tri date puis type décroissants ; brouillons visibles du seul coordinateur ; sans films / PMMA / endommagements |
| GET /points/{id} | operations.read | point complet ; brouillon = 404 hors coordinateur ; point d'un autre site = 404 pour un coordinateur |
| GET /sites/{id}/blocage?date= | coordinateur de site seul (autres rôles 403) | voir ci-dessous |
| GET /sites/{id}/corrections | operations.read | corrections de bobines demandées par le GSB, 200 plus récentes (copie de `get_corrections_coord`) |
| GET /sites/{id}/reajustements | garde copiée de `validation_stock_matin.php` | stocks du matin réajustés, 60 plus récents |
| GET /sites/{id}/receptions | receptions.read | réceptions d'équipements et consommables, 200 plus récentes |
| GET /sites/{id}/commandes | commandes.read + règle `cmd_visible` copiée | commandes du site avec lignes, sans prix, 100 plus récentes ; commandes inter-sites fournies par le site non renvoyées (MTT-063) |

Coordinateur limité à son site sur toutes les routes de site.

**Contrat du blocage** (`GET /sites/{id}/blocage`, copie documentée de
`pages/operations/point_journalier.php` l. 102-269, ordre de l'action
`save_point` l. 413-430, `@c26ced4`) : réponse `{blocage: null}` ou
`{blocage: {code, message, date_stock, autres, sauf_sans_production}}`,
premier motif dans l'ordre du web : `point_a_corriger`,
`reception_attendue`, `reajustement_attendu`, `ecart_gsb_non_valide`,
`ecart_gsb_refuse`. `autres` : numéros de commande (réception attendue) ou
objets `{date, ou: point|validation, bobines}` (réajustement) ; sinon vide.
`sauf_sans_production = true` (écart GSB seulement) : le web lève ce
blocage pour une journée déclarée sans production. `date` : aujourd'hui
par défaut. Messages repris du web (adaptation mobile : MTT-066). Pour L2 :
blocage recalculé côté serveur à l'écriture ; l'application ne se débloque
pas si le blocage n'a pas pu être lu (MTT-065). Extraction proposée :
TRV-027 ; dérive : RSK-022.

Point 13 du § 6 tranché le 28/12/2026 : rotation stricte, renouvellement
sérialisé côté application (DEC-043).

## 4. Règles transverses

- **Réponses** : succès = ressource JSON sans enveloppe ; listes `{items, page,
  per_page, total}`, 50 par défaut, 200 max ; erreur
  `{"error":{"code","message"}}`, message en français affichable.
- **Codes HTTP** : 200, 201, 204 ; 400 mal formée, 401 non connecté/jeton
  expiré, 403 rôle/site/mot de passe à changer, 404 ; 409 conflit d'état (déjà
  soumis, déjà livré, clé d'idempotence réutilisée avec un autre contenu), 422
  règle métier ; 413 photo trop lourde, 415 format refusé, 426 version trop
  ancienne, 429 trop de tentatives, 500 (message générique, détail au journal).
- **Dates** : AAAA-MM-JJ ; horodatages ISO 8601 UTC. Abidjan = UTC+0 sans heure
  d'été. Le serveur seul décide de la date du jour et refuse un point daté dans
  le futur.
- **Idempotence** : en-tête `Idempotency-Key` (uuid créé à l'action, conservé
  avec l'envoi en attente) ; réponse gardée 48 h dans `api_idempotence` (clé,
  utilisateur, route, empreinte, code, réponse, date), rejouée à l'identique.
  Protège du double appui et de la reprise réseau, donc de la double déduction
  de stock.
- **Photos** : multipart dans la même requête que l'action (atomique) ;
  compression côté app ~1600 px, < 1 Mo visé ; limite serveur 10 Mo ; stockage
  existant (`upload_document`).
- **Audit** : `audit_log()` pour chaque action modifiante, mention
  « application mobile ».
- **CORS** non requis (app native).
- **Limitation** : verrouillage de compte existant à la connexion ; détection
  de réutilisation au rafraîchissement ; limite par jeton plus tard si besoin.
- **Versions** : en-tête `X-App-Version` ; version minimale imposable (426).
- **Documentation** : `docs/api/openapi-v1.yaml` dans l'ERP fait foi ; exemples
  réutilisés comme données de test de l'app.
- **Tests** : pas de suite automatisée côté ERP ; proposition : scénarios par
  rôle sur Docker local (connexion, lecture, écriture, refus attendus) +
  syntaxe PHP 8.2 + matrice desktop. Côté app : tests des `Http*Repository`
  sur les exemples du contrat. PHPUnit : décision séparée.

## 5. Lots et jalons

Calendrier hypothétique à partir du 5 janvier 2027 : un développeur à temps
plein sur l'API, relecture de chaque PR par le mainteneur sous 2–3 jours
ouvrés.

| Lot | Contenu | Dépend de | Effort | Dates indicatives | Critère de sortie | Passe au réel dans l'app |
|---|---|---|---|---|---|---|
| L0 Socle + auth | contrôleur /api/v1, amorçage sans cookie, format d'erreur, tables api_tokens et api_idempotence, login/refresh/logout/me, squelette OpenAPI, scénarios de test | décisions 1–5 du § 6 | M | 5 → 15 janv. | connexion, rafraîchissement, révocation, 401/403 vérifiés par rôle sur Docker local ; web inchangé | connexion, profil, déconnexion |
| L1 Lecture seule | stock, notifications, liste/détail des points, blocage | L0 | S | 18 → 29 janv. | conforme OpenAPI pour coordinateur, magasinier, livreur ; aucun 403 inattendu | stock, notifications, historique des points, partie de l'accueil |
| L2 Point journalier | extraction enregistrement/validation/soumission ; brouillon ; validation 9h/13h ; soumission 18h ; ordre et sans production selon arbitrage | L1 + décisions 6–7 | L | 1er → 26 févr. | web identique avant/après ; pas de double déduction ; blocages en 422 codés | point du jour, accueil coordinateur |
| L3 Réceptions + photos | liste, détail, réception avec fiche signée, litige, messages | L0 (L2 conseillé) | S–M | 1er → 12 mars | photo archivée et visible sur le web ; 413/415 vérifiés | réceptions |
| L4 Corrections et réajustements | listes et réponses | L2 | M | 15 → 26 mars | parcours GSB → coordinateur → GSB de bout en bout | corrections, réajustements |
| L5 Commandes | listes par rôle, scan, choix des bobines, préparation par ligne, enlèvement avec photos et autorisation, livraison avec photo et observations, réception coordinateur | L0, L3 + MTT-017 à 020 | L | 29 mars → 23 avril | circuit complet vérifié rôle par rôle | magasinier, livreur, scan, réception des commandes |
| L6 Push (option) | FCM, table des appareils | décision | M | 26 avril → 7 mai | notification reçue téléphone verrouillé | alertes en temps réel |

Jalons :

- **J1 fin janvier** — app en mode réel en lecture seule sur Docker local ;
- **J2 fin février** — point du jour réel, pilote avec 1–2 coordinateurs ;
- **J3 fin mars** — périmètre coordinateur complet ;
- **J4 fin avril** — magasinier et livreur.

Chaque mise en production demande un accord explicite.

## 6. Points à décider avec le mainteneur de l'ERP

1. **Routage** — recommandé : contrôleur unique `api/v1/index.php` (URL
   `…/api/v1/index.php/points/12`, base configurable dans l'app), sans toucher
   Dockerfile ni serveur web. Alternative : script de routage + règle Nginx.
   **Caduc — remplacé le 27/12/2026 (DEC-040)** : contrôleur unique
   `api-mobile/v1/index.php` (URL `…/api-mobile/v1/index.php/points/12`),
   dossier neuf du fork, sans toucher Dockerfile ni serveur web ; API
   éteinte tant que `API_MOBILE_ENABLED=1` n'est pas posée.
2. **Session** — recommandé : constante `API_MODE` avant `session.php` (pas de
   session ni cookie, utilisateur désigné par le jeton) ; quelques lignes dans
   un composant partagé.
   **Caduc — remplacé le 27/12/2026 (DEC-040)** : aucun fichier existant
   modifié ; `can()`, `current_user()` et `auth_login()` réutilisés tels
   quels derrière une session en mémoire sans cookie (une ligne d'audit web
   en plus à chaque connexion, accepté). Un mode API dans `session.php`
   reste proposé au mainteneur (TRV-021).
3. **Extraction des règles** — recommandé : une action à la fois ; exceptions
   métier ; la page web garde messages et format.
   *Décidé le 27/12/2026 (DEC-040)* : pour les lots L2 et suivants, PR
   d'extraction vers `includes/` à proposer au mainteneur (ARCH-001).
4. **Authentification** — recommandé : option B + table `api_tokens`.
   *Complément du 27/12/2026 (DEC-040)* : table `api_tokens` autorisée sur Docker
   local seulement, PostgreSQL ; MySQL reporté ; jamais sur Neon.
5. **Idempotence** — recommandé : table `api_idempotence`, purge 48 h.
   *Complément du 27/12/2026 (DEC-040)* : mêmes conditions que la table
   `api_tokens`.
6. **Point rejeté** — l'ERP bloque les autres points du site tant qu'un point
   rejeté n'est pas corrigé et validé ; l'app le considère « fait ».
   Recommandé : garder la règle ERP et aligner l'app (afficher le blocage,
   orienter vers la correction).
7. **Ordre 9h → 13h → 18h et journée sans production bloquant 9h/13h**
   (Q-012) — absents de l'ERP. Recommandé : dans la fonction partagée, donc
   aussi sur le web (change le desktop : accord requis). Repli : API seule, en
   acceptant un écart web/app.
8. **Écarts commandes** — notes_livraison : oui (colonne existante) ;
   « signaler » une bobine : notification au GSB ; PEC : hors V1.
9. **Rôles API V1** — coordinateur de site, magasinier d'entrepôt, livreur,
   admin pour les tests ; les autres reçoivent le profil et l'app les renvoie
   vers le web.
10. **Environnement de recette** — où tester au-delà du Docker local, et qui
    déploie (Q-001).
11. **Révision d'une décision du GSB** (ajout du 27/12/2026) — la
    démonstration restaure le stock et retire la correction quand le GSB
    révise sa décision ; l'ERP ne le fait pas. À trancher pour l'API v1
    (MTT-035).
12. **Synthèse des sites** (ajout du 27/12/2026) — enrichir la synthèse
    (import présent, point 18h validé) pour les profils de supervision
    (MTT-036). Complément du 27/12/2026 : champ facultatif
    `stock_raison_impossible` (§ 3, contrats signalés) ; date du point 18h
    retenue à aligner avec la fiche du stock du matin (MTT-048).
13. **Rafraîchissement rejoué** (ajout du 27/12/2026, question M-1 de la
    relecture de sécurité de l'API L0) — aujourd'hui, un jeton de
    rafraîchissement présenté une seconde fois révoque toute la session
    (détection de réutilisation, § 2). Question ouverte : accorder une
    fenêtre de grâce de 10 à 30 s pour un rafraîchissement rejoué (requêtes
    simultanées, reprise réseau) ; sans elle, l'application devra sérialiser
    ses rafraîchissements (§ 7, `AuthInterceptor`). Suivi : Q-013.

Complément du 27/12/2026 au point 9 : l'application de démonstration couvre
neuf profils (DEC-038) ; le périmètre des rôles de l'API V1 est à revoir en
conséquence (lot des profils supplémentaires à placer dans le § 5).

Risques et parades :

- Régression desktop pendant l'extraction de `save_point` et des actions de
  commandes → une action par PR, matrice desktop rejouée, aucun changement de
  message.
- Permissions : une route sans contrôle du site ouvrirait d'autres sites →
  `can()` + contrôle de site centralisé ; scénario de refus par rôle et par
  route.
- Règles divergentes web/app (points 6 et 7) → une seule fonction et une
  décision écrite.
- Sécurité (jetons, téléversements) → jetons hachés, rotation, verrouillage,
  types/tailles contrôlés, pas de CORS, audit.
- Charge Render/Neon (lecture de jeton par requête, photos en base, appels
  notifications) → index, compression, appels à l'ouverture/premier plan,
  purge ; non mesuré, mesure à faire sur un environnement autorisé.
- Conflits Git → PR petites et fréquentes, rebasées sur `upstream/main`.

## 7. Ce qu'il faut changer côté application

- **L0** : `ApiClient` (postMultipart, delete, X-App-Version, Idempotency-Key,
  413/415/426/429) ; `AuthInterceptor` (rafraîchir sur 401, une seule fois pour
  les requêtes simultanées, rejouer, sinon déconnexion locale) ;
  `HttpAuthRepository` (identifiant d'appareil, password_change_required) ;
  build `DATA_SOURCE=http`. Déverrouillage local : validé par le chef de projet
  le 26/12/2026 (bibliothèque `local_auth`, déverrouillage par le moyen du
  téléphone, proposé et activable, à l'ouverture et après 5 min en
  arrière-plan) ; en cours d'implémentation pour la démo, indépendamment de
  l'API.
- **L1** : `HttpStockRepository`, `HttpNotificationRepository`, lecture de
  `HttpPointRepository`, blocages typés par code ; cache hors ligne (déjà en
  place).
- **L2** : écriture des points avec file d'envois en attente (clé
  d'idempotence par envoi, reprise automatique au retour du réseau) ; blocage
  « point à corriger » ; endommagements par bobine (MTT-021).
- **L3** : multipart de la fiche, photo compressée.
- **L4** : `HttpCorrectionRepository`.
- **L5** : `HttpCommandeRepository` ; préparation par ligne (MTT-020) ; photos
  des bons de sortie et attente d'autorisation (MTT-017) ; observations de
  livraison (MTT-018) ; « signaler » selon décision (MTT-019).
- **Toujours** : le mode simulé reste disponible pour les démos et les tests ;
  ses règles sont alignées sur les décisions du § 6.
