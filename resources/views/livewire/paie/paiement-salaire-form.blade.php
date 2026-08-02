<div>
    <div x-data="{ open: $wire.$entangle('showModal') }" x-show="open" x-cloak class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div x-show="open" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-500/75 dark:bg-gray-900/80 transition-opacity" @click="open = false"></div>

            <div x-show="open" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="relative bg-white dark:bg-gray-800 rounded-xl shadow-xl border border-gray-200 dark:border-gray-700 text-left overflow-hidden w-full max-w-lg transform transition-all">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white" id="modal-title">
                        {{ $paiement_id ? 'Modifier le paiement' : 'Nouveau paiement' }}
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

                    @if ($this->soldeInsuffisant)
                        <x-alert type="error" title="Fonds insuffisants" :dismissible="false">
                            <p>Le salaire net ({{ usd($this->salaireNet) }}) est supérieur au solde bancaire disponible ({{ usd($this->soldeBanque) }}).</p>
                            <p class="mt-1">Veuillez sélectionner une autre banque ou approvisionner le compte.</p>
                        </x-alert>
                    @endif

                    @if ($this->estEffectue && $this->bulletin)
                        <x-alert type="warning" title="Confirmation requise" :dismissible="false">
                            Ce paiement créera automatiquement une écriture comptable. Vérifiez les montants avant validation.
                        </x-alert>
                    @endif

                    @if ($this->bulletin)
                    <div class="grid grid-cols-2 gap-3">
                        <x-info-card label="Salaire brut" :value="usd($this->salaireBrut)"
                            iconBg="bg-blue-100 dark:bg-blue-900/30"
                            icon='<svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>' />
                        <x-info-card label="Salaire net" :value="usd($this->salaireNet)" :color="'text-green-600'"
                            iconBg="bg-green-100 dark:bg-green-900/30"
                            icon='<svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>' />
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <x-info-card label="Cotisations" :value="usd($this->cotisations)" :color="'text-orange-600'"
                            iconBg="bg-orange-100 dark:bg-orange-900/30"
                            icon='<svg class="w-5 h-5 text-orange-600 dark:text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>' />
                        <x-info-card label="Employé" :value="$this->bulletin?->employe?->nom . ' ' . $this->bulletin?->employe?->prenom"
                            subtext="Période: {{ $this->bulletin?->periode }}"
                            iconBg="bg-purple-100 dark:bg-purple-900/30"
                            icon='<svg class="w-5 h-5 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>' />
                    </div>
                    @endif

                    @if ($banque_paie_id && $this->salaireNet > 0)
                    <x-info-card label="Solde Banque" :value="usd($this->soldeBanque)"
                        :color="$this->soldeInsuffisant ? 'text-red-600' : 'text-green-600'"
                        subtext="{{ $this->soldeInsuffisant ? '↓ Insuffisant pour ce paiement' : '✓ Solde suffisant' }}"
                        iconBg="{{ $this->soldeInsuffisant ? 'bg-red-100 dark:bg-red-900/30' : 'bg-green-100 dark:bg-green-900/30' }}"
                        icon='<svg class="w-5 h-5 {{ $this->soldeInsuffisant ? 'text-red-600 dark:text-red-400' : 'text-green-600 dark:text-green-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>' />
                    @endif

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Bulletin <span class="text-red-500">*</span></label>
                            <select wire:model.live="bulletin_id" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">Sélectionnez</option>
                                @foreach($bulletins as $bulletin)
                                    <option value="{{ $bulletin->id }}">{{ $bulletin->employe?->nom }} {{ $bulletin->employe?->prenom }} — {{ $bulletin->periode }}</option>
                                @endforeach
                            </select>
                            @error('bulletin_id') <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Date paiement <span class="text-red-500">*</span></label>
                            <input type="date" wire:model="date_paiement" max="{{ now()->format('Y-m-d') }}" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            @error('date_paiement') <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Mode <span class="text-red-500">*</span></label>
                            <select wire:model="mode_paiement" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">Sélectionnez</option>
                                <option value="VIREMENT">Virement</option>
                                <option value="CHEQUE">Chèque</option>
                                <option value="ESPECES">Espèces</option>
                            </select>
                            @error('mode_paiement') <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Banque de paiement</label>
                            <select wire:model.live="banque_paie_id" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">Sélectionnez</option>
                                @foreach($banques as $banque)
                                    <option value="{{ $banque->id }}">{{ $banque->nom_banque }} — {{ $banque->numero_compte }}</option>
                                @endforeach
                            </select>
                            @error('banque_paie_id') <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Référence</label>
                        <input type="text" value="{{ $paiement_id ? $reference : $this->prochaineReference }}" readonly class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-gray-100 dark:bg-gray-600 text-gray-500 dark:text-gray-400 px-3 py-2 text-sm font-mono">
                        @error('reference') <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Statut <span class="text-red-500">*</span></label>
                        <select wire:model.live="statut" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="EN_ATTENTE">En attente</option>
                            <option value="EFFECTUE">Effectué</option>
                            <option value="ECHOUE">Échoué</option>
                        </select>
                        @error('statut') <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center justify-end space-x-3 pt-2 border-t border-gray-200 dark:border-gray-700">
                        <button type="button" @click="open = false; $wire.resetForm()" class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-lg transition-colors">
                            Annuler
                        </button>
                        <button type="submit"
                            class="px-4 py-2 text-sm font-medium text-white rounded-lg transition-all duration-200 {{ !$this->peutSauvegarder ? 'bg-gray-400 cursor-not-allowed' : 'bg-indigo-600 hover:bg-indigo-700 shadow-sm hover:shadow active:scale-[0.98]' }}"
                            {{ !$this->peutSauvegarder ? 'disabled' : '' }}>
                            {{ $paiement_id ? 'Mettre à jour' : 'Enregistrer' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <x-confirm-dialog
        entangle="showConfirmDialog"
        :title="$this->confirmTitle"
        :type="$this->confirmType"
        confirm-text="Confirmer"
        cancel-text="Annuler">
        <pre class="whitespace-pre-wrap font-sans">{{ $this->confirmMessage }}</pre>
    </x-confirm-dialog>
</div>
