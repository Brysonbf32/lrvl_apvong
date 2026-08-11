<div class="space-y-6">
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h2 class="text-lg font-bold text-gray-900 dark:text-white">Bulletins de paie</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Validez et payez les bulletins calculés</p>
        </div>
        <div class="flex items-center gap-2 flex-wrap">
            @can('paie.export')
                <a href="{{ route('paie.export.bulletins.pdf', ['search' => $search, 'selectedStatut' => $selectedStatut]) }}" class="inline-flex items-center px-3 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-xs font-medium text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors" title="Rapport PDF des bulletins">
                    <svg class="w-4 h-4 mr-1.5 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"/></svg>
                    Bulletins PDF
                </a>
                <a href="{{ route('paie.export.bulletins.excel', ['search' => $search, 'selectedStatut' => $selectedStatut]) }}" class="inline-flex items-center px-3 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-xs font-medium text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors" title="Export Excel des bulletins">
                    <svg class="w-4 h-4 mr-1.5 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v18l-3-3m3 3l3-3M5 5h7a2 2 0 012 2v6"/></svg>
                    Bulletins Excel
                </a>
                <a href="{{ route('paie.export.paiements.pdf') }}" class="inline-flex items-center px-3 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-xs font-medium text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors" title="Rapport PDF des paiements">
                    <svg class="w-4 h-4 mr-1.5 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"/></svg>
                    Paiements PDF
                </a>
                <a href="{{ route('paie.export.paiements.excel') }}" class="inline-flex items-center px-3 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-xs font-medium text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors" title="Export Excel des paiements">
                    <svg class="w-4 h-4 mr-1.5 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v18l-3-3m3 3l3-3M5 5h7a2 2 0 012 2v6"/></svg>
                    Paiements Excel
                </a>
            @endcan
        </div>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Masse salariale (mois)</p>
            <p class="text-xl font-bold text-indigo-600 dark:text-indigo-400 mt-1">{{ usd($this->stats['masse_mensuelle']) }}</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Net versé (mois)</p>
            <p class="text-xl font-bold text-green-600 dark:text-green-400 mt-1">{{ usd($this->stats['net_mensuel']) }}</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Effectifs (mois)</p>
            <p class="text-xl font-bold text-gray-900 dark:text-white mt-1">{{ $this->stats['effectifs'] }}</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">En attente de paiement</p>
            <p class="text-xl font-bold text-amber-600 dark:text-amber-400 mt-1">{{ $this->stats['en_attente_paiement'] }}</p>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
        <div class="p-4 border-b border-gray-200 dark:border-gray-700">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Recherche</label>
                    <input type="text" wire:model.live="search" placeholder="Période ou employé..." class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Statut</label>
                    <select wire:model.change="selectedStatut" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Tous les statuts</option>
                        <option value="BROUILLON">Brouillon</option>
                        <option value="CALCULE">Calculé</option>
                        <option value="VALIDE">Validé</option>
                        <option value="PAYE">Payé</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 dark:bg-gray-700/50">
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Employé</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Département</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Période</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Brut</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Retenues</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Net</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Statut</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Paiement</th>
                        <th class="px-4 py-3 text-center font-semibold text-gray-600 dark:text-gray-300">Anomalies</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($bulletins as $bulletin)
                        <tr wire:key="bulletin-{{ $bulletin->id }}" class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                            <td class="px-4 py-3 text-gray-900 dark:text-gray-100">
                                <p class="font-medium">{{ $bulletin->employe?->nom }} {{ $bulletin->employe?->prenom }}</p>
                                <p class="text-xs text-gray-400 dark:text-gray-500 font-mono">{{ $bulletin->employe?->matricule ?? ('EMP-'.str_pad((string) $bulletin->employe_id, 4, '0', STR_PAD_LEFT)) }}</p>
                            </td>
                            <td class="px-4 py-3 text-gray-600 dark:text-gray-400">{{ $bulletin->employe?->departement?->nom ?? '—' }}</td>
                            <td class="px-4 py-3 font-mono text-sm text-gray-600 dark:text-gray-400">{{ $bulletin->periode }}</td>
                            <td class="px-4 py-3 text-right font-mono text-gray-900 dark:text-gray-100">{{ usd((float) $bulletin->salaire_brut) }}</td>
                            <td class="px-4 py-3 text-right font-mono text-red-600 dark:text-red-400">{{ usd((float) $bulletin->total_deductions) }}</td>
                            <td class="px-4 py-3 text-right font-mono font-medium text-gray-900 dark:text-gray-100">{{ usd((float) $bulletin->salaire_net) }}</td>
                            <td class="px-4 py-3">
                                @php
                                    $statutBadge = match($bulletin->statut) {
                                        'BROUILLON' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
                                        'CALCULE' => 'bg-amber-100 text-amber-800 dark:bg-amber-900 dark:text-amber-200',
                                        'VALIDE' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
                                        'PAYE' => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
                                        default => 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200',
                                    };
                                    $paiement = $bulletin->paiement;
                                    $paiementBadge = match($paiement?->statut) {
                                        'EFFECTUE' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
                                        'EN_ATTENTE' => 'bg-amber-100 text-amber-800 dark:bg-amber-900 dark:text-amber-200',
                                        'ECHOUE' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
                                        default => null,
                                    };
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statutBadge }}">{{ $bulletin->statutLabel() }}</span>
                            </td>
                            <td class="px-4 py-3">
                                @if($paiement)
                                    <div class="flex flex-col gap-0.5">
                                        <span class="inline-flex items-center gap-1.5">
                                            <span class="text-gray-600 dark:text-gray-400">{{ $paiement->mode_paiement }}</span>
                                            @if($paiementBadge)
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium {{ $paiementBadge }}">{{ $paiement->statut }}</span>
                                            @endif
                                        </span>
                                        <span class="text-xs text-gray-400 dark:text-gray-500">
                                            {{ $paiement->date_paiement?->format('d/m/Y') }} · {{ $paiement->reference }}
                                        </span>
                                    </div>
                                @else
                                    <span class="text-gray-400 dark:text-gray-500">—</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center">
                                @php
                                    $anomalies = $bulletin->anomalies ?? [];
                                    $nbAnomalies = count($anomalies);
                                    $bloquantes = $nbAnomalies > 0 ? app(\App\Services\PayrollService::class)->anomaliesBloquantes($anomalies) : [];
                                @endphp
                                @if($nbAnomalies > 0)
                                    <span class="inline-flex items-center justify-center w-7 h-7 rounded-full {{ count($bloquantes) > 0 ? 'bg-red-100 text-red-700 dark:bg-red-900/50 dark:text-red-300' : 'bg-amber-100 text-amber-700 dark:bg-amber-900/50 dark:text-amber-300' }}" title="{{ count($bloquantes) > 0 ? $nbAnomalies.' anomalie(s) dont '.count($bloquantes).' bloquante(s)' : $nbAnomalies.' anomalie(s) non bloquante(s)' }}">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                    </span>
                                @else
                                    <span class="text-gray-300 dark:text-gray-600">—</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="flex items-center justify-end space-x-2">
                                    <button wire:click="voir({{ $bulletin->id }})" class="inline-flex items-center px-3 py-1.5 bg-gray-50 hover:bg-gray-100 text-gray-700 text-xs font-medium rounded-lg transition-colors dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        Détail
                                    </button>
                                    @can('paie.export')
                                        <a href="{{ route('paie.export.bulletin.pdf', $bulletin->id) }}" target="_blank" class="inline-flex items-center px-3 py-1.5 bg-gray-50 hover:bg-gray-100 text-gray-700 text-xs font-medium rounded-lg transition-colors dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600" title="Fiche de paie PDF">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"/></svg>
                                            PDF
                                        </a>
                                    @endcan
                                    @if(in_array($bulletin->statut, ['BROUILLON', 'CALCULE'], true) && auth()->user()->can('paie.bulletin.valider'))
                                        <button wire:click="valider({{ $bulletin->id }})" class="inline-flex items-center px-3 py-1.5 bg-green-50 hover:bg-green-100 text-green-700 text-xs font-medium rounded-lg transition-colors dark:bg-green-900/30 dark:text-green-300 dark:hover:bg-green-900/50">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                            Valider
                                        </button>
                                    @endif
                                    @if($bulletin->statut === 'VALIDE' && auth()->user()->can('paie.paiement.effectuer'))
                                        <button wire:click="payer({{ $bulletin->id }})" class="inline-flex items-center px-3 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-xs font-medium rounded-lg transition-colors dark:bg-emerald-900/30 dark:text-emerald-300 dark:hover:bg-emerald-900/50">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                            Payer
                                        </button>
                                    @endif
                                    @if(! in_array($bulletin->statut, ['VALIDE', 'PAYE'], true))
                                        <button wire:click="delete({{ $bulletin->id }})" wire:confirm="Êtes-vous sûr de vouloir supprimer ce bulletin ?" class="inline-flex items-center px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-700 text-xs font-medium rounded-lg transition-colors dark:bg-red-900/30 dark:text-red-300 dark:hover:bg-red-900/50">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            Supprimer
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="px-4 py-12 text-center">
                                <svg class="w-12 h-12 mx-auto text-gray-300 dark:text-gray-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                <p class="text-gray-500 dark:text-gray-400 font-medium">Aucun bulletin trouvé</p>
                                <p class="text-gray-400 dark:text-gray-500 text-sm mt-1">Modifiez vos filtres ou générez la paie depuis l'onglet « Calcul de paie ».</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700 flex items-center justify-between">
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Total : <span class="font-medium text-gray-700 dark:text-gray-300">{{ $bulletins->total() }}</span> bulletin(s)
            </p>
            <div class="flex items-center space-x-2">
                {{ $bulletins->links() }}
            </div>
        </div>
    </div>

    <div wire:loading wire:target="search, selectedStatut, filter" class="fixed inset-0 bg-black/20 z-40 flex items-center justify-center">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-xl p-6 flex items-center space-x-3">
            <svg class="animate-spin h-5 w-5 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Chargement...</span>
        </div>
    </div>

    @if($detail)
    <div class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4" wire:key="modal-bulletin-detail">
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl w-full max-w-3xl max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between p-5 border-b border-gray-200 dark:border-gray-700">
                <div>
                    <h2 class="text-lg font-bold text-gray-900 dark:text-white">Bulletin de paie</h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">
                        {{ $detail->employe?->nomComplet() ?? ('Employé #'.$detail->employe_id) }} · {{ $detail->periode }}
                    </p>
                </div>
                <button wire:click="fermerDetail" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="p-5 space-y-5">
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $detail->statutBadgeColor() }}">{{ $detail->statutLabel() }}</span>
                    @if($detail->periodePaie)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300">Période : {{ $detail->periodePaie->statutLabel() }}</span>
                    @endif
                    @if($detail->paiement)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900/50 dark:text-blue-300">{{ $detail->paiement->statut }} · {{ $detail->paiement->mode_paiement }}</span>
                    @endif
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                    <div class="bg-gray-50 dark:bg-gray-700/30 rounded-lg p-3">
                        <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Salaire brut</p>
                        <p class="text-lg font-bold text-gray-900 dark:text-white mt-1">{{ usd((float) $detail->salaire_brut) }}</p>
                    </div>
                    <div class="bg-gray-50 dark:bg-gray-700/30 rounded-lg p-3">
                        <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Total gains</p>
                        <p class="text-lg font-bold text-gray-900 dark:text-white mt-1">{{ usd((float) $detail->total_gains) }}</p>
                    </div>
                    <div class="bg-gray-50 dark:bg-gray-700/30 rounded-lg p-3">
                        <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Total déductions</p>
                        <p class="text-lg font-bold text-red-600 dark:text-red-400 mt-1">{{ usd((float) $detail->total_deductions) }}</p>
                    </div>
                    <div class="bg-gray-50 dark:bg-gray-700/30 rounded-lg p-3">
                        <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Charges patronales</p>
                        <p class="text-lg font-bold text-amber-600 dark:text-amber-400 mt-1">{{ usd((float) $detail->charges_patronales) }}</p>
                    </div>
                    <div class="col-span-2 bg-indigo-50 dark:bg-indigo-900/20 rounded-lg p-3">
                        <p class="text-xs font-medium text-indigo-600 dark:text-indigo-300 uppercase tracking-wide">Salaire net</p>
                        <p class="text-xl font-bold text-indigo-700 dark:text-indigo-300 mt-1">{{ usd((float) $detail->salaire_net) }}</p>
                    </div>
                    <div class="bg-gray-50 dark:bg-gray-700/30 rounded-lg p-3">
                        <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Absences</p>
                        <p class="text-lg font-bold text-gray-900 dark:text-white mt-1">{{ (float) $detail->nb_absences }}</p>
                    </div>
                    <div class="bg-gray-50 dark:bg-gray-700/30 rounded-lg p-3">
                        <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Heures sup.</p>
                        <p class="text-lg font-bold text-gray-900 dark:text-white mt-1">{{ (float) $detail->nb_heures_sup }}</p>
                    </div>
                </div>

                <div>
                    <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-2">Répartition par financement</h3>
                    @php($repartition = $detail->repartition())
                    @if(count($repartition) > 0)
                        <div class="overflow-hidden rounded-lg border border-gray-200 dark:border-gray-700">
                            <table class="w-full text-sm">
                                <thead class="bg-gray-50 dark:bg-gray-700/50">
                                    <tr>
                                        <th class="px-3 py-2 text-left font-semibold text-gray-600 dark:text-gray-300">Financement</th>
                                        <th class="px-3 py-2 text-right font-semibold text-gray-600 dark:text-gray-300">Part</th>
                                        <th class="px-3 py-2 text-right font-semibold text-gray-600 dark:text-gray-300">Montant</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                    @foreach($repartition as $ligne)
                                        <tr>
                                            <td class="px-3 py-2 text-gray-900 dark:text-gray-100">{{ $ligne['financement'] }}</td>
                                            <td class="px-3 py-2 text-right font-mono text-gray-700 dark:text-gray-300">{{ number_format((float) $ligne['pourcentage'], 2, ',', ' ') }} %</td>
                                            <td class="px-3 py-2 text-right font-mono text-gray-900 dark:text-gray-100">{{ usd((float) $ligne['montant']) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-sm text-gray-500 dark:text-gray-400">Aucune répartition enregistrée pour ce bulletin.</p>
                    @endif
                </div>

                <div>
                    <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-2">Rubriques</h3>
                    @if($detail->lignes->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                            @foreach($detail->lignes as $ligne)
                                <div class="flex items-center justify-between bg-gray-50 dark:bg-gray-700/30 rounded-lg px-3 py-2">
                                    <span class="text-sm text-gray-700 dark:text-gray-300">{{ $ligne->rubrique?->libelle ?? $ligne->rubrique_id }}</span>
                                    <span class="text-sm font-mono font-medium {{ (float) $ligne->montant < 0 ? 'text-red-600 dark:text-red-400' : 'text-gray-900 dark:text-white' }}">{{ usd((float) $ligne->montant) }}</span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-gray-500 dark:text-gray-400">Aucune rubrique détaillée.</p>
                    @endif
                </div>

                <div>
                    <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-2">Anomalies</h3>
                    @php($anomalies = $detail->anomalies ?? [])
                    @if(count($anomalies) > 0)
                        <div class="space-y-2">
                            @foreach($anomalies as $anomalie)
                                <div class="flex items-start gap-2 rounded-lg px-3 py-2 {{ ($anomalie['bloquante'] ?? false) ? 'bg-red-50 dark:bg-red-900/20 text-red-800 dark:text-red-300' : 'bg-amber-50 dark:bg-amber-900/20 text-amber-800 dark:text-amber-300' }}">
                                    <svg class="w-4 h-4 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium">{{ $anomalie['message'] ?? 'Anomalie' }}</p>
                                        <p class="text-xs opacity-70">{{ ($anomalie['bloquante'] ?? false) ? 'Bloquante' : 'Non bloquante' }}@if(isset($anomalie['niveau'])) · {{ $anomalie['niveau'] }}@endif</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-gray-500 dark:text-gray-400">Aucune anomalie.</p>
                    @endif
                </div>
            </div>

            <div class="flex items-center justify-between p-5 border-t border-gray-200 dark:border-gray-700">
                <p class="text-xs text-gray-400 dark:text-gray-500">
                    Généré le {{ $detail->date_generation?->format('d/m/Y H:i') }}
                    @if($detail->creePar) · {{ $detail->creePar->name }}@endif
                </p>
                <div class="flex items-center gap-2">
                    @if($detail->paiement?->mouvement_id)
                        <span class="text-xs text-gray-500 dark:text-gray-400">Mouvement #{{ $detail->paiement->mouvement_id }}</span>
                    @endif
                    <button wire:click="fermerDetail" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-lg transition-colors">
                        Fermer
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
