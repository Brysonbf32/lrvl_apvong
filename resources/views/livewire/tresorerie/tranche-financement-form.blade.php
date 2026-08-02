<div>
    <div x-data="{ open: $wire.$entangle('showModal') }" x-show="open" x-cloak class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div x-show="open" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-500/75 dark:bg-gray-900/80 transition-opacity" @click="open = false"></div>

            <div x-show="open" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="relative bg-white dark:bg-gray-800 rounded-xl shadow-xl border border-gray-200 dark:border-gray-700 text-left overflow-hidden w-full max-w-lg transform transition-all">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white" id="modal-title">
                        @if ($mode === 'debloquer')
                            Débloquer la tranche {{ $numero_tranche }}
                        @elseif ($tranche_id)
                            Modifier la tranche {{ $numero_tranche }}
                        @else
                            Nouvelle tranche
                        @endif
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

                    @if ($this->financement)
                    <div class="grid grid-cols-2 gap-3">
                        <x-info-card label="Financement" :value="$this->financement->reference_contrat"
                            subtext="{{ $this->financement->bailleur?->nom ?? '' }}"
                            iconBg="bg-indigo-100 dark:bg-indigo-900/30"
                            icon='<svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>' />
                        <x-info-card label="Montant restant" :value="usd($this->montantRestantFinancement)"
                            :color="'text-blue-600'"
                            iconBg="bg-blue-100 dark:bg-blue-900/30"
                            icon='<svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>' />
                    </div>
                    @endif

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Numéro tranche <span class="text-red-500">*</span></label>
                            <input type="text" wire:model="numero_tranche" readonly class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-gray-100 dark:bg-gray-600 text-gray-500 dark:text-gray-400 px-3 py-2 text-sm font-mono">
                            @error('numero_tranche') <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Montant prévu <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500 dark:text-gray-400 text-sm">USD</span>
                                <input type="number" step="0.01" min="0.01" wire:model="montant_prevu" class="w-full pl-12 rounded-lg border px-3 py-2 text-sm focus:ring-2 focus:border-indigo-500 border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100">
                            </div>
                            @error('montant_prevu') <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Date prévue</label>
                        <input type="date" wire:model="date_prevue" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        @error('date_prevue') <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Statut</label>
                            <select wire:model.live="statut" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="prevu">Prévu</option>
                                <option value="debloque">Débloqué</option>
                                <option value="annule">Annulé</option>
                            </select>
                            @error('statut') <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    @if ($mode === 'debloquer' || (!$tranche_id && $statut === 'debloque'))
                    <div class="border-t border-gray-200 dark:border-gray-700 pt-3">
                        <p class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Destination des fonds</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mb-3">Sélectionnez la caisse ou la banque de destination pour cet encaissement.</p>

                        @if ($caisse_id || $banque_id)
                        <div class="grid grid-cols-2 gap-3 mb-3">
                            <div class="sm:col-span-2">
                                <x-info-card label="Solde disponible" :value="usd($caisse_id ? ($this->soldeCaisse ?? 0) : ($this->soldeBanque ?? 0))"
                                    color="text-green-600" iconBg="bg-green-100 dark:bg-green-900/30"
                                    icon='<svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>' />
                            </div>
                            <x-info-card label="Dernier mouvement" :value="$caisse_id ? ($this->dernierMouvementCaisse ?? '-') : ($this->dernierMouvementBanque ?? '-')"
                                iconBg="bg-blue-100 dark:bg-blue-900/30"
                                icon='<svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>' />
                        </div>
                        @endif

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Caisse</label>
                                <select wire:model.live="caisse_id" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                    <option value="">— Aucune —</option>
                                    @foreach($caisses as $caisse)
                                        <option value="{{ $caisse->id }}">{{ $caisse->nom }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Banque</label>
                                <select wire:model.live="banque_id" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                    <option value="">— Aucune —</option>
                                    @foreach($banques as $banque)
                                        <option value="{{ $banque->id }}">{{ $banque->nom_banque }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="flex items-center justify-end space-x-3 pt-2 border-t border-gray-200 dark:border-gray-700">
                        <button type="button" @click="open = false; $wire.resetForm()" class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-lg transition-colors">
                            Annuler
                        </button>
                        <button type="submit"
                            class="px-4 py-2 text-sm font-medium text-white rounded-lg transition-all duration-200 bg-indigo-600 hover:bg-indigo-700 shadow-sm hover:shadow active:scale-[0.98]">
                            @if ($mode === 'debloquer') Débloquer
                            @elseif ($tranche_id) Mettre à jour
                            @else Créer la tranche
                            @endif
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
