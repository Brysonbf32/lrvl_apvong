@props(['items' => [], 'totaux' => [], 'filtres' => ''])
@php
    $devise = $organisation['devise'] ?? 'USD';
    $totaux = $totaux ?? [];
@endphp
<x-document.layout
    type="Inventaire des immobilisations"
    :reference="$document['reference'] ?? null"
    :organisation="$organisation ?? []"
    :generateur="$generateur ?? null"
    :date_impression="$date_impression ?? now()"
    soustitre="{{ $filtres ?? '' }}"
>
    <table class="data">
        <thead>
            <tr>
                <th>Code</th>
                <th>Désignation</th>
                <th>Catégorie</th>
                <th>Marque</th>
                <th>N° série</th>
                <th style="text-align:right;">Valeur d'acquisition</th>
                <th style="text-align:right;">Valeur résiduelle</th>
                <th>Acquisition</th>
                <th>Département</th>
                <th>Employé</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $item)
                <tr>
                    <td>{{ $item->code_qr }}</td>
                    <td>{{ $item->designation }}</td>
                    <td>{{ $item->categorie?->nom ?? '—' }}</td>
                    <td>{{ $item->marque ?? '—' }}</td>
                    <td>{{ $item->numero_serie ?? '—' }}</td>
                    <td class="num">{{ number_format($item->valeurAcquisition(), 2, ',', ' ') }}</td>
                    <td class="num">{{ number_format($item->valeurResiduelle(), 2, ',', ' ') }}</td>
                    <td>{{ $item->date_acquisition?->format('d/m/Y') ?? '—' }}</td>
                    <td>{{ $item->departement?->nom ?? '—' }}</td>
                    <td>{{ $item->employeAffecte?->nomComplet() ?? '—' }}</td>
                    <td>{{ $item->statutLabel() }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="11" style="text-align:center;color:#6b7280;padding:16px;">Aucun matériel trouvé.</td>
                </tr>
            @endforelse
        </tbody>
        <tr class="total-row">
            <td colspan="5">Total ({{ $totaux['nombre'] ?? 0 }} matériels)</td>
            <td class="num">{{ number_format((float) ($totaux['valeur_brute'] ?? 0), 2, ',', ' ') }} {{ $devise }}</td>
            <td class="num">{{ number_format((float) ($totaux['valeur_residuelle'] ?? 0), 2, ',', ' ') }}</td>
            <td colspan="5">
                En service : {{ $totaux['en_service'] ?? 0 }} · En réparation : {{ $totaux['en_reparation'] ?? 0 }} · Cédés : {{ $totaux['cedes'] ?? 0 }}
            </td>
        </tr>
    </table>

    <x-document.signatures
        left-label="Signature du gestionnaire des immobilisations"
        right-label="Signature et cachet de la direction financière"
    />
</x-document.layout>
