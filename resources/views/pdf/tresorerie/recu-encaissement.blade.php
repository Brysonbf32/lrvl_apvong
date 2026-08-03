@props([
    'mouvement' => null,
    'mouvements' => [],
    'montant' => null,
    'tiers' => null,
    'motif' => null,
    'date' => null,
    'reference' => null,
    'caisse' => null,
    'banque' => null,
    'moyen' => null,
    'emetteur' => null,
    'beneficiaire' => null,
])
<x-document.layout
    type="Reçu d'encaissement"
    :reference="$reference ?? $mouvement?->reference_number ?? $mouvement?->reference"
    :statut="$mouvement?->statut ?? 'valide'"
    :organisation="$organisation ?? []"
    :generateur="$generateur ?? null"
    :date_impression="$date_impression ?? now()"
>
    @php
        $montant = $montant ?? $mouvement?->montant;
        $date = $date ?? $mouvement?->date_mouvement?->format('d/m/Y');
        $tiers = $tiers ?? $mouvement?->tiers;
        $motif = $motif ?? $mouvement?->motif;
        $caisse = $caisse ?? $mouvement?->caisse?->nom;
        $banque = $banque ?? $mouvement?->banque?->nom_banque;
        $devise = $organisation['devise'] ?? 'USD';
    @endphp

    <x-document.meta :items="[
        'Date de l\'opération' => $date,
        'Tiers / Client' => $tiers,
        'Compte de destination' => $caisse ? 'Caisse — ' . $caisse : ($banque ? 'Banque — ' . $banque : '—'),
        'Motif' => $motif,
        'Mode de paiement' => $moyen ?? $mouvement?->payment_method,
        'Opérateur' => $mouvement?->creePar ? ($mouvement->creePar->prenom . ' ' . $mouvement->creePar->nom) : ($emetteur ?? '—'),
    ]" />

    <table class="data">
        <thead>
            <tr>
                <th>Désignation</th>
                <th style="text-align:right;">Montant</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Encaissement — {{ $motif ?? 'Opération de trésorerie' }}</td>
                <td class="num">{{ number_format((float) $montant, 2, ',', ' ') }} {{ $devise }}</td>
            </tr>
        </tbody>
    </table>

    <x-document.totals
        :rows="[['label' => 'Montant encaissé', 'value' => number_format((float) $montant, 2, ',', ' ') . ' ' . $devise]]"
        grand-label="Total reçu"
        :grand-value="number_format((float) $montant, 2, ',', ' ') . ' ' . $devise"
    />

    <p style="font-size:10px;color:#374151;margin-top:6px;">
        Montant en lettres : <b>{{ \App\Helpers\MontantEnLettres::convertir((float) $montant, $devise) }}</b>
    </p>

    <x-document.signatures
        left-label="Le caissier / Trésorier"
        :left-name="$mouvement?->creePar ? ($mouvement->creePar->prenom . ' ' . $mouvement->creePar->nom) : null"
        right-label="Le déposant"
        :right-name="$tiers"
    />
</x-document.layout>