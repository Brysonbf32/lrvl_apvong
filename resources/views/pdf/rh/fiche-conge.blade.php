@props(['conge' => null, 'audit' => []])
@php
    $conge = $conge ?? null;
    $devise = $organisation['devise'] ?? 'USD';
@endphp
@if($conge)
<x-document.layout
    type="Fiche de congé"
    :reference="'CONGE-' . str_pad((string) $conge->id, 6, '0', STR_PAD_LEFT)"
    :statut="$conge->statut"
    :organisation="$organisation ?? []"
    :generateur="$generateur ?? null"
    :date_impression="$date_impression ?? now()"
>
    <table class="meta-table">
        <tr>
            <td class="meta-label">Employé</td>
            <td><strong>{{ trim(($conge->employe?->prenom ?? '') . ' ' . ($conge->employe?->nom ?? '')) }}</strong></td>
            <td class="meta-label">Matricule</td>
            <td>{{ $conge->employe?->matricule ?? '—' }}</td>
        </tr>
        <tr>
            <td class="meta-label">Poste</td>
            <td>{{ $conge->employe?->poste?->titre ?? '—' }}</td>
            <td class="meta-label">Département</td>
            <td>{{ $conge->employe?->departement?->nom ?? '—' }}</td>
        </tr>
        <tr>
            <td class="meta-label">Type de congé</td>
            <td>{{ $conge->typeConge?->nom ?? '—' }}</td>
            <td class="meta-label">Nombre de jours</td>
            <td><strong>{{ number_format((float) $conge->nb_jours, 2, ',', ' ') }}</strong></td>
        </tr>
        <tr>
            <td class="meta-label">Début</td>
            <td>{{ $conge->date_debut?->format('d/m/Y') ?? '—' }}</td>
            <td class="meta-label">Fin</td>
            <td>{{ $conge->date_fin?->format('d/m/Y') ?? '—' }}</td>
        </tr>
        @if($conge->validePar)
        <tr>
            <td class="meta-label">Validé par</td>
            <td>{{ trim(($conge->validePar->prenom ?? '') . ' ' . ($conge->validePar->nom ?? '')) }}</td>
            <td class="meta-label">Date de validation</td>
            <td>{{ $conge->date_validation?->format('d/m/Y H:i') ?? '—' }}</td>
        </tr>
        @endif
    </table>

    <p style="font-size:10px;color:#4b5563;margin-top:14px;">
        Le congé demandé par <strong>{{ trim(($conge->employe?->prenom ?? '') . ' ' . ($conge->employe?->nom ?? '')) }}</strong>,
        de type <strong>{{ $conge->typeConge?->nom ?? '—' }}</strong>, du
        <strong>{{ $conge->date_debut?->format('d/m/Y') ?? '—' }}</strong> au
        <strong>{{ $conge->date_fin?->format('d/m/Y') ?? '—' }}</strong>, soit
        <strong>{{ number_format((float) $conge->nb_jours, 2, ',', ' ') }} jour(s)</strong>
        (jours ouvrés, week-ends et fériés exclus).
    </p>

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
                @foreach($audit->take(20) as $entree)
                    <tr>
                        <td>{{ \Illuminate\Support\Carbon::parse($entree->created_at)->format('d/m/Y H:i:s') }}</td>
                        <td><strong>{{ $entree->action }}</strong></td>
                        <td>
                            @if($entree->action === 'CONGE_VALIDATION')
                                Congé approuvé
                            @elseif($entree->action === 'CONGE_REFUS')
                                Congé refusé
                            @elseif($entree->action === 'UPDATE' && ($entree->valeur_apres['statut'] ?? null))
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
                        <td>{{ $entree->user?->name ?? '—' }}</td>
                        <td>{{ $entree->adresse_ip ?? '—' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="signatures">
        <div class="sig-col">
            <div class="sig-space">L'employé</div>
        </div>
        <div class="sig-col" style="float:right;">
            <div class="sig-space">Responsable RH / Direction</div>
        </div>
    </div>
</x-document.layout>
@endif
