<div class="overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 dark:bg-gray-700/50 text-gray-600 dark:text-gray-300 text-xs uppercase tracking-wider">
            <tr>
                <th class="px-4 py-3 text-left font-medium">Type</th>
                <th class="px-4 py-3 text-left font-medium">Début</th>
                <th class="px-4 py-3 text-left font-medium">Fin</th>
                <th class="px-4 py-3 text-right font-medium">Jours ouvrés</th>
                <th class="px-4 py-3 text-left font-medium">Statut</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
            @forelse($conges as $conge)
                <tr>
                    <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">{{ $conge->typeConge?->nom ?? '—' }}</td>
                    <td class="px-4 py-3 text-gray-600 dark:text-gray-300">{{ $conge->date_debut?->format('d/m/Y') ?? '—' }}</td>
                    <td class="px-4 py-3 text-gray-600 dark:text-gray-300">{{ $conge->date_fin?->format('d/m/Y') ?? '—' }}</td>
                    <td class="px-4 py-3 text-right font-mono text-gray-900 dark:text-gray-100">{{ number_format((float) $conge->nb_jours, 1, ',', ' ') }}</td>
                    <td class="px-4 py-3">
                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium {{ match($conge->statut) {
                            'APPROUVE' => 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400',
                            'REFUSE' => 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400',
                            default => 'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400',
                        } }}">{{ $conge->statutLabel() }}</span>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-gray-500">Aucun congé enregistré.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
