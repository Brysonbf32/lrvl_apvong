<div>
    <div x-data="{ open: $wire.$entangle('showModal') }" x-show="open" x-cloak class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div x-show="open" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-500/75 dark:bg-gray-900/80 transition-opacity" @click="open = false"></div>

            <div x-show="open" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="relative bg-white dark:bg-gray-800 rounded-xl shadow-xl border border-gray-200 dark:border-gray-700 text-left overflow-hidden w-full max-w-2xl transform transition-all">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white" id="modal-title">
                        {{ $mouvement_id ? 'Modifier le mouvement' : 'Nouveau mouvement' }}
                    </h3>
                    <button @click="open = false; $wire.resetForm()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form wire:submit="save" class="px-6 py-4 space-y-4 max-h-[70vh] overflow-y-auto">

                    @if ($errors->any())
                        <x-alert type="error" title="Erreurs de validation">
                            <ul class="list-disc list-inside space-y-0.5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </x-alert>
                    @endif

                    @if ($this->montantInsuffisant)
                        <x-alert type="error" title="Fonds insuffisants" :dismissible="false">
                            <p>Le montant demandé ({{ usd((float) $montant) }}) est supérieur au solde disponible ({{ usd($this->sourceSolde) }}).</p>
                            <p class="mt-1">Veuillez diminuer le montant ou sélectionner une autre source.</p>
                        </x-alert>
                    @endif

                    @if ($this->memesComptes)
                        <x-alert type="error" title="Comptes identiques" :dismissible="false">
                            <p>Le compte source et le compte destination doivent être différents.</p>
                        </x-alert>
                    @endif

                    {{-- 1er champ : Type de Mouvement (adaptatif) --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Type de Mouvement <span class="text-red-500">*</span></label>
                        <div class="grid grid-cols-3 gap-2">
                            <button type="button" wire:click="$set('type_mouvement', '{{ \App\Domain\Tresorerie\Models\MouvementTresorerie::TYPE_ENCASHMENT }}')"
                                class="px-3 py-2.5 rounded-lg border text-sm font-medium transition-colors {{ $this->estEncaissement ? 'bg-green-600 border-green-600 text-white' : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 border-gray-300 dark:border-gray-600 hover:bg-green-50 dark:hover:bg-gray-700' }}">
                                🟢 Encaissement
                            </button>
                            <button type="button" wire:click="$set('type_mouvement', '{{ \App\Domain\Tresorerie\Models\MouvementTresorerie::TYPE_DISBURSEMENT }}')"
                                class="px-3 py-2.5 rounded-lg border text-sm font-medium transition-colors {{ $this->estDecaissement ? 'bg-red-600 border-red-600 text-white' : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 border-gray-300 dark:border-gray-600 hover:bg-red-50 dark:hover:bg-gray-700' }}">
                                🔴 Décaissement
                            </button>
                            <button type="button" wire:click="$set('type_mouvement', '{{ \App\Domain\Tresorerie\Models\MouvementTresorerie::TYPE_TRANSFER }}')"
                                class="px-3 py-2.5 rounded-lg border text-sm font-medium transition-colors {{ $this->estTransfert ? 'bg-blue-600 border-blue-600 text-white' : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 border-gray-300 dark:border-gray-600 hover:bg-blue-50 dark:hover:bg-gray-700' }}">
                                🔄 Transfert
                            </button>
                        </div>
                        @error('type_mouvement') <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>

                    @if ($financial_account_id || $this->estTransfert)
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <div class="sm:col-span-2">
                            <x-info-card label="Solde disponible (source)" :value="usd($this->sourceSolde)" :color="$this->montantInsuffisant ? 'text-red-600' : 'text-green-600'" iconBg="bg-green-100 dark:bg-green-900/30" icon='<svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>' />
                        </div>
                        @if($this->estTransfert)
                            <x-info-card label="Solde destination" :value="usd($this->soldeCompteDest)" color="text-blue-600" iconBg="bg-blue-100 dark:bg-blue-900/30" icon='<svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>' />
                        @else
                            <x-info-card label="Dernier mouvement" :value="$this->dernierMouvement ?? '-'" iconBg="bg-blue-100 dark:bg-blue-900/30" icon='<svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>' />
                        @endif
                        <x-info-card label="Aujourd'hui" :value="(string) $this->mouvementsAujourdhui" subtext="mouvements" iconBg="bg-orange-100 dark:bg-orange-900/30" icon='<svg class="w-5 h-5 text-orange-600 dark:text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>' />
                    </div>
                    @endif

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Date <span class="text-red-500">*</span></label>
                            <input type="date" wire:model="date_mouvement" readonly class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-gray-100 dark:bg-gray-600 text-gray-500 dark:text-gray-400 px-3 py-2 text-sm">
                            @error('date_mouvement') <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Référence auto</label>
                            <input type="text" value="{{ $mouvement_id ? $reference_number : $this->prochaineReference }}" readonly class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-gray-100 dark:bg-gray-600 text-gray-500 dark:text-gray-400 px-3 py-2 text-sm font-mono">
                        </div>
                    </div>

                    @if($this->estTransfert)
                        {{-- ==== TRANSFERT : source + destination ==== --}}
                        <div>
                            <x-financial-account-select
                                model="financial_account_id"
                                :accounts="$accounts"
                                label="Compte source (caisse / banque)"
                                placeholder="Sélectionnez le compte source"
                                required
                                help="Le transfert prélève sur ce compte." />
                        </div>
                        <div>
                            <x-financial-account-select
                                model="financial_account_dest_id"
                                :accounts="$accounts"
                                label="Compte destination"
                                placeholder="Sélectionnez le compte destination"
                                required
                                help="Le compte source et la destination doivent être différents." />
                            @error('financial_account_dest_id') <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                        </div>
                    @else
                        {{-- ==== ENCAISSEMENT / DECAISSEMENT ==== --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Montant <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500 dark:text-gray-400 text-sm">USD</span>
                                    <input type="number" step="0.01" min="0.01" wire:model.live="montant" class="w-full pl-12 rounded-lg border px-3 py-2 text-sm focus:ring-2 focus:border-indigo-500 {{ $this->montantInsuffisant ? 'border-red-400 dark:border-red-500 bg-red-50 dark:bg-red-900/20' : 'border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100' }}">
                                </div>
                                @error('montant') <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Provenance (module)</label>
                                <select wire:model.live="source_module" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                    <option value="">— Sans provenance liée —</option>
                                    @foreach($this->modulesDisponibles as $module)
                                        <option value="{{ $module->value }}">{{ $module->icon() }} {{ $module->label() }}</option>
                                    @endforeach
                                </select>
                                @error('source_module') <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        @if ($source_module)
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Bénéficiaire / Payeur</label>
                                <input type="text" wire:model="tiers" placeholder="Nom" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                @error('tiers') <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Compte comptable</label>
                                <select wire:model="account_id" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                    <option value="">— Aucun —</option>
                                    @foreach($comptes as $compte)
                                        <option value="{{ $compte->id }}">{{ $compte->code }} - {{ $compte->name }}</option>
                                    @endforeach
                                </select>
                                @error('account_id') <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                            </div>
                        </div>
                        @endif

                        <div>
                            <x-financial-account-select
                                model="financial_account_id"
                                :accounts="$accounts"
                                label="Compte financier (caisse / banque)"
                                placeholder="Sélectionnez le compte"
                                required
                                help="Une opération = un seul compte financier." />
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Mode de paiement</label>
                                <select wire:model="payment_method" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                    <option value="">— Sélectionnez —</option>
                                    <option value="ESPECES">Espèces</option>
                                    <option value="CHEQUE">Chèque</option>
                                    <option value="VIREMENT">Virement</option>
                                    <option value="CARTE">Carte Bancaire</option>
                                    <option value="PRELEVEMENT">Prélèvement</option>
                                    <option value="MOBILE">Mobile Money</option>
                                </select>
                                @error('payment_method') <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Référence interne</label>
                                <input type="text" wire:model="reference" placeholder="Générée automatiquement" readonly class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-gray-100 dark:bg-gray-600 text-gray-500 dark:text-gray-400 px-3 py-2 text-sm">
                                @error('reference') <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    @endif

                    @if($this->estTransfert)
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Montant <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500 dark:text-gray-400 text-sm">USD</span>
                                    <input type="number" step="0.01" min="0.01" wire:model.live="montant" class="w-full pl-12 rounded-lg border px-3 py-2 text-sm focus:ring-2 focus:border-indigo-500 {{ $this->montantInsuffisant ? 'border-red-400 dark:border-red-500 bg-red-50 dark:bg-red-900/20' : 'border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100' }}">
                                </div>
                                @error('montant') <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    @endif

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Motif</label>
                        <textarea wire:model="motif" rows="2" placeholder="{{ $this->estTransfert ? 'Motif du transfert (ex : approvisionnement caisse)' : 'Motif du mouvement' }}" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"></textarea>
                        @error('motif') <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Remarques</label>
                        <textarea wire:model="remarks" rows="2" placeholder="Informations complémentaires..." class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"></textarea>
                        @error('remarks') <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center justify-end space-x-3 pt-2 border-t border-gray-200 dark:border-gray-700">
                        <button type="button" @click="open = false; $wire.resetForm()" class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-lg transition-colors">
                            Annuler
                        </button>
                        <button type="submit"
                            class="px-4 py-2 text-sm font-medium text-white rounded-lg transition-all duration-200 {{ !$this->peutSauvegarder ? 'bg-gray-400 cursor-not-allowed' : ($this->estTransfert ? 'bg-blue-600 hover:bg-blue-700' : ($this->estDecaissement ? 'bg-red-600 hover:bg-red-700' : 'bg-green-600 hover:bg-green-700')) }} shadow-sm hover:shadow active:scale-[0.98]"
                            {{ !$this->peutSauvegarder ? 'disabled' : '' }}>
                            {{ $mouvement_id ? 'Mettre à jour' : 'Enregistrer' }}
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
