@props(['activites' => [], 'totaux' => [], 'filtres' => null])
@php
    $totaux = $totaux ?? [];
    $devise = $organisation['devise'] ?? 'USD';
@endphp
<x-document.layout
    type="Liste des activités AGR"
    :reference="$document['reference'] ?? null"
    :soustitre="$filtres ?? null"
    :organisation="$organisation ?? []"
    :generateur="$generateur ?? null"
    :date_impression="$date_impression ?? now()"
>
    <table class="data">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Type</th>
                <th>Responsable</th>
                <th style="text-align:right;">Ventes</th>
                <th style="text-align:right;">Nb ventes</th>
                <th style="text-align:right;">Panier moyen</th>
                <th>Statut</th>
                <th>Créé le</th>
            </tr>
        </thead>
        <tbody>
            @forelse($activites as $a)
                <tr>
                    <td><strong>{{ $a->nom }}</strong></td>
                    <td>{{ ucfirst($a->type_agr) }}</td>
                    <td>{{ $a->responsable ? (($a->responsable->prenom ?? '') . ' ' . ($a->responsable->nom ?? '')) : '—' }}</td>
                    <td class="num">{{ number_format($a->totalVentes(), 2, ',', ' ') }} {{ $devise }}</td>
                    <td class="num">{{ number_format($a->nbVentes()) }}</td>
                    <td class="num">{{ number_format($a->nbVentes() > 0 ? $a->totalVentes() / $a->nbVentes() : 0, 2, ',', ' ') }}</td>
                    <td>{{ $a->statutLabel() }}</td>
                    <td>{{ $a->created_at?->format('d/m/Y') ?? '—' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align:center;color:#6b7280;padding:16px;">Aucune activité AGR ne correspond aux filtres.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <x-document.totals
        :rows="[
            ['label' => 'Nombre d\'activités', 'value' => (string) ($totaux['nombre'] ?? 0)],
            ['label' => 'Actives / Terminées', 'value' => (string) ($totaux['actives'] ?? 0) . ' / ' . ($totaux['terminees'] ?? 0)],
            ['label' => 'Nombre total de ventes', 'value' => (string) ($totaux['nbVentes'] ?? 0)],
            ['label' => 'Total ventes', 'value' => number_format((float) ($totaux['ventes'] ?? 0), 2, ',', ' ') . ' ' . $devise],
        ]"
        grand-label="Total ventes"
        :grand-value="number_format((float) ($totaux['ventes'] ?? 0), 2, ',', ' ') . ' ' . $devise"
    />
</x-document.layout>
