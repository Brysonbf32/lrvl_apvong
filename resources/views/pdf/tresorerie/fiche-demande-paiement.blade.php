@props(['demande' => null, 'audit' => [], 'etapes' => []])
@php
    $demande = $demande ?? null;
    $devise = $organisation['devise'] ?? 'USD';
    $types = \App\Domain\Tresorerie\Models\DemandePaiement::typesPaiement();
@endphp
@if($demande)
<x-document.layout
    type="Fiche de demande de paiement"
    :reference="$demande->reference ?? ('DP-' . $demande->id)"
    :statut="$demande->etapeWorkflow()"
    :organisation="$organisation ?? []"
    :generateur="$generateur ?? null"
    :date_impression="$date_impression ?? now()"
>
    <table class="meta-table">
        <tr>
            <td class="meta-label">Intitulé</td>
            <td><strong>{{ $demande->intitule }}</strong></td>
            <td class="meta-label">Date de demande</td>
            <td>{{ $demande->date_demande?->format('d/m/Y') }}</td>
        </tr>
        <tr>
            <td class="meta-label">Type de paiement</td>
            <td>{{ $types[$demande->type_paiement] ?? $demande->type_paiement }}</td>
            <td class="meta-label">Date souhaitée</td>
            <td>{{ $demande->date_souhaitee?->format('d/m/Y') ?? '—' }}</td>
        </tr>
        <tr>
            <td class="meta-label">Bénéficiaire</td>
            <td>{{ $demande->beneficiaire ?? '—' }}</td>
            <td class="meta-label">Montant</td>
            <td><strong>{{ number_format((float) $demande->montant, 2, ',', ' ') }} {{ $devise }}</strong></td>
        </tr>
        <tr>
            <td class="meta-label">Compte financier</td>
            <td>{{ $demande->financialAccount?->displayName() ?? '—' }}</td>
            <td class="meta-label">Projet / Financement</td>
            <td>{{ $demande->projet?->intitule ?? '—' }}</td>
        </tr>
        <tr>
            <td class="meta-label">Compte comptable</td>
            <td>{{ $demande->compteComptable ? $demande->compteComptable->code . ' - ' . $demande->compteComptable->name : '—' }}</td>
            <td class="meta-label">IP de création</td>
            <td>{{ $demande->adresse_ip ?? '—' }}</td>
        </tr>
    </table>

    @if($demande->description)
        <h3 style="font-size:11px;color:#374151;margin:8px 0 4px;">Description</h3>
        <p style="font-size:10.5px;color:#4b5563;">{{ $demande->description }}</p>
    @endif

    <h3 style="font-size:11px;color:#374151;margin:14px 0 6px;">Workflow de validation</h3>
    <table class="data">
        <thead>
            <tr>
                <th>Étape</th>
                <th>Statut</th>
                <th>Date</th>
                <th>Utilisateur</th>
                <th>Commentaire</th>
            </tr>
        </thead>
        <tbody>
            @foreach($etapes as $etape)
                <tr>
                    <td>{{ $etape['label'] }}</td>
                    <td>{{ $etape['statut'] === 'fait' ? '✓ Fait' : ($etape['statut'] === 'actuel' ? 'En cours' : 'En attente') }}</td>
                    <td>{{ $etape['date'] ? \Illuminate\Support\Carbon::parse($etape['date'])->format('d/m/Y H:i') : '—' }}</td>
                    <td>{{ $etape['user'] ? (($etape['user']->prenom ?? '') . ' ' . ($etape['user']->nom ?? $etape['user']->name ?? '')) : '—' }}</td>
                    <td>{{ $etape['commentaire'] ?? '' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if($demande->mouvement)
        <h3 style="font-size:11px;color:#374151;margin:14px 0 6px;">Mouvement de décaissement</h3>
        <table class="data">
            <thead>
                <tr><th>Référence</th><th>Date</th><th style="text-align:right;">Montant</th><th>Statut</th></tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $demande->mouvement->reference_number ?? $demande->mouvement->reference ?? ('MVT-' . $demande->mouvement->id) }}</td>
                    <td>{{ $demande->mouvement->date_mouvement?->format('d/m/Y') }}</td>
                    <td class="num">{{ number_format((float) $demande->mouvement->montant, 2, ',', ' ') }} {{ $devise }}</td>
                    <td>{{ $demande->mouvement->statutLabel() }}</td>
                </tr>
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
            <div class="sig-space">Soumission</div>
        </div>
        <div class="sig-col" style="float:right;">
            <div class="sig-space">Validation / Décaissement</div>
        </div>
    </div>
</x-document.layout>
@endif
