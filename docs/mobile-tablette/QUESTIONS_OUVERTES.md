# Questions ouvertes

Statuts : Ouverte, Partiellement répondue, Répondue, Sans objet. Les questions
sont posées au chef de projet par lots, via l'outil de questions interactives
(DEC-006). Une réponse est consignée dans la fiche avec sa date ; l'identifiant
n'est jamais réutilisé.

Note du 2026-12-14 : statut « Partiellement répondue » ajouté, pour une question
dont une partie seulement a reçu une réponse ; les parties restantes sont
listées dans la fiche.

## Synthèse

| ID | Sujet | Destinataire pressenti | Statut | Date |
|---|---|---|---|---|
| Q-001 | Environnement réel des utilisateurs | Chef de projet | Ouverte | 2026-12-14 |
| Q-002 | Ligne de production et avenir de PostgreSQL | Chef de projet / collaborateur web | Ouverte | 2026-12-14 |
| Q-003 | Collaborateur web et circuit de PR | Chef de projet | Partiellement répondue | 2026-12-14 |
| Q-004 | État des secrets exposés | Chef de projet / collaborateur web | Ouverte | 2026-12-14 |
| Q-005 | Double authentification et MDM | Chef de projet | Ouverte | 2026-12-14 |
| Q-006 | Appareils, réseau et utilisateurs terrain | Chef de projet / métier | Ouverte | 2026-12-14 |
| Q-007 | Modules SGI à venir | Chef de projet / direction | Ouverte | 2026-12-14 |
| Q-008 | État des intégrations | Chef de projet / responsables des intégrations | Ouverte | 2026-12-14 |

---

## Q-001 — Environnement réel des utilisateurs

- **Question** : où travaillent réellement les utilisateurs (Render/Neon, VPS
  MySQL, les deux) ? Quelle URL ? Combien de sites sont en service ?
- **Date** : 2026-12-14
- **Destinataire pressenti** : chef de projet
- **Impact sur le chantier** : détermine la ligne sur laquelle livrer en premier,
  la pertinence de TRV-010 (Render free) et les conditions de recette.
- **Statut** : Ouverte
- **Historique** : 2026-12-14 — Posée au chef de projet : environnement réel
  inconnu de lui à ce jour ; reste ouverte, à poser à l'équipe. Sans effet sur
  la phase 1 : elle mesure la ligne PostgreSQL (`main` de GayeGuy), suffisante
  pour l'interface puisque les écrans sont communs aux deux lignes.

## Q-002 — Ligne de production et avenir de PostgreSQL

- **Question** : la branche `vps-mysql` de `RUTHAXELLE/stockapp` est-elle la
  ligne de production ? PostgreSQL est-il appelé à disparaître ?
- **Date** : 2026-12-14
- **Destinataire pressenti** : chef de projet, collaborateur web
- **Impact sur le chantier** : coût de report de chaque lot (TRV-004, RSK-001),
  décision DEC-013, opportunité ARCH-005.
- **Statut** : Ouverte

## Q-003 — Collaborateur web et circuit de PR

- **Question** : le collaborateur web est-il GayeGuy ? Accepte-t-il des PR
  depuis le fork, avec quelle relecture ? Qui reporte nos lots sur la ligne MySQL ?
- **Date** : 2026-12-14
- **Destinataire pressenti** : chef de projet
- **Impact sur le chantier** : faisabilité de la livraison (RSK-004), stratégie
  de branches (DEC-004), coordination des zones de conflit (TRV-011).
- **Réponse partielle (2026-12-14)** : le collaborateur web est **GayeGuy**.
  Restent ouverts : accepte-t-il des PR depuis le fork, avec quelle relecture ?
  Qui reporte nos lots sur la ligne MySQL ?
- **Statut** : Partiellement répondue
- **Historique** : 2026-12-14 — Partiellement répondue par le chef de projet
  (identité du collaborateur web : GayeGuy) ; circuit de PR et report sur la
  ligne MySQL toujours ouverts.

## Q-004 — État des secrets exposés

- **Question** : le mot de passe administrateur par défaut a-t-il été changé ?
  L'ancien secret Railway présent dans l'historique Git a-t-il été révoqué ?
- **Date** : 2026-12-14
- **Destinataire pressenti** : chef de projet, collaborateur web
- **Impact sur le chantier** : condition préalable à l'ouverture terrain
  (TRV-002, RSK-005). Ne jamais recopier ces secrets dans la documentation.
- **Statut** : Ouverte

## Q-005 — Double authentification et MDM

- **Question** : pour quels comptes la double authentification est-elle
  attendue ? Les téléphones sont-ils gérés par un MDM ?
- **Date** : 2026-12-14
- **Destinataire pressenti** : chef de projet
- **Impact sur le chantier** : cadrage de TRV-012, délai d'inactivité (TRV-007),
  choix de technologie mobile (DEC-011).
- **Statut** : Ouverte

## Q-006 — Appareils, réseau et utilisateurs terrain

- **Question** : quels appareils réels sont utilisés ? Quel réseau sur les
  sites ? Téléphones personnels ou fournis ? Combien d'utilisateurs par rôle ?
- **Date** : 2026-12-14
- **Destinataire pressenti** : chef de projet, métier
- **Impact sur le chantier** : largeurs prioritaires de MTT-002, besoin de mode
  hors ligne, poids des pages (TRV-008), choix DEC-011.
- **Statut** : Ouverte

## Q-007 — Modules SGI à venir

- **Question** : quels modules SGI sont prévus, avec quelle échéance, quelle
  équipe et quelles compétences disponibles ?
- **Date** : 2026-12-14
- **Destinataire pressenti** : chef de projet, direction
- **Impact sur le chantier** : DEC-012, ARCH-007, critère « compétences » de DEC-010.
- **Statut** : Ouverte

## Q-008 — État des intégrations

- **Question** : quel est l'état et qui sont les responsables des intégrations
  DIGIMMAT, GLPI et Sage X3 ?
- **Date** : 2026-12-14
- **Destinataire pressenti** : chef de projet, responsables des intégrations
- **Impact sur le chantier** : ARCH-006, contraintes de l'API (ARCH-002).
- **Statut** : Ouverte
