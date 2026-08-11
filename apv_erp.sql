-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : mar. 11 août 2026 à 00:21
-- Version du serveur : 10.4.28-MariaDB
-- Version de PHP : 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `apv_erp`
--

-- --------------------------------------------------------

--
-- Structure de la table `accounts`
--

CREATE TABLE `accounts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(20) NOT NULL,
  `label` varchar(200) NOT NULL,
  `account_type_id` bigint(20) UNSIGNED NOT NULL,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `normal_balance` varchar(6) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `is_bank_account` tinyint(1) NOT NULL DEFAULT 0,
  `is_cash_account` tinyint(1) NOT NULL DEFAULT 0,
  `level` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `accounts`
--

INSERT INTO `accounts` (`id`, `code`, `label`, `account_type_id`, `parent_id`, `normal_balance`, `is_active`, `is_bank_account`, `is_cash_account`, `level`, `created_at`, `updated_at`) VALUES
(1, '1', 'Actif', 1, NULL, 'DEBIT', 1, 0, 0, 1, '2026-08-10 13:29:28', '2026-08-10 13:29:28'),
(2, '10', 'Caisse', 1, 1, 'DEBIT', 1, 0, 1, 2, '2026-08-10 13:29:28', '2026-08-10 13:29:28'),
(3, '101', 'Caisse principale', 1, 2, 'DEBIT', 1, 0, 1, 3, '2026-08-10 13:29:29', '2026-08-10 13:29:29'),
(4, '102', 'Caisse projet', 1, 2, 'DEBIT', 1, 0, 1, 3, '2026-08-10 13:29:29', '2026-08-10 13:29:29'),
(5, '11', 'Banques', 1, 1, 'DEBIT', 1, 1, 0, 2, '2026-08-10 13:29:29', '2026-08-10 13:29:29'),
(6, '111', 'Banque principale', 1, 5, 'DEBIT', 1, 1, 0, 3, '2026-08-10 13:29:29', '2026-08-10 13:29:29'),
(7, '112', 'Banque projet', 1, 5, 'DEBIT', 1, 1, 0, 3, '2026-08-10 13:29:29', '2026-08-10 13:29:29'),
(8, '12', 'Créances', 1, 1, 'DEBIT', 1, 0, 0, 2, '2026-08-10 13:29:29', '2026-08-10 13:29:29'),
(9, '121', 'Créances clients', 1, 8, 'DEBIT', 1, 0, 0, 3, '2026-08-10 13:29:29', '2026-08-10 13:29:29'),
(10, '122', 'Créances bailleurs', 1, 8, 'DEBIT', 1, 0, 0, 3, '2026-08-10 13:29:30', '2026-08-10 13:29:30'),
(11, '13', 'Immobilisations', 1, 1, 'DEBIT', 1, 0, 0, 2, '2026-08-10 13:29:30', '2026-08-10 13:29:30'),
(12, '131', 'Immobilisations corporelles', 1, 11, 'DEBIT', 1, 0, 0, 3, '2026-08-10 13:29:30', '2026-08-10 13:29:30'),
(13, '132', 'Amortissements', 1, 11, 'CREDIT', 1, 0, 0, 3, '2026-08-10 13:29:30', '2026-08-10 13:29:30'),
(14, '14', 'Autres actifs', 1, 1, 'DEBIT', 1, 0, 0, 2, '2026-08-10 13:29:30', '2026-08-10 13:29:30'),
(15, '2', 'Passif', 2, NULL, 'CREDIT', 1, 0, 0, 1, '2026-08-10 13:29:30', '2026-08-10 13:29:30'),
(16, '20', 'Dettes fournisseurs', 2, 15, 'CREDIT', 1, 0, 0, 2, '2026-08-10 13:29:30', '2026-08-10 13:29:30'),
(17, '201', 'Fournisseurs', 2, 16, 'CREDIT', 1, 0, 0, 3, '2026-08-10 13:29:31', '2026-08-10 13:29:31'),
(18, '21', 'Dettes sociales', 2, 15, 'CREDIT', 1, 0, 0, 2, '2026-08-10 13:29:31', '2026-08-10 13:29:31'),
(19, '211', 'Salaires à payer', 2, 18, 'CREDIT', 1, 0, 0, 3, '2026-08-10 13:29:31', '2026-08-10 13:29:31'),
(20, '212', 'Charges sociales à payer', 2, 18, 'CREDIT', 1, 0, 0, 3, '2026-08-10 13:29:31', '2026-08-10 13:29:31'),
(21, '22', 'Autres dettes', 2, 15, 'CREDIT', 1, 0, 0, 2, '2026-08-10 13:29:31', '2026-08-10 13:29:31'),
(22, '3', 'Fonds propres', 3, NULL, 'CREDIT', 1, 0, 0, 1, '2026-08-10 13:29:31', '2026-08-10 13:29:31'),
(23, '30', 'Capital / Fonds', 3, 22, 'CREDIT', 1, 0, 0, 2, '2026-08-10 13:29:32', '2026-08-10 13:29:32'),
(24, '31', 'Réserves', 3, 22, 'CREDIT', 1, 0, 0, 2, '2026-08-10 13:29:32', '2026-08-10 13:29:32'),
(25, '32', 'Résultat de l\'exercice', 3, 22, 'CREDIT', 1, 0, 0, 2, '2026-08-10 13:29:32', '2026-08-10 13:29:32'),
(26, '4', 'Produits', 4, NULL, 'CREDIT', 1, 0, 0, 1, '2026-08-10 13:29:32', '2026-08-10 13:29:32'),
(27, '40', 'Subventions', 4, 26, 'CREDIT', 1, 0, 0, 2, '2026-08-10 13:29:32', '2026-08-10 13:29:32'),
(28, '401', 'Subventions bailleurs', 4, 27, 'CREDIT', 1, 0, 0, 3, '2026-08-10 13:29:32', '2026-08-10 13:29:32'),
(29, '402', 'Dons et legs', 4, 27, 'CREDIT', 1, 0, 0, 3, '2026-08-10 13:29:33', '2026-08-10 13:29:33'),
(30, '41', 'Produits AGR', 4, 26, 'CREDIT', 1, 0, 0, 2, '2026-08-10 13:29:33', '2026-08-10 13:29:33'),
(31, '42', 'Autres produits', 4, 26, 'CREDIT', 1, 0, 0, 2, '2026-08-10 13:29:33', '2026-08-10 13:29:33'),
(32, '5', 'Charges', 5, NULL, 'DEBIT', 1, 0, 0, 1, '2026-08-10 13:29:33', '2026-08-10 13:29:33'),
(33, '50', 'Charges de personnel', 5, 32, 'DEBIT', 1, 0, 0, 2, '2026-08-10 13:29:33', '2026-08-10 13:29:33'),
(34, '501', 'Salaires', 5, 33, 'DEBIT', 1, 0, 0, 3, '2026-08-10 13:29:34', '2026-08-10 13:29:34'),
(35, '502', 'Charges sociales', 5, 33, 'DEBIT', 1, 0, 0, 3, '2026-08-10 13:29:34', '2026-08-10 13:29:34'),
(36, '51', 'Charges de fonctionnement', 5, 32, 'DEBIT', 1, 0, 0, 2, '2026-08-10 13:29:34', '2026-08-10 13:29:34'),
(37, '511', 'Fournitures et matériel', 5, 36, 'DEBIT', 1, 0, 0, 3, '2026-08-10 13:29:34', '2026-08-10 13:29:34'),
(38, '512', 'Services extérieurs', 5, 36, 'DEBIT', 1, 0, 0, 3, '2026-08-10 13:29:35', '2026-08-10 13:29:35'),
(39, '513', 'Loyer et charges locatives', 5, 36, 'DEBIT', 1, 0, 0, 3, '2026-08-10 13:29:35', '2026-08-10 13:29:35'),
(40, '52', 'Charges de projet', 5, 32, 'DEBIT', 1, 0, 0, 2, '2026-08-10 13:29:35', '2026-08-10 13:29:35'),
(41, '521', 'Dépenses directes projets', 5, 40, 'DEBIT', 1, 0, 0, 3, '2026-08-10 13:29:35', '2026-08-10 13:29:35'),
(42, '53', 'Dotations aux amortissements', 5, 32, 'DEBIT', 1, 0, 0, 2, '2026-08-10 13:29:35', '2026-08-10 13:29:35'),
(43, '54', 'Charges financières', 5, 32, 'DEBIT', 1, 0, 0, 2, '2026-08-10 13:29:36', '2026-08-10 13:29:36');

-- --------------------------------------------------------

--
-- Structure de la table `account_types`
--

CREATE TABLE `account_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(20) NOT NULL,
  `label` varchar(100) NOT NULL,
  `normal_balance` varchar(6) NOT NULL,
  `is_balance_sheet` tinyint(1) NOT NULL DEFAULT 1,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `account_types`
--

INSERT INTO `account_types` (`id`, `code`, `label`, `normal_balance`, `is_balance_sheet`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'ASSET', 'Assets', 'DEBIT', 1, 1, NULL, NULL),
(2, 'LIABILITY', 'Liabilities', 'CREDIT', 1, 1, NULL, NULL),
(3, 'EQUITY', 'Equity', 'CREDIT', 1, 1, NULL, NULL),
(4, 'INCOME', 'Income', 'CREDIT', 0, 1, NULL, NULL),
(5, 'EXPENSE', 'Expenses', 'DEBIT', 0, 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `activites_agr`
--

CREATE TABLE `activites_agr` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `entite_id` bigint(20) UNSIGNED NOT NULL,
  `nom` varchar(150) NOT NULL,
  `type_agr` varchar(30) NOT NULL,
  `description` text DEFAULT NULL,
  `responsable_id` bigint(20) UNSIGNED DEFAULT NULL,
  `statut` varchar(20) NOT NULL DEFAULT 'ACTIVE',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `alertes`
--

CREATE TABLE `alertes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `type_alerte` varchar(50) DEFAULT NULL,
  `condition_regle` varchar(255) DEFAULT NULL,
  `destinataire_id` bigint(20) UNSIGNED DEFAULT NULL,
  `statut` varchar(20) NOT NULL DEFAULT 'ACTIVE',
  `date_declenchement` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `amortissements`
--

CREATE TABLE `amortissements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `immobilisation_id` bigint(20) UNSIGNED NOT NULL,
  `periode` varchar(7) DEFAULT NULL,
  `annee` int(10) UNSIGNED DEFAULT NULL,
  `mois` tinyint(3) UNSIGNED DEFAULT NULL,
  `exercice_id` bigint(20) UNSIGNED DEFAULT NULL,
  `annuite` decimal(18,2) DEFAULT NULL,
  `amortissement_periode` decimal(18,2) NOT NULL DEFAULT 0.00,
  `amortissement_cumule` decimal(18,2) NOT NULL DEFAULT 0.00,
  `base_amortissable` decimal(18,2) NOT NULL DEFAULT 0.00,
  `duree_mois` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `valeur_nette_comptable` decimal(18,2) DEFAULT NULL,
  `statut` varchar(20) NOT NULL DEFAULT 'CALCULE',
  `date_calcul` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `anomalies`
--

CREATE TABLE `anomalies` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `mission_id` bigint(20) UNSIGNED NOT NULL,
  `controle_id` bigint(20) UNSIGNED DEFAULT NULL,
  `description` text NOT NULL,
  `gravite` varchar(20) DEFAULT NULL,
  `statut` varchar(20) NOT NULL DEFAULT 'OUVERTE',
  `date_detection` date NOT NULL DEFAULT curdate(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `approvals`
--

CREATE TABLE `approvals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `approvable_type` varchar(255) NOT NULL,
  `approvable_id` bigint(20) UNSIGNED NOT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'DRAFT',
  `submitted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `submitted_at` timestamp NULL DEFAULT NULL,
  `validated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `validated_at` timestamp NULL DEFAULT NULL,
  `approved_by` bigint(20) UNSIGNED DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `posted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `posted_at` timestamp NULL DEFAULT NULL,
  `rejection_reason` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `assurances`
--

CREATE TABLE `assurances` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `immobilisation_id` bigint(20) UNSIGNED NOT NULL,
  `compagnie` varchar(150) DEFAULT NULL,
  `numero_police` varchar(100) DEFAULT NULL,
  `date_debut` date DEFAULT NULL,
  `date_fin` date DEFAULT NULL,
  `montant_prime` decimal(18,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `audit_trail`
--

CREATE TABLE `audit_trail` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `table_cible` varchar(100) NOT NULL,
  `enregistrement_id` bigint(20) NOT NULL,
  `action` varchar(20) NOT NULL,
  `valeur_avant` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`valeur_avant`)),
  `valeur_apres` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`valeur_apres`)),
  `adresse_ip` varchar(45) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `avances_prets`
--

CREATE TABLE `avances_prets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employe_id` bigint(20) UNSIGNED NOT NULL,
  `type` varchar(10) NOT NULL DEFAULT 'AVANCE',
  `montant` decimal(18,2) NOT NULL,
  `montant_retenu` decimal(18,2) NOT NULL DEFAULT 0.00,
  `solde_restant` decimal(18,2) NOT NULL,
  `motif` varchar(255) DEFAULT NULL,
  `date_demande` date DEFAULT NULL,
  `date_debut_retenue` date DEFAULT NULL,
  `nb_echeances` smallint(5) UNSIGNED NOT NULL DEFAULT 1,
  `echeance_montant` decimal(18,2) DEFAULT NULL,
  `statut` varchar(20) NOT NULL DEFAULT 'EN_ATTENTE',
  `valide_par` bigint(20) UNSIGNED DEFAULT NULL,
  `date_validation` timestamp NULL DEFAULT NULL,
  `cree_par` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `bailleurs`
--

CREATE TABLE `bailleurs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(30) NOT NULL,
  `nom` varchar(150) NOT NULL,
  `type_bailleur` varchar(50) DEFAULT NULL,
  `pays_siege` varchar(100) DEFAULT NULL,
  `contact_nom` varchar(150) DEFAULT NULL,
  `contact_email` varchar(150) DEFAULT NULL,
  `contact_telephone` varchar(30) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `bailleurs`
--

INSERT INTO `bailleurs` (`id`, `code`, `nom`, `type_bailleur`, `pays_siege`, `contact_nom`, `contact_email`, `contact_telephone`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'BM', 'Banque Mondiale', 'Institution financière internationale', 'États-Unis', 'John Smith', 'jsmith@worldbank.org', '+1 202 473 1000', 1, '2026-08-10 13:30:39', '2026-08-10 13:30:39'),
(2, 'GEF', 'Fonds pour l\'Environnement Mondial', 'Fonds multilatéral', 'États-Unis', 'Jane Doe', 'jdoe@thegef.org', '+1 202 473 0508', 1, '2026-08-10 13:30:39', '2026-08-10 13:30:39'),
(3, 'UE', 'Union Européenne', 'Organisation internationale', 'Belgique', 'Pierre Durand', 'pierre.durand@ec.europa.eu', '+32 2 299 1111', 1, '2026-08-10 13:30:40', '2026-08-10 13:30:40'),
(4, 'ONU', 'Nations Unies', 'Organisation internationale', 'États-Unis', 'Marie Laurent', 'marie.laurent@un.org', '+1 212 963 1234', 1, '2026-08-10 13:30:40', '2026-08-10 13:30:40'),
(5, 'GOUV', 'État Gabonais', 'Gouvernement', 'Gabon', 'Alain Moussavou', 'amoussavou@finance.gouv.ga', '+241 11 76 54 32', 1, '2026-08-10 13:30:40', '2026-08-10 13:30:40');

-- --------------------------------------------------------

--
-- Structure de la table `banques`
--

CREATE TABLE `banques` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(20) NOT NULL,
  `entite_id` bigint(20) UNSIGNED NOT NULL,
  `responsable_id` bigint(20) UNSIGNED DEFAULT NULL,
  `projet_id` bigint(20) UNSIGNED DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `nom_banque` varchar(150) NOT NULL,
  `numero_compte` varchar(50) DEFAULT NULL,
  `iban` varchar(50) DEFAULT NULL,
  `swift` varchar(20) DEFAULT NULL,
  `devise_id` bigint(20) UNSIGNED DEFAULT NULL,
  `solde_actuel` decimal(18,2) NOT NULL DEFAULT 0.00,
  `solde_minimum` decimal(18,2) NOT NULL DEFAULT 0.00,
  `solde_ouverture` decimal(18,2) NOT NULL DEFAULT 0.00,
  `statut` varchar(20) NOT NULL DEFAULT 'ACTIVE',
  `date_ouverture` date DEFAULT NULL,
  `date_cloture` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `banques`
--

INSERT INTO `banques` (`id`, `code`, `entite_id`, `responsable_id`, `projet_id`, `notes`, `nom_banque`, `numero_compte`, `iban`, `swift`, `devise_id`, `solde_actuel`, `solde_minimum`, `solde_ouverture`, `statut`, `date_ouverture`, `date_cloture`, `created_at`, `updated_at`) VALUES
(1, 'BQ-0001', 1, 4, NULL, NULL, 'Banque Internationale pour le Commerce et l\'Industrie du Gabon (BICIG)', 'GA00 20001 00010 0000 0000 123', 'GA00200010001000000000123', 'BICIGAL', 1, 25000.00, 500.00, 25000.00, 'ACTIVE', '2026-08-10', NULL, '2026-08-10 13:30:36', '2026-08-10 13:30:36'),
(2, 'BQ-0002', 1, 2, NULL, NULL, 'Ecobank Gabon', 'GA00 20001 00010 0000 0000 456', 'GA00200010001000000000456', 'ECOGAAL', 1, 18000.00, 500.00, 18000.00, 'ACTIVE', '2026-08-10', NULL, '2026-08-10 13:30:36', '2026-08-10 13:30:36'),
(3, 'BQ-0003', 1, 6, NULL, NULL, 'United Bank for Africa (UBA) Gabon', 'GA00 20001 00010 0000 0000 789', 'GA00200010001000000000789', 'UNAFGA', 1, 42000.00, 1000.00, 42000.00, 'ACTIVE', '2026-08-10', NULL, '2026-08-10 13:30:37', '2026-08-10 13:30:37');

-- --------------------------------------------------------

--
-- Structure de la table `budgets`
--

CREATE TABLE `budgets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `exercice_id` bigint(20) UNSIGNED NOT NULL,
  `compte_id` bigint(20) UNSIGNED NOT NULL,
  `departement_id` bigint(20) UNSIGNED DEFAULT NULL,
  `periode` varchar(20) DEFAULT NULL,
  `montant_prevu` decimal(18,2) NOT NULL,
  `montant_engage` decimal(18,2) NOT NULL DEFAULT 0.00,
  `montant_realise` decimal(18,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `budget_controls`
--

CREATE TABLE `budget_controls` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `financial_posting_id` bigint(20) UNSIGNED NOT NULL,
  `budget_id` bigint(20) UNSIGNED NOT NULL,
  `montant_demande` decimal(18,2) NOT NULL,
  `budget_disponible` decimal(18,2) NOT NULL,
  `is_approved` tinyint(1) NOT NULL DEFAULT 0,
  `statut` varchar(20) NOT NULL DEFAULT 'EN_ATTENTE',
  `valide_par` bigint(20) UNSIGNED DEFAULT NULL,
  `date_controle` timestamp NULL DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `bulletins_paie`
--

CREATE TABLE `bulletins_paie` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employe_id` bigint(20) UNSIGNED NOT NULL,
  `periode` varchar(20) NOT NULL,
  `periode_paie_id` bigint(20) UNSIGNED DEFAULT NULL,
  `salaire_brut` decimal(18,2) DEFAULT NULL,
  `total_gains` decimal(18,2) NOT NULL DEFAULT 0.00,
  `total_deductions` decimal(18,2) NOT NULL DEFAULT 0.00,
  `charges_patronales` decimal(18,2) DEFAULT NULL,
  `repartition_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`repartition_data`)),
  `anomalies` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`anomalies`)),
  `nb_absences` decimal(5,2) DEFAULT NULL,
  `nb_heures_sup` decimal(5,2) DEFAULT NULL,
  `jours_conge_non_paye` decimal(5,2) DEFAULT NULL,
  `retenues_avances` decimal(18,2) DEFAULT NULL,
  `salaire_net` decimal(18,2) DEFAULT NULL,
  `statut` varchar(20) NOT NULL DEFAULT 'BROUILLON',
  `document_id` bigint(20) UNSIGNED DEFAULT NULL,
  `cree_par` bigint(20) UNSIGNED DEFAULT NULL,
  `date_generation` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `caisses`
--

CREATE TABLE `caisses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(20) NOT NULL,
  `entite_id` bigint(20) UNSIGNED NOT NULL,
  `nom` varchar(100) NOT NULL,
  `responsable_id` bigint(20) UNSIGNED DEFAULT NULL,
  `projet_id` bigint(20) UNSIGNED DEFAULT NULL,
  `devise_id` bigint(20) UNSIGNED DEFAULT NULL,
  `solde_actuel` decimal(18,2) NOT NULL DEFAULT 0.00,
  `solde_minimum` decimal(18,2) NOT NULL DEFAULT 0.00,
  `solde_ouverture` decimal(18,2) NOT NULL DEFAULT 0.00,
  `date_ouverture` date DEFAULT NULL,
  `date_cloture` date DEFAULT NULL,
  `statut` varchar(20) NOT NULL DEFAULT 'ACTIVE',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `caisses`
--

INSERT INTO `caisses` (`id`, `code`, `entite_id`, `nom`, `responsable_id`, `projet_id`, `devise_id`, `solde_actuel`, `solde_minimum`, `solde_ouverture`, `date_ouverture`, `date_cloture`, `statut`, `created_at`, `updated_at`) VALUES
(1, 'CAISSE-0001', 1, 'Caisse Principale', 4, NULL, 1, 1500.00, 100.00, 1500.00, '2026-08-10', NULL, 'ACTIVE', '2026-08-10 13:30:35', '2026-08-10 13:30:35'),
(2, 'CAISSE-0002', 1, 'Petite Caisse', 2, NULL, 1, 350.00, 50.00, 350.00, '2026-08-10', NULL, 'ACTIVE', '2026-08-10 13:30:35', '2026-08-10 13:30:35'),
(3, 'CAISSE-0003', 1, 'Caisse AGR', 6, NULL, 1, 200.00, 0.00, 200.00, '2026-08-10', NULL, 'ACTIVE', '2026-08-10 13:30:36', '2026-08-10 13:30:36');

-- --------------------------------------------------------

--
-- Structure de la table `candidats`
--

CREATE TABLE `candidats` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `recrutement_id` bigint(20) UNSIGNED NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `telephone` varchar(30) DEFAULT NULL,
  `cv_document_id` bigint(20) UNSIGNED DEFAULT NULL,
  `statut` varchar(30) NOT NULL DEFAULT 'RECU',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `categories_immobilisations`
--

CREATE TABLE `categories_immobilisations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nom` varchar(100) NOT NULL,
  `duree_amortissement_annees` int(11) DEFAULT NULL,
  `methode_amortissement` varchar(20) NOT NULL DEFAULT 'LINEAIRE',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `categories_immobilisations`
--

INSERT INTO `categories_immobilisations` (`id`, `nom`, `duree_amortissement_annees`, `methode_amortissement`, `created_at`, `updated_at`) VALUES
(1, 'Ordinateur', 4, 'LINEAIRE', '2026-08-10 13:30:50', '2026-08-10 13:30:50'),
(2, 'Imprimante', 5, 'LINEAIRE', '2026-08-10 13:30:51', '2026-08-10 13:30:51'),
(3, 'Véhicule', 5, 'LINEAIRE', '2026-08-10 13:30:51', '2026-08-10 13:30:51'),
(4, 'Groupe électrogène', 10, 'LINEAIRE', '2026-08-10 13:30:52', '2026-08-10 13:30:52'),
(5, 'Mobilier', 10, 'LINEAIRE', '2026-08-10 13:30:52', '2026-08-10 13:30:52'),
(6, 'Matériel médical', 7, 'LINEAIRE', '2026-08-10 13:30:52', '2026-08-10 13:30:52'),
(7, 'Machine', 10, 'LINEAIRE', '2026-08-10 13:30:53', '2026-08-10 13:30:53'),
(8, 'Équipement', 5, 'LINEAIRE', '2026-08-10 13:30:53', '2026-08-10 13:30:53');

-- --------------------------------------------------------

--
-- Structure de la table `cessions`
--

CREATE TABLE `cessions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `immobilisation_id` bigint(20) UNSIGNED NOT NULL,
  `date_cession` date DEFAULT NULL,
  `valeur_cession` decimal(18,2) DEFAULT NULL,
  `motif` varchar(255) DEFAULT NULL,
  `acquereur` varchar(150) DEFAULT NULL,
  `mode_paiement` varchar(20) DEFAULT NULL,
  `statut` varchar(20) NOT NULL DEFAULT 'EN_ATTENTE',
  `commentaire` text DEFAULT NULL,
  `document_id` bigint(20) UNSIGNED DEFAULT NULL,
  `suggestion_automatique` tinyint(1) NOT NULL DEFAULT 0,
  `cree_par` bigint(20) UNSIGNED DEFAULT NULL,
  `valide_par` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `clotures_paie`
--

CREATE TABLE `clotures_paie` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `periode` varchar(20) NOT NULL,
  `statut` varchar(20) NOT NULL DEFAULT 'OUVERTE',
  `cloture_par` bigint(20) UNSIGNED DEFAULT NULL,
  `date_cloture` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `code_sequences`
--

CREATE TABLE `code_sequences` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `entity` varchar(255) NOT NULL COMMENT 'Entité métier : employe, client, facture, encaissement, ...',
  `scope_key` varchar(50) DEFAULT NULL COMMENT 'Clé de portée (ex : entite_id) pour isoler les séquences par entité',
  `prefix` varchar(20) NOT NULL COMMENT 'Préfixe de la référence, ex : EMP, CLI, FAC',
  `description` varchar(255) DEFAULT NULL,
  `separator` varchar(5) NOT NULL DEFAULT '-',
  `format_pattern` varchar(100) DEFAULT NULL COMMENT 'Modèle libre avec jetons : {PREFIX} {YEAR} {MONTH} {SEQ} {SEP}',
  `pad_length` tinyint(3) UNSIGNED NOT NULL DEFAULT 6,
  `year_digits` tinyint(3) UNSIGNED NOT NULL DEFAULT 4 COMMENT '4 = 2026, 2 = 26',
  `include_month` tinyint(1) NOT NULL DEFAULT 0,
  `reset_period` enum('none','yearly','monthly') NOT NULL DEFAULT 'yearly',
  `auto_reset` tinyint(1) NOT NULL DEFAULT 1 COMMENT 'Réinitialisation automatique selon reset_period',
  `current_value` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `start_value` bigint(20) UNSIGNED NOT NULL DEFAULT 1 COMMENT 'Valeur de départ après un reset',
  `last_reset_at` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `code_sequences`
--

INSERT INTO `code_sequences` (`id`, `entity`, `scope_key`, `prefix`, `description`, `separator`, `format_pattern`, `pad_length`, `year_digits`, `include_month`, `reset_period`, `auto_reset`, `current_value`, `start_value`, `last_reset_at`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'encaissement', NULL, 'ENC', 'Référence encaissement (non utilisé : voir posting/TRESORERIE)', '-', NULL, 6, 4, 0, 'yearly', 1, 0, 1, NULL, 0, '2026-08-10 13:30:17', '2026-08-10 13:30:17'),
(2, 'decaissement', NULL, 'DEC', 'Référence décaissement (non utilisé : voir posting/TRESORERIE)', '-', NULL, 6, 4, 0, 'yearly', 1, 0, 1, NULL, 0, '2026-08-10 13:30:18', '2026-08-10 13:30:18'),
(3, 'mouvement_tresorerie', NULL, 'MVT', 'Référence mouvement de trésorerie (non utilisé : voir posting/TRESORERIE)', '-', NULL, 6, 4, 0, 'yearly', 1, 0, 1, NULL, 0, '2026-08-10 13:30:18', '2026-08-10 13:30:18'),
(4, 'transfert', NULL, 'TRF', 'Référence transfert de fonds (non utilisé : voir posting/TRESORERIE)', '-', NULL, 6, 4, 0, 'yearly', 1, 0, 1, NULL, 0, '2026-08-10 13:30:19', '2026-08-10 13:30:19'),
(5, 'demande_paiement', NULL, 'DP', 'Référence demande de paiement', '-', NULL, 6, 4, 0, 'yearly', 1, 0, 1, NULL, 1, '2026-08-10 13:30:19', '2026-08-10 13:30:19'),
(6, 'financement', NULL, 'FIN', 'Référence financement (non utilisé : reference_contrat manuelle)', '-', NULL, 6, 4, 0, 'yearly', 1, 0, 1, NULL, 1, '2026-08-10 13:30:19', '2026-08-10 13:30:19'),
(7, 'tranche_financement', NULL, 'TRH', 'Numéro de tranche de financement (séquence par financement)', '-', 'T{SEQ}', 2, 4, 0, 'none', 1, 0, 1, NULL, 1, '2026-08-10 13:30:19', '2026-08-10 13:30:19'),
(8, 'transaction_agr', NULL, 'AGR', 'Référence transaction AGR', '-', NULL, 6, 4, 0, 'yearly', 1, 0, 1, NULL, 1, '2026-08-10 13:30:19', '2026-08-10 13:30:19'),
(9, 'bailleur', NULL, 'BAI', 'Référence bailleur', '-', NULL, 6, 4, 0, 'none', 1, 0, 1, NULL, 1, '2026-08-10 13:30:20', '2026-08-10 13:30:20'),
(10, 'posting', 'TRESORERIE', 'TRS', 'Numéro de comptabilisation trésorerie', '-', NULL, 6, 4, 0, 'yearly', 1, 0, 1, NULL, 1, '2026-08-10 13:30:21', '2026-08-10 13:30:21'),
(11, 'posting', 'FINANCEMENT', 'FNC', 'Numéro de comptabilisation financement', '-', NULL, 6, 4, 0, 'yearly', 1, 0, 1, NULL, 1, '2026-08-10 13:30:21', '2026-08-10 13:30:21'),
(12, 'posting', 'AGR', 'AGR', 'Numéro de comptabilisation AGR', '-', NULL, 6, 4, 0, 'yearly', 1, 0, 1, NULL, 1, '2026-08-10 13:30:21', '2026-08-10 13:30:21'),
(13, 'posting', 'PAIE', 'PAI', 'Numéro de comptabilisation paie', '-', NULL, 6, 4, 0, 'yearly', 1, 0, 1, NULL, 1, '2026-08-10 13:30:21', '2026-08-10 13:30:21'),
(14, 'posting', 'IMMOBILISATION', 'IMM', 'Numéro de comptabilisation immobilisation', '-', NULL, 6, 4, 0, 'yearly', 1, 0, 1, NULL, 1, '2026-08-10 13:30:22', '2026-08-10 13:30:22'),
(15, 'posting', 'ACHAT', 'ACH', 'Numéro de comptabilisation achat', '-', NULL, 6, 4, 0, 'yearly', 1, 0, 1, NULL, 1, '2026-08-10 13:30:23', '2026-08-10 13:30:23'),
(16, 'posting', 'BUDGET', 'BDG', 'Numéro de comptabilisation budget', '-', NULL, 6, 4, 0, 'yearly', 1, 0, 1, NULL, 1, '2026-08-10 13:30:23', '2026-08-10 13:30:23'),
(17, 'posting', 'GENERAL', 'FIN', 'Numéro de comptabilisation général', '-', NULL, 6, 4, 0, 'yearly', 1, 0, 1, NULL, 1, '2026-08-10 13:30:23', '2026-08-10 13:30:23'),
(18, 'employe', NULL, 'EMP', 'Matricule employé', '-', NULL, 6, 4, 0, 'yearly', 1, 0, 1, NULL, 1, '2026-08-10 13:30:23', '2026-08-10 13:30:23'),
(19, 'utilisateur', NULL, 'USR', 'Matricule utilisateur', '-', NULL, 6, 4, 0, 'none', 1, 0, 1, NULL, 1, '2026-08-10 13:30:24', '2026-08-10 13:30:24'),
(20, 'recrutement', NULL, 'REC', 'Référence recrutement', '-', NULL, 6, 4, 0, 'yearly', 1, 0, 1, NULL, 1, '2026-08-10 13:30:24', '2026-08-10 13:30:24'),
(21, 'formation', NULL, 'FOR', 'Référence formation', '-', NULL, 6, 4, 0, 'yearly', 1, 0, 1, NULL, 1, '2026-08-10 13:30:24', '2026-08-10 13:30:24'),
(22, 'evaluation', NULL, 'EVA', 'Référence évaluation', '-', NULL, 6, 4, 0, 'yearly', 1, 0, 1, NULL, 1, '2026-08-10 13:30:25', '2026-08-10 13:30:25'),
(23, 'conge', NULL, 'CON', 'Référence congé', '-', NULL, 6, 4, 0, 'yearly', 1, 0, 1, NULL, 1, '2026-08-10 13:30:25', '2026-08-10 13:30:25'),
(24, 'presence', NULL, 'PRE', 'Référence présence', '-', NULL, 6, 4, 0, 'monthly', 1, 0, 1, NULL, 1, '2026-08-10 13:30:25', '2026-08-10 13:30:25'),
(25, 'paiement_salaire', NULL, 'PST', 'Référence paiement de salaire', '-', NULL, 6, 4, 0, 'monthly', 1, 0, 1, NULL, 1, '2026-08-10 13:30:25', '2026-08-10 13:30:25'),
(26, 'bulletin_paie', NULL, 'BUL', 'Référence bulletin de paie', '-', NULL, 6, 4, 0, 'monthly', 1, 0, 1, NULL, 1, '2026-08-10 13:30:25', '2026-08-10 13:30:25'),
(27, 'cloture_paie', NULL, 'CLP', 'Référence clôture de paie', '-', NULL, 6, 4, 0, 'yearly', 1, 0, 1, NULL, 1, '2026-08-10 13:30:26', '2026-08-10 13:30:26'),
(28, 'ecriture_comptable', NULL, 'ECR', 'Numéro d\'écriture comptable (séquence par exercice:journal)', '-', NULL, 6, 4, 0, 'none', 1, 0, 1, NULL, 1, '2026-08-10 13:30:26', '2026-08-10 13:30:26'),
(29, 'journal', NULL, 'JRN', 'Code du journal comptable', '-', NULL, 6, 4, 0, 'yearly', 1, 0, 1, NULL, 1, '2026-08-10 13:30:26', '2026-08-10 13:30:26'),
(30, 'plan_compte', NULL, 'CPT', 'Code de compte OHADA (généré selon la classe)', '-', NULL, 4, 4, 0, 'none', 1, 0, 1, NULL, 1, '2026-08-10 13:30:26', '2026-08-10 13:30:26'),
(31, 'budget', NULL, 'BUD', 'Référence budgétaire', '-', NULL, 6, 4, 0, 'yearly', 1, 0, 1, NULL, 1, '2026-08-10 13:30:26', '2026-08-10 13:30:26'),
(32, 'declaration_tva', NULL, 'TVA', 'Référence déclaration TVA', '-', NULL, 6, 4, 0, 'yearly', 1, 0, 1, NULL, 1, '2026-08-10 13:30:27', '2026-08-10 13:30:27'),
(33, 'exercice_comptable', NULL, 'EXE', 'Référence exercice comptable', '-', NULL, 6, 4, 0, 'none', 1, 0, 1, NULL, 1, '2026-08-10 13:30:27', '2026-08-10 13:30:27'),
(34, 'immobilisation', NULL, 'IMM', 'Code patrimonial (code_qr) de l\'immobilisation', '-', NULL, 6, 4, 0, 'yearly', 1, 0, 1, NULL, 1, '2026-08-10 13:30:27', '2026-08-10 13:30:27'),
(35, 'categorie_immobilisation', NULL, 'CAT', 'Code catégorie d\'immobilisation', '-', NULL, 4, 4, 0, 'none', 1, 0, 1, NULL, 1, '2026-08-10 13:30:28', '2026-08-10 13:30:28'),
(36, 'rubrique_paie', NULL, 'RUB', 'Code rubrique de paie', '-', NULL, 4, 4, 0, 'none', 1, 0, 1, NULL, 1, '2026-08-10 13:30:28', '2026-08-10 13:30:28'),
(37, 'entite', NULL, 'ENT', 'Code entité', '-', NULL, 4, 4, 0, 'none', 1, 0, 1, NULL, 1, '2026-08-10 13:30:28', '2026-08-10 13:30:28');

-- --------------------------------------------------------

--
-- Structure de la table `conges`
--

CREATE TABLE `conges` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employe_id` bigint(20) UNSIGNED NOT NULL,
  `type_conge_id` bigint(20) UNSIGNED NOT NULL,
  `date_debut` date NOT NULL,
  `date_fin` date NOT NULL,
  `nb_jours` decimal(6,2) DEFAULT NULL,
  `statut` varchar(20) NOT NULL DEFAULT 'EN_ATTENTE',
  `valide_par` bigint(20) UNSIGNED DEFAULT NULL,
  `date_validation` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `consolidations`
--

CREATE TABLE `consolidations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `exercice_annee` int(11) NOT NULL,
  `entite_id` bigint(20) UNSIGNED NOT NULL,
  `compte_id` bigint(20) UNSIGNED NOT NULL,
  `montant_consolide` decimal(18,2) DEFAULT NULL,
  `date_generation` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `contrats`
--

CREATE TABLE `contrats` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employe_id` bigint(20) UNSIGNED NOT NULL,
  `type_contrat` varchar(30) NOT NULL,
  `date_debut` date NOT NULL,
  `date_fin` date DEFAULT NULL,
  `salaire` decimal(18,2) DEFAULT NULL,
  `temps_travail` decimal(5,2) DEFAULT NULL,
  `statut` varchar(20) NOT NULL DEFAULT 'ACTIF',
  `document_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `controles`
--

CREATE TABLE `controles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `mission_id` bigint(20) UNSIGNED NOT NULL,
  `description` text DEFAULT NULL,
  `date_controle` date DEFAULT NULL,
  `resultat` varchar(20) DEFAULT NULL,
  `controleur_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `dashboards`
--

CREATE TABLE `dashboards` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nom` varchar(150) DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `configuration` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`configuration`)),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `declarations_tva`
--

CREATE TABLE `declarations_tva` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `entite_id` bigint(20) UNSIGNED NOT NULL,
  `periode` varchar(20) NOT NULL,
  `montant_collectee` decimal(18,2) NOT NULL DEFAULT 0.00,
  `montant_deductible` decimal(18,2) NOT NULL DEFAULT 0.00,
  `montant_du` decimal(18,2) NOT NULL DEFAULT 0.00,
  `statut` varchar(20) NOT NULL DEFAULT 'BROUILLON',
  `date_declaration` date DEFAULT NULL,
  `valide_par` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `deductions`
--

CREATE TABLE `deductions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employe_id` bigint(20) UNSIGNED NOT NULL,
  `type_deduction` varchar(100) DEFAULT NULL,
  `montant` decimal(18,2) DEFAULT NULL,
  `periode` varchar(20) DEFAULT NULL,
  `motif` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `demandes_paiement`
--

CREATE TABLE `demandes_paiement` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `financial_account_id` bigint(20) UNSIGNED DEFAULT NULL,
  `reference` varchar(50) NOT NULL,
  `intitule` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `montant` decimal(18,2) NOT NULL,
  `date_demande` date NOT NULL,
  `date_souhaitee` date DEFAULT NULL,
  `type_paiement` varchar(30) NOT NULL,
  `beneficiaire` varchar(255) DEFAULT NULL,
  `caisse_id` bigint(20) UNSIGNED DEFAULT NULL,
  `banque_id` bigint(20) UNSIGNED DEFAULT NULL,
  `fournisseur_id` bigint(20) UNSIGNED DEFAULT NULL,
  `employe_id` bigint(20) UNSIGNED DEFAULT NULL,
  `projet_id` bigint(20) UNSIGNED DEFAULT NULL,
  `compte_comptable_id` bigint(20) UNSIGNED DEFAULT NULL,
  `statut` varchar(30) NOT NULL DEFAULT 'BROUILLON',
  `mouvement_id` bigint(20) UNSIGNED DEFAULT NULL,
  `date_soumission` timestamp NULL DEFAULT NULL,
  `soumis_par` bigint(20) UNSIGNED DEFAULT NULL,
  `valide_responsable_par` bigint(20) UNSIGNED DEFAULT NULL,
  `date_validation_responsable` timestamp NULL DEFAULT NULL,
  `commentaire_responsable` text DEFAULT NULL,
  `valide_finance_par` bigint(20) UNSIGNED DEFAULT NULL,
  `date_validation_finance` timestamp NULL DEFAULT NULL,
  `commentaire_finance` text DEFAULT NULL,
  `valide_direction_par` bigint(20) UNSIGNED DEFAULT NULL,
  `date_validation_direction` timestamp NULL DEFAULT NULL,
  `commentaire_direction` text DEFAULT NULL,
  `motif_rejet` text DEFAULT NULL,
  `piece_jointe` varchar(255) DEFAULT NULL,
  `meta_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`meta_data`)),
  `adresse_ip` varchar(45) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `demande_paiement_audit`
--

CREATE TABLE `demande_paiement_audit` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `demande_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `action` varchar(50) NOT NULL,
  `commentaire` text DEFAULT NULL,
  `adresse_ip` varchar(45) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `departements`
--

CREATE TABLE `departements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `entite_id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(20) NOT NULL,
  `nom` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `telephone` varchar(30) DEFAULT NULL,
  `localisation` varchar(255) DEFAULT NULL,
  `budget_annuel` decimal(18,2) DEFAULT NULL,
  `date_creation` date DEFAULT NULL,
  `statut` varchar(20) NOT NULL DEFAULT 'ACTIF',
  `responsable_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `devises`
--

CREATE TABLE `devises` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(3) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `taux_change` decimal(18,6) NOT NULL DEFAULT 1.000000,
  `date_maj` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_pivot` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `devises`
--

INSERT INTO `devises` (`id`, `code`, `nom`, `taux_change`, `date_maj`, `is_pivot`, `created_at`, `updated_at`) VALUES
(1, 'USD', 'Dollar Américain', 1.000000, '2026-08-10 13:29:25', 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `documents`
--

CREATE TABLE `documents` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `table_cible` varchar(100) NOT NULL,
  `enregistrement_id` bigint(20) NOT NULL,
  `nom_fichier` varchar(255) NOT NULL,
  `chemin_stockage` varchar(500) NOT NULL,
  `type_mime` varchar(100) DEFAULT NULL,
  `taille_octets` bigint(20) DEFAULT NULL,
  `uploaded_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `documents_rh`
--

CREATE TABLE `documents_rh` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employe_id` bigint(20) UNSIGNED NOT NULL,
  `type_document` varchar(100) DEFAULT NULL,
  `document_id` bigint(20) UNSIGNED DEFAULT NULL,
  `date_ajout` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `ecritures_comptables`
--

CREATE TABLE `ecritures_comptables` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `numero_ecriture` varchar(30) NOT NULL,
  `journal_id` bigint(20) UNSIGNED NOT NULL,
  `exercice_id` bigint(20) UNSIGNED NOT NULL,
  `date_ecriture` date NOT NULL,
  `date_comptable` date DEFAULT NULL,
  `libelle` varchar(255) DEFAULT NULL,
  `reference_piece` varchar(100) DEFAULT NULL,
  `module_source` varchar(30) DEFAULT NULL,
  `source_type` varchar(60) DEFAULT NULL,
  `source_id` bigint(20) UNSIGNED DEFAULT NULL,
  `devise` varchar(10) NOT NULL DEFAULT 'USD',
  `taux_change` decimal(18,6) NOT NULL DEFAULT 1.000000,
  `montant_total` decimal(18,2) NOT NULL DEFAULT 0.00,
  `statut` varchar(20) NOT NULL DEFAULT 'BROUILLON',
  `cree_par` bigint(20) UNSIGNED DEFAULT NULL,
  `valide_par` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `date_validation` timestamp NULL DEFAULT NULL,
  `motif_annulation` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `employes`
--

CREATE TABLE `employes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `matricule` varchar(30) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `date_naissance` date DEFAULT NULL,
  `sexe` varchar(1) DEFAULT NULL,
  `adresse` varchar(255) DEFAULT NULL,
  `telephone` varchar(30) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `date_embauche` date NOT NULL,
  `poste_id` bigint(20) UNSIGNED DEFAULT NULL,
  `departement_id` bigint(20) UNSIGNED DEFAULT NULL,
  `statut` varchar(20) NOT NULL DEFAULT 'ACTIF',
  `mode_paiement` varchar(20) NOT NULL DEFAULT 'ESPECES',
  `compte_financier_id` bigint(20) UNSIGNED DEFAULT NULL,
  `banque` varchar(100) DEFAULT NULL,
  `numero_compte` varchar(50) DEFAULT NULL,
  `operateur_mobile` varchar(30) DEFAULT NULL,
  `numero_mobile` varchar(30) DEFAULT NULL,
  `titulaire_mobile` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `employes`
--

INSERT INTO `employes` (`id`, `user_id`, `matricule`, `nom`, `prenom`, `date_naissance`, `sexe`, `adresse`, `telephone`, `email`, `date_embauche`, `poste_id`, `departement_id`, `statut`, `mode_paiement`, `compte_financier_id`, `banque`, `numero_compte`, `operateur_mobile`, `numero_mobile`, `titulaire_mobile`, `created_at`, `updated_at`) VALUES
(1, 2, 'EMP-001', 'Mba', 'Jean', NULL, NULL, NULL, NULL, 'pcd@apvong.org', '2026-08-10', NULL, NULL, 'ACTIF', 'ESPECES', NULL, NULL, NULL, NULL, NULL, NULL, '2026-08-10 13:29:25', '2026-08-10 13:29:25'),
(2, 4, 'EMP-002', 'Obiang', 'Marie', NULL, NULL, NULL, NULL, 'comptable@apvong.org', '2026-08-10', NULL, NULL, 'ACTIF', 'ESPECES', NULL, NULL, NULL, NULL, NULL, NULL, '2026-08-10 13:29:26', '2026-08-10 13:29:26'),
(3, 6, 'EMP-003', 'Ndong', 'Alice', NULL, NULL, NULL, NULL, 'rh@apvong.org', '2026-08-10', NULL, NULL, 'ACTIF', 'ESPECES', NULL, NULL, NULL, NULL, NULL, NULL, '2026-08-10 13:29:26', '2026-08-10 13:29:26'),
(4, 5, 'EMP-004', 'Meyo', 'Pierre', NULL, NULL, NULL, NULL, 'tresorier@apvong.org', '2026-08-10', NULL, NULL, 'ACTIF', 'ESPECES', NULL, NULL, NULL, NULL, NULL, NULL, '2026-08-10 13:29:27', '2026-08-10 13:29:27'),
(5, 7, 'EMP-005', 'Mba', 'Luc', NULL, NULL, NULL, NULL, 'auditeur@apvong.org', '2026-08-10', NULL, NULL, 'ACTIF', 'ESPECES', NULL, NULL, NULL, NULL, NULL, NULL, '2026-08-10 13:29:27', '2026-08-10 13:29:27'),
(6, 3, 'EMP-006', 'Biyoghe', 'Paul', NULL, NULL, NULL, NULL, 'df@apvong.org', '2026-08-10', NULL, NULL, 'ACTIF', 'ESPECES', NULL, NULL, NULL, NULL, NULL, NULL, '2026-08-10 13:29:27', '2026-08-10 13:29:27');

-- --------------------------------------------------------

--
-- Structure de la table `employe_repartitions`
--

CREATE TABLE `employe_repartitions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employe_id` bigint(20) UNSIGNED NOT NULL,
  `financement_id` bigint(20) UNSIGNED NOT NULL,
  `pourcentage` decimal(5,2) NOT NULL,
  `date_debut` date NOT NULL,
  `date_fin` date DEFAULT NULL,
  `cree_par` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `entites`
--

CREATE TABLE `entites` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(20) NOT NULL,
  `nom` varchar(150) NOT NULL,
  `pays` varchar(100) DEFAULT NULL,
  `devise_id` bigint(20) UNSIGNED DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `entites`
--

INSERT INTO `entites` (`id`, `code`, `nom`, `pays`, `devise_id`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'DEFAULT', 'Entité par défaut', 'RDC', NULL, 1, '2026-08-10 13:29:00', '2026-08-10 13:29:00');

-- --------------------------------------------------------

--
-- Structure de la table `entretiens`
--

CREATE TABLE `entretiens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `candidat_id` bigint(20) UNSIGNED NOT NULL,
  `date_entretien` timestamp NULL DEFAULT NULL,
  `evaluateur_id` bigint(20) UNSIGNED DEFAULT NULL,
  `note` decimal(4,2) DEFAULT NULL,
  `commentaire` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `etats_financiers_generes`
--

CREATE TABLE `etats_financiers_generes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `entite_id` bigint(20) UNSIGNED NOT NULL,
  `type_etat` varchar(30) NOT NULL,
  `exercice_id` bigint(20) UNSIGNED DEFAULT NULL,
  `genere_par` bigint(20) UNSIGNED DEFAULT NULL,
  `document_id` bigint(20) UNSIGNED DEFAULT NULL,
  `date_generation` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `evaluations`
--

CREATE TABLE `evaluations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employe_id` bigint(20) UNSIGNED NOT NULL,
  `periode` varchar(20) DEFAULT NULL,
  `evaluateur_id` bigint(20) UNSIGNED DEFAULT NULL,
  `objectifs` text DEFAULT NULL,
  `note_globale` decimal(4,2) DEFAULT NULL,
  `commentaire` text DEFAULT NULL,
  `date_evaluation` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `exercices_comptables`
--

CREATE TABLE `exercices_comptables` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `entite_id` bigint(20) UNSIGNED NOT NULL,
  `annee` int(11) NOT NULL,
  `date_debut` date NOT NULL,
  `date_fin` date NOT NULL,
  `statut` varchar(20) NOT NULL DEFAULT 'OUVERT',
  `cloture_par` bigint(20) UNSIGNED DEFAULT NULL,
  `date_cloture` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `exercices_comptables`
--

INSERT INTO `exercices_comptables` (`id`, `entite_id`, `annee`, `date_debut`, `date_fin`, `statut`, `cloture_par`, `date_cloture`, `created_at`, `updated_at`) VALUES
(1, 1, 2024, '2024-01-01', '2024-12-31', 'CLOTURE', 1, '2024-08-10 13:30:11', '2026-08-10 13:30:11', '2026-08-10 13:30:11'),
(2, 1, 2025, '2025-01-01', '2025-12-31', 'CLOTURE', 1, '2025-08-10 13:30:11', '2026-08-10 13:30:11', '2026-08-10 13:30:11'),
(3, 1, 2026, '2026-01-01', '2026-12-31', 'OUVERT', NULL, NULL, '2026-08-10 13:30:11', '2026-08-10 13:30:11'),
(4, 1, 2027, '2027-01-01', '2027-12-31', 'OUVERT', NULL, NULL, '2026-08-10 13:30:11', '2026-08-10 13:30:11');

-- --------------------------------------------------------

--
-- Structure de la table `exports`
--

CREATE TABLE `exports` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `type_export` varchar(10) DEFAULT NULL,
  `module` varchar(50) DEFAULT NULL,
  `document_id` bigint(20) UNSIGNED DEFAULT NULL,
  `date_export` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `financements`
--

CREATE TABLE `financements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `entite_id` bigint(20) UNSIGNED NOT NULL,
  `bailleur_id` bigint(20) UNSIGNED NOT NULL,
  `reference_contrat` varchar(100) DEFAULT NULL,
  `intitule` varchar(255) NOT NULL,
  `montant_accorde` decimal(18,2) NOT NULL,
  `devise_id` bigint(20) UNSIGNED DEFAULT NULL,
  `date_debut` date DEFAULT NULL,
  `date_fin` date DEFAULT NULL,
  `statut` varchar(20) NOT NULL DEFAULT 'ACTIF',
  `document_id` bigint(20) UNSIGNED DEFAULT NULL,
  `cree_par` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `financements`
--

INSERT INTO `financements` (`id`, `entite_id`, `bailleur_id`, `reference_contrat`, `intitule`, `montant_accorde`, `devise_id`, `date_debut`, `date_fin`, `statut`, `document_id`, `cree_par`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'P159469-GE-2023', 'Projet de Développement Communautaire', 250000.00, 1, '2025-10-10', '2027-10-10', 'ACTIF', NULL, 3, '2026-08-10 13:30:41', '2026-08-10 13:30:41'),
(2, 1, 3, 'ENV-GAB-2024-001', 'Programme de Protection de la Biodiversité', 180000.00, 1, '2026-02-10', '2028-02-10', 'ACTIF', NULL, 3, '2026-08-10 13:30:43', '2026-08-10 13:30:43'),
(3, 1, 2, 'GEF-AGRI-2023-015', 'Projet Agroforesterie et Sécurité Alimentaire', 120000.00, 1, '2026-04-10', '2027-04-10', 'ACTIF', NULL, 3, '2026-08-10 13:30:44', '2026-08-10 13:30:44'),
(4, 1, 4, 'UN-FEM-2024-008', 'Projet Autonomisation des Femmes', 95000.00, 1, '2026-06-10', '2027-06-10', 'ACTIF', NULL, 3, '2026-08-10 13:30:45', '2026-08-10 13:30:45'),
(5, 1, 5, 'ETAT-SANTE-2023-002', 'Appui au Système de Santé de Proximité', 75000.00, 1, '2025-12-10', '2026-12-10', 'ACTIF', NULL, 3, '2026-08-10 13:30:46', '2026-08-10 13:30:46');

-- --------------------------------------------------------

--
-- Structure de la table `financial_accounts`
--

CREATE TABLE `financial_accounts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `entite_id` bigint(20) UNSIGNED DEFAULT NULL,
  `code` varchar(20) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `type` varchar(10) NOT NULL,
  `devise_id` bigint(20) UNSIGNED DEFAULT NULL,
  `responsable_id` bigint(20) UNSIGNED DEFAULT NULL,
  `projet_id` bigint(20) UNSIGNED DEFAULT NULL,
  `solde_ouverture` decimal(18,2) NOT NULL DEFAULT 0.00,
  `solde_actuel` decimal(18,2) NOT NULL DEFAULT 0.00,
  `solde_minimum` decimal(18,2) NOT NULL DEFAULT 0.00,
  `statut` varchar(20) NOT NULL DEFAULT 'ACTIVE',
  `date_ouverture` date DEFAULT NULL,
  `date_cloture` date DEFAULT NULL,
  `nom_banque` varchar(255) DEFAULT NULL,
  `numero_compte` varchar(100) DEFAULT NULL,
  `iban` varchar(50) DEFAULT NULL,
  `swift` varchar(20) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `source_table` varchar(20) DEFAULT NULL,
  `source_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `financial_accounts`
--

INSERT INTO `financial_accounts` (`id`, `entite_id`, `code`, `nom`, `type`, `devise_id`, `responsable_id`, `projet_id`, `solde_ouverture`, `solde_actuel`, `solde_minimum`, `statut`, `date_ouverture`, `date_cloture`, `nom_banque`, `numero_compte`, `iban`, `swift`, `notes`, `source_table`, `source_id`, `created_at`, `updated_at`) VALUES
(1, 1, 'CAISSE-0001', 'Caisse Principale', 'CASH', 1, 4, NULL, 1500.00, 1500.00, 100.00, 'ACTIVE', '2026-08-10', NULL, NULL, NULL, NULL, NULL, NULL, 'caisses', 1, '2026-08-10 13:30:37', '2026-08-10 13:30:37'),
(2, 1, 'CAISSE-0002', 'Petite Caisse', 'CASH', 1, 2, NULL, 350.00, 350.00, 50.00, 'ACTIVE', '2026-08-10', NULL, NULL, NULL, NULL, NULL, NULL, 'caisses', 2, '2026-08-10 13:30:37', '2026-08-10 13:30:37'),
(3, 1, 'CAISSE-0003', 'Caisse AGR', 'CASH', 1, 6, NULL, 200.00, 200.00, 0.00, 'ACTIVE', '2026-08-10', NULL, NULL, NULL, NULL, NULL, NULL, 'caisses', 3, '2026-08-10 13:30:38', '2026-08-10 13:30:38'),
(4, 1, 'BQ-0001', 'Banque Internationale pour le Commerce et l\'Industrie du Gabon (BICIG)', 'BANK', 1, 4, NULL, 25000.00, 25000.00, 500.00, 'ACTIVE', '2026-08-10', NULL, 'Banque Internationale pour le Commerce et l\'Industrie du Gabon (BICIG)', 'GA00 20001 00010 0000 0000 123', 'GA00200010001000000000123', 'BICIGAL', NULL, 'banques', 1, '2026-08-10 13:30:38', '2026-08-10 13:30:38'),
(5, 1, 'BQ-0002', 'Ecobank Gabon', 'BANK', 1, 2, NULL, 18000.00, 18000.00, 500.00, 'ACTIVE', '2026-08-10', NULL, 'Ecobank Gabon', 'GA00 20001 00010 0000 0000 456', 'GA00200010001000000000456', 'ECOGAAL', NULL, 'banques', 2, '2026-08-10 13:30:39', '2026-08-10 13:30:39'),
(6, 1, 'BQ-0003', 'United Bank for Africa (UBA) Gabon', 'BANK', 1, 6, NULL, 42000.00, 42000.00, 1000.00, 'ACTIVE', '2026-08-10', NULL, 'United Bank for Africa (UBA) Gabon', 'GA00 20001 00010 0000 0000 789', 'GA00200010001000000000789', 'UNAFGA', NULL, 'banques', 3, '2026-08-10 13:30:39', '2026-08-10 13:30:39');

-- --------------------------------------------------------

--
-- Structure de la table `financial_postings`
--

CREATE TABLE `financial_postings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `posting_number` varchar(50) NOT NULL,
  `posting_rule_id` bigint(20) UNSIGNED DEFAULT NULL,
  `module` varchar(50) NOT NULL,
  `action` varchar(50) NOT NULL,
  `statut` varchar(20) NOT NULL DEFAULT 'BROUILLON',
  `source_type` varchar(50) DEFAULT NULL,
  `source_id` bigint(20) UNSIGNED DEFAULT NULL,
  `montant` decimal(18,2) NOT NULL,
  `date_operation` date NOT NULL,
  `devise` varchar(3) NOT NULL DEFAULT 'USD',
  `description` text DEFAULT NULL,
  `meta_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`meta_data`)),
  `cree_par` bigint(20) UNSIGNED DEFAULT NULL,
  `valide_par` bigint(20) UNSIGNED DEFAULT NULL,
  `date_soumission` timestamp NULL DEFAULT NULL,
  `date_comptabilisation` timestamp NULL DEFAULT NULL,
  `adresse_ip` varchar(45) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `fiscal_periods`
--

CREATE TABLE `fiscal_periods` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `fiscal_year_id` bigint(20) UNSIGNED NOT NULL,
  `mois` int(11) NOT NULL,
  `date_debut` date NOT NULL,
  `date_fin` date NOT NULL,
  `statut` varchar(20) NOT NULL DEFAULT 'OUVERT',
  `is_cloture` tinyint(1) NOT NULL DEFAULT 0,
  `date_cloture` timestamp NULL DEFAULT NULL,
  `cloture_par` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `fiscal_periods`
--

INSERT INTO `fiscal_periods` (`id`, `fiscal_year_id`, `mois`, `date_debut`, `date_fin`, `statut`, `is_cloture`, `date_cloture`, `cloture_par`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '2026-01-01', '2026-01-31', 'FERME', 1, NULL, NULL, '2026-08-10 13:30:12', '2026-08-10 13:30:12'),
(2, 1, 2, '2026-02-01', '2026-02-28', 'FERME', 1, NULL, NULL, '2026-08-10 13:30:12', '2026-08-10 13:30:12'),
(3, 1, 3, '2026-03-01', '2026-03-31', 'FERME', 1, NULL, NULL, '2026-08-10 13:30:13', '2026-08-10 13:30:13'),
(4, 1, 4, '2026-04-01', '2026-04-30', 'FERME', 1, NULL, NULL, '2026-08-10 13:30:13', '2026-08-10 13:30:13'),
(5, 1, 5, '2026-05-01', '2026-05-31', 'FERME', 1, NULL, NULL, '2026-08-10 13:30:13', '2026-08-10 13:30:13'),
(6, 1, 6, '2026-06-01', '2026-06-30', 'FERME', 1, NULL, NULL, '2026-08-10 13:30:13', '2026-08-10 13:30:13'),
(7, 1, 7, '2026-07-01', '2026-07-31', 'FERME', 1, NULL, NULL, '2026-08-10 13:30:15', '2026-08-10 13:30:15'),
(8, 1, 8, '2026-08-01', '2026-08-31', 'OUVERT', 0, NULL, NULL, '2026-08-10 13:30:15', '2026-08-10 13:30:15'),
(9, 1, 9, '2026-09-01', '2026-09-30', 'OUVERT', 0, NULL, NULL, '2026-08-10 13:30:15', '2026-08-10 13:30:15'),
(10, 1, 10, '2026-10-01', '2026-10-31', 'OUVERT', 0, NULL, NULL, '2026-08-10 13:30:15', '2026-08-10 13:30:15'),
(11, 1, 11, '2026-11-01', '2026-11-30', 'OUVERT', 0, NULL, NULL, '2026-08-10 13:30:15', '2026-08-10 13:30:15'),
(12, 1, 12, '2026-12-01', '2026-12-31', 'OUVERT', 0, NULL, NULL, '2026-08-10 13:30:15', '2026-08-10 13:30:15'),
(13, 2, 1, '2027-01-01', '2027-01-31', 'FERME', 0, NULL, NULL, '2026-08-10 13:30:15', '2026-08-10 13:30:15'),
(14, 2, 2, '2027-02-01', '2027-02-28', 'FERME', 0, NULL, NULL, '2026-08-10 13:30:15', '2026-08-10 13:30:15'),
(15, 2, 3, '2027-03-01', '2027-03-31', 'FERME', 0, NULL, NULL, '2026-08-10 13:30:15', '2026-08-10 13:30:15'),
(16, 2, 4, '2027-04-01', '2027-04-30', 'FERME', 0, NULL, NULL, '2026-08-10 13:30:16', '2026-08-10 13:30:16'),
(17, 2, 5, '2027-05-01', '2027-05-31', 'FERME', 0, NULL, NULL, '2026-08-10 13:30:16', '2026-08-10 13:30:16'),
(18, 2, 6, '2027-06-01', '2027-06-30', 'FERME', 0, NULL, NULL, '2026-08-10 13:30:16', '2026-08-10 13:30:16'),
(19, 2, 7, '2027-07-01', '2027-07-31', 'FERME', 0, NULL, NULL, '2026-08-10 13:30:16', '2026-08-10 13:30:16'),
(20, 2, 8, '2027-08-01', '2027-08-31', 'FERME', 0, NULL, NULL, '2026-08-10 13:30:16', '2026-08-10 13:30:16'),
(21, 2, 9, '2027-09-01', '2027-09-30', 'FERME', 0, NULL, NULL, '2026-08-10 13:30:17', '2026-08-10 13:30:17'),
(22, 2, 10, '2027-10-01', '2027-10-31', 'FERME', 0, NULL, NULL, '2026-08-10 13:30:17', '2026-08-10 13:30:17'),
(23, 2, 11, '2027-11-01', '2027-11-30', 'FERME', 0, NULL, NULL, '2026-08-10 13:30:17', '2026-08-10 13:30:17'),
(24, 2, 12, '2027-12-01', '2027-12-31', 'FERME', 0, NULL, NULL, '2026-08-10 13:30:17', '2026-08-10 13:30:17');

-- --------------------------------------------------------

--
-- Structure de la table `fiscal_years`
--

CREATE TABLE `fiscal_years` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `entite_id` bigint(20) UNSIGNED NOT NULL,
  `annee` int(11) NOT NULL,
  `date_debut` date NOT NULL,
  `date_fin` date NOT NULL,
  `statut` varchar(20) NOT NULL DEFAULT 'OUVERT',
  `ouvert_par` bigint(20) UNSIGNED DEFAULT NULL,
  `date_ouverture` timestamp NULL DEFAULT NULL,
  `cloture_par` bigint(20) UNSIGNED DEFAULT NULL,
  `date_cloture` timestamp NULL DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `fiscal_years`
--

INSERT INTO `fiscal_years` (`id`, `entite_id`, `annee`, `date_debut`, `date_fin`, `statut`, `ouvert_par`, `date_ouverture`, `cloture_par`, `date_cloture`, `notes`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 2026, '2026-01-01', '2026-12-31', 'OUVERT', 1, '2026-08-10 13:30:12', NULL, NULL, 'Exercice 2026', '2026-08-10 13:30:12', '2026-08-10 13:30:12', NULL),
(2, 1, 2027, '2027-01-01', '2027-12-31', 'PREVU', 1, NULL, NULL, NULL, 'Exercice 2027', '2026-08-10 13:30:15', '2026-08-10 13:30:15', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `formations`
--

CREATE TABLE `formations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `titre` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `date_debut` date DEFAULT NULL,
  `date_fin` date DEFAULT NULL,
  `formateur` varchar(150) DEFAULT NULL,
  `cout` decimal(18,2) DEFAULT NULL,
  `lieu` varchar(150) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `general_ledger`
--

CREATE TABLE `general_ledger` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `account_id` bigint(20) UNSIGNED NOT NULL,
  `ecriture_id` bigint(20) UNSIGNED DEFAULT NULL,
  `entry_date` date NOT NULL,
  `reference_type` varchar(50) DEFAULT NULL,
  `reference_id` bigint(20) UNSIGNED DEFAULT NULL,
  `label` varchar(255) NOT NULL,
  `debit` decimal(18,2) NOT NULL DEFAULT 0.00,
  `credit` decimal(18,2) NOT NULL DEFAULT 0.00,
  `balance` decimal(18,2) NOT NULL DEFAULT 0.00,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `immobilisations`
--

CREATE TABLE `immobilisations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code_qr` varchar(100) NOT NULL,
  `designation` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `marque` varchar(100) DEFAULT NULL,
  `modele` varchar(100) DEFAULT NULL,
  `numero_serie` varchar(100) DEFAULT NULL,
  `quantite` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `categorie_id` bigint(20) UNSIGNED DEFAULT NULL,
  `date_acquisition` date NOT NULL,
  `date_mise_en_service` date DEFAULT NULL,
  `duree_utilisation_annees` int(10) UNSIGNED DEFAULT NULL,
  `valeur_acquisition` decimal(18,2) NOT NULL,
  `valeur_residuelle` decimal(18,2) NOT NULL DEFAULT 0.00,
  `reference_facture` varchar(100) DEFAULT NULL,
  `fournisseur` varchar(150) DEFAULT NULL,
  `localisation` varchar(150) DEFAULT NULL,
  `responsable_id` bigint(20) UNSIGNED DEFAULT NULL,
  `departement_id` bigint(20) UNSIGNED DEFAULT NULL,
  `chef_departement_id` bigint(20) UNSIGNED DEFAULT NULL,
  `employe_affecte_id` bigint(20) UNSIGNED DEFAULT NULL,
  `projet_id` bigint(20) UNSIGNED DEFAULT NULL,
  `bailleur_id` bigint(20) UNSIGNED DEFAULT NULL,
  `statut` varchar(20) NOT NULL DEFAULT 'EN_SERVICE',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `immobilisation_affectations`
--

CREATE TABLE `immobilisation_affectations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `immobilisation_id` bigint(20) UNSIGNED NOT NULL,
  `departement_id` bigint(20) UNSIGNED DEFAULT NULL,
  `chef_departement_id` bigint(20) UNSIGNED DEFAULT NULL,
  `employe_id` bigint(20) UNSIGNED DEFAULT NULL,
  `projet_id` bigint(20) UNSIGNED DEFAULT NULL,
  `localisation` varchar(150) DEFAULT NULL,
  `date_affectation` date DEFAULT NULL,
  `motif` varchar(255) DEFAULT NULL,
  `cree_par` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `immobilisation_historique`
--

CREATE TABLE `immobilisation_historique` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `immobilisation_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `action` varchar(50) NOT NULL,
  `libelle` varchar(200) DEFAULT NULL,
  `ancienne_valeur` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`ancienne_valeur`)),
  `nouvelle_valeur` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`nouvelle_valeur`)),
  `commentaire` text DEFAULT NULL,
  `document_id` bigint(20) UNSIGNED DEFAULT NULL,
  `date_evenement` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `journaux`
--

CREATE TABLE `journaux` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `entite_id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(30) NOT NULL,
  `libelle` varchar(100) NOT NULL,
  `type_journal` varchar(30) NOT NULL,
  `statut` varchar(20) NOT NULL DEFAULT 'actif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `journaux`
--

INSERT INTO `journaux` (`id`, `entite_id`, `code`, `libelle`, `type_journal`, `statut`, `created_at`, `updated_at`) VALUES
(1, 1, 'VENTE', 'Journal des Ventes', 'VENTES', 'actif', '2026-08-10 13:30:08', '2026-08-10 13:30:08'),
(2, 1, 'ACHAT', 'Journal des Achats', 'ACHAT', 'actif', '2026-08-10 13:30:08', '2026-08-10 13:30:08'),
(3, 1, 'AGR', 'Journal AGR', 'AGR', 'actif', '2026-08-10 13:30:09', '2026-08-10 13:30:09'),
(4, 1, 'FIN', 'Journal des Financements', 'FINANCEMENT', 'actif', '2026-08-10 13:30:09', '2026-08-10 13:30:09'),
(5, 1, 'STOCK', 'Journal des Stocks', 'STOCK', 'actif', '2026-08-10 13:30:09', '2026-08-10 13:30:09'),
(6, 1, 'TVA', 'Journal de TVA', 'TVA', 'actif', '2026-08-10 13:30:10', '2026-08-10 13:30:10'),
(7, 1, 'OD', 'Journal des Opérations Diverses', 'OD', 'actif', '2026-08-10 13:30:10', '2026-08-10 13:30:10'),
(8, 1, 'BQ', 'Journal de Banque', 'BANQUE', 'actif', '2026-08-10 13:30:10', '2026-08-10 13:30:10'),
(9, 1, 'CAISSE', 'Journal de Caisse', 'CAISSE', 'actif', '2026-08-10 13:30:10', '2026-08-10 13:30:10'),
(10, 1, 'PAIE', 'Journal de Paie', 'PAIE', 'actif', '2026-08-10 13:30:10', '2026-08-10 13:30:10'),
(11, 1, 'ACQ', 'Journal des Acquisitions/Immobilisations', 'IMMOBILISATION', 'actif', '2026-08-10 13:30:10', '2026-08-10 13:30:10'),
(12, 1, 'ADJ', 'Journal des Ajustements', 'AJUSTEMENT', 'actif', '2026-08-10 13:30:10', '2026-08-10 13:30:10'),
(13, 1, 'GENERAL', 'Journal Général', 'GENERAL', 'actif', '2026-08-10 13:30:11', '2026-08-10 13:30:11'),
(14, 1, 'CLOTURE', 'Journal de Clôture', 'CLOTURE', 'actif', '2026-08-10 13:30:11', '2026-08-10 13:30:11');

-- --------------------------------------------------------

--
-- Structure de la table `kpis`
--

CREATE TABLE `kpis` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nom` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `module` varchar(50) DEFAULT NULL,
  `formule_calcul` varchar(255) DEFAULT NULL,
  `valeur_cible` decimal(18,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `kpi_valeurs`
--

CREATE TABLE `kpi_valeurs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kpi_id` bigint(20) UNSIGNED NOT NULL,
  `periode` varchar(20) DEFAULT NULL,
  `valeur` decimal(18,2) DEFAULT NULL,
  `date_calcul` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `lignes_bulletin`
--

CREATE TABLE `lignes_bulletin` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `bulletin_id` bigint(20) UNSIGNED NOT NULL,
  `rubrique_id` bigint(20) UNSIGNED NOT NULL,
  `montant` decimal(18,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `lignes_ecritures`
--

CREATE TABLE `lignes_ecritures` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `ecriture_id` bigint(20) UNSIGNED NOT NULL,
  `compte_id` bigint(20) UNSIGNED NOT NULL,
  `tiers_type` varchar(60) DEFAULT NULL,
  `tiers_id` bigint(20) UNSIGNED DEFAULT NULL,
  `projet_id` bigint(20) UNSIGNED DEFAULT NULL,
  `bailleur_id` bigint(20) UNSIGNED DEFAULT NULL,
  `libelle` varchar(255) DEFAULT NULL,
  `debit` decimal(18,2) NOT NULL DEFAULT 0.00,
  `credit` decimal(18,2) NOT NULL DEFAULT 0.00,
  `devise_id` bigint(20) UNSIGNED DEFAULT NULL,
  `taux_change` decimal(18,6) NOT NULL DEFAULT 1.000000,
  `ordre` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `maintenances`
--

CREATE TABLE `maintenances` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `immobilisation_id` bigint(20) UNSIGNED NOT NULL,
  `type_maintenance` varchar(20) DEFAULT NULL,
  `motif` varchar(255) DEFAULT NULL,
  `date_maintenance` date DEFAULT NULL,
  `date_retour` date DEFAULT NULL,
  `cout` decimal(18,2) DEFAULT NULL,
  `cout_estime` decimal(18,2) DEFAULT NULL,
  `cout_reel` decimal(18,2) DEFAULT NULL,
  `prestataire` varchar(150) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `statut` varchar(20) NOT NULL DEFAULT 'EN_COURS',
  `document_id` bigint(20) UNSIGNED DEFAULT NULL,
  `cree_par` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2026_07_22_000001_create_entites_table', 1),
(2, '2026_07_22_000002_create_devises_table', 1),
(3, '2026_07_22_000003_create_role_permission_tables', 1),
(4, '2026_07_22_000004_create_users_table', 1),
(5, '2026_07_22_000005_create_audit_trail_table', 1),
(6, '2026_07_22_000006_create_documents_table', 1),
(7, '2026_07_22_000007_create_notifications_table', 1),
(8, '2026_07_22_000008_create_workflow_validations_table', 1),
(9, '2026_07_22_000009_create_parametres_systeme_table', 1),
(10, '2026_07_22_000010_create_sauvegardes_bd_table', 1),
(11, '2026_07_22_001001_create_plan_comptable_table', 1),
(12, '2026_07_22_001002_create_journaux_table', 1),
(13, '2026_07_22_001003_create_exercices_comptables_table', 1),
(14, '2026_07_22_001004_create_ecritures_comptables_table', 1),
(15, '2026_07_22_001005_create_lignes_ecritures_table', 1),
(16, '2026_07_22_001006_create_budgets_table', 1),
(17, '2026_07_22_001007_create_taux_tva_table', 1),
(18, '2026_07_22_001008_create_declarations_tva_table', 1),
(19, '2026_07_22_002001_create_departements_table', 1),
(20, '2026_07_22_002002_create_postes_table', 1),
(21, '2026_07_22_002003_create_employes_table', 1),
(22, '2026_07_22_002004_create_contrats_table', 1),
(23, '2026_07_22_002005_create_recrutements_table', 1),
(24, '2026_07_22_002006_create_candidats_table', 1),
(25, '2026_07_22_002007_create_entretiens_table', 1),
(26, '2026_07_22_002008_create_presences_table', 1),
(27, '2026_07_22_002009_create_types_conges_table', 1),
(28, '2026_07_22_002010_create_soldes_conges_table', 1),
(29, '2026_07_22_002011_create_conges_table', 1),
(30, '2026_07_22_002012_create_evaluations_table', 1),
(31, '2026_07_22_002013_create_formations_table', 1),
(32, '2026_07_22_002014_create_participations_formations_table', 1),
(33, '2026_07_22_002015_create_documents_rh_table', 1),
(34, '2026_07_22_003001_create_caisses_table', 1),
(35, '2026_07_22_003002_create_banques_table', 1),
(36, '2026_07_22_003003_create_mouvements_tresorerie_table', 1),
(37, '2026_07_22_003006_create_previsions_tresorerie_table', 1),
(38, '2026_07_22_003007_create_bailleurs_table', 1),
(39, '2026_07_22_003008_create_financements_table', 1),
(40, '2026_07_22_003009_create_tranches_financement_table', 1),
(41, '2026_07_22_003010_create_activites_agr_table', 1),
(42, '2026_07_22_003011_create_transactions_agr_table', 1),
(43, '2026_07_22_004001_create_categories_immobilisations_table', 1),
(44, '2026_07_22_004002_create_immobilisations_table', 1),
(45, '2026_07_22_004003_create_amortissements_table', 1),
(46, '2026_07_22_004004_create_maintenances_table', 1),
(47, '2026_07_22_004005_create_assurances_table', 1),
(48, '2026_07_22_004006_create_cessions_table', 1),
(49, '2026_07_22_005001_create_missions_audit_table', 1),
(50, '2026_07_22_005002_create_controles_table', 1),
(51, '2026_07_22_005003_create_anomalies_table', 1),
(52, '2026_07_22_005004_create_risques_table', 1),
(53, '2026_07_22_005005_create_recommandations_table', 1),
(54, '2026_07_22_006001_create_rubriques_paie_table', 1),
(55, '2026_07_22_006002_create_bulletins_paie_table', 1),
(56, '2026_07_22_006003_create_lignes_bulletin_table', 1),
(57, '2026_07_22_006004_create_primes_table', 1),
(58, '2026_07_22_006005_create_deductions_table', 1),
(59, '2026_07_22_006006_create_paiements_salaires_table', 1),
(60, '2026_07_22_006007_create_clotures_paie_table', 1),
(61, '2026_07_22_007001_create_kpis_table', 1),
(62, '2026_07_22_007002_create_kpi_valeurs_table', 1),
(63, '2026_07_22_007003_create_dashboards_table', 1),
(64, '2026_07_22_007004_create_alertes_table', 1),
(65, '2026_07_22_007005_create_exports_table', 1),
(66, '2026_07_22_007006_create_etats_financiers_generes_table', 1),
(67, '2026_07_22_007007_create_consolidations_table', 1),
(68, '2026_07_23_110158_add_timestamps_to_all_tables', 1),
(69, '2026_07_29_000001_add_responsable_id_to_banques_table', 1),
(70, '2026_07_29_100000_enhance_treasury_tables', 1),
(71, '2026_07_29_100001_create_account_types_table', 1),
(72, '2026_07_29_100001_create_transferts_table', 1),
(73, '2026_07_29_100002_create_accounts_table', 1),
(74, '2026_07_29_100002_create_demandes_paiement_table', 1),
(75, '2026_07_29_100003_create_general_ledger_table', 1),
(76, '2026_07_29_100004_create_approvals_table', 1),
(77, '2026_07_29_110000_add_source_fields_to_mouvements_tresorerie', 1),
(78, '2026_07_30_100000_create_fiscal_periods_table', 1),
(79, '2026_07_30_100001_create_postings_table', 1),
(80, '2026_07_31_000001_add_performance_indexes', 1),
(81, '2026_07_31_000002_create_code_sequences_table', 1),
(82, '2026_08_01_000001_add_statut_to_journaux', 1),
(83, '2026_08_01_000002_make_financial_postings_source_nullable', 1),
(84, '2026_08_01_000003_enhance_code_sequences_table', 1),
(85, '2026_08_02_000001_make_tranche_numero_string', 1),
(86, '2026_08_03_000001_enhance_ecritures_comptables', 1),
(87, '2026_08_03_000002_increase_journaux_code_length', 1),
(88, '2026_08_05_000001_add_plan_comptable_to_posting_lines', 1),
(89, '2026_08_05_000001_repair_spatie_identity_columns', 1),
(90, '2026_08_05_000002_enhance_journaux_schema', 1),
(91, '2026_08_05_000002_repair_all_identity_columns', 1),
(92, '2026_08_05_000003_protect_accounting_history_foreign_keys', 1),
(93, '2026_08_05_000003_scope_ecriture_numbering_per_journal', 1),
(94, '2026_08_05_000004_add_accounting_history_foreign_keys', 1),
(95, '2026_08_06_000001_create_financial_accounts_table', 1),
(96, '2026_08_06_000002_add_financial_account_id_to_treasury_tables', 1),
(97, '2026_08_06_000005_add_updated_at_to_documents_table', 1),
(98, '2026_08_06_100000_unify_tresorerie_movements', 1),
(99, '2026_08_07_000742_add_mode_paiement_to_employes_table', 1),
(100, '2026_08_08_000001_extend_immobilisations_lifecycle', 1),
(101, '2026_08_08_000002_create_immobilisation_affectations_table', 1),
(102, '2026_08_08_000003_create_immobilisation_historique_table', 1),
(103, '2026_08_08_000004_extend_amortissements_schedule', 1),
(104, '2026_08_08_000005_extend_maintenances_reparations', 1),
(105, '2026_08_08_000006_extend_cessions_workflow', 1),
(106, '2026_08_08_000007_make_financial_postings_cree_par_nullable', 1),
(107, '2026_08_09_000001_extend_departements_table', 1),
(108, '2026_08_09_000002_add_missing_timestamps_to_module_tables', 1),
(109, '2026_08_09_000100_add_temps_travail_heures_sup_employe_repartitions', 1),
(110, '2026_08_09_000100_create_periodes_paie_parametres_paie_table', 1),
(111, '2026_08_10_000100_create_avances_prets_enhance_paie', 1),
(112, '2026_08_10_000200_add_paie_paiement_caisse_posting_rule', 1),
(113, '2026_08_10_000200_add_paye_to_types_conges_table', 1),
(114, '2026_08_10_000300_seed_parametre_deduire_conge_non_paye', 1),
(115, '2026_08_10_000400_unique_paiement_salaire_bulletin_id', 2);

-- --------------------------------------------------------

--
-- Structure de la table `missions_audit`
--

CREATE TABLE `missions_audit` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `titre` varchar(200) NOT NULL,
  `type_mission` varchar(30) DEFAULT NULL,
  `perimetre` text DEFAULT NULL,
  `date_debut` date DEFAULT NULL,
  `date_fin` date DEFAULT NULL,
  `auditeur_id` bigint(20) UNSIGNED DEFAULT NULL,
  `statut` varchar(20) NOT NULL DEFAULT 'PLANIFIEE',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 1),
(2, 'App\\Models\\User', 2),
(3, 'App\\Models\\User', 3),
(4, 'App\\Models\\User', 4),
(5, 'App\\Models\\User', 6),
(6, 'App\\Models\\User', 7),
(7, 'App\\Models\\User', 5),
(8, 'App\\Models\\User', 8),
(9, 'App\\Models\\User', 9),
(10, 'App\\Models\\User', 10),
(11, 'App\\Models\\User', 11),
(12, 'App\\Models\\User', 12);

-- --------------------------------------------------------

--
-- Structure de la table `mouvements_tresorerie`
--

CREATE TABLE `mouvements_tresorerie` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `financial_account_id` bigint(20) UNSIGNED DEFAULT NULL,
  `financial_account_dest_id` bigint(20) UNSIGNED DEFAULT NULL,
  `type_mouvement` varchar(30) NOT NULL,
  `caisse_id` bigint(20) UNSIGNED DEFAULT NULL,
  `banque_id` bigint(20) UNSIGNED DEFAULT NULL,
  `date_mouvement` date NOT NULL,
  `heure_mouvement` time DEFAULT NULL,
  `montant` decimal(18,2) NOT NULL,
  `adresse_ip` varchar(45) DEFAULT NULL,
  `source_url` varchar(500) DEFAULT NULL,
  `solde_avant` decimal(18,2) NOT NULL DEFAULT 0.00,
  `solde_apres` decimal(18,2) NOT NULL DEFAULT 0.00,
  `solde_avant_dest` decimal(18,2) NOT NULL DEFAULT 0.00,
  `solde_apres_dest` decimal(18,2) NOT NULL DEFAULT 0.00,
  `transfert_id` bigint(20) UNSIGNED DEFAULT NULL,
  `tiers` varchar(200) DEFAULT NULL,
  `categorie` varchar(100) DEFAULT NULL,
  `motif` varchar(255) DEFAULT NULL,
  `reference` varchar(100) DEFAULT NULL,
  `ecriture_id` bigint(20) UNSIGNED DEFAULT NULL,
  `cree_par` bigint(20) UNSIGNED DEFAULT NULL,
  `valide_par` bigint(20) UNSIGNED DEFAULT NULL,
  `statut` varchar(20) NOT NULL DEFAULT 'EN_ATTENTE',
  `source_module` varchar(50) DEFAULT NULL,
  `source_type` varchar(50) DEFAULT NULL,
  `source_id` bigint(20) UNSIGNED DEFAULT NULL,
  `reference_number` varchar(100) DEFAULT NULL,
  `project_id` bigint(20) UNSIGNED DEFAULT NULL,
  `employee_id` bigint(20) UNSIGNED DEFAULT NULL,
  `supplier_id` bigint(20) UNSIGNED DEFAULT NULL,
  `customer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `donor_id` bigint(20) UNSIGNED DEFAULT NULL,
  `account_id` bigint(20) UNSIGNED DEFAULT NULL,
  `payment_method` varchar(30) DEFAULT NULL,
  `attachment` varchar(255) DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `notifications`
--

CREATE TABLE `notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `titre` varchar(200) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `lien` varchar(255) DEFAULT NULL,
  `est_lu` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `paiements_salaires`
--

CREATE TABLE `paiements_salaires` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `bulletin_id` bigint(20) UNSIGNED NOT NULL,
  `employe_id` bigint(20) UNSIGNED DEFAULT NULL,
  `periode` varchar(20) DEFAULT NULL,
  `project_id` bigint(20) UNSIGNED DEFAULT NULL,
  `cree_par` bigint(20) UNSIGNED DEFAULT NULL,
  `date_paiement` date DEFAULT NULL,
  `mode_paiement` varchar(30) DEFAULT NULL,
  `reference` varchar(100) DEFAULT NULL,
  `montant` decimal(18,2) DEFAULT NULL,
  `financial_account_id` bigint(20) UNSIGNED DEFAULT NULL,
  `mouvement_id` bigint(20) UNSIGNED DEFAULT NULL,
  `statut` varchar(20) NOT NULL DEFAULT 'EN_ATTENTE',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `parametres_paie`
--

CREATE TABLE `parametres_paie` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cle` varchar(50) NOT NULL,
  `libelle` varchar(150) NOT NULL,
  `valeur` text DEFAULT NULL,
  `type` varchar(20) NOT NULL DEFAULT 'string',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `parametres_paie`
--

INSERT INTO `parametres_paie` (`id`, `cle`, `libelle`, `valeur`, `type`, `created_at`, `updated_at`) VALUES
(1, 'devise', 'Devise des salaires', 'USD', 'string', NULL, NULL),
(2, 'periodicite', 'Périodicité de paie', 'mensuelle', 'string', NULL, NULL),
(3, 'jours_travailles_mois', 'Jours travaillés par mois', '26', 'number', NULL, NULL),
(4, 'heures_semaine', 'Heures de travail par semaine', '40', 'number', NULL, NULL),
(5, 'taux_heure_sup_125', 'Majoration heures sup +25 %', '1.25', 'number', NULL, NULL),
(6, 'taux_heure_sup_150', 'Majoration heures sup +50 %', '1.50', 'number', NULL, NULL),
(7, 'taux_heure_sup_200', 'Majoration heures sup +100 % (dimanche/férié)', '2.00', 'number', NULL, NULL),
(8, 'retenue_absence_jour', 'Retenue par jour d’absence (part du salaire journalier)', '1.00', 'number', NULL, NULL),
(9, 'conge_annuel_jours', 'Jours de congé payé par an', '22', 'number', NULL, NULL),
(10, 'taux_prime_anciennete_an', 'Prime d’ancienneté par année (%)', '0.01', 'number', NULL, NULL),
(11, 'plafond_prime_anciennete', 'Plafond prime d’ancienneté (%)', '0.25', 'number', NULL, NULL),
(12, 'taux_prime_rendement', 'Taux de référence prime de rendement (%)', '0.05', 'number', NULL, NULL),
(13, 'seuil_impot', 'Seuil d’imposition (salaire brut mensuel)', '100.00', 'number', NULL, NULL),
(14, 'taux_impot', 'Taux d’impôt sur le salaire (%)', '0.10', 'number', NULL, NULL),
(15, 'taux_cotisation_salariale', 'Cotisation sociale part salarié (%)', '0.06', 'number', NULL, NULL),
(16, 'taux_cotisation_patronale', 'Cotisation sociale part employeur (%)', '0.15', 'number', NULL, NULL),
(17, 'arrondi_precision', 'Précision d’arrondi (décimales)', '2', 'number', NULL, NULL),
(18, 'compte_salaire_brut', 'Compte salaires bruts (débit)', '6411', 'string', NULL, NULL),
(19, 'compte_charges_patronales', 'Compte charges patronales (débit)', '6451', 'string', NULL, NULL),
(20, 'compte_dettes_salaires', 'Compte dettes au personnel (crédit)', '421', 'string', NULL, NULL),
(21, 'compte_impots_salaires', 'Compte impôts & retenues salarié (crédit)', '4321', 'string', NULL, NULL),
(22, 'compte_tresorerie', 'Compte trésorerie paiement salaires', '5011', 'string', NULL, NULL),
(23, 'deduire_conge_non_paye', 'Déduire les congés non payés du bulletin', '1', 'boolean', NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `parametres_systeme`
--

CREATE TABLE `parametres_systeme` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cle` varchar(100) NOT NULL,
  `valeur` text DEFAULT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `participations_formations`
--

CREATE TABLE `participations_formations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `formation_id` bigint(20) UNSIGNED NOT NULL,
  `employe_id` bigint(20) UNSIGNED NOT NULL,
  `statut` varchar(20) NOT NULL DEFAULT 'INSCRIT',
  `certificat_document_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `periodes_paie`
--

CREATE TABLE `periodes_paie` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `periode` varchar(20) NOT NULL,
  `libelle` varchar(100) DEFAULT NULL,
  `date_debut` date DEFAULT NULL,
  `date_fin` date DEFAULT NULL,
  `statut` varchar(20) NOT NULL DEFAULT 'BROUILLON',
  `date_calcul` timestamp NULL DEFAULT NULL,
  `date_validation` timestamp NULL DEFAULT NULL,
  `date_paiement` timestamp NULL DEFAULT NULL,
  `date_cloture` timestamp NULL DEFAULT NULL,
  `cree_par` bigint(20) UNSIGNED DEFAULT NULL,
  `valide_par` bigint(20) UNSIGNED DEFAULT NULL,
  `total_brut` decimal(18,2) NOT NULL DEFAULT 0.00,
  `total_charges_patronales` decimal(18,2) NOT NULL DEFAULT 0.00,
  `total_net` decimal(18,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `guard_name` varchar(26) NOT NULL DEFAULT 'web',
  `code` varchar(100) DEFAULT NULL,
  `module` varchar(50) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `code`, `module`, `description`, `created_at`, `updated_at`) VALUES
(1, 'compabilite.plan-comptable.lister', 'web', 'compabilite.plan-comptable.lister', 'COMPTABILITE', NULL, '2026-08-10 13:27:34', '2026-08-10 13:27:35'),
(2, 'compabilite.plan-comptable.creer', 'web', 'compabilite.plan-comptable.creer', 'COMPTABILITE', NULL, '2026-08-10 13:27:36', '2026-08-10 13:27:36'),
(3, 'compabilite.plan-comptable.modifier', 'web', 'compabilite.plan-comptable.modifier', 'COMPTABILITE', NULL, '2026-08-10 13:27:37', '2026-08-10 13:27:37'),
(4, 'compabilite.plan-comptable.supprimer', 'web', 'compabilite.plan-comptable.supprimer', 'COMPTABILITE', NULL, '2026-08-10 13:27:37', '2026-08-10 13:27:37'),
(5, 'compabilite.ecriture.lister', 'web', 'compabilite.ecriture.lister', 'COMPTABILITE', NULL, '2026-08-10 13:27:37', '2026-08-10 13:27:38'),
(6, 'compabilite.ecriture.creer', 'web', 'compabilite.ecriture.creer', 'COMPTABILITE', NULL, '2026-08-10 13:27:38', '2026-08-10 13:27:39'),
(7, 'compabilite.ecriture.modifier', 'web', 'compabilite.ecriture.modifier', 'COMPTABILITE', NULL, '2026-08-10 13:27:39', '2026-08-10 13:27:39'),
(8, 'compabilite.ecriture.valider', 'web', 'compabilite.ecriture.valider', 'COMPTABILITE', NULL, '2026-08-10 13:27:40', '2026-08-10 13:27:40'),
(9, 'compabilite.ecriture.annuler', 'web', 'compabilite.ecriture.annuler', 'COMPTABILITE', NULL, '2026-08-10 13:27:40', '2026-08-10 13:27:40'),
(10, 'compabilite.ecriture.backdater', 'web', 'compabilite.ecriture.backdater', 'COMPTABILITE', NULL, '2026-08-10 13:27:40', '2026-08-10 13:27:40'),
(11, 'compabilite.ecriture.supprimer', 'web', 'compabilite.ecriture.supprimer', 'COMPTABILITE', NULL, '2026-08-10 13:27:41', '2026-08-10 13:27:41'),
(12, 'compabilite.ecriture.exporter', 'web', 'compabilite.ecriture.exporter', 'COMPTABILITE', NULL, '2026-08-10 13:27:41', '2026-08-10 13:27:42'),
(13, 'compabilite.ecriture.imprimer', 'web', 'compabilite.ecriture.imprimer', 'COMPTABILITE', NULL, '2026-08-10 13:27:42', '2026-08-10 13:27:43'),
(14, 'compabilite.journal.lister', 'web', 'compabilite.journal.lister', 'COMPTABILITE', NULL, '2026-08-10 13:27:43', '2026-08-10 13:27:43'),
(15, 'compabilite.journal.creer', 'web', 'compabilite.journal.creer', 'COMPTABILITE', NULL, '2026-08-10 13:27:43', '2026-08-10 13:27:43'),
(16, 'compabilite.journal.modifier', 'web', 'compabilite.journal.modifier', 'COMPTABILITE', NULL, '2026-08-10 13:27:43', '2026-08-10 13:27:43'),
(17, 'compabilite.exercice.lister', 'web', 'compabilite.exercice.lister', 'COMPTABILITE', NULL, '2026-08-10 13:27:43', '2026-08-10 13:27:44'),
(18, 'compabilite.exercice.creer', 'web', 'compabilite.exercice.creer', 'COMPTABILITE', NULL, '2026-08-10 13:27:44', '2026-08-10 13:27:44'),
(19, 'compabilite.exercice.modifier', 'web', 'compabilite.exercice.modifier', 'COMPTABILITE', NULL, '2026-08-10 13:27:44', '2026-08-10 13:27:44'),
(20, 'compabilite.exercice.supprimer', 'web', 'compabilite.exercice.supprimer', 'COMPTABILITE', NULL, '2026-08-10 13:27:45', '2026-08-10 13:27:45'),
(21, 'compabilite.exercice.cloturer', 'web', 'compabilite.exercice.cloturer', 'COMPTABILITE', NULL, '2026-08-10 13:27:45', '2026-08-10 13:27:45'),
(22, 'compabilite.exercice.reouvrir', 'web', 'compabilite.exercice.reouvrir', 'COMPTABILITE', NULL, '2026-08-10 13:27:45', '2026-08-10 13:27:46'),
(23, 'compabilite.budget.lister', 'web', 'compabilite.budget.lister', 'COMPTABILITE', NULL, '2026-08-10 13:27:46', '2026-08-10 13:27:46'),
(24, 'compabilite.budget.creer', 'web', 'compabilite.budget.creer', 'COMPTABILITE', NULL, '2026-08-10 13:27:46', '2026-08-10 13:27:46'),
(25, 'compabilite.budget.modifier', 'web', 'compabilite.budget.modifier', 'COMPTABILITE', NULL, '2026-08-10 13:27:46', '2026-08-10 13:27:46'),
(26, 'compabilite.tva.lister', 'web', 'compabilite.tva.lister', 'COMPTABILITE', NULL, '2026-08-10 13:27:47', '2026-08-10 13:27:47'),
(27, 'compabilite.tva.declarer', 'web', 'compabilite.tva.declarer', 'COMPTABILITE', NULL, '2026-08-10 13:27:47', '2026-08-10 13:27:47'),
(28, 'compabilite.etat.bilan', 'web', 'compabilite.etat.bilan', 'COMPTABILITE', NULL, '2026-08-10 13:27:48', '2026-08-10 13:27:48'),
(29, 'compabilite.etat.resultat', 'web', 'compabilite.etat.resultat', 'COMPTABILITE', NULL, '2026-08-10 13:27:48', '2026-08-10 13:27:48'),
(30, 'compabilite.etat.flux', 'web', 'compabilite.etat.flux', 'COMPTABILITE', NULL, '2026-08-10 13:27:48', '2026-08-10 13:27:49'),
(31, 'compabilite.etat.balance', 'web', 'compabilite.etat.balance', 'COMPTABILITE', NULL, '2026-08-10 13:27:49', '2026-08-10 13:27:49'),
(32, 'compabilite.etat.grand-livre', 'web', 'compabilite.etat.grand-livre', 'COMPTABILITE', NULL, '2026-08-10 13:27:49', '2026-08-10 13:27:49'),
(33, 'rh.employe.lister', 'web', 'rh.employe.lister', 'RH', NULL, '2026-08-10 13:27:50', '2026-08-10 13:27:50'),
(34, 'rh.employe.creer', 'web', 'rh.employe.creer', 'RH', NULL, '2026-08-10 13:27:50', '2026-08-10 13:27:50'),
(35, 'rh.employe.modifier', 'web', 'rh.employe.modifier', 'RH', NULL, '2026-08-10 13:27:50', '2026-08-10 13:27:50'),
(36, 'rh.employe.supprimer', 'web', 'rh.employe.supprimer', 'RH', NULL, '2026-08-10 13:27:50', '2026-08-10 13:27:51'),
(37, 'rh.departement.lister', 'web', 'rh.departement.lister', 'RH', NULL, '2026-08-10 13:27:51', '2026-08-10 13:27:51'),
(38, 'rh.departement.creer', 'web', 'rh.departement.creer', 'RH', NULL, '2026-08-10 13:27:52', '2026-08-10 13:27:52'),
(39, 'rh.departement.modifier', 'web', 'rh.departement.modifier', 'RH', NULL, '2026-08-10 13:27:52', '2026-08-10 13:27:52'),
(40, 'rh.departement.supprimer', 'web', 'rh.departement.supprimer', 'RH', NULL, '2026-08-10 13:27:53', '2026-08-10 13:27:53'),
(41, 'rh.poste.lister', 'web', 'rh.poste.lister', 'RH', NULL, '2026-08-10 13:27:53', '2026-08-10 13:27:53'),
(42, 'rh.poste.creer', 'web', 'rh.poste.creer', 'RH', NULL, '2026-08-10 13:27:53', '2026-08-10 13:27:54'),
(43, 'rh.poste.modifier', 'web', 'rh.poste.modifier', 'RH', NULL, '2026-08-10 13:27:54', '2026-08-10 13:27:54'),
(44, 'rh.poste.supprimer', 'web', 'rh.poste.supprimer', 'RH', NULL, '2026-08-10 13:27:55', '2026-08-10 13:27:55'),
(45, 'rh.presence.lister', 'web', 'rh.presence.lister', 'RH', NULL, '2026-08-10 13:27:55', '2026-08-10 13:27:55'),
(46, 'rh.presence.valider', 'web', 'rh.presence.valider', 'RH', NULL, '2026-08-10 13:27:55', '2026-08-10 13:27:56'),
(47, 'rh.conge.lister', 'web', 'rh.conge.lister', 'RH', NULL, '2026-08-10 13:27:56', '2026-08-10 13:27:56'),
(48, 'rh.conge.creer', 'web', 'rh.conge.creer', 'RH', NULL, '2026-08-10 13:27:56', '2026-08-10 13:27:56'),
(49, 'rh.conge.valider', 'web', 'rh.conge.valider', 'RH', NULL, '2026-08-10 13:27:56', '2026-08-10 13:27:56'),
(50, 'rh.evaluation.lister', 'web', 'rh.evaluation.lister', 'RH', NULL, '2026-08-10 13:27:57', '2026-08-10 13:27:57'),
(51, 'rh.evaluation.creer', 'web', 'rh.evaluation.creer', 'RH', NULL, '2026-08-10 13:27:58', '2026-08-10 13:27:58'),
(52, 'rh.recrutement.lister', 'web', 'rh.recrutement.lister', 'RH', NULL, '2026-08-10 13:27:59', '2026-08-10 13:27:59'),
(53, 'rh.recrutement.creer', 'web', 'rh.recrutement.creer', 'RH', NULL, '2026-08-10 13:27:59', '2026-08-10 13:27:59'),
(54, 'rh.recrutement.modifier', 'web', 'rh.recrutement.modifier', 'RH', NULL, '2026-08-10 13:28:00', '2026-08-10 13:28:01'),
(55, 'rh.contrat.lister', 'web', 'rh.contrat.lister', 'RH', NULL, '2026-08-10 13:28:01', '2026-08-10 13:28:01'),
(56, 'rh.contrat.creer', 'web', 'rh.contrat.creer', 'RH', NULL, '2026-08-10 13:28:02', '2026-08-10 13:28:02'),
(57, 'rh.contrat.modifier', 'web', 'rh.contrat.modifier', 'RH', NULL, '2026-08-10 13:28:02', '2026-08-10 13:28:03'),
(58, 'rh.contrat.supprimer', 'web', 'rh.contrat.supprimer', 'RH', NULL, '2026-08-10 13:28:03', '2026-08-10 13:28:03'),
(59, 'rh.formation.lister', 'web', 'rh.formation.lister', 'RH', NULL, '2026-08-10 13:28:03', '2026-08-10 13:28:03'),
(60, 'rh.formation.creer', 'web', 'rh.formation.creer', 'RH', NULL, '2026-08-10 13:28:03', '2026-08-10 13:28:04'),
(61, 'rh.formation.modifier', 'web', 'rh.formation.modifier', 'RH', NULL, '2026-08-10 13:28:05', '2026-08-10 13:28:05'),
(62, 'rh.formation.supprimer', 'web', 'rh.formation.supprimer', 'RH', NULL, '2026-08-10 13:28:05', '2026-08-10 13:28:05'),
(63, 'rh.document.lister', 'web', 'rh.document.lister', 'RH', NULL, '2026-08-10 13:28:06', '2026-08-10 13:28:06'),
(64, 'rh.document.creer', 'web', 'rh.document.creer', 'RH', NULL, '2026-08-10 13:28:07', '2026-08-10 13:28:07'),
(65, 'rh.document.modifier', 'web', 'rh.document.modifier', 'RH', NULL, '2026-08-10 13:28:07', '2026-08-10 13:28:07'),
(66, 'rh.document.supprimer', 'web', 'rh.document.supprimer', 'RH', NULL, '2026-08-10 13:28:08', '2026-08-10 13:28:08'),
(67, 'rh.rapport.lister', 'web', 'rh.rapport.lister', 'RH', NULL, '2026-08-10 13:28:08', '2026-08-10 13:28:08'),
(68, 'tresorerie.caisse.lister', 'web', 'tresorerie.caisse.lister', 'TRESORERIE', NULL, '2026-08-10 13:28:09', '2026-08-10 13:28:09'),
(69, 'tresorerie.caisse.creer', 'web', 'tresorerie.caisse.creer', 'TRESORERIE', NULL, '2026-08-10 13:28:10', '2026-08-10 13:28:10'),
(70, 'tresorerie.caisse.modifier', 'web', 'tresorerie.caisse.modifier', 'TRESORERIE', NULL, '2026-08-10 13:28:10', '2026-08-10 13:28:11'),
(71, 'tresorerie.banque.lister', 'web', 'tresorerie.banque.lister', 'TRESORERIE', NULL, '2026-08-10 13:28:11', '2026-08-10 13:28:11'),
(72, 'tresorerie.banque.creer', 'web', 'tresorerie.banque.creer', 'TRESORERIE', NULL, '2026-08-10 13:28:11', '2026-08-10 13:28:11'),
(73, 'tresorerie.banque.modifier', 'web', 'tresorerie.banque.modifier', 'TRESORERIE', NULL, '2026-08-10 13:28:12', '2026-08-10 13:28:12'),
(74, 'tresorerie.mouvement.lister', 'web', 'tresorerie.mouvement.lister', 'TRESORERIE', NULL, '2026-08-10 13:28:12', '2026-08-10 13:28:13'),
(75, 'tresorerie.mouvement.creer', 'web', 'tresorerie.mouvement.creer', 'TRESORERIE', NULL, '2026-08-10 13:28:13', '2026-08-10 13:28:13'),
(76, 'tresorerie.mouvement.valider', 'web', 'tresorerie.mouvement.valider', 'TRESORERIE', NULL, '2026-08-10 13:28:14', '2026-08-10 13:28:15'),
(77, 'tresorerie.bailleur.lister', 'web', 'tresorerie.bailleur.lister', 'TRESORERIE', NULL, '2026-08-10 13:28:15', '2026-08-10 13:28:15'),
(78, 'tresorerie.bailleur.creer', 'web', 'tresorerie.bailleur.creer', 'TRESORERIE', NULL, '2026-08-10 13:28:16', '2026-08-10 13:28:16'),
(79, 'tresorerie.bailleur.modifier', 'web', 'tresorerie.bailleur.modifier', 'TRESORERIE', NULL, '2026-08-10 13:28:16', '2026-08-10 13:28:17'),
(80, 'tresorerie.financement.lister', 'web', 'tresorerie.financement.lister', 'TRESORERIE', NULL, '2026-08-10 13:28:17', '2026-08-10 13:28:17'),
(81, 'tresorerie.financement.creer', 'web', 'tresorerie.financement.creer', 'TRESORERIE', NULL, '2026-08-10 13:28:18', '2026-08-10 13:28:19'),
(82, 'tresorerie.financement.modifier', 'web', 'tresorerie.financement.modifier', 'TRESORERIE', NULL, '2026-08-10 13:28:19', '2026-08-10 13:28:19'),
(83, 'tresorerie.agr.lister', 'web', 'tresorerie.agr.lister', 'TRESORERIE', NULL, '2026-08-10 13:28:19', '2026-08-10 13:28:19'),
(84, 'tresorerie.agr.creer', 'web', 'tresorerie.agr.creer', 'TRESORERIE', NULL, '2026-08-10 13:28:19', '2026-08-10 13:28:19'),
(85, 'tresorerie.agr.modifier', 'web', 'tresorerie.agr.modifier', 'TRESORERIE', NULL, '2026-08-10 13:28:19', '2026-08-10 13:28:19'),
(86, 'immobilisation.lister', 'web', 'immobilisation.lister', 'IMMOBILISATIONS', NULL, '2026-08-10 13:28:20', '2026-08-10 13:28:21'),
(87, 'immobilisation.creer', 'web', 'immobilisation.creer', 'IMMOBILISATIONS', NULL, '2026-08-10 13:28:21', '2026-08-10 13:28:21'),
(88, 'immobilisation.modifier', 'web', 'immobilisation.modifier', 'IMMOBILISATIONS', NULL, '2026-08-10 13:28:21', '2026-08-10 13:28:22'),
(89, 'immobilisation.supprimer', 'web', 'immobilisation.supprimer', 'IMMOBILISATIONS', NULL, '2026-08-10 13:28:22', '2026-08-10 13:28:22'),
(90, 'immobilisation.amortissement.calculer', 'web', 'immobilisation.amortissement.calculer', 'IMMOBILISATIONS', NULL, '2026-08-10 13:28:23', '2026-08-10 13:28:23'),
(91, 'immobilisation.cession.creer', 'web', 'immobilisation.cession.creer', 'IMMOBILISATIONS', NULL, '2026-08-10 13:28:23', '2026-08-10 13:28:23'),
(92, 'immobilisation.affecter', 'web', 'immobilisation.affecter', 'IMMOBILISATIONS', NULL, '2026-08-10 13:28:24', '2026-08-10 13:28:24'),
(93, 'immobilisation.reparer', 'web', 'immobilisation.reparer', 'IMMOBILISATIONS', NULL, '2026-08-10 13:28:24', '2026-08-10 13:28:25'),
(94, 'immobilisation.cession.valider', 'web', 'immobilisation.cession.valider', 'IMMOBILISATIONS', NULL, '2026-08-10 13:28:25', '2026-08-10 13:28:25'),
(95, 'immobilisation.export', 'web', 'immobilisation.export', 'IMMOBILISATIONS', NULL, '2026-08-10 13:28:26', '2026-08-10 13:28:26'),
(96, 'immobilisation.document', 'web', 'immobilisation.document', 'IMMOBILISATIONS', NULL, '2026-08-10 13:28:26', '2026-08-10 13:28:26'),
(97, 'audit.mission.lister', 'web', 'audit.mission.lister', 'AUDIT', NULL, '2026-08-10 13:28:27', '2026-08-10 13:28:27'),
(98, 'audit.mission.creer', 'web', 'audit.mission.creer', 'AUDIT', NULL, '2026-08-10 13:28:27', '2026-08-10 13:28:27'),
(99, 'audit.mission.modifier', 'web', 'audit.mission.modifier', 'AUDIT', NULL, '2026-08-10 13:28:28', '2026-08-10 13:28:28'),
(100, 'audit.controle.lister', 'web', 'audit.controle.lister', 'AUDIT', NULL, '2026-08-10 13:28:28', '2026-08-10 13:28:28'),
(101, 'audit.controle.creer', 'web', 'audit.controle.creer', 'AUDIT', NULL, '2026-08-10 13:28:28', '2026-08-10 13:28:29'),
(102, 'audit.anomalie.lister', 'web', 'audit.anomalie.lister', 'AUDIT', NULL, '2026-08-10 13:28:29', '2026-08-10 13:28:29'),
(103, 'audit.anomalie.creer', 'web', 'audit.anomalie.creer', 'AUDIT', NULL, '2026-08-10 13:28:30', '2026-08-10 13:28:30'),
(104, 'audit.recommandation.lister', 'web', 'audit.recommandation.lister', 'AUDIT', NULL, '2026-08-10 13:28:31', '2026-08-10 13:28:31'),
(105, 'audit.recommandation.creer', 'web', 'audit.recommandation.creer', 'AUDIT', NULL, '2026-08-10 13:28:31', '2026-08-10 13:28:31'),
(106, 'paie.bulletin.lister', 'web', 'paie.bulletin.lister', 'PAIE', NULL, '2026-08-10 13:28:32', '2026-08-10 13:28:32'),
(107, 'paie.bulletin.creer', 'web', 'paie.bulletin.creer', 'PAIE', NULL, '2026-08-10 13:28:33', '2026-08-10 13:28:33'),
(108, 'paie.bulletin.valider', 'web', 'paie.bulletin.valider', 'PAIE', NULL, '2026-08-10 13:28:33', '2026-08-10 13:28:33'),
(109, 'paie.paiement.effectuer', 'web', 'paie.paiement.effectuer', 'PAIE', NULL, '2026-08-10 13:28:33', '2026-08-10 13:28:33'),
(110, 'paie.cloture.ouvrir', 'web', 'paie.cloture.ouvrir', 'PAIE', NULL, '2026-08-10 13:28:34', '2026-08-10 13:28:34'),
(111, 'paie.cloture.fermer', 'web', 'paie.cloture.fermer', 'PAIE', NULL, '2026-08-10 13:28:34', '2026-08-10 13:28:35'),
(112, 'paie.export', 'web', 'paie.export', 'PAIE', NULL, '2026-08-10 13:28:35', '2026-08-10 13:28:35'),
(113, 'parametres.general.modifier', 'web', 'parametres.general.modifier', 'PARAMETRES', NULL, '2026-08-10 13:28:35', '2026-08-10 13:28:36'),
(114, 'parametres.organisation.modifier', 'web', 'parametres.organisation.modifier', 'PARAMETRES', NULL, '2026-08-10 13:28:37', '2026-08-10 13:28:37'),
(115, 'parametres.utilisateur.lister', 'web', 'parametres.utilisateur.lister', 'PARAMETRES', NULL, '2026-08-10 13:28:37', '2026-08-10 13:28:37'),
(116, 'parametres.utilisateur.creer', 'web', 'parametres.utilisateur.creer', 'PARAMETRES', NULL, '2026-08-10 13:28:38', '2026-08-10 13:28:38'),
(117, 'parametres.utilisateur.modifier', 'web', 'parametres.utilisateur.modifier', 'PARAMETRES', NULL, '2026-08-10 13:28:38', '2026-08-10 13:28:39'),
(118, 'parametres.sauvegarde.creer', 'web', 'parametres.sauvegarde.creer', 'PARAMETRES', NULL, '2026-08-10 13:28:39', '2026-08-10 13:28:39'),
(119, 'parametres.audit.consulter', 'web', 'parametres.audit.consulter', 'PARAMETRES', NULL, '2026-08-10 13:28:39', '2026-08-10 13:28:40');

-- --------------------------------------------------------

--
-- Structure de la table `plan_comptable`
--

CREATE TABLE `plan_comptable` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `entite_id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(20) NOT NULL,
  `libelle` varchar(200) NOT NULL,
  `classe` varchar(5) NOT NULL,
  `type_compte` varchar(20) NOT NULL,
  `compte_parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `devise_id` bigint(20) UNSIGNED DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `plan_comptable`
--

INSERT INTO `plan_comptable` (`id`, `entite_id`, `code`, `libelle`, `classe`, `type_compte`, `compte_parent_id`, `devise_id`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, '1', 'Classe 1 - Comptes de Ressources Durables', '1', 'PASSIF', NULL, NULL, 1, '2026-08-10 13:29:36', '2026-08-10 13:29:36'),
(2, 1, '101', 'Capital social', '1', 'PASSIF', 1, NULL, 1, '2026-08-10 13:29:36', '2026-08-10 13:29:36'),
(3, 1, '102', 'Fonds de dotation', '1', 'PASSIF', 1, NULL, 1, '2026-08-10 13:29:36', '2026-08-10 13:29:36'),
(4, 1, '106', 'Réserves', '1', 'PASSIF', 1, NULL, 1, '2026-08-10 13:29:37', '2026-08-10 13:29:37'),
(5, 1, '11', 'Report à nouveau', '1', 'PASSIF', 1, NULL, 1, '2026-08-10 13:29:37', '2026-08-10 13:29:37'),
(6, 1, '12', 'Résultat net', '1', 'PASSIF', 1, NULL, 1, '2026-08-10 13:29:37', '2026-08-10 13:29:37'),
(7, 1, '13', 'Subventions d\'investissement', '1', 'PASSIF', 1, NULL, 1, '2026-08-10 13:29:37', '2026-08-10 13:29:37'),
(8, 1, '14', 'Provisions réglementées et fonds assimilés', '1', 'PASSIF', 1, NULL, 1, '2026-08-10 13:29:37', '2026-08-10 13:29:37'),
(9, 1, '2', 'Classe 2 - Comptes d\'Actifs Immobilisés', '2', 'ACTIF', NULL, NULL, 1, '2026-08-10 13:29:37', '2026-08-10 13:29:37'),
(10, 1, '201', 'Frais de développement', '2', 'ACTIF', 9, NULL, 1, '2026-08-10 13:29:38', '2026-08-10 13:29:38'),
(11, 1, '203', 'Brevets, licences et marques', '2', 'ACTIF', 9, NULL, 1, '2026-08-10 13:29:39', '2026-08-10 13:29:39'),
(12, 1, '21', 'Terrains', '2', 'ACTIF', 9, NULL, 1, '2026-08-10 13:29:39', '2026-08-10 13:29:39'),
(13, 1, '211', 'Terrains nus', '2', 'ACTIF', 12, NULL, 1, '2026-08-10 13:29:39', '2026-08-10 13:29:39'),
(14, 1, '22', 'Constructions', '2', 'ACTIF', 9, NULL, 1, '2026-08-10 13:29:40', '2026-08-10 13:29:40'),
(15, 1, '23', 'Matériels et outillages', '2', 'ACTIF', 9, NULL, 1, '2026-08-10 13:29:40', '2026-08-10 13:29:40'),
(16, 1, '231', 'Matériel et mobilier de bureau', '2', 'ACTIF', 15, NULL, 1, '2026-08-10 13:29:40', '2026-08-10 13:29:40'),
(17, 1, '235', 'Matériel et mobilier informatique', '2', 'ACTIF', 15, NULL, 1, '2026-08-10 13:29:40', '2026-08-10 13:29:40'),
(18, 1, '24', 'Immobilisations corporelles (matériel de transport, ...)', '2', 'ACTIF', 9, NULL, 1, '2026-08-10 13:29:41', '2026-08-10 13:29:41'),
(19, 1, '241', 'Matériel de transport', '2', 'ACTIF', 18, NULL, 1, '2026-08-10 13:29:41', '2026-08-10 13:29:41'),
(20, 1, '25', 'Avances et acomptes versés sur immobilisations', '2', 'ACTIF', 9, NULL, 1, '2026-08-10 13:29:42', '2026-08-10 13:29:42'),
(21, 1, '26', 'Titres de participation et immobilisations financières', '2', 'ACTIF', 9, NULL, 1, '2026-08-10 13:29:42', '2026-08-10 13:29:42'),
(22, 1, '27', 'Créances immobilisées et comptes de liaison', '2', 'ACTIF', 9, NULL, 1, '2026-08-10 13:29:43', '2026-08-10 13:29:43'),
(23, 1, '281', 'Amortissements des immobilisations incorporelles', '2', 'ACTIF', 9, NULL, 1, '2026-08-10 13:29:43', '2026-08-10 13:29:43'),
(24, 1, '282', 'Amortissements du matériel et outillage', '2', 'ACTIF', 9, NULL, 1, '2026-08-10 13:29:43', '2026-08-10 13:29:43'),
(25, 1, '283', 'Amortissements des immobilisations corporelles', '2', 'ACTIF', 9, NULL, 1, '2026-08-10 13:29:44', '2026-08-10 13:29:44'),
(26, 1, '284', 'Amortissements des immobilisations de transport', '2', 'ACTIF', 9, NULL, 1, '2026-08-10 13:29:44', '2026-08-10 13:29:44'),
(27, 1, '291', 'Dépréciations des immobilisations incorporelles', '2', 'ACTIF', 9, NULL, 1, '2026-08-10 13:29:44', '2026-08-10 13:29:44'),
(28, 1, '292', 'Dépréciations des immobilisations corporelles', '2', 'ACTIF', 9, NULL, 1, '2026-08-10 13:29:44', '2026-08-10 13:29:44'),
(29, 1, '3', 'Classe 3 - Comptes de Stocks', '3', 'ACTIF', NULL, NULL, 1, '2026-08-10 13:29:45', '2026-08-10 13:29:45'),
(30, 1, '31', 'Marchandises', '3', 'ACTIF', 29, NULL, 1, '2026-08-10 13:29:45', '2026-08-10 13:29:45'),
(31, 1, '32', 'Matières premières', '3', 'ACTIF', 29, NULL, 1, '2026-08-10 13:29:45', '2026-08-10 13:29:45'),
(32, 1, '33', 'Produits finis', '3', 'ACTIF', 29, NULL, 1, '2026-08-10 13:29:45', '2026-08-10 13:29:45'),
(33, 1, '391', 'Dépréciations des stocks', '3', 'ACTIF', 29, NULL, 1, '2026-08-10 13:29:46', '2026-08-10 13:29:46'),
(34, 1, '4', 'Classe 4 - Comptes de Tiers', '4', 'TIERS', NULL, NULL, 1, '2026-08-10 13:29:47', '2026-08-10 13:29:47'),
(35, 1, '401', 'Fournisseurs', '4', 'TIERS', 34, NULL, 1, '2026-08-10 13:29:47', '2026-08-10 13:29:47'),
(36, 1, '4011', 'Fournisseurs locaux', '4', 'TIERS', 35, NULL, 1, '2026-08-10 13:29:47', '2026-08-10 13:29:47'),
(37, 1, '404', 'Fournisseurs d\'immobilisations', '4', 'TIERS', 34, NULL, 1, '2026-08-10 13:29:47', '2026-08-10 13:29:47'),
(38, 1, '408', 'Fournisseurs, factures non parvenues', '4', 'TIERS', 34, NULL, 1, '2026-08-10 13:29:47', '2026-08-10 13:29:47'),
(39, 1, '41', 'Clients', '4', 'TIERS', 34, NULL, 1, '2026-08-10 13:29:47', '2026-08-10 13:29:47'),
(40, 1, '411', 'Clients', '4', 'TIERS', 39, NULL, 1, '2026-08-10 13:29:47', '2026-08-10 13:29:47'),
(41, 1, '416', 'Clients douteux ou litigieux', '4', 'TIERS', 39, NULL, 1, '2026-08-10 13:29:48', '2026-08-10 13:29:48'),
(42, 1, '42', 'Personnel', '4', 'TIERS', 34, NULL, 1, '2026-08-10 13:29:48', '2026-08-10 13:29:48'),
(43, 1, '421', 'Personnel rémunérations dues', '4', 'TIERS', 42, NULL, 1, '2026-08-10 13:29:48', '2026-08-10 13:29:48'),
(44, 1, '425', 'Personnel avances et acomptes', '4', 'TIERS', 42, NULL, 1, '2026-08-10 13:29:48', '2026-08-10 13:29:48'),
(45, 1, '43', 'Organismes sociaux', '4', 'TIERS', 34, NULL, 1, '2026-08-10 13:29:49', '2026-08-10 13:29:49'),
(46, 1, '431', 'Organismes sociaux cotisations salariales', '4', 'TIERS', 45, NULL, 1, '2026-08-10 13:29:49', '2026-08-10 13:29:49'),
(47, 1, '4311', 'CNSS - part salariale', '4', 'TIERS', 46, NULL, 1, '2026-08-10 13:29:49', '2026-08-10 13:29:49'),
(48, 1, '432', 'Organismes sociaux cotisations patronales', '4', 'TIERS', 45, NULL, 1, '2026-08-10 13:29:50', '2026-08-10 13:29:50'),
(49, 1, '4321', 'CNSS - part patronale', '4', 'TIERS', 48, NULL, 1, '2026-08-10 13:29:51', '2026-08-10 13:29:51'),
(50, 1, '44', 'État', '4', 'TIERS', 34, NULL, 1, '2026-08-10 13:29:51', '2026-08-10 13:29:51'),
(51, 1, '441', 'État - impôts sur les bénéfices', '4', 'TIERS', 50, NULL, 1, '2026-08-10 13:29:51', '2026-08-10 13:29:51'),
(52, 1, '442', 'État - impôts sur traitements et salaires', '4', 'TIERS', 50, NULL, 1, '2026-08-10 13:29:52', '2026-08-10 13:29:52'),
(53, 1, '444', 'État - taxes sur le chiffre d\'affaires', '4', 'TIERS', 50, NULL, 1, '2026-08-10 13:29:52', '2026-08-10 13:29:52'),
(54, 1, '445', 'État - TVA', '4', 'TIERS', 50, NULL, 1, '2026-08-10 13:29:52', '2026-08-10 13:29:52'),
(55, 1, '4451', 'État - TVA collectée', '4', 'TIERS', 54, NULL, 1, '2026-08-10 13:29:53', '2026-08-10 13:29:53'),
(56, 1, '4452', 'État - TVA déductible', '4', 'TIERS', 54, NULL, 1, '2026-08-10 13:29:53', '2026-08-10 13:29:53'),
(57, 1, '4456', 'État - crédit de TVA', '4', 'TIERS', 54, NULL, 1, '2026-08-10 13:29:53', '2026-08-10 13:29:53'),
(58, 1, '447', 'État - autres impôts et taxes', '4', 'TIERS', 50, NULL, 1, '2026-08-10 13:29:53', '2026-08-10 13:29:53'),
(59, 1, '45', 'Associés et fondateurs', '4', 'TIERS', 34, NULL, 1, '2026-08-10 13:29:54', '2026-08-10 13:29:54'),
(60, 1, '46', 'Autres débiteurs et créditeurs', '4', 'TIERS', 34, NULL, 1, '2026-08-10 13:29:54', '2026-08-10 13:29:54'),
(61, 1, '461', 'Autres débiteurs et créditeurs', '4', 'TIERS', 60, NULL, 1, '2026-08-10 13:29:54', '2026-08-10 13:29:54'),
(62, 1, '47', 'Comptes transitoires ou d\'attente', '4', 'TIERS', 34, NULL, 1, '2026-08-10 13:29:55', '2026-08-10 13:29:55'),
(63, 1, '470', 'Comptes d\'attente et comptes de régularisation', '4', 'TIERS', 62, NULL, 1, '2026-08-10 13:29:55', '2026-08-10 13:29:55'),
(64, 1, '47000', 'Compte d\'attente général', '4', 'TIERS', 63, NULL, 1, '2026-08-10 13:29:56', '2026-08-10 13:29:56'),
(65, 1, '49', 'Dépréciations des comptes de tiers', '4', 'TIERS', 34, NULL, 1, '2026-08-10 13:29:56', '2026-08-10 13:29:56'),
(66, 1, '491', 'Dépréciations des comptes clients', '4', 'TIERS', 65, NULL, 1, '2026-08-10 13:29:56', '2026-08-10 13:29:56'),
(67, 1, '5', 'Classe 5 - Comptes de Trésorerie', '5', 'TRESORERIE', NULL, NULL, 1, '2026-08-10 13:29:56', '2026-08-10 13:29:56'),
(68, 1, '501', 'Banques', '5', 'TRESORERIE', 67, NULL, 1, '2026-08-10 13:29:57', '2026-08-10 13:29:57'),
(69, 1, '5011', 'Banque principale', '5', 'TRESORERIE', 68, NULL, 1, '2026-08-10 13:29:57', '2026-08-10 13:29:57'),
(70, 1, '502', 'Caisse', '5', 'TRESORERIE', 67, NULL, 1, '2026-08-10 13:29:58', '2026-08-10 13:29:58'),
(71, 1, '53', 'Titres de placement', '5', 'TRESORERIE', 67, NULL, 1, '2026-08-10 13:29:58', '2026-08-10 13:29:58'),
(72, 1, '54', 'Régies d\'avances et accréditifs', '5', 'TRESORERIE', 67, NULL, 1, '2026-08-10 13:29:58', '2026-08-10 13:29:58'),
(73, 1, '58', 'Virements internes', '5', 'TRESORERIE', 67, NULL, 1, '2026-08-10 13:29:58', '2026-08-10 13:29:58'),
(74, 1, '581', 'Virements de fonds', '5', 'TRESORERIE', 73, NULL, 1, '2026-08-10 13:29:58', '2026-08-10 13:29:58'),
(75, 1, '59', 'Dépréciations des comptes de trésorerie', '5', 'TRESORERIE', 67, NULL, 1, '2026-08-10 13:29:58', '2026-08-10 13:29:58'),
(76, 1, '6', 'Classe 6 - Comptes de Charges', '6', 'CHARGE', NULL, NULL, 1, '2026-08-10 13:29:58', '2026-08-10 13:29:58'),
(77, 1, '60', 'Achats', '6', 'CHARGE', 76, NULL, 1, '2026-08-10 13:29:58', '2026-08-10 13:29:58'),
(78, 1, '601', 'Achats de matières premières', '6', 'CHARGE', 77, NULL, 1, '2026-08-10 13:29:59', '2026-08-10 13:29:59'),
(79, 1, '602', 'Achats de fournitures', '6', 'CHARGE', 77, NULL, 1, '2026-08-10 13:30:00', '2026-08-10 13:30:00'),
(80, 1, '61', 'Transports', '6', 'CHARGE', 76, NULL, 1, '2026-08-10 13:30:00', '2026-08-10 13:30:00'),
(81, 1, '62', 'Services extérieurs', '6', 'CHARGE', 76, NULL, 1, '2026-08-10 13:30:01', '2026-08-10 13:30:01'),
(82, 1, '63', 'Impôts et taxes', '6', 'CHARGE', 76, NULL, 1, '2026-08-10 13:30:01', '2026-08-10 13:30:01'),
(83, 1, '64', 'Charges de personnel', '6', 'CHARGE', 76, NULL, 1, '2026-08-10 13:30:01', '2026-08-10 13:30:01'),
(84, 1, '641', 'Rémunérations du personnel', '6', 'CHARGE', 83, NULL, 1, '2026-08-10 13:30:01', '2026-08-10 13:30:01'),
(85, 1, '6411', 'Salaires bruts', '6', 'CHARGE', 84, NULL, 1, '2026-08-10 13:30:01', '2026-08-10 13:30:01'),
(86, 1, '645', 'Charges sociales', '6', 'CHARGE', 83, NULL, 1, '2026-08-10 13:30:01', '2026-08-10 13:30:01'),
(87, 1, '6451', 'Cotisations sociales (part patronale)', '6', 'CHARGE', 86, NULL, 1, '2026-08-10 13:30:01', '2026-08-10 13:30:01'),
(88, 1, '646', 'Autres charges sociales', '6', 'CHARGE', 83, NULL, 1, '2026-08-10 13:30:01', '2026-08-10 13:30:01'),
(89, 1, '65', 'Frais financiers', '6', 'CHARGE', 76, NULL, 1, '2026-08-10 13:30:02', '2026-08-10 13:30:02'),
(90, 1, '654', 'Valeur comptable des cessions d\'immobilisations', '6', 'CHARGE', 89, NULL, 1, '2026-08-10 13:30:02', '2026-08-10 13:30:02'),
(91, 1, '66', 'Dotations aux amortissements', '6', 'CHARGE', 76, NULL, 1, '2026-08-10 13:30:02', '2026-08-10 13:30:02'),
(92, 1, '661', 'Dotations aux amortissements', '6', 'CHARGE', 91, NULL, 1, '2026-08-10 13:30:02', '2026-08-10 13:30:02'),
(93, 1, '67', 'Dotations aux provisions et dépréciations', '6', 'CHARGE', 76, NULL, 1, '2026-08-10 13:30:03', '2026-08-10 13:30:03'),
(94, 1, '68', 'Charges exceptionnelles', '6', 'CHARGE', 76, NULL, 1, '2026-08-10 13:30:03', '2026-08-10 13:30:03'),
(95, 1, '658', 'Charges diverses de gestion', '6', 'CHARGE', 76, NULL, 1, '2026-08-10 13:30:03', '2026-08-10 13:30:03'),
(96, 1, '7', 'Classe 7 - Comptes de Produits', '7', 'PRODUIT', NULL, NULL, 1, '2026-08-10 13:30:03', '2026-08-10 13:30:03'),
(97, 1, '70', 'Ventes', '7', 'PRODUIT', 96, NULL, 1, '2026-08-10 13:30:03', '2026-08-10 13:30:03'),
(98, 1, '701', 'Ventes de marchandises', '7', 'PRODUIT', 97, NULL, 1, '2026-08-10 13:30:04', '2026-08-10 13:30:04'),
(99, 1, '702', 'Ventes de produits finis', '7', 'PRODUIT', 97, NULL, 1, '2026-08-10 13:30:05', '2026-08-10 13:30:05'),
(100, 1, '71', 'Subventions et dons', '7', 'PRODUIT', 96, NULL, 1, '2026-08-10 13:30:05', '2026-08-10 13:30:05'),
(101, 1, '711', 'Subventions d\'exploitation (bailleurs de fonds)', '7', 'PRODUIT', 100, NULL, 1, '2026-08-10 13:30:05', '2026-08-10 13:30:05'),
(102, 1, '712', 'Dons et legs', '7', 'PRODUIT', 100, NULL, 1, '2026-08-10 13:30:05', '2026-08-10 13:30:05'),
(103, 1, '72', 'Production stockée', '7', 'PRODUIT', 96, NULL, 1, '2026-08-10 13:30:05', '2026-08-10 13:30:05'),
(104, 1, '73', 'Produits financiers', '7', 'PRODUIT', 96, NULL, 1, '2026-08-10 13:30:05', '2026-08-10 13:30:05'),
(105, 1, '75', 'Produits exceptionnels', '7', 'PRODUIT', 96, NULL, 1, '2026-08-10 13:30:05', '2026-08-10 13:30:05'),
(106, 1, '754', 'Produits des cessions d\'immobilisations', '7', 'PRODUIT', 105, NULL, 1, '2026-08-10 13:30:06', '2026-08-10 13:30:06'),
(107, 1, '758', 'Produits divers de gestion', '7', 'PRODUIT', 105, NULL, 1, '2026-08-10 13:30:06', '2026-08-10 13:30:06'),
(108, 1, '77', 'Transferts de charges', '7', 'PRODUIT', 96, NULL, 1, '2026-08-10 13:30:07', '2026-08-10 13:30:07'),
(109, 1, '8', 'Classe 8 - Comptes de Résultats', '8', 'PASSIF', NULL, NULL, 1, '2026-08-10 13:30:07', '2026-08-10 13:30:07'),
(110, 1, '81', 'Résultat de l\'exercice', '8', 'PASSIF', 109, NULL, 1, '2026-08-10 13:30:07', '2026-08-10 13:30:07'),
(111, 1, '82', 'Résultat à nouveau', '8', 'PASSIF', 109, NULL, 1, '2026-08-10 13:30:07', '2026-08-10 13:30:07');

-- --------------------------------------------------------

--
-- Structure de la table `postes`
--

CREATE TABLE `postes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `titre` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `departement_id` bigint(20) UNSIGNED DEFAULT NULL,
  `salaire_base` decimal(18,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `posting_lines`
--

CREATE TABLE `posting_lines` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `financial_posting_id` bigint(20) UNSIGNED NOT NULL,
  `account_id` bigint(20) UNSIGNED DEFAULT NULL,
  `plan_comptable_id` bigint(20) UNSIGNED DEFAULT NULL,
  `debit` decimal(18,2) NOT NULL DEFAULT 0.00,
  `credit` decimal(18,2) NOT NULL DEFAULT 0.00,
  `libelle` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `ordre` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `posting_rules`
--

CREATE TABLE `posting_rules` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(50) NOT NULL,
  `libelle` varchar(200) NOT NULL,
  `module` varchar(50) NOT NULL,
  `evenement` varchar(100) NOT NULL,
  `journal_code` varchar(20) NOT NULL,
  `debit_account_code` varchar(20) DEFAULT NULL,
  `credit_account_code` varchar(20) DEFAULT NULL,
  `debit_selector` varchar(50) DEFAULT NULL,
  `credit_selector` varchar(50) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `requires_budget_check` tinyint(1) NOT NULL DEFAULT 0,
  `requires_balance_check` tinyint(1) NOT NULL DEFAULT 0,
  `requires_approval` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `posting_rules`
--

INSERT INTO `posting_rules` (`id`, `code`, `libelle`, `module`, `evenement`, `journal_code`, `debit_account_code`, `credit_account_code`, `debit_selector`, `credit_selector`, `description`, `requires_budget_check`, `requires_balance_check`, `requires_approval`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'PAIE_PAIEMENT_CAISSE', 'Paiement des salaires en espèces', 'PAIE', 'Paiement salaires en espèces', 'CAISSE', '421', '502', NULL, NULL, 'Décaissement des salaires payés en espèces (débite la dette salariale 421, crédite la caisse 502).', 0, 1, 0, 1, '2026-08-10 13:27:34', '2026-08-10 13:27:34'),
(2, 'TRES_ENC_CAISSE', 'Encaissement en caisse', 'TRESORERIE', 'encaissement.caisse', 'CAISSE', '502', '758', NULL, NULL, NULL, 0, 0, 0, 1, '2026-08-10 13:30:28', '2026-08-10 13:30:28'),
(3, 'TRES_ENC_BANQUE', 'Encaissement en banque', 'TRESORERIE', 'encaissement.banque', 'BQ', '5011', '758', NULL, NULL, NULL, 0, 0, 0, 1, '2026-08-10 13:30:29', '2026-08-10 13:30:29'),
(4, 'TRES_DEC_CAISSE', 'Décaissement en caisse', 'TRESORERIE', 'decaissement.caisse', 'CAISSE', '602', '502', NULL, NULL, NULL, 1, 1, 1, 1, '2026-08-10 13:30:29', '2026-08-10 13:30:29'),
(5, 'TRES_DEC_BANQUE', 'Décaissement en banque', 'TRESORERIE', 'decaissement.banque', 'BQ', '602', '5011', NULL, NULL, NULL, 1, 1, 1, 1, '2026-08-10 13:30:29', '2026-08-10 13:30:29'),
(6, 'TRES_VIREMENT_SORTIE', 'Virement sortant', 'TRESORERIE', 'virement.sortie', 'BQ', '581', '502', NULL, NULL, NULL, 0, 1, 1, 1, '2026-08-10 13:30:29', '2026-08-10 13:30:29'),
(7, 'TRES_VIREMENT_ENTREE', 'Virement entrant', 'TRESORERIE', 'virement.entree', 'BQ', '5011', '581', NULL, NULL, NULL, 0, 0, 0, 1, '2026-08-10 13:30:30', '2026-08-10 13:30:30'),
(8, 'FIN_RECEPTION', 'Réception de financement', 'FINANCEMENT', 'financement.recu', 'FIN', '5011', '711', NULL, NULL, NULL, 0, 0, 0, 1, '2026-08-10 13:30:31', '2026-08-10 13:30:31'),
(9, 'FIN_RECEPTION_CAISSE', 'Réception de financement en caisse', 'FINANCEMENT', 'financement.recu.caisse', 'FIN', '502', '711', NULL, NULL, NULL, 0, 0, 0, 1, '2026-08-10 13:30:31', '2026-08-10 13:30:31'),
(10, 'FIN_TRANCHE', 'Réception de tranche de financement', 'FINANCEMENT', 'tranche.recue', 'FIN', '5011', '711', NULL, NULL, NULL, 0, 0, 0, 1, '2026-08-10 13:30:31', '2026-08-10 13:30:31'),
(11, 'FIN_TRANCHE_CAISSE', 'Tranche de financement en caisse', 'FINANCEMENT', 'tranche.recue.caisse', 'FIN', '502', '711', NULL, NULL, NULL, 0, 0, 0, 1, '2026-08-10 13:30:31', '2026-08-10 13:30:31'),
(12, 'AGR_VENTE_BANQUE', 'Vente AGR (Banque)', 'AGR', 'vente.agr.banque', 'AGR', '5011', '701', NULL, NULL, NULL, 0, 0, 0, 1, '2026-08-10 13:30:31', '2026-08-10 13:30:31'),
(13, 'AGR_VENTE_CAISSE', 'Vente AGR (Caisse)', 'AGR', 'vente.agr.caisse', 'AGR', '502', '701', NULL, NULL, NULL, 0, 0, 0, 1, '2026-08-10 13:30:32', '2026-08-10 13:30:32'),
(14, 'PAIE_BRUT', 'Comptabilisation paie brute', 'PAIE', 'paie.brut', 'PAIE', '6411', '421', NULL, NULL, NULL, 1, 0, 1, 1, '2026-08-10 13:30:32', '2026-08-10 13:30:32'),
(15, 'PAIE_CHARGES', 'Charges sociales paie', 'PAIE', 'paie.charges', 'PAIE', '6451', '4321', NULL, NULL, NULL, 1, 0, 1, 1, '2026-08-10 13:30:33', '2026-08-10 13:30:33'),
(16, 'PAIE_PAIEMENT', 'Paiement des salaires', 'PAIE', 'paie.paiement', 'BQ', '421', '5011', NULL, NULL, NULL, 1, 1, 1, 1, '2026-08-10 13:30:33', '2026-08-10 13:30:33'),
(17, 'IMMO_ACQUISITION', 'Acquisition d\'immobilisation', 'IMMOBILISATION', 'immobilisation.acquisition', 'ACQ', '231', '5011', NULL, NULL, NULL, 1, 1, 1, 1, '2026-08-10 13:30:33', '2026-08-10 13:30:33'),
(18, 'IMMO_ACQUISITION_CAISSE', 'Acquisition immo (Caisse)', 'IMMOBILISATION', 'immobilisation.acquisition.caisse', 'ACQ', '231', '502', NULL, NULL, NULL, 1, 1, 1, 1, '2026-08-10 13:30:34', '2026-08-10 13:30:34'),
(19, 'IMMO_AMORTISSEMENT', 'Dotation aux amortissements', 'IMMOBILISATION', 'immobilisation.amortissement', 'ACQ', '661', '281', NULL, NULL, NULL, 0, 0, 1, 1, '2026-08-10 13:30:34', '2026-08-10 13:30:34'),
(20, 'IMMO_CESSION', 'Cession d\'immobilisation', 'IMMOBILISATION', 'immobilisation.cession', 'ACQ', '5011', '231', NULL, NULL, NULL, 0, 0, 1, 1, '2026-08-10 13:30:34', '2026-08-10 13:30:34'),
(21, 'ADJ_ENTREE', 'Ajustement entrée de fonds', 'TRESORERIE', 'ajustement.entree', 'ADJ', '502', '758', NULL, NULL, NULL, 0, 0, 1, 1, '2026-08-10 13:30:34', '2026-08-10 13:30:34'),
(22, 'ADJ_SORTIE', 'Ajustement sortie de fonds', 'TRESORERIE', 'ajustement.sortie', 'ADJ', '658', '502', NULL, NULL, NULL, 1, 1, 1, 1, '2026-08-10 13:30:34', '2026-08-10 13:30:34');

-- --------------------------------------------------------

--
-- Structure de la table `presences`
--

CREATE TABLE `presences` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employe_id` bigint(20) UNSIGNED NOT NULL,
  `date_jour` date NOT NULL,
  `heure_arrivee` time DEFAULT NULL,
  `heure_depart` time DEFAULT NULL,
  `heures_sup` decimal(5,2) DEFAULT NULL,
  `statut` varchar(20) NOT NULL DEFAULT 'PRESENT',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `previsions_tresorerie`
--

CREATE TABLE `previsions_tresorerie` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `entite_id` bigint(20) UNSIGNED NOT NULL,
  `periode` varchar(20) NOT NULL,
  `categorie` varchar(100) DEFAULT NULL,
  `montant_prevu` decimal(18,2) DEFAULT NULL,
  `montant_reel` decimal(18,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `primes`
--

CREATE TABLE `primes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employe_id` bigint(20) UNSIGNED NOT NULL,
  `type_prime` varchar(100) DEFAULT NULL,
  `montant` decimal(18,2) DEFAULT NULL,
  `periode` varchar(20) DEFAULT NULL,
  `motif` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `recommandations`
--

CREATE TABLE `recommandations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `mission_id` bigint(20) UNSIGNED NOT NULL,
  `anomalie_id` bigint(20) UNSIGNED DEFAULT NULL,
  `description` text NOT NULL,
  `responsable_id` bigint(20) UNSIGNED DEFAULT NULL,
  `delai_echeance` date DEFAULT NULL,
  `statut` varchar(20) NOT NULL DEFAULT 'A_TRAITER',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `recrutements`
--

CREATE TABLE `recrutements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `poste_id` bigint(20) UNSIGNED NOT NULL,
  `titre_offre` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `date_publication` date DEFAULT NULL,
  `date_cloture` date DEFAULT NULL,
  `statut` varchar(20) NOT NULL DEFAULT 'OUVERT',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `risques`
--

CREATE TABLE `risques` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `mission_id` bigint(20) UNSIGNED NOT NULL,
  `description` text DEFAULT NULL,
  `categorie_risque` varchar(50) DEFAULT NULL,
  `probabilite` varchar(20) DEFAULT NULL,
  `impact` varchar(20) DEFAULT NULL,
  `niveau_global` varchar(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `guard_name` varchar(26) NOT NULL DEFAULT 'web',
  `code` varchar(50) DEFAULT NULL,
  `nom` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `niveau_hierarchique` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `code`, `nom`, `description`, `niveau_hierarchique`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'SUPER_ADMIN', 'web', 'SUPER_ADMIN', 'Super Administrateur', NULL, 100, 1, '2026-08-10 13:28:41', '2026-08-10 13:28:41'),
(2, 'DIRECTEUR_PAYS', 'web', 'DIRECTEUR_PAYS', 'Directeur Pays', NULL, 90, 1, '2026-08-10 13:28:41', '2026-08-10 13:28:41'),
(3, 'DIRECTEUR_FINANCIER', 'web', 'DIRECTEUR_FINANCIER', 'Directeur Financier', NULL, 80, 1, '2026-08-10 13:28:41', '2026-08-10 13:28:42'),
(4, 'COMPTABLE', 'web', 'COMPTABLE', 'Comptable', NULL, 70, 1, '2026-08-10 13:28:42', '2026-08-10 13:28:42'),
(5, 'RH', 'web', 'RH', 'Ressources Humaines', NULL, 60, 1, '2026-08-10 13:28:42', '2026-08-10 13:28:42'),
(6, 'AUDITEUR', 'web', 'AUDITEUR', 'Auditeur', NULL, 50, 1, '2026-08-10 13:28:42', '2026-08-10 13:28:43'),
(7, 'CAISSIER', 'web', 'CAISSIER', 'Caissier', NULL, 40, 1, '2026-08-10 13:28:43', '2026-08-10 13:28:43'),
(8, 'CHEF_PROJET', 'web', 'CHEF_PROJET', 'Chef de Projet', NULL, 30, 1, '2026-08-10 13:28:44', '2026-08-10 13:28:44'),
(9, 'COORDINATEUR', 'web', 'COORDINATEUR', 'Coordinateur', NULL, 20, 1, '2026-08-10 13:28:44', '2026-08-10 13:28:44'),
(10, 'LOGISTICIEN', 'web', 'LOGISTICIEN', 'Logisticien', NULL, 10, 1, '2026-08-10 13:28:44', '2026-08-10 13:28:45'),
(11, 'EMPLOYE', 'web', 'EMPLOYE', 'Employé', NULL, 5, 1, '2026-08-10 13:28:45', '2026-08-10 13:28:45'),
(12, 'PARTENAIRE', 'web', 'PARTENAIRE', 'Partenaire', NULL, 3, 1, '2026-08-10 13:28:45', '2026-08-10 13:28:45'),
(13, 'INVITE', 'web', 'INVITE', 'Invité', NULL, 1, 1, '2026-08-10 13:28:46', '2026-08-10 13:28:46');

-- --------------------------------------------------------

--
-- Structure de la table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(1, 1),
(1, 2),
(1, 3),
(1, 4),
(1, 6),
(2, 1),
(2, 2),
(2, 3),
(2, 4),
(3, 1),
(3, 2),
(3, 3),
(3, 4),
(4, 1),
(4, 2),
(4, 3),
(4, 4),
(5, 1),
(5, 2),
(5, 3),
(5, 4),
(5, 6),
(6, 1),
(6, 2),
(6, 3),
(6, 4),
(7, 1),
(7, 2),
(7, 3),
(7, 4),
(8, 1),
(8, 2),
(8, 3),
(8, 4),
(9, 1),
(9, 2),
(9, 3),
(9, 4),
(10, 1),
(10, 2),
(10, 3),
(10, 4),
(11, 1),
(11, 2),
(11, 3),
(11, 4),
(12, 1),
(12, 2),
(12, 3),
(12, 4),
(13, 1),
(13, 2),
(13, 3),
(13, 4),
(14, 1),
(14, 2),
(14, 3),
(14, 4),
(14, 6),
(15, 1),
(15, 2),
(15, 3),
(15, 4),
(16, 1),
(16, 2),
(16, 3),
(16, 4),
(17, 1),
(17, 2),
(17, 3),
(17, 4),
(18, 1),
(18, 2),
(18, 3),
(18, 4),
(19, 1),
(19, 2),
(19, 3),
(19, 4),
(20, 1),
(20, 2),
(20, 3),
(20, 4),
(21, 1),
(21, 2),
(21, 3),
(21, 4),
(22, 1),
(22, 2),
(22, 3),
(22, 4),
(23, 1),
(23, 2),
(23, 3),
(23, 4),
(23, 8),
(24, 1),
(24, 2),
(24, 3),
(24, 4),
(25, 1),
(25, 2),
(25, 3),
(25, 4),
(26, 1),
(26, 2),
(26, 3),
(26, 4),
(27, 1),
(27, 2),
(27, 3),
(27, 4),
(28, 1),
(28, 2),
(28, 3),
(28, 4),
(28, 8),
(29, 1),
(29, 2),
(29, 3),
(29, 4),
(29, 8),
(30, 1),
(30, 2),
(30, 3),
(30, 4),
(31, 1),
(31, 2),
(31, 3),
(31, 4),
(31, 6),
(32, 1),
(32, 2),
(32, 3),
(32, 4),
(32, 6),
(33, 1),
(33, 2),
(33, 5),
(33, 6),
(33, 8),
(33, 9),
(34, 1),
(34, 2),
(34, 5),
(35, 1),
(35, 2),
(35, 5),
(36, 1),
(36, 2),
(36, 5),
(37, 1),
(37, 2),
(37, 5),
(38, 1),
(38, 2),
(38, 5),
(39, 1),
(39, 2),
(39, 5),
(40, 1),
(40, 2),
(40, 5),
(41, 1),
(41, 2),
(41, 5),
(42, 1),
(42, 2),
(42, 5),
(43, 1),
(43, 2),
(43, 5),
(44, 1),
(44, 2),
(44, 5),
(45, 1),
(45, 2),
(45, 5),
(45, 9),
(45, 11),
(46, 1),
(46, 2),
(46, 5),
(47, 1),
(47, 2),
(47, 5),
(47, 9),
(47, 11),
(48, 1),
(48, 2),
(48, 5),
(48, 9),
(48, 11),
(49, 1),
(49, 2),
(49, 5),
(50, 1),
(50, 2),
(50, 5),
(50, 8),
(50, 11),
(51, 1),
(51, 2),
(51, 5),
(51, 8),
(52, 1),
(52, 2),
(52, 5),
(53, 1),
(53, 2),
(53, 5),
(54, 1),
(54, 2),
(54, 5),
(55, 1),
(55, 2),
(55, 5),
(55, 6),
(56, 1),
(56, 2),
(56, 5),
(57, 1),
(57, 2),
(57, 5),
(58, 1),
(58, 2),
(58, 5),
(59, 1),
(59, 2),
(59, 5),
(60, 1),
(60, 2),
(60, 5),
(61, 1),
(61, 2),
(61, 5),
(62, 1),
(62, 2),
(62, 5),
(63, 1),
(63, 2),
(63, 5),
(63, 6),
(64, 1),
(64, 2),
(64, 5),
(65, 1),
(65, 2),
(65, 5),
(66, 1),
(66, 2),
(66, 5),
(67, 1),
(67, 2),
(67, 5),
(67, 6),
(68, 1),
(68, 2),
(68, 3),
(68, 6),
(68, 7),
(69, 1),
(69, 2),
(69, 3),
(69, 7),
(70, 1),
(70, 2),
(70, 3),
(70, 7),
(71, 1),
(71, 2),
(71, 3),
(71, 6),
(71, 7),
(72, 1),
(72, 2),
(72, 3),
(72, 7),
(73, 1),
(73, 2),
(73, 3),
(73, 7),
(74, 1),
(74, 2),
(74, 3),
(74, 6),
(74, 7),
(75, 1),
(75, 2),
(75, 3),
(75, 7),
(76, 1),
(76, 2),
(76, 3),
(76, 7),
(77, 1),
(77, 2),
(77, 3),
(77, 7),
(77, 12),
(78, 1),
(78, 2),
(78, 3),
(78, 7),
(79, 1),
(79, 2),
(79, 3),
(79, 7),
(80, 1),
(80, 2),
(80, 3),
(80, 7),
(81, 1),
(81, 2),
(81, 3),
(81, 7),
(82, 1),
(82, 2),
(82, 3),
(82, 7),
(83, 1),
(83, 2),
(83, 3),
(83, 7),
(84, 1),
(84, 2),
(84, 3),
(84, 7),
(85, 1),
(85, 2),
(85, 3),
(85, 7),
(86, 1),
(86, 2),
(86, 3),
(86, 6),
(86, 10),
(87, 1),
(87, 2),
(87, 3),
(87, 10),
(88, 1),
(88, 2),
(88, 3),
(88, 10),
(89, 1),
(89, 2),
(89, 3),
(89, 10),
(90, 1),
(90, 2),
(90, 3),
(90, 10),
(91, 1),
(91, 2),
(91, 3),
(91, 10),
(92, 1),
(92, 2),
(92, 3),
(92, 10),
(93, 1),
(93, 2),
(93, 3),
(93, 10),
(94, 1),
(94, 2),
(94, 3),
(94, 10),
(95, 1),
(95, 2),
(95, 3),
(95, 10),
(96, 1),
(96, 2),
(96, 3),
(96, 10),
(97, 1),
(97, 2),
(97, 6),
(98, 1),
(98, 2),
(98, 6),
(99, 1),
(99, 2),
(99, 6),
(100, 1),
(100, 2),
(100, 6),
(101, 1),
(101, 2),
(101, 6),
(102, 1),
(102, 2),
(102, 6),
(103, 1),
(103, 2),
(103, 6),
(104, 1),
(104, 2),
(104, 6),
(105, 1),
(105, 2),
(105, 6),
(106, 1),
(106, 2),
(106, 3),
(106, 6),
(106, 11),
(107, 1),
(107, 2),
(107, 3),
(108, 1),
(108, 2),
(108, 3),
(109, 1),
(109, 2),
(109, 3),
(110, 1),
(110, 2),
(110, 3),
(111, 1),
(111, 2),
(111, 3),
(112, 1),
(112, 2),
(112, 3),
(112, 6),
(113, 1),
(113, 2),
(113, 3),
(114, 1),
(114, 2),
(115, 1),
(115, 2),
(116, 1),
(116, 2),
(117, 1),
(117, 2),
(118, 1),
(118, 2),
(119, 1),
(119, 2),
(119, 3),
(119, 6),
(119, 8),
(119, 9);

-- --------------------------------------------------------

--
-- Structure de la table `rubriques_paie`
--

CREATE TABLE `rubriques_paie` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(20) NOT NULL,
  `libelle` varchar(150) NOT NULL,
  `type_rubrique` varchar(15) NOT NULL,
  `formule` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `sauvegardes_bd`
--

CREATE TABLE `sauvegardes_bd` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `declenchee_par` bigint(20) UNSIGNED DEFAULT NULL,
  `type_sauvegarde` varchar(20) NOT NULL DEFAULT 'MANUELLE',
  `chemin_fichier` varchar(500) DEFAULT NULL,
  `statut` varchar(20) NOT NULL DEFAULT 'EN_COURS',
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `soldes_conges`
--

CREATE TABLE `soldes_conges` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employe_id` bigint(20) UNSIGNED NOT NULL,
  `type_conge_id` bigint(20) UNSIGNED NOT NULL,
  `annee` int(11) NOT NULL,
  `solde_jours` decimal(6,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `taux_tva`
--

CREATE TABLE `taux_tva` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `libelle` varchar(50) DEFAULT NULL,
  `taux` decimal(5,2) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `taux_tva`
--

INSERT INTO `taux_tva` (`id`, `libelle`, `taux`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'TVA normale', 18.00, 1, '2026-08-10 13:30:47', '2026-08-10 13:30:47'),
(2, 'TVA interne', 16.00, 1, '2026-08-10 13:30:47', '2026-08-10 13:30:47'),
(3, 'TVA réduit', 10.00, 0, '2026-08-10 13:30:47', '2026-08-10 13:30:47'),
(4, 'TVA 5%', 5.00, 0, '2026-08-10 13:30:48', '2026-08-10 13:30:48'),
(5, 'TVA importation', 16.00, 1, '2026-08-10 13:30:48', '2026-08-10 13:30:48'),
(6, 'Exonéré', 0.00, 1, '2026-08-10 13:30:48', '2026-08-10 13:30:48');

-- --------------------------------------------------------

--
-- Structure de la table `tranches_financement`
--

CREATE TABLE `tranches_financement` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `financement_id` bigint(20) UNSIGNED NOT NULL,
  `numero_tranche` varchar(50) NOT NULL,
  `montant_prevu` decimal(18,2) NOT NULL,
  `date_prevue` date DEFAULT NULL,
  `montant_recu` decimal(18,2) DEFAULT NULL,
  `date_reception` date DEFAULT NULL,
  `mouvement_id` bigint(20) UNSIGNED DEFAULT NULL,
  `statut` varchar(20) NOT NULL DEFAULT 'ATTENDUE',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `tranches_financement`
--

INSERT INTO `tranches_financement` (`id`, `financement_id`, `numero_tranche`, `montant_prevu`, `date_prevue`, `montant_recu`, `date_reception`, `mouvement_id`, `statut`, `created_at`, `updated_at`) VALUES
(1, 1, 'T01', 80000.00, '2025-11-10', 80000.00, '2025-11-10', NULL, 'debloque', '2026-08-10 13:30:42', '2026-08-10 13:30:42'),
(2, 1, 'T02', 90000.00, '2026-05-10', 90000.00, '2026-05-10', NULL, 'debloque', '2026-08-10 13:30:42', '2026-08-10 13:30:42'),
(3, 1, 'T03', 80000.00, '2027-02-10', NULL, NULL, NULL, 'prevu', '2026-08-10 13:30:43', '2026-08-10 13:30:43'),
(4, 2, 'T01', 60000.00, '2026-03-10', 60000.00, '2026-03-10', NULL, 'debloque', '2026-08-10 13:30:43', '2026-08-10 13:30:43'),
(5, 2, 'T02', 60000.00, '2026-09-10', NULL, NULL, NULL, 'prevu', '2026-08-10 13:30:44', '2026-08-10 13:30:44'),
(6, 2, 'T03', 60000.00, '2027-03-10', NULL, NULL, NULL, 'prevu', '2026-08-10 13:30:44', '2026-08-10 13:30:44'),
(7, 3, 'T01', 50000.00, '2026-05-10', 50000.00, '2026-05-10', NULL, 'debloque', '2026-08-10 13:30:44', '2026-08-10 13:30:44'),
(8, 3, 'T02', 70000.00, '2026-12-10', NULL, NULL, NULL, 'prevu', '2026-08-10 13:30:44', '2026-08-10 13:30:44'),
(9, 4, 'T01', 45000.00, '2026-07-10', 45000.00, '2026-07-10', NULL, 'debloque', '2026-08-10 13:30:46', '2026-08-10 13:30:46'),
(10, 4, 'T02', 50000.00, '2027-01-10', NULL, NULL, NULL, 'prevu', '2026-08-10 13:30:46', '2026-08-10 13:30:46'),
(11, 5, 'T01', 75000.00, '2026-01-10', 75000.00, '2026-01-10', NULL, 'debloque', '2026-08-10 13:30:46', '2026-08-10 13:30:46');

-- --------------------------------------------------------

--
-- Structure de la table `transactions_agr`
--

CREATE TABLE `transactions_agr` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `activite_agr_id` bigint(20) UNSIGNED NOT NULL,
  `date_transaction` date NOT NULL,
  `montant` decimal(18,2) NOT NULL,
  `tiers` varchar(200) DEFAULT NULL,
  `mode_paiement` varchar(30) DEFAULT NULL,
  `mouvement_id` bigint(20) UNSIGNED DEFAULT NULL,
  `statut` varchar(20) NOT NULL DEFAULT 'ENREGISTREE',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `transferts`
--

CREATE TABLE `transferts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `financial_account_source_id` bigint(20) UNSIGNED DEFAULT NULL,
  `financial_account_dest_id` bigint(20) UNSIGNED DEFAULT NULL,
  `reference` varchar(50) NOT NULL,
  `type_transfert` varchar(20) NOT NULL,
  `montant` decimal(18,2) NOT NULL,
  `date_transfert` date NOT NULL,
  `heure_transfert` time DEFAULT NULL,
  `caisse_source_id` bigint(20) UNSIGNED DEFAULT NULL,
  `banque_source_id` bigint(20) UNSIGNED DEFAULT NULL,
  `caisse_dest_id` bigint(20) UNSIGNED DEFAULT NULL,
  `banque_dest_id` bigint(20) UNSIGNED DEFAULT NULL,
  `mouvement_source_id` bigint(20) UNSIGNED DEFAULT NULL,
  `mouvement_dest_id` bigint(20) UNSIGNED DEFAULT NULL,
  `motif` varchar(500) DEFAULT NULL,
  `statut` varchar(20) NOT NULL DEFAULT 'BROUILLON',
  `cree_par` bigint(20) UNSIGNED DEFAULT NULL,
  `valide_par` bigint(20) UNSIGNED DEFAULT NULL,
  `date_validation` timestamp NULL DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `adresse_ip` varchar(45) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `types_conges`
--

CREATE TABLE `types_conges` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nom` varchar(100) NOT NULL,
  `nb_jours_par_an` int(11) DEFAULT NULL,
  `solde_reportable` tinyint(1) NOT NULL DEFAULT 0,
  `paye` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `types_conges`
--

INSERT INTO `types_conges` (`id`, `nom`, `nb_jours_par_an`, `solde_reportable`, `paye`, `created_at`, `updated_at`) VALUES
(1, 'Congé annuel', 24, 1, 1, '2026-08-10 13:30:48', '2026-08-10 13:30:48'),
(2, 'Congé maladie', 90, 0, 1, '2026-08-10 13:30:49', '2026-08-10 13:30:49'),
(3, 'Congé maternité', 98, 0, 1, '2026-08-10 13:30:49', '2026-08-10 13:30:49'),
(4, 'Congé paternité', 10, 0, 1, '2026-08-10 13:30:49', '2026-08-10 13:30:49'),
(5, 'Congé de deuil', 5, 0, 1, '2026-08-10 13:30:50', '2026-08-10 13:30:50'),
(6, 'Congé exceptionnel', 3, 0, 1, '2026-08-10 13:30:50', '2026-08-10 13:30:50'),
(7, 'Congé sans solde', NULL, 0, 1, '2026-08-10 13:30:50', '2026-08-10 13:30:50');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `entite_id` bigint(20) UNSIGNED DEFAULT NULL,
  `matricule` varchar(30) DEFAULT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `telephone` varchar(30) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `mfa_active` tinyint(1) NOT NULL DEFAULT 0,
  `statut` varchar(20) NOT NULL DEFAULT 'ACTIF',
  `derniere_connexion` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `entite_id`, `matricule`, `nom`, `prenom`, `email`, `telephone`, `password`, `remember_token`, `mfa_active`, `statut`, `derniere_connexion`, `created_at`, `updated_at`) VALUES
(1, 1, 'ADMIN-001', 'Administrateur', 'Super', 'admin@apvong.org', NULL, '$2y$12$eiOm4.ALpQfItU/7Je/AXO42ApaoyxaW.WFvaD73hfVwjbsypTrL2', NULL, 0, 'ACTIF', NULL, '2026-08-10 13:29:02', '2026-08-10 13:29:02'),
(2, 1, 'PCD-001', 'Mba', 'Jean', 'pcd@apvong.org', NULL, '$2y$12$AjENHR3dTNT6TaD1M8egK.4LD5Q9cvkO69PSfzGyMBviGtCHXfEPS', NULL, 0, 'ACTIF', NULL, '2026-08-10 13:29:04', '2026-08-10 13:29:04'),
(3, 1, 'DF-001', 'Biyoghe', 'Paul', 'df@apvong.org', NULL, '$2y$12$Wrvrdp4C5LSJzYM/B.4kJ.rFswKg43Pu8dc8GPAygwsuzL8APyE5m', NULL, 0, 'ACTIF', NULL, '2026-08-10 13:29:06', '2026-08-10 13:29:06'),
(4, 1, 'CPT-001', 'Obiang', 'Marie', 'comptable@apvong.org', NULL, '$2y$12$MWujGsa482.jiJXlvwfB6.skgiYdlEWVEHpryc08h92YP9RbVLWGu', NULL, 0, 'ACTIF', NULL, '2026-08-10 13:29:08', '2026-08-10 13:29:08'),
(5, 1, 'TRES-001', 'Meyo', 'Pierre', 'tresorier@apvong.org', NULL, '$2y$12$tBY4ctQV1Oqe4dm7uDkxReomTI.sxLapgBdXtoJ.Dfq7oFQZpcN6C', NULL, 0, 'ACTIF', NULL, '2026-08-10 13:29:10', '2026-08-10 13:29:10'),
(6, 1, 'RH-001', 'Ndong', 'Alice', 'rh@apvong.org', NULL, '$2y$12$B/OExUXWPrquHm2P0xEYfO4ky/MyI9w86ON5DGdNwZy109SxTSAbG', NULL, 0, 'ACTIF', NULL, '2026-08-10 13:29:12', '2026-08-10 13:29:12'),
(7, 1, 'AUD-001', 'Mba', 'Luc', 'auditeur@apvong.org', NULL, '$2y$12$br.T5uiK55NcTidPZmrThOZZSWGEfwT0vZvuPnJuGfJktuu7JdSjO', NULL, 0, 'ACTIF', NULL, '2026-08-10 13:29:14', '2026-08-10 13:29:14'),
(8, 1, 'CP-001', 'Engone', 'Sylvie', 'chefprojet@apvong.org', NULL, '$2y$12$SV3zVQjSXFxygpWpIs5rZOT/wD.MIR7mepgVlfv3mjzV5f6j3PkJm', NULL, 0, 'ACTIF', NULL, '2026-08-10 13:29:16', '2026-08-10 13:29:16'),
(9, 1, 'COORD-001', 'Nguema', 'David', 'coordinateur@apvong.org', NULL, '$2y$12$USEZMcP3.rJtZD0HEWPukeE42jHHllGT7k93X39JS98Imxn1raaOy', NULL, 0, 'ACTIF', NULL, '2026-08-10 13:29:18', '2026-08-10 13:29:18'),
(10, 1, 'LOG-001', 'Bekale', 'Georges', 'logisticien@apvong.org', NULL, '$2y$12$ilvwXsfK3OqXbvdsOfNiKegLxetkxqDel.ZsXPq3BqHYP2iqzBilW', NULL, 0, 'ACTIF', NULL, '2026-08-10 13:29:20', '2026-08-10 13:29:20'),
(11, 1, 'EMP-001', 'Ali', 'Fatima', 'employe@apvong.org', NULL, '$2y$12$FL9eH.mBsK.6azcNlO4oauJP01xt0i/Cj94WMJIFsZQfA36t/vtne', NULL, 0, 'ACTIF', NULL, '2026-08-10 13:29:22', '2026-08-10 13:29:22'),
(12, 1, 'PART-001', 'Mondiale', 'Banque', 'partenaire@apvong.org', NULL, '$2y$12$7Unq2U9s2.HNN8bL.P3qRO9TK93kcllzbc1fwCzvMnSQ8bFeQmbpa', NULL, 0, 'ACTIF', NULL, '2026-08-10 13:29:25', '2026-08-10 13:29:25');

-- --------------------------------------------------------

--
-- Structure de la table `workflow_validations`
--

CREATE TABLE `workflow_validations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `table_cible` varchar(100) NOT NULL,
  `enregistrement_id` bigint(20) NOT NULL,
  `niveau` int(11) NOT NULL DEFAULT 1,
  `role_requis_id` bigint(20) UNSIGNED DEFAULT NULL,
  `statut` varchar(20) NOT NULL DEFAULT 'EN_ATTENTE',
  `valide_par` bigint(20) UNSIGNED DEFAULT NULL,
  `date_validation` timestamp NULL DEFAULT NULL,
  `commentaire` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `accounts`
--
ALTER TABLE `accounts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `accounts_code_unique` (`code`),
  ADD KEY `accounts_account_type_id_foreign` (`account_type_id`),
  ADD KEY `accounts_parent_id_foreign` (`parent_id`);

--
-- Index pour la table `account_types`
--
ALTER TABLE `account_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `account_types_code_unique` (`code`);

--
-- Index pour la table `activites_agr`
--
ALTER TABLE `activites_agr`
  ADD PRIMARY KEY (`id`),
  ADD KEY `activites_agr_entite_id_foreign` (`entite_id`),
  ADD KEY `activites_agr_responsable_id_foreign` (`responsable_id`),
  ADD KEY `activites_agr_type_agr_statut_index` (`type_agr`,`statut`);

--
-- Index pour la table `alertes`
--
ALTER TABLE `alertes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `alertes_destinataire_id_foreign` (`destinataire_id`);

--
-- Index pour la table `amortissements`
--
ALTER TABLE `amortissements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `amortissements_immobilisation_id_foreign` (`immobilisation_id`),
  ADD KEY `amortissements_exercice_id_foreign` (`exercice_id`);

--
-- Index pour la table `anomalies`
--
ALTER TABLE `anomalies`
  ADD PRIMARY KEY (`id`),
  ADD KEY `anomalies_mission_id_foreign` (`mission_id`),
  ADD KEY `anomalies_controle_id_foreign` (`controle_id`),
  ADD KEY `anomalies_statut_index` (`statut`),
  ADD KEY `anomalies_gravite_index` (`gravite`);

--
-- Index pour la table `approvals`
--
ALTER TABLE `approvals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `approvals_approvable_type_approvable_id_index` (`approvable_type`,`approvable_id`),
  ADD KEY `approvals_submitted_by_foreign` (`submitted_by`),
  ADD KEY `approvals_validated_by_foreign` (`validated_by`),
  ADD KEY `approvals_approved_by_foreign` (`approved_by`),
  ADD KEY `approvals_posted_by_foreign` (`posted_by`);

--
-- Index pour la table `assurances`
--
ALTER TABLE `assurances`
  ADD PRIMARY KEY (`id`),
  ADD KEY `assurances_immobilisation_id_foreign` (`immobilisation_id`);

--
-- Index pour la table `audit_trail`
--
ALTER TABLE `audit_trail`
  ADD PRIMARY KEY (`id`),
  ADD KEY `audit_trail_user_id_foreign` (`user_id`),
  ADD KEY `audit_trail_table_cible_enregistrement_id_index` (`table_cible`,`enregistrement_id`);

--
-- Index pour la table `avances_prets`
--
ALTER TABLE `avances_prets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `avances_prets_valide_par_foreign` (`valide_par`),
  ADD KEY `avances_prets_cree_par_foreign` (`cree_par`),
  ADD KEY `avances_prets_employe_id_statut_index` (`employe_id`,`statut`);

--
-- Index pour la table `bailleurs`
--
ALTER TABLE `bailleurs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `bailleurs_code_unique` (`code`);

--
-- Index pour la table `banques`
--
ALTER TABLE `banques`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `banques_code_unique` (`code`),
  ADD KEY `banques_entite_id_foreign` (`entite_id`),
  ADD KEY `banques_devise_id_foreign` (`devise_id`),
  ADD KEY `banques_responsable_id_foreign` (`responsable_id`),
  ADD KEY `banques_projet_id_foreign` (`projet_id`);

--
-- Index pour la table `budgets`
--
ALTER TABLE `budgets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `budgets_compte_id_foreign` (`compte_id`),
  ADD KEY `budgets_departement_id_index` (`departement_id`),
  ADD KEY `budgets_exercice_id_periode_index` (`exercice_id`,`periode`);

--
-- Index pour la table `budget_controls`
--
ALTER TABLE `budget_controls`
  ADD PRIMARY KEY (`id`),
  ADD KEY `budget_controls_financial_posting_id_foreign` (`financial_posting_id`),
  ADD KEY `budget_controls_budget_id_foreign` (`budget_id`),
  ADD KEY `budget_controls_valide_par_foreign` (`valide_par`);

--
-- Index pour la table `bulletins_paie`
--
ALTER TABLE `bulletins_paie`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `bulletins_paie_employe_id_periode_unique` (`employe_id`,`periode`),
  ADD KEY `bulletins_paie_document_id_foreign` (`document_id`),
  ADD KEY `bulletins_paie_statut_index` (`statut`),
  ADD KEY `bulletins_paie_periode_index` (`periode`),
  ADD KEY `bulletins_paie_periode_paie_id_foreign` (`periode_paie_id`),
  ADD KEY `bulletins_paie_cree_par_foreign` (`cree_par`);

--
-- Index pour la table `caisses`
--
ALTER TABLE `caisses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `caisses_code_unique` (`code`),
  ADD KEY `caisses_entite_id_foreign` (`entite_id`),
  ADD KEY `caisses_responsable_id_foreign` (`responsable_id`),
  ADD KEY `caisses_devise_id_foreign` (`devise_id`),
  ADD KEY `caisses_projet_id_foreign` (`projet_id`);

--
-- Index pour la table `candidats`
--
ALTER TABLE `candidats`
  ADD PRIMARY KEY (`id`),
  ADD KEY `candidats_recrutement_id_foreign` (`recrutement_id`),
  ADD KEY `candidats_cv_document_id_foreign` (`cv_document_id`);

--
-- Index pour la table `categories_immobilisations`
--
ALTER TABLE `categories_immobilisations`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `cessions`
--
ALTER TABLE `cessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cessions_immobilisation_id_foreign` (`immobilisation_id`),
  ADD KEY `cessions_valide_par_foreign` (`valide_par`),
  ADD KEY `cessions_document_id_foreign` (`document_id`),
  ADD KEY `cessions_cree_par_foreign` (`cree_par`);

--
-- Index pour la table `clotures_paie`
--
ALTER TABLE `clotures_paie`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `clotures_paie_periode_unique` (`periode`),
  ADD KEY `clotures_paie_cloture_par_foreign` (`cloture_par`);

--
-- Index pour la table `code_sequences`
--
ALTER TABLE `code_sequences`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code_sequences_entity_scope_key_unique` (`entity`,`scope_key`);

--
-- Index pour la table `conges`
--
ALTER TABLE `conges`
  ADD PRIMARY KEY (`id`),
  ADD KEY `conges_employe_id_foreign` (`employe_id`),
  ADD KEY `conges_type_conge_id_foreign` (`type_conge_id`),
  ADD KEY `conges_valide_par_foreign` (`valide_par`),
  ADD KEY `conges_statut_index` (`statut`);

--
-- Index pour la table `consolidations`
--
ALTER TABLE `consolidations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `consolidations_entite_id_foreign` (`entite_id`);

--
-- Index pour la table `contrats`
--
ALTER TABLE `contrats`
  ADD PRIMARY KEY (`id`),
  ADD KEY `contrats_employe_id_foreign` (`employe_id`),
  ADD KEY `contrats_document_id_foreign` (`document_id`);

--
-- Index pour la table `controles`
--
ALTER TABLE `controles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `controles_mission_id_foreign` (`mission_id`),
  ADD KEY `controles_controleur_id_foreign` (`controleur_id`),
  ADD KEY `controles_date_controle_index` (`date_controle`);

--
-- Index pour la table `dashboards`
--
ALTER TABLE `dashboards`
  ADD PRIMARY KEY (`id`),
  ADD KEY `dashboards_user_id_foreign` (`user_id`);

--
-- Index pour la table `declarations_tva`
--
ALTER TABLE `declarations_tva`
  ADD PRIMARY KEY (`id`),
  ADD KEY `declarations_tva_entite_id_foreign` (`entite_id`),
  ADD KEY `declarations_tva_valide_par_foreign` (`valide_par`);

--
-- Index pour la table `deductions`
--
ALTER TABLE `deductions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `deductions_employe_id_foreign` (`employe_id`);

--
-- Index pour la table `demandes_paiement`
--
ALTER TABLE `demandes_paiement`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `demandes_paiement_reference_unique` (`reference`),
  ADD KEY `demandes_paiement_caisse_id_foreign` (`caisse_id`),
  ADD KEY `demandes_paiement_banque_id_foreign` (`banque_id`),
  ADD KEY `demandes_paiement_mouvement_id_foreign` (`mouvement_id`),
  ADD KEY `demandes_paiement_soumis_par_foreign` (`soumis_par`),
  ADD KEY `demandes_paiement_valide_responsable_par_foreign` (`valide_responsable_par`),
  ADD KEY `demandes_paiement_valide_finance_par_foreign` (`valide_finance_par`),
  ADD KEY `demandes_paiement_valide_direction_par_foreign` (`valide_direction_par`),
  ADD KEY `demandes_paiement_reference_index` (`reference`),
  ADD KEY `demandes_paiement_statut_index` (`statut`),
  ADD KEY `demandes_paiement_projet_id_statut_index` (`projet_id`,`statut`),
  ADD KEY `demandes_paiement_fournisseur_id_index` (`fournisseur_id`),
  ADD KEY `demandes_paiement_employe_id_index` (`employe_id`),
  ADD KEY `demandes_paiement_compte_comptable_id_index` (`compte_comptable_id`),
  ADD KEY `demandes_paiement_date_demande_index` (`date_demande`),
  ADD KEY `demandes_paiement_statut_date_demande_index` (`statut`,`date_demande`),
  ADD KEY `dp_financial_account_idx` (`financial_account_id`,`statut`);

--
-- Index pour la table `demande_paiement_audit`
--
ALTER TABLE `demande_paiement_audit`
  ADD PRIMARY KEY (`id`),
  ADD KEY `demande_paiement_audit_demande_id_foreign` (`demande_id`),
  ADD KEY `demande_paiement_audit_user_id_foreign` (`user_id`);

--
-- Index pour la table `departements`
--
ALTER TABLE `departements`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `departements_code_unique` (`code`),
  ADD KEY `departements_entite_id_foreign` (`entite_id`),
  ADD KEY `departements_responsable_id_foreign` (`responsable_id`);

--
-- Index pour la table `devises`
--
ALTER TABLE `devises`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `devises_code_unique` (`code`);

--
-- Index pour la table `documents`
--
ALTER TABLE `documents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `documents_uploaded_by_foreign` (`uploaded_by`);

--
-- Index pour la table `documents_rh`
--
ALTER TABLE `documents_rh`
  ADD PRIMARY KEY (`id`),
  ADD KEY `documents_rh_employe_id_foreign` (`employe_id`),
  ADD KEY `documents_rh_document_id_foreign` (`document_id`);

--
-- Index pour la table `ecritures_comptables`
--
ALTER TABLE `ecritures_comptables`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ecr_numero_par_journal_unique` (`exercice_id`,`journal_id`,`numero_ecriture`),
  ADD KEY `ecritures_comptables_cree_par_foreign` (`cree_par`),
  ADD KEY `ecritures_comptables_valide_par_foreign` (`valide_par`),
  ADD KEY `ecritures_comptables_statut_index` (`statut`),
  ADD KEY `ecritures_comptables_date_ecriture_index` (`date_ecriture`),
  ADD KEY `ecritures_comptables_updated_by_foreign` (`updated_by`),
  ADD KEY `ecr_module_source_idx` (`module_source`),
  ADD KEY `ecr_date_comptable_idx` (`date_comptable`),
  ADD KEY `ecr_source_idx` (`source_type`,`source_id`),
  ADD KEY `ecr_statut_idx` (`statut`),
  ADD KEY `ecr_journal_idx` (`journal_id`);

--
-- Index pour la table `employes`
--
ALTER TABLE `employes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `employes_matricule_unique` (`matricule`),
  ADD KEY `employes_user_id_foreign` (`user_id`),
  ADD KEY `employes_poste_id_foreign` (`poste_id`),
  ADD KEY `employes_departement_id_foreign` (`departement_id`),
  ADD KEY `employes_statut_index` (`statut`),
  ADD KEY `employes_compte_financier_id_foreign` (`compte_financier_id`);

--
-- Index pour la table `employe_repartitions`
--
ALTER TABLE `employe_repartitions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `employe_repartitions_financement_id_foreign` (`financement_id`),
  ADD KEY `employe_repartitions_cree_par_foreign` (`cree_par`),
  ADD KEY `employe_repartitions_employe_id_date_debut_date_fin_index` (`employe_id`,`date_debut`,`date_fin`);

--
-- Index pour la table `entites`
--
ALTER TABLE `entites`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `entites_code_unique` (`code`);

--
-- Index pour la table `entretiens`
--
ALTER TABLE `entretiens`
  ADD PRIMARY KEY (`id`),
  ADD KEY `entretiens_candidat_id_foreign` (`candidat_id`),
  ADD KEY `entretiens_evaluateur_id_foreign` (`evaluateur_id`);

--
-- Index pour la table `etats_financiers_generes`
--
ALTER TABLE `etats_financiers_generes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `etats_financiers_generes_entite_id_foreign` (`entite_id`),
  ADD KEY `etats_financiers_generes_genere_par_foreign` (`genere_par`),
  ADD KEY `etats_financiers_generes_document_id_foreign` (`document_id`);

--
-- Index pour la table `evaluations`
--
ALTER TABLE `evaluations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `evaluations_employe_id_foreign` (`employe_id`),
  ADD KEY `evaluations_evaluateur_id_foreign` (`evaluateur_id`),
  ADD KEY `evaluations_periode_index` (`periode`);

--
-- Index pour la table `exercices_comptables`
--
ALTER TABLE `exercices_comptables`
  ADD PRIMARY KEY (`id`),
  ADD KEY `exercices_comptables_entite_id_foreign` (`entite_id`),
  ADD KEY `exercices_comptables_cloture_par_foreign` (`cloture_par`);

--
-- Index pour la table `exports`
--
ALTER TABLE `exports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `exports_user_id_foreign` (`user_id`),
  ADD KEY `exports_document_id_foreign` (`document_id`);

--
-- Index pour la table `financements`
--
ALTER TABLE `financements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `financements_entite_id_foreign` (`entite_id`),
  ADD KEY `financements_bailleur_id_foreign` (`bailleur_id`),
  ADD KEY `financements_devise_id_foreign` (`devise_id`),
  ADD KEY `financements_document_id_foreign` (`document_id`),
  ADD KEY `financements_cree_par_foreign` (`cree_par`),
  ADD KEY `financements_statut_index` (`statut`),
  ADD KEY `financements_date_debut_index` (`date_debut`);

--
-- Index pour la table `financial_accounts`
--
ALTER TABLE `financial_accounts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `financial_accounts_code_unique` (`code`),
  ADD KEY `financial_accounts_entite_id_foreign` (`entite_id`),
  ADD KEY `financial_accounts_responsable_id_foreign` (`responsable_id`),
  ADD KEY `financial_accounts_projet_id_foreign` (`projet_id`),
  ADD KEY `financial_accounts_type_statut_index` (`type`,`statut`),
  ADD KEY `financial_accounts_devise_id_type_index` (`devise_id`,`type`),
  ADD KEY `financial_accounts_source_table_source_id_index` (`source_table`,`source_id`);

--
-- Index pour la table `financial_postings`
--
ALTER TABLE `financial_postings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `financial_postings_posting_number_unique` (`posting_number`),
  ADD KEY `financial_postings_posting_rule_id_foreign` (`posting_rule_id`),
  ADD KEY `financial_postings_source_type_source_id_index` (`source_type`,`source_id`),
  ADD KEY `financial_postings_cree_par_foreign` (`cree_par`),
  ADD KEY `financial_postings_valide_par_foreign` (`valide_par`),
  ADD KEY `financial_postings_module_action_index` (`module`,`action`),
  ADD KEY `financial_postings_statut_index` (`statut`),
  ADD KEY `financial_postings_date_operation_index` (`date_operation`),
  ADD KEY `financial_postings_module_statut_date_operation_index` (`module`,`statut`,`date_operation`);

--
-- Index pour la table `fiscal_periods`
--
ALTER TABLE `fiscal_periods`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `fiscal_periods_fiscal_year_id_mois_unique` (`fiscal_year_id`,`mois`),
  ADD KEY `fiscal_periods_cloture_par_foreign` (`cloture_par`);

--
-- Index pour la table `fiscal_years`
--
ALTER TABLE `fiscal_years`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `fiscal_years_annee_unique` (`annee`),
  ADD KEY `fiscal_years_entite_id_foreign` (`entite_id`),
  ADD KEY `fiscal_years_ouvert_par_foreign` (`ouvert_par`),
  ADD KEY `fiscal_years_cloture_par_foreign` (`cloture_par`);

--
-- Index pour la table `formations`
--
ALTER TABLE `formations`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `general_ledger`
--
ALTER TABLE `general_ledger`
  ADD PRIMARY KEY (`id`),
  ADD KEY `general_ledger_created_by_foreign` (`created_by`),
  ADD KEY `general_ledger_account_id_entry_date_index` (`account_id`,`entry_date`),
  ADD KEY `general_ledger_reference_type_reference_id_index` (`reference_type`,`reference_id`),
  ADD KEY `general_ledger_ecriture_id_index` (`ecriture_id`);

--
-- Index pour la table `immobilisations`
--
ALTER TABLE `immobilisations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `immobilisations_code_qr_unique` (`code_qr`),
  ADD KEY `immobilisations_categorie_id_foreign` (`categorie_id`),
  ADD KEY `immobilisations_responsable_id_foreign` (`responsable_id`),
  ADD KEY `immobilisations_statut_index` (`statut`),
  ADD KEY `immobilisations_departement_id_foreign` (`departement_id`),
  ADD KEY `immobilisations_chef_departement_id_foreign` (`chef_departement_id`),
  ADD KEY `immobilisations_employe_affecte_id_foreign` (`employe_affecte_id`),
  ADD KEY `immobilisations_projet_id_foreign` (`projet_id`),
  ADD KEY `immobilisations_bailleur_id_foreign` (`bailleur_id`);

--
-- Index pour la table `immobilisation_affectations`
--
ALTER TABLE `immobilisation_affectations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `immobilisation_affectations_immobilisation_id_foreign` (`immobilisation_id`),
  ADD KEY `immobilisation_affectations_departement_id_foreign` (`departement_id`),
  ADD KEY `immobilisation_affectations_chef_departement_id_foreign` (`chef_departement_id`),
  ADD KEY `immobilisation_affectations_employe_id_foreign` (`employe_id`),
  ADD KEY `immobilisation_affectations_projet_id_foreign` (`projet_id`),
  ADD KEY `immobilisation_affectations_cree_par_foreign` (`cree_par`);

--
-- Index pour la table `immobilisation_historique`
--
ALTER TABLE `immobilisation_historique`
  ADD PRIMARY KEY (`id`),
  ADD KEY `immobilisation_historique_immobilisation_id_foreign` (`immobilisation_id`),
  ADD KEY `immobilisation_historique_user_id_foreign` (`user_id`),
  ADD KEY `immobilisation_historique_document_id_foreign` (`document_id`);

--
-- Index pour la table `journaux`
--
ALTER TABLE `journaux`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `journaux_entite_code_unique` (`entite_id`,`code`),
  ADD KEY `journaux_entite_statut_idx` (`entite_id`,`statut`);

--
-- Index pour la table `kpis`
--
ALTER TABLE `kpis`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `kpi_valeurs`
--
ALTER TABLE `kpi_valeurs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kpi_valeurs_kpi_id_foreign` (`kpi_id`);

--
-- Index pour la table `lignes_bulletin`
--
ALTER TABLE `lignes_bulletin`
  ADD PRIMARY KEY (`id`),
  ADD KEY `lignes_bulletin_bulletin_id_foreign` (`bulletin_id`),
  ADD KEY `lignes_bulletin_rubrique_id_foreign` (`rubrique_id`);

--
-- Index pour la table `lignes_ecritures`
--
ALTER TABLE `lignes_ecritures`
  ADD PRIMARY KEY (`id`),
  ADD KEY `lignes_ecritures_ecriture_id_foreign` (`ecriture_id`),
  ADD KEY `lignes_ecritures_devise_id_foreign` (`devise_id`),
  ADD KEY `lignes_ecritures_compte_id_index` (`compte_id`),
  ADD KEY `le_tiers_idx` (`tiers_type`,`tiers_id`),
  ADD KEY `le_projet_idx` (`projet_id`),
  ADD KEY `le_bailleur_idx` (`bailleur_id`);

--
-- Index pour la table `maintenances`
--
ALTER TABLE `maintenances`
  ADD PRIMARY KEY (`id`),
  ADD KEY `maintenances_immobilisation_id_foreign` (`immobilisation_id`),
  ADD KEY `maintenances_document_id_foreign` (`document_id`),
  ADD KEY `maintenances_cree_par_foreign` (`cree_par`);

--
-- Index pour la table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `missions_audit`
--
ALTER TABLE `missions_audit`
  ADD PRIMARY KEY (`id`),
  ADD KEY `missions_audit_auditeur_id_foreign` (`auditeur_id`),
  ADD KEY `missions_audit_statut_index` (`statut`),
  ADD KEY `missions_audit_date_debut_index` (`date_debut`);

--
-- Index pour la table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Index pour la table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Index pour la table `mouvements_tresorerie`
--
ALTER TABLE `mouvements_tresorerie`
  ADD PRIMARY KEY (`id`),
  ADD KEY `mouvements_tresorerie_ecriture_id_foreign` (`ecriture_id`),
  ADD KEY `mouvements_tresorerie_cree_par_foreign` (`cree_par`),
  ADD KEY `mouvements_tresorerie_valide_par_foreign` (`valide_par`),
  ADD KEY `mvt_caisse_banque_idx` (`caisse_id`,`banque_id`),
  ADD KEY `mouvements_tresorerie_source_module_index` (`source_module`),
  ADD KEY `mouvements_tresorerie_source_type_source_id_index` (`source_type`,`source_id`),
  ADD KEY `mouvements_tresorerie_date_mouvement_statut_type_mouvement_index` (`date_mouvement`,`statut`,`type_mouvement`),
  ADD KEY `mouvements_tresorerie_caisse_id_date_mouvement_index` (`caisse_id`,`date_mouvement`),
  ADD KEY `mouvements_tresorerie_banque_id_date_mouvement_index` (`banque_id`,`date_mouvement`),
  ADD KEY `mouvements_tresorerie_project_id_date_mouvement_index` (`project_id`,`date_mouvement`),
  ADD KEY `mvt_financial_account_idx` (`financial_account_id`),
  ADD KEY `mouvements_tresorerie_financial_account_dest_id_foreign` (`financial_account_dest_id`);

--
-- Index pour la table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_user_id_foreign` (`user_id`);

--
-- Index pour la table `paiements_salaires`
--
ALTER TABLE `paiements_salaires`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `paiements_salaires_bulletin_id_unique` (`bulletin_id`),
  ADD KEY `paiements_salaires_statut_index` (`statut`),
  ADD KEY `paiements_salaires_mode_paiement_index` (`mode_paiement`),
  ADD KEY `paiements_salaires_financial_account_id_foreign` (`financial_account_id`),
  ADD KEY `paiements_salaires_mouvement_id_foreign` (`mouvement_id`),
  ADD KEY `paiements_salaires_employe_id_foreign` (`employe_id`),
  ADD KEY `paiements_salaires_project_id_foreign` (`project_id`),
  ADD KEY `paiements_salaires_cree_par_foreign` (`cree_par`);

--
-- Index pour la table `parametres_paie`
--
ALTER TABLE `parametres_paie`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `parametres_paie_cle_unique` (`cle`);

--
-- Index pour la table `parametres_systeme`
--
ALTER TABLE `parametres_systeme`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `parametres_systeme_cle_unique` (`cle`);

--
-- Index pour la table `participations_formations`
--
ALTER TABLE `participations_formations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `participations_formations_formation_id_foreign` (`formation_id`),
  ADD KEY `participations_formations_employe_id_foreign` (`employe_id`),
  ADD KEY `participations_formations_certificat_document_id_foreign` (`certificat_document_id`);

--
-- Index pour la table `periodes_paie`
--
ALTER TABLE `periodes_paie`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `periodes_paie_periode_unique` (`periode`),
  ADD KEY `periodes_paie_cree_par_foreign` (`cree_par`),
  ADD KEY `periodes_paie_valide_par_foreign` (`valide_par`);

--
-- Index pour la table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_unique` (`name`),
  ADD UNIQUE KEY `permissions_code_unique` (`code`);

--
-- Index pour la table `plan_comptable`
--
ALTER TABLE `plan_comptable`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `plan_comptable_entite_id_code_unique` (`entite_id`,`code`),
  ADD KEY `plan_comptable_compte_parent_id_foreign` (`compte_parent_id`),
  ADD KEY `plan_comptable_devise_id_foreign` (`devise_id`);

--
-- Index pour la table `postes`
--
ALTER TABLE `postes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `postes_departement_id_foreign` (`departement_id`);

--
-- Index pour la table `posting_lines`
--
ALTER TABLE `posting_lines`
  ADD PRIMARY KEY (`id`),
  ADD KEY `posting_lines_financial_posting_id_foreign` (`financial_posting_id`),
  ADD KEY `posting_lines_account_id_index` (`account_id`),
  ADD KEY `posting_lines_plan_comptable_id_foreign` (`plan_comptable_id`);

--
-- Index pour la table `posting_rules`
--
ALTER TABLE `posting_rules`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `posting_rules_code_unique` (`code`);

--
-- Index pour la table `presences`
--
ALTER TABLE `presences`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `presences_employe_id_date_jour_unique` (`employe_id`,`date_jour`),
  ADD KEY `presences_date_jour_index` (`date_jour`),
  ADD KEY `presences_statut_index` (`statut`);

--
-- Index pour la table `previsions_tresorerie`
--
ALTER TABLE `previsions_tresorerie`
  ADD PRIMARY KEY (`id`),
  ADD KEY `previsions_tresorerie_entite_id_foreign` (`entite_id`);

--
-- Index pour la table `primes`
--
ALTER TABLE `primes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `primes_employe_id_foreign` (`employe_id`);

--
-- Index pour la table `recommandations`
--
ALTER TABLE `recommandations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `recommandations_mission_id_foreign` (`mission_id`),
  ADD KEY `recommandations_anomalie_id_foreign` (`anomalie_id`),
  ADD KEY `recommandations_responsable_id_foreign` (`responsable_id`),
  ADD KEY `recommandations_statut_index` (`statut`);

--
-- Index pour la table `recrutements`
--
ALTER TABLE `recrutements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `recrutements_poste_id_foreign` (`poste_id`);

--
-- Index pour la table `risques`
--
ALTER TABLE `risques`
  ADD PRIMARY KEY (`id`),
  ADD KEY `risques_mission_id_foreign` (`mission_id`);

--
-- Index pour la table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_unique` (`name`),
  ADD UNIQUE KEY `roles_code_unique` (`code`);

--
-- Index pour la table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Index pour la table `rubriques_paie`
--
ALTER TABLE `rubriques_paie`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `rubriques_paie_code_unique` (`code`);

--
-- Index pour la table `sauvegardes_bd`
--
ALTER TABLE `sauvegardes_bd`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sauvegardes_bd_declenchee_par_foreign` (`declenchee_par`);

--
-- Index pour la table `soldes_conges`
--
ALTER TABLE `soldes_conges`
  ADD PRIMARY KEY (`id`),
  ADD KEY `soldes_conges_employe_id_foreign` (`employe_id`),
  ADD KEY `soldes_conges_type_conge_id_foreign` (`type_conge_id`);

--
-- Index pour la table `taux_tva`
--
ALTER TABLE `taux_tva`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `tranches_financement`
--
ALTER TABLE `tranches_financement`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tranches_financement_mouvement_id_foreign` (`mouvement_id`),
  ADD KEY `tranches_financement_financement_id_index` (`financement_id`),
  ADD KEY `tranches_financement_statut_index` (`statut`);

--
-- Index pour la table `transactions_agr`
--
ALTER TABLE `transactions_agr`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transactions_agr_mouvement_id_foreign` (`mouvement_id`),
  ADD KEY `transactions_agr_activite_agr_id_index` (`activite_agr_id`),
  ADD KEY `transactions_agr_activite_agr_id_statut_index` (`activite_agr_id`,`statut`);

--
-- Index pour la table `transferts`
--
ALTER TABLE `transferts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `transferts_reference_unique` (`reference`),
  ADD KEY `transferts_banque_source_id_foreign` (`banque_source_id`),
  ADD KEY `transferts_banque_dest_id_foreign` (`banque_dest_id`),
  ADD KEY `transferts_mouvement_source_id_foreign` (`mouvement_source_id`),
  ADD KEY `transferts_mouvement_dest_id_foreign` (`mouvement_dest_id`),
  ADD KEY `transferts_cree_par_foreign` (`cree_par`),
  ADD KEY `transferts_valide_par_foreign` (`valide_par`),
  ADD KEY `transferts_reference_index` (`reference`),
  ADD KEY `transferts_caisse_source_id_banque_source_id_index` (`caisse_source_id`,`banque_source_id`),
  ADD KEY `transferts_caisse_dest_id_banque_dest_id_index` (`caisse_dest_id`,`banque_dest_id`),
  ADD KEY `transferts_date_transfert_index` (`date_transfert`),
  ADD KEY `transferts_statut_index` (`statut`),
  ADD KEY `transferts_financial_account_dest_id_foreign` (`financial_account_dest_id`),
  ADD KEY `trf_financial_account_idx` (`financial_account_source_id`,`financial_account_dest_id`);

--
-- Index pour la table `types_conges`
--
ALTER TABLE `types_conges`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_matricule_unique` (`matricule`),
  ADD KEY `users_entite_id_foreign` (`entite_id`);

--
-- Index pour la table `workflow_validations`
--
ALTER TABLE `workflow_validations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `workflow_validations_valide_par_foreign` (`valide_par`),
  ADD KEY `workflow_validations_role_requis_id_foreign` (`role_requis_id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `accounts`
--
ALTER TABLE `accounts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT pour la table `account_types`
--
ALTER TABLE `account_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `activites_agr`
--
ALTER TABLE `activites_agr`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `alertes`
--
ALTER TABLE `alertes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `amortissements`
--
ALTER TABLE `amortissements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `anomalies`
--
ALTER TABLE `anomalies`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `approvals`
--
ALTER TABLE `approvals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `assurances`
--
ALTER TABLE `assurances`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `audit_trail`
--
ALTER TABLE `audit_trail`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT pour la table `avances_prets`
--
ALTER TABLE `avances_prets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT pour la table `bailleurs`
--
ALTER TABLE `bailleurs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `banques`
--
ALTER TABLE `banques`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `budgets`
--
ALTER TABLE `budgets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `budget_controls`
--
ALTER TABLE `budget_controls`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `bulletins_paie`
--
ALTER TABLE `bulletins_paie`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT pour la table `caisses`
--
ALTER TABLE `caisses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `candidats`
--
ALTER TABLE `candidats`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `categories_immobilisations`
--
ALTER TABLE `categories_immobilisations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `cessions`
--
ALTER TABLE `cessions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `clotures_paie`
--
ALTER TABLE `clotures_paie`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `code_sequences`
--
ALTER TABLE `code_sequences`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT pour la table `conges`
--
ALTER TABLE `conges`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `consolidations`
--
ALTER TABLE `consolidations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `contrats`
--
ALTER TABLE `contrats`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT pour la table `controles`
--
ALTER TABLE `controles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `dashboards`
--
ALTER TABLE `dashboards`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `declarations_tva`
--
ALTER TABLE `declarations_tva`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `deductions`
--
ALTER TABLE `deductions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `demandes_paiement`
--
ALTER TABLE `demandes_paiement`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `demande_paiement_audit`
--
ALTER TABLE `demande_paiement_audit`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `departements`
--
ALTER TABLE `departements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT pour la table `devises`
--
ALTER TABLE `devises`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `documents`
--
ALTER TABLE `documents`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `documents_rh`
--
ALTER TABLE `documents_rh`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `ecritures_comptables`
--
ALTER TABLE `ecritures_comptables`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT pour la table `employes`
--
ALTER TABLE `employes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=71;

--
-- AUTO_INCREMENT pour la table `employe_repartitions`
--
ALTER TABLE `employe_repartitions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=88;

--
-- AUTO_INCREMENT pour la table `entites`
--
ALTER TABLE `entites`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `entretiens`
--
ALTER TABLE `entretiens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `etats_financiers_generes`
--
ALTER TABLE `etats_financiers_generes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `evaluations`
--
ALTER TABLE `evaluations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `exercices_comptables`
--
ALTER TABLE `exercices_comptables`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `exports`
--
ALTER TABLE `exports`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `financements`
--
ALTER TABLE `financements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `financial_accounts`
--
ALTER TABLE `financial_accounts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `financial_postings`
--
ALTER TABLE `financial_postings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT pour la table `fiscal_periods`
--
ALTER TABLE `fiscal_periods`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT pour la table `fiscal_years`
--
ALTER TABLE `fiscal_years`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `formations`
--
ALTER TABLE `formations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `general_ledger`
--
ALTER TABLE `general_ledger`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `immobilisations`
--
ALTER TABLE `immobilisations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `immobilisation_affectations`
--
ALTER TABLE `immobilisation_affectations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `immobilisation_historique`
--
ALTER TABLE `immobilisation_historique`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `journaux`
--
ALTER TABLE `journaux`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT pour la table `kpis`
--
ALTER TABLE `kpis`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `kpi_valeurs`
--
ALTER TABLE `kpi_valeurs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `lignes_bulletin`
--
ALTER TABLE `lignes_bulletin`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=91;

--
-- AUTO_INCREMENT pour la table `lignes_ecritures`
--
ALTER TABLE `lignes_ecritures`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT pour la table `maintenances`
--
ALTER TABLE `maintenances`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=116;

--
-- AUTO_INCREMENT pour la table `missions_audit`
--
ALTER TABLE `missions_audit`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `mouvements_tresorerie`
--
ALTER TABLE `mouvements_tresorerie`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `paiements_salaires`
--
ALTER TABLE `paiements_salaires`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT pour la table `parametres_paie`
--
ALTER TABLE `parametres_paie`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT pour la table `parametres_systeme`
--
ALTER TABLE `parametres_systeme`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `participations_formations`
--
ALTER TABLE `participations_formations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `periodes_paie`
--
ALTER TABLE `periodes_paie`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT pour la table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=120;

--
-- AUTO_INCREMENT pour la table `plan_comptable`
--
ALTER TABLE `plan_comptable`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=112;

--
-- AUTO_INCREMENT pour la table `postes`
--
ALTER TABLE `postes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `posting_lines`
--
ALTER TABLE `posting_lines`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT pour la table `posting_rules`
--
ALTER TABLE `posting_rules`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT pour la table `presences`
--
ALTER TABLE `presences`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `previsions_tresorerie`
--
ALTER TABLE `previsions_tresorerie`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `primes`
--
ALTER TABLE `primes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `recommandations`
--
ALTER TABLE `recommandations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `recrutements`
--
ALTER TABLE `recrutements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `risques`
--
ALTER TABLE `risques`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT pour la table `rubriques_paie`
--
ALTER TABLE `rubriques_paie`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=199;

--
-- AUTO_INCREMENT pour la table `sauvegardes_bd`
--
ALTER TABLE `sauvegardes_bd`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `soldes_conges`
--
ALTER TABLE `soldes_conges`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `taux_tva`
--
ALTER TABLE `taux_tva`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `tranches_financement`
--
ALTER TABLE `tranches_financement`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT pour la table `transactions_agr`
--
ALTER TABLE `transactions_agr`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `transferts`
--
ALTER TABLE `transferts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `types_conges`
--
ALTER TABLE `types_conges`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT pour la table `workflow_validations`
--
ALTER TABLE `workflow_validations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `accounts`
--
ALTER TABLE `accounts`
  ADD CONSTRAINT `accounts_account_type_id_foreign` FOREIGN KEY (`account_type_id`) REFERENCES `account_types` (`id`),
  ADD CONSTRAINT `accounts_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `accounts` (`id`);

--
-- Contraintes pour la table `activites_agr`
--
ALTER TABLE `activites_agr`
  ADD CONSTRAINT `activites_agr_entite_id_foreign` FOREIGN KEY (`entite_id`) REFERENCES `entites` (`id`),
  ADD CONSTRAINT `activites_agr_responsable_id_foreign` FOREIGN KEY (`responsable_id`) REFERENCES `employes` (`id`);

--
-- Contraintes pour la table `alertes`
--
ALTER TABLE `alertes`
  ADD CONSTRAINT `alertes_destinataire_id_foreign` FOREIGN KEY (`destinataire_id`) REFERENCES `users` (`id`);

--
-- Contraintes pour la table `amortissements`
--
ALTER TABLE `amortissements`
  ADD CONSTRAINT `amortissements_exercice_id_foreign` FOREIGN KEY (`exercice_id`) REFERENCES `exercices_comptables` (`id`),
  ADD CONSTRAINT `amortissements_immobilisation_id_foreign` FOREIGN KEY (`immobilisation_id`) REFERENCES `immobilisations` (`id`);

--
-- Contraintes pour la table `anomalies`
--
ALTER TABLE `anomalies`
  ADD CONSTRAINT `anomalies_controle_id_foreign` FOREIGN KEY (`controle_id`) REFERENCES `controles` (`id`),
  ADD CONSTRAINT `anomalies_mission_id_foreign` FOREIGN KEY (`mission_id`) REFERENCES `missions_audit` (`id`);

--
-- Contraintes pour la table `approvals`
--
ALTER TABLE `approvals`
  ADD CONSTRAINT `approvals_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `approvals_posted_by_foreign` FOREIGN KEY (`posted_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `approvals_submitted_by_foreign` FOREIGN KEY (`submitted_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `approvals_validated_by_foreign` FOREIGN KEY (`validated_by`) REFERENCES `users` (`id`);

--
-- Contraintes pour la table `assurances`
--
ALTER TABLE `assurances`
  ADD CONSTRAINT `assurances_immobilisation_id_foreign` FOREIGN KEY (`immobilisation_id`) REFERENCES `immobilisations` (`id`);

--
-- Contraintes pour la table `audit_trail`
--
ALTER TABLE `audit_trail`
  ADD CONSTRAINT `audit_trail_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `avances_prets`
--
ALTER TABLE `avances_prets`
  ADD CONSTRAINT `avances_prets_cree_par_foreign` FOREIGN KEY (`cree_par`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `avances_prets_employe_id_foreign` FOREIGN KEY (`employe_id`) REFERENCES `employes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `avances_prets_valide_par_foreign` FOREIGN KEY (`valide_par`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `banques`
--
ALTER TABLE `banques`
  ADD CONSTRAINT `banques_devise_id_foreign` FOREIGN KEY (`devise_id`) REFERENCES `devises` (`id`),
  ADD CONSTRAINT `banques_entite_id_foreign` FOREIGN KEY (`entite_id`) REFERENCES `entites` (`id`),
  ADD CONSTRAINT `banques_projet_id_foreign` FOREIGN KEY (`projet_id`) REFERENCES `financements` (`id`),
  ADD CONSTRAINT `banques_responsable_id_foreign` FOREIGN KEY (`responsable_id`) REFERENCES `employes` (`id`);

--
-- Contraintes pour la table `budgets`
--
ALTER TABLE `budgets`
  ADD CONSTRAINT `budgets_compte_id_foreign` FOREIGN KEY (`compte_id`) REFERENCES `plan_comptable` (`id`),
  ADD CONSTRAINT `budgets_exercice_id_foreign` FOREIGN KEY (`exercice_id`) REFERENCES `exercices_comptables` (`id`);

--
-- Contraintes pour la table `budget_controls`
--
ALTER TABLE `budget_controls`
  ADD CONSTRAINT `budget_controls_budget_id_foreign` FOREIGN KEY (`budget_id`) REFERENCES `budgets` (`id`),
  ADD CONSTRAINT `budget_controls_financial_posting_id_foreign` FOREIGN KEY (`financial_posting_id`) REFERENCES `financial_postings` (`id`),
  ADD CONSTRAINT `budget_controls_valide_par_foreign` FOREIGN KEY (`valide_par`) REFERENCES `users` (`id`);

--
-- Contraintes pour la table `bulletins_paie`
--
ALTER TABLE `bulletins_paie`
  ADD CONSTRAINT `bulletins_paie_cree_par_foreign` FOREIGN KEY (`cree_par`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `bulletins_paie_document_id_foreign` FOREIGN KEY (`document_id`) REFERENCES `documents` (`id`),
  ADD CONSTRAINT `bulletins_paie_employe_id_foreign` FOREIGN KEY (`employe_id`) REFERENCES `employes` (`id`),
  ADD CONSTRAINT `bulletins_paie_periode_paie_id_foreign` FOREIGN KEY (`periode_paie_id`) REFERENCES `periodes_paie` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `caisses`
--
ALTER TABLE `caisses`
  ADD CONSTRAINT `caisses_devise_id_foreign` FOREIGN KEY (`devise_id`) REFERENCES `devises` (`id`),
  ADD CONSTRAINT `caisses_entite_id_foreign` FOREIGN KEY (`entite_id`) REFERENCES `entites` (`id`),
  ADD CONSTRAINT `caisses_projet_id_foreign` FOREIGN KEY (`projet_id`) REFERENCES `financements` (`id`),
  ADD CONSTRAINT `caisses_responsable_id_foreign` FOREIGN KEY (`responsable_id`) REFERENCES `employes` (`id`);

--
-- Contraintes pour la table `candidats`
--
ALTER TABLE `candidats`
  ADD CONSTRAINT `candidats_cv_document_id_foreign` FOREIGN KEY (`cv_document_id`) REFERENCES `documents` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `candidats_recrutement_id_foreign` FOREIGN KEY (`recrutement_id`) REFERENCES `recrutements` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `cessions`
--
ALTER TABLE `cessions`
  ADD CONSTRAINT `cessions_cree_par_foreign` FOREIGN KEY (`cree_par`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `cessions_document_id_foreign` FOREIGN KEY (`document_id`) REFERENCES `documents` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `cessions_immobilisation_id_foreign` FOREIGN KEY (`immobilisation_id`) REFERENCES `immobilisations` (`id`),
  ADD CONSTRAINT `cessions_valide_par_foreign` FOREIGN KEY (`valide_par`) REFERENCES `users` (`id`);

--
-- Contraintes pour la table `clotures_paie`
--
ALTER TABLE `clotures_paie`
  ADD CONSTRAINT `clotures_paie_cloture_par_foreign` FOREIGN KEY (`cloture_par`) REFERENCES `users` (`id`);

--
-- Contraintes pour la table `conges`
--
ALTER TABLE `conges`
  ADD CONSTRAINT `conges_employe_id_foreign` FOREIGN KEY (`employe_id`) REFERENCES `employes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `conges_type_conge_id_foreign` FOREIGN KEY (`type_conge_id`) REFERENCES `types_conges` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `conges_valide_par_foreign` FOREIGN KEY (`valide_par`) REFERENCES `employes` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `consolidations`
--
ALTER TABLE `consolidations`
  ADD CONSTRAINT `consolidations_entite_id_foreign` FOREIGN KEY (`entite_id`) REFERENCES `entites` (`id`);

--
-- Contraintes pour la table `contrats`
--
ALTER TABLE `contrats`
  ADD CONSTRAINT `contrats_document_id_foreign` FOREIGN KEY (`document_id`) REFERENCES `documents` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `contrats_employe_id_foreign` FOREIGN KEY (`employe_id`) REFERENCES `employes` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `controles`
--
ALTER TABLE `controles`
  ADD CONSTRAINT `controles_controleur_id_foreign` FOREIGN KEY (`controleur_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `controles_mission_id_foreign` FOREIGN KEY (`mission_id`) REFERENCES `missions_audit` (`id`);

--
-- Contraintes pour la table `dashboards`
--
ALTER TABLE `dashboards`
  ADD CONSTRAINT `dashboards_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Contraintes pour la table `declarations_tva`
--
ALTER TABLE `declarations_tva`
  ADD CONSTRAINT `declarations_tva_entite_id_foreign` FOREIGN KEY (`entite_id`) REFERENCES `entites` (`id`),
  ADD CONSTRAINT `declarations_tva_valide_par_foreign` FOREIGN KEY (`valide_par`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `deductions`
--
ALTER TABLE `deductions`
  ADD CONSTRAINT `deductions_employe_id_foreign` FOREIGN KEY (`employe_id`) REFERENCES `employes` (`id`);

--
-- Contraintes pour la table `demandes_paiement`
--
ALTER TABLE `demandes_paiement`
  ADD CONSTRAINT `demandes_paiement_banque_id_foreign` FOREIGN KEY (`banque_id`) REFERENCES `banques` (`id`),
  ADD CONSTRAINT `demandes_paiement_caisse_id_foreign` FOREIGN KEY (`caisse_id`) REFERENCES `caisses` (`id`),
  ADD CONSTRAINT `demandes_paiement_financial_account_id_foreign` FOREIGN KEY (`financial_account_id`) REFERENCES `financial_accounts` (`id`),
  ADD CONSTRAINT `demandes_paiement_mouvement_id_foreign` FOREIGN KEY (`mouvement_id`) REFERENCES `mouvements_tresorerie` (`id`),
  ADD CONSTRAINT `demandes_paiement_projet_id_foreign` FOREIGN KEY (`projet_id`) REFERENCES `financements` (`id`),
  ADD CONSTRAINT `demandes_paiement_soumis_par_foreign` FOREIGN KEY (`soumis_par`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `demandes_paiement_valide_direction_par_foreign` FOREIGN KEY (`valide_direction_par`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `demandes_paiement_valide_finance_par_foreign` FOREIGN KEY (`valide_finance_par`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `demandes_paiement_valide_responsable_par_foreign` FOREIGN KEY (`valide_responsable_par`) REFERENCES `users` (`id`);

--
-- Contraintes pour la table `demande_paiement_audit`
--
ALTER TABLE `demande_paiement_audit`
  ADD CONSTRAINT `demande_paiement_audit_demande_id_foreign` FOREIGN KEY (`demande_id`) REFERENCES `demandes_paiement` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `demande_paiement_audit_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Contraintes pour la table `departements`
--
ALTER TABLE `departements`
  ADD CONSTRAINT `departements_entite_id_foreign` FOREIGN KEY (`entite_id`) REFERENCES `entites` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `departements_responsable_id_foreign` FOREIGN KEY (`responsable_id`) REFERENCES `employes` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `documents`
--
ALTER TABLE `documents`
  ADD CONSTRAINT `documents_uploaded_by_foreign` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `documents_rh`
--
ALTER TABLE `documents_rh`
  ADD CONSTRAINT `documents_rh_document_id_foreign` FOREIGN KEY (`document_id`) REFERENCES `documents` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `documents_rh_employe_id_foreign` FOREIGN KEY (`employe_id`) REFERENCES `employes` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `ecritures_comptables`
--
ALTER TABLE `ecritures_comptables`
  ADD CONSTRAINT `ecritures_comptables_cree_par_foreign` FOREIGN KEY (`cree_par`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `ecritures_comptables_exercice_id_foreign` FOREIGN KEY (`exercice_id`) REFERENCES `exercices_comptables` (`id`),
  ADD CONSTRAINT `ecritures_comptables_journal_id_foreign` FOREIGN KEY (`journal_id`) REFERENCES `journaux` (`id`),
  ADD CONSTRAINT `ecritures_comptables_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `ecritures_comptables_valide_par_foreign` FOREIGN KEY (`valide_par`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `employes`
--
ALTER TABLE `employes`
  ADD CONSTRAINT `employes_compte_financier_id_foreign` FOREIGN KEY (`compte_financier_id`) REFERENCES `financial_accounts` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `employes_departement_id_foreign` FOREIGN KEY (`departement_id`) REFERENCES `departements` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `employes_poste_id_foreign` FOREIGN KEY (`poste_id`) REFERENCES `postes` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `employes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `employe_repartitions`
--
ALTER TABLE `employe_repartitions`
  ADD CONSTRAINT `employe_repartitions_cree_par_foreign` FOREIGN KEY (`cree_par`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `employe_repartitions_employe_id_foreign` FOREIGN KEY (`employe_id`) REFERENCES `employes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `employe_repartitions_financement_id_foreign` FOREIGN KEY (`financement_id`) REFERENCES `financements` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `entretiens`
--
ALTER TABLE `entretiens`
  ADD CONSTRAINT `entretiens_candidat_id_foreign` FOREIGN KEY (`candidat_id`) REFERENCES `candidats` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `entretiens_evaluateur_id_foreign` FOREIGN KEY (`evaluateur_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `etats_financiers_generes`
--
ALTER TABLE `etats_financiers_generes`
  ADD CONSTRAINT `etats_financiers_generes_document_id_foreign` FOREIGN KEY (`document_id`) REFERENCES `documents` (`id`),
  ADD CONSTRAINT `etats_financiers_generes_entite_id_foreign` FOREIGN KEY (`entite_id`) REFERENCES `entites` (`id`),
  ADD CONSTRAINT `etats_financiers_generes_genere_par_foreign` FOREIGN KEY (`genere_par`) REFERENCES `users` (`id`);

--
-- Contraintes pour la table `evaluations`
--
ALTER TABLE `evaluations`
  ADD CONSTRAINT `evaluations_employe_id_foreign` FOREIGN KEY (`employe_id`) REFERENCES `employes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `evaluations_evaluateur_id_foreign` FOREIGN KEY (`evaluateur_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `exercices_comptables`
--
ALTER TABLE `exercices_comptables`
  ADD CONSTRAINT `exercices_comptables_cloture_par_foreign` FOREIGN KEY (`cloture_par`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `exercices_comptables_entite_id_foreign` FOREIGN KEY (`entite_id`) REFERENCES `entites` (`id`);

--
-- Contraintes pour la table `exports`
--
ALTER TABLE `exports`
  ADD CONSTRAINT `exports_document_id_foreign` FOREIGN KEY (`document_id`) REFERENCES `documents` (`id`),
  ADD CONSTRAINT `exports_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Contraintes pour la table `financements`
--
ALTER TABLE `financements`
  ADD CONSTRAINT `financements_bailleur_id_foreign` FOREIGN KEY (`bailleur_id`) REFERENCES `bailleurs` (`id`),
  ADD CONSTRAINT `financements_cree_par_foreign` FOREIGN KEY (`cree_par`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `financements_devise_id_foreign` FOREIGN KEY (`devise_id`) REFERENCES `devises` (`id`),
  ADD CONSTRAINT `financements_document_id_foreign` FOREIGN KEY (`document_id`) REFERENCES `documents` (`id`),
  ADD CONSTRAINT `financements_entite_id_foreign` FOREIGN KEY (`entite_id`) REFERENCES `entites` (`id`);

--
-- Contraintes pour la table `financial_accounts`
--
ALTER TABLE `financial_accounts`
  ADD CONSTRAINT `financial_accounts_devise_id_foreign` FOREIGN KEY (`devise_id`) REFERENCES `devises` (`id`),
  ADD CONSTRAINT `financial_accounts_entite_id_foreign` FOREIGN KEY (`entite_id`) REFERENCES `entites` (`id`),
  ADD CONSTRAINT `financial_accounts_projet_id_foreign` FOREIGN KEY (`projet_id`) REFERENCES `financements` (`id`),
  ADD CONSTRAINT `financial_accounts_responsable_id_foreign` FOREIGN KEY (`responsable_id`) REFERENCES `employes` (`id`);

--
-- Contraintes pour la table `financial_postings`
--
ALTER TABLE `financial_postings`
  ADD CONSTRAINT `financial_postings_cree_par_foreign` FOREIGN KEY (`cree_par`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `financial_postings_posting_rule_id_foreign` FOREIGN KEY (`posting_rule_id`) REFERENCES `posting_rules` (`id`),
  ADD CONSTRAINT `financial_postings_valide_par_foreign` FOREIGN KEY (`valide_par`) REFERENCES `users` (`id`);

--
-- Contraintes pour la table `fiscal_periods`
--
ALTER TABLE `fiscal_periods`
  ADD CONSTRAINT `fiscal_periods_cloture_par_foreign` FOREIGN KEY (`cloture_par`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `fiscal_periods_fiscal_year_id_foreign` FOREIGN KEY (`fiscal_year_id`) REFERENCES `fiscal_years` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `fiscal_years`
--
ALTER TABLE `fiscal_years`
  ADD CONSTRAINT `fiscal_years_cloture_par_foreign` FOREIGN KEY (`cloture_par`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `fiscal_years_entite_id_foreign` FOREIGN KEY (`entite_id`) REFERENCES `entites` (`id`),
  ADD CONSTRAINT `fiscal_years_ouvert_par_foreign` FOREIGN KEY (`ouvert_par`) REFERENCES `users` (`id`);

--
-- Contraintes pour la table `general_ledger`
--
ALTER TABLE `general_ledger`
  ADD CONSTRAINT `general_ledger_account_id_foreign` FOREIGN KEY (`account_id`) REFERENCES `accounts` (`id`),
  ADD CONSTRAINT `general_ledger_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`);

--
-- Contraintes pour la table `immobilisations`
--
ALTER TABLE `immobilisations`
  ADD CONSTRAINT `immobilisations_bailleur_id_foreign` FOREIGN KEY (`bailleur_id`) REFERENCES `bailleurs` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `immobilisations_categorie_id_foreign` FOREIGN KEY (`categorie_id`) REFERENCES `categories_immobilisations` (`id`),
  ADD CONSTRAINT `immobilisations_chef_departement_id_foreign` FOREIGN KEY (`chef_departement_id`) REFERENCES `employes` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `immobilisations_departement_id_foreign` FOREIGN KEY (`departement_id`) REFERENCES `departements` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `immobilisations_employe_affecte_id_foreign` FOREIGN KEY (`employe_affecte_id`) REFERENCES `employes` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `immobilisations_projet_id_foreign` FOREIGN KEY (`projet_id`) REFERENCES `financements` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `immobilisations_responsable_id_foreign` FOREIGN KEY (`responsable_id`) REFERENCES `employes` (`id`);

--
-- Contraintes pour la table `immobilisation_affectations`
--
ALTER TABLE `immobilisation_affectations`
  ADD CONSTRAINT `immobilisation_affectations_chef_departement_id_foreign` FOREIGN KEY (`chef_departement_id`) REFERENCES `employes` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `immobilisation_affectations_cree_par_foreign` FOREIGN KEY (`cree_par`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `immobilisation_affectations_departement_id_foreign` FOREIGN KEY (`departement_id`) REFERENCES `departements` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `immobilisation_affectations_employe_id_foreign` FOREIGN KEY (`employe_id`) REFERENCES `employes` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `immobilisation_affectations_immobilisation_id_foreign` FOREIGN KEY (`immobilisation_id`) REFERENCES `immobilisations` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `immobilisation_affectations_projet_id_foreign` FOREIGN KEY (`projet_id`) REFERENCES `financements` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `immobilisation_historique`
--
ALTER TABLE `immobilisation_historique`
  ADD CONSTRAINT `immobilisation_historique_document_id_foreign` FOREIGN KEY (`document_id`) REFERENCES `documents` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `immobilisation_historique_immobilisation_id_foreign` FOREIGN KEY (`immobilisation_id`) REFERENCES `immobilisations` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `immobilisation_historique_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `journaux`
--
ALTER TABLE `journaux`
  ADD CONSTRAINT `journaux_entite_id_foreign` FOREIGN KEY (`entite_id`) REFERENCES `entites` (`id`);

--
-- Contraintes pour la table `kpi_valeurs`
--
ALTER TABLE `kpi_valeurs`
  ADD CONSTRAINT `kpi_valeurs_kpi_id_foreign` FOREIGN KEY (`kpi_id`) REFERENCES `kpis` (`id`);

--
-- Contraintes pour la table `lignes_bulletin`
--
ALTER TABLE `lignes_bulletin`
  ADD CONSTRAINT `lignes_bulletin_bulletin_id_foreign` FOREIGN KEY (`bulletin_id`) REFERENCES `bulletins_paie` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `lignes_bulletin_rubrique_id_foreign` FOREIGN KEY (`rubrique_id`) REFERENCES `rubriques_paie` (`id`);

--
-- Contraintes pour la table `lignes_ecritures`
--
ALTER TABLE `lignes_ecritures`
  ADD CONSTRAINT `lignes_ecritures_bailleur_id_foreign` FOREIGN KEY (`bailleur_id`) REFERENCES `bailleurs` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `lignes_ecritures_compte_id_foreign` FOREIGN KEY (`compte_id`) REFERENCES `plan_comptable` (`id`),
  ADD CONSTRAINT `lignes_ecritures_devise_id_foreign` FOREIGN KEY (`devise_id`) REFERENCES `devises` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `lignes_ecritures_ecriture_id_foreign` FOREIGN KEY (`ecriture_id`) REFERENCES `ecritures_comptables` (`id`),
  ADD CONSTRAINT `lignes_ecritures_projet_id_foreign` FOREIGN KEY (`projet_id`) REFERENCES `financements` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `maintenances`
--
ALTER TABLE `maintenances`
  ADD CONSTRAINT `maintenances_cree_par_foreign` FOREIGN KEY (`cree_par`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `maintenances_document_id_foreign` FOREIGN KEY (`document_id`) REFERENCES `documents` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `maintenances_immobilisation_id_foreign` FOREIGN KEY (`immobilisation_id`) REFERENCES `immobilisations` (`id`);

--
-- Contraintes pour la table `missions_audit`
--
ALTER TABLE `missions_audit`
  ADD CONSTRAINT `missions_audit_auditeur_id_foreign` FOREIGN KEY (`auditeur_id`) REFERENCES `users` (`id`);

--
-- Contraintes pour la table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `mouvements_tresorerie`
--
ALTER TABLE `mouvements_tresorerie`
  ADD CONSTRAINT `mouvements_tresorerie_banque_id_foreign` FOREIGN KEY (`banque_id`) REFERENCES `banques` (`id`),
  ADD CONSTRAINT `mouvements_tresorerie_caisse_id_foreign` FOREIGN KEY (`caisse_id`) REFERENCES `caisses` (`id`),
  ADD CONSTRAINT `mouvements_tresorerie_cree_par_foreign` FOREIGN KEY (`cree_par`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `mouvements_tresorerie_ecriture_id_foreign` FOREIGN KEY (`ecriture_id`) REFERENCES `ecritures_comptables` (`id`),
  ADD CONSTRAINT `mouvements_tresorerie_financial_account_dest_id_foreign` FOREIGN KEY (`financial_account_dest_id`) REFERENCES `financial_accounts` (`id`),
  ADD CONSTRAINT `mouvements_tresorerie_financial_account_id_foreign` FOREIGN KEY (`financial_account_id`) REFERENCES `financial_accounts` (`id`),
  ADD CONSTRAINT `mouvements_tresorerie_valide_par_foreign` FOREIGN KEY (`valide_par`) REFERENCES `users` (`id`);

--
-- Contraintes pour la table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `paiements_salaires`
--
ALTER TABLE `paiements_salaires`
  ADD CONSTRAINT `paiements_salaires_bulletin_id_foreign` FOREIGN KEY (`bulletin_id`) REFERENCES `bulletins_paie` (`id`),
  ADD CONSTRAINT `paiements_salaires_cree_par_foreign` FOREIGN KEY (`cree_par`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `paiements_salaires_employe_id_foreign` FOREIGN KEY (`employe_id`) REFERENCES `employes` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `paiements_salaires_financial_account_id_foreign` FOREIGN KEY (`financial_account_id`) REFERENCES `financial_accounts` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `paiements_salaires_mouvement_id_foreign` FOREIGN KEY (`mouvement_id`) REFERENCES `mouvements_tresorerie` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `paiements_salaires_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `financements` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `participations_formations`
--
ALTER TABLE `participations_formations`
  ADD CONSTRAINT `participations_formations_certificat_document_id_foreign` FOREIGN KEY (`certificat_document_id`) REFERENCES `documents` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `participations_formations_employe_id_foreign` FOREIGN KEY (`employe_id`) REFERENCES `employes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `participations_formations_formation_id_foreign` FOREIGN KEY (`formation_id`) REFERENCES `formations` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `periodes_paie`
--
ALTER TABLE `periodes_paie`
  ADD CONSTRAINT `periodes_paie_cree_par_foreign` FOREIGN KEY (`cree_par`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `periodes_paie_valide_par_foreign` FOREIGN KEY (`valide_par`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `plan_comptable`
--
ALTER TABLE `plan_comptable`
  ADD CONSTRAINT `plan_comptable_compte_parent_id_foreign` FOREIGN KEY (`compte_parent_id`) REFERENCES `plan_comptable` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `plan_comptable_devise_id_foreign` FOREIGN KEY (`devise_id`) REFERENCES `devises` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `plan_comptable_entite_id_foreign` FOREIGN KEY (`entite_id`) REFERENCES `entites` (`id`);

--
-- Contraintes pour la table `postes`
--
ALTER TABLE `postes`
  ADD CONSTRAINT `postes_departement_id_foreign` FOREIGN KEY (`departement_id`) REFERENCES `departements` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `posting_lines`
--
ALTER TABLE `posting_lines`
  ADD CONSTRAINT `posting_lines_account_id_foreign` FOREIGN KEY (`account_id`) REFERENCES `accounts` (`id`),
  ADD CONSTRAINT `posting_lines_financial_posting_id_foreign` FOREIGN KEY (`financial_posting_id`) REFERENCES `financial_postings` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `posting_lines_plan_comptable_id_foreign` FOREIGN KEY (`plan_comptable_id`) REFERENCES `plan_comptable` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `presences`
--
ALTER TABLE `presences`
  ADD CONSTRAINT `presences_employe_id_foreign` FOREIGN KEY (`employe_id`) REFERENCES `employes` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `previsions_tresorerie`
--
ALTER TABLE `previsions_tresorerie`
  ADD CONSTRAINT `previsions_tresorerie_entite_id_foreign` FOREIGN KEY (`entite_id`) REFERENCES `entites` (`id`);

--
-- Contraintes pour la table `primes`
--
ALTER TABLE `primes`
  ADD CONSTRAINT `primes_employe_id_foreign` FOREIGN KEY (`employe_id`) REFERENCES `employes` (`id`);

--
-- Contraintes pour la table `recommandations`
--
ALTER TABLE `recommandations`
  ADD CONSTRAINT `recommandations_anomalie_id_foreign` FOREIGN KEY (`anomalie_id`) REFERENCES `anomalies` (`id`),
  ADD CONSTRAINT `recommandations_mission_id_foreign` FOREIGN KEY (`mission_id`) REFERENCES `missions_audit` (`id`),
  ADD CONSTRAINT `recommandations_responsable_id_foreign` FOREIGN KEY (`responsable_id`) REFERENCES `users` (`id`);

--
-- Contraintes pour la table `recrutements`
--
ALTER TABLE `recrutements`
  ADD CONSTRAINT `recrutements_poste_id_foreign` FOREIGN KEY (`poste_id`) REFERENCES `postes` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `risques`
--
ALTER TABLE `risques`
  ADD CONSTRAINT `risques_mission_id_foreign` FOREIGN KEY (`mission_id`) REFERENCES `missions_audit` (`id`);

--
-- Contraintes pour la table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `sauvegardes_bd`
--
ALTER TABLE `sauvegardes_bd`
  ADD CONSTRAINT `sauvegardes_bd_declenchee_par_foreign` FOREIGN KEY (`declenchee_par`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `soldes_conges`
--
ALTER TABLE `soldes_conges`
  ADD CONSTRAINT `soldes_conges_employe_id_foreign` FOREIGN KEY (`employe_id`) REFERENCES `employes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `soldes_conges_type_conge_id_foreign` FOREIGN KEY (`type_conge_id`) REFERENCES `types_conges` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `tranches_financement`
--
ALTER TABLE `tranches_financement`
  ADD CONSTRAINT `tranches_financement_financement_id_foreign` FOREIGN KEY (`financement_id`) REFERENCES `financements` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tranches_financement_mouvement_id_foreign` FOREIGN KEY (`mouvement_id`) REFERENCES `mouvements_tresorerie` (`id`);

--
-- Contraintes pour la table `transactions_agr`
--
ALTER TABLE `transactions_agr`
  ADD CONSTRAINT `transactions_agr_activite_agr_id_foreign` FOREIGN KEY (`activite_agr_id`) REFERENCES `activites_agr` (`id`),
  ADD CONSTRAINT `transactions_agr_mouvement_id_foreign` FOREIGN KEY (`mouvement_id`) REFERENCES `mouvements_tresorerie` (`id`);

--
-- Contraintes pour la table `transferts`
--
ALTER TABLE `transferts`
  ADD CONSTRAINT `transferts_banque_dest_id_foreign` FOREIGN KEY (`banque_dest_id`) REFERENCES `banques` (`id`),
  ADD CONSTRAINT `transferts_banque_source_id_foreign` FOREIGN KEY (`banque_source_id`) REFERENCES `banques` (`id`),
  ADD CONSTRAINT `transferts_caisse_dest_id_foreign` FOREIGN KEY (`caisse_dest_id`) REFERENCES `caisses` (`id`),
  ADD CONSTRAINT `transferts_caisse_source_id_foreign` FOREIGN KEY (`caisse_source_id`) REFERENCES `caisses` (`id`),
  ADD CONSTRAINT `transferts_cree_par_foreign` FOREIGN KEY (`cree_par`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `transferts_financial_account_dest_id_foreign` FOREIGN KEY (`financial_account_dest_id`) REFERENCES `financial_accounts` (`id`),
  ADD CONSTRAINT `transferts_financial_account_source_id_foreign` FOREIGN KEY (`financial_account_source_id`) REFERENCES `financial_accounts` (`id`),
  ADD CONSTRAINT `transferts_mouvement_dest_id_foreign` FOREIGN KEY (`mouvement_dest_id`) REFERENCES `mouvements_tresorerie` (`id`),
  ADD CONSTRAINT `transferts_mouvement_source_id_foreign` FOREIGN KEY (`mouvement_source_id`) REFERENCES `mouvements_tresorerie` (`id`),
  ADD CONSTRAINT `transferts_valide_par_foreign` FOREIGN KEY (`valide_par`) REFERENCES `users` (`id`);

--
-- Contraintes pour la table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_entite_id_foreign` FOREIGN KEY (`entite_id`) REFERENCES `entites` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `workflow_validations`
--
ALTER TABLE `workflow_validations`
  ADD CONSTRAINT `workflow_validations_role_requis_id_foreign` FOREIGN KEY (`role_requis_id`) REFERENCES `roles` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `workflow_validations_valide_par_foreign` FOREIGN KEY (`valide_par`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
