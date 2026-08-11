<div class="space-y-6">
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h2 class="text-lg font-bold text-gray-900 dark:text-white">Paiements</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Suivi des paiements de salaires, mouvements et écritures comptables</p>
        </div>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Effectués (mois)</p>
            <p class="text-xl font-bold text-green-600 dark:text-green-400 mt-1">{{ $this->stats['effectues'] }}</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Montant versé (mois)</p>
            <p class="text-xl font-bold text-gray-900 dark:text-white mt-1">{{ usd($this->stats['total_effectue']) }}</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">En attente (mois)</p>
            <p class="text-xl font-bold text-amber-600 dark:text-amber-400 mt-1">{{ $this->stats['en_attente'] }}</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Montant en attente</p>
            <p class="text-xl font-bold text-amber-600 dark:text-amber-400 mt-1">{{ usd($this->stats['montant_attente']) }}</p>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
        <div class="p-4 border-b border-gray-200 dark:border-gray-700">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Recherche</label>
                    <input type="text" wire:model.live="search" placeholder="Employé, référence ou période..." class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Statut</label>
                    <select wire:model.change="selectedStatut" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Tous les statuts</option>
                        <option value="EFFECTUE">Effectué</option>
                        <option value="EN_ATTENTE">En attente</option>
                        <option value="ECHOUE">Échoué</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 dark:bg-gray-700/50">
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Employé</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Période</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Montant</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Mode</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Compte</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Date</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Référence</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Statut</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($paiements as $paiement)
                        <tr wire:key="paiement-{{ $paiement->id }}" class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                            <td class="px-4 py-3 text-gray-900 dark:text-gray-100">
                                <p class="font-medium">{{ $paiement->employe?->nom }} {{ $paiement->employe?->prenom }}</p>
                                <p class="text-xs text-gray-400 dark:text-gray-500 font-mono">{{ $paiement->employe?->matricule ?? '' }}</p>
                            </td>
                            <td class="px-4 py-3 font-mono text-sm text-gray-600 dark:text-gray-400">{{ $paiement->periode }}</td>
                            <td class="px-4 py-3 text-right font-mono font-medium text-gray-900 dark:text-gray-100">{{ usd((float) $paiement->montant) }}</td>
                            <td class="px-4 py-3 text-gray-700 dark:text-gray-300">{{ $paiement->modePaiementLabel() }}</td>
                            <td class="px-4 py-3 text-gray-600 dark:text-gray-400">{{ $paiement->financialAccount?->displayName() ?? '—' }}</td>
                            <td class="px-4 py-3 text-gray-600 dark:text-gray-400">{{ $paiement->date_paiement?->format('d/m/Y') ?? '—' }}</td>
                            <td class="px-4 py-3 font-mono text-xs text-gray-500 dark:text-gray-400">{{ $paiement->reference }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $paiement->statutBadgeColor() }}">{{ $paiement->statutLabel() }}</span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="flex items-center justify-end space-x-2">
                                    @if($paiement->statut !== 'EFFECTUE' && $paiement->bulletin?->statut === 'VALIDE')
                                        <button wire:click="$dispatch('openEditPaiementSalaire', {{ $paiement->id }})" class="inline-flex items-center px-3 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-xs font-medium rounded-lg transition-colors dark:bg-emerald-900/30 dark:text-emerald-300 dark:hover:bg-emerald-900/50">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                            Compléter
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-4 py-12 text-center">
                                <svg class="w-12 h-12 mx-auto text-gray-300 dark:text-gray-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 10h18M7 15h2m4 0h4m-7 5h8a2 2 0 002-2V7a2 2 0 00-2-2H6a2 2 0 00-2 2v11a2 2 0 002 2z"/></svg>
                                <p class="text-gray-500 dark:text-gray-400 font-medium">Aucun paiement trouvé</p>
                                <p class="text-gray-400 dark:text-gray-500 text-sm mt-1">Passez à l'onglet « Bulletins » pour payer un bulletin validé.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700 flex items-center justify-between">
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Total : <span class="font-medium text-gray-700 dark:text-gray-300">{{ $paiements->total() }}</span> paiement(s)
            </p>
            <div class="flex items-center space-x-2">
                {{ $paiements->links() }}
            </div>
        </div>
    </div>

    <div wire:loading wire:target="search, selectedStatut" class="fixed inset-0 bg-black/20 z-40 flex items-center justify-center">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-xl p-6 flex items-center space-x-3">
            <svg class="animate-spin h-5 w-5 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Chargement...</span>
        </div>
    </div>
</div>
