@props(['financements' => [], 'totaux' => [], 'filtres' => null])
@php
    $totaux = $totaux ?? [];
    $devise = $organisation['devise'] ?? 'USD';
@endphp
<x-document.layout
    type="Liste des financements"
    :reference="$document['reference'] ?? null"
    :soustitre="$filtres ?? null"
    :organisation="$organisation ?? []"
    :generateur="$generateur ?? null"
    :date_impression="$date_impression ?? now()"
>
    <table class="data">
        <thead>
            <tr>
                <th>Référence</th>
                <th>Intitulé</th>
                <th>Bailleur</th>
                <th style="text-align:right;">Accordé</th>
                <th style="text-align:right;">Débloqué</th>
                <th style="text-align:right;">Restant</th>
                <th>Début</th>
                <th>Fin</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
            @forelse($financements as $f)
                <tr>
                    <td>{{ $f->reference_contrat ?? ('F-' . $f->id) }}</td>
                    <td>{{ $f->intitule }}</td>
                    <td>{{ $f->bailleur?->nom ?? '—' }}</td>
                    <td class="num">{{ number_format((float) $f->montant_accorde, 2, ',', ' ') }} {{ $f->devise?->code ?? $devise }}</td>
                    <td class="num">{{ number_format($f->montantDebloque(), 2, ',', ' ') }} {{ $f->devise?->code ?? $devise }}</td>
                    <td class="num">{{ number_format($f->montantRestant(), 2, ',', ' ') }} {{ $f->devise?->code ?? $devise }}</td>
                    <td>{{ $f->date_debut?->format('d/m/Y') ?? '—' }}</td>
                    <td>{{ $f->date_fin?->format('d/m/Y') ?? '—' }}</td>
                    <td>{{ $f->statutLabel() }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="text-align:center;color:#6b7280;padding:16px;">Aucun financement ne correspond aux filtres.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <x-document.totals
        :rows="[
            ['label' => 'Nombre de financements', 'value' => (string) ($totaux['nombre'] ?? 0)],
            ['label' => 'Montant total accordé', 'value' => number_format((float) ($totaux['accorde'] ?? 0), 2, ',', ' ') . ' ' . $devise],
            ['label' => 'Total débloqué', 'value' => number_format((float) ($totaux['debloque'] ?? 0), 2, ',', ' ') . ' ' . $devise],
            ['label' => 'Restant à débloquer', 'value' => number_format((float) ($totaux['restant'] ?? 0), 2, ',', ' ') . ' ' . $devise],
            ['label' => 'Actifs / Terminés', 'value' => (string) ($totaux['actifs'] ?? 0) . ' / ' . ($totaux['termines'] ?? 0)],
        ]"
        grand-label="Total accordé"
        :grand-value="number_format((float) ($totaux['accorde'] ?? 0), 2, ',', ' ') . ' ' . $devise"
    />
</x-document.layout>
