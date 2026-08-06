<?php

declare(strict_types=1);

namespace App\Domain\Tresorerie\Enums;

enum SourceModule: string
{
    // Encaissements
    case FINANCEMENT = 'FINANCEMENT';
    case TRANCHE_FINANCEMENT = 'TRANCHE_FINANCEMENT';
    case AGR = 'AGR';
    case DON = 'DON';
    case VENTE = 'VENTE';
    case REMBOURSEMENT = 'REMBOURSEMENT';
    case COTISATION = 'COTISATION';
    case INTERET = 'INTERET';
    case AJUSTEMENT_ENTREE = 'AJUSTEMENT_ENTREE';
    case TRANSFERT_ENTREE = 'TRANSFERT_ENTREE';
    case CLIENT = 'CLIENT';
    case DIVERS_ENTREE = 'DIVERS_ENTREE';

    // Décaissements
    case PAIE = 'PAIE';
    case FOURNISSEUR = 'FOURNISSEUR';
    case IMMOBILISATION = 'IMMOBILISATION';
    case MISSION = 'MISSION';
    case CARBURANT = 'CARBURANT';
    case INTERNET = 'INTERNET';
    case EAU = 'EAU';
    case ELECTRICITE = 'ELECTRICITE';
    case LOYER = 'LOYER';
    case ACHAT = 'ACHAT';
    case MAINTENANCE = 'MAINTENANCE';
    case TAXES = 'TAXES';
    case AVANCE = 'AVANCE';
    case AJUSTEMENT_SORTIE = 'AJUSTEMENT_SORTIE';
    case TRANSFERT_SORTIE = 'TRANSFERT_SORTIE';
    case DIVERS_SORTIE = 'DIVERS_SORTIE';

    // Transferts (modèle unifié)
    case TRANSFERT = 'TRANSFERT';

    public function label(): string
    {
        return match ($this) {
            self::FINANCEMENT => 'Financement',
            self::TRANCHE_FINANCEMENT => 'Tranche de Financement',
            self::AGR => 'AGR',
            self::DON => 'Don',
            self::VENTE => 'Vente',
            self::REMBOURSEMENT => 'Remboursement',
            self::COTISATION => 'Cotisation',
            self::INTERET => 'Intérêt Bancaire',
            self::AJUSTEMENT_ENTREE => 'Ajustement (Entrée)',
            self::TRANSFERT_ENTREE => 'Transfert (Entrée)',
            self::CLIENT => 'Paiement Client',
            self::DIVERS_ENTREE => 'Autre Encaissement',
            self::PAIE => 'Paiement Employé',
            self::FOURNISSEUR => 'Paiement Fournisseur',
            self::IMMOBILISATION => 'Immobilisation',
            self::MISSION => 'Mission',
            self::CARBURANT => 'Carburant',
            self::INTERNET => 'Internet',
            self::EAU => 'Eau',
            self::ELECTRICITE => 'Électricité',
            self::LOYER => 'Loyer',
            self::ACHAT => 'Achat',
            self::MAINTENANCE => 'Maintenance',
            self::TAXES => 'Taxes',
            self::AVANCE => 'Avance',
            self::AJUSTEMENT_SORTIE => 'Ajustement (Sortie)',
            self::TRANSFERT_SORTIE => 'Transfert (Sortie)',
            self::DIVERS_SORTIE => 'Autre Décaissement',
            self::TRANSFERT => 'Transfert Interne',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::FINANCEMENT => '🎁',
            self::TRANCHE_FINANCEMENT => '📦',
            self::AGR => '💰',
            self::DON => '🤝',
            self::VENTE => '🏪',
            self::REMBOURSEMENT => '↩️',
            self::COTISATION => '🏦',
            self::INTERET => '📈',
            self::AJUSTEMENT_ENTREE => '⚖️',
            self::TRANSFERT_ENTREE => '📥',
            self::CLIENT => '🤝',
            self::DIVERS_ENTREE => '📄',
            self::PAIE => '👤',
            self::FOURNISSEUR => '📦',
            self::IMMOBILISATION => '🏗️',
            self::MISSION => '✈️',
            self::CARBURANT => '⛽',
            self::INTERNET => '🌐',
            self::EAU => '💧',
            self::ELECTRICITE => '⚡',
            self::LOYER => '🏠',
            self::ACHAT => '🛒',
            self::MAINTENANCE => '🔧',
            self::TAXES => '🏛️',
            self::AVANCE => '💳',
            self::AJUSTEMENT_SORTIE => '⚖️',
            self::TRANSFERT_SORTIE => '📤',
            self::DIVERS_SORTIE => '📄',
            self::TRANSFERT => '🔄',
        };
    }

    public function estEncaissement(): bool
    {
        return in_array($this, self::encaissements());
    }

    public function estDecaissement(): bool
    {
        return in_array($this, self::decaissements());
    }

    public function estTransfert(): bool
    {
        return $this === self::TRANSFERT;
    }

    public static function encaissements(): array
    {
        return [
            self::FINANCEMENT,
            self::TRANCHE_FINANCEMENT,
            self::AGR,
            self::DON,
            self::VENTE,
            self::REMBOURSEMENT,
            self::COTISATION,
            self::INTERET,
            self::AJUSTEMENT_ENTREE,
            self::TRANSFERT_ENTREE,
            self::CLIENT,
            self::DIVERS_ENTREE,
        ];
    }

    public static function decaissements(): array
    {
        return [
            self::PAIE,
            self::FOURNISSEUR,
            self::IMMOBILISATION,
            self::MISSION,
            self::CARBURANT,
            self::INTERNET,
            self::EAU,
            self::ELECTRICITE,
            self::LOYER,
            self::ACHAT,
            self::MAINTENANCE,
            self::TAXES,
            self::AVANCE,
            self::AJUSTEMENT_SORTIE,
            self::TRANSFERT_SORTIE,
            self::DIVERS_SORTIE,
        ];
    }

    public static function typesPour(string $typeMouvement): array
    {
        return match ($typeMouvement) {
            'ENCASHMENT' => self::encaissements(),
            'TRANSFER' => [self::TRANSFERT],
            default => self::decaissements(),
        };
    }

    /** Retourne le compte comptable SYSCOHADA par défaut pour cette provenance */
    public function compteComptableDefaut(): string
    {
        return match ($this) {
            self::FINANCEMENT, self::TRANCHE_FINANCEMENT => '401',
            self::AGR => '41',
            self::DON => '42',
            self::VENTE => '41',
            self::REMBOURSEMENT => '42',
            self::COTISATION => '42',
            self::INTERET => '77',
            self::AJUSTEMENT_ENTREE => '101',
            self::TRANSFERT_ENTREE => '101',
            self::CLIENT => '41',
            self::DIVERS_ENTREE => '42',
            self::PAIE => '511',
            self::FOURNISSEUR => '511',
            self::IMMOBILISATION => '511',
            self::MISSION => '511',
            self::CARBURANT => '511',
            self::INTERNET => '511',
            self::EAU => '511',
            self::ELECTRICITE => '511',
            self::LOYER => '511',
            self::ACHAT => '511',
            self::MAINTENANCE => '511',
            self::TAXES => '511',
            self::AVANCE => '511',
            self::AJUSTEMENT_SORTIE => '101',
            self::TRANSFERT_SORTIE => '101',
            self::DIVERS_SORTIE => '511',
            self::TRANSFERT => '101',
        };
    }
}
