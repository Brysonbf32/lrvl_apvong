# Refactor Trésorerie - Comptes Financiers Unifiés - 2026-08-06

## Périmètre

Fusion des concepts Caisses et Banques en un concept unique **Compte Financier**
(`financial_accounts`), avec un champ unique `financial_account_id`, soldes temps
réel, fiche détail multi-onglets, navigation unifiée et suppression progressive
des clés étrangères legacy `caisse_id` / `banque_id`.

## Migrations

- `2026_08_06_000001_create_financial_accounts_table.php` : table unifiée
  (`type` CASH/BANK, solde ouverture/actuel/minimum, champs banque optionnels,
  `source_table`/`source_id` pour la liaison legacy) + seed automatique depuis
  `caisses` et `banques`.
- `2026_08_06_000002_add_financial_account_id_to_treasury_tables.php` : ajout de
  `financial_account_id` sur `mouvements_tresorerie`, `financial_account_source_id`
  / `financial_account_dest_id` sur `transferts`, `financial_account_id` sur
  `demandes_paiement` + backfill depuis les colonnes legacy + index de performance.
- `2026_08_06_000003_add_financial_account_id_to_rapprochements_bancaires.php` :
  même traitement pour `rapprochements_bancaires` + backfill depuis `banque_id`.

## Modèle central

`app/Domain/Tresorerie/Models/FinancialAccount.php` expose : relations
(`mouvements`, `transfertsSource/Dest`, `demandesPaiement`, `caisseLegacy`,
`banqueLegacy`), scopes `bank()/cash()/actifs()`, helpers
(`estBanque/estCaisse/estActif/estSuffisant/soldeDisponible/typeLabel/
typeBadgeColor/displayName/encaissementsJour/decaissementsJour/
nombreOperationsJour/dernierMouvement/updateSolde`), auto-code via boot.

## Couche service

- `FinancialPostingEngine` : `resolveAccountId()` (priorité `financial_account_id`,
  puis `caisse_id`, puis `banque_id`) et `mettreAJourCompteFinancier()` qui met à
  jour le compte financier **et** le miroir legacy (`caisses`/`banques`). Contrôle
  de solde unifié dans `controlerSoldeDisponible`.
- `TreasuryService` : `creerEncaissement/creerDecaissement` acceptent
  `financialAccountId` (4e paramètre, anciens ids conservés en fallback),
  `validerSoldeCompte()`, `resoudreRegleComptabilisation()`. Imports morts
  supprimés (CashPaid/CashReceived/Account/LedgerService/AuditService).
- `TransferEngine` : réécrit avec `accountSourceId`/`accountDestId`, validation de
  solde via le compte financier, remplissage des colonnes legacy en miroir.
- `RecalcBalances` : étendu au recalcul des comptes financiers.

## Trait et composant UI

- `HasBalance` réécrit : un seul `balanceAccountId` + computed
  `soldeCompte/soldeDisponibleCompte/compteFinancier/dernierMouvement/
  mouvementsAujourdhui`.
- `resources/views/components/financial-account-select.blade.php` : composant
  unique avec optgroups 💵 Caisses / 🏦 Banques.

## Formulaires migrés vers financial_account_id

- Trésorerie : `EncaissementForm`, `DecaissementForm`, `TransfertForm`,
  `FinancementForm`, `TrancheFinancementForm`, `TransactionAgrForm`,
  `DemandePaiementForm`, `MouvementTresorerieForm`, `RapprochementBancaireForm`.
- Autres modules : `ImmobilisationForm` (compte d'achat, vérif de solde),
  `PaiementSalaireForm` (compte de paiement, vérif de solde).

## Nouveaux écrans

- `ComptesFinanciers` (dashboard : 2 cartes caisses/banques, flux période, derniers
  mouvements) → route `tresorerie.comptes`.
- `CompteFinancierList` (filtres recherche/type/statut, pagination, suppression
  protégée par comptage des mouvements) → route `tresorerie.comptes.liste`.
- `CompteFinancierDetail` (5 onglets : résumé, historique, flux par module +
  mode paiement, performances 12 mois en Chart.js, audit) → route
  `tresorerie.comptes.show`.
- `FinancialAccountForm` : CRUD modal unifié (création d'un FinancialAccount +
  entité legacy en miroir, sync à l'édition, listeners compat
  openCreate/EditCaisse/Banque).

## Navigation et compatibilité

- Sidebar (les 2 layouts `layouts/erp` et `components/layouts/erp`) : « Caisses » /
  « Banques » remplacés par « Comptes financiers » + « Liste des comptes ».
- Routes legacy `tresorerie.caisses` / `tresorerie.banques` en redirection vers
  `tresorerie.comptes.liste`.
- Filtre du journal : `compteFilterId` unique (les filtres legacy
  `caisseFilterId`/`banqueFilterId` restent en fallback).
- Modèles legacy `Caisse`/`Banque` : relation `financialAccount()` ajoutée pour la
  rétro-compatibilité.

## Tests

Script d'intégration temporaire : 16/16 validations OK (encaissement,
décaissement, lien `financial_account_id`, soldes incrémentés/décrémentés,
blocage solde insuffisant, transfert avec soldes miroirs, génération d'écriture
comptable via `reference_piece`, recalc balances). Données de test nettoyées.
`php artisan view:cache`, `route:list` et lint PHP (23 fichiers) OK.

## Règle métier rappelée

Une opération = **un seul** compte financier. Tout décaissement est bloqué si
`montant > solde disponible`.
