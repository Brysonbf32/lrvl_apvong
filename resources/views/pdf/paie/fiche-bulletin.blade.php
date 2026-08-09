@props(['bulletin' => null])
@php
    $devise = $organisation['devise'] ?? 'USD';
@endphp
<x-document.layout
    type="Bulletin de Paie"
    :reference="$document['reference'] ?? null"
    :statut="$bulletin->statut"
    :organisation="$organisation ?? []"
    :generateur="$generateur ?? null"
    :date_impression="$date_impression ?? now()"
    soustitre="Période : {{ $bulletin->periode }}"
>
    <x-document.meta :items="[
        'Employé' => trim(($bulletin->employe?->nom ?? '').' '.($bulletin->employe?->prenom ?? '')),
        'Matricule' => $bulletin->employe?->matricule ?? '—',
        'Département' => $bulletin->employe?->departement?->nom ?? '—',
        'Poste' => $bulletin->employe?->poste?->titre ?? '—',
        'Date de génération' => $bulletin->date_generation?->format('d/m/Y à H:i'),
    ]" />

    <table class="data">
        <thead>
            <tr>
                <th>Rubrique</th>
                <th style="text-align:right;">Montant ({{ $devise }})</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Salaire brut</td>
                <td class="num">{{ number_format((float) $bulletin->salaire_brut, 2, ',', ' ') }}</td>
            </tr>
            <tr>
                <td>Gains / primes</td>
                <td class="num">{{ number_format((float) $bulletin->total_gains, 2, ',', ' ') }}</td>
            </tr>
            <tr>
                <td>Déductions / retenues</td>
                <td class="num">{{ number_format((float) $bulletin->total_deductions, 2, ',', ' ') }}</td>
            </tr>
            <tr class="total-row">
                <td>Salaire net à payer</td>
                <td class="num">{{ number_format((float) $bulletin->salaire_net, 2, ',', ' ') }}</td>
            </tr>
        </tbody>
    </table>

    @if($bulletin->paiement)
        <h3 style="font-size:12px;color:#3730a3;margin-bottom:6px;">Paiement</h3>
        <x-document.meta :items="[
            'Date de paiement' => $bulletin->paiement->date_paiement?->format('d/m/Y'),
            'Mode' => $bulletin->paiement->mode_paiement,
            'Référence' => $bulletin->paiement->reference ?? '—',
            'Statut' => $bulletin->paiement->statut,
        ]" />
    @else
        <p style="font-size:10px;color:#6b7280;">Aucun paiement enregistré pour ce bulletin.</p>
    @endif

    <x-document.signatures
        left-label="Signature de l'employé"
        right-label="Signature du responsable de la paie"
    />
</x-document.layout>
