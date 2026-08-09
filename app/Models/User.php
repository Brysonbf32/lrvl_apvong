<?php

namespace App\Models;

use App\Domain\Core\Models\Entite;
use App\Domain\Core\Models\HasAutoReference;
use App\Domain\RH\Models\Employe;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasAutoReference, HasFactory, HasRoles, Notifiable;

    protected $table = 'users';

    protected string $referenceEntity = 'utilisateur';

    protected string $referenceColumn = 'matricule';

    protected $fillable = [
        'entite_id',
        'matricule',
        'nom',
        'prenom',
        'email',
        'telephone',
        'password',
        'mfa_active',
        'statut',
        'derniere_connexion',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function getNameAttribute(): string
    {
        return trim(($this->prenom ?? '').' '.($this->nom ?? ''));
    }

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'mfa_active' => 'boolean',
            'derniere_connexion' => 'datetime',
        ];
    }

    public function entite(): BelongsTo
    {
        return $this->belongsTo(Entite::class);
    }

    public function employe(): BelongsTo
    {
        return $this->belongsTo(Employe::class, 'id', 'user_id');
    }

    public function auditTrails(): HasMany
    {
        return $this->hasMany(AuditTrail::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }
}
