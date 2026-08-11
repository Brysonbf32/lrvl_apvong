<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Avances & Prêts</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Avances sur salaire et prêts aux employés, retenus sur les bulletins de paie.</p>
        </div>
        <button wire:click="$dispatch('openCreateAvancePret')" class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition-colors">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Nouvelle demande
        </button>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
        <div class="p-4 border-b border-gray-200 dark:border-gray-700">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Recherche</label>
                    <input type="text" wire:model.live="search" placeholder="Employé ou motif..." class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Statut</label>
                    <select wire:model.change="selectedStatut" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Tous les statuts</option>
                        @foreach (\App\Domain\Paie\Models\AvancePret::STATUTS as $statut)
                            <option value="{{ $statut }}">{{ $statut }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Type</label>
                    <select wire:model.change="selectedType" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Tous les types</option>
                        <option value="AVANCE">Avance</option>
                        <option value="PRET">Prêt</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 dark:bg-gray-700/50">
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Employé</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Type</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Montant</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Solde restant</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Statut</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($avances as $avance)
                        <tr wire:key="avance-{{ $avance->id }}" class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                            <td class="px-4 py-3">
                                <div class="font-medium text-gray-900 dark:text-gray-100">{{ $avance->employe?->nomComplet() ?: '—' }}</div>
                                <div class="text-xs text-gray-400 dark:text-gray-500">{{ $avance->motif }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $avance->type === 'PRET' ? 'bg-violet-100 text-violet-800 dark:bg-violet-900/50 dark:text-violet-300' : 'bg-teal-100 text-teal-800 dark:bg-teal-900/50 dark:text-teal-300' }}">
                                    {{ $avance->typeLabel() }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right font-mono text-gray-900 dark:text-gray-100">{{ usd((float) $avance->montant) }}</td>
                            <td class="px-4 py-3 text-right font-mono text-gray-900 dark:text-gray-100">{{ usd((float) $avance->solde_restant) }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $avance->statutBadgeColor() }}">{{ $avance->statutLabel() }}</span>
                                @if($avance->estEnCours())
                                    <div class="text-xs text-gray-400 dark:text-gray-500 mt-1">{{ $avance->nb_echeances ? $avance->nb_echeances.' échéance(s)' : '' }} · {{ $avance->echeance_montant ? usd((float) $avance->echeance_montant).'/mois' : '' }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="flex items-center justify-end gap-1.5 flex-wrap">
                                    @if($avance->statut === 'EN_ATTENTE')
                                        <button wire:click="valider({{ $avance->id }})" wire:confirm="Valider cette demande ? La retenue sera appliquée aux bulletins." class="inline-flex items-center px-3 py-1.5 bg-green-50 hover:bg-green-100 text-green-700 text-xs font-medium rounded-lg transition-colors dark:bg-green-900/30 dark:text-green-300 dark:hover:bg-green-900/50">Valider</button>
                                        <button wire:click="refuser({{ $avance->id }})" wire:confirm="Refuser cette demande ?" class="inline-flex items-center px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-700 text-xs font-medium rounded-lg transition-colors dark:bg-red-900/30 dark:text-red-300 dark:hover:bg-red-900/50">Refuser</button>
                                    @endif
                                    @if($avance->statut === 'VALIDE')
                                        <button wire:click="solde({{ $avance->id }})" wire:confirm="Soldé : le solde restant passe à zéro et la retenue cesse." class="inline-flex items-center px-3 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-medium rounded-lg transition-colors dark:bg-blue-900/30 dark:text-blue-300 dark:hover:bg-blue-900/50">Soldé</button>
                                        <button wire:click="annuler({{ $avance->id }})" wire:confirm="Annuler cette avance/prêt ?" class="inline-flex items-center px-3 py-1.5 bg-orange-50 hover:bg-orange-100 text-orange-700 text-xs font-medium rounded-lg transition-colors dark:bg-orange-900/30 dark:text-orange-300 dark:hover:bg-orange-900/50">Annuler</button>
                                    @endif
                                    @if(in_array($avance->statut, ['EN_ATTENTE', 'REFUSE', 'ANNULE', 'SOLDE']))
                                        <button wire:click="$dispatch('openEditAvancePret', { id: {{ $avance->id }} })" class="inline-flex items-center px-3 py-1.5 bg-gray-50 hover:bg-gray-100 text-gray-700 text-xs font-medium rounded-lg transition-colors dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600">Éditer</button>
                                        <button wire:click="supprimer({{ $avance->id }})" wire:confirm="Supprimer cette demande ?" class="inline-flex items-center px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-700 text-xs font-medium rounded-lg transition-colors dark:bg-red-900/30 dark:text-red-300 dark:hover:bg-red-900/50">Supprimer</button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center">
                                <svg class="w-12 h-12 mx-auto text-gray-300 dark:text-gray-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                <p class="text-gray-500 dark:text-gray-400 font-medium">Aucune demande trouvée</p>
                                <p class="text-gray-400 dark:text-gray-500 text-sm mt-1">Créez une demande d'avance ou de prêt pour un employé.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700 flex items-center justify-between">
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Total : <span class="font-medium text-gray-700 dark:text-gray-300">{{ $avances->total() }}</span> demande(s)
            </p>
            <div class="flex items-center space-x-2">
                {{ $avances->links() }}
            </div>
        </div>
    </div>

    @livewire('paie.avance-pret-form')
</div>
