@props(['mouvement' => null, 'reference' => null])
@php
    $reference = $reference ?? $mouvement?->reference_number ?? $mouvement?->reference ?? ('MVT-' . $mouvement?->id);
    $devise = $organisation['devise'] ?? 'USD';
    $type = $mouvement?->typeLabel() ?? 'Mouvement';
    $statut = $mouvement?->statutLabel() ?? $mouvement?->statut;
@endphp
<x-document.layout
    :type="'Bulletin de ' . strtolower($type)"
    :reference="$reference"
    :statut="$statut"
    :organisation="$organisation ?? []"
    :generateur="$generateur ?? null"
    :date_impression="$date_impression ?? now()"
>
    <table class="meta-table">
        <tr>
            <td class="meta-label">Numéro du mouvement</td>
            <td><b>{{ $reference }}</b></td>
            <td class="meta-label">Date</td>
            <td>{{ $mouvement?->date_mouvement?->format('d/m/Y') }} à {{ $mouvement?->heure_mouvement?->format('H:i') ?? '' }}</td>
        </tr>
        <tr>
            <td class="meta-label">Type</td>
            <td>{{ $type }}</td>
            <td class="meta-label">Référence interne</td>
            <td>{{ $mouvement?->reference_number ?? '—' }}</td>
        </tr>
        <tr>
            <td class="meta-label">Projet</td>
            <td>{{ $mouvement?->projetLabel() ?? '—' }}</td>
            <td class="meta-label">Compte comptable</td>
            <td>{{ $mouvement?->compteComptableLabel() ?? '—' }}</td>
        </tr>
        <tr>
            <td class="meta-label">Compte financier</td>
            <td>{{ $mouvement?->compteSourceLabel() ?? '—' }}</td>
            <td class="meta-label">Compte destination</td>
            <td>{{ $mouvement?->estTransfert() ? $mouvement->compteDestLabel() : '—' }}</td>
        </tr>
        <tr>
            <td class="meta-label">Provenance</td>
            <td>{{ $mouvement?->sourceLabel() ?? '—' }}</td>
            <td class="meta-label">Mode de paiement</td>
            <td>{{ $mouvement?->payment_method ?? '—' }}</td>
        </tr>
        <tr>
            <td class="meta-label">{{ $mouvement?->estEncaissement() ? 'Payeur' : 'Bénéficiaire' }}</td>
            <td>{{ $mouvement?->tiers ?? '—' }}</td>
            <td class="meta-label">Motif</td>
            <td>{{ $mouvement?->motif ?? '—' }}</td>
        </tr>
        <tr>
            <td class="meta-label">Créé par</td>
            <td>{{ $mouvement?->creePar ? ($mouvement->creePar->prenom . ' ' . $mouvement->creePar->nom) : '—' }}</td>
            <td class="meta-label">Validé par</td>
            <td>{{ $mouvement?->validePar ? ($mouvement->validePar->prenom . ' ' . $mouvement->validePar->nom) : '—' }}</td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th>Désignation</th>
                <th>Solde avant</th>
                <th style="text-align:right;">Montant</th>
                <th>Solde après</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $type }} — {{ $mouvement?->motif ?? $type }}</td>
                <td class="num">{{ number_format((float) ($mouvement?->solde_avant ?? 0), 2, ',', ' ') }}</td>
                <td class="num" style="font-weight:700;">{{ number_format((float) $mouvement?->montant, 2, ',', ' ') }} {{ $devise }}</td>
                <td class="num">{{ number_format((float) ($mouvement?->solde_apres ?? 0), 2, ',', ' ') }}</td>
            </tr>
            @if($mouvement?->estTransfert())
                <tr>
                    <td colspan="4" style="font-size:9px;color:#6b7280;">
                        Compte destination : {{ $mouvement->compteDestLabel() }} —
                        solde avant {{ number_format((float) ($mouvement->solde_avant_dest ?? 0), 2, ',', ' ') }} →
                        solde après {{ number_format((float) ($mouvement->solde_apres_dest ?? 0), 2, ',', ' ') }}
                    </td>
                </tr>
            @endif
        </tbody>
    </table>

    <x-document.totals
        :rows="[['label' => $mouvement?->estDecaissement() ? 'Montant décaissé' : 'Montant', 'value' => number_format((float) $mouvement?->montant, 2, ',', ' ') . ' ' . $devise]]"
        grand-label="Total {{ $mouvement?->estDecaissement() ? 'sorti' : ($mouvement?->estEncaissement() ? 'encaissé' : 'transféré') }}"
        :grand-value="number_format((float) $mouvement?->montant, 2, ',', ' ') . ' ' . $devise"
    />

    <p style="font-size:10px;color:#374151;margin-top:6px;">
        Montant en lettres : <b>{{ \App\Helpers\MontantEnLettres::convertir((float) $mouvement?->montant, $devise) }}</b>
    </p>

    @if($mouvement?->remarks)
        <p style="font-size:10px;color:#374151;margin-top:8px;">
            Observations : <i>{{ $mouvement->remarks }}</i>
        </p>
    @endif

    <x-document.signatures
        left-label="Le trésorier / Caissier"
        :left-name="$mouvement?->creePar ? ($mouvement->creePar->prenom . ' ' . $mouvement->creePar->nom) : null"
        right-label="Le validateur"
        :right-name="$mouvement?->validePar ? ($mouvement->validePar->prenom . ' ' . $mouvement->validePar->nom) : null"
    />
</x-document.layout>
