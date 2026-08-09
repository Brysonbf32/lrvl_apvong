<div class="overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 dark:bg-gray-700/50 text-gray-600 dark:text-gray-300 text-xs uppercase tracking-wider">
            <tr>
                <th class="px-4 py-3 text-left font-medium">Type</th>
                <th class="px-4 py-3 text-left font-medium">Début</th>
                <th class="px-4 py-3 text-left font-medium">Fin</th>
                <th class="px-4 py-3 text-right font-medium">Salaire</th>
                <th class="px-4 py-3 text-left font-medium">Statut</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
            @forelse($contrats as $contrat)
                <tr>
                    <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">{{ $contrat->type_contrat }}</td>
                    <td class="px-4 py-3 text-gray-600 dark:text-gray-300">{{ $contrat->date_debut?->format('d/m/Y') ?? '—' }}</td>
                    <td class="px-4 py-3 text-gray-600 dark:text-gray-300">{{ $contrat->date_fin?->format('d/m/Y') ?? '—' }}</td>
                    <td class="px-4 py-3 text-right font-mono text-gray-900 dark:text-gray-100">{{ number_format((float) $contrat->salaire, 2, ',', ' ') }} FCFA</td>
                    <td class="px-4 py-3">
                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium {{ $contrat->statut === 'ACTIF' ? 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400' : 'bg-gray-100 text-gray-700 dark:bg-gray-900/30 dark:text-gray-400' }}">
                            {{ $contrat->statut }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-gray-500">Aucun contrat enregistré.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
