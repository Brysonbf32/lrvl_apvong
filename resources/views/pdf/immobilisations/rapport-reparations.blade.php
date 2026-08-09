@props(['maintenances' => [], 'totaux' => []])
@php
    $devise = $organisation['devise'] ?? 'USD';
    $totaux = $totaux ?? [];
@endphp
<x-document.layout
    type="Rapport des réparations"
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
                <th>Objet / panne</th>
                <th style="text-align:right;">Coût estimé</th>
                <th style="text-align:right;">Coût effectif</th>
                <th>Statut</th>
                <th>Demandé par</th>
            </tr>
        </thead>
        <tbody>
            @forelse($maintenances as $maintenance)
                <tr>
                    <td>{{ $maintenance->date_maintenance?->format('d/m/Y') ?? '—' }}</td>
                    <td>{{ $maintenance->immobilisation?->code_qr ?? '—' }}</td>
                    <td>{{ $maintenance->immobilisation?->designation ?? '—' }}</td>
                    <td>{{ $maintenance->motif ?? $maintenance->description ?? '—' }}</td>
                    <td class="num">{{ $maintenance->cout_estime ? number_format((float) $maintenance->cout_estime, 2, ',', ' ') : '—' }}</td>
                    <td class="num">{{ number_format($maintenance->coutEffectif(), 2, ',', ' ') }}</td>
                    <td>{{ $maintenance->statutLabel() }}</td>
                    <td>{{ $maintenance->creePar?->prenom ?? '' }} {{ $maintenance->creePar?->nom ?? $maintenance->creePar?->name ?? '—' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align:center;color:#6b7280;padding:16px;">Aucune réparation enregistrée.</td>
                </tr>
            @endforelse
        </tbody>
        <tr class="total-row">
            <td colspan="4">Total ({{ $totaux['nombre'] ?? 0 }} réparations · {{ $totaux['en_cours'] ?? 0 }} en cours · {{ $totaux['terminees'] ?? 0 }} terminées)</td>
            <td class="num">{{ number_format((float) ($totaux['cout_estime'] ?? 0), 2, ',', ' ') }}</td>
            <td class="num">{{ number_format((float) ($totaux['cout_reel'] ?? 0), 2, ',', ' ') }} {{ $devise }}</td>
            <td colspan="2"></td>
        </tr>
    </table>

    <x-document.signatures
        left-label="Signature du gestionnaire des immobilisations"
        right-label="Signature et cachet du chef de département"
    />
</x-document.layout>
