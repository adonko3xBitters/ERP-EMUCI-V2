# Chantier mobile & tablette — ERP EMUCI

Point d'entrée de la documentation permanente du chantier. Dernière mise à jour : 2026-12-26.

## Objectif du chantier

Rendre l'ERP EMUCI utilisable sur smartphone et sur tablette pour les rôles
qui travaillent sur le terrain (en priorité les coordinateurs de site, décision
D2 et critère CA-9 du cahier des charges v3.0), sans régression sur l'usage
desktop existant, et préparer les choix d'architecture nécessaires à
l'évolution de l'ERP vers un futur SGI.

Le texte intégral des consignes est dans `DIRECTIVE_MAITRE.md`.

## Périmètre

Chaque sujet est classifié avant toute intervention (directive §6) :

| Catégorie | Traitement |
|---|---|
| A — MOBILE | Périmètre principal |
| B — TABLETTE | Périmètre principal |
| C — MOBILE_TABLETTE | Périmètre principal (cœur du chantier) |
| D — WEB_DESKTOP | Non traité par défaut ; consigné dans le registre WEB (`SUIVI_WEB_DESKTOP.md`) pour le collaborateur web |
| E — TRANSVERSE | Fiche TRV (`SUIVI_TRANSVERSE.md`) et accord du chef de projet avant toute intervention |
| F — HORS_PERIMETRE | Conservé comme proposition seulement, jamais implémenté spontanément |

## Organisation documentaire

Un document n'est créé que lorsque sa phase arrive (DEC-001).

| Fichier | Responsabilité | État |
|---|---|---|
| `README.md` | Point d'entrée, périmètre, conventions, procédure de reprise | Existant |
| `DIRECTIVE_MAITRE.md` | Texte intégral des directives du chef de projet | Existant |
| `ETAT_ACTUEL.md` | Phase en cours, dernière tâche, blocages, références Git | Existant |
| `HANDOFF.md` | Passation d'une session à la suivante | Existant |
| `DECISIONS.md` | Décisions (DEC) et leur statut | Existant |
| `QUESTIONS_OUVERTES.md` | Questions au chef de projet (Q) | Existant |
| `RISQUES.md` | Registre des risques (RSK) | Existant |
| `JOURNAL_DE_TRAVAIL.md` | Journal daté des sessions | Existant |
| `BACKLOG.md` | Tâches MOB, TAB, MTT (références WEB/TRV sans duplication) | Existant |
| `SUIVI_WEB_DESKTOP.md` | Registre WEB (sujets desktop pour le collaborateur web) | Existant |
| `SUIVI_TRANSVERSE.md` | Registre TRV (sujets transverses) | Existant |
| `OPPORTUNITES_MODERNISATION.md` | Registre ARCH (opportunités d'architecture) | Existant |
| `audits/` | Audits de départ (existant général, mobile) | Existant |
| `MATRICE_NON_REGRESSION.md` | Parcours desktop de référence par rôle | Créé en phase 1 |
| `rapports/` | Rapports de mesure et captures | Créé en phase 1 |
| `NOTE_CADRAGE_APP_NATIVE.md` | Note de cadrage de l'application native (MTT-007) | Créé le 2026-12-25 |
| `ROADMAP_API_V1.md` | Feuille de route de l'API `/api/v1` (lots L0 à L6, décisions à arbitrer), partageable avec le mainteneur de l'ERP (TRV-015) | Créé le 2026-12-26 (proposition) |
| `CONTEXTE_ET_CADRAGE.md` | Cadrage fonctionnel | Créé en phase 2 |
| `PARCOURS_UTILISATEURS.md` | Parcours par rôle et par appareil | Créé en phase 2 |
| `ETUDE_COMPARATIVE.md` | Comparaison des scénarios d'architecture A à F | Créé en phase 3 |
| `ARCHITECTURE_CIBLE.md` | Architecture retenue | Créé en phase 3 |
| `adr/` | Décisions d'architecture détaillées | Créé en phase 3 |
| `DESIGN_SYSTEM.md` | Composants et règles UX/UI mobile et tablette | Créé en phases 4-5 |
| `maquettes/` | Maquettes | Créé en phases 4-5 |
| `SPECIFICATIONS_*.md` | Spécifications par lot | Créé en phases 4-5 |
| `PLAN_DE_TESTS.md` | Stratégie et cas de tests | Créé en phases 4-5 |
| `CHANGELOG.md` | Historique des livraisons | Créé à la première livraison |

Synthèse des règles chargée à chaque session : `.claude/rules/mobile-tablette.md`.

## Documents à lire en priorité

1. `ETAT_ACTUEL.md` — où en est le chantier.
2. `HANDOFF.md` — ce qui reste à faire et les précautions.
3. `DECISIONS.md` et `QUESTIONS_OUVERTES.md` — arbitrages pris et attendus.
4. `BACKLOG.md` — tâches de la phase en cours.
5. `DIRECTIVE_MAITRE.md` — en cas de doute sur une règle.

## Conventions

### Identifiants permanents

Un identifiant n'est jamais réutilisé ni supprimé (un élément clos garde son
identifiant et son historique).

| Préfixe | Usage | Fichier |
|---|---|---|
| WEB-NNN | Sujet web desktop | `SUIVI_WEB_DESKTOP.md` |
| TRV-NNN | Sujet transverse | `SUIVI_TRANSVERSE.md` |
| ARCH-NNN | Opportunité de modernisation | `OPPORTUNITES_MODERNISATION.md` |
| MOB-NNN | Tâche smartphone | `BACKLOG.md` |
| TAB-NNN | Tâche tablette | `BACKLOG.md` |
| MTT-NNN | Tâche commune mobile et tablette | `BACKLOG.md` |
| DEC-NNN | Décision | `DECISIONS.md` |
| Q-NNN | Question ouverte | `QUESTIONS_OUVERTES.md` |
| RSK-NNN | Risque | `RISQUES.md` |

### Statuts

Chaque registre a sa liste de statuts autorisés, rappelée en tête du fichier :

- Registre WEB et registre TRV : À qualifier, Identifié, À transmettre,
  Transmis, À arbitrer, Planifié, En cours, À tester, Corrigé, Validé,
  Reporté, Abandonné.
- Registre ARCH : Identifiée, À investiguer, En cours d'étude, À expérimenter,
  À arbitrer, Approuvée, Rejetée, Reportée, Planifiée, En cours
  d'implémentation, Implémentée, Validée.
- Décisions : Proposée, En attente, Validée, Rejetée, Remplacée.
- Backlog : À faire, En cours, À tester, Terminé, Bloqué, Abandonné
  (Hypothèse : liste non fixée par la directive, à confirmer).

### Priorités

- P0 — Critique
- P1 — Haute
- P2 — Moyenne
- P3 — Faible

### Rédaction

Français, UTF-8 sans BOM, fins de ligne LF, dates AAAA-MM-JJ. Tout ce qui n'est
pas vérifié porte « À vérifier » ou « Hypothèse » ; une information manquante
porte « À compléter ». Aucun secret, aucune adresse e-mail, aucune donnée personnelle.

## Procédure de reprise d'une session (directive §25)

1. Lire les instructions permanentes applicables (`CLAUDE.md`, `.claude/rules/mobile-tablette.md`).
2. Consulter ce README.
3. Consulter `ETAT_ACTUEL.md`.
4. Consulter `HANDOFF.md`.
5. Vérifier l'état Git réel (branche courante, remotes, working tree, divergence avec `upstream/main`).
6. Identifier les changements intervenus depuis la dernière session (commits du collaborateur web notamment).
7. Consulter les décisions et le backlog utiles à la tâche.
8. Vérifier les blocages et les arbitrages en attente.
9. Réconcilier la documentation avec l'état réel du code.
10. Reprendre les travaux à partir de la dernière étape vérifiée.

Ne pas recommencer l'audit complet. En fin de session, mettre à jour
`ETAT_ACTUEL.md`, `HANDOFF.md` et `JOURNAL_DE_TRAVAIL.md`.
