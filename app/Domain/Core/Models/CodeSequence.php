<?php

declare(strict_types=1);

namespace App\Domain\Core\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class CodeSequence extends Model
{
    protected $table = 'code_sequences';

    protected $fillable = [
        'entity',
        'scope_key',
        'prefix',
        'separator',
        'format_pattern',
        'pad_length',
        'year_digits',
        'include_month',
        'reset_period',
        'auto_reset',
        'current_value',
        'start_value',
        'last_reset_at',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'pad_length' => 'integer',
            'year_digits' => 'integer',
            'include_month' => 'boolean',
            'auto_reset' => 'boolean',
            'current_value' => 'integer',
            'start_value' => 'integer',
            'last_reset_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function scopeFor(Builder $query, string $entity, ?string $scopeKey = null): Builder
    {
        return $query->where('entity', $entity)
            ->when($scopeKey !== null, fn (Builder $q) => $q->where('scope_key', $scopeKey))
            ->when($scopeKey === null, fn (Builder $q) => $q->whereNull('scope_key'));
    }

    public function nextValue(): int
    {
        $this->current_value++;
        $this->save();

        return $this->current_value;
    }
}
