@props(['mouvements' => [], 'totaux' => [], 'filtres' => null])
@php
    $totaux = $totaux ?? [];
    $devise = $organisation['devise'] ?? 'USD';
@endphp
<x-document.layout
    type="Journal des mouvements de trésorerie"
    :reference="$document['reference'] ?? null"
    :soustitre="$filtres ?? null"
    :organisation="$organisation ?? []"
    :generateur="$generateur ?? null"
    :date_impression="$date_impression ?? now()"
>
    <table class="data">
        <thead>
            <tr>
                <th>Date</th>
                <th>Référence</th>
                <th>Type</th>
                <th>Compte / Contrepartie</th>
                <th>Tiers / Provenance</th>
                <th style="text-align:right;">Montant</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
            @forelse($mouvements as $mvt)
                <tr>
                    <td class="num">{{ $mvt->date_mouvement?->format('d/m/Y') }}</td>
                    <td>{{ $mvt->reference_number ?? ($mvt->reference ?? ('MVT-' . $mvt->id)) }}</td>
                    <td>{{ $mvt->typeLabel() }}</td>
                    <td>{{ $mvt->estTransfert() ? $mvt->compteSourceLabel() . ' → ' . $mvt->compteDestLabel() : $mvt->compteSourceLabel() }}</td>
                    <td>
                        @if($mvt->tiers){{ $mvt->tiers }}@endif
                        @if($mvt->source_module){{ $mvt->tiers ? ' · ' : '' }}{{ $mvt->sourceLabel() }}@endif
                    </td>
                    <td class="num">{{ number_format((float) $mvt->montant, 2, ',', ' ') }} {{ $devise }}</td>
                    <td>{{ $mvt->statutLabel() }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center;color:#6b7280;padding:16px;">Aucun mouvement ne correspond aux filtres.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <x-document.totals
        :rows="[
            ['label' => 'Nombre de mouvements', 'value' => (string) ($totaux['nombre'] ?? 0)],
            ['label' => 'Encaissements', 'value' => number_format((float) ($totaux['encaissements'] ?? 0), 2, ',', ' ') . ' ' . $devise],
            ['label' => 'Décaissements', 'value' => number_format((float) ($totaux['decaissements'] ?? 0), 2, ',', ' ') . ' ' . $devise],
            ['label' => 'Transferts', 'value' => number_format((float) ($totaux['transferts'] ?? 0), 2, ',', ' ') . ' ' . $devise],
        ]"
        grand-label="Total global"
        :grand-value="number_format((float) (($totaux['encaissements'] ?? 0) + ($totaux['decaissements'] ?? 0) + ($totaux['transferts'] ?? 0)), 2, ',', ' ') . ' ' . $devise"
    />
</x-document.layout>
