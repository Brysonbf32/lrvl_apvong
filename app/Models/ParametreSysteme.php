<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ParametreSysteme extends Model
{
    protected $table = 'parametres_systeme';

    protected $fillable = [
        'cle',
        'valeur',
        'description',
    ];
}
