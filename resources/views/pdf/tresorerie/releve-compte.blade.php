@props(['compte' => null, 'lignes' => [], 'totaux' => [], 'reference' => null])
@php
    $totaux = $totaux ?? [];
    $devise = $compte?->devise?->code ?? ($organisation['devise'] ?? 'USD');
@endphp
<x-document.layout
    type="Relevé de compte financier"
    :reference="$reference ?? ($compte->code ?? null)"
    :soustitre="$compte?->displayName() ?? null"
    :organisation="$organisation ?? []"
    :generateur="$generateur ?? null"
    :date_impression="$date_impression ?? now()"
>
    <table class="meta-table">
        <tr>
            <td class="meta-label">Compte</td>
            <td><b>{{ $compte?->nom ?? '—' }}</b></td>
            <td class="meta-label">Type</td>
            <td>{{ $compte?->typeLabel() ?? '—' }}</td>
        </tr>
        <tr>
            <td class="meta-label">Code</td>
            <td>{{ $compte?->code ?? '—' }}{{ $compte?->numero_compte ? ' · ' . $compte->numero_compte : '' }}</td>
            <td class="meta-label">Devise</td>
            <td>{{ $devise }}</td>
        </tr>
        <tr>
            <td class="meta-label">Responsable</td>
            <td>{{ $compte?->responsable ? ($compte->responsable->prenom . ' ' . $compte->responsable->nom) : '—' }}</td>
            <td class="meta-label">Projet</td>
            <td>{{ $compte?->projet?->intitule ?? '—' }}</td>
        </tr>
        <tr>
            <td class="meta-label">Banque</td>
            <td>{{ $compte?->estBanque() ? ($compte->nom_banque ?: '—') : '—' }}</td>
            <td class="meta-label">Statut</td>
            <td>{{ ucfirst((string) ($compte?->statut ?? '—')) }}</td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th>Date</th>
                <th>Référence</th>
                <th>Libellé</th>
                <th style="text-align:right;">Entrées (+)</th>
                <th style="text-align:right;">Sorties (−)</th>
                <th style="text-align:right;">Solde</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td colspan="3"><b>Solde d'ouverture</b></td>
                <td class="num">—</td>
                <td class="num">—</td>
                <td class="num"><b>{{ number_format((float) ($totaux['solde_ouverture'] ?? 0), 2, ',', ' ') }} {{ $devise }}</b></td>
            </tr>
            @forelse($lignes as $ligne)
                @php
                    $mvt = $ligne['mouvement'];
                    $libelle = $mvt->typeLabel();
                    if ($mvt->estTransfert()) {
                        $libelle .= ' — ' . ($mvt->financial_account_id === $compte?->id ? 'vers ' . $mvt->compteDestLabel() : 'de ' . $mvt->compteSourceLabel());
                    }
                    if ($mvt->motif) {
                        $libelle .= ($libelle ? ' · ' : '') . $mvt->motif;
                    }
                @endphp
                <tr>
                    <td>{{ $mvt->date_mouvement?->format('d/m/Y') }}</td>
                    <td>{{ $mvt->reference_number ?? ($mvt->reference ?? ('MVT-' . $mvt->id)) }}</td>
                    <td>{{ $libelle }}</td>
                    <td class="num">{{ $ligne['entree'] > 0 ? number_format($ligne['entree'], 2, ',', ' ') : '—' }}</td>
                    <td class="num">{{ $ligne['sortie'] < 0 ? number_format(abs($ligne['sortie']), 2, ',', ' ') : '—' }}</td>
                    <td class="num">{{ number_format($ligne['solde'], 2, ',', ' ') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center;color:#6b7280;padding:16px;">Aucun mouvement validé sur la période.</td>
                </tr>
            @endforelse
            <tr class="total-row">
                <td colspan="3"><b>Totaux</b></td>
                <td class="num"><b>{{ number_format((float) ($totaux['entrees'] ?? 0), 2, ',', ' ') }}</b></td>
                <td class="num"><b>{{ number_format((float) ($totaux['sorties'] ?? 0), 2, ',', ' ') }}</b></td>
                <td class="num">—</td>
            </tr>
            <tr class="total-row">
                <td colspan="3"><b>Solde de clôture</b></td>
                <td class="num">—</td>
                <td class="num">—</td>
                <td class="num"><b>{{ number_format((float) ($totaux['solde_cloture'] ?? 0), 2, ',', ' ') }} {{ $devise }}</b></td>
            </tr>
        </tbody>
    </table>

    <p style="font-size:9.5px;color:#6b7280;margin-top:2px;">
        Solde en lettres : <b>{{ \App\Helpers\MontantEnLettres::convertir((float) ($totaux['solde_cloture'] ?? 0), $devise) }}</b>
    </p>

    <x-document.signatures
        left-label="Le responsable du compte"
        :left-name="$compte?->responsable ? ($compte->responsable->prenom . ' ' . $compte->responsable->nom) : null"
        right-label="Le trésorier"
        :right-name="$generateur ? ($generateur->prenom ?? '' . ' ' . $generateur->nom ?? '') : null"
    />
</x-document.layout>
