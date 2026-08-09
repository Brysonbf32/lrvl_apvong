<div>
    <div class="space-y-6">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div class="flex items-center gap-4">
                <span class="flex items-center justify-center w-12 h-12 rounded-xl text-2xl bg-green-100 dark:bg-green-900/30">
                    <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
                <div>
                    <div class="flex items-center gap-2 flex-wrap">
                        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $activite->nom }}</h1>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ match($activite->statut) {
                            'ACTIVE' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
                            'TERMINE' => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
                            'INACTIVE' => 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200',
                            default => 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200',
                        } }}">{{ $activite->statutLabel() }}</span>
                    </div>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Type AGR : <span class="font-medium text-gray-700 dark:text-gray-300">{{ ucfirst($activite->type_agr) }}</span></p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('tresorerie.agr') }}" class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-sm font-medium text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Retour
                </a>
                <button @click="window.print()" title="Imprimer la fiche" class="inline-flex items-center px-3 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-sm font-medium text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    Imprimer
                </button>
                <a href="{{ route('tresorerie.agr.fiche', $activite->id) }}" target="_blank" title="Fiche PDF traçable" class="inline-flex items-center px-3 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-sm font-medium text-red-700 dark:text-red-300 rounded-lg hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2zm5-11l-4 4m0-4l4 4"/></svg>
                    Fiche PDF
                </a>
            </div>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Total ventes</p>
                <p class="text-2xl font-bold font-mono text-gray-900 dark:text-white mt-2">{{ number_format($stats['ventes'], 2) }}</p>
                <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">USD encaissés</p>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Nombre de ventes</p>
                <p class="text-2xl font-bold font-mono text-green-600 dark:text-green-400 mt-2">{{ number_format($stats['nbVentes']) }}</p>
                <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">transaction(s) validée(s)</p>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Panier moyen</p>
                <p class="text-2xl font-bold font-mono text-amber-600 dark:text-amber-400 mt-2">{{ number_format($stats['moyenne'], 2) }}</p>
                <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">USD / vente</p>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Mouvements trésorerie</p>
                <p class="text-2xl font-bold font-mono text-indigo-600 dark:text-indigo-400 mt-2">{{ number_format($stats['nbMouvements']) }}</p>
                <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">encaissements liés</p>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
            <nav class="flex border-b border-gray-200 dark:border-gray-700 overflow-x-auto">
                @php
                    $tabs = [
                        'resume' => ['label' => 'Détail & Chronologie', 'icon' => 'M4 6h16M4 12h16M4 18h16'],
                        'transactions' => ['label' => 'Ventes', 'icon' => 'M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
                        'audit' => ['label' => 'Historique / Audit', 'icon' => 'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z'],
                        'documents' => ['label' => 'Documents', 'icon' => 'M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z'],
                        'commentaires' => ['label' => 'Commentaires', 'icon' => 'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z'],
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
                                <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-4">Chronologie de l'activité</h3>
                                <ol class="relative border-l border-gray-200 dark:border-gray-700 ml-3 space-y-6">
                                    @forelse($chronologie as $etape)
                                        <li class="ml-6">
                                            <span @class([
                                                'absolute -left-[9px] w-4 h-4 rounded-full border-2 border-white dark:border-gray-800 mt-0.5 flex items-center justify-center',
                                                'bg-green-500' => $etape['type'] === 'vente',
                                                'bg-indigo-500' => $etape['type'] === 'creation',
                                                'bg-purple-500' => $etape['type'] === 'statut',
                                            ])>
                                                @if($etape['type'] === 'vente')
                                                    <svg class="w-2.5 h-2.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                                @endif
                                            </span>
                                            <div class="flex items-center justify-between flex-wrap gap-2">
                                                <p class="text-sm font-medium text-gray-800 dark:text-gray-200">
                                                    {{ $etape['label'] }}
                                                    @if($etape['montant'] !== null)
                                                        <span class="font-mono text-indigo-600 dark:text-indigo-400">— {{ number_format($etape['montant'], 2) }}</span>
                                                    @endif
                                                </p>
                                                <span class="text-xs text-gray-400 dark:text-gray-500">{{ $etape['date'] ? \Illuminate\Support\Carbon::parse($etape['date'])->format('d/m/Y') : '—' }}</span>
                                            </div>
                                            @if($etape['detail'])
                                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ $etape['detail'] }}</p>
                                            @endif
                                            @if($etape['user'])
                                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">par {{ $etape['user']->prenom ?? '' }} {{ $etape['user']->nom ?? $etape['user']->name ?? '—' }}</p>
                                            @endif
                                            @if($etape['mouvement'] ?? null)
                                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1 font-mono">Mouvement : {{ $etape['mouvement']->reference_number ?? $etape['mouvement']->reference ?? ('MVT-' . $etape['mouvement']->id) }}</p>
                                            @endif
                                        </li>
                                    @empty
                                        <li class="ml-6 text-sm text-gray-400 dark:text-gray-500">Aucun événement enregistré.</li>
                                    @endforelse
                                </ol>
                            </div>

                            @if($activite->mouvements->isNotEmpty())
                                <div class="bg-gray-50 dark:bg-gray-700/30 rounded-xl border border-gray-200 dark:border-gray-700 p-5">
                                    <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">Mouvements de trésorerie liés</h3>
                                    <div class="overflow-x-auto">
                                        <table class="w-full text-sm">
                                            <thead>
                                                <tr class="bg-gray-200/60 dark:bg-gray-800">
                                                    <th class="px-3 py-2 text-left font-semibold text-gray-600 dark:text-gray-300">Référence</th>
                                                    <th class="px-3 py-2 text-left font-semibold text-gray-600 dark:text-gray-300">Date</th>
                                                    <th class="px-3 py-2 text-left font-semibold text-gray-600 dark:text-gray-300">Compte</th>
                                                    <th class="px-3 py-2 text-right font-semibold text-gray-600 dark:text-gray-300">Montant</th>
                                                    <th class="px-3 py-2 text-left font-semibold text-gray-600 dark:text-gray-300">Statut</th>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                                @foreach($activite->mouvements as $mvt)
                                                    <tr>
                                                        <td class="px-3 py-2 font-mono text-indigo-600 dark:text-indigo-400">{{ $mvt->reference_number ?? $mvt->reference ?? ('MVT-' . $mvt->id) }}</td>
                                                        <td class="px-3 py-2 text-gray-500 dark:text-gray-400">{{ $mvt->date_mouvement?->format('d/m/Y') }}</td>
                                                        <td class="px-3 py-2 text-gray-600 dark:text-gray-400">{{ $mvt->financialAccount?->displayName() ?? '—' }}</td>
                                                        <td class="px-3 py-2 text-right font-mono text-gray-900 dark:text-gray-100">{{ number_format($mvt->montant, 2) }}</td>
                                                        <td class="px-3 py-2 text-gray-500 dark:text-gray-400">{{ $mvt->statutLabel() }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div class="bg-gray-50 dark:bg-gray-700/30 rounded-xl border border-gray-200 dark:border-gray-700 p-5">
                            <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-4">Informations de l'activité</h3>
                            <dl class="space-y-4">
                                <div>
                                    <dt class="text-xs font-medium text-gray-400 dark:text-gray-500">Type AGR</dt>
                                    <dd class="text-sm font-medium text-gray-900 dark:text-gray-100 mt-1">{{ ucfirst($activite->type_agr) }}</dd>
                                </div>
                                <div>
                                    <dt class="text-xs font-medium text-gray-400 dark:text-gray-500">Responsable</dt>
                                    <dd class="text-sm font-medium text-gray-900 dark:text-gray-100 mt-1">{{ $activite->responsable ? ($activite->responsable->prenom ?? '') . ' ' . ($activite->responsable->nom ?? '') : '—' }}</dd>
                                </div>
                                <div>
                                    <dt class="text-xs font-medium text-gray-400 dark:text-gray-500">Statut</dt>
                                    <dd class="text-sm font-medium text-gray-900 dark:text-gray-100 mt-1">{{ $activite->statutLabel() }}</dd>
                                </div>
                                <div>
                                    <dt class="text-xs font-medium text-gray-400 dark:text-gray-500">Entité</dt>
                                    <dd class="text-sm font-medium text-gray-900 dark:text-gray-100 mt-1">{{ $activite->entite?->nom ?? '—' }}</dd>
                                </div>
                                @if($activite->description)
                                <div>
                                    <dt class="text-xs font-medium text-gray-400 dark:text-gray-500">Description</dt>
                                    <dd class="text-sm font-medium text-gray-900 dark:text-gray-100 mt-1">{{ $activite->description }}</dd>
                                </div>
                                @endif
                                <div>
                                    <dt class="text-xs font-medium text-gray-400 dark:text-gray-500">Créé le</dt>
                                    <dd class="text-sm font-medium text-gray-900 dark:text-gray-100 mt-1">{{ $activite->created_at ? \Illuminate\Support\Carbon::parse($activite->created_at)->format('d/m/Y H:i') : '—' }}</dd>
                                </div>
                            </dl>
                        </div>
                    </div>
                @elseif ($onglet === 'transactions')
                    <div>
                        <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-4">Ventes enregistrées</h3>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="bg-gray-50 dark:bg-gray-700/50">
                                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Date</th>
                                        <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Montant</th>
                                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Tiers</th>
                                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Mode</th>
                                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Mouvement</th>
                                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Statut</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                    @forelse($activite->transactions as $tx)
                                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                                            <td class="px-4 py-3 text-gray-500 dark:text-gray-400">{{ $tx->date_transaction?->format('d/m/Y') ?? '—' }}</td>
                                            <td class="px-4 py-3 text-right font-mono text-gray-900 dark:text-gray-100">{{ number_format($tx->montant, 2) }}</td>
                                            <td class="px-4 py-3 text-gray-600 dark:text-gray-400">{{ $tx->tiers ?? '—' }}</td>
                                            <td class="px-4 py-3">
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                                    {{ ucfirst($tx->mode_paiement) }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-3 font-mono text-indigo-600 dark:text-indigo-400">{{ $tx->mouvement ? ($tx->mouvement->reference_number ?? $tx->mouvement->reference ?? ('MVT-' . $tx->mouvement->id)) : '—' }}</td>
                                            <td class="px-4 py-3">
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $tx->statut === 'valide' ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200' }}">
                                                    {{ ucfirst($tx->statut) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="px-4 py-12 text-center">
                                                <p class="text-gray-500 dark:text-gray-400 font-medium">Aucune vente enregistrée</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                @elseif ($onglet === 'audit')
                    <div>
                        <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-4">Traçabilité complète de l'activité</h3>
                        <ol class="relative border-l border-gray-200 dark:border-gray-700 ml-3 space-y-6">
                            @forelse($audit as $entree)
                                <li class="ml-6">
                                    <span @class([
                                        'absolute -left-[7px] w-3.5 h-3.5 rounded-full border-2 border-white dark:border-gray-800 mt-1',
                                        'bg-green-500' => $entree->action === 'CREATE',
                                        'bg-blue-500' => $entree->action === 'UPDATE',
                                        'bg-red-500' => in_array($entree->action, ['DELETE', 'DOCUMENT_SUPPRESSION']),
                                        'bg-amber-500' => $entree->action === 'COMMENT',
                                        'bg-purple-500' => !in_array($entree->action, ['CREATE', 'UPDATE', 'DELETE', 'COMMENT', 'DOCUMENT_SUPPRESSION']),
                                    ])></span>
                                    <div class="flex items-center justify-between flex-wrap gap-2">
                                        <p class="text-sm font-medium text-gray-800 dark:text-gray-200">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold uppercase {{ match($entree->action) {
                                                'CREATE' => 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400',
                                                'UPDATE' => 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400',
                                                'DELETE' => 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400',
                                                'COMMENT' => 'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400',
                                                'VENTE_AGR' => 'bg-purple-100 text-purple-700 dark:bg-purple-900/30 dark:text-purple-400',
                                                default => 'bg-purple-100 text-purple-700 dark:bg-purple-900/30 dark:text-purple-400',
                                            } }}">{{ $entree->action }}</span>
                                            @if($entree->action === 'UPDATE' && ($entree->valeur_apres['statut'] ?? null))
                                                → <span class="text-indigo-600 dark:text-indigo-400">{{ $entree->valeur_apres['statut'] }}</span>
                                            @endif
                                            @if($entree->action === 'COMMENT')
                                                <span class="italic text-gray-600 dark:text-gray-300">« {{ $entree->valeur_apres['commentaire'] ?? '' }} »</span>
                                            @endif
                                            @if($entree->action === 'VENTE_AGR')
                                                <span class="font-mono text-purple-600 dark:text-purple-400">— {{ number_format((float) ($entree->valeur_apres['montant'] ?? 0), 2) }} USD</span>
                                            @endif
                                        </p>
                                        <span class="text-xs text-gray-400 dark:text-gray-500">{{ $entree->created_at ? \Illuminate\Support\Carbon::parse($entree->created_at)->format('d/m/Y H:i:s') : '—' }}</span>
                                    </div>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">par {{ $entree->user?->name ?? ($entree->user ? (($entree->user->prenom ?? '') . ' ' . ($entree->user->nom ?? '')) : '—') }} · IP {{ $entree->adresse_ip ?? '—' }}</p>
                                </li>
                            @empty
                                <li class="ml-6 text-sm text-gray-400 dark:text-gray-500">Aucune trace d'audit enregistrée.</li>
                            @endforelse
                        </ol>
                    </div>
                @elseif ($onglet === 'documents')
                    <div>
                        <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-4">Documents de l'activité</h3>
                        <form wire:submit="ajouterDocument" class="mb-6 p-4 bg-gray-50 dark:bg-gray-700/30 rounded-xl border border-dashed border-gray-300 dark:border-gray-600">
                            <div class="flex flex-col sm:flex-row gap-3 items-start sm:items-end">
                                <div class="flex-1">
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Ajouter un document</label>
                                    <input type="file" wire:model="fichier" accept=".pdf,.doc,.docx,.xls,.xlsx,.csv,.png,.jpg,.jpeg,.zip" class="w-full text-sm text-gray-700 dark:text-gray-300 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 dark:file:bg-indigo-900/30 dark:file:text-indigo-300 dark:hover:file:bg-indigo-900/50 cursor-pointer">
                                    @error('fichier') <p class="text-xs text-red-600 dark:text-red-400 mt-1">{{ $message }}</p> @enderror
                                </div>
                                <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition-colors">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                                    Téléverser
                                </button>
                            </div>
                            <div wire:loading wire:target="fichier" class="text-xs text-indigo-600 dark:text-indigo-400 mt-2">Téléversement en cours…</div>
                        </form>

                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="bg-gray-50 dark:bg-gray-700/50">
                                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Nom du fichier</th>
                                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Type</th>
                                        <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Taille</th>
                                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Ajouté par</th>
                                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Date</th>
                                        <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                    @forelse($documents as $doc)
                                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                                            <td class="px-4 py-3 text-gray-900 dark:text-gray-100 font-medium">{{ $doc->nom_fichier }}</td>
                                            <td class="px-4 py-3 text-gray-500 dark:text-gray-400">{{ $doc->type_mime }}</td>
                                            <td class="px-4 py-3 text-right font-mono text-gray-500 dark:text-gray-400">{{ number_format($doc->taille_octets / 1024, 1) }} Ko</td>
                                            <td class="px-4 py-3 text-gray-600 dark:text-gray-400">{{ $doc->uploadedBy ? (($doc->uploadedBy->prenom ?? '') . ' ' . ($doc->uploadedBy->nom ?? $doc->uploadedBy->name ?? '')) : '—' }}</td>
                                            <td class="px-4 py-3 text-gray-500 dark:text-gray-400 whitespace-nowrap">{{ $doc->created_at ? \Illuminate\Support\Carbon::parse($doc->created_at)->format('d/m/Y H:i') : '—' }}</td>
                                            <td class="px-4 py-3 text-right">
                                                <div class="flex items-center justify-end space-x-1">
                                                    <button wire:click="telechargerDocument({{ $doc->id }})" class="px-2.5 py-1.5 text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-200">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4 4m0 0L8 8m4 4V4"/></svg>
                                                    </button>
                                                    <button wire:click="supprimerDocument({{ $doc->id }})" wire:confirm="Supprimer ce document ?" class="px-2.5 py-1.5 text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-200">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="px-4 py-12 text-center">
                                                <p class="text-gray-500 dark:text-gray-400 font-medium">Aucun document attaché</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                @elseif ($onglet === 'commentaires')
                    <div class="max-w-2xl">
                        <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-4">Commentaires de suivi</h3>
                        <form wire:submit="ajouterCommentaire" class="mb-6 flex flex-col sm:flex-row gap-3">
                            <input type="text" wire:model="commentaire" placeholder="Ajouter un commentaire de suivi…" class="flex-1 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition-colors">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                                Commenter
                            </button>
                        </form>
                        @error('commentaire') <p class="text-xs text-red-600 dark:text-red-400 mb-3 -mt-3">{{ $message }}</p> @enderror
                        <div class="space-y-4">
                            @forelse($commentaires as $commentaire)
                                <div class="bg-gray-50 dark:bg-gray-700/30 rounded-xl border border-gray-200 dark:border-gray-700 p-4">
                                    <div class="flex items-center justify-between mb-1">
                                        <p class="text-xs font-semibold text-gray-600 dark:text-gray-300">{{ $commentaire->user?->name ?? ($commentaire->user ? (($commentaire->user->prenom ?? '') . ' ' . ($commentaire->user->nom ?? '')) : '—') }}</p>
                                        <span class="text-xs text-gray-400 dark:text-gray-500">{{ $commentaire->created_at ? \Illuminate\Support\Carbon::parse($commentaire->created_at)->format('d/m/Y H:i') : '—' }}</span>
                                    </div>
                                    <p class="text-sm text-gray-800 dark:text-gray-200">{{ $commentaire->valeur_apres['commentaire'] ?? '' }}</p>
                                </div>
                            @empty
                                <p class="text-sm text-gray-400 dark:text-gray-500 text-center py-8">Aucun commentaire pour le moment.</p>
                            @endforelse
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
