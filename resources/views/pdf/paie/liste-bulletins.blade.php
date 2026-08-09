@props(['bulletins' => [], 'totaux' => [], 'filtres' => ''])
@php
    $devise = $organisation['devise'] ?? 'USD';
    $totaux = $totaux ?? [];
@endphp
<x-document.layout
    type="Masse salariale / Bulletins de paie"
    :reference="$document['reference'] ?? null"
    :organisation="$organisation ?? []"
    :generateur="$generateur ?? null"
    :date_impression="$date_impression ?? now()"
    soustitre="{{ $filtres ?? '' }}"
>
    <table class="data">
        <thead>
            <tr>
                <th>Employé</th>
                <th>Matricule</th>
                <th>Département</th>
                <th>Période</th>
                <th style="text-align:right;">Salaire brut</th>
                <th style="text-align:right;">Gains</th>
                <th style="text-align:right;">Déductions</th>
                <th style="text-align:right;">Salaire net</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
            @forelse($bulletins as $bulletin)
                <tr>
                    <td>{{ $bulletin->employe?->nomComplet() ?? '—' }}</td>
                    <td>{{ $bulletin->employe?->matricule ?? '—' }}</td>
                    <td>{{ $bulletin->employe?->departement?->nom ?? '—' }}</td>
                    <td>{{ $bulletin->periode }}</td>
                    <td class="num">{{ number_format((float) $bulletin->salaire_brut, 2, ',', ' ') }}</td>
                    <td class="num">{{ number_format((float) $bulletin->total_gains, 2, ',', ' ') }}</td>
                    <td class="num">{{ number_format((float) $bulletin->total_deductions, 2, ',', ' ') }}</td>
                    <td class="num">{{ number_format((float) $bulletin->salaire_net, 2, ',', ' ') }}</td>
                    <td>{{ $bulletin->statut }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="text-align:center;color:#6b7280;padding:16px;">Aucun bulletin trouvé.</td>
                </tr>
            @endforelse
        </tbody>
        <tr class="total-row">
            <td colspan="4">Total ({{ $totaux['nombre'] ?? 0 }} bulletin(s))</td>
            <td class="num">{{ number_format((float) ($totaux['brut'] ?? 0), 2, ',', ' ') }}</td>
            <td class="num">{{ number_format((float) ($totaux['gains'] ?? 0), 2, ',', ' ') }}</td>
            <td class="num">{{ number_format((float) ($totaux['deductions'] ?? 0), 2, ',', ' ') }}</td>
            <td class="num">{{ number_format((float) ($totaux['net'] ?? 0), 2, ',', ' ') }} {{ $devise }}</td>
            <td>{{ $totaux['payes'] ?? 0 }} payé(s)</td>
        </tr>
    </table>

    <x-document.signatures
        left-label="Signature du gestionnaire de la paie"
        right-label="Signature et cachet de la direction financière"
    />
</x-document.layout>
