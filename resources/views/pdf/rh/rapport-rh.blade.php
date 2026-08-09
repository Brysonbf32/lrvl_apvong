@props(['employes' => [], 'conges' => [], 'evaluations' => [], 'stats' => []])
@php
    $stats = $stats ?? [];
    $devise = $organisation['devise'] ?? 'USD';
    $parDepartement = $stats['par_departement'] ?? collect();
    $parStatut = $stats['par_statut'] ?? collect();
@endphp
<x-document.layout
    type="Rapport RH"
    :reference="$document['reference'] ?? null"
    :soustitre="'Exercice ' . now()->format('Y')"
    :organisation="$organisation ?? []"
    :generateur="$generateur ?? null"
    :date_impression="$date_impression ?? now()"
>
    <table class="stat-cards">
        <tr>
            <td><strong>{{ $stats['effectif'] ?? 0 }}</strong><br><small>Effectif total</small></td>
            <td><strong>{{ $stats['actifs'] ?? 0 }}</strong><br><small>Employés actifs</small></td>
            <td><strong>{{ $stats['conges_approuves'] ?? 0 }}</strong><br><small>Congés approuvés ({{ now()->format('Y') }})</small></td>
            <td><strong>{{ $stats['conges_jours'] ?? 0 }}</strong><br><small>Jours consommés</small></td>
            <td><strong>{{ $stats['evaluations_total'] ?? 0 }}</strong><br><small>Évaluations</small></td>
            <td><strong>{{ $stats['evaluations_moyenne'] ?? 0 }}</strong><br><small>Note moyenne</small></td>
        </tr>
    </table>

    @if($parDepartement->isNotEmpty())
        <h3 style="font-size:11px;color:#374151;margin:14px 0 6px;">Effectif par département</h3>
        <table class="data">
            <thead>
                <tr>
                    <th>Département</th>
                    <th style="text-align:right;">Effectif</th>
                </tr>
            </thead>
            <tbody>
                @foreach($parDepartement->sortDesc() as $nom => $nb)
                    <tr>
                        <td>{{ $nom }}</td>
                        <td class="num">{{ $nb }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    @if($parStatut->isNotEmpty())
        <h3 style="font-size:11px;color:#374151;margin:14px 0 6px;">Répartition par statut</h3>
        <table class="data">
            <thead>
                <tr>
                    <th>Statut</th>
                    <th style="text-align:right;">Effectif</th>
                </tr>
            </thead>
            <tbody>
                @foreach($parStatut as $statut => $nb)
                    <tr>
                        <td>{{ $statut }}</td>
                        <td class="num">{{ $nb }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <h3 style="font-size:11px;color:#374151;margin:14px 0 6px;">Organigramme simplifié (effectifs par poste)</h3>
    <table class="data">
        <thead>
            <tr>
                <th>Poste</th>
                <th>Département</th>
                <th>Employé</th>
                <th>Matricule</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
            @forelse($employes as $e)
                <tr>
                    <td>{{ $e->poste?->titre ?? '—' }}</td>
                    <td>{{ $e->departement?->nom ?? '—' }}</td>
                    <td><strong>{{ trim(($e->prenom ?? '') . ' ' . $e->nom) }}</strong></td>
                    <td>{{ $e->matricule }}</td>
                    <td>{{ $e->statut }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center;color:#6b7280;padding:16px;">Aucun employé.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if($conges->isNotEmpty())
        <h3 style="font-size:11px;color:#374151;margin:14px 0 6px;">Congés de l'année {{ now()->format('Y') }}</h3>
        <table class="data">
            <thead>
                <tr>
                    <th>Employé</th>
                    <th>Type</th>
                    <th>Période</th>
                    <th style="text-align:right;">Jours</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                @foreach($conges->take(25) as $c)
                    <tr>
                        <td>{{ trim(($c->employe?->prenom ?? '') . ' ' . ($c->employe?->nom ?? '')) }}</td>
                        <td>{{ $c->typeConge?->nom ?? '—' }}</td>
                        <td>{{ $c->date_debut?->format('d/m/Y') }} → {{ $c->date_fin?->format('d/m/Y') }}</td>
                        <td class="num">{{ number_format((float) $c->nb_jours, 2, ',', ' ') }}</td>
                        <td>{{ $c->statut }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <x-document.totals
        :rows="[
            ['label' => 'Effectif', 'value' => (string) ($stats['effectif'] ?? 0)],
            ['label' => 'Demandes de congé', 'value' => (string) ($stats['conges_total'] ?? 0)],
            ['label' => 'En attente', 'value' => (string) ($stats['conges_en_attente'] ?? 0)],
            ['label' => 'Jours approuvés', 'value' => number_format((float) ($stats['conges_jours'] ?? 0), 2, ',', ' ')],

        ]"
        grand-label="Jours de congé approuvés"
        :grand-value="number_format((float) ($stats['conges_jours'] ?? 0), 2, ',', ' ')"
    />
</x-document.layout>
