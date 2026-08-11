<?php

declare(strict_types=1);

namespace App\Domain\Paie\Models;

use Illuminate\Database\Eloquent\Model;

class ParametrePaie extends Model
{
    protected $table = 'parametres_paie';

    protected $fillable = [
        'cle',
        'libelle',
        'valeur',
        'type',
    ];

    public static function valeur(string $cle, mixed $defaut = null): mixed
    {
        $parametre = static::where('cle', $cle)->first();

        if (! $parametre) {
            return $defaut;
        }

        return match ($parametre->type) {
            'number' => (float) $parametre->valeur,
            'boolean' => (bool) $parametre->valeur,
            default => (string) $parametre->valeur,
        };
    }

    public static function taux(string $cle, float $defaut = 0): float
    {
        return (float) static::valeur($cle, $defaut);
    }

    public static function devise(): string
    {
        return (string) static::valeur('devise', 'USD');
    }
}
