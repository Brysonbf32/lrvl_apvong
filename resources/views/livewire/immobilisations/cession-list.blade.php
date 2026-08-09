<div class="space-y-6">
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Cessions</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Validation humaine obligatoire avant toute cession</p>
        </div>
        <a href="{{ route('immobilisations.liste') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition-colors">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Inventaire
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
            <p class="text-sm text-gray-500 dark:text-gray-400">En attente</p>
            <p class="text-2xl font-bold text-amber-600 dark:text-amber-400">{{ $this->stats['en_attente'] }}</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
            <p class="text-sm text-gray-500 dark:text-gray-400">Validées</p>
            <p class="text-2xl font-bold text-green-600 dark:text-green-400">{{ $this->stats['validees'] }}</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
            <p class="text-sm text-gray-500 dark:text-gray-400">Produit total</p>
            <p class="text-2xl font-bold text-emerald-600 dark:text-emerald-400">{{ usd($this->stats['total_valorise']) }}</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
            <p class="text-sm text-gray-500 dark:text-gray-400">Suggestions auto</p>
            <p class="text-2xl font-bold text-orange-600 dark:text-orange-400">{{ $this->stats['suggestions'] }}</p>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
        <div class="p-4 border-b border-gray-200 dark:border-gray-700">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Recherche</label>
                    <input type="text" wire:model.live="search" placeholder="Acquéreur, motif, matériel..." class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Matériel</label>
                    <select wire:model.change="selectedImmobilisation" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Tous</option>
                        @foreach($immobilisations as $imm)
                            <option value="{{ $imm->id }}">{{ $imm->code_qr }} · {{ $imm->designation }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Statut</label>
                    <select wire:model.change="selectedStatut" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Tous</option>
                        @foreach(\App\Domain\Immobilisations\Models\Cession::STATUTS as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 dark:bg-gray-700/50">
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Matériel</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Acquéreur</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Date</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Valeur</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Paiement</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Statut</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($cessions as $item)
                        <tr wire:key="cession-{{ $item->id }}" class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                            <td class="px-4 py-3">
                                <p class="font-medium text-gray-900 dark:text-gray-100">{{ $item->immobilisation?->designation ?? '—' }}</p>
                                <p class="text-xs font-mono text-gray-400 dark:text-gray-500">{{ $item->immobilisation?->code_qr }}</p>
                            </td>
                            <td class="px-4 py-3 text-gray-700 dark:text-gray-300">{{ $item->acquereur }}</td>
                            <td class="px-4 py-3 text-gray-600 dark:text-gray-400">{{ $item->date_cession?->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 text-right font-mono text-gray-900 dark:text-gray-100">{{ number_format((float) $item->valeur_cession, 0, ',', ' ') }}</td>
                            <td class="px-4 py-3 text-gray-600 dark:text-gray-400">{{ $item->modePaiementLabel() }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ match($item->statut) {
                                    'VALIDEE' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
                                    'REFUSEE' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
                                    default => 'bg-amber-100 text-amber-800 dark:bg-amber-900 dark:text-amber-200',
                                } }}">{{ $item->statutLabel() }}</span>
                                @if ($item->suggestion_automatique)
                                    <span class="ml-1 text-xs text-orange-500 dark:text-orange-400" title="Proposée automatiquement">Auto</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                @can('immobilisation.cession.valider')
                                    @if ($item->statut === 'EN_ATTENTE')
                                        <div class="flex items-center justify-end space-x-2">
                                            <button wire:click="validerCession({{ $item->id }})" wire:confirm="Valider cette cession ? L'amortissement sera arrêté automatiquement." class="inline-flex items-center px-3 py-1.5 bg-green-50 hover:bg-green-100 text-green-700 text-xs font-medium rounded-lg transition-colors dark:bg-green-900/30 dark:text-green-300">
                                                Valider
                                            </button>
                                            <button wire:click="refuserCession({{ $item->id }})" wire:confirm="Refuser cette cession ?" class="inline-flex items-center px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-700 text-xs font-medium rounded-lg transition-colors dark:bg-red-900/30 dark:text-red-300">
                                                Refuser
                                            </button>
                                        </div>
                                    @endif
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-12 text-center">
                                <p class="text-gray-500 dark:text-gray-400 font-medium">Aucune cession trouvée</p>
                                <p class="text-gray-400 dark:text-gray-500 text-sm mt-1">Les cessions sont proposées depuis la fiche matériel.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700 flex items-center justify-between">
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Total : <span class="font-medium text-gray-700 dark:text-gray-300">{{ $cessions->total() }}</span> cession(s)
            </p>
            {{ $cessions->links() }}
        </div>
    </div>
</div>
