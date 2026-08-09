@props(['financement' => null, 'audit' => []])
@php
    $financement = $financement ?? null;
    $devise = $organisation['devise'] ?? 'USD';
@endphp
@if($financement)
<x-document.layout
    type="Fiche de financement"
    :reference="$financement->reference_contrat ?? ('F-' . $financement->id)"
    :statut="$financement->statutLabel()"
    :organisation="$organisation ?? []"
    :generateur="$generateur ?? null"
    :date_impression="$date_impression ?? now()"
>
    <table class="meta-table">
        <tr>
            <td class="meta-label">Intitulé</td>
            <td><strong>{{ $financement->intitule }}</strong></td>
            <td class="meta-label">Bailleur</td>
            <td>{{ $financement->bailleur?->nom ?? '—' }}</td>
        </tr>
        <tr>
            <td class="meta-label">Montant accordé</td>
            <td><strong>{{ number_format((float) $financement->montant_accorde, 2, ',', ' ') }} {{ $financement->devise?->code ?? $devise }}</strong></td>
            <td class="meta-label">Débloqué / Restant</td>
            <td>{{ number_format($financement->montantDebloque(), 2, ',', ' ') }} / {{ number_format($financement->montantRestant(), 2, ',', ' ') }}</td>
        </tr>
        <tr>
            <td class="meta-label">Période</td>
            <td>{{ $financement->date_debut?->format('d/m/Y') ?? '—' }} → {{ $financement->date_fin?->format('d/m/Y') ?? '—' }}</td>
            <td class="meta-label">Entité</td>
            <td>{{ $financement->entite?->nom ?? '—' }}</td>
        </tr>
        <tr>
            <td class="meta-label">Créé par</td>
            <td>{{ $financement->creePar ? (($financement->creePar->prenom ?? '') . ' ' . ($financement->creePar->nom ?? $financement->creePar->name ?? '')) : '—' }}</td>
            <td class="meta-label">Créé le</td>
            <td>{{ $financement->created_at ? \Illuminate\Support\Carbon::parse($financement->created_at)->format('d/m/Y H:i') : '—' }}</td>
        </tr>
    </table>

    <h3 style="font-size:11px;color:#374151;margin:14px 0 6px;">Tranches de financement</h3>
    <table class="data">
        <thead>
            <tr>
                <th>N°</th>
                <th style="text-align:right;">Montant prévu</th>
                <th>Date prévue</th>
                <th style="text-align:right;">Montant reçu</th>
                <th>Date réception</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
            @forelse($financement->tranches as $tranche)
                <tr>
                    <td>{{ $tranche->numero_tranche }}</td>
                    <td class="num">{{ number_format((float) $tranche->montant_prevu, 2, ',', ' ') }} {{ $financement->devise?->code ?? $devise }}</td>
                    <td>{{ $tranche->date_prevue?->format('d/m/Y') ?? '—' }}</td>
                    <td class="num">{{ $tranche->montant_recu ? number_format((float) $tranche->montant_recu, 2, ',', ' ') . ' ' . ($financement->devise?->code ?? $devise) : '—' }}</td>
                    <td>{{ $tranche->date_reception?->format('d/m/Y') ?? '—' }}</td>
                    <td>{{ ucfirst($tranche->statut) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center;color:#6b7280;padding:16px;">Aucune tranche enregistrée.</td>
                </tr>
            @endforelse
        </tbody>
        <tr class="total-row">
            <td colspan="3">Total débloqué</td>
            <td class="num">{{ number_format($financement->montantDebloque(), 2, ',', ' ') }} {{ $financement->devise?->code ?? $devise }}</td>
            <td colspan="2"></td>
        </tr>
    </table>

    @if($financement->mouvements->isNotEmpty())
        <h3 style="font-size:11px;color:#374151;margin:14px 0 6px;">Mouvements de trésorerie liés</h3>
        <table class="data">
            <thead>
                <tr>
                    <th>Référence</th>
                    <th>Date</th>
                    <th>Compte</th>
                    <th style="text-align:right;">Montant</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                @foreach($financement->mouvements as $mvt)
                    <tr>
                        <td>{{ $mvt->reference_number ?? $mvt->reference ?? ('MVT-' . $mvt->id) }}</td>
                        <td>{{ $mvt->date_mouvement?->format('d/m/Y') }}</td>
                        <td>{{ $mvt->financialAccount?->displayName() ?? '—' }}</td>
                        <td class="num">{{ number_format((float) $mvt->montant, 2, ',', ' ') }} {{ $financement->devise?->code ?? $devise }}</td>
                        <td>{{ $mvt->statutLabel() }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    @if($audit && $audit->count())
        <h3 style="font-size:11px;color:#374151;margin:14px 0 6px;">Traçabilité (audit)</h3>
        <table class="data">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Action</th>
                    <th>Détail</th>
                    <th>Utilisateur</th>
                    <th>IP</th>
                </tr>
            </thead>
            <tbody>
                @foreach($audit->take(25) as $entree)
                    <tr>
                        <td>{{ \Illuminate\Support\Carbon::parse($entree->created_at)->format('d/m/Y H:i:s') }}</td>
                        <td><strong>{{ $entree->action }}</strong></td>
                        <td>
                            @if($entree->action === 'UPDATE' && ($entree->valeur_apres['statut'] ?? null))
                                Statut → {{ $entree->valeur_apres['statut'] }}
                            @elseif($entree->action === 'COMMENT')
                                « {{ $entree->valeur_apres['commentaire'] ?? '' }} »
                            @elseif($entree->action === 'DOCUMENT_AJOUT')
                                Ajout : {{ $entree->valeur_apres['nom_fichier'] ?? '' }}
                            @elseif($entree->action === 'DOCUMENT_SUPPRESSION')
                                Suppression : {{ $entree->valeur_apres['nom_fichier'] ?? '' }}
                            @else
                                {{ $entree->table_cible }} #{{ $entree->enregistrement_id }}
                            @endif
                        </td>
                        <td>{{ $entree->user?->name ?? (($entree->user->prenom ?? '') . ' ' . ($entree->user->nom ?? '')) ?? '—' }}</td>
                        <td>{{ $entree->adresse_ip ?? '—' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="signatures">
        <div class="sig-col">
            <div class="sig-space">Responsable du programme</div>
        </div>
        <div class="sig-col" style="float:right;">
            <div class="sig-space">Direction financière</div>
        </div>
    </div>
</x-document.layout>
@endif
