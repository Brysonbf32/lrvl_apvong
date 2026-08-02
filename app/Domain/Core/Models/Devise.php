<?php

declare(strict_types=1);

namespace App\Domain\Core\Models;

use Illuminate\Database\Eloquent\Model;

class Devise extends Model
{
    protected $table = 'devises';

    protected $fillable = [
        'code',
        'nom',
        'taux_change',
        'date_maj',
        'is_pivot',
    ];

    protected function casts(): array
    {
        return [
            'taux_change' => 'decimal:6',
            'date_maj' => 'datetime',
            'is_pivot' => 'boolean',
        ];
    }
}
