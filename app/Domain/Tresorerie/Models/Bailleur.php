<?php

declare(strict_types=1);

namespace App\Domain\Tresorerie\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bailleur extends Model
{
    protected $table = 'bailleurs';

    protected $fillable = [
        'code',
        'nom',
        'type_bailleur',
        'pays_siege',
        'contact_nom',
        'contact_email',
        'contact_telephone',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function financements(): HasMany
    {
        return $this->hasMany(Financement::class);
    }
}
