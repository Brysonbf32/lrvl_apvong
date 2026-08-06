@props(['comptes' => [], 'totaux' => [], 'filtres' => null])
@php
    $totaux = $totaux ?? [];
    $devise = $totaux['devise'] ?? ($organisation['devise'] ?? 'USD');
@endphp
<x-document.layout
    type="Liste des comptes financiers"
    :reference="$document['reference'] ?? null"
    :soustitre="$filtres ?? null"
    :organisation="$organisation ?? []"
    :generateur="$generateur ?? null"
    :date_impression="$date_impression ?? now()"
>
    <table class="data">
        <thead>
            <tr>
                <th>Code</th>
                <th>Compte</th>
                <th>Type</th>
                <th>Devise</th>
                <th style="text-align:right;">Solde actuel</th>
                <th style="text-align:right;">Solde disponible</th>
                <th>Responsable</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
            @forelse($comptes as $compte)
                <tr>
                    <td>{{ $compte->code }}</td>
                    <td>{{ $compte->displayName() }}</td>
                    <td>{{ $compte->typeLabel() }}</td>
                    <td>{{ $compte->devise?->code ?? $devise }}</td>
                    <td class="num">{{ number_format((float) $compte->solde_actuel, 2, ',', ' ') }} {{ $devise }}</td>
                    <td class="num">{{ number_format($compte->soldeDisponible(), 2, ',', ' ') }} {{ $devise }}</td>
                    <td>{{ $compte->responsable ? ($compte->responsable->prenom . ' ' . $compte->responsable->nom) : '—' }}</td>
                    <td>{{ ucfirst((string) $compte->statut) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align:center;color:#6b7280;padding:16px;">Aucun compte ne correspond aux filtres.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <x-document.totals
        :rows="[
            ['label' => 'Nombre de comptes', 'value' => (string) ($totaux['nombre'] ?? 0)],
            ['label' => 'Total caisses', 'value' => number_format((float) ($totaux['caisses'] ?? 0), 2, ',', ' ') . ' ' . $devise],
            ['label' => 'Total banques', 'value' => number_format((float) ($totaux['banques'] ?? 0), 2, ',', ' ') . ' ' . $devise],
        ]"
        grand-label="Solde global"
        :grand-value="number_format((float) ($totaux['total'] ?? 0), 2, ',', ' ') . ' ' . $devise"
    />
</x-document.layout>
