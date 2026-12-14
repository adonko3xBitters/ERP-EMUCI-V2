# Audit mobile et tablette — ERP EMUCI

> Date : 2026-12-14 · Statut : **analyse statique du code** (recherches `grep`,
> lecture des gabarits). Aucun écran n'a encore été mesuré en rendu réel :
> l'environnement Docker local était arrêté. Les chiffres sont à confirmer par
> la mesure prévue en fin de document.
> Audit général du projet : `docs/mobile-tablette/audits/AUDIT_EXISTANT_2026-12.md`.

Rappel du besoin : le cahier des charges tranche que les coordinateurs saisissent
sur téléphone (décision D2, critère CA-9 « parcours complet du point journalier à 375 px »)
et range l'application native hors périmètre (§11). Ce document reprend l'état
des lieux, puis propose une cible.

---

# Partie A — État des lieux

## Verdict

L'application est **conçue pour l'ordinateur et corrigée pour rester utilisable sur
téléphone**. Elle n'a pas été pensée pour le mobile. La base n'est pas vierge : plusieurs
acquis sont sains. Le blocage vient de trois fondations communes (navigation, tableaux,
styles en ligne) et de pages métier monolithiques qui portent chacune leur propre CSS.

## Acquis réutilisables

- `meta viewport` présent ; correctif `min-width:0` sur `.main-wrap` et `.page-content`,
  qui empêche un bloc trop large de faire déborder toute l'application (documenté dans `DESIGN.md`).
- Plancher tactile de 44 px sur `.btn`, `.page-btn`, `.notif-btn`, et sur `.form-control`
  et `.fsel` sous 768 px ; formulaires `cols-2` et `cols-3` sur une colonne sous 900 px.
- Tableaux de bord adaptatifs : `templates/dash_style.php` (20 règles `@media`) et
  `templates/dash_v2_style.php` (8), dont des règles `pointer:coarse`.
- **Un écran pensé pour le mobile existe déjà** : la vue livreur de `pages/commandes.php`
  (cartes `.liv-carte`, photo du BL via `capture="environment"`, scan de QR code à la caméra
  avec `BarcodeDetector`, et jsQR chargé à la demande pour l'iPhone). C'est le modèle à généraliser.
- **1 503 réponses JSON (`json_response`) dans 59 pages** : la logique métier répond déjà
  en AJAX. Une interface mobile web peut la réutiliser sans réécriture.
- **57 modales sur deux classes communes** (`modal-overlay` ×29, `modal` ×28) : un levier
  unique pour les transformer en panneaux mobiles.
- Panneau de notifications adapté au téléphone ; thème sombre ; `prefers-reduced-motion` respecté.

## Points bloquants

### 1. Pas de navigation mobile (bloquant)
Sous 900 px, la barre latérale devient un rail d'icônes de 68 px **toujours affiché**
(`templates/header.php`, bloc `RESPONSIVE`). Il n'y a ni menu hamburger, ni tiroir, ni barre
d'onglets en bas. À 375 px, il reste environ 307 px utiles, et les entrées du menu ne sont plus
que des icônes sans libellé. En tablette portrait (768 px), le même rail apparaît alors
qu'un vrai menu tiendrait.

### 2. Les tableaux restent des tableaux
211 `<table>` dans `pages/`, contre 122 occurrences de `.table-wrap` (défilement horizontal).
Une partie des tableaux n'a donc pas de conteneur de défilement (à vérifier en rendu).
Aucun motif « tableau → cartes » sur petit écran, alors que les écrans clés (stock, bobines,
commandes, inventaires) sont des tableaux de 8 à 12 colonnes.

### 3. Styles en ligne : 5 083 attributs `style="…"` dans `pages/`
Dont `point_journalier.php` 539, `commandes.php` 482, `validation_stock_matin.php` 336,
`operations/bobines.php` 328. Une règle `@media` ne peut pas les surcharger sans `!important` :
il faut d'abord les extraire en classes. C'est le principal facteur de coût.

### 4. Couverture des règles d'adaptation à la taille d'écran
- 45 pages sur 81 (pages incluant `templates/header.php`) n'ont **aucune** règle `@media`.
- `DESIGN.md` recense des débordements résiduels à 375 px : articles, consommables, equipements,
  operations/bobines, inventaire_bobines, rapports, import_emuci, reception_site,
  validation_stock_matin, affectations_it, rapport_journalier, interventions, et `admin/permissions.php` (42 px).
- 331 largeurs fixes (`width` / `min-width` ≥ 100 px) dans `pages/` ; 6 grilles rigides de 5 colonnes ou plus.

### 5. Saisie tactile
- `inputmode` : 3 occurrences ; `type="number"` : 90 ; `type="tel"` : 2.
- `.btn-sm` volontairement à 32 px dans les colonnes d'actions (le commentaire de `header.php` dit
  « à revoir si l'app doit cibler l'usage tactile ») ; environ 165 cibles sous 44 px selon `DESIGN.md`.
- 162 infobulles `title=` : information visible seulement au survol, invisible au doigt.
- Modale du point journalier : champs numériques de 36 à 52 px de large, 9 champs sans nom accessible.

### 6. Pas d'application installable ni de mode hors ligne
Aucun manifeste, aucun service worker, aucune détection `navigator.onLine`, aucun brouillon local
du point journalier. Coupure réseau pendant la saisie = saisie perdue. Polices Google, Phosphor (unpkg)
et Chart.js chargés depuis des CDN : poids notable en 3G/4G. Render en plan free : premier accès
lent après une mise en veille.

### 7. Session courte sur le terrain
Déconnexion après 15 min d'inactivité pour tous les rôles sauf le livreur (8 h)
(`session_delai_inactivite()`, `includes/session.php`). Un coordinateur qui saisit par à-coups
entre deux véhicules sera déconnecté souvent. Le sujet relève d'un arbitrage sécurité / usage.

### 8. Fichiers monolithiques
`commandes.php` (6 023 lignes), `point_journalier.php` (4 658), `validation_stock_matin.php` (2 897) :
HTML, CSS, JS et SQL dans un seul fichier. Toute retouche mobile y est risquée et doit être découpée finement.

## Priorités par profil

| Profil | Appareil | Écrans prioritaires | État |
|---|---|---|---|
| Coordinateur de site | Téléphone, terrain | Point journalier (+ modale), réception site, corrections, accueil, bobines | Modale partiellement adaptée ; réception site déborde |
| Livreur, magasinier | Téléphone, tablette | Commandes (vue livreur, préparation, scan) | Déjà le meilleur élève |
| Superviseur opération | Bureau + tablette | Validation du stock du matin, validation des points | `validation_stock_matin.php` : 0 `@media`, déborde |
| Gestionnaire stock bobines | Bureau, parfois tablette | Bobines, commandes de bobines, stock | Tableaux larges |
| Direction (vue PDG) | Tablette / téléphone, consultation | Vue exécutive, KPI | Tableaux de bord adaptatifs, à vérifier |
| Admin, Achats, IT | Bureau | — | Hors priorité mobile |

---

# Partie B — Propositions

## B1. Points de rupture et densité

| Plage | Cible | Navigation | Densité |
|---|---|---|---|
| < 600 px | Téléphone | Barre du haut + tiroir + barre d'onglets en bas | Confortable (cibles 44 px, une colonne) |
| 600–1023 px | Tablette portrait / petite tablette paysage | Rail 68 px + tiroir en surimpression au toucher | Confortable |
| 1024–1279 px | Tablette paysage / petit portable | Barre latérale complète, repliable | Selon le pointeur |
| ≥ 1280 px | Bureau | Inchangée | Dense (actuelle) |

La densité suit le **type de pointeur** plutôt que la seule largeur : `@media (pointer:coarse)`
active les cibles de 44 px (y compris `.btn-sm`), un interligne plus aéré et des champs plus hauts.
Le bureau garde sa densité. Le motif existe déjà dans `dash_style.php`.

## B2. Navigation : tiroir et barre d'onglets

**Tiroir de navigation (téléphone et tablette portrait)**
- Bouton menu (☰, icône Phosphor `ph-list`) à gauche de la barre du haut.
- Le tiroir glisse depuis la gauche sur un voile sombre. Il contient en haut le sélecteur
  d'**espace** (les groupes de `groupes_config.php` : Opérations, Bobines, Stock…), puis les
  entrées de l'espace **avec leurs libellés**, puis le profil et la déconnexion.
- Fermeture : voile, bouton ✕, touche Échap, balayage vers la gauche ; focus piégé dans le
  tiroir, rendu au bouton menu à la fermeture ; `aria-expanded` sur le bouton.
- Réalisé une seule fois dans `templates/header.php` : il profite aux 81 pages.

**Barre d'onglets en bas (téléphone uniquement, par rôle)**
Quatre à cinq destinations, toujours atteignables au pouce, avec un compteur sur ce qui attend une action :

| Rôle | Onglets |
|---|---|
| Coordinateur de site | Accueil · Point du jour · Réception · Corrections · Plus |
| Livreur / magasinier | Accueil · À préparer · À livrer · Scanner · Plus |
| Superviseur opération | Accueil · Points à valider · Stock matin · Alertes · Plus |
| Direction | Vue exécutive · KPI · Alertes · Plus |

« Plus » ouvre le tiroir. La configuration vit à côté de `groupes_config.php` et respecte
`can()` : un onglet sans droit n'apparaît pas.

**Tablette** : le rail de 68 px reste, mais un toucher sur le rail ouvre le tiroir complet
en surimpression au lieu d'icônes sans libellé.

## B3. Panneaux : remplacer les modales par des tiroirs adaptés à l'écran

| Usage | Téléphone | Tablette | Bureau |
|---|---|---|---|
| Saisie / édition (nouveau point, nouvelle commande…) | Panneau plein écran glissant du bas, en-tête fixe, barre d'actions collée en bas | Tiroir latéral droit (≈ 480 px) | Modale actuelle |
| Détail d'une ligne (bobine, commande, équipement) | Panneau du bas aux 3/4, à tirer jusqu'au plein écran | **Vue maître-détail** : la liste reste à gauche, le détail s'ouvre dans un tiroir droit | Tiroir droit ou modale |
| Filtres d'une liste | Panneau du bas « Filtres » ; puce « Filtres (3) » dans la barre de la liste | Tiroir droit ou barre repliable | Barre actuelle |
| Actions d'une ligne | Menu « ⋯ » ouvrant une feuille d'actions | Menu « ⋯ » | Boutons actuels |
| Confirmation destructive | Feuille d'actions avec bouton rouge en bas | Idem | Modale actuelle |

Levier : les 57 modales reposent sur `modal-overlay` et `modal`. Une règle commune sous 600 px
(ancrage en bas, pleine largeur, coins arrondis en haut, poignée, `max-height:100dvh`,
pied de modale collant) convertit la majorité d'un coup. Les exceptions se traitent page par page.

## B4. Tableaux : un composant « liste adaptable »

- Sous 600 px, chaque ligne devient une **carte** : en tête l'identifiant et le statut
  (pastille + mot), deux ou trois valeurs clés, et le reste dans le détail (tiroir B3).
- Balisage : `data-label` sur chaque cellule, et `data-prio="1|2|3"` pour choisir ce qui reste visible
  sur la carte. Classe opt-in (`.rtable`) : une page migrée à la fois, sans casser les autres.
- Tablette : tableau conservé, colonnes de priorité 3 masquées, première colonne figée.
- Les totaux restent visibles (ligne collante en bas de liste).
- Ordre de migration : listes du coordinateur, puis bobines, commandes, validation du stock du matin, inventaires.

## B5. Formulaires et saisie terrain

- **Point journalier en étapes** sur téléphone : Véhicules → Bobines → Rivets → PMMA → Récapitulatif,
  avec indicateur d'étape, « Suivant » collé en bas et récapitulatif avant soumission.
  Le bureau garde la modale en un écran.
- Claviers adaptés : `inputmode="numeric"` sur les quantités, `inputmode="decimal"` sur les montants,
  `type="tel"` sur les téléphones, `enterkeyhint="next"` pour enchaîner les champs.
- Pas d'incrément (− / +) de 44 px sur les petites quantités (rivets, films endommagés)
  à la place des champs de 36 px.
- **Brouillon local** : sauvegarde automatique dans le navigateur (IndexedDB) à chaque champ,
  restauration à la réouverture, bandeau « Brouillon non envoyé ». Complète le brouillon serveur existant.
- Infobulles `title=` remplacées par une icône ⓘ qui ouvre l'explication au toucher.
- Scan généralisé : le composant caméra et QR de la vue livreur devient partagé
  (réception site, inventaires, PMMA en cartons).
- Photo directe (`capture="environment"`) partout où une pièce est jointe sur le terrain.

## B6. Redesign — sobre et sans refonte de la marque

Le style de référence reste la vue PDG (`PRODUCT.md`) : cartes blanches à filet fin, chiffres larges,
pastilles d'état. Le redesign porte sur la **structure mobile**, pas sur l'identité :
- **Accueil mobile par rôle** : une carte « À faire maintenant » en tête (point à saisir,
  corrections en attente, commandes à réceptionner), puis 2 à 4 indicateurs, puis les raccourcis.
  Cela répond au principe « le tableau de bord est un point de départ ».
- **Échelle typographique mobile** : titres de page 20 px, titres de carte 16 px, corps 15 px
  (au lieu de 13,5 px), libellés 13 px ; plancher de 12 px maintenu.
- **Échelle d'espacements** en variables (`--s-1` à `--s-6`) et **utilitaires CSS**
  (marges, grilles, alignements) pour remplacer progressivement les 5 083 styles en ligne.
  Règle : toute page touchée sort ses styles en ligne, rien n'est réécrit en masse.
- **États vides et erreurs réseau** explicites (principe « l'absence de donnée est une information ») :
  hors connexion, envoi en attente, envoi réussi.
- Barre d'actions principale **collée en bas** sur téléphone (pouce), plutôt qu'en haut de page.
- Conserver : thème sombre, contraste AA, couleur jamais seule porteuse de sens.

## B7. L'application mobile — options comparées

| Critère | 1. Web adaptatif seul | **2. PWA** (application web installable) | 3. PWA empaquetée (TWA Android / Capacitor) | 4. Application native (Flutter, React Native, Kotlin/Swift) |
|---|---|---|---|---|
| Icône sur l'écran d'accueil | Non | **Oui** | Oui | Oui |
| Plein écran sans barre du navigateur | Non | **Oui** | Oui | Oui |
| Brouillons et consultation hors ligne | Limité | **Oui** (service worker + IndexedDB) | Oui | Oui |
| Envoi différé au retour du réseau | Non | **Oui** (file d'envoi ; Background Sync sur Android) | Oui | Oui |
| Notifications push | Non | **Oui** (Android ; iOS 16.4+ si installée) | Oui | Oui |
| Caméra, scan QR, photo | Oui (déjà en place) | Oui | Oui | Oui |
| Distribution | Lien | Lien + « Installer » | Play Store / MDM d'entreprise (App Store plus contraignant) | Stores |
| Réutilise le PHP et les 1 503 actions JSON existantes | Oui | **Oui** | Oui | **Non** : API à jeton, CORS, contrats et versionnage à créer |
| Une seule base de code | Oui | **Oui** | Oui (+ coquille) | Non (deux applications à maintenir) |
| Coût relatif | Faible | **Modéré** | Modéré + publication | **Très élevé** |

**Recommandation : option 2, la PWA**, construite sur le socle adaptatif (B1 à B6).
L'option 3 (TWA Android) s'ajoute seulement si l'entreprise veut distribuer l'application par le
Play Store ou un MDM sur des téléphones fournis : c'est une coquille autour de la même PWA.
L'option 4 n'est pas justifiée aujourd'hui : le navigateur couvre déjà caméra, scan et photo,
l'équipe maintient du PHP, et aucune API indépendante des pages n'existe (`api/` ne compte que 3 fichiers).
C'est aussi la position du cahier des charges (§11).

**Contenu de la PWA**
- `manifest.webmanifest` (nom, icônes 192/512 et masquable, couleurs de marque,
  `display: standalone`, raccourcis par rôle : « Saisir le point du jour », « Scanner »).
- Service worker :
  - coquille de l'application (CSS, JS, polices, icônes) en cache ;
  - pages en **réseau d'abord**, repli « hors connexion » lisible ;
  - **aucune mise en cache des données métier sensibles** au-delà des brouillons de l'utilisateur.
- **File d'envoi hors ligne** pour le point journalier et la réception sur site : l'envoi part au
  retour du réseau, avec un état visible (« 1 envoi en attente ») et **une clé d'idempotence**
  par envoi, pour qu'un double envoi ne déduise jamais deux fois le stock
  (risque déjà rencontré : « double déduction stock », cf. `CLAUDE.md`).
- Notifications push (Web Push, clés VAPID) branchées sur la table `notifications` existante
  (correction demandée, commande à réceptionner, point rejeté).
- Polices et icônes **auto-hébergées** au lieu des CDN (poids, disponibilité hors ligne).
- Prérequis d'hébergement : HTTPS (déjà le cas) ; plan Render sans mise en veille ou VPS,
  sans quoi le premier lancement de l'application installée attend le réveil du serveur.

**À trancher avant la PWA (sécurité / métier)**
- Délai d'inactivité des coordinateurs (15 min aujourd'hui) : garder, allonger comme le livreur,
  ou verrouillage par code court tout en gardant la session.
- Ce qui peut être consulté hors connexion (stock du site ? rien ?).
- Téléphones fournis par l'entreprise (MDM possible) ou personnels.

## B8. Feuille de route proposée

| Lot | Contenu | Pages touchées | Critère de sortie |
|---|---|---|---|
| 0. Mesure | Rendu réel 375 / 768 / 1024 px par rôle, captures, liste des débordements | aucune | Rapport chiffré qui remplace les estimations de la partie A |
| 1. Socle | Points de rupture, densité `pointer:coarse`, tiroir de navigation, barre d'onglets, modales → panneaux, utilitaires CSS | `header.php`, `footer.php` | Navigation complète à 375 px sur les 81 pages, aucune régression bureau |
| 2. Coordinateur | Accueil « À faire », point journalier en étapes, réception site, corrections, listes en cartes | ~5 pages | Critère CA-9 du cahier des charges réussi en rendu réel |
| 3. PWA | Manifeste, service worker, brouillons IndexedDB, file d'envoi idempotente, polices locales | gabarits + point journalier + réception | Installable ; saisie hors ligne envoyée une seule fois au retour du réseau |
| 4. Superviseur et direction (tablette) | Maître-détail, validation du stock du matin, vue PDG et KPI vérifiées | ~4 pages | Parcours complet à 768 et 1024 px |
| 5. Push | Notifications push sur les événements clés | `notifications` + service worker | Notification reçue sur téléphone installé |
| 6. Extension | Bobines, commandes, inventaires, puis le reste au fil des retouches | progressif | Plus aucune page en débordement à 375 px |

Prérequis transverses (cf. audit général) : clarifier la cible de production (Render/Neon ou VPS/MySQL),
car chaque lot serait à reporter sur la branche `vps-mysql` ; poser des tests sur le point journalier
et les commandes avant de les retoucher.

## Prochaines étapes immédiates

1. Lot 0 : mesure en rendu réel (Docker local + comptes de test de `DEV_LOCAL.md` + navigateur),
   aux largeurs 375 / 768 / 1024 px, pour chaque rôle concerné, avec captures.
2. Questions à trancher :
   - Quels appareils ont réellement les coordinateurs (Android d'entrée de gamme ? tablettes fournies ? MDM ?)
   - Le réseau sur les sites est-il fiable ? (Cela décide de la priorité du lot 3.)
   - Distribution par simple lien ou par store / MDM ?
   - Délai d'inactivité sur le terrain.
