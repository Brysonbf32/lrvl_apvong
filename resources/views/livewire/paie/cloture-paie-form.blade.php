<div>
    <div x-data="{ open: $wire.$entangle('showModal') }" x-show="open" x-cloak class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div x-show="open" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-500/75 dark:bg-gray-900/80 transition-opacity" @click="open = false"></div>

            <div x-show="open" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="relative bg-white dark:bg-gray-800 rounded-xl shadow-xl border border-gray-200 dark:border-gray-700 text-left overflow-hidden w-full max-w-lg transform transition-all">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white" id="modal-title">
                        {{ $cloture_id ? 'Modifier la clôture' : 'Nouvelle clôture de paie' }}
                    </h3>
                    <button @click="open = false; $wire.resetForm()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form wire:submit="save" class="px-6 py-4 space-y-4">
                    @if ($errors->any())
                        <x-alert type="error" title="Erreurs de validation">
                            <ul class="list-disc list-inside space-y-0.5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </x-alert>
                    @endif

                    @if (!$cloture_id && $periode && $this->bulletinsPeriod['count'] > 0)
                        @php $t = $this->bulletinsPeriod; @endphp
                        <div class="grid grid-cols-2 gap-3">
                            <x-info-card label="Bulletins" :value="(string) $t['count']"
                                subtext="employés"
                                iconBg="bg-indigo-100 dark:bg-indigo-900/30"
                                icon='<svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>' />
                            <x-info-card label="Masse salariale brute" :value="usd($t['total_brut'])"
                                iconBg="bg-green-100 dark:bg-green-900/30"
                                icon='<svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>' />
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <x-info-card label="Net à payer" :value="usd($t['total_net'])"
                                color="text-blue-600" iconBg="bg-blue-100 dark:bg-blue-900/30"
                                icon='<svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>' />
                            <x-info-card label="Charges patronales" :value="usd($t['total_charges_patronales'])"
                                color="text-orange-600" iconBg="bg-orange-100 dark:bg-orange-900/30"
                                icon='<svg class="w-5 h-5 text-orange-600 dark:text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>' />
                        </div>
                        <x-alert type="info" title="Écritures comptables">
                            <p>La clôture générera automatiquement les écritures comptables :</p>
                            <ul class="list-disc list-inside mt-1 text-xs">
                                <li>Débit 501 (Salaires bruts) : <strong>{{ usd($t['total_brut']) }}</strong></li>
                                <li>Débit 502 (Charges patronales) : <strong>{{ usd($t['total_charges_patronales']) }}</strong></li>
                                <li>Crédit 211 (Salaires nets à payer) : <strong>{{ usd($t['total_net']) }}</strong></li>
                                <li>Crédit 212 (Charges sociales à payer) : <strong>{{ usd($t['total_charges_patronales'] + ($t['total_brut'] - $t['total_net'])) }}</strong></li>
                            </ul>
                            <p class="mt-1 text-xs">Équilibre : <strong>{{ usd($t['total_brut'] + $t['total_charges_patronales']) }}</strong> = <strong>{{ usd($t['total_net'] + $t['total_charges_patronales'] + ($t['total_brut'] - $t['total_net'])) }}</strong></p>
                        </x-alert>
                    @elseif (!$cloture_id && $periode && $this->bulletinsPeriod['count'] === 0)
                        <x-alert type="warning" title="Aucun bulletin" :dismissible="false">
                            <p>Aucun bulletin de paie trouvé pour la période <strong>{{ $periode }}</strong>.</p>
                            <p class="mt-1">Créez d'abord les bulletins de paie avant de clôturer.</p>
                        </x-alert>
                    @endif

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Période <span class="text-red-500">*</span></label>
                            <input type="text" wire:model.live="periode" placeholder="Ex: 2026-07" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            @error('periode') <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Statut <span class="text-red-500">*</span></label>
                            <select wire:model="statut" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="CLOTURE">Clôturé</option>
                                <option value="ROUVRIR">Rouvert</option>
                            </select>
                            @error('statut') <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Clôturé par <span class="text-red-500">*</span></label>
                            <select wire:model="cloture_par" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">Sélectionnez</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                            @error('cloture_par') <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Date clôture</label>
                            <input type="datetime-local" wire:model="date_cloture" readonly class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-gray-100 dark:bg-gray-600 text-gray-500 dark:text-gray-400 px-3 py-2 text-sm">
                            @error('date_cloture') <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="flex items-center justify-end space-x-3 pt-2 border-t border-gray-200 dark:border-gray-700">
                        <button type="button" @click="open = false; $wire.resetForm()" class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-lg transition-colors">
                            Annuler
                        </button>
                        <button type="submit"
                            class="px-4 py-2 text-sm font-medium text-white rounded-lg transition-all duration-200 {{ !$cloture_id && $periode && $this->bulletinsPeriod['count'] === 0 ? 'bg-gray-400 cursor-not-allowed' : 'bg-indigo-600 hover:bg-indigo-700 shadow-sm hover:shadow active:scale-[0.98]' }}"
                            {{ !$cloture_id && $periode && $this->bulletinsPeriod['count'] === 0 ? 'disabled' : '' }}>
                            {{ $cloture_id ? 'Mettre à jour' : 'Clôturer la période' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
