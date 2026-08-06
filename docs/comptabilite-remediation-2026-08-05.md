# Remédiation Comptabilité - 2026-08-05

## Périmètre

Cette itération traite uniquement le noyau Comptabilité et ses dépendances
techniques indispensables au passage des écritures automatiques vers le plan
comptable officiel.

## Corrections appliquées

### Référentiel comptable unique

- `plan_comptable` est désormais la référence obligatoire de
  `AccountingService` et de `FinancialPostingEngine`.
- Une règle ou une écriture utilisant un code absent ou inactif du plan officiel
  est refusée. Aucun compte n'est plus créé implicitement à partir de `accounts`.
- La migration `2026_08_05_000001_add_plan_comptable_to_posting_lines.php`
  ajoute `posting_lines.plan_comptable_id`. `posting_lines.account_id` reste
  nullable uniquement pour les écrans historiques qui lisent encore le miroir
  legacy.
- Les écritures officielles, le Grand Livre et la Balance continuent de provenir
  de `ecritures_comptables` et `lignes_ecritures`.

### Journaux et exercices

- La migration `2026_08_05_000002_enhance_journaux_schema.php` ajoute le statut
  des journaux, l'unicité `(entite_id, code)` et l'index de consultation.
- Le seeder crée les journaux requis : ventes, achats, banque, caisse, OD, paie,
  immobilisations, financements, AGR et clôture.
- L'exercice courant semé utilise maintenant le statut `OUVERT`, attendu par les
  services de saisie et de comptabilisation.

### Écritures et audit

- Une pièce justificative est obligatoire à la création et avant toute
  comptabilisation.
- Chaque ligne doit contenir exactement un débit ou un crédit strictement
  positif. Les écritures déséquilibrées sont rejetées à la création et lors de
  la comptabilisation d'un brouillon.
- Les écritures automatiques conservent utilisateur, module source, type et ID
  source, devise, date comptable et référence de pièce.
- La contre-passation référence l'écriture annulée.

### Règles et intégrations nécessaires

- Les règles système ont été alignées sur les comptes du plan SYSCOHADA semé.
- Les lignes automatiques de paie et de cession d'immobilisation ont été mises à
  jour car elles auraient été bloquées par la suppression du référentiel legacy.
  Les montants et événements métier ne sont pas modifiés.

### Interface

- Le formulaire d'écriture distingue clairement la pièce obligatoire et l'état
  Débit/Crédit au moment de la saisie.

## Vérifications réalisées

- `php -l` sur chaque fichier PHP modifié : succès.
- `php artisan migrate --pretend --path=database/migrations/comptabilite/2026_08_05_000001_add_plan_comptable_to_posting_lines.php` : succès.
- `php artisan view:cache` : succès.
- `php artisan test` : 1 test unitaire passe; 25 tests Feature échouent avant le
  module Comptabilité parce que la configuration SQLite tente de modifier
  `mouvements_tresorerie` avant sa création. Le test d'accueil attend aussi un
  statut 200 alors que la route redirige. Ces défauts sont hors périmètre de
  cette itération.

## Déploiement requis

Exécuter les migrations puis recharger les données de référence dans un
environnement contrôlé :

```powershell
php artisan migrate
php artisan db:seed --class=Database\\Seeders\\PlanComptableSeeder
php artisan db:seed --class=Database\\Seeders\\JournalSeeder
php artisan db:seed --class=Database\\Seeders\\PostingRulesSeeder
```

## Points restant à auditer avant certification

- Vérifier les mappings métier détaillés des comptes d'achats, ventes,
  immobilisations et TVA avec le plan validé par l'expert-comptable de l'entité.
- Ajouter une suite de tests comptables isolée, avec les migrations de domaine
  chargées dans la base SQLite de test.
- Auditer les écrans de clôture, TVA, budget et états financiers avec des jeux
  d'écritures de référence approuvés.