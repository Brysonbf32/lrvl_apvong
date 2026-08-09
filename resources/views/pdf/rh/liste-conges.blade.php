@props(['conges' => [], 'stats' => [], 'filtres' => null])
@php
    $stats = $stats ?? [];
    $devise = $organisation['devise'] ?? 'USD';
@endphp
<x-document.layout
    type="Liste des congés"
    :reference="$document['reference'] ?? null"
    :soustitre="$filtres ?? null"
    :organisation="$organisation ?? []"
    :generateur="$generateur ?? null"
    :date_impression="$date_impression ?? now()"
>
    <table class="data">
        <thead>
            <tr>
                <th>Employé</th>
                <th>Type de congé</th>
                <th>Début</th>
                <th>Fin</th>
                <th style="text-align:right;">Jours</th>
                <th>Statut</th>
                <th>Validé par</th>
            </tr>
        </thead>
        <tbody>
            @forelse($conges as $c)
                <tr>
                    <td><strong>{{ trim(($c->employe?->prenom ?? '') . ' ' . ($c->employe?->nom ?? '')) }}</strong></td>
                    <td>{{ $c->typeConge?->nom ?? '—' }}</td>
                    <td>{{ $c->date_debut?->format('d/m/Y') ?? '—' }}</td>
                    <td>{{ $c->date_fin?->format('d/m/Y') ?? '—' }}</td>
                    <td class="num">{{ number_format((float) $c->nb_jours, 2, ',', ' ') }}</td>
                    <td>{{ $c->statut }}</td>
                    <td>{{ $c->validePar ? trim(($c->validePar->prenom ?? '') . ' ' . ($c->validePar->nom ?? '')) : '—' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center;color:#6b7280;padding:16px;">Aucun congé ne correspond aux filtres.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <x-document.totals
        :rows="[
            ['label' => 'Demandes', 'value' => (string) ($stats['total'] ?? 0)],
            ['label' => 'En attente', 'value' => (string) ($stats['en_attente'] ?? 0)],
            ['label' => 'Approuvés', 'value' => (string) ($stats['approuves'] ?? 0)],
            ['label' => 'Refusés', 'value' => (string) ($stats['refuses'] ?? 0)],
            ['label' => 'Jours approuvés', 'value' => number_format((float) ($stats['jours'] ?? 0), 2, ',', ' ')],

        ]"
        grand-label="Jours approuvés"
        :grand-value="number_format((float) ($stats['jours'] ?? 0), 2, ',', ' ')"
    />
</x-document.layout>
