<div>
    <div class="space-y-6">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div class="flex items-center gap-4">
                <span class="flex items-center justify-center w-12 h-12 rounded-xl text-xl bg-indigo-100 dark:bg-indigo-900/30">
                    <svg class="w-6 h-6 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </span>
                <div>
                    <div class="flex items-center gap-2 flex-wrap">
                        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Demande de congé #{{ $conge->id }}</h1>
                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium {{ match ($conge->statut) {
                            'APPROUVE' => 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400',
                            'REFUSE' => 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400',
                            default => 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-400',
                        } }}">{{ $conge->statutLabel() }}</span>
                    </div>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                        {{ $conge->employe?->nomComplet() }} · {{ $conge->employe?->poste?->titre ?? 'Sans poste' }} · {{ $conge->typeConge?->nom ?? '—' }}
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                @if ($conge->statut === 'EN_ATTENTE')
                    <button wire:click="approuver" wire:confirm="Approuver ce congé ?" class="inline-flex items-center px-3 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-lg transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Approuver
                    </button>
                    <button wire:click="refuser" wire:confirm="Refuser ce congé ?" class="inline-flex items-center px-3 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-lg transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Refuser
                    </button>
                @endif
                <a href="{{ route('rh.conges') }}" class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-sm font-medium text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Retour
                </a>
                <a href="{{ route('rh.conges.fiche', $conge->id) }}" target="_blank" class="inline-flex items-center px-3 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-sm font-medium text-red-700 dark:text-red-300 rounded-lg hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2zm5-11l-4 4m0-4l4 4"/></svg>
                    Fiche PDF
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
                    <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-4">Détails de la demande</h3>
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4 text-sm">
                        <div>
                            <dt class="text-xs text-gray-500 dark:text-gray-400 uppercase">Employé</dt>
                            <dd class="text-gray-900 dark:text-gray-100 font-medium">{{ $conge->employe?->nomComplet() ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-gray-500 dark:text-gray-400 uppercase">Matricule</dt>
                            <dd class="font-mono text-gray-900 dark:text-gray-100 font-medium">{{ $conge->employe?->matricule ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-gray-500 dark:text-gray-400 uppercase">Type de congé</dt>
                            <dd class="text-gray-900 dark:text-gray-100 font-medium">{{ $conge->typeConge?->nom ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-gray-500 dark:text-gray-400 uppercase">Département</dt>
                            <dd class="text-gray-900 dark:text-gray-100 font-medium">{{ $conge->employe?->departement?->nom ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-gray-500 dark:text-gray-400 uppercase">Date de début</dt>
                            <dd class="text-gray-900 dark:text-gray-100 font-medium">{{ $conge->date_debut?->format('d/m/Y') ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-gray-500 dark:text-gray-400 uppercase">Date de fin</dt>
                            <dd class="text-gray-900 dark:text-gray-100 font-medium">{{ $conge->date_fin?->format('d/m/Y') ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-gray-500 dark:text-gray-400 uppercase">Jours ouvrés (calculés)</dt>
                            <dd class="font-mono text-2xl font-bold text-indigo-600 dark:text-indigo-400">{{ number_format((float) $conge->nb_jours, 1, ',', ' ') }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-gray-500 dark:text-gray-400 uppercase">Solde année en cours</dt>
                            <dd class="font-mono text-gray-900 dark:text-gray-100 font-medium">{{ number_format($conge->employe?->nbCongesAnnee(now()->year) ?? 0, 1, ',', ' ') }} jours</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-gray-500 dark:text-gray-400 uppercase">Validé par</dt>
                            <dd class="text-gray-900 dark:text-gray-100 font-medium">{{ $conge->validePar?->nomComplet() ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-gray-500 dark:text-gray-400 uppercase">Date de validation</dt>
                            <dd class="text-gray-900 dark:text-gray-100 font-medium">{{ $conge->date_validation?->format('d/m/Y H:i') ?? '—' }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
                    <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-4">Commentaires de suivi</h3>
                    <form wire:submit="ajouterCommentaire" class="space-y-2">
                        <textarea wire:model="commentaire" rows="2" placeholder="Ajouter une note de suivi..." class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"></textarea>
                        @error('commentaire') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                        <button type="submit" class="px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-medium rounded-lg transition-colors">Ajouter</button>
                    </form>
                    <div class="mt-4 space-y-3 max-h-64 overflow-y-auto">
                        @forelse($commentaires as $c)
                            <div class="bg-gray-50 dark:bg-gray-700/30 rounded-lg border border-gray-200 dark:border-gray-700 p-3">
                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ $c->user?->name ?? '—' }} · {{ \Illuminate\Support\Carbon::parse($c->created_at)->format('d/m/Y H:i') }}</p>
                                <p class="text-sm text-gray-800 dark:text-gray-200 mt-1">{{ $c->valeur_apres['commentaire'] ?? '' }}</p>
                            </div>
                        @empty
                            <p class="text-xs text-gray-500 dark:text-gray-400">Aucun commentaire.</p>
                        @endforelse
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
                    <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-4">Documents</h3>
                    <form wire:submit="ajouterDocument" class="flex flex-col sm:flex-row gap-3 items-start mb-4">
                        <input type="file" wire:model="fichier" class="flex-1 text-sm text-gray-600 dark:text-gray-300 file:mr-3 file:px-3 file:py-2 file:border-0 file:rounded-lg file:bg-indigo-50 file:dark:bg-indigo-900/30 file:text-indigo-700 file:dark:text-indigo-300 file:text-sm file:font-medium">
                        @error('fichier') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                        <button type="submit" class="px-3 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition-colors">Téléverser</button>
                    </form>
                    <div class="space-y-2">
                        @forelse($conge->documents as $doc)
                            <div class="flex items-center justify-between bg-gray-50 dark:bg-gray-700/30 rounded-lg border border-gray-200 dark:border-gray-700 p-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <svg class="w-6 h-6 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                    <div class="min-w-0">
                                        <p class="text-sm font-medium text-gray-800 dark:text-gray-200 break-all">{{ $doc->nom_fichier }}</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">par {{ $doc->uploadedBy?->name ?? '—' }} · {{ number_format($doc->taille_octets / 1024, 1) }} Ko</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3 flex-shrink-0">
                                    <button wire:click="telechargerDocument({{ $doc->id }})" class="text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 text-xs font-medium">Télécharger</button>
                                    <button wire:click="supprimerDocument({{ $doc->id }})" wire:confirm="Supprimer ce document ?" class="text-red-500 hover:text-red-700 text-xs font-medium">Supprimer</button>
                                </div>
                            </div>
                        @empty
                            <p class="text-xs text-gray-500 dark:text-gray-400">Aucun document joint.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
                    <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-4">Historique / Audit</h3>
                    <ol class="relative border-l border-gray-200 dark:border-gray-700 ml-3 space-y-6">
                        @forelse($conge->auditTrails->sortBy('created_at') as $entree)
                            <li class="ml-6">
                                <span class="absolute -left-[9px] w-4 h-4 rounded-full border-2 border-white dark:border-gray-800 mt-0.5 {{ match ($entree->action) {
                                    'CREATE' => 'bg-green-500',
                                    'APPROUVE' => 'bg-green-600',
                                    'REFUSE' => 'bg-red-500',
                                    'UPDATE' => 'bg-indigo-500',
                                    'COMMENT' => 'bg-blue-500',
                                    'DOCUMENT_AJOUT' => 'bg-cyan-500',
                                    'DOCUMENT_SUPPRESSION' => 'bg-orange-500',
                                    'DELETE' => 'bg-gray-500',
                                    default => 'bg-gray-400',
                                } }}"></span>
                                <div class="flex items-center justify-between flex-wrap gap-2">
                                    <p class="text-sm font-medium text-gray-800 dark:text-gray-200">{{ $entree->action }}</p>
                                    <span class="text-xs text-gray-400 dark:text-gray-500">{{ \Illuminate\Support\Carbon::parse($entree->created_at)->format('d/m/Y H:i') }}</span>
                                </div>
                                @if($entree->action === 'COMMENT')
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">« {{ $entree->valeur_apres['commentaire'] ?? '' }} »</p>
                                @endif
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">par {{ $entree->user?->name ?? '—' }}</p>
                            </li>
                        @empty
                            <p class="text-sm text-gray-500 dark:text-gray-400">Aucune trace d'audit.</p>
                        @endforelse
                    </ol>
                </div>
            </div>
        </div>
    </div>
</div>
