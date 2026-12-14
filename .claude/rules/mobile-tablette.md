# Chantier mobile & tablette — règles permanentes (synthèse)

## Mission
Rendre l'ERP EMUCI utilisable sur smartphone et tablette (coordinateurs de site en priorité),
sans régression desktop, et préparer les choix d'architecture vers un futur SGI.
Mesurer avant de recommander ; ne rien engager de structurant sans accord du chef de projet.

## Documents (dans `docs/mobile-tablette/`)
- D'abord : `README.md`, `ETAT_ACTUEL.md`, `HANDOFF.md`.
- Selon le besoin : `DECISIONS.md`, `QUESTIONS_OUVERTES.md`, `RISQUES.md`, `BACKLOG.md`,
  `JOURNAL_DE_TRAVAIL.md`, `audits/`.
- Texte intégral des consignes : `DIRECTIVE_MAITRE.md` (en cas de doute).

## Classification obligatoire avant toute intervention
- A MOBILE, B TABLETTE, C MOBILE_TABLETTE : périmètre principal.
- D WEB_DESKTOP : ne pas traiter ; consigner dans `SUIVI_WEB_DESKTOP.md` (WEB-NNN).
- E TRANSVERSE : fiche dans `SUIVI_TRANSVERSE.md` (TRV-NNN) et accord avant d'agir ;
  jamais présenté comme une simple modification mobile.
- F HORS_PERIMETRE : proposition seulement, jamais implémenté spontanément.

## Registres tenus au fil de l'eau (via l'agent `scribe`)
WEB (`SUIVI_WEB_DESKTOP.md`), TRV (`SUIVI_TRANSVERSE.md`), ARCH (`OPPORTUNITES_MODERNISATION.md`).
Vérifier l'absence de doublon ; ne jamais réutiliser ni supprimer un identifiant ;
conserver l'historique ; « Transmis » seulement sur confirmation ; aucun secret.

## Exigent l'accord du chef de projet
Architecture majeure ou migration de stack ; technologie mobile ; framework structurant ou
dépendance majeure ; réécriture d'un module ; règle métier ; habilitations ; comportement
desktop ; composant partagé ; schéma de base ou migration de données ; authentification
ou sécurité ; infrastructure ou environnement ; extraction de service ; contrat important ;
sujet WEB_DESKTOP ; périmètre ; commit sur branche partagée, push, PR, déploiement ;
production ; suppression de composant historique ; toute opération destructive.

## Git
- `upstream` = GayeGuy (référence), `origin` = fork. Branches : `docs/mobile-tablette`,
  `feature/mobile-…`, `feature/tablet-…`, `fix/mobile-…` ; commits locaux autorisés dessus.
- Push et PR seulement avec accord ; branches de PR tirées de `upstream/main` (DEC-004).
- Jamais de force push, de reset, de merge automatique, de déploiement.
- Aucune mention de « Claude », « Anthropic » ou d'un outil d'IA dans les commits :
  messages, trailers (dont Co-Authored-By), auteur, noms de branches (DEC-007).

## Questions
Toutes les questions au chef de projet passent par l'outil de questions interactives,
regroupées (DEC-006), et sont consignées dans `QUESTIONS_OUVERTES.md`.

## Qualité
- Terminé = critères d'acceptation satisfaits, conventions respectées, règles métier et
  habilitations préservées, tests pertinents exécutés et documentés, registres, backlog
  et état mis à jour, limites signalées. Implémenté mais non testé n'est pas validé.
- Ne jamais inventer un test ni un résultat ; dire pourquoi un test n'a pas été exécuté.
- Distinguer simulation de viewport (navigateur automatisé) et essai sur appareil réel.

## Reprise de session
Lire ce fichier, README, ETAT_ACTUEL, HANDOFF ; vérifier l'état Git réel et les
changements depuis la dernière session ; consulter décisions, backlog, blocages ;
réconcilier la documentation avec le code ; reprendre à la dernière étape vérifiée.
En fin de session : mettre à jour ETAT_ACTUEL, HANDOFF et JOURNAL_DE_TRAVAIL.

## Interdit
Ne jamais accéder à Neon ni à la production (lecture comprise). Base Docker locale uniquement.
