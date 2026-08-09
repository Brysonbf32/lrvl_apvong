@props(['employe' => null, 'participations' => [], 'audit' => [], 'stats' => []])
@php
    $employe = $employe ?? null;
    $stats = $stats ?? [];
    $devise = $organisation['devise'] ?? 'USD';
@endphp
@if($employe)
<x-document.layout
    type="Dossier employé"
    :reference="'FICHE-' . $employe->matricule"
    :statut="$employe->statut"
    :organisation="$organisation ?? []"
    :generateur="$generateur ?? null"
    :date_impression="$date_impression ?? now()"
>
    <table class="meta-table">
        <tr>
            <td class="meta-label">Matricule</td>
            <td><strong>{{ $employe->matricule }}</strong></td>
            <td class="meta-label">Nom &amp; Prénom</td>
            <td><strong>{{ trim(($employe->prenom ?? '') . ' ' . $employe->nom) }}</strong></td>
        </tr>
        <tr>
            <td class="meta-label">Poste</td>
            <td>{{ $employe->poste?->titre ?? '—' }}</td>
            <td class="meta-label">Département</td>
            <td>{{ $employe->departement?->nom ?? '—' }}</td>
        </tr>
        <tr>
            <td class="meta-label">Email</td>
            <td>{{ $employe->email }}</td>
            <td class="meta-label">Téléphone</td>
            <td>{{ $employe->telephone ?? '—' }}</td>
        </tr>
        <tr>
            <td class="meta-label">Date de naissance</td>
            <td>{{ $employe->date_naissance?->format('d/m/Y') ?? '—' }}</td>
            <td class="meta-label">Sexe</td>
            <td>{{ $employe->sexe ?? '—' }}</td>
        </tr>
        <tr>
            <td class="meta-label">Date d'embauche</td>
            <td>{{ $employe->date_embauche?->format('d/m/Y') ?? '—' }}</td>
            <td class="meta-label">Mode de paiement</td>
            <td>
                @php $mode = match($employe->mode_paiement) { 'BANQUE' => 'Banque', 'MOBILE_MONEY' => 'Mobile Money', default => 'Espèces' }; @endphp
                {{ $mode }}
                @if($employe->mode_paiement === 'BANQUE' && $employe->banque)
                    — {{ $employe->banque }} {{ $employe->numero_compte ? ('(' . $employe->numero_compte . ')') : '' }}
                @elseif($employe->mode_paiement === 'MOBILE_MONEY' && $employe->operateur_mobile)
                    — {{ $employe->operateur_mobile }} {{ $employe->numero_mobile }}
                @endif
            </td>
        </tr>
        <tr>
            <td class="meta-label">Adresse</td>
            <td colspan="3">{{ $employe->adresse ?? '—' }}</td>
        </tr>
    </table>

    <table class="stat-cards">
        <tr>
            <td><strong>{{ number_format((float) ($stats['conges_annee'] ?? 0), 2, ',', ' ') }}</strong><br><small>Jours de congé (année)</small></td>
            <td><strong>{{ $stats['evaluations'] ?? 0 }}</strong><br><small>Évaluations</small></td>
            <td><strong>{{ number_format((float) ($stats['note_moyenne'] ?? 0), 2, ',', ' ') }}</strong><br><small>Note moyenne</small></td>
            <td><strong>{{ $stats['presences'] ?? 0 }}</strong><br><small>Pointages</small></td>
        </tr>
    </table>

    @if($employe->contrats->isNotEmpty())
        <h3 style="font-size:11px;color:#374151;margin:14px 0 6px;">Contrats</h3>
        <table class="data">
            <thead>
                <tr>
                    <th>Type</th>
                    <th>Début</th>
                    <th>Fin</th>
                    <th style="text-align:right;">Salaire</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                @foreach($employe->contrats as $contrat)
                    <tr>
                        <td>{{ $contrat->type_contrat }}</td>
                        <td>{{ $contrat->date_debut?->format('d/m/Y') ?? '—' }}</td>
                        <td>{{ $contrat->date_fin?->format('d/m/Y') ?? '—' }}</td>
                        <td class="num">{{ number_format((float) $contrat->salaire, 2, ',', ' ') }} {{ $devise }}</td>
                        <td>{{ $contrat->statut }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    @if($employe->conges->isNotEmpty())
        <h3 style="font-size:11px;color:#374151;margin:14px 0 6px;">Congés</h3>
        <table class="data">
            <thead>
                <tr>
                    <th>Type</th>
                    <th>Début</th>
                    <th>Fin</th>
                    <th style="text-align:right;">Jours</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                @foreach($employe->conges->take(15) as $c)
                    <tr>
                        <td>{{ $c->typeConge?->nom ?? '—' }}</td>
                        <td>{{ $c->date_debut?->format('d/m/Y') }}</td>
                        <td>{{ $c->date_fin?->format('d/m/Y') }}</td>
                        <td class="num">{{ number_format((float) $c->nb_jours, 2, ',', ' ') }}</td>
                        <td>{{ $c->statut }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    @if($employe->evaluations->isNotEmpty())
        <h3 style="font-size:11px;color:#374151;margin:14px 0 6px;">Évaluations</h3>
        <table class="data">
            <thead>
                <tr>
                    <th>Période</th>
                    <th>Évaluateur</th>
                    <th style="text-align:right;">Note</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($employe->evaluations as $eval)
                    <tr>
                        <td>{{ $eval->periode }}</td>
                        <td>{{ $eval->evaluateur ? trim(($eval->evaluateur->prenom ?? '') . ' ' . ($eval->evaluateur->nom ?? '')) : '—' }}</td>
                        <td class="num">{{ $eval->note_globale ?? '—' }}</td>
                        <td>{{ $eval->date_evaluation?->format('d/m/Y') ?? '—' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    @if($participations->isNotEmpty())
        <h3 style="font-size:11px;color:#374151;margin:14px 0 6px;">Formations suivies</h3>
        <table class="data">
            <thead>
                <tr>
                    <th>Formation</th>
                    <th>Lieu</th>
                    <th>Début</th>
                    <th>Fin</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                @foreach($participations as $part)
                    <tr>
                        <td>{{ $part->formation?->titre ?? '—' }}</td>
                        <td>{{ $part->formation?->lieu ?? '—' }}</td>
                        <td>{{ $part->formation?->date_debut?->format('d/m/Y') ?? '—' }}</td>
                        <td>{{ $part->formation?->date_fin?->format('d/m/Y') ?? '—' }}</td>
                        <td>{{ $part->statut }}</td>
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
                    <th>Utilisateur</th>
                    <th>IP</th>
                </tr>
            </thead>
            <tbody>
                @foreach($audit->take(20) as $entree)
                    <tr>
                        <td>{{ \Illuminate\Support\Carbon::parse($entree->created_at)->format('d/m/Y H:i:s') }}</td>
                        <td><strong>{{ $entree->action }}</strong></td>
                        <td>{{ $entree->user?->name ?? '—' }}</td>
                        <td>{{ $entree->adresse_ip ?? '—' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="signatures">
        <div class="sig-col">
            <div class="sig-space">Chef de département</div>
        </div>
        <div class="sig-col" style="float:right;">
            <div class="sig-space">Direction des Ressources Humaines</div>
        </div>
    </div>
</x-document.layout>
@endif
