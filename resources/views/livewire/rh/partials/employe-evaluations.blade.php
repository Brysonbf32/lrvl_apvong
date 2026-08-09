<div class="overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 dark:bg-gray-700/50 text-gray-600 dark:text-gray-300 text-xs uppercase tracking-wider">
            <tr>
                <th class="px-4 py-3 text-left font-medium">Période</th>
                <th class="px-4 py-3 text-left font-medium">Date évaluation</th>
                <th class="px-4 py-3 text-right font-medium">Note</th>
                <th class="px-4 py-3 text-left font-medium">Évaluateur</th>
                <th class="px-4 py-3 text-left font-medium">Commentaire</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
            @forelse($evaluations as $evaluation)
                <tr>
                    <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">{{ $evaluation->periode ?? '—' }}</td>
                    <td class="px-4 py-3 text-gray-600 dark:text-gray-300">{{ $evaluation->date_evaluation?->format('d/m/Y') ?? '—' }}</td>
                    <td class="px-4 py-3 text-right font-mono font-semibold {{ (float) $evaluation->note_globale >= 3 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }}">{{ number_format((float) $evaluation->note_globale, 2, ',', ' ') }}</td>
                    <td class="px-4 py-3 text-gray-600 dark:text-gray-300">{{ $evaluation->evaluateur?->name ?? '—' }}</td>
                    <td class="px-4 py-3 text-gray-600 dark:text-gray-300 max-w-xs truncate">{{ $evaluation->commentaire ?? '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-gray-500">Aucune évaluation enregistrée.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
