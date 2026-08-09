<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Approval;
use Illuminate\Database\Eloquent\Model;

class ApprovalService
{
    public function __construct(
        private readonly AuditService $audit,
    ) {}

    public function init(Model $record, ?int $userId = null): Approval
    {
        $approval = Approval::create([
            'approvable_id' => $record->getKey(),
            'approvable_type' => get_class($record),
            'status' => 'DRAFT',
            'submitted_by' => $userId ?? auth()->id(),
        ]);

        $this->audit->logCustom('APPROVAL_INIT', $record->getTable(), $record->getKey(), null, [
            'status' => 'DRAFT',
            'approval_id' => $approval->id,
        ]);

        return $approval;
    }

    public function submit(int $approvalId, ?int $userId = null): Approval
    {
        $approval = Approval::findOrFail($approvalId);
        $old = $approval->toArray();

        $approval->update([
            'status' => 'SUBMITTED',
            'submitted_by' => $userId ?? auth()->id(),
            'submitted_at' => now(),
        ]);

        $this->audit->logUpdate($approval, $old, $approval->fresh()->toArray());

        return $approval->fresh();
    }

    public function validate(int $approvalId, ?int $userId = null): Approval
    {
        $approval = Approval::findOrFail($approvalId);
        $old = $approval->toArray();

        $approval->update([
            'status' => 'VALIDATED',
            'validated_by' => $userId ?? auth()->id(),
            'validated_at' => now(),
        ]);

        $this->audit->logUpdate($approval, $old, $approval->fresh()->toArray());

        return $approval->fresh();
    }

    public function approve(int $approvalId, ?int $userId = null): Approval
    {
        $approval = Approval::findOrFail($approvalId);
        $old = $approval->toArray();

        $approval->update([
            'status' => 'APPROVED',
            'approved_by' => $userId ?? auth()->id(),
            'approved_at' => now(),
        ]);

        $this->audit->logUpdate($approval, $old, $approval->fresh()->toArray());

        return $approval->fresh();
    }

    public function post(int $approvalId, ?int $userId = null): Approval
    {
        $approval = Approval::findOrFail($approvalId);
        $old = $approval->toArray();

        $approval->update([
            'status' => 'POSTED',
            'posted_by' => $userId ?? auth()->id(),
            'posted_at' => now(),
        ]);

        $this->audit->logUpdate($approval, $old, $approval->fresh()->toArray());

        return $approval->fresh();
    }

    public function reject(int $approvalId, string $reason, ?int $userId = null): Approval
    {
        $approval = Approval::findOrFail($approvalId);
        $old = $approval->toArray();

        $approval->update([
            'status' => 'REJECTED',
            'rejection_reason' => $reason,
        ]);

        $this->audit->logUpdate($approval, $old, $approval->fresh()->toArray());

        return $approval->fresh();
    }

    public function close(int $approvalId, ?int $userId = null): Approval
    {
        $approval = Approval::findOrFail($approvalId);
        $old = $approval->toArray();

        $approval->update([
            'status' => 'CLOSED',
        ]);

        $this->audit->logUpdate($approval, $old, $approval->fresh()->toArray());

        return $approval->fresh();
    }

    public function status(Model $record): ?Approval
    {
        return Approval::where('approvable_id', $record->getKey())
            ->where('approvable_type', get_class($record))
            ->latest()
            ->first();
    }
}
