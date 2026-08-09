@props(['activite' => null, 'audit' => []])
@php
    $activite = $activite ?? null;
    $devise = $organisation['devise'] ?? 'USD';
@endphp
@if($activite)
<x-document.layout
    type="Fiche activité AGR"
    :reference="'AGR-' . $activite->id"
    :statut="$activite->statutLabel()"
    :organisation="$organisation ?? []"
    :generateur="$generateur ?? null"
    :date_impression="$date_impression ?? now()"
>
    <table class="meta-table">
        <tr>
            <td class="meta-label">Nom</td>
            <td><strong>{{ $activite->nom }}</strong></td>
            <td class="meta-label">Type AGR</td>
            <td>{{ ucfirst($activite->type_agr) }}</td>
        </tr>
        <tr>
            <td class="meta-label">Responsable</td>
            <td>{{ $activite->responsable ? (($activite->responsable->prenom ?? '') . ' ' . ($activite->responsable->nom ?? '')) : '—' }}</td>
            <td class="meta-label">Entité</td>
            <td>{{ $activite->entite?->nom ?? '—' }}</td>
        </tr>
        <tr>
            <td class="meta-label">Total ventes</td>
            <td><strong>{{ number_format($activite->totalVentes(), 2, ',', ' ') }} {{ $devise }}</strong></td>
            <td class="meta-label">Nb ventes</td>
            <td>{{ $activite->nbVentes() }}</td>
        </tr>
        <tr>
            <td class="meta-label">Créé le</td>
            <td>{{ $activite->created_at ? \Illuminate\Support\Carbon::parse($activite->created_at)->format('d/m/Y H:i') : '—' }}</td>
            <td class="meta-label">Description</td>
            <td>{{ $activite->description ?? '—' }}</td>
        </tr>
    </table>

    <h3 style="font-size:11px;color:#374151;margin:14px 0 6px;">Ventes enregistrées</h3>
    <table class="data">
        <thead>
            <tr>
                <th>Date</th>
                <th style="text-align:right;">Montant</th>
                <th>Tiers</th>
                <th>Mode</th>
                <th>Mouvement</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
            @forelse($activite->transactions as $tx)
                <tr>
                    <td>{{ $tx->date_transaction?->format('d/m/Y') ?? '—' }}</td>
                    <td class="num">{{ number_format((float) $tx->montant, 2, ',', ' ') }} {{ $devise }}</td>
                    <td>{{ $tx->tiers ?? '—' }}</td>
                    <td>{{ ucfirst($tx->mode_paiement) }}</td>
                    <td>{{ $tx->mouvement ? ($tx->mouvement->reference_number ?? $tx->mouvement->reference ?? ('MVT-' . $tx->mouvement->id)) : '—' }}</td>
                    <td>{{ ucfirst($tx->statut) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center;color:#6b7280;padding:16px;">Aucune vente enregistrée.</td>
                </tr>
            @endforelse
        </tbody>
        <tr class="total-row">
            <td colspan="2">Total ventes</td>
            <td class="num" colspan="2">{{ number_format($activite->totalVentes(), 2, ',', ' ') }} {{ $devise }}</td>
            <td colspan="2"></td>
        </tr>
    </table>

    @if($activite->mouvements->isNotEmpty())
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
                @foreach($activite->mouvements as $mvt)
                    <tr>
                        <td>{{ $mvt->reference_number ?? $mvt->reference ?? ('MVT-' . $mvt->id) }}</td>
                        <td>{{ $mvt->date_mouvement?->format('d/m/Y') }}</td>
                        <td>{{ $mvt->financialAccount?->displayName() ?? '—' }}</td>
                        <td class="num">{{ number_format((float) $mvt->montant, 2, ',', ' ') }} {{ $devise }}</td>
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
                            @elseif($entree->action === 'VENTE_AGR')
                                Vente de {{ number_format((float) ($entree->valeur_apres['montant'] ?? 0), 2, ',', ' ') }} {{ $devise }}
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
