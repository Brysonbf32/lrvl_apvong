<div class="space-y-6">
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Écritures Comptables</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Gestion des écritures comptables</p>
        </div>
        <div class="flex items-center gap-2">
            @if ($this->canExporter())
                <button wire:click="exportCsv" wire:loading.attr="disabled" class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-lg transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Excel
                </button>
            @endif
            @if (auth()->user()?->can('compabilite.ecriture.imprimer'))
                <button wire:click="imprimer" class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white text-sm font-medium rounded-lg transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4H7v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    Imprimer
                </button>
            @endif
            @if ($this->canCreer())
                <button wire:click="$dispatch('openCreateEcriture')" class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Nouvelle Écriture
                </button>
            @endif
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
        <div class="p-4 border-b border-gray-200 dark:border-gray-700">
            <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-3">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Recherche</label>
                    <input type="text" wire:model.live.debounce.300ms="search" placeholder="N°, libellé, compte..." class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Statut</label>
                    <select wire:model.change="selectedStatut" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Tous</option>
                        <option value="BROUILLON">Brouillon</option>
                        <option value="VALIDE">Validé</option>
                        <option value="COMPTABILISE">Comptabilisé</option>
                        <option value="ANNULE">Annulé</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Journal</label>
                    <select wire:model.change="selectedJournal" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Tous</option>
                        @foreach($this->journaux as $journal)
                            <option value="{{ $journal->id }}">{{ $journal->code }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Module</label>
                    <select wire:model.change="selectedModule" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Tous</option>
                        <option value="TRESORERIE">Trésorerie</option>
                        <option value="ACHATS">Achats</option>
                        <option value="VENTES">Ventes</option>
                        <option value="STOCKS">Stocks</option>
                        <option value="RH">RH</option>
                        <option value="IMMOBILISATIONS">Immobilisations</option>
                        <option value="AGR">AGR</option>
                        <option value="FINANCEMENTS">Financements</option>
                        <option value="BUDGETS">Budgets</option>
                        <option value="TVA">TVA</option>
                        <option value="OD">OD</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Du</label>
                    <input type="date" wire:model.change="dateDebut" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Au</label>
                    <input type="date" wire:model.change="dateFin" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 dark:bg-gray-700/50">
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">N° Écriture</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Journal</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Date</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Libellé</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Pièce</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Module</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Débit</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Crédit</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Statut</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($ecritures as $ecriture)
                        @php
                            $debit = (float) $ecriture->lignes->sum('debit');
                            $credit = (float) $ecriture->lignes->sum('credit');
                        @endphp
                        <tr wire:key="ecriture-{{ $ecriture->id }}" class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                            <td class="px-4 py-3 font-mono font-medium text-indigo-600 dark:text-indigo-400">{{ $ecriture->numero_ecriture }}</td>
                            <td class="px-4 py-3 text-gray-900 dark:text-gray-100">{{ $ecriture->journal?->code ?? '—' }}</td>
                            <td class="px-4 py-3 text-gray-500 dark:text-gray-400">{{ $ecriture->date_ecriture?->format('d/m/Y') ?? '—' }}</td>
                            <td class="px-4 py-3 text-gray-900 dark:text-gray-100 max-w-xs truncate">{{ $ecriture->libelle }}</td>
                            <td class="px-4 py-3 text-gray-500 dark:text-gray-400 font-mono text-xs">{{ $ecriture->reference_piece ?? '—' }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                    {{ $ecriture->module_source_label }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right font-mono text-gray-900 dark:text-gray-100">{{ number_format($debit, 2, ',', ' ') }}</td>
                            <td class="px-4 py-3 text-right font-mono text-gray-900 dark:text-gray-100">{{ number_format($credit, 2, ',', ' ') }}</td>
                            <td class="px-4 py-3">
                                @php
                                    $statutBadge = match($ecriture->statut) {
                                        'BROUILLON' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
                                        'VALIDE' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
                                        'COMPTABILISE' => 'bg-indigo-100 text-indigo-800 dark:bg-indigo-900 dark:text-indigo-200',
                                        'ANNULE' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
                                        default => 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200',
                                    };
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statutBadge }}">
                                    {{ ucfirst(strtolower($ecriture->statut)) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="flex items-center justify-end space-x-2">
                                    <button wire:click="showDetail({{ $ecriture->id }})" class="inline-flex items-center px-3 py-1.5 bg-gray-50 hover:bg-gray-100 text-gray-700 text-xs font-medium rounded-lg transition-colors dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        Détail
                                    </button>
                                    @if ($ecriture->statut === 'BROUILLON' && $this->canSupprimer())
                                        <button wire:click="cancel({{ $ecriture->id }})" wire:confirm="Annuler cette écriture ? Son historique et ses lignes seront conservés." class="inline-flex items-center px-3 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-700 text-xs font-medium rounded-lg transition-colors dark:bg-amber-900/30 dark:text-amber-300 dark:hover:bg-amber-900/50">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            Annuler
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="px-4 py-12 text-center">
                                <svg class="w-12 h-12 mx-auto text-gray-300 dark:text-gray-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                <p class="text-gray-500 dark:text-gray-400 font-medium">Aucune écriture trouvée</p>
                                <p class="text-gray-400 dark:text-gray-500 text-sm mt-1">Modifiez vos filtres ou créez une nouvelle écriture.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700 flex items-center justify-between">
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Total : <span class="font-medium text-gray-700 dark:text-gray-300">{{ $ecritures->total() }}</span> écriture(s)
            </p>
            <div class="flex items-center space-x-2">
                {{ $ecritures->links() }}
            </div>
        </div>
    </div>

    @if ($detail)
    <div class="fixed inset-0 z-50 overflow-y-auto" x-data x-cloak>
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div class="fixed inset-0 bg-gray-500/75 dark:bg-gray-900/80 transition-opacity" @click="$wire.closeDetail()"></div>
            <div class="relative bg-white dark:bg-gray-800 rounded-xl shadow-xl border border-gray-200 dark:border-gray-700 text-left overflow-hidden w-full max-w-3xl transform transition-all">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Détail de l'écriture</h3>
                    <button @click="$wire.closeDetail()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="px-6 py-4 space-y-4">
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 text-sm">
                        <div>
                            <p class="text-xs font-medium text-gray-500 dark:text-gray-400">N° Écriture</p>
                            <p class="font-mono text-indigo-600 dark:text-indigo-400 font-medium">{{ $detail->numero_ecriture }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Journal</p>
                            <p class="text-gray-900 dark:text-gray-100">{{ $detail->journal?->code }} — {{ $detail->journal?->libelle }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Date</p>
                            <p class="text-gray-900 dark:text-gray-100">{{ $detail->date_ecriture?->format('d/m/Y') }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Module</p>
                            <p class="text-gray-900 dark:text-gray-100">{{ $detail->module_source_label }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Pièce source</p>
                            <p class="font-mono text-xs text-gray-900 dark:text-gray-100">{{ $detail->reference_piece ?? '—' }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Statut</p>
                            <p class="text-gray-900 dark:text-gray-100">{{ ucfirst(strtolower($detail->statut)) }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Créé par</p>
                            <p class="text-gray-900 dark:text-gray-100">{{ $detail->creePar?->name ?? '—' }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Validé par</p>
                            <p class="text-gray-900 dark:text-gray-100">{{ $detail->validePar?->name ?? '—' }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Modifié par</p>
                            <p class="text-gray-900 dark:text-gray-100">{{ $detail->updatedPar?->name ?? '—' }}</p>
                        </div>
                    </div>

                    <div>
                        <p class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Libellé</p>
                        <p class="text-gray-900 dark:text-gray-100">{{ $detail->libelle }}</p>
                        @if ($detail->motif_annulation)
                            <p class="mt-2 text-sm text-red-600 dark:text-red-400"><strong>Motif d'annulation :</strong> {{ $detail->motif_annulation }}</p>
                        @endif
                    </div>

                    <div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-700">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="bg-gray-50 dark:bg-gray-700/50">
                                    <th class="px-3 py-2 text-left font-semibold text-gray-600 dark:text-gray-300">Compte</th>
                                    <th class="px-3 py-2 text-left font-semibold text-gray-600 dark:text-gray-300">Libellé</th>
                                    <th class="px-3 py-2 text-left font-semibold text-gray-600 dark:text-gray-300">Projet / Bailleur</th>
                                    <th class="px-3 py-2 text-right font-semibold text-gray-600 dark:text-gray-300">Débit</th>
                                    <th class="px-3 py-2 text-right font-semibold text-gray-600 dark:text-gray-300">Crédit</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach ($detail->lignes as $ligne)
                                    <tr>
                                        <td class="px-3 py-2 font-mono text-xs text-gray-900 dark:text-gray-100">
                                            {{ $ligne->compte?->code }} <span class="text-gray-500 dark:text-gray-400">{{ $ligne->compte?->libelle }}</span>
                                        </td>
                                        <td class="px-3 py-2 text-gray-900 dark:text-gray-100">{{ $ligne->libelle }}</td>
                                        <td class="px-3 py-2 text-xs text-gray-500 dark:text-gray-400">
                                            @if ($ligne->projet)
                                                {{ $ligne->projet->reference_contrat ?? 'Projet #' . $ligne->projet_id }}
                                            @endif
                                            @if ($ligne->bailleur)
                                                @if ($ligne->projet) · @endif
                                                {{ $ligne->bailleur->nom ?? $ligne->bailleur->code ?? ('Bailleur #' . $ligne->bailleur_id) }}
                                            @endif
                                            @if (!$ligne->projet && !$ligne->bailleur)
                                                —
                                            @endif
                                        </td>
                                        <td class="px-3 py-2 text-right font-mono text-gray-900 dark:text-gray-100">{{ number_format($ligne->debit, 2, ',', ' ') }}</td>
                                        <td class="px-3 py-2 text-right font-mono text-gray-900 dark:text-gray-100">{{ number_format($ligne->credit, 2, ',', ' ') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="bg-gray-50 dark:bg-gray-700/50 border-t border-gray-200 dark:border-gray-700">
                                <tr>
                                    <td colspan="3" class="px-3 py-2 text-right font-semibold text-gray-700 dark:text-gray-300">Totaux</td>
                                    <td class="px-3 py-2 text-right font-mono font-semibold text-gray-900 dark:text-gray-100">{{ number_format($detail->total_debit, 2, ',', ' ') }}</td>
                                    <td class="px-3 py-2 text-right font-mono font-semibold text-gray-900 dark:text-gray-100">{{ number_format($detail->total_credit, 2, ',', ' ') }}</td>
                                </tr>
                                <tr>
                                    <td colspan="5" class="px-3 py-2">
                                        @if ($detail->equilibre)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                                Écriture équilibrée
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">
                                                Déséquilibre
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <div wire:loading wire:target="search, selectedStatut, selectedJournal, selectedModule, dateDebut, dateFin, filter, exportCsv" class="fixed inset-0 bg-black/20 z-40 flex items-center justify-center">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-xl p-6 flex items-center space-x-3">
            <svg class="animate-spin h-5 w-5 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Chargement...</span>
        </div>
    </div>

    @if ($this->canCreer())
        @livewire('comptabilite.ecriture-comptable-form')
    @endif
</div>
