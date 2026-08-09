@props(['paiements' => [], 'totaux' => []])
@php
    $devise = $organisation['devise'] ?? 'USD';
    $totaux = $totaux ?? [];
@endphp
<x-document.layout
    type="Rapport des paiements de salaires"
    :reference="$document['reference'] ?? null"
    :organisation="$organisation ?? []"
    :generateur="$generateur ?? null"
    :date_impression="$date_impression ?? now()"
>
    <table class="data">
        <thead>
            <tr>
                <th>Employé</th>
                <th>Période</th>
                <th>Date paiement</th>
                <th>Mode</th>
                <th>Référence</th>
                <th style="text-align:right;">Montant net</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
            @forelse($paiements as $paiement)
                <tr>
                    <td>{{ $paiement->bulletin?->employe?->nomComplet() ?? '—' }}</td>
                    <td>{{ $paiement->bulletin?->periode ?? '—' }}</td>
                    <td>{{ $paiement->date_paiement?->format('d/m/Y') ?? '—' }}</td>
                    <td>{{ $paiement->mode_paiement }}</td>
                    <td>{{ $paiement->reference ?? '—' }}</td>
                    <td class="num">{{ number_format((float) ($paiement->bulletin?->salaire_net ?? 0), 2, ',', ' ') }}</td>
                    <td>{{ $paiement->statut }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center;color:#6b7280;padding:16px;">Aucun paiement trouvé.</td>
                </tr>
            @endforelse
        </tbody>
        <tr class="total-row">
            <td colspan="5">Total ({{ $totaux['nombre'] ?? 0 }} paiement(s))</td>
            <td class="num">{{ number_format((float) ($totaux['montant'] ?? 0), 2, ',', ' ') }} {{ $devise }}</td>
            <td>
                Effectués : {{ $totaux['effectues'] ?? 0 }} · En attente : {{ $totaux['en_attente'] ?? 0 }} · Échoués : {{ $totaux['echoues'] ?? 0 }}
            </td>
        </tr>
    </table>

    <x-document.signatures
        left-label="Signature du gestionnaire de la paie"
        right-label="Signature et cachet de la direction financière"
    />
</x-document.layout>
