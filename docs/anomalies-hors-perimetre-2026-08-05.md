# Anomalies hors périmètre - 2026-08-05

## Périmètre

Ce document isole les anomalies observées pendant l'exécution de la suite de
tests globale. Elles ne relèvent pas du module Comptabilité et ne doivent pas
être corrigées durant sa phase de certification.

## Anomalies relevées

| Priorité | Module concerné | Anomalie | Motif d'exclusion |
| --- | --- | --- | --- |
| P1 | Trésorerie / infrastructure de migrations | La base SQLite de test tente de modifier `mouvements_tresorerie` avant la création de cette table. | Cette migration et cette table appartiennent au domaine Trésorerie. La corriger modifierait un autre module. |
| P2 | Accueil | Le test Feature de la route `/` attend un statut HTTP 200 alors que l'application redirige. | Le contrôleur et le test d'accueil ne font pas partie du module Comptabilité. |
| P2 | Authentification / tests transverses | Les scénarios Auth et Profile ne démarrent pas après l'échec de migration Trésorerie. | Les tests ne ciblent pas le module Comptabilité et leur échec provient d'une dépendance externe. |

## Règle de traitement

- Ces anomalies sont suivies séparément et ne sont pas intégrées à la note de
  certification Comptabilité.
- Elles ne doivent être traitées que pendant l'audit de leur module propriétaire
  ou lors d'une phase dédiée à l'infrastructure de tests transverses.
- Les tests de certification Comptabilité doivent utiliser une suite isolée,
  limitée à `tests/Unit/Comptabilite` et `tests/Feature/Comptabilite` lorsqu'ils
  seront créés.