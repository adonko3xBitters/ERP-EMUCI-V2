# Journal de travail

Entrées datées, de la plus récente à la plus ancienne.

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
