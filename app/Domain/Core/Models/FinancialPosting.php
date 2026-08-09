<?php

declare(strict_types=1);

namespace App\Domain\Core\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class FinancialPosting extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'posting_number', 'posting_rule_id', 'module', 'action', 'statut',
        'source_type', 'source_id', 'montant', 'date_operation', 'devise',
        'description', 'meta_data', 'cree_par', 'valide_par',
        'date_soumission', 'date_comptabilisation', 'adresse_ip',
    ];

    protected function casts(): array
    {
        return [
            'montant' => 'decimal:2',
            'date_operation' => 'date',
            'date_soumission' => 'datetime',
            'date_comptabilisation' => 'datetime',
            'meta_data' => 'array',
        ];
    }

    public function postingRule(): BelongsTo
    {
        return $this->belongsTo(PostingRule::class);
    }

    public function source(): MorphTo
    {
        return $this->morphs();
    }

    public function creePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cree_par');
    }

    public function validePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'valide_par');
    }

    public function lines(): HasMany
    {
        return $this->hasMany(PostingLine::class, 'financial_posting_id');
    }

    public function budgetControls(): HasMany
    {
        return $this->hasMany(BudgetControl::class, 'financial_posting_id');
    }

    public function scopeModule($q, string $module)
    {
        return $q->where('module', $module);
    }

    public function scopeStatut($q, string $statut)
    {
        return $q->where('statut', $statut);
    }

    public function scopePeriode($q, $from, $to)
    {
        return $q->whereBetween('date_operation', [$from, $to]);
    }
}
