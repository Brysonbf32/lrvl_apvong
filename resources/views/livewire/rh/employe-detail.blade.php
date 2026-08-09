<div>
    <div class="space-y-6">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div class="flex items-center gap-4">
                <span class="flex items-center justify-center w-12 h-12 rounded-xl text-xl bg-indigo-100 dark:bg-indigo-900/30">
                    <svg class="w-6 h-6 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </span>
                <div>
                    <div class="flex items-center gap-2 flex-wrap">
                        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $employe->nomComplet() }}</h1>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ match($employe->statut) {
                            'ACTIF' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
                            'CONGE' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
                            'SUSPENDU' => 'bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-200',
                            'SORTIE' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
                            default => 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200',
                        } }}">{{ $employe->statut }}</span>
                    </div>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                        <span class="font-mono font-medium text-gray-700 dark:text-gray-300">{{ $employe->matricule }}</span>
                        · {{ $employe->poste?->titre ?? 'Sans poste' }} · {{ $employe->departement?->nom ?? 'Sans département' }}
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('rh.employes') }}" class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-sm font-medium text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Retour
                </a>
                <button @click="window.print()" title="Imprimer le dossier" class="inline-flex items-center px-3 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-sm font-medium text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    Imprimer
                </a>
                <a href="{{ route('rh.employes.fiche', $employe->id) }}" target="_blank" title="Fiche PDF traçable" class="inline-flex items-center px-3 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-sm font-medium text-red-700 dark:text-red-300 rounded-lg hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2zm5-11l-4 4m0-4l4 4"/></svg>
                    Fiche PDF
                </a>
            </div>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-6 gap-4">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Ancienneté</p>
                <p class="text-2xl font-bold font-mono text-gray-900 dark:text-white mt-1">{{ number_format($stats['anciennete'], 1) }} <span class="text-sm font-normal text-gray-500">ans</span></p>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Congés (année)</p>
                <p class="text-2xl font-bold font-mono text-indigo-600 dark:text-indigo-400 mt-1">{{ number_format($stats['conges_annee'], 1) }} <span class="text-sm font-normal text-gray-500">jours</span></p>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Congés en attente</p>
                <p class="text-2xl font-bold font-mono text-amber-600 dark:text-amber-400 mt-1">{{ $stats['conges_en_attente'] }}</p>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Évaluations</p>
                <p class="text-2xl font-bold font-mono text-green-600 dark:text-green-400 mt-1">{{ $stats['evaluations'] }}</p>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Note moyenne</p>
                <p class="text-2xl font-bold font-mono text-blue-600 dark:text-blue-400 mt-1">{{ $stats['note_moyenne'] }}</p>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Pointages</p>
                <p class="text-2xl font-bold font-mono text-purple-600 dark:text-purple-400 mt-1">{{ $stats['presences'] }}</p>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
            <nav class="flex border-b border-gray-200 dark:border-gray-700 overflow-x-auto">
                @php
                    $tabs = [
                        'resume' => ['label' => 'Dossier & Chronologie', 'icon' => 'M4 6h16M4 12h16M4 18h16'],
                        'contrats' => ['label' => 'Contrats', 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
                        'presences' => ['label' => 'Présences', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
                        'conges' => ['label' => 'Congés', 'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
                        'evaluations' => ['label' => 'Évaluations', 'icon' => 'M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.196-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z'],
                        'documents' => ['label' => 'Documents', 'icon' => 'M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z'],
                        'audit' => ['label' => 'Historique / Audit', 'icon' => 'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z'],
                    ];
                @endphp
                @foreach($tabs as $cle => $tab)
                    <button wire:click="setOnglet('{{ $cle }}')" @class([
                        'inline-flex items-center px-4 py-3 text-sm font-medium border-b-2 transition-colors whitespace-nowrap',
                        'border-indigo-600 text-indigo-600 dark:text-indigo-400' => $onglet === $cle,
                        'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300 dark:hover:border-gray-600' => $onglet !== $cle,
                    ])>
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $tab['icon'] }}"/></svg>
                        {{ $tab['label'] }}
                    </button>
                @endforeach
            </nav>

            <div class="p-6">
                @if ($onglet === 'resume')
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        <div class="lg:col-span-2 space-y-6">
                            <div class="bg-gray-50 dark:bg-gray-700/30 rounded-xl border border-gray-200 dark:border-gray-700 p-5">
                                <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-4">Chronologie du dossier</h3>
                                <ol class="relative border-l border-gray-200 dark:border-gray-700 ml-3 space-y-6">
                                    @forelse($chronologie as $etape)
                                        <li class="ml-6">
                                            <span @class([
                                                'absolute -left-[9px] w-4 h-4 rounded-full border-2 border-white dark:border-gray-800 mt-0.5 flex items-center justify-center',
                                                'bg-indigo-500' => $etape['type'] === 'creation',
                                                'bg-yellow-500' => $etape['type'] === 'conge',
                                                'bg-purple-500' => $etape['type'] === 'statut',
                                            ])></span>
                                            <div class="flex items-center justify-between flex-wrap gap-2">
                                                <p class="text-sm font-medium text-gray-800 dark:text-gray-200">{{ $etape['label'] }}</p>
                                                <span class="text-xs text-gray-400 dark:text-gray-500">{{ $etape['date'] ? \Illuminate\Support\Carbon::parse($etape['date'])->format('d/m/Y') : '—' }}</span>
                                            </div>
                                            @if($etape['detail'])
                                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ $etape['detail'] }}</p>
                                            @endif
                                            @if($etape['user'])
                                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">par {{ $etape['user']->prenom ?? '' }} {{ $etape['user']->nom ?? $etape['user']->name ?? '—' }}</p>
                                            @endif
                                        </li>
                                    @empty
                                        <p class="text-sm text-gray-500 dark:text-gray-400">Aucune étape enregistrée.</p>
                                    @endforelse
                                </ol>
                            </div>

                            <div class="bg-gray-50 dark:bg-gray-700/30 rounded-xl border border-gray-200 dark:border-gray-700 p-5">
                                <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-4">Informations personnelles</h3>
                                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-3 text-sm">
                                    <div>
                                        <dt class="text-xs text-gray-500 dark:text-gray-400 uppercase">Email</dt>
                                        <dd class="text-gray-900 dark:text-gray-100 font-medium">{{ $employe->email }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-xs text-gray-500 dark:text-gray-400 uppercase">Téléphone</dt>
                                        <dd class="text-gray-900 dark:text-gray-100 font-medium">{{ $employe->telephone ?? '—' }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-xs text-gray-500 dark:text-gray-400 uppercase">Date de naissance</dt>
                                        <dd class="text-gray-900 dark:text-gray-100 font-medium">{{ $employe->date_naissance?->format('d/m/Y') ?? '—' }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-xs text-gray-500 dark:text-gray-400 uppercase">Sexe</dt>
                                        <dd class="text-gray-900 dark:text-gray-100 font-medium">{{ $employe->sexe === 'F' ? 'Féminin' : 'Masculin' }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-xs text-gray-500 dark:text-gray-400 uppercase">Date d'embauche</dt>
                                        <dd class="text-gray-900 dark:text-gray-100 font-medium">{{ $employe->date_embauche?->format('d/m/Y') ?? '—' }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-xs text-gray-500 dark:text-gray-400 uppercase">Adresse</dt>
                                        <dd class="text-gray-900 dark:text-gray-100 font-medium">{{ $employe->adresse ?? '—' }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-xs text-gray-500 dark:text-gray-400 uppercase">Mode de paiement</dt>
                                        <dd class="text-gray-900 dark:text-gray-100 font-medium">
                                            {{ $employe->modePaiementLabel() }}
                                            @if($employe->mode_paiement === 'BANQUE' && $employe->banque)
                                                <span class="text-gray-500">— {{ $employe->banque }} {{ $employe->numero_compte ? '(' . $employe->numero_compte . ')' : '' }}</span>
                                            @elseif($employe->mode_paiement === 'MOBILE_MONEY' && $employe->operateur_mobile)
                                                <span class="text-gray-500">— {{ $employe->operateur_mobile }} {{ $employe->numero_mobile }}</span>
                                            @endif
                                        </dd>
                                    </div>
                                    <div>
                                        <dt class="text-xs text-gray-500 dark:text-gray-400 uppercase">Compte utilisateur</dt>
                                        <dd class="text-gray-900 dark:text-gray-100 font-medium">{{ $employe->user?->name ?? '—' }}</dd>
                                    </div>
                                </dl>
                            </div>
                        </div>

                        <div class="space-y-6">
                            <div class="bg-gray-50 dark:bg-gray-700/30 rounded-xl border border-gray-200 dark:border-gray-700 p-5">
                                <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-4">Affectation</h3>
                                <dl class="space-y-3 text-sm">
                                    <div>
                                        <dt class="text-xs text-gray-500 dark:text-gray-400 uppercase">Département</dt>
                                        <dd class="text-gray-900 dark:text-gray-100 font-medium">{{ $employe->departement?->nom ?? '—' }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-xs text-gray-500 dark:text-gray-400 uppercase">Poste</dt>
                                        <dd class="text-gray-900 dark:text-gray-100 font-medium">{{ $employe->poste?->titre ?? '—' }}</dd>
                                    </div>
                                    @if($employe->poste?->salaire_base)
                                        <div>
                                            <dt class="text-xs text-gray-500 dark:text-gray-400 uppercase">Salaire de base</dt>
                                            <dd class="text-gray-900 dark:text-gray-100 font-medium font-mono">{{ number_format((float) $employe->poste->salaire_base, 2, ',', ' ') }} FCFA</dd>
                                        </div>
                                    @endif
                                    <div>
                                        <dt class="text-xs text-gray-500 dark:text-gray-400 uppercase">Responsable</dt>
                                        <dd class="text-gray-900 dark:text-gray-100 font-medium">{{ $employe->departement?->responsable?->nomComplet() ?? '—' }}</dd>
                                    </div>
                                </dl>
                            </div>

                            <div class="bg-gray-50 dark:bg-gray-700/30 rounded-xl border border-gray-200 dark:border-gray-700 p-5">
                                <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-4">Commentaires de suivi</h3>
                                <form wire:submit="ajouterCommentaire" class="space-y-2">
                                    <textarea wire:model="commentaire" rows="2" placeholder="Ajouter une note de suivi..." class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"></textarea>
                                    @error('commentaire') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                                    <button type="submit" class="px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-medium rounded-lg transition-colors">
                                        Ajouter
                                    </button>
                                </form>
                                <div class="mt-4 space-y-3 max-h-64 overflow-y-auto">
                                    @forelse($commentaires as $c)
                                        <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-3">
                                            <p class="text-xs text-gray-500 dark:text-gray-400">
                                                {{ $c->user?->name ?? '—' }} · {{ \Illuminate\Support\Carbon::parse($c->created_at)->format('d/m/Y H:i') }}
                                            </p>
                                            <p class="text-sm text-gray-800 dark:text-gray-200 mt-1">{{ $c->valeur_apres['commentaire'] ?? '' }}</p>
                                        </div>
                                    @empty
                                        <p class="text-xs text-gray-500 dark:text-gray-400">Aucun commentaire.</p>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>

                @elseif ($onglet === 'contrats')
                    @include('livewire.rh.partials.employe-contrats', ['contrats' => $employe->contrats])
                @elseif ($onglet === 'presences')
                    @include('livewire.rh.partials.employe-presences', ['presences' => $employe->presences])
                @elseif ($onglet === 'conges')
                    @include('livewire.rh.partials.employe-conges', ['conges' => $employe->conges])
                @elseif ($onglet === 'evaluations')
                    @include('livewire.rh.partials.employe-evaluations', ['evaluations' => $employe->evaluations])
                @elseif ($onglet === 'documents')
                    <div class="space-y-6">
                        <div class="bg-gray-50 dark:bg-gray-700/30 rounded-xl border border-gray-200 dark:border-gray-700 p-5">
                            <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">Ajouter un document</h3>
                            <form wire:submit="ajouterDocument" class="flex flex-col sm:flex-row gap-3 items-start">
                                <input type="file" wire:model="fichier" class="flex-1 text-sm text-gray-600 dark:text-gray-300 file:mr-3 file:px-3 file:py-2 file:border-0 file:rounded-lg file:bg-indigo-50 file:dark:bg-indigo-900/30 file:text-indigo-700 file:dark:text-indigo-300 file:text-sm file:font-medium">
                                @error('fichier') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                                <button type="submit" class="px-3 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition-colors">Téléverser</button>
                            </form>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                            @forelse($documents as $doc)
                                <div class="bg-gray-50 dark:bg-gray-700/30 rounded-xl border border-gray-200 dark:border-gray-700 p-4 flex flex-col">
                                    <div class="flex items-start justify-between">
                                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                        <button wire:click="supprimerDocument({{ $doc->id }})" wire:confirm="Supprimer ce document ?" class="text-red-500 hover:text-red-700 text-xs font-medium">Supprimer</button>
                                    </div>
                                    <p class="text-sm font-medium text-gray-800 dark:text-gray-200 mt-2 break-all">{{ $doc->nom_fichier }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">par {{ $doc->uploadedBy?->name ?? '—' }} · {{ number_format($doc->taille_octets / 1024, 1) }} Ko</p>
                                    <button wire:click="telechargerDocument({{ $doc->id }})" class="mt-3 text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 text-xs font-medium">Télécharger</button>
                                </div>
                            @empty
                                <p class="text-sm text-gray-500 dark:text-gray-400 sm:col-span-2 lg:col-span-3">Aucun document dans le dossier.</p>
                            @endforelse
                        </div>
                    </div>
                @elseif ($onglet === 'audit')
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50 dark:bg-gray-700/50 text-gray-600 dark:text-gray-300 text-xs uppercase tracking-wider">
                                <tr>
                                    <th class="px-4 py-3 text-left font-medium">Date</th>
                                    <th class="px-4 py-3 text-left font-medium">Action</th>
                                    <th class="px-4 py-3 text-left font-medium">Détail</th>
                                    <th class="px-4 py-3 text-left font-medium">Utilisateur</th>
                                    <th class="px-4 py-3 text-left font-medium">IP</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse($audit as $entree)
                                    <tr>
                                        <td class="px-4 py-3 text-gray-500 dark:text-gray-400 whitespace-nowrap">{{ \Illuminate\Support\Carbon::parse($entree->created_at)->format('d/m/Y H:i:s') }}</td>
                                        <td class="px-4 py-3"><span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-700 dark:bg-indigo-900/30 dark:text-indigo-300">{{ $entree->action }}</span></td>
                                        <td class="px-4 py-3 text-gray-600 dark:text-gray-300">
                                            @if($entree->action === 'COMMENT')
                                                « {{ $entree->valeur_apres['commentaire'] ?? '' }} »
                                            @elseif($entree->action === 'UPDATE' && ($entree->valeur_apres['statut'] ?? null))
                                                Statut → {{ $entree->valeur_apres['statut'] }}
                                            @elseif($entree->action === 'DOCUMENT_AJOUT')
                                                Ajout : {{ $entree->valeur_apres['nom_fichier'] ?? '' }}
                                            @elseif($entree->action === 'DOCUMENT_SUPPRESSION')
                                                Suppression : {{ $entree->valeur_apres['nom_fichier'] ?? '' }}
                                            @else
                                                {{ $entree->table_cible }} #{{ $entree->enregistrement_id }}
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 text-gray-600 dark:text-gray-300">{{ $entree->user?->name ?? '—' }}</td>
                                        <td class="px-4 py-3 text-gray-500 dark:text-gray-400">{{ $entree->adresse_ip ?? '—' }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="px-4 py-8 text-center text-gray-500">Aucune trace d'audit.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
