# Journal de travail

Entrées datées, de la plus récente à la plus ancienne.

---

## 2026-12-14 — Conservation de l'outil de capture (RSK-010, DEC-017)

### Objectif

Rendre la matrice de non-régression rejouable en conservant hors du
scratchpad le script de capture utilisé pour MTT-003.

### Travaux réalisés

- Décision du chef de projet (DEC-017, 2026-12-14) : script conservé dans le
  dépôt, sous `docs/mobile-tablette/outils/` (`capture.js`, `analyse.js`,
  `README.md`) ; commit local autorisé, sans push.
- Developer : retrait des chemins propres au poste (variables
  d'environnement, défauts relatifs au dépôt) ; ajout d'une garde 0 (refus si
  l'hôte de `BASE_URL` n'est pas `localhost`/`127.0.0.1` ; refus si les
  sorties non versionnées sont dans le dépôt) et d'une option `--a-sec`
  (démarrage à sec, sans navigateur ni écriture). Logique de capture inchangée.
- Écart de comportement voulu : la colonne `commit` du manifeste suit
  désormais `HEAD` (forçable par la variable `COMMIT`).

### Résultats

- QA indépendante : VERDICT PASS (6/6). Preuves : diff avec l'original limité
  à l'en-tête de configuration et à une ligne `mkdirSync` ; gardes 1 et 2,
  parcours, largeurs, nommage et manifeste inchangés ; `analyse.js` produit
  une sortie identique à l'original (diff vide, 380 lignes) ; aucun chemin du
  poste ni mot de passe ; `--a-sec` : rc=0, sans écriture ; garde 0 : refus
  (rc=3) de `example.com`, `localhost.example.com`, `localhost@example.com`,
  `file://`, `[::1]`, et d'un `HORS_DEPOT_DIR`/`TRAVAIL_DIR` dans le dépôt ;
  aucune capture complète relancée ; référence intacte (66 SHA-256
  recontrôlés).
- Écarts LOW acceptés par l'orchestrateur, non corrigés, consignés dans
  MTT-005 (P3) : `analyse.js` sans argument plante sur une trace brute si
  `results.json` est absent de l'emplacement par défaut (cas de la référence
  actuelle) ; `DEPOT_DIR` non contrôlé par la garde 0 ; message git « fatal:
  not a git repository » si `EMUCI_REPO` ne pointe pas vers un dépôt.

### Documentation mise à jour

- `DECISIONS.md` : DEC-017 (Validée).
- `RISQUES.md` : RSK-010 Actif → Maîtrisé.
- `MATRICE_NON_REGRESSION.md` : procédure de rejeu renvoyée à
  `outils/README.md` ; limite « script éphémère » levée (texte barré conservé).
- `BACKLOG.md` : MTT-005 créé ; note « outil réutilisable » dans MTT-002.
- `ETAT_ACTUEL.md`, `HANDOFF.md`, ce journal.

### Git

Fichiers de la session (documentation, `MATRICE_NON_REGRESSION.md`,
`rapports/MTT-003_2026-12-14/`, `outils/`) committés sur `docs/mobile-tablette` :
commit local du 2026-12-14, non poussé (autorisé par DEC-017).

### Suites

1. MTT-002 : mesures à l'écran par rôle en viewport mobile et tablette, à
   partir de `outils/capture.js`.
2. MTT-005 (P3, non bloquant).

---

## 2026-12-14 — MTT-003 : matrice de non-régression desktop

### Objectif

Figer le comportement desktop de référence (1280 et 1440 px) avant toute
modification du code, par rôle, et le faire contrôler par une QA indépendante.

### Travaux réalisés

- Reprise en nouvelle session ; contrôle d'outillage (voir ci-dessous).
- Capture des parcours prioritaires et des pages de menu de 7 rôles sur
  l'application Docker locale (commit `6799951`, code applicatif identique à
  `upstream/main` `954feea`), par un script Node sans dépendance pilotant le
  Chromium en cache par le protocole DevTools.
- Rédaction de `MATRICE_NON_REGRESSION.md` et du manifeste
  `rapports/MTT-003_2026-12-14/MANIFESTE.csv`.
- Arbitrages du chef de projet : DEC-014 (stockage des captures), DEC-015
  (`superadmin` limité à 5 parcours témoins), DEC-016 (vue des corrections du
  coordinateur acceptée vide).
- QA indépendante, puis correction des 5 écarts mineurs relevés dans la matrice.

### Résultats

- 316 captures : 106 versionnées (17,8 Mio), 210 hors dépôt ; 0 erreur PHP ;
  0 débordement horizontal du document ; 10 requêtes POST bloquées par la
  garde ; aucune écriture métier en base.
- QA indépendante : VERDICT PASS, 10/10 critères. Preuves : 316 SHA-256 et
  tailles recalculés conformes au manifeste, liste du manifeste = disque (aucun
  orphelin) ; 88 + 18 chemins de la matrice existants ; diff
  `954feea..6799951` sans fichier applicatif ; logs de l'application depuis
  17:33Z : 0 fatal/warning/notice, seuls POST = 15 `/login.php` ; requête sur
  toutes les colonnes horodatées : seules `audit_log.created_at` (15) et
  `users.last_login` (7), aucune écriture métier ; gardes 1 et 2 vérifiées
  dans le script ; aucun secret dans les fichiers ; 8 captures ouvertes et
  conformes à la matrice.
- Reviewer non lancé (optionnel : aucun code, SQL ni droit modifié).
- Écarts mineurs de la QA corrigés dans la matrice : décompte du manifeste
  (353 lignes de données = 316 captures + 37 `non_execute`) ; intervalle des
  compteurs 17:33Z → 17:55Z (première exécution remplacée terminée à
  17:47:11Z, connexion d'essai à 17:35:59Z, exécution retenue ; 15 LOGIN =
  7 + 7 + 1) ; dépendance de la barre latérale à l'ordre de parcours
  (`accueil.php?set_groupe=…`, navigations absentes du manifeste) ;
  `inventaire_export.php` sans `export=` = simple formulaire ; mentions de
  statut QA mises à jour.

### Constats

- A2 / WEB-005 : cause confirmée par la QA dans `pages/equipements.php` —
  `<select id="eNom_id">` (l. 1193) dans le bloc `if($can_create || $can_update)`
  (l. 1172-1272), script l. 1385 non conditionné → TypeError pour les rôles
  sans création ni modification sur les équipements. Préexistante.
- A3 / WEB-006 : contrôlée par la QA sur `05_reception_site_liste_1440.png`.
- A1 : 403 de `magasinier_entrepot` cohérent avec les droits en base
  (`commandes` `can_read` 1, `pdg_overview` `can_read` 0 ; `articles.php`
  exige `consommables`/`can_read`) — pas une anomalie.
- Constat en marge de la QA, non analysé : `pdg_overview` en `can_read = 0`
  pour `magasinier_entrepot`, mais présent dans son menu et en HTTP 200 →
  WEB-007, À qualifier, non transmis (habilitations : accord du chef de projet
  requis pour toute correction).

### Outillage

- Installation de Playwright refusée par le garde-fou dépendances ; pilotage
  DevTools direct du Chromium en cache fonctionnel (`capture.js`).
- `capture.js` n'existe que dans le scratchpad de session, éphémère : RSK-010,
  emplacement de conservation à décider par le chef de projet.
- Garde-fou Bash du `scribe` vu en action en session réelle (refus d'une
  redirection hors périmètre) ; hook d'écriture vérifié par exécution manuelle
  du script avec des entrées JSON (refus `docs/` et `CLAUDE.md`, autorisation
  `docs/mobile-tablette/`) ; limite connue : le `scribe` ne peut pas supprimer
  de fichier (`rm` refusé).

### Fichiers

- Créés (non suivis) : `MATRICE_NON_REGRESSION.md`,
  `rapports/MTT-003_2026-12-14/` (106 PNG et `MANIFESTE.csv`).
- Modifiés : `DECISIONS.md`, `SUIVI_WEB_DESKTOP.md`, `BACKLOG.md`,
  `RISQUES.md`, `ETAT_ACTUEL.md`, `HANDOFF.md`, `JOURNAL_DE_TRAVAIL.md`.
- Aucun fichier applicatif modifié.

### Git

Rien commité ni poussé pour MTT-003. HEAD `6799951` ; commits locaux non
poussés : `8946b40`, `bb0d83d`, `6799951`.

### Suites

1. Conserver `capture.js` hors du scratchpad (décision du chef de projet).
2. MTT-002 (mesures à l'écran).

---

## 2026-12-14 — Prise en main et mise en place de la documentation

### Objectif

Comprendre l'existant, vérifier les dépôts, obtenir les premiers arbitrages et
mettre en place la documentation permanente du chantier.

### Travaux réalisés

- Audit général de l'existant (`audits/AUDIT_EXISTANT_2026-12.md`).
- Audit mobile et tablette, par analyse statique du code
  (`audits/AUDIT_MOBILE_2026-12.md`).
- Prise en main : lecture du code, de l'historique Git, du cahier des charges v3.0.
- Vérification des dépôts GitHub et de leurs branches (lecture seule).
- Arbitrages du chef de projet : DEC-001 à DEC-009.
- Mise en place de la documentation dans `docs/mobile-tablette/` et déplacement
  des audits dans `audits/`.
- Outillage : agent `scribe` (écriture limitée par hook), synthèse des règles
  dans `.claude/rules/mobile-tablette.md`, section de renvoi en fin de `CLAUDE.md`.

### Constats clés

- Dépôt de référence : `GayeGuy/ERP-EMUCI-V2` (`main`, PostgreSQL) ; ligne MySQL
  active : `RUTHAXELLE/stockapp` `vps-mysql` ; double maintenance.
- Le chef de projet contribue par fork (`origin`) et PR ; aucune PR n'a jamais
  été ouverte sur le dépôt de référence.
- Aucun test automatisé ; pas de protection CSRF applicative.
- `CLAUDE.md` contient plusieurs inexactitudes (TRV-009).
- Cahier des charges v3.0 : Render/Neon = recette ; mobile pour les
  coordinateurs (D2, CA-9) ; application native hors périmètre (§11).

### Fichiers

- Créés : `README.md`, `ETAT_ACTUEL.md`, `HANDOFF.md`, `DECISIONS.md`,
  `QUESTIONS_OUVERTES.md`, `RISQUES.md`, `JOURNAL_DE_TRAVAIL.md`, `BACKLOG.md`,
  `SUIVI_WEB_DESKTOP.md`, `SUIVI_TRANSVERSE.md`, `OPPORTUNITES_MODERNISATION.md`
  (dans `docs/mobile-tablette/`) ; `.claude/rules/mobile-tablette.md`.
- Déplacés et corrigés : `audits/AUDIT_EXISTANT_2026-12.md`,
  `audits/AUDIT_MOBILE_2026-12.md`.
- Modifié : `CLAUDE.md` (ajout d'une section à la fin).

### Tests

Aucun test applicatif. Contrôles de format seulement (encodage, fins de ligne,
identifiants non dupliqués, absence d'adresse e-mail).

### Difficultés

L'audit général affirmait à tort que la branche `vps-mysql` n'existait que sur
`RUTHAXELLE/stockapp` ; `GayeGuy/ERP-EMUCI-V2` la possède aussi (abandonnée).
Erreur corrigée le jour même dans l'audit (encadré « Corrections du 2026-12-14 »).

### Décisions

DEC-001 à DEC-009 validées ; DEC-010 proposée ; DEC-011 à DEC-013 en attente.

### Suites

Phase 1 : MTT-001 (environnement local), MTT-003 (non-régression desktop),
MTT-002 (mesures), MTT-004 (correction de l'audit mobile), TAB-001.

### Complément du 2026-12-14 — mise en route de la phase 1

Faits vérifiés par l'orchestrateur :

1. `docker compose up -d --build` réussi : conteneurs `app` (port 8080) et `db`
   (port 55432) démarrés ; bilan d'`initdb` : 103 tables créées, 0 erreur.
2. `docker/initdb.sh` charge une liste écrite en dur de 53 fichiers SQL
   (dernière modification : 2026-12-09). Sur les 133 fichiers de `sql/`,
   69 migrations PostgreSQL n'y figurent pas (rôles `livreur` et
   `magasinier_entrepot`, commandes, PMMA en cartons, inventaires rivets, PMMA
   et équipements, notifications par mail, verrouillage contre la force brute,
   historique des entrées, coût de revient, traçabilité des endommagements).
   Exclus par conception : fichiers MySQL, scripts `recette_*`,
   `purge_equipements_informatique_20261001.sql`. Sans action, l'environnement
   local n'est pas représentatif de `main` (TRV-013).
3. Les 69 migrations ont été jouées sur la base locale uniquement (DEC-005),
   dans l'ordre de leur création dans Git (`git log --diff-filter=A`),
   69/69 sans erreur : 128 tables, 18 rôles. `docker/initdb.sh` non modifié
   (fichier commun).
4. Piège Git Bash : voir « Difficultés » ci-dessous.
5. Écart de documentation : cahier des charges 114 tables (§8) et 133 (§3) ;
   mesuré 103 puis 128. Non élucidé (TRV-014).
6. Comptes de test créés dans la base locale uniquement, selon `DEV_LOCAL.md`
   (rôles par slug) : `coord`, `superv`, `gsb`, `livreur`, `magasin`, `pdg`,
   `super`, adresses `<nom>.dev@local.test`, mot de passe : voir `DEV_LOCAL.md`.
   Connexion réussie pour les 7 comptes (`success:true`), accueil en HTTP 200.
7. Données locales : 21 sites, 1 421 bobines, 16 points journaliers,
   7 commandes, 23 équipements, 344 lignes de permissions. Volumétrie faible,
   représentativité limitée (RSK-009).
8. Outillage de mesure disponible : Node v26.13.1, npx 11.20.0, navigateurs
   Playwright en cache (chromium-1248) ; script de mesure hors du dépôt, sans
   nouvelle dépendance.
9. Agent `scribe` (DEC-003) : QA indépendant PASS (32/32 cas du hook de
   périmètre, 33/33 cas du contrat, 0 écart de non-régression pour les autres
   agents). Chargement réel en session non exécuté. Constat LOW accepté : la
   preuve d'écriture du contrat est heuristique (toute tentative Edit/Write
   dont le chemin contient `docs/mobile-tablette/` compte, même refusée ou
   échouée) ; la barrière d'écriture `scribe_scope.php` n'est pas concernée.

Résultat : MTT-001 « Réalisé » (sans contrôle par un tiers). Créés : TRV-013,
TRV-014, RSK-009. Prochaine étape : MTT-003 puis MTT-002.

Difficulté : sous Git Bash, `docker compose exec … psql -f /sql/x.sql` voit son
chemin réécrit en `C:/Program Files/Git/sql/x.sql`. Contournement : préfixer
par `MSYS_NO_PATHCONV=1` (ou exporter la variable) et détacher stdin
(`</dev/null`) dans une boucle.

### Complément du 2026-12-14 — arbitrages du chef de projet et commits locaux

Réponses recueillies par questions interactives (DEC-006) :

1. Le collaborateur web est GayeGuy. Q-003 passe à « Partiellement répondue »
   (statut ajouté au fichier) ; restent ouverts l'acceptation de PR depuis le
   fork, la relecture et le report des lots sur la ligne MySQL. Responsable
   pressenti des fiches WEB à transmettre : GayeGuy (pressenti) ; aucune fiche
   passée à « Transmis ».
2. Environnement réel des utilisateurs : inconnu du chef de projet. Q-001 reste
   « Ouverte », à poser à l'équipe ; la phase 1 mesure la ligne PostgreSQL
   (`main` de GayeGuy), suffisante pour l'interface (écrans communs aux deux
   lignes).
3. DEC-010 reste « Proposée » : décision explicite de différer, à trancher en
   phase 3 après les mesures de la phase 1.
4. Enchaînement : le chef de projet ouvre une nouvelle session
   (`claude --agent orchestrator`) avant MTT-003, pour charger l'agent `scribe`
   et éprouver la procédure de reprise (README §reprise) : vérifier `scribe` et
   le refus d'écriture hors de `docs/mobile-tablette/`, `docker compose ps`,
   128 tables, puis MTT-003.

Commits locaux sur `docs/mobile-tablette`, non poussés : `8946b40` (outillage)
et `bb0d83d` (documentation) ; `upstream/main` = `954feea`.
