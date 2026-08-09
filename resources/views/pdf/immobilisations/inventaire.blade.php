@props(['items' => [], 'totaux' => []])
@php
    $devise = $organisation['devise'] ?? 'USD';
    $totaux = $totaux ?? [];
@endphp
<x-document.layout
    type="Inventaire physique des immobilisations"
    :reference="$document['reference'] ?? null"
    :organisation="$organisation ?? []"
    :generateur="$generateur ?? null"
    :date_impression="$date_impression ?? now()"
>
    <table class="data">
        <thead>
            <tr>
                <th>Code</th>
                <th>Désignation</th>
                <th>Catégorie</th>
                <th>Marque / Modèle</th>
                <th>N° série</th>
                <th>Localisation</th>
                <th>Département</th>
                <th>Employé</th>
                <th>État vérifié</th>
                <th>Observations</th>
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
                    <td>{{ $item->localisation ?? '—' }}</td>
                    <td>{{ $item->departement?->nom ?? '—' }}</td>
                    <td>{{ $item->employeAffecte?->nomComplet() ?? '—' }}</td>
                    <td></td>
                    <td></td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" style="text-align:center;color:#6b7280;padding:16px;">Aucun matériel trouvé.</td>
                </tr>
            @endforelse
        </tbody>
        <tr class="total-row">
            <td colspan="9">Total : {{ $totaux['nombre'] ?? 0 }} matériels · Valeur brute : {{ number_format((float) ($totaux['valeur_brute'] ?? 0), 2, ',', ' ') }} {{ $devise }}</td>
            <td></td>
        </tr>
    </table>

    <x-document.signatures
        left-label="Signature du gestionnaire des immobilisations"
        right-label="Signature et cachet du vérificateur"
    />
</x-document.layout>
