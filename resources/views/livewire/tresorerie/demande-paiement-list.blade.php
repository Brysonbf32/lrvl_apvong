<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Demandes de paiement</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Workflow de validation des paiements</p>
        </div>
        <div class="flex items-center gap-2 flex-wrap">
            <button @click="window.print()" title="Imprimer la liste filtrée" class="inline-flex items-center px-3 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-sm font-medium text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Imprimer
            </button>
            <a href="{{ $this->urlExportExcel() }}" title="Exporter la liste filtrée en Excel" class="inline-flex items-center px-3 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-sm font-medium text-emerald-700 dark:text-emerald-300 rounded-lg hover:bg-emerald-50 dark:hover:bg-emerald-900/20 transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Excel
            </a>
            <a href="{{ $this->urlExportPdf() }}" title="Exporter la liste filtrée en PDF" class="inline-flex items-center px-3 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-sm font-medium text-red-700 dark:text-red-300 rounded-lg hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2zm5-11l-4 4m0-4l4 4"/></svg>
                PDF
            </a>
            <button wire:click="$dispatch('openCreateDemandePaiement')" class="inline-flex items-center px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-lg transition-colors">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Nouvelle demande
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Total demandes</p>
            <p class="text-2xl font-bold font-mono text-gray-900 dark:text-white mt-2">{{ number_format($stats['total']) }}</p>
            <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">sur la sélection filtrée</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Montant total</p>
            <p class="text-2xl font-bold font-mono text-gray-900 dark:text-white mt-2">{{ number_format($stats['montant_total'], 2) }}</p>
            <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">cumul des montants</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">En attente de validation</p>
            <p class="text-2xl font-bold font-mono text-amber-600 dark:text-amber-400 mt-2">{{ number_format($stats['en_attente'], 2) }}</p>
            <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">brouillons → direction</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Payées / clôturées</p>
            <p class="text-2xl font-bold font-mono text-green-600 dark:text-green-400 mt-2">{{ number_format($stats['payees'], 2) }}</p>
            <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">{{ $stats['rejetees'] }} demande(s) rejetée(s)</p>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
        <div class="p-4 border-b border-gray-200 dark:border-gray-700">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Recherche</label>
                    <input type="text" wire:model.live="search" placeholder="Réf., intitulé, bénéficiaire..." class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Statut</label>
                    <select wire:model.change="selectedStatut" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                        <option value="">Tous</option>
                        @foreach($this->statuts as $val => $lib)
                            <option value="{{ $val }}">{{ $lib }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Type</label>
                    <select wire:model.change="selectedType" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                        <option value="">Tous</option>
                        @foreach($this->typesPaiement as $val => $lib)
                            <option value="{{ $val }}">{{ $lib }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Date début</label>
                        <input type="date" wire:model="dateFrom" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Date fin</label>
                        <input type="date" wire:model="dateTo" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                    </div>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 dark:bg-gray-700/50">
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Date</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Réf.</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Intitulé</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Bénéficiaire</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Montant</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Statut</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($demandes as $d)
                        <tr wire:key="demande-{{ $d->id }}" class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                            <td class="px-4 py-3 text-gray-500 dark:text-gray-400 whitespace-nowrap">{{ $d->date_demande?->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 font-mono text-xs text-gray-900 dark:text-gray-100">{{ $d->reference }}</td>
                            <td class="px-4 py-3 text-gray-900 dark:text-gray-100 font-medium">{{ $d->intitule }}</td>
                            <td class="px-4 py-3 text-gray-600 dark:text-gray-400">{{ $d->beneficiaire ?? '—' }}</td>
                            <td class="px-4 py-3 text-right font-mono text-emerald-600 dark:text-emerald-400">{{ number_format($d->montant, 2) }}</td>
                            <td class="px-4 py-3">
                                @php
                                    $badge = match($d->statut) {
                                        'BROUILLON' => 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200',
                                        'SOUMIS' => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
                                        'VALIDE_RESPONSABLE' => 'bg-indigo-100 text-indigo-800 dark:bg-indigo-900 dark:text-indigo-200',
                                        'VALIDE_FINANCE' => 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200',
                                        'VALIDE_DIRECTION' => 'bg-amber-100 text-amber-800 dark:bg-amber-900 dark:text-amber-200',
                                        'PAYE' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
                                        'REJETE' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
                                        default => 'bg-gray-100 text-gray-800',
                                    };
                                    $label = match($d->statut) {
                                        'BROUILLON' => 'Brouillon',
                                        'SOUMIS' => 'Soumis',
                                        'VALIDE_RESPONSABLE' => 'Resp. ✓',
                                        'VALIDE_FINANCE' => 'Fin. ✓',
                                        'VALIDE_DIRECTION' => 'Dir. ✓',
                                        'PAYE' => 'Payé',
                                        'REJETE' => 'Rejeté',
                                        default => $d->statut,
                                    };
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $badge }}">{{ $label }}</span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="flex items-center justify-end space-x-1">
                                    <a href="{{ route('tresorerie.demandes-paiement.show', $d->id) }}" title="Voir la fiche détaillée" class="px-2 py-1 text-gray-500 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-indigo-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zm9 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    </a>
                                    @if($d->statut === 'BROUILLON')
                                        <button wire:click="soumettre({{ $d->id }})" wire:confirm="Soumettre cette demande ?" class="px-2.5 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-medium rounded-lg dark:bg-blue-900/30 dark:text-blue-300 dark:hover:bg-blue-900/50">Soumettre</button>
                                    @endif
                                    @if($d->statut === 'SOUMIS')
                                        <button wire:click="validerResponsable({{ $d->id }})" wire:confirm="Valider en tant que responsable ?" class="px-2.5 py-1.5 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-medium rounded-lg dark:bg-indigo-900/30 dark:text-indigo-300 dark:hover:bg-indigo-900/50">Resp.</button>
                                        <button wire:click="rejeter({{ $d->id }}, 'RESPONSABLE')" wire:confirm="Rejeter cette demande ?" class="px-2.5 py-1.5 bg-red-50 hover:bg-red-100 text-red-700 text-xs font-medium rounded-lg dark:bg-red-900/30 dark:text-red-300 dark:hover:bg-red-900/50">Rejeter</button>
                                    @endif
                                    @if($d->statut === 'VALIDE_RESPONSABLE')
                                        <button wire:click="validerFinance({{ $d->id }})" wire:confirm="Valider en tant que finances ?" class="px-2.5 py-1.5 bg-purple-50 hover:bg-purple-100 text-purple-700 text-xs font-medium rounded-lg dark:bg-purple-900/30 dark:text-purple-300 dark:hover:bg-purple-900/50">Finances</button>
                                        <button wire:click="rejeter({{ $d->id }}, 'FINANCE')" wire:confirm="Rejeter cette demande ?" class="px-2.5 py-1.5 bg-red-50 hover:bg-red-100 text-red-700 text-xs font-medium rounded-lg dark:bg-red-900/30 dark:text-red-300 dark:hover:bg-red-900/50">Rejeter</button>
                                    @endif
                                    @if($d->statut === 'VALIDE_FINANCE')
                                        <button wire:click="validerDirection({{ $d->id }})" wire:confirm="Valider en tant que direction ?" class="px-2.5 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-700 text-xs font-medium rounded-lg dark:bg-amber-900/30 dark:text-amber-300 dark:hover:bg-amber-900/50">Direction</button>
                                        <button wire:click="rejeter({{ $d->id }}, 'DIRECTION')" wire:confirm="Rejeter cette demande ?" class="px-2.5 py-1.5 bg-red-50 hover:bg-red-100 text-red-700 text-xs font-medium rounded-lg dark:bg-red-900/30 dark:text-red-300 dark:hover:bg-red-900/50">Rejeter</button>
                                    @endif
                                    @if($d->statut === 'VALIDE_DIRECTION')
                                        <button wire:click="decaisser({{ $d->id }})" wire:confirm="Effectuer le décaissement ?" class="px-2.5 py-1.5 bg-green-50 hover:bg-green-100 text-green-700 text-xs font-medium rounded-lg dark:bg-green-900/30 dark:text-green-300 dark:hover:bg-green-900/50">Payer</button>
                                    @endif
                                    @if($d->statut === 'BROUILLON')
                                        <button wire:click="supprimer({{ $d->id }})" wire:confirm="Supprimer cette demande ?" class="px-2 py-1 text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-200">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-12 text-center">
                                <svg class="w-12 h-12 mx-auto text-gray-300 dark:text-gray-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                <p class="text-gray-500 dark:text-gray-400 font-medium">Aucune demande trouvée</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <p class="text-sm text-gray-500 dark:text-gray-400">Total : {{ $demandes->total() }} demande(s)</p>
                <div>{{ $demandes->links() }}</div>
            </div>
        </div>
    </div>

    @livewire('tresorerie.demande-paiement-form')
</div>
