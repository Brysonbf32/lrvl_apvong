@props(['evaluations' => [], 'stats' => [], 'filtres' => null])
@php
    $stats = $stats ?? [];
    $devise = $organisation['devise'] ?? 'USD';
@endphp
<x-document.layout
    type="Liste des évaluations"
    :reference="$document['reference'] ?? null"
    :soustitre="$filtres ?? null"
    :organisation="$organisation ?? []"
    :generateur="$generateur ?? null"
    :date_impression="$date_impression ?? now()"
>
    <table class="data">
        <thead>
            <tr>
                <th>Employé</th>
                <th>Période</th>
                <th>Évaluateur</th>
                <th style="text-align:right;">Note</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse($evaluations as $e)
                <tr>
                    <td><strong>{{ trim(($e->employe?->prenom ?? '') . ' ' . ($e->employe?->nom ?? '')) }}</strong></td>
                    <td>{{ $e->periode }}</td>
                    <td>{{ $e->evaluateur ? trim(($e->evaluateur->prenom ?? '') . ' ' . ($e->evaluateur->nom ?? '')) : '—' }}</td>
                    <td class="num">{{ $e->note_globale ?? '—' }}</td>
                    <td>{{ $e->date_evaluation?->format('d/m/Y') ?? '—' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center;color:#6b7280;padding:16px;">Aucune évaluation ne correspond aux filtres.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <x-document.totals
        :rows="[
            ['label' => 'Évaluations', 'value' => (string) ($stats['total'] ?? 0)],
            ['label' => 'Avec note', 'value' => (string) ($stats['avec_note'] ?? 0)],
            ['label' => 'Note moyenne', 'value' => number_format((float) ($stats['note_moyenne'] ?? 0), 2, ',', ' ')],
        ]"
    />
</x-document.layout>
