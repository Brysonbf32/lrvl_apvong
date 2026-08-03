<div>
    <div x-data="{ open: $wire.$entangle('showModal') }" x-show="open" x-cloak class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div x-show="open" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-500/75 dark:bg-gray-900/80 transition-opacity" @click="open = false"></div>

            <div x-show="open" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="relative bg-white dark:bg-gray-800 rounded-xl shadow-xl border border-gray-200 dark:border-gray-700 text-left overflow-hidden w-full max-w-2xl transform transition-all">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white" id="modal-title">
                        {{ $immobilisation_id ? 'Modifier l\'immobilisation' : 'Nouvelle immobilisation' }}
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

                    @if ($this->budgetInsuffisant)
                        <x-alert type="error" title="Budget immobilisations insuffisant" :dismissible="false">
                            Budget restant : {{ usd($this->budgetRestant) }} – Acquisiton : {{ usd($this->acquisitionMontant) }}
                        </x-alert>
                    @endif

                    @if ($this->soldeAchatInsuffisant)
                        <x-alert type="error" title="Solde bancaire insuffisant" :dismissible="false">
                            Solde : {{ usd($this->soldeBanque) }} – Montant : {{ usd($this->acquisitionMontant) }}
                        </x-alert>
                    @endif

                    @if (!$immobilisation_id)
                    <div class="grid grid-cols-2 gap-3">
                        <x-info-card label="Budget immobilisations" :value="usd($this->budgetRestant)"
                            :color="$this->budgetInsuffisant ? 'text-red-600' : 'text-green-600'"
                            subtext="Disponible"
                            iconBg="bg-indigo-100 dark:bg-indigo-900/30"
                            icon='<svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>' />

                        @if ($banque_achat_id)
                        <x-info-card label="Solde banque" :value="usd($this->soldeBanque)"
                            :color="$this->soldeAchatInsuffisant ? 'text-red-600' : 'text-green-600'"
                            subtext="{{ $this->soldeAchatInsuffisant ? 'Insuffisant' : 'Suffisant' }}"
                            iconBg="bg-green-100 dark:bg-green-900/30"
                            icon='<svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>' />
                        @endif
                    </div>
                    @endif

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Code QR <span class="text-red-500">*</span></label>
                            @if ($immobilisation_id)
                                <input type="text" wire:model="code_qr" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            @else
                                <input type="text" wire:model="code_qr" readonly class="w-full rounded-lg border border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-600/50 text-gray-500 dark:text-gray-400 px-3 py-2 text-sm font-mono">
                                <p class="mt-1 text-xs text-gray-400 dark:text-gray-500">Généré automatiquement</p>
                            @endif
                            @error('code_qr') <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Catégorie <span class="text-red-500">*</span></label>
                            <select wire:model="categorie_id" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">Sélectionnez</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->nom }}</option>
                                @endforeach
                            </select>
                            @error('categorie_id') <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Désignation <span class="text-red-500">*</span></label>
                        <input type="text" wire:model="designation" placeholder="Désignation du bien" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        @error('designation') <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Date d'acquisition <span class="text-red-500">*</span></label>
                            <input type="date" wire:model="date_acquisition" max="{{ now()->format('Y-m-d') }}" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            @error('date_acquisition') <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Valeur d'acquisition <span class="text-red-500">*</span></label>
                            <input type="number" step="0.01" min="0.01" wire:model.live="valeur_acquisition" placeholder="0,00" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            @error('valeur_acquisition') <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Banque d'achat</label>
                            <select wire:model.live="banque_achat_id" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">Sélectionnez</option>
                                @foreach($banques as $banque)
                                    <option value="{{ $banque->id }}">{{ $banque->nom_banque }}</option>
                                @endforeach
                            </select>
                            @error('banque_achat_id') <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Fournisseur</label>
                            <input type="text" wire:model="fournisseur" placeholder="Nom du fournisseur" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            @error('fournisseur') <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Localisation</label>
                            <input type="text" wire:model="localisation" placeholder="Bâtiment A, Étage 2" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            @error('localisation') <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Responsable</label>
                            <select wire:model="responsable_id" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">Aucun</option>
                                @foreach($employes as $emp)
                                    <option value="{{ $emp->id }}">{{ $emp->nom }} {{ $emp->prenom }}</option>
                                @endforeach
                            </select>
                            @error('responsable_id') <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Statut <span class="text-red-500">*</span></label>
                        <select wire:model="statut" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="EN_SERVICE">En service</option>
                            <option value="EN_MAINTENANCE">En maintenance</option>
                            <option value="CEDE">Cédée</option>
                            <option value="REFORME">Réformée</option>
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
                            {{ $immobilisation_id ? 'Mettre à jour' : 'Enregistrer' }}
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
