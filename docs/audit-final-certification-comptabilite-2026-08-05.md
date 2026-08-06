# Audit final de certification - Module Comptabilité

Date : 2026-08-05

## Périmètre de certification

Ce rapport couvre exclusivement le module Comptabilité. Les modules Trésorerie,
RH, Achats, Ventes, Stocks, Immobilisations, Financements et AGR sont exclus,
sauf lorsqu'une dépendance empêche directement le fonctionnement du noyau
Comptabilité.

Les anomalies de migration SQLite et les tests Feature externes sont consignés
dans le rapport hors périmètre. Ils ne sont ni corrigés ni utilisés pour
dégrader la note du module Comptabilité.

## Décision du commissaire aux comptes

**NON PRÊT POUR PRODUCTION**

Le noyau de saisie comptable est sensiblement renforcé, mais la certification
complète d'un moteur comptable central n'est pas démontrable. Les tests métier
Comptabilité obligatoires n'existent pas encore et les états financiers, la TVA
et le reporting historique n'ont pas encore une couverture SYSCOHADA
suffisante.

## Notes de certification

| Domaine | Note | Justification |
| --- | ---: | --- |
| Technique | 78/100 | Services centralisés, transactions, migrations et contrôles serveur renforcés ; tests d'intégration insuffisants. |
| Comptabilité SYSCOHADA | 74/100 | Plan officiel, journaux, équilibre et clôture renforcés ; états OHADA détaillés, annexes et validation métier restent incomplets. |
| UX/UI | 72/100 | Formulaires et états d'équilibre lisibles ; dashboard comptable et tableaux avancés non certifiés. |
| Performance | 68/100 | Index principaux et eager loading partiels ; aucune mesure reproductible sur données réalistes. |
| Sécurité | 80/100 | Permissions de clôture/réouverture, audit et isolation multi-entité ajoutés ; policies et tests d'autorisation incomplets. |
| Qualité du code | 76/100 | Services cohérents pour l'écriture et la clôture ; coexistence historique de `accounts/general_ledger` à éliminer du reporting. |
| Globale | **75/100** | Insuffisant pour le seuil de certification fixé à 90/100. |

Conformité SYSCOHADA estimée : **74 %**.

## Éléments conformes ou renforcés

- `plan_comptable` est le référentiel obligatoire des nouvelles écritures.
- Les journaux sont actifs/inactifs et uniques par entité.
- Les écritures exigent une pièce justificative, un journal actif, un exercice
  ouvert, un utilisateur, une provenance et l'égalité Débit = Crédit.
- Chaque ligne accepte un seul sens comptable : débit ou crédit strictement
  positif.
- Les brouillons sont contrôlés de nouveau avant comptabilisation.
- La contre-passation porte la référence de l'écriture annulée.
- Les états officiels dans `ComptabiliteService` partent des lignes
  comptabilisées et sont filtrés par l'entité courante.
- La clôture interdit les écritures non finalisées et les totaux déséquilibrés.
- La réouverture requiert une permission distincte et est auditée.
- Un exercice clôturé ou contenant des écritures ne peut pas être supprimé.
- Les formulaires de saisie et de clôture exposent clairement les contrôles
  comptables utiles à l'utilisateur.

## Anomalies restantes

### P0 - Blocage de certification Comptabilité

- Il n'existe pas de tests d'intégration comptables dédiés utilisant les
  migrations de domaine. Les garanties d'équilibre, de multi-entité et de
  clôture ne disposent pas encore de tests de non-régression exploitables.

### P1 - Critique

- `ReportingService`, `DashboardService` et le reporting historique continuent
  de s'appuyer sur `accounts/general_ledger`. Ils ne doivent pas être utilisés
  pour la certification des états officiels tant qu'ils ne consomment pas
  `ecritures_comptables/lignes_ecritures/plan_comptable`.
- Le flux de trésorerie actuel du `ComptabiliteService` fournit un flux net de
  classe 5 mais pas un tableau de flux SYSCOHADA classé par activités
  opérationnelles, d'investissement et de financement.
- Les déclarations TVA sont listées mais leur génération et leur rapprochement
  avec les comptes 445x ne sont pas encore automatisés depuis les écritures.

### P2 - Important

- La balance auxiliaire est limitée aux types de tiers connus et ne couvre pas
  toutes les natures d'auxiliaires attendues pour les fournisseurs et clients.
- Les budgets affichent le réalisé issu des écritures, mais les seuils d'alerte,
  le contrôle d'engagement et les exports de contrôle de gestion restent à
  certifier.
- Les formulaires demandent encore des dates de début/fin d'exercice ; une
  politique métier doit préciser si les exercices non calendaires sont permis.
- Les exports Excel sont actuellement des CSV téléchargés avec une étiquette
  Excel ; aucun export XLSX ni PDF certifié n'a été vérifié.

### P3 - Amélioration

- Centraliser la palette et les composants de tableau Comptabilité pour fournir
  tri, colonnes configurables et actions groupées homogènes.
- Ajouter des métriques instrumentées de temps de réponse et des jeux de
  données représentatifs afin de définir les seuils de performance.

## Corrections réalisées pendant l'audit

- Ajout de `ExerciceComptableService` transactionnel : clôture, réouverture,
  suppression contrôlée, audit et vérification de période ouverte.
- Ajout de la permission `compabilite.exercice.reouvrir`.
- Suppression du changement manuel de statut dans le formulaire d'exercice.
- Restriction multi-entité des journaux, comptes, saisie d'écriture et états
  officiels.
- Protection supplémentaire contre l'utilisation d'un `compte_id` d'une autre
  entité.
- Chargement anticipé des comptes dans les lectures d'états afin d'éviter un
  N+1 dans le Grand Livre, les budgets et la TVA.

## Tests et validations réalisés

| Validation | Résultat |
| --- | --- |
| Syntaxe PHP des fichiers corrigés | Succès |
| Compilation Blade `php artisan view:cache` | Succès |
| Simulation des migrations Comptabilité | Succès |
| Tests unitaires `php artisan test --testsuite=Unit` | 1 test passe |
| Suite complète `php artisan test` | Non retenue pour cette certification : elle exécute des modules hors périmètre |

## Conditions de levée des réserves

1. Créer des tests d'intégration Comptabilité dédiés et les exécuter avec les
  migrations de domaine nécessaires, sans charger les suites externes.
2. Exécuter et archiver les scénarios métiers obligatoires avec une base de
   référence : ventes, achats, encaissement, décaissement, paie,
   immobilisations, AGR, financements, TVA, budgets, clôture, annulation et
   exports.
3. Basculer le reporting et le dashboard financier sur `ComptabiliteService` ou
   un adaptateur officiel équivalent ; retirer la dépendance fonctionnelle aux
   tables legacy pour tout état certifié.
4. Valider avec l'expert-comptable de l'entité les comptes détaillés, les taux
   TVA locaux et les règles de présentation des états SYSCOHADA.
5. Mesurer les états sur un volume représentatif et définir les objectifs de
   temps de réponse, cache et pagination.