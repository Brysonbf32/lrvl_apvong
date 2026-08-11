<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Paramètres de Paie</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Règles configurables de calcul : impôts, cotisations, absences, congés, heures sup et arrondis.</p>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
        <div class="p-4 border-b border-gray-200 dark:border-gray-700">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Recherche</label>
            <input type="text" wire:model.live="search" placeholder="Clé ou libellé..." class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 dark:bg-gray-700/50">
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Clé</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Libellé</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Type</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Valeur</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($parametres as $parametre)
                        <tr wire:key="param-{{ $parametre->id }}" class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                            <td class="px-4 py-3 font-mono text-xs font-medium text-gray-500 dark:text-gray-400">{{ $parametre->cle }}</td>
                            <td class="px-4 py-3 text-gray-900 dark:text-gray-100">{{ $parametre->libelle }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300">{{ $parametre->type }}</span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    @if($parametre->type === 'boolean')
                                        <select wire:change="sauver({{ $parametre->id }}, $event.target.value)" class="rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm">
                                            <option value="1" @selected((bool) $parametre->valeur)>Oui</option>
                                            <option value="0" @selected(! (bool) $parametre->valeur)>Non</option>
                                        </select>
                                    @else
                                        <input type="text" value="{{ $parametre->valeur }}"
                                               class="w-40 text-right font-mono rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                               x-data="{ valeur: @js($parametre->valeur) }"
                                               x-on:change="valeur = $event.target.value; $wire.sauver({{ $parametre->id }}, valeur)">
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-12 text-center">
                                <p class="text-gray-500 dark:text-gray-400 font-medium">Aucun paramètre trouvé</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700 flex items-center justify-between">
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Total : <span class="font-medium text-gray-700 dark:text-gray-300">{{ $parametres->total() }}</span> paramètre(s)
            </p>
            <div class="flex items-center space-x-2">
                {{ $parametres->links() }}
            </div>
        </div>
    </div>
</div>
