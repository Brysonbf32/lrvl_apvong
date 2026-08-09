@props(['employes' => [], 'stats' => [], 'filtres' => null])
@php
    $stats = $stats ?? [];
    $devise = $organisation['devise'] ?? 'USD';
@endphp
<x-document.layout
    type="Liste des employés"
    :reference="$document['reference'] ?? null"
    :soustitre="$filtres ?? null"
    :organisation="$organisation ?? []"
    :generateur="$generateur ?? null"
    :date_impression="$date_impression ?? now()"
>
    <table class="data">
        <thead>
            <tr>
                <th>Matricule</th>
                <th>Nom &amp; Prénom</th>
                <th>Email</th>
                <th>Poste</th>
                <th>Département</th>
                <th>Emb. le</th>
                <th>Paiement</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
            @forelse($employes as $e)
                <tr>
                    <td><strong>{{ $e->matricule }}</strong></td>
                    <td>{{ trim(($e->prenom ?? '') . ' ' . $e->nom) }}</td>
                    <td>{{ $e->email }}</td>
                    <td>{{ $e->poste?->titre ?? '—' }}</td>
                    <td>{{ $e->departement?->nom ?? '—' }}</td>
                    <td>{{ $e->date_embauche?->format('d/m/Y') ?? '—' }}</td>
                    <td>
                        @php $mode = match($e->mode_paiement) { 'BANQUE' => 'Banque', 'MOBILE_MONEY' => 'Mobile Money', default => 'Espèces' }; @endphp
                        {{ $mode }}
                    </td>
                    <td>{{ $e->statut }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align:center;color:#6b7280;padding:16px;">Aucun employé ne correspond aux filtres.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <x-document.totals
        :rows="[
            ['label' => 'Effectif total', 'value' => (string) ($stats['total'] ?? 0)],
            ['label' => 'Actifs', 'value' => (string) ($stats['actifs'] ?? 0)],
            ['label' => 'En congé', 'value' => (string) ($stats['conges'] ?? 0)],
            ['label' => 'Sortis', 'value' => (string) ($stats['sortis'] ?? 0)],
        ]"
    />
</x-document.layout>
