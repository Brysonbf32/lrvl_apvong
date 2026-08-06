<?php

declare(strict_types=1);

namespace App\Http\Livewire\Traits;

trait WithFinancialValidation
{
    public bool $showConfirmDialog = false;

    public array $confirmData = [];

    public string $confirmTitle = '';

    public string $confirmMessage = '';

    public string $confirmType = 'info';

    public string $pendingAction = '';

    public function demandeConfirmation(string $action, string $title, string $message, string $type = 'info', array $data = []): void
    {
        $this->pendingAction = $action;
        $this->confirmTitle = $title;
        $this->confirmMessage = $message;
        $this->confirmType = $type;
        $this->confirmData = $data;
        $this->showConfirmDialog = true;
    }

    public function confirmAction(): void
    {
        $action = $this->pendingAction;
        $this->pendingAction = '';
        $this->showConfirmDialog = false;

        if (method_exists($this, $action)) {
            app()->call([$this, $action], $this->confirmData);
        }
    }

    public function cancelConfirm(): void
    {
        $this->showConfirmDialog = false;
        $this->pendingAction = '';
        $this->confirmData = [];
    }
}
