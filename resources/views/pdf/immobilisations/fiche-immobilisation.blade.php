@props(['immobilisation' => null, 'calcul' => null])
@php
    $devise = $organisation['devise'] ?? 'USD';
@endphp
@if($immobilisation)
<x-document.layout
    type="Fiche d'immobilisation"
    :reference="$immobilisation->code_qr"
    :statut="$immobilisation->statutLabel()"
    :organisation="$organisation ?? []"
    :generateur="$generateur ?? null"
    :date_impression="$date_impression ?? now()"
>
    <table class="meta-table">
        <tr>
            <td class="meta-label">Désignation</td>
            <td><strong>{{ $immobilisation->designation }}</strong></td>
            <td class="meta-label">Catégorie</td>
            <td>{{ $immobilisation->categorie?->nom ?? '—' }}</td>
        </tr>
        <tr>
            <td class="meta-label">Marque</td>
            <td>{{ $immobilisation->marque ?? '—' }}</td>
            <td class="meta-label">N° série</td>
            <td>{{ $immobilisation->numero_serie ?? '—' }}</td>
        </tr>
        <tr>
            <td class="meta-label">Date d'acquisition</td>
            <td>{{ $immobilisation->date_acquisition?->format('d/m/Y') ?? '—' }}</td>
            <td class="meta-label">Fournisseur</td>
            <td>{{ $immobilisation->fournisseur ?? '—' }}</td>
        </tr>
        <tr>
            <td class="meta-label">Durée de vie</td>
            <td>{{ $immobilisation->duree_utilisation_annees ?? '—' }} an(s)</td>
            <td class="meta-label">Fin de vie prévue</td>
            <td>{{ $immobilisation->date_fin_vie?->format('d/m/Y') ?? '—' }}</td>
        </tr>
        <tr>
            <td class="meta-label">Département</td>
            <td>{{ $immobilisation->departement?->nom ?? '—' }}</td>
            <td class="meta-label">Employé</td>
            <td>{{ $immobilisation->employeAffecte?->nomComplet() ?? '—' }}</td>
        </tr>
        <tr>
            <td class="meta-label">Responsable</td>
            <td>{{ $immobilisation->responsable?->nomComplet() ?? '—' }}</td>
            <td class="meta-label">Chef de département</td>
            <td>{{ $immobilisation->chefDepartement?->nomComplet() ?? '—' }}</td>
        </tr>
        <tr>
            <td class="meta-label">Localisation</td>
            <td>{{ $immobilisation->localisation ?? '—' }}</td>
            <td class="meta-label">Projet / Bailleur</td>
            <td>{{ $immobilisation->projet?->nom ?? '—' }} / {{ $immobilisation->bailleur?->nom ?? '—' }}</td>
        </tr>
    </table>

    <h3 style="font-size:11px;color:#374151;margin:14px 0 6px;">Valeurs financières</h3>
    <table class="data">
        <thead>
            <tr>
                <th>Valeur d'acquisition</th>
                <th>Valeur résiduelle</th>
                <th>Base amortissable</th>
                <th style="text-align:right;">Amortissement cumulé</th>
                <th style="text-align:right;">Valeur nette (VNC)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ number_format($immobilisation->valeurAcquisition(), 2, ',', ' ') }} {{ $devise }}</td>
                <td>{{ number_format($immobilisation->valeurResiduelle(), 2, ',', ' ') }} {{ $devise }}</td>
                <td>{{ number_format($immobilisation->baseAmortissable(), 2, ',', ' ') }} {{ $devise }}</td>
                <td class="num">{{ number_format($calcul['amortissement_cumule'] ?? 0, 2, ',', ' ') }}</td>
                <td class="num"><strong>{{ number_format($calcul['vnc'] ?? 0, 2, ',', ' ') }}</strong></td>
            </tr>
        </tbody>
    </table>

    <h3 style="font-size:11px;color:#374151;margin:14px 0 6px;">Affectations</h3>
    <table class="data">
        <thead>
            <tr>
                <th>Date</th>
                <th>Département</th>
                <th>Chef de département</th>
                <th>Employé</th>
                <th>Projet</th>
                <th>Motif</th>
            </tr>
        </thead>
        <tbody>
            @forelse($immobilisation->affectations as $affectation)
                <tr>
                    <td>{{ $affectation->date_affectation?->format('d/m/Y') ?? '—' }}</td>
                    <td>{{ $affectation->departement?->nom ?? '—' }}</td>
                    <td>{{ $affectation->chefDepartement?->nomComplet() ?? '—' }}</td>
                    <td>{{ $affectation->employe?->nomComplet() ?? '—' }}</td>
                    <td>{{ $affectation->projet?->nom ?? '—' }}</td>
                    <td>{{ $affectation->motif ?? '—' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center;color:#6b7280;padding:16px;">Aucune affectation enregistrée.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h3 style="font-size:11px;color:#374151;margin:14px 0 6px;">Plan d'amortissement</h3>
    <table class="data">
        <thead>
            <tr>
                <th>Période</th>
                <th style="text-align:right;">Base</th>
                <th style="text-align:right;">Dotation mensuelle</th>
                <th style="text-align:right;">Amort. cumulé</th>
                <th style="text-align:right;">VNC</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
            @forelse($immobilisation->amortissements as $amortissement)
                <tr>
                    <td>{{ $amortissement->annee }}-{{ str_pad((string) $amortissement->mois, 2, '0', STR_PAD_LEFT) }}</td>
                    <td class="num">{{ number_format((float) $amortissement->base_amortissable, 2, ',', ' ') }}</td>
                    <td class="num">{{ number_format((float) $amortissement->amortissement_periode, 2, ',', ' ') }}</td>
                    <td class="num">{{ number_format((float) $amortissement->amortissement_cumule, 2, ',', ' ') }}</td>
                    <td class="num">{{ number_format((float) $amortissement->valeur_nette_comptable, 2, ',', ' ') }}</td>
                    <td>{{ $amortissement->statut }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center;color:#6b7280;padding:16px;">Calendrier d'amortissement non généré.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h3 style="font-size:11px;color:#374151;margin:14px 0 6px;">Réparations et maintenances</h3>
    <table class="data">
        <thead>
            <tr>
                <th>Date</th>
                <th>Type</th>
                <th>Objet / panne</th>
                <th style="text-align:right;">Coût estimé</th>
                <th style="text-align:right;">Coût effectif</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
            @forelse($immobilisation->reparations as $maintenance)
                <tr>
                    <td>{{ $maintenance->date_maintenance?->format('d/m/Y') ?? '—' }}</td>
                    <td>{{ $maintenance->typeLabel() }}</td>
                    <td>{{ $maintenance->motif ?? $maintenance->description ?? '—' }}</td>
                    <td class="num">{{ $maintenance->cout_estime ? number_format((float) $maintenance->cout_estime, 2, ',', ' ') : '—' }}</td>
                    <td class="num">{{ number_format($maintenance->coutEffectif(), 2, ',', ' ') }}</td>
                    <td>{{ $maintenance->statutLabel() }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center;color:#6b7280;padding:16px;">Aucune réparation enregistrée.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h3 style="font-size:11px;color:#374151;margin:14px 0 6px;">Cessions</h3>
    <table class="data">
        <thead>
            <tr>
                <th>Date</th>
                <th style="text-align:right;">Valeur de cession</th>
                <th>Mode de paiement</th>
                <th>Motif</th>
                <th>Statut</th>
                <th>Validé par</th>
            </tr>
        </thead>
        <tbody>
            @forelse($immobilisation->cessions as $cession)
                <tr>
                    <td>{{ $cession->date_cession?->format('d/m/Y') ?? '—' }}</td>
                    <td class="num">{{ number_format((float) $cession->valeur_cession, 2, ',', ' ') }}</td>
                    <td>{{ $cession->modePaiementLabel() }}</td>
                    <td>{{ $cession->motif ?? '—' }}</td>
                    <td>{{ $cession->statutLabel() }}</td>
                    <td>{{ $cession->validePar?->nomComplet() ?? '—' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center;color:#6b7280;padding:16px;">Aucune cession enregistrée.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h3 style="font-size:11px;color:#374151;margin:14px 0 6px;">Historique</h3>
    <table class="data">
        <thead>
            <tr>
                <th>Date</th>
                <th>Action</th>
                <th>Description</th>
                <th>Utilisateur</th>
            </tr>
        </thead>
        <tbody>
            @forelse($immobilisation->historique as $entree)
                <tr>
                    <td>{{ $entree->created_at ? \Illuminate\Support\Carbon::parse($entree->created_at)->format('d/m/Y H:i') : '—' }}</td>
                    <td>{{ $entree->action }}</td>
                    <td>{{ $entree->description ?? '—' }}</td>
                    <td>{{ $entree->user?->prenom ?? '' }} {{ $entree->user?->nom ?? $entree->user?->name ?? '—' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align:center;color:#6b7280;padding:16px;">Aucun historique.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <x-document.signatures
        left-label="Signature du gestionnaire des immobilisations"
        :left-name="$immobilisation->responsable?->nomComplet()"
        right-label="Signature et cachet du chef de département"
        :right-name="$immobilisation->chefDepartement?->nomComplet()"
    />
</x-document.layout>
@endif
