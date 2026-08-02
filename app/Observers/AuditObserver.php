<?php

declare(strict_types=1);

namespace App\Observers;

use App\Services\AuditService;
use Illuminate\Database\Eloquent\Model;

class AuditObserver
{
    public function __construct(
        private readonly AuditService $audit,
    ) {}

    public function created(Model $model): void
    {
        if ($model instanceof \App\Models\AuditTrail) {
            return;
        }
        $this->audit->logCreate($model, $model->toArray());
    }

    public function updated(Model $model): void
    {
        if ($model instanceof \App\Models\AuditTrail) {
            return;
        }
        if (!$model->getDirty()) {
            return;
        }
        $old = [];
        $new = [];
        foreach ($model->getDirty() as $key => $value) {
            $old[$key] = $model->getOriginal($key);
            $new[$key] = $value;
        }
        $this->audit->logUpdate($model, $old, $new);
    }

    public function deleted(Model $model): void
    {
        if ($model instanceof \App\Models\AuditTrail) {
            return;
        }
        $this->audit->logDelete($model);
    }

    public function restored(Model $model): void
    {
        if ($model instanceof \App\Models\AuditTrail) {
            return;
        }
        $this->audit->logRestore($model);
    }

    public function forceDeleted(Model $model): void
    {
        if ($model instanceof \App\Models\AuditTrail) {
            return;
        }
        $this->audit->logCustom('FORCE_DELETE', $model->getTable(), $model->getKey(), $model->toArray());
    }
}
