<?php

declare(strict_types=1);

namespace App\Helpers;

/**
 * Conversion d'un montant numérique en lettres (français).
 *
 * Exemple : 1234,56 → "mille deux cent trente-quatre unités et cinquante-six centimes"
 */
class MontantEnLettres
{
    private const UNITE = [
        0 => 'zéro', 1 => 'un', 2 => 'deux', 3 => 'trois', 4 => 'quatre', 5 => 'cinq',
        6 => 'six', 7 => 'sept', 8 => 'huit', 9 => 'neuf', 10 => 'dix', 11 => 'onze',
        12 => 'douze', 13 => 'treize', 14 => 'quatorze', 15 => 'quinze', 16 => 'seize',
        17 => 'dix-sept', 18 => 'dix-huit', 19 => 'dix-neuf', 20 => 'vingt',
        30 => 'trente', 40 => 'quarante', 50 => 'cinquante', 60 => 'soixante',
        70 => 'soixante-dix', 80 => 'quatre-vingt', 90 => 'quatre-vingt-dix',
    ];

    /**
     * Convertit un montant en toutes lettres.
     */
    public static function convertir(float $montant, string $devise = 'USD'): string
    {
        $montant = round($montant, 2);
        $entier = (int) floor($montant);
        $centimes = (int) round(($montant - $entier) * 100);

        $parties = [self::nombreEnLettres($entier) . ' ' . self::unite($entier, $devise)];

        if ($centimes > 0) {
            $parties[] = self::nombreEnLettres($centimes) . ' ' . ($centimes > 1 ? 'centimes' : 'centime');
        }

        return ucfirst(implode(' et ', $parties));
    }

    protected static function unite(int $n, string $devise): string
    {
        $nom = match (strtoupper($devise)) {
            'XAF', 'XOF', 'FCFA' => $n > 1 ? 'francs CFA' : 'franc CFA',
            'EUR' => $n > 1 ? 'euros' : 'euro',
            'USD' => $n > 1 ? 'dollars américains' : 'dollar américain',
            default => $n > 1 ? 'unités' : 'unité',
        };

        return $nom;
    }

    protected static function nombreEnLettres(int $nombre): string
    {
        if ($nombre < 0) {
            return 'moins ' . self::nombreEnLettres(abs($nombre));
        }

        if ($nombre < 21) {
            return self::UNITE[$nombre];
        }

        if ($nombre < 100) {
            return self::deuxChiffres($nombre);
        }

        if ($nombre < 1000) {
            $centaines = (int) floor($nombre / 100);
            $reste = $nombre % 100;
            $centaineTexte = $centaines > 1 ? self::UNITE[$centaines] . ' cent' : 'cent';

            if ($reste === 0) {
                return $centaines > 1 ? $centaineTexte . 's' : $centaineTexte;
            }

            return $centaineTexte . ' ' . self::nombreEnLettres($reste);
        }

        if ($nombre < 1000000) {
            $milliers = (int) floor($nombre / 1000);
            $reste = $nombre % 1000;

            if ($milliers === 1) {
                $texte = 'mille';
            } else {
                $texte = self::nombreEnLettres($milliers) . ' mille';
            }

            if ($reste > 0) {
                $texte .= ' ' . self::nombreEnLettres($reste);
            }

            return $texte;
        }

        $millions = (int) floor($nombre / 1000000);
        $reste = $nombre % 1000000;
        $texte = self::nombreEnLettres($millions) . ($millions > 1 ? ' millions' : ' million');

        if ($reste > 0) {
            $texte .= ' ' . self::nombreEnLettres($reste);
        }

        return $texte;
    }

    protected static function deuxChiffres(int $nombre): string
    {
        if ($nombre < 21) {
            return self::UNITE[$nombre];
        }

        // 70, 71-79 (soixante-dix = 60+10)
        if ($nombre >= 70 && $nombre <= 79) {
            return self::UNITE[60] . '-' . self::nombreEnLettres($nombre - 60);
        }

        // 90-99 (quatre-vingt-dix = 80+10)
        if ($nombre >= 90) {
            return self::UNITE[80] . '-' . self::nombreEnLettres($nombre - 80);
        }

        $dizaine = (int) floor($nombre / 10) * 10;
        $unite = $nombre % 10;

        if ($unite === 0) {
            return $dizaine === 80 ? 'quatre-vingts' : self::UNITE[$dizaine];
        }

        if ($dizaine === 80) {
            return 'quatre-vingt-' . self::UNITE[$unite];
        }

        return self::UNITE[$dizaine] . '-' . self::UNITE[$unite];
    }
}
