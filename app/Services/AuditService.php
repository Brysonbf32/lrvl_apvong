<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\AuditTrail;
use Illuminate\Database\Eloquent\Model;

class AuditService
{
    public function log(
        string $action,
        Model $model,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?int $userId = null,
    ): AuditTrail {
        return AuditTrail::create([
            'user_id' => $userId ?? auth()->id(),
            'table_cible' => $model->getTable(),
            'enregistrement_id' => $model->getKey(),
            'action' => $action,
            'valeur_avant' => $oldValues,
            'valeur_apres' => $newValues,
            'adresse_ip' => request()->ip(),
        ]);
    }

    public function logCreate(Model $model, ?array $data = null, ?int $userId = null): AuditTrail
    {
        return $this->log('CREATE', $model, null, $data ?? $model->toArray(), $userId);
    }

    public function logUpdate(Model $model, array $oldValues, array $newValues, ?int $userId = null): AuditTrail
    {
        return $this->log('UPDATE', $model, $oldValues, $newValues, $userId);
    }

    public function logDelete(Model $model, ?int $userId = null): AuditTrail
    {
        return $this->log('DELETE', $model, $model->toArray(), null, $userId);
    }

    public function logRestore(Model $model, ?int $userId = null): AuditTrail
    {
        return $this->log('RESTORE', $model, null, $model->toArray(), $userId);
    }

    public function logCustom(
        string $action,
        string $table,
        int $recordId,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?int $userId = null,
    ): AuditTrail {
        return AuditTrail::create([
            'user_id' => $userId ?? auth()->id(),
            'table_cible' => $table,
            'enregistrement_id' => $recordId,
            'action' => $action,
            'valeur_avant' => $oldValues,
            'valeur_apres' => $newValues,
            'adresse_ip' => request()->ip(),
        ]);
    }
}
