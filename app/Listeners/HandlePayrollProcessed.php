<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Events\PayrollProcessed;
use App\Services\FinancialPostingEngine;

class HandlePayrollProcessed
{
    public function __construct(
        private readonly FinancialPostingEngine $postingEngine,
    ) {}

    public function handle(PayrollProcessed $event): void
    {
        $employeeDeductions = $event->totalGross - $event->totalNet;
        $socialCharges = $employeeDeductions + $event->totalEmployerCharges;

        $this->postingEngine->process([
            'module' => 'PAIE',
            'action' => 'PAIE_PERIODE',
            'description' => "Paie période {$event->period}",
            'montant' => $event->totalGross,
            'date_operation' => $event->period . '-01',
            'source_type' => 'payroll',
            'source_id' => $event->payrollId,
            'user_id' => $event->userId,
            'journal_code' => 'PAIE',
            'skip_cash_update' => true,
            'skip_cash_tracking' => true,
            'lines' => [
                ['account_code' => '6411', 'debit' => $event->totalGross, 'credit' => 0, 'libelle' => 'Salaires bruts'],
                ['account_code' => '6451', 'debit' => $event->totalEmployerCharges, 'credit' => 0, 'libelle' => 'Charges patronales'],
                ['account_code' => '421', 'debit' => 0, 'credit' => $event->totalNet, 'libelle' => 'Salaires nets à payer'],
                ['account_code' => '4321', 'debit' => 0, 'credit' => $socialCharges, 'libelle' => 'Charges sociales à payer'],
            ],
        ]);
    }
}
