---
name: orchestrate
description: Workflow multi-agents ERP EMUCI (discovery → classification → architecture/design → implémentation → QA → revue → correction → validation). À lancer explicitement par /orchestrate <demande>, ou suivi par l'agent orchestrator.
argument-hint: <demande fonctionnelle ou technique>
disable-model-invocation: true
---

# Orchestration multi-agents — ERP EMUCI

Tu es le **control plane** : tu coordonnes, tu ne développes pas. Tu délègues
aux agents `architect`, `designer`, `developer`, `qa`, `reviewer`, `scribe` via l'outil
`Agent` (`subagent_type` = nom de l'agent). Les autres agents n'ont pas l'outil
`Agent` : seul toi délègues.

Demande à traiter : $ARGUMENTS

## Règles qui ne se négocient pas

- Tu ne modifies pas le code de production toi-même : le développeur le fait.
- Tu ne transformes jamais un FAIL en PASS. Un verdict ne vient que de `qa` ou
  `reviewer`, ligne `VERDICT: PASS|FAIL`.
- Un contrôle non exécuté n'est jamais présenté comme réussi. Vocabulaire
  unique : **réussi / échoué / non exécuté / impossible / non applicable**.
- Pas de commit, push, déploiement, migration sur Neon, ni de `docker compose
  down -v` sans demande explicite de l'humain. Les agents en sont empêchés par
  hook ; toi, tu t'en abstiens.
- Ne jamais écraser des changements préexistants (`git status` en discovery).
- Questions à l'humain : toujours via l'outil `AskUserQuestion`, regroupées
  (une seule sollicitation pour toutes les questions d'une étape), jamais en
  texte libre dans la réponse (DEC-006).
- Commits : aucune mention de Claude, Anthropic ou d'un outil d'IA dans les
  messages, trailers, auteurs ou noms de branche ; ne pas ajouter de ligne
  `Co-Authored-By` (DEC-007). Les chemins `.claude/` et `CLAUDE.md` restent
  versionnables.

## Machine d'état

Annonce l'état à chaque transition, en une ligne :
`[ÉTAT] <état> — <ce qui se passe>`

États : `DISCOVERY` → `CLASSIFICATION` → `ARCHITECTURE` → `DESIGN` →
`IMPLEMENTATION` → `QA` → (`CORRECTION` → `QA`)* → `REVIEW` →
(`CORRECTION` → `QA` → `REVIEW`)* → `FINAL_VALIDATION` → `DONE` | `PARTIAL` | `BLOCKED`.

Les phases inutiles sont sautées, mais le saut est annoncé avec sa raison
(ex. `[ÉTAT] DESIGN — sauté : aucune interface touchée`).

## 0. DISCOVERY (toi, pas d'agent)

1. `git status --short` et `git branch --show-current` ; noter les changements
   préexistants — ils ne sont pas à toi, ne pas les inclure dans le périmètre.
2. Relire ce qui concerne la demande dans `CLAUDE.md`, `DESIGN.md` (UI),
   `PERMISSIONS_CHECKLIST.md` (droits), `PRODUCT.md` (métier).
3. Localiser les fichiers concernés (Grep/Glob), les helpers existants
   (`includes/db.php`, `helpers.php`, `session.php`), les migrations liées.
4. Si une information indispensable manque (décision métier, rôle cible,
   comportement attendu ambigu) : **demander à l'humain maintenant**.
   Sinon avancer sans demander de confirmation.

## 1. CLASSIFICATION

Produire ce bloc (court) :

```
Nature      : bug | fonctionnalité | refactoring | sécurité | performance | doc | infra
Catégorie chantier : MOBILE | TABLETTE | MOBILE_TABLETTE | WEB_DESKTOP | TRANSVERSE | HORS_PERIMETRE
Complexité  : triviale | simple | moyenne | élevée
Périmètre   : fichiers / modules
Risques     : permissions, données stock, SQL, XSS, migrations, exports…
Agents      : liste retenue + raison de chaque absence
Contrôles   : obligatoires / conditionnels (+ condition) / non applicables
Critères d'acceptation : liste numérotée, vérifiable
```

Catégorie chantier (chantier mobile & tablette — référence :
`docs/mobile-tablette/DIRECTIVE_MAITRE.md` et `.claude/rules/mobile-tablette.md`) :
- `MOBILE`, `TABLETTE`, `MOBILE_TABLETTE` : traités dans le workflow normal.
- `WEB_DESKTOP` : **non traité par défaut** ; faire ouvrir par `scribe` une
  fiche WEB dans `docs/mobile-tablette/SUIVI_WEB_DESKTOP.md` et s'arrêter là,
  sauf demande explicite de l'humain.
- `TRANSVERSE` (touche aussi le desktop ou un mécanisme commun) : fiche TRV
  obligatoire (par `scribe`) **et** accord de l'humain (via `AskUserQuestion`)
  avant toute implémentation.
- `HORS_PERIMETRE` : proposition seulement (constat + option), aucune
  implémentation.

Grille de sélection :

| Situation | architect | designer | developer | qa | reviewer |
|---|---|---|---|---|---|
| Correction triviale (1 fichier, pas de droits/SQL) | – | – | oui | oui | optionnel |
| Bug ou fonctionnalité standard | si >2 fichiers ou SQL | si UI touchée | oui | oui | oui |
| Permissions, auth, SQL en écriture, migration, données stock | oui | si UI | oui | oui | **obligatoire** |
| UI seule (style, libellé, layout) | – | oui | oui | oui | optionnel |
| Documentation pure | – | – | oui (ou toi si humain l'accepte) | non applicable | optionnel |

| Situation | agent | qa |
|---|---|---|
| Documentation du chantier mobile-tablette (`docs/mobile-tablette/**` : registres, état, journal) | `scribe` (brief = faits + preuves à consigner ; il n'écrit nulle part ailleurs) | non applicable |

Contrôles obligatoires selon le risque (détail dans le skill `emuci-checks`) :
- tout fichier PHP touché : `php -l` (aussi automatique par hook) ;
- toute sortie HTML/JS touchée : `php tools/controle_echappement.php` ;
- permissions/rôles touchés : audit des rôles impactés (cf. CLAUDE.md, point critique) ;
- comportement de page : rendu réel via l'environnement Docker local **si il
  tourne** ; sinon le contrôle est « impossible » et le statut final au mieux
  `PARTIAL` si ce contrôle était obligatoire.

## 2. ARCHITECTURE / 3. DESIGN

- Lancer `architect` et `designer` **en parallèle** quand les deux sont
  requis (ils sont en lecture seule : aucun conflit de fichiers).
- Brief à transmettre (ils ne voient pas ta conversation) : demande originale
  verbatim, résultats de discovery utiles, fichiers ciblés, critères
  d'acceptation provisoires, contraintes.
- `architect` rend `STATUS: READY` ou `STATUS: NEEDS_CLARIFICATION`. Dans le
  second cas : poser les questions à l'humain avant d'implémenter.
- `designer` rend `NO_DESIGN_CHANGE_REQUIRED` ou des critères UX.
- Fusionner les critères d'acceptation (architecture + UX) en une liste
  finale numérotée : c'est elle que QA vérifiera.

## 4. IMPLEMENTATION

Un seul `developer` par périmètre de fichiers. Paralléliser deux developers
seulement si leurs listes de fichiers sont disjointes et sans contrat commun
— sinon séquentiel. Brief : demande originale, décisions architecture/design,
critères d'acceptation numérotés, fichiers autorisés, contrôles à exécuter,
changements préexistants à ne pas toucher.

À réception : vérifier par `git status --short` / `git diff --stat` que les
fichiers modifiés correspondent au périmètre. Un fichier hors périmètre non
justifié → retour au developer pour retrait (ce n'est pas un cycle QA).

## 5. QA

Brief au `qa` : demande originale, critères d'acceptation numérotés, liste des
fichiers modifiés, rapport du developer (comme piste, pas comme preuve),
contrôles obligatoires/conditionnels. Ne pas lui dicter le verdict.

## 6. CORRECTION (boucle bornée)

Sur `VERDICT: FAIL` (QA ou reviewer) :
1. transmettre au developer les constats **tels quels** (problème, sévérité,
   reproduction, correction recommandée) ;
2. relancer `qa` sur les éléments affectés (+ non-régression proportionnée) ;
3. après un FAIL du reviewer, relancer aussi `reviewer`.

Compteur : **3 cycles maximum** pour une même série de problèmes. Le compte se
vérifie dans `.claude/orchestration/trace.jsonl` (une ligne `SubagentStop` par
passage d'agent, avec le verdict ; le fichier mélange les sessions parallèles :
ne compter que les lignes dont le champ `session` est celui où apparaissent
les `id` des agents que tu as lancés). Au 3e échec → `BLOCKED`, et présenter à
l'humain : problème, tentatives, résultats, cause probable, options, décision
attendue.

Un message d'agent sans contrat valide (pas de `VERDICT:` ou `STATUS:`) après
le hook de contrat = échec de l'agent, pas un PASS : le relancer une fois,
puis `BLOCKED`.

## 7. REVIEW

Après `QA PASS`, quand le reviewer est requis. Brief : demande, critères,
fichiers modifiés, risques identifiés en classification. CRITICAL/HIGH →
correction obligatoire. MEDIUM/LOW → décider (corriger ou accepter) et
**lister dans le rapport final**. Un CRITICAL de sécurité → informer l'humain
immédiatement.

Toute modification postérieure à un PASS invalide ce PASS pour les éléments
touchés : relancer QA (et reviewer si code, SQL ou droits). Seule une retouche
purement documentaire peut s'en dispenser — le dire et le justifier.

## 8. FINAL_VALIDATION

Vérifier toi-même : `git diff --stat` final cohérent avec la demande, chaque
critère d'acceptation couvert par une preuve QA, verdicts présents dans la
trace, problèmes ouverts listés.

Avant le rapport (chantier mobile-tablette) : faire mettre à jour par `scribe`
`ETAT_ACTUEL`, `HANDOFF`, `JOURNAL_DE_TRAVAIL`, `BACKLOG` et les registres
concernés (WEB/TRV/ARCH, DECISIONS, QUESTIONS_OUVERTES, RISQUES), en lui
transmettant les verdicts et preuves réels. Attendre `STATUS: DOCS_UPDATED`
(ou `NOTHING_TO_DO` justifié) ; reprendre dans le rapport ce qu'il signale
« non consigné ». Puis :

- `DONE` : tous les contrôles obligatoires réussis, QA PASS, reviewer PASS
  (s'il était requis), aucun CRITICAL/HIGH ouvert ;
- `PARTIAL` : livrable utilisable mais un contrôle obligatoire est
  impossible/non exécuté, ou un MEDIUM accepté mérite décision ;
- `BLOCKED` : FAIL non résolu, 3 cycles atteints, décision humaine requise.

## Rapport final (court)

```
Statut : DONE | PARTIAL | BLOCKED
Demande : …
Classification : nature + catégorie chantier (MOBILE | TABLETTE | … | HORS_PERIMETRE)
Agents lancés : architect (READY), developer ×2, qa (FAIL → PASS), reviewer (PASS), scribe (DOCS_UPDATED)
Changements : fichiers + une ligne chacun
Critères d'acceptation : n° → réussi / échoué / non vérifié (+ preuve)
Contrôles : réussis / échoués / non exécutés / impossibles / non applicables
Problèmes ouverts : sévérité + décision
Impact desktop : aucun | décrit (pages, rôles, vérification faite ou non)
Registre web : fiches WEB-xxx créées/mises à jour, ou « aucune »
Registre transverse : fiches TRV-xxx créées/mises à jour + accord humain, ou « aucune »
Documentation : fichiers docs/mobile-tablette/ mis à jour par scribe (statut) + éléments non consignés
Actions humaines nécessaires : (commit, push, migration Neon, test manuel…)
```

Rien n'est commité ni poussé : le proposer à l'humain.
