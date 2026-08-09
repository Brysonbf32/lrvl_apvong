<div>
    <div class="space-y-6">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div class="flex items-center gap-4">
                <span class="flex items-center justify-center w-12 h-12 rounded-xl text-2xl bg-indigo-100 dark:bg-indigo-900/30">
                    <svg class="w-6 h-6 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9z"/></svg>
                </span>
                <div>
                    <div class="flex items-center gap-2 flex-wrap">
                        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $immobilisation->designation }}</h1>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ match($immobilisation->statut) {
                            'NEUF' => 'bg-sky-100 text-sky-800 dark:bg-sky-900 dark:text-sky-200',
                            'EN_SERVICE' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
                            'EN_REPARATION' => 'bg-amber-100 text-amber-800 dark:bg-amber-900 dark:text-amber-200',
                            'HORS_SERVICE' => 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200',
                            'ENTIEREMENT_AMORTI' => 'bg-violet-100 text-violet-800 dark:bg-violet-900 dark:text-violet-200',
                            'A_CEDER' => 'bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-200',
                            'CEDE' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
                            'MIS_AU_REBUT' => 'bg-gray-200 text-gray-700 dark:bg-gray-800 dark:text-gray-300',
                            default => 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200',
                        } }}">{{ $immobilisation->statutLabel() }}</span>
                    </div>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1 font-mono">{{ $immobilisation->code_qr }}</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('immobilisations.liste') }}" class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-sm font-medium text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Retour
                </a>
                @can('immobilisation.export')
                    <a href="{{ route('immobilisations.fiche.pdf', $immobilisation->id) }}" target="_blank" title="Fiche PDF traçable" class="inline-flex items-center px-3 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-sm font-medium text-red-700 dark:text-red-300 rounded-lg hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2zm5-11l-4 4m0-4l4 4"/></svg>
                        Fiche PDF
                    </a>
                @endcan
                @can('immobilisation.modifier')
                    <button wire:click="$dispatch('openEditImmobilisation', { id: {{ $immobilisation->id }} })" class="inline-flex items-center px-3 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        Éditer
                    </button>
                @endcan
            </div>
        </div>

        @if ($this->alerteCoutExcede)
            <x-alert type="error" title="Coût des réparations ≥ prix d'acquisition" :dismissible="false">
                Les réparations ont coûté {{ usd($this->coutReparations) }} pour un prix d'acquisition de {{ usd($immobilisation->valeurAcquisition()) }}.
                La réparation n'est plus rentable : passez le matériel en procédure de cession.
            </x-alert>
        @endif

        @if ($this->amortissementTermine)
            <x-alert type="warning" title="Amortissement arrivé à terme" :dismissible="false">
                <div class="space-y-3">
                    <p>
                        Ce matériel est entièrement amorti depuis le {{ $this->calcul['date_fin_vie']->format('d/m/Y') }}
                        (valeur nette comptable : {{ usd($this->calcul['vnc']) }}). Une cession, une mise au rebut ou un maintien
                        en service justifié est recommandé.
                    </p>
                    <div class="flex flex-wrap gap-2">
                        @can('immobilisation.cession.creer')
                            <button wire:click="$dispatch('openCession', { id: {{ $immobilisation->id }} })" class="inline-flex items-center px-3 py-2 bg-orange-600 hover:bg-orange-700 text-white text-xs font-medium rounded-lg transition-colors">
                                Passer en procédure de cession
                            </button>
                        @endcan
                        @can('immobilisation.modifier')
                            <button wire:click="mettreAuRebut" wire:confirm="Confirmer la mise au rebut de ce matériel ?" class="inline-flex items-center px-3 py-2 bg-gray-600 hover:bg-gray-700 text-white text-xs font-medium rounded-lg transition-colors">
                                Mettre au rebut
                            </button>
                            <button wire:click="$set('showMaintienForm', true)" class="inline-flex items-center px-3 py-2 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 text-xs font-medium rounded-lg hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
                                Maintien en service (justification)
                            </button>
                        @endcan
                    </div>
                    @if ($showMaintienForm)
                        <form wire:submit="maintenirEnService" class="flex flex-wrap items-center gap-2 pt-1">
                            <input type="text" wire:model="justification_maintien" placeholder="Justification du maintien en service (obligatoire)..." class="flex-1 min-w-[220px] rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            @error('justification_maintien') <p class="w-full text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                            <button type="submit" class="inline-flex items-center px-3 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-medium rounded-lg transition-colors">Enregistrer</button>
                        </form>
                    @endif
                </div>
            </x-alert>
        @endif

        @if ($immobilisation->statut === 'EN_REPARATION' && $immobilisation->reparationEnCours())
            <x-alert type="warning" title="Réparation en cours" :dismissible="false">
                Ce matériel est en réparation depuis le {{ $immobilisation->reparationEnCours()->date_maintenance?->format('d/m/Y') }}.
            </x-alert>
        @endif

        <div class="grid grid-cols-2 lg:grid-cols-6 gap-4">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Valeur brute</p>
                <p class="text-lg font-bold font-mono text-gray-900 dark:text-white mt-2">{{ usd($immobilisation->valeurAcquisition()) }}</p>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Amorti cumulé</p>
                <p class="text-lg font-bold font-mono text-amber-600 dark:text-amber-400 mt-2">{{ usd($this->calcul['amortissement_cumule']) }}</p>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">VNC actuelle</p>
                <p class="text-lg font-bold font-mono text-emerald-600 dark:text-emerald-400 mt-2">{{ usd($this->calcul['vnc']) }}</p>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">% Amorti</p>
                <p class="text-lg font-bold font-mono text-indigo-600 dark:text-indigo-400 mt-2">{{ $this->calcul['pourcentage_amorti'] }}%</p>
                <div class="mt-2 h-1.5 rounded-full overflow-hidden bg-gray-200 dark:bg-gray-700">
                    <div class="h-full rounded-full bg-indigo-600 dark:bg-indigo-500" style="width: {{ min(100, $this->calcul['pourcentage_amorti']) }}%"></div>
                </div>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Durée écoulée</p>
                <p class="text-sm font-semibold text-gray-900 dark:text-white mt-2">{{ $this->calcul['duree_detaillee']['label'] }}</p>
                <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">depuis {{ $this->calcul['date_debut']->format('d/m/Y') }}</p>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Réparations</p>
                <p class="text-lg font-bold font-mono text-rose-600 dark:text-rose-400 mt-2">{{ usd($this->coutReparations) }}</p>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
            <nav class="flex border-b border-gray-200 dark:border-gray-700 overflow-x-auto">
                @php
                    $tabs = [
                        'resume' => ['label' => 'Résumé', 'icon' => 'M4 6h16M4 12h16M4 18h16'],
                        'informations' => ['label' => 'Informations', 'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
                        'affectation' => ['label' => 'Affectation', 'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4'],
                        'reparations' => ['label' => 'Réparations', 'icon' => 'M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z'],
                        'amortissement' => ['label' => 'Amortissement', 'icon' => 'M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z'],
                        'cession' => ['label' => 'Cession', 'icon' => 'M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4'],
                        'documents' => ['label' => 'Documents', 'icon' => 'M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z'],
                        'historique' => ['label' => 'Historique', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
                        'audit' => ['label' => 'Audit', 'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
                    ];
                @endphp
                @foreach($tabs as $key => $tab)
                    <button wire:click="setOnglet('{{ $key }}')"
                        class="px-4 py-3 text-sm font-medium transition-colors border-b-2 whitespace-nowrap inline-flex items-center gap-2 {{ $onglet === $key
                            ? 'border-indigo-500 text-indigo-600 dark:text-indigo-400'
                            : 'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $tab['icon'] }}"/></svg>
                        {{ $tab['label'] }}
                    </button>
                @endforeach
            </nav>

            <div class="p-6">
                @if ($onglet === 'resume')
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        <div class="lg:col-span-2 space-y-6">
                            <div>
                                <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-3">Description</h3>
                                <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed">{{ $immobilisation->description ?: 'Aucune description fournie.' }}</p>
                            </div>
                            <div>
                                <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-3">Actions rapides</h3>
                                <div class="flex flex-wrap gap-2">
                                    @unless($immobilisation->estFinalise())
                                        @can('immobilisation.affecter')
                                            <button wire:click="$dispatch('openAffectation', { id: {{ $immobilisation->id }} })" class="inline-flex items-center px-3 py-2 bg-sky-600 hover:bg-sky-700 text-white text-xs font-medium rounded-lg transition-colors">
                                                Affecter
                                            </button>
                                        @endcan
                                        @can('immobilisation.reparer')
                                            @if ($immobilisation->statut === 'EN_REPARATION')
                                                <span class="inline-flex items-center px-3 py-2 bg-amber-100 text-amber-800 dark:bg-amber-900 dark:text-amber-200 text-xs font-medium rounded-lg">Réparation en cours</span>
                                            @else
                                                <button wire:click="$dispatch('openReparation', { id: {{ $immobilisation->id }} })" class="inline-flex items-center px-3 py-2 bg-amber-600 hover:bg-amber-700 text-white text-xs font-medium rounded-lg transition-colors">
                                                    Démarrer une réparation
                                                </button>
                                            @endif
                                        @endcan
                                        @can('immobilisation.cession.creer')
                                            @if ($this->alerteCoutExcede || $this->amortissementTermine)
                                                <button wire:click="$dispatch('openCession', { id: {{ $immobilisation->id }} })" class="inline-flex items-center px-3 py-2 bg-orange-600 hover:bg-orange-700 text-white text-xs font-medium rounded-lg transition-colors">
                                                    Passer en procédure de cession
                                                </button>
                                            @endif
                                        @endcan
                                        @can('immobilisation.modifier')
                                            <button wire:click="mettreAuRebut" wire:confirm="Confirmer la mise au rebut de ce matériel ?" class="inline-flex items-center px-3 py-2 bg-gray-600 hover:bg-gray-700 text-white text-xs font-medium rounded-lg transition-colors">
                                                Mettre au rebut
                                            </button>
                                        @endcan
                                    @endunless
                                </div>
                            </div>
                        </div>
                        <div class="space-y-4">
                            <div class="bg-gray-50 dark:bg-gray-700/30 rounded-lg p-4">
                                <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-3">Affectation actuelle</h3>
                                <dl class="space-y-2 text-sm">
                                    <div class="flex justify-between"><dt class="text-gray-500 dark:text-gray-400">Département</dt><dd class="font-medium text-gray-900 dark:text-white">{{ $immobilisation->departement?->nom ?? '—' }}</dd></div>
                                    <div class="flex justify-between"><dt class="text-gray-500 dark:text-gray-400">Employé</dt><dd class="font-medium text-gray-900 dark:text-white">{{ $immobilisation->employeAffecte?->nomComplet() ?? '—' }}</dd></div>
                                    <div class="flex justify-between"><dt class="text-gray-500 dark:text-gray-400">Responsable</dt><dd class="font-medium text-gray-900 dark:text-white">{{ $immobilisation->responsable?->nomComplet() ?? '—' }}</dd></div>
                                    <div class="flex justify-between"><dt class="text-gray-500 dark:text-gray-400">Localisation</dt><dd class="font-medium text-gray-900 dark:text-white">{{ $immobilisation->localisation ?? '—' }}</dd></div>
                                </dl>
                            </div>
                            <div class="bg-gray-50 dark:bg-gray-700/30 rounded-lg p-4">
                                <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-3">Amortissement</h3>
                                <dl class="space-y-2 text-sm">
                                    <div class="flex justify-between"><dt class="text-gray-500 dark:text-gray-400">Base</dt><dd class="font-medium font-mono text-gray-900 dark:text-white">{{ usd($this->calcul['base_amortissable']) }}</dd></div>
                                    <div class="flex justify-between"><dt class="text-gray-500 dark:text-gray-400">Mensualité</dt><dd class="font-medium font-mono text-gray-900 dark:text-white">{{ usd($this->calcul['amortissement_mensuel']) }}</dd></div>
                                    <div class="flex justify-between"><dt class="text-gray-500 dark:text-gray-400">Fin de vie</dt><dd class="font-medium text-gray-900 dark:text-white">{{ $this->calcul['date_fin_vie']->format('d/m/Y') }}</dd></div>
                                    <div class="flex justify-between"><dt class="text-gray-500 dark:text-gray-400">Restant</dt><dd class="font-medium text-gray-900 dark:text-white">{{ $this->calcul['duree_restante_mois'] }} mois</dd></div>
                                </dl>
                            </div>
                        </div>
                    </div>

                @elseif ($onglet === 'informations')
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        <div class="space-y-6">
                            <div>
                                <h3 class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-3">Identification</h3>
                                <dl class="space-y-2 text-sm">
                                    <div class="flex justify-between"><dt class="text-gray-500 dark:text-gray-400">Numéro</dt><dd class="font-medium font-mono text-gray-900 dark:text-white">{{ $immobilisation->code_qr }}</dd></div>
                                    <div class="flex justify-between"><dt class="text-gray-500 dark:text-gray-400">Catégorie</dt><dd class="font-medium text-gray-900 dark:text-white">{{ $immobilisation->categorie?->nom ?? '—' }}</dd></div>
                                    <div class="flex justify-between"><dt class="text-gray-500 dark:text-gray-400">Marque</dt><dd class="font-medium text-gray-900 dark:text-white">{{ $immobilisation->marque ?? '—' }}</dd></div>
                                    <div class="flex justify-between"><dt class="text-gray-500 dark:text-gray-400">Modèle</dt><dd class="font-medium text-gray-900 dark:text-white">{{ $immobilisation->modele ?? '—' }}</dd></div>
                                    <div class="flex justify-between"><dt class="text-gray-500 dark:text-gray-400">N° de série</dt><dd class="font-medium text-gray-900 dark:text-white">{{ $immobilisation->numero_serie ?? '—' }}</dd></div>
                                    <div class="flex justify-between"><dt class="text-gray-500 dark:text-gray-400">Quantité</dt><dd class="font-medium text-gray-900 dark:text-white">{{ $immobilisation->quantite }}</dd></div>
                                </dl>
                            </div>
                        </div>
                        <div class="space-y-6">
                            <div>
                                <h3 class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-3">Acquisition & finance</h3>
                                <dl class="space-y-2 text-sm">
                                    <div class="flex justify-between"><dt class="text-gray-500 dark:text-gray-400">Date d'acquisition</dt><dd class="font-medium text-gray-900 dark:text-white">{{ $immobilisation->date_acquisition?->format('d/m/Y') ?? '—' }}</dd></div>
                                    <div class="flex justify-between"><dt class="text-gray-500 dark:text-gray-400">Valeur</dt><dd class="font-medium font-mono text-gray-900 dark:text-white">{{ usd($immobilisation->valeurAcquisition()) }}</dd></div>
                                    <div class="flex justify-between"><dt class="text-gray-500 dark:text-gray-400">Valeur résiduelle</dt><dd class="font-medium font-mono text-gray-900 dark:text-white">{{ usd($immobilisation->valeurResiduelle()) }}</dd></div>
                                    <div class="flex justify-between"><dt class="text-gray-500 dark:text-gray-400">Réf. facture</dt><dd class="font-medium text-gray-900 dark:text-white">{{ $immobilisation->reference_facture ?? '—' }}</dd></div>
                                    <div class="flex justify-between"><dt class="text-gray-500 dark:text-gray-400">Fournisseur</dt><dd class="font-medium text-gray-900 dark:text-white">{{ $immobilisation->fournisseur ?? '—' }}</dd></div>
                                    <div class="flex justify-between"><dt class="text-gray-500 dark:text-gray-400">Projet</dt><dd class="font-medium text-gray-900 dark:text-white">{{ $immobilisation->projet?->intitule ?? '—' }}</dd></div>
                                    <div class="flex justify-between"><dt class="text-gray-500 dark:text-gray-400">Bailleur</dt><dd class="font-medium text-gray-900 dark:text-white">{{ $immobilisation->bailleur?->nom ?? '—' }}</dd></div>
                                </dl>
                            </div>
                        </div>
                        <div class="space-y-6">
                            <div>
                                <h3 class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-3">Amortissement</h3>
                                <dl class="space-y-2 text-sm">
                                    <div class="flex justify-between"><dt class="text-gray-500 dark:text-gray-400">Mise en service</dt><dd class="font-medium text-gray-900 dark:text-white">{{ $immobilisation->date_mise_en_service?->format('d/m/Y') ?? '—' }}</dd></div>
                                    <div class="flex justify-between"><dt class="text-gray-500 dark:text-gray-400">Durée</dt><dd class="font-medium text-gray-900 dark:text-white">{{ $immobilisation->duree_utilisation_annees ?? $immobilisation->categorie?->duree_amortissement_annees ?? '—' }} an(s)</dd></div>
                                    <div class="flex justify-between"><dt class="text-gray-500 dark:text-gray-400">Méthode</dt><dd class="font-medium text-gray-900 dark:text-white">Linéaire</dd></div>
                                </dl>
                            </div>
                        </div>
                    </div>

                @elseif ($onglet === 'affectation')
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Historique des affectations</h3>
                        @can('immobilisation.affecter')
                            <button wire:click="$dispatch('openAffectation', { id: {{ $immobilisation->id }} })" class="inline-flex items-center px-3 py-2 bg-sky-600 hover:bg-sky-700 text-white text-xs font-medium rounded-lg transition-colors">
                                Nouvelle affectation
                            </button>
                        @endcan
                    </div>
                    @forelse($affectations as $aff)
                        <div class="border-l-2 border-sky-200 dark:border-sky-900 pl-4 py-2 mb-4">
                            <div class="flex items-center justify-between flex-wrap gap-2">
                                <p class="text-sm font-medium text-gray-900 dark:text-white">
                                    {{ $aff->departement?->nom ?? 'Sans département' }}
                                    @if ($aff->employe)
                                        → {{ $aff->employe->nomComplet() }}
                                    @endif
                                </p>
                                <span class="text-xs text-gray-400 dark:text-gray-500">{{ $aff->date_affectation?->format('d/m/Y') }}</span>
                            </div>
                            @if ($aff->motif)
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ $aff->motif }}</p>
                            @endif
                            <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">Localisation : {{ $aff->localisation ?? '—' }} · {{ $aff->projet?->intitule ?? 'Aucun projet' }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500 dark:text-gray-400 py-8 text-center">Aucune affectation enregistrée.</p>
                    @endforelse

                @elseif ($onglet === 'reparations')
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Réparations & maintenances</h3>
                        @can('immobilisation.reparer')
                            @if ($immobilisation->statut !== 'EN_REPARATION')
                                <button wire:click="$dispatch('openReparation', { id: {{ $immobilisation->id }} })" class="inline-flex items-center px-3 py-2 bg-amber-600 hover:bg-amber-700 text-white text-xs font-medium rounded-lg transition-colors">
                                    Démarrer une réparation
                                </button>
                            @endif
                        @endcan
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="bg-gray-50 dark:bg-gray-700/50">
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Date</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Motif</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Prestataire</th>
                                    <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Coût estimé</th>
                                    <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Coût réel</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Statut</th>
                                    <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse($reparations as $rep)
                                    <tr>
                                        <td class="px-4 py-3 text-gray-600 dark:text-gray-400">{{ $rep->date_maintenance?->format('d/m/Y') }}</td>
                                        <td class="px-4 py-3 text-gray-900 dark:text-gray-100">{{ $rep->motif ?? '—' }}</td>
                                        <td class="px-4 py-3 text-gray-600 dark:text-gray-400">{{ $rep->prestataire ?? '—' }}</td>
                                        <td class="px-4 py-3 text-right font-mono text-gray-900 dark:text-gray-100">{{ $rep->cout_estime ? number_format((float) $rep->cout_estime, 0, ',', ' ') : '—' }}</td>
                                        <td class="px-4 py-3 text-right font-mono text-gray-900 dark:text-gray-100">{{ $rep->coutEffectif() ? number_format($rep->coutEffectif(), 0, ',', ' ') : '—' }}</td>
                                        <td class="px-4 py-3">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $rep->statut === 'EN_COURS' ? 'bg-amber-100 text-amber-800 dark:bg-amber-900 dark:text-amber-200' : 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' }}">{{ $rep->statutLabel() }}</span>
                                        </td>
                                        <td class="px-4 py-3 text-right">
                                            @can('immobilisation.reparer')
                                                @if ($rep->statut === 'EN_COURS')
                                                    <button wire:click="$dispatch('openClotureReparation', { id: {{ $rep->id }} })" class="inline-flex items-center px-3 py-1.5 bg-green-50 hover:bg-green-100 text-green-700 text-xs font-medium rounded-lg transition-colors dark:bg-green-900/30 dark:text-green-300">
                                                        Clôturer
                                                    </button>
                                                @endif
                                            @endcan
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="7" class="px-4 py-10 text-center text-sm text-gray-500 dark:text-gray-400">Aucune réparation enregistrée.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                @elseif ($onglet === 'amortissement')
                    <div class="flex items-center justify-between mb-4 flex-wrap gap-2">
                        <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Calendrier d'amortissement ({{ $this->calcul['duree_mois'] }} mois)</h3>
                        <div class="flex items-center gap-2">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $this->calcul['statut'] === 'TERME' ? 'bg-violet-100 text-violet-800 dark:bg-violet-900 dark:text-violet-200' : 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' }}">
                                {{ $this->calcul['statut'] === 'TERME' ? 'Terminé' : 'En cours' }}
                            </span>
                            @can('immobilisation.amortir')
                                <button wire:click="regenererCalendrier" class="inline-flex items-center px-3 py-1.5 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-medium rounded-lg transition-colors dark:bg-indigo-900/30 dark:text-indigo-300">
                                    Régénérer le calendrier
                                </button>
                            @endcan
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="bg-gray-50 dark:bg-gray-700/50">
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Période</th>
                                    <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Mensualité</th>
                                    <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Cumulé</th>
                                    <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">VNC</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Statut</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse($amortissements as $am)
                                    <tr>
                                        <td class="px-4 py-3 font-mono text-xs text-gray-600 dark:text-gray-400">{{ \Illuminate\Support\Carbon::create($am->annee, $am->mois, 1)->format('m/Y') }}</td>
                                        <td class="px-4 py-3 text-right font-mono text-gray-900 dark:text-gray-100">{{ number_format((float) $am->amortissement_periode, 0, ',', ' ') }}</td>
                                        <td class="px-4 py-3 text-right font-mono text-gray-900 dark:text-gray-100">{{ number_format((float) $am->amortissement_cumule, 0, ',', ' ') }}</td>
                                        <td class="px-4 py-3 text-right font-mono text-emerald-600 dark:text-emerald-400">{{ number_format((float) $am->valeur_nette_comptable, 0, ',', ' ') }}</td>
                                        <td class="px-4 py-3">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $am->statut === 'ARRETE' ? 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200' : 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200' }}">{{ $am->statut }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="px-4 py-10 text-center text-sm text-gray-500 dark:text-gray-400">Aucune ligne générée.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">{{ $amortissements->links() }}</div>

                @elseif ($onglet === 'cession')
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Procédures de cession</h3>
                        @can('immobilisation.cession.creer')
                            <button wire:click="$dispatch('openCession', { id: {{ $immobilisation->id }} })" class="inline-flex items-center px-3 py-2 bg-orange-600 hover:bg-orange-700 text-white text-xs font-medium rounded-lg transition-colors">
                                Nouvelle cession
                            </button>
                        @endcan
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="bg-gray-50 dark:bg-gray-700/50">
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Date</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Acquéreur</th>
                                    <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Valeur</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Paiement</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Statut</th>
                                    <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse($cessions as $cess)
                                    <tr>
                                        <td class="px-4 py-3 text-gray-600 dark:text-gray-400">{{ $cess->date_cession?->format('d/m/Y') }}</td>
                                        <td class="px-4 py-3 text-gray-900 dark:text-gray-100">{{ $cess->acquereur }}</td>
                                        <td class="px-4 py-3 text-right font-mono text-gray-900 dark:text-gray-100">{{ number_format((float) $cess->valeur_cession, 0, ',', ' ') }}</td>
                                        <td class="px-4 py-3 text-gray-600 dark:text-gray-400">{{ $cess->modePaiementLabel() }}</td>
                                        <td class="px-4 py-3">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ match($cess->statut) {
                                                'VALIDEE' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
                                                'REFUSEE' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
                                                default => 'bg-amber-100 text-amber-800 dark:bg-amber-900 dark:text-amber-200',
                                            } }}">{{ $cess->statutLabel() }}</span>
                                        </td>
                                        <td class="px-4 py-3 text-right">
                                            <div class="flex items-center justify-end space-x-2">
                                                @can('immobilisation.cession.valider')
                                                    @if ($cess->statut === 'EN_ATTENTE')
                                                        <button wire:click="validerCession({{ $cess->id }})" wire:confirm="Valider cette cession ? L'amortissement sera arrêté à la date de cession." class="inline-flex items-center px-3 py-1.5 bg-green-50 hover:bg-green-100 text-green-700 text-xs font-medium rounded-lg transition-colors dark:bg-green-900/30 dark:text-green-300">Valider</button>
                                                        <button wire:click="refuserCession({{ $cess->id }})" wire:confirm="Refuser cette cession ?" class="inline-flex items-center px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-700 text-xs font-medium rounded-lg transition-colors dark:bg-red-900/30 dark:text-red-300">Refuser</button>
                                                    @endif
                                                @endcan
                                                @if ($cess->suggestion_automatique)
                                                    <span class="text-xs text-orange-500 dark:text-orange-400" title="Proposée automatiquement">Auto</span>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="px-4 py-10 text-center text-sm text-gray-500 dark:text-gray-400">Aucune cession enregistrée.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                @elseif ($onglet === 'documents')
                    <div class="space-y-4">
                        <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Documents du matériel</h3>
                        @can('immobilisation.document')
                            <form wire:submit="ajouterDocument" class="flex items-center gap-3">
                                <input type="file" wire:model="fichier" class="text-sm text-gray-600 dark:text-gray-300 file:mr-3 file:px-3 file:py-2 file:rounded-lg file:border-0 file:bg-indigo-50 file:text-indigo-700 file:text-sm file:font-medium hover:file:bg-indigo-100 dark:file:bg-indigo-900/30 dark:file:text-indigo-300">
                                @error('fichier') <p class="text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                                <button type="submit" class="inline-flex items-center px-3 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-medium rounded-lg transition-colors">Ajouter</button>
                            </form>
                        @endcan
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                            @forelse($immobilisation->documents as $doc)
                                <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 flex items-center justify-between gap-2">
                                    <div class="min-w-0">
                                        <p class="text-sm font-medium text-gray-900 dark:text-gray-100 truncate">{{ $doc->nom_fichier }}</p>
                                        <p class="text-xs text-gray-400 dark:text-gray-500">{{ number_format((float) $doc->taille_octets / 1024, 1) }} Ko</p>
                                    </div>
                                    <div class="flex items-center space-x-1 shrink-0">
                                        <a href="{{ route('immobilisations.document.telecharger', [$immobilisation->id, $doc->id]) }}" class="p-1.5 text-gray-500 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors" title="Télécharger">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                        </a>
                                        @can('immobilisation.document')
                                            <button wire:click="supprimerDocument({{ $doc->id }})" wire:confirm="Supprimer ce document ?" class="p-1.5 text-gray-500 hover:text-red-600 dark:hover:text-red-400 transition-colors" title="Supprimer">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        @endcan
                                    </div>
                                </div>
                            @empty
                                <p class="text-sm text-gray-500 dark:text-gray-400 col-span-full py-8 text-center">Aucun document.</p>
                            @endforelse
                        </div>
                    </div>

                @elseif ($onglet === 'historique')
                    <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">Chronologie du cycle de vie</h3>
                    <ol class="relative border-l-2 border-gray-200 dark:border-gray-700 ml-3 space-y-6">
                        @forelse($historique as $h)
                            <li class="ml-6">
                                <span class="absolute -left-[9px] mt-1 flex h-4 w-4 items-center justify-center rounded-full ring-8 ring-white dark:ring-gray-800 {{ match($h->action) {
                                    'ACQUISITION' => 'bg-emerald-500',
                                    'CESSION', 'VALIDATION_CESSION' => 'bg-red-500',
                                    'REPARATION', 'RETOUR_REPARATION' => 'bg-amber-500',
                                    'AFFECTATION' => 'bg-sky-500',
                                    'MODIFICATION' => 'bg-indigo-500',
                                    'MISE_AU_REBUT' => 'bg-gray-500',
                                    default => 'bg-gray-300 dark:bg-gray-600',
                                } }}"></span>
                                <div class="flex items-center justify-between flex-wrap gap-1">
                                    <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $h->libelle }}</p>
                                    <span class="text-xs text-gray-400 dark:text-gray-500">{{ $h->date_evenement?->format('d/m/Y H:i') }}</span>
                                </div>
                                <p class="text-xs text-gray-400 dark:text-gray-500 mt-0.5">par {{ $h->user?->name ?? '—' }}</p>
                            </li>
                        @empty
                            <p class="text-sm text-gray-500 dark:text-gray-400 ml-6 py-4">Aucun événement enregistré.</p>
                        @endforelse
                    </ol>
                    <div class="mt-4">{{ $historique->links() }}</div>

                @elseif ($onglet === 'audit')
                    <div class="mb-4">
                        <form wire:submit="ajouterCommentaire" class="flex items-center gap-3">
                            <input type="text" wire:model="commentaire" placeholder="Ajouter un commentaire d'audit..." class="flex-1 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <button type="submit" class="inline-flex items-center px-3 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-medium rounded-lg transition-colors">Ajouter</button>
                        </form>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="bg-gray-50 dark:bg-gray-700/50">
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Date</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Utilisateur</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Action</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">IP</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse($audits as $a)
                                    <tr>
                                        <td class="px-4 py-3 text-gray-600 dark:text-gray-400">{{ $a->created_at?->format('d/m/Y H:i:s') }}</td>
                                        <td class="px-4 py-3 text-gray-900 dark:text-gray-100">{{ $a->user?->name ?? '—' }}</td>
                                        <td class="px-4 py-3">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ match($a->action) {
                                                'CREATE' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
                                                'UPDATE' => 'bg-indigo-100 text-indigo-800 dark:bg-indigo-900 dark:text-indigo-200',
                                                'DELETE' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
                                                'DOCUMENT_AJOUT' => 'bg-sky-100 text-sky-800 dark:bg-sky-900 dark:text-sky-200',
                                                'COMMENT' => 'bg-amber-100 text-amber-800 dark:bg-amber-900 dark:text-amber-200',
                                                default => 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200',
                                            } }}">{{ $a->action }}</span>
                                        </td>
                                        <td class="px-4 py-3 font-mono text-xs text-gray-500 dark:text-gray-400">{{ $a->adresse_ip }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="px-4 py-10 text-center text-sm text-gray-500 dark:text-gray-400">Aucune trace d'audit.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @livewire('immobilisations.immobilisation-form')
    @livewire('immobilisations.affectation-form')
    @livewire('immobilisations.reparation-form')
    @livewire('immobilisations.cession-form')
</div>
