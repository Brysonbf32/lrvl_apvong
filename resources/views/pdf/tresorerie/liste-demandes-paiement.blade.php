@props(['demandes' => [], 'totaux' => [], 'filtres' => null])
@php
    $totaux = $totaux ?? [];
    $devise = $organisation['devise'] ?? 'USD';
    $types = \App\Domain\Tresorerie\Models\DemandePaiement::typesPaiement();
@endphp
<x-document.layout
    type="Demandes de paiement"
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
                <th>Intitulé</th>
                <th>Type</th>
                <th>Bénéficiaire</th>
                <th>Compte</th>
                <th style="text-align:right;">Montant</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
            @forelse($demandes as $d)
                <tr>
                    <td>{{ $d->date_demande?->format('d/m/Y') }}</td>
                    <td>{{ $d->reference ?? ('DP-' . $d->id) }}</td>
                    <td>{{ $d->intitule }}</td>
                    <td>{{ $types[$d->type_paiement] ?? $d->type_paiement }}</td>
                    <td>{{ $d->beneficiaire ?? '—' }}</td>
                    <td>{{ $d->financialAccount?->displayName() ?? '—' }}</td>
                    <td class="num">{{ number_format((float) $d->montant, 2, ',', ' ') }} {{ $devise }}</td>
                    <td>{{ $d->etapeWorkflow() }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align:center;color:#6b7280;padding:16px;">Aucune demande ne correspond aux filtres.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <x-document.totals
        :rows="[
            ['label' => 'Nombre de demandes', 'value' => (string) ($totaux['nombre'] ?? 0)],
            ['label' => 'Montant total', 'value' => number_format((float) ($totaux['montant'] ?? 0), 2, ',', ' ') . ' ' . $devise],
            ['label' => 'En attente de validation', 'value' => number_format((float) ($totaux['en_attente'] ?? 0), 2, ',', ' ') . ' ' . $devise],
            ['label' => 'Payées / clôturées', 'value' => number_format((float) ($totaux['payees'] ?? 0), 2, ',', ' ') . ' ' . $devise],
            ['label' => 'Rejetées', 'value' => number_format((float) ($totaux['rejetees'] ?? 0), 2, ',', ' ') . ' ' . $devise],
        ]"
        grand-label="Total des demandes"
        :grand-value="number_format((float) ($totaux['montant'] ?? 0), 2, ',', ' ') . ' ' . $devise"
    />
</x-document.layout>
