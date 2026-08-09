@props(['cessions' => [], 'totaux' => []])
@php
    $devise = $organisation['devise'] ?? 'USD';
    $totaux = $totaux ?? [];
@endphp
<x-document.layout
    type="Rapport des cessions"
    :reference="$document['reference'] ?? null"
    :organisation="$organisation ?? []"
    :generateur="$generateur ?? null"
    :date_impression="$date_impression ?? now()"
>
    <table class="data">
        <thead>
            <tr>
                <th>Date</th>
                <th>Code</th>
                <th>Matériel</th>
                <th style="text-align:right;">Valeur de cession</th>
                <th>Mode de paiement</th>
                <th>Motif</th>
                <th>Suggest. auto.</th>
                <th>Statut</th>
                <th>Validé par</th>
            </tr>
        </thead>
        <tbody>
            @forelse($cessions as $cession)
                <tr>
                    <td>{{ $cession->date_cession?->format('d/m/Y') ?? '—' }}</td>
                    <td>{{ $cession->immobilisation?->code_qr ?? '—' }}</td>
                    <td>{{ $cession->immobilisation?->designation ?? '—' }}</td>
                    <td class="num">{{ number_format((float) $cession->valeur_cession, 2, ',', ' ') }}</td>
                    <td>{{ $cession->modePaiementLabel() }}</td>
                    <td>{{ $cession->motif ?? '—' }}</td>
                    <td>{{ $cession->suggestion_automatique ? 'Oui' : 'Non' }}</td>
                    <td>{{ $cession->statutLabel() }}</td>
                    <td>{{ $cession->validePar?->nomComplet() ?? '—' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="text-align:center;color:#6b7280;padding:16px;">Aucune cession enregistrée.</td>
                </tr>
            @endforelse
        </tbody>
        <tr class="total-row">
            <td colspan="3">Total ({{ $totaux['nombre'] ?? 0 }} cessions · {{ $totaux['en_attente'] ?? 0 }} en attente · {{ $totaux['validees'] ?? 0 }} validées · {{ $totaux['refusees'] ?? 0 }} refusées)</td>
            <td class="num">{{ number_format((float) ($totaux['produit'] ?? 0), 2, ',', ' ') }} {{ $devise }}</td>
            <td colspan="5"></td>
        </tr>
    </table>

    <x-document.signatures
        left-label="Signature du gestionnaire des immobilisations"
        right-label="Signature et cachet de la direction"
    />
</x-document.layout>
