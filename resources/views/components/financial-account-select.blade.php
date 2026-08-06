@props([
    'model' => '',
    'label' => 'Compte financier',
    'placeholder' => 'Sélectionnez un compte financier',
    'required' => false,
    'allowCash' => true,
    'allowBank' => true,
    'help' => null,
    'accounts' => collect(),
])

<div>
    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
        {{ $label }} @if($required)<span class="text-red-500">*</span>@endif
    </label>
    <select wire:model.live="{{ $model }}"
        @if($required) required @endif
        class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
        <option value="">{{ $placeholder }}</option>
        @if($allowCash)
            <optgroup label="💵 Caisses">
                @foreach($accounts->where('type', \App\Domain\Tresorerie\Models\FinancialAccount::TYPE_CASH) as $account)
                    <option value="{{ $account->id }}">💵 {{ $account->displayName() }}</option>
                @endforeach
            </optgroup>
        @endif
        @if($allowBank)
            <optgroup label="🏦 Banques">
                @foreach($accounts->where('type', \App\Domain\Tresorerie\Models\FinancialAccount::TYPE_BANK) as $account)
                    <option value="{{ $account->id }}">🏦 {{ $account->displayName() }}</option>
                @endforeach
            </optgroup>
        @endif
    </select>
    @if($help)
        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ $help }}</p>
    @endif
    @error($model)
        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
    @enderror
</div>
