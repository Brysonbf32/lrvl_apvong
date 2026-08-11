<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Périodes de Paie</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Cycle de paie : Brouillon → Calculée → Vérifiée → Validée → Approuvée → Payée → Comptabilisée → Clôturée</p>
        </div>
        <button wire:click="$dispatch('openCreatePeriodePaie')" class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition-colors">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Nouvelle Période
        </button>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
        <div class="p-4 border-b border-gray-200 dark:border-gray-700">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Recherche</label>
                    <input type="text" wire:model.live="search" placeholder="Période ou libellé..." class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Statut</label>
                    <select wire:model.change="selectedStatut" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Tous les statuts</option>
                        @foreach (\App\Domain\Paie\Models\PeriodePaie::STATUTS as $statut)
                            <option value="{{ $statut }}">{{ $statut }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 dark:bg-gray-700/50">
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Période</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Libellé</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Statut</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Masse brute</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Net</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Bulletins</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($periodes as $periode)
                        <tr wire:key="periode-{{ $periode->id }}" class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                            <td class="px-4 py-3">
                                <div class="font-mono text-sm font-medium text-gray-900 dark:text-gray-100">{{ $periode->periode }}</div>
                                <div class="text-xs text-gray-400 dark:text-gray-500">
                                    {{ $periode->date_debut?->format('d/m/Y') }} → {{ $periode->date_fin?->format('d/m/Y') }}
                                </div>
                            </td>
                            <td class="px-4 py-3 text-gray-900 dark:text-gray-100">{{ $periode->libelle }}</td>
                            <td class="px-4 py-3">
                                @php
                                    $badge = match($periode->statut) {
                                        'BROUILLON' => 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300',
                                        'CALCULEE' => 'bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-300',
                                        'VERIFIEE' => 'bg-cyan-100 text-cyan-800 dark:bg-cyan-900/50 dark:text-cyan-300',
                                        'VALIDEE', 'APPROUVEE' => 'bg-blue-100 text-blue-800 dark:bg-blue-900/50 dark:text-blue-300',
                                        'PAYEE', 'COMPTABILISEE' => 'bg-green-100 text-green-800 dark:bg-green-900/50 dark:text-green-300',
                                        'CLOTUREE' => 'bg-red-100 text-red-800 dark:bg-red-900/50 dark:text-red-300',
                                        default => 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300',
                                    };
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $badge }}">{{ $periode->statutLabel() }}</span>
                            </td>
                            <td class="px-4 py-3 text-right font-mono text-gray-900 dark:text-gray-100">{{ usd((float) $periode->total_brut) }}</td>
                            <td class="px-4 py-3 text-right font-mono text-gray-900 dark:text-gray-100">{{ usd((float) $periode->total_net) }}</td>
                            <td class="px-4 py-3 text-right">
                                <span class="text-gray-700 dark:text-gray-300">{{ $periode->bulletins_count }}</span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="flex items-center justify-end gap-1.5 flex-wrap">
                                    @if($periode->peutCalculer())
                                        <button wire:click="generer({{ $periode->id }})" wire:loading.attr="disabled" class="inline-flex items-center px-3 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-700 text-xs font-medium rounded-lg transition-colors dark:bg-amber-900/30 dark:text-amber-300 dark:hover:bg-amber-900/50">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                            Calculer
                                        </button>
                                    @endif

                                    @php($prochain = $periode->prochainStatut())
                                    @if($prochain)
                                        <button wire:click="transitionner({{ $periode->id }}, '{{ $prochain }}')" wire:confirm="Passer la période au statut « {{ $prochain }} » ?" class="inline-flex items-center px-3 py-1.5 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-medium rounded-lg transition-colors dark:bg-indigo-900/30 dark:text-indigo-300 dark:hover:bg-indigo-900/50">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5-5 5M6 12h12"/></svg>
                                            {{ $prochain }}
                                        </button>
                                    @endif

                                    @if($periode->estModifiable())
                                        <button wire:click="$dispatch('openEditPeriodePaie', { id: {{ $periode->id }} })" class="inline-flex items-center px-3 py-1.5 bg-gray-50 hover:bg-gray-100 text-gray-700 text-xs font-medium rounded-lg transition-colors dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600">
                                            Éditer
                                        </button>
                                        <button wire:click="supprimer({{ $periode->id }})" wire:confirm="Supprimer cette période ? Les bulletins liés seront supprimés." class="inline-flex items-center px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-700 text-xs font-medium rounded-lg transition-colors dark:bg-red-900/30 dark:text-red-300 dark:hover:bg-red-900/50">
                                            Supprimer
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-12 text-center">
                                <svg class="w-12 h-12 mx-auto text-gray-300 dark:text-gray-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <p class="text-gray-500 dark:text-gray-400 font-medium">Aucune période trouvée</p>
                                <p class="text-gray-400 dark:text-gray-500 text-sm mt-1">Créez une première période de paie pour démarrer le cycle.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700 flex items-center justify-between">
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Total : <span class="font-medium text-gray-700 dark:text-gray-300">{{ $periodes->total() }}</span> période(s)
            </p>
            <div class="flex items-center space-x-2">
                {{ $periodes->links() }}
            </div>
        </div>
    </div>

    <div wire:loading wire:target="generer, transitionner" class="fixed inset-0 bg-black/20 z-40 flex items-center justify-center">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-xl p-6 flex items-center space-x-3">
            <svg class="animate-spin h-5 w-5 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Traitement en cours...</span>
        </div>
    </div>

    @livewire('paie.periode-paie-form')
</div>
