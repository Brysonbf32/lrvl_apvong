<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Permission\Models\Role;

class WorkflowValidation extends Model
{
    protected $table = 'workflow_validations';

    protected $fillable = [
        'table_cible',
        'enregistrement_id',
        'niveau',
        'role_requis_id',
        'statut',
        'valide_par',
        'date_validation',
        'commentaire',
    ];

    protected function casts(): array
    {
        return [
            'date_validation' => 'datetime',
        ];
    }

    public function roleRequis(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_requis_id');
    }

    public function validePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'valide_par');
    }
}
