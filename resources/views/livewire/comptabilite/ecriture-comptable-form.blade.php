<div>
    <div x-data="{ open: $wire.$entangle('showModal') }" x-show="open" x-cloak class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div x-show="open" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-500/75 dark:bg-gray-900/80 transition-opacity" @click="open = false"></div>

            <div x-show="open" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="relative bg-white dark:bg-gray-800 rounded-xl shadow-xl border border-gray-200 dark:border-gray-700 text-left overflow-hidden w-full max-w-4xl transform transition-all">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between gap-4">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white" id="modal-title">
                            {{ $ecriture_id ? 'Modifier l\'écriture' : 'Nouvelle écriture (Opérations Diverses)' }}
                        </h3>
                        <p class="mt-1 text-xs font-medium text-gray-500 dark:text-gray-400">Journal OD · Période ouverte requise</p>
                    </div>
                    <button @click="open = false; $wire.resetForm()" class="shrink-0 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition-colors" title="Fermer">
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

                    @if ($this->journalOD)
                        <x-alert type="info" title="Écriture d'opérations diverses" :dismissible="false">
                            Journal : <strong>{{ $this->journalOD->code }}</strong> — {{ $this->journalOD->libelle }} • Référence générée automatiquement.
                        </x-alert>
                    @else
                        <x-alert type="error" title="Journal OD indisponible" :dismissible="false">
                            Le journal des opérations diverses (OD) est introuvable ou inactif.
                        </x-alert>
                    @endif

                    @if ($date_ecriture && !$this->periodeOuverte)
                        <x-alert type="error" title="Période clôturée" :dismissible="false">
                            La date {{ $date_ecriture }} ne se situe dans aucun exercice ouvert.
                        </x-alert>
                    @endif

                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">N° Écriture (auto)</label>
                            <input type="text" value="{{ $this->prochaineReference }}" readonly disabled class="w-full rounded-lg border border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-600/50 text-gray-500 dark:text-gray-400 px-3 py-2 text-sm font-mono">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Date d'écriture <span class="text-red-500">*</span></label>
                            @if ($this->peutBackdater)
                                <input type="date" wire:model.live="date_ecriture" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            @else
                                <input type="date" wire:model="date_ecriture" readonly disabled class="w-full rounded-lg border border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-600/50 text-gray-500 dark:text-gray-400 px-3 py-2 text-sm">
                                <p class="mt-1 text-xs text-gray-400 dark:text-gray-500">Date du jour (serveur)</p>
                            @endif
                            @error('date_ecriture') <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Référence pièce <span class="text-red-500">*</span></label>
                            <input type="text" wire:model="reference_piece" placeholder="Ex: FAC-2024-001" aria-required="true" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            @error('reference_piece') <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    @if ($isBackdating)
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Motif de la saisie rétroactive <span class="text-red-500">*</span></label>
                            <textarea wire:model="motif_backdating" rows="2" placeholder="Justifiez la date antérieure (ex : pièce reçue tardivement, régularisation...)" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"></textarea>
                            @error('motif_backdating') <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                        </div>
                    @endif

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Libellé <span class="text-red-500">*</span></label>
                        <input type="text" wire:model="libelle" placeholder="Libellé de l'écriture" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        @error('libelle') <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Lignes d'écriture <span class="text-red-500">*</span></label>
                            <button type="button" wire:click="ajouterLigne" class="inline-flex items-center px-3 py-1.5 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-medium rounded-lg transition-colors dark:bg-indigo-900/30 dark:text-indigo-300 dark:hover:bg-indigo-900/50">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                Ajouter une ligne
                            </button>
                        </div>

                        <div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-700">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="bg-gray-50 dark:bg-gray-700/50">
                                        <th class="px-3 py-2 text-left font-semibold text-gray-600 dark:text-gray-300 w-56">Compte</th>
                                        <th class="px-3 py-2 text-left font-semibold text-gray-600 dark:text-gray-300">Libellé ligne</th>
                                        <th class="px-3 py-2 text-right font-semibold text-gray-600 dark:text-gray-300 w-32">Débit</th>
                                        <th class="px-3 py-2 text-right font-semibold text-gray-600 dark:text-gray-300 w-32">Crédit</th>
                                        <th class="px-3 py-2 w-10"></th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                    @foreach ($lignes as $index => $ligne)
                                        <tr wire:key="ligne-{{ $index }}">
                                            <td class="px-3 py-2">
                                                <select wire:model.live="lignes.{{ $index }}.compte_id" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-2 py-1.5 text-xs focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                                    <option value="">— Sélectionnez —</option>
                                                    @foreach ($comptes as $compte)
                                                        <option value="{{ $compte->id }}">{{ $compte->code }} — {{ $compte->libelle }}</option>
                                                    @endforeach
                                                </select>
                                                @error('lignes.' . $index . '.compte_id') <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                                            </td>
                                            <td class="px-3 py-2">
                                                <input type="text" wire:model.live="lignes.{{ $index }}.libelle" placeholder="Libellé (optionnel)" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-2 py-1.5 text-xs focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                            </td>
                                            <td class="px-3 py-2">
                                                <input type="number" step="0.01" min="0" wire:model.live="lignes.{{ $index }}.debit" placeholder="0,00" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-2 py-1.5 text-xs text-right focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                                @error('lignes.' . $index . '.debit') <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                                            </td>
                                            <td class="px-3 py-2">
                                                <input type="number" step="0.01" min="0" wire:model.live="lignes.{{ $index }}.credit" placeholder="0,00" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-2 py-1.5 text-xs text-right focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                                @error('lignes.' . $index . '.credit') <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                                            </td>
                                            <td class="px-3 py-2">
                                                <button type="button" wire:click="supprimerLigne({{ $index }})" class="text-red-500 hover:text-red-700 dark:hover:text-red-300 transition-colors" title="Supprimer la ligne">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="bg-gray-50 dark:bg-gray-700/50 border-t border-gray-200 dark:border-gray-700">
                                    <tr>
                                        <td colspan="2" class="px-3 py-2 text-right font-semibold text-gray-700 dark:text-gray-300">Totaux</td>
                                        <td class="px-3 py-2 text-right font-mono font-semibold text-emerald-700 dark:text-emerald-300">{{ number_format($this->totalDebit, 2, ',', ' ') }}</td>
                                        <td class="px-3 py-2 text-right font-mono font-semibold text-sky-700 dark:text-sky-300">{{ number_format($this->totalCredit, 2, ',', ' ') }}</td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td colspan="5" class="px-3 py-2">
                                            @if ($this->equilibre)
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-emerald-50 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300">
                                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                                    Écriture équilibrée
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-red-50 text-red-700 dark:bg-red-900/30 dark:text-red-300">
                                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                                    Déséquilibre : Débit {{ number_format($this->totalDebit, 2, ',', ' ') }} ≠ Crédit {{ number_format($this->totalCredit, 2, ',', ' ') }}
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        @error('lignes') <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center justify-end space-x-3 pt-2 border-t border-gray-200 dark:border-gray-700">
                        <button type="button" @click="open = false; $wire.resetForm()" class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-lg transition-colors">
                            Annuler
                        </button>
                        <button type="submit"
                            class="px-4 py-2 text-sm font-medium text-white rounded-lg transition-all duration-200 {{ !$this->peutSauvegarder ? 'bg-gray-400 cursor-not-allowed' : 'bg-indigo-600 hover:bg-indigo-700 shadow-sm hover:shadow active:scale-[0.98]' }}"
                            {{ !$this->peutSauvegarder ? 'disabled' : '' }}>
                            {{ $ecriture_id ? 'Mettre à jour' : 'Enregistrer' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
