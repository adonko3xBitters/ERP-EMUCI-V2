# Système multi-agents — ERP EMUCI

## Utilisation

| Mode | Commande | Quand |
|---|---|---|
| Session orchestrateur | `claude --agent orchestrator` | Session dédiée à une demande non triviale. Garanties maximales (voir plus bas). |
| Dans une session normale | `/orchestrate <demande>` | Lancer le workflow ponctuellement sans changer de session. |
| Rien | session normale | Questions, lectures, retouches triviales : pas de workflow. |

## Composants

| Fichier | Rôle |
|---|---|
| `skills/orchestrate/SKILL.md` | **Source de vérité du workflow** : machine d'état, classification, grille de sélection des agents, briefs, boucle de correction (3 cycles max), critères DONE/PARTIAL/BLOCKED, rapport. |
| `skills/emuci-checks/SKILL.md` | Catalogue des contrôles réellement exécutables (lint, échappement, rendu Docker par rôle, permissions, SQL) + vocabulaire de résultat. Préchargé par developer, qa, reviewer. |
| `agents/orchestrator.md` | Thread principal (`--agent`). Lit le skill orchestrate. Ne peut déléguer qu'aux 6 agents, pas d'Edit/Write. |
| `agents/architect.md` | Analyse + plan, lecture seule. Contrat : `STATUS: READY\|NEEDS_CLARIFICATION`. |
| `agents/designer.md` | UX/UI selon `DESIGN.md`, lecture seule (pas de Bash). Contrat : `NO_DESIGN_CHANGE_REQUIRED` ou critères. |
| `agents/developer.md` | Seul agent qui écrit du code. Contrat : fichiers, commandes, résultats, contrôles non exécutés. |
| `agents/scribe.md` | Documentation du chantier mobile-tablette (DEC-003) : écrit **uniquement** sous `docs/mobile-tablette/` (hook), Bash en lecture seule. Contrat : `STATUS: DOCS_UPDATED\|NOTHING_TO_DO` + fichiers modifiés + identifiants créés/modifiés. |
| `agents/qa.md` | Validation indépendante, lecture seule. Contrat : `VERDICT: PASS\|FAIL`. |
| `agents/reviewer.md` | Revue code + sécurité du diff, lecture seule. Contrat : `VERDICT: PASS\|FAIL`, constats CRITICAL→LOW. |
| `hooks/guard_bash.php` | PreToolUse Bash des agents : refuse git commit/push/reset/checkout…, prod/Neon, `rm -r`, `down -v`, installs ; en mode `readonly`, toute écriture de fichier par le shell et le SQL en écriture. |
| `hooks/require_contract.php` | **PreToolUse `SubagentHandback`** de chaque agent : refuse la remise du rapport à l'orchestrateur si le contrat manque ; QA PASS sans commande exécutée, revue sans `git diff`, scribe `DOCS_UPDATED` sans écriture (ou `NOTHING_TO_DO` avec écriture) refusés. Filet sur Stop pour un agent qui finirait en texte libre. |
| `hooks/scribe_scope.php` | PreToolUse Edit/Write/MultiEdit du scribe : refuse tout `file_path` hors de `<projet>/docs/mobile-tablette/` (normalisation `\`/`/`, casse, `..`, relatif, `/c/…`, UNC et flux NTFS refusés, lien/jonction sortant refusé). |
| `hooks/lib.php` | Lecture du rapport (outil `SubagentHandback`) et du transcript de l'agent, commune aux hooks. |
| `hooks/trace.php` | SubagentStart/Stop (settings.json) : journal `orchestration/trace.jsonl` (agent, verdict/statut). Non versionné. |
| `hooks/php_lint.php` | PostToolUse Edit/Write (toutes sessions) : `php -l` sur tout .php écrit, erreur renvoyée à Claude. |

## Ce qui est garanti techniquement, et ce qui ne l'est pas

| Contrôle | Nature |
|---|---|
| architect, qa, reviewer, designer n'ont pas Edit/Write | **Configuration** (`tools:`) |
| Le scribe n'écrit (Edit/Write/MultiEdit) que sous `docs/mobile-tablette/` | **Hook** `scribe_scope.php` (normalisation lexicale + résolution des liens existants ; fail closed sur chemin absent ou ambigu) |
| Le scribe n'écrit pas par le shell | **Hook** heuristique (`guard_bash.php readonly`, mêmes limites que les agents lecture seule) |
| Le scribe n'invente ni résultat ni décision, ne marque pas « Corrigé/Validé/Transmis » sans preuve, ne renumérote pas, ne supprime pas | **Instruction** (prompt de l'agent) — seule la cohérence `DOCS_UPDATED` ⇔ écriture est vérifiée par hook, et cette preuve d'écriture est **heuristique** : toute tentative Edit/Write/MultiEdit dont le chemin contient `docs/mobile-tablette/` compte, même refusée par `scribe_scope.php` ou échouée (`require_contract.php`, constat LOW accepté le 2026-12-14 ; la barrière d'écriture elle-même n'est pas concernée) |
| Seul l'orchestrateur délègue ; il ne délègue qu'aux 6 agents | **Configuration** — seulement en mode `--agent orchestrator`. Avec `/orchestrate` la session principale garde tous ses outils. |
| Les agents ne peuvent pas commiter/pousser/reset, ni viser la prod ou Neon | **Hook** (heuristique regex : une commande obscurcie peut passer) |
| Agents lecture seule : pas d'écriture par le shell | **Hook** heuristique (une cible en variable `"$X"` est admise, l'écriture via un interpréteur arbitraire n'est pas toute couverte) |
| Contrat de sortie de chaque agent | **Hook** au moment de la remise (`SubagentHandback`) : un rapport non conforme n'atteint pas l'orchestrateur. Limite : `maxTurns` atteint → résultat partiel remis sans contrôle ; l'orchestrateur le traite comme un échec. Dépend du nom d'outil `SubagentHandback` (Claude Code 2.1.346) : à revérifier après mise à jour. |
| QA PASS ⇒ au moins une commande exécutée ; revue ⇒ diff lu | **Hook** (preuve minimale, pas preuve de pertinence) |
| Syntaxe PHP de tout fichier écrit | **Hook** (PHP local 8.4 ≠ prod 8.2 : syntaxe 8.3+ non détectée) |
| Traçabilité des passages d'agents et verdicts | **Hook** (journal local) |
| Pas de faux PASS, indépendance du QA, proportionnalité, 3 cycles max, pas de refactoring opportuniste | **Instruction** — rendue auditable par la trace, pas empêchée |
| Questions à l'humain via `AskUserQuestion` (DEC-006) ; aucune mention d'outil d'IA dans les textes de commit (DEC-007) | **Instruction** (skill orchestrate) |
| Commit, push, migration Neon, décision métier | **Humain** |

## Vérifier que le système fonctionne

```bash
claude -p "Liste les types de sous-agents disponibles"   # architect … reviewer, scribe, orchestrator
tail .claude/orchestration/trace.jsonl                    # après un run : Start/Stop + verdicts
```
Tests des hooks à la main : voir les en-têtes de chaque script (entrée JSON sur stdin).

## Maintenance

- Modifier le workflow : `skills/orchestrate/SKILL.md` uniquement.
- Ajouter un contrôle projet : `skills/emuci-checks/SKILL.md`.
- Ajouter un agent : fichier dans `agents/`, l'ajouter à `Agent(...)` dans `orchestrator.md`, au matcher de `settings.json`, et à `require_contract.php` s'il a un contrat.
- Les agents sont chargés au démarrage d'une session : redémarrer Claude Code après modification.
