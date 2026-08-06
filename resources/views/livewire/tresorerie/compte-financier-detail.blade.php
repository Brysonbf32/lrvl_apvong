<div>
    <div class="space-y-6">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div class="flex items-center gap-4">
                <span class="flex items-center justify-center w-12 h-12 rounded-xl text-2xl {{ $compte->estBanque() ? 'bg-blue-100 dark:bg-blue-900/30' : 'bg-emerald-100 dark:bg-emerald-900/30' }}">
                    {{ $compte->estBanque() ? '🏦' : '💵' }}
                </span>
                <div>
                    <div class="flex items-center gap-2 flex-wrap">
                        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $compte->nom }}</h1>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $compte->typeBadgeColor() }}">{{ $compte->typeLabel() }}</span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $compte->statut === 'ACTIVE' ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200' }}">{{ ucfirst($compte->statut) }}</span>
                    </div>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1 font-mono">{{ $compte->code }}{{ $compte->numero_compte ? ' · ' . $compte->numero_compte : '' }}</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('tresorerie.comptes') }}" class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-sm font-medium text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Retour
                </a>
                <a href="{{ route('tresorerie.comptes.releve', $compte->id) }}" target="_blank" title="Relevé de compte PDF" class="inline-flex items-center px-3 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-sm font-medium text-red-700 dark:text-red-300 rounded-lg hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2zm5-11l-4 4m0-4l4 4"/></svg>
                    Relevé PDF
                </a>
                <button wire:click="$dispatch('openEditCompteFinancier', { id: {{ $compte->id }} })" class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Éditer
                </button>
            </div>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Solde actuel</p>
                <p class="text-2xl font-bold font-mono text-gray-900 dark:text-white mt-2">{{ number_format($compte->solde_actuel, 2) }}</p>
                <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">{{ $compte->devise?->code ?? 'USD' }}</p>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Solde disponible</p>
                <p class="text-2xl font-bold font-mono text-green-600 dark:text-green-400 mt-2">{{ number_format($compte->soldeDisponible(), 2) }}</p>
                <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">minimum : {{ number_format($compte->solde_minimum, 2) }}</p>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Total encaissé</p>
                <p class="text-2xl font-bold font-mono text-green-600 dark:text-green-400 mt-2">+ {{ number_format($encaissements, 2) }}</p>
                <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">{{ $compte->mouvements()->valides()->encaissements()->count() }} opération(s)</p>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Total décaissé</p>
                <p class="text-2xl font-bold font-mono text-red-600 dark:text-red-400 mt-2">- {{ number_format($decaissements, 2) }}</p>
                <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">{{ $compte->mouvements()->valides()->decaissements()->count() }} opération(s)</p>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
            <nav class="flex border-b border-gray-200 dark:border-gray-700 overflow-x-auto">
                @php
                    $tabs = [
                        'resume' => ['label' => 'Résumé', 'icon' => 'M4 6h16M4 12h16M4 18h16'],
                        'historique' => ['label' => 'Historique', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
                        'flux' => ['label' => 'Flux', 'icon' => 'M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4'],
                        'performances' => ['label' => 'Performances', 'icon' => 'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6'],
                        'audit' => ['label' => 'Audit', 'icon' => 'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z'],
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
                                <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-4">Informations du compte</h3>
                                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <dt class="text-xs font-medium text-gray-400 dark:text-gray-500">Code</dt>
                                        <dd class="text-sm font-medium text-gray-900 dark:text-gray-100 font-mono mt-1">{{ $compte->code }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-xs font-medium text-gray-400 dark:text-gray-500">Responsable</dt>
                                        <dd class="text-sm font-medium text-gray-900 dark:text-gray-100 mt-1">{{ $compte->responsable?->nom ? $compte->responsable->nom . ' ' . $compte->responsable->prenom : '—' }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-xs font-medium text-gray-400 dark:text-gray-500">Devise</dt>
                                        <dd class="text-sm font-medium text-gray-900 dark:text-gray-100 mt-1">{{ $compte->devise?->code ?? '—' }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-xs font-medium text-gray-400 dark:text-gray-500">Projet / Financement</dt>
                                        <dd class="text-sm font-medium text-gray-900 dark:text-gray-100 mt-1">{{ $compte->projet?->intitule ?? '—' }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-xs font-medium text-gray-400 dark:text-gray-500">Ouverture</dt>
                                        <dd class="text-sm font-medium text-gray-900 dark:text-gray-100 mt-1">{{ $compte->date_ouverture?->format('d/m/Y') ?? '—' }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-xs font-medium text-gray-400 dark:text-gray-500">Solde d'ouverture</dt>
                                        <dd class="text-sm font-medium text-gray-900 dark:text-gray-100 mt-1 font-mono">{{ number_format($compte->solde_ouverture, 2) }}</dd>
                                    </div>
                                    @if ($compte->estBanque())
                                    <div>
                                        <dt class="text-xs font-medium text-gray-400 dark:text-gray-500">Banque</dt>
                                        <dd class="text-sm font-medium text-gray-900 dark:text-gray-100 mt-1">{{ $compte->nom_banque ?? '—' }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-xs font-medium text-gray-400 dark:text-gray-500">IBAN / SWIFT</dt>
                                        <dd class="text-sm font-medium text-gray-900 dark:text-gray-100 mt-1 font-mono">{{ $compte->iban ?: ($compte->swift ?: '—') }}</dd>
                                    </div>
                                    @endif
                                </dl>
                            </div>

                            <div class="bg-gray-50 dark:bg-gray-700/30 rounded-xl border border-gray-200 dark:border-gray-700 p-5">
                                <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-4">Derniers transferts</h3>
                                @forelse($transferts as $transfert)
                                    <div class="flex items-center justify-between py-2 border-b border-gray-200 dark:border-gray-700 last:border-0">
                                        <div class="min-w-0">
                                            <p class="text-sm font-medium text-gray-800 dark:text-gray-200">{{ $transfert->sourceLabel() }} → {{ $transfert->destLabel() }}</p>
                                            <p class="text-xs text-gray-400 dark:text-gray-500">{{ $transfert->date_mouvement?->format('d/m/Y') }} · {{ $transfert->typeLabel() }}</p>
                                        </div>
                                        <span class="text-sm font-mono font-medium text-gray-900 dark:text-gray-100">{{ number_format($transfert->montant, 2) }}</span>
                                    </div>
                                @empty
                                    <p class="text-sm text-gray-400 dark:text-gray-500 text-center py-4">Aucun transfert</p>
                                @endforelse
                            </div>
                        </div>

                        <div class="bg-gray-50 dark:bg-gray-700/30 rounded-xl border border-gray-200 dark:border-gray-700 p-5">
                            <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-4">Aujourd'hui</h3>
                            <div class="space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-500 dark:text-gray-400">Encaissements</span>
                                    <span class="text-sm font-mono font-semibold text-green-600 dark:text-green-400">+ {{ number_format($compte->encaissementsJour(), 2) }}</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-500 dark:text-gray-400">Décaissements</span>
                                    <span class="text-sm font-mono font-semibold text-red-600 dark:text-red-400">- {{ number_format($compte->decaissementsJour(), 2) }}</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-500 dark:text-gray-400">Opérations</span>
                                    <span class="text-sm font-semibold text-gray-900 dark:text-gray-100">{{ $compte->nombreOperationsJour() }}</span>
                                </div>
                            </div>
                            <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                                <p class="text-xs font-medium text-gray-400 dark:text-gray-500 mb-2">Dernier mouvement</p>
                                @php $dernier = $compte->dernierMouvement(); @endphp
                                @if ($dernier)
                                    <p class="text-sm text-gray-800 dark:text-gray-200">{{ $dernier->sourceLabel() }}</p>
                                    <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">{{ $dernier->date_mouvement?->format('d/m/Y H:i') }} · <span class="{{ $dernier->estEncaissement() ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }} font-mono">{{ $dernier->estEncaissement() ? '+' : '-' }}{{ number_format($dernier->montant, 2) }}</span></p>
                                @else
                                    <p class="text-sm text-gray-400 dark:text-gray-500">Aucun mouvement</p>
                                @endif
                            </div>
                        </div>
                    </div>
                @elseif ($onglet === 'historique')
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="bg-gray-50 dark:bg-gray-700/50">
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Date</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Référence</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Type</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Motif</th>
                                    <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Montant</th>
                                    <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Solde</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse($mouvements as $mvt)
                                    <tr wire:key="mvt-{{ $mvt->id }}" class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                                        <td class="px-4 py-3 text-gray-500 dark:text-gray-400 whitespace-nowrap">{{ $mvt->date_mouvement?->format('d/m/Y') }}</td>
                                        <td class="px-4 py-3 font-mono text-xs text-gray-500 dark:text-gray-400">{{ $mvt->reference_number ?? $mvt->reference ?? '—' }}</td>
                                        <td class="px-4 py-3">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $mvt->sourceBadgeColor() }}">{{ $mvt->sourceIcon() }} {{ ucfirst($mvt->type_mouvement) }}</span>
                                        </td>
                                        <td class="px-4 py-3 text-gray-700 dark:text-gray-300 max-w-xs truncate">{{ $mvt->motif ?: $mvt->sourceLabel() }}</td>
                                        <td class="px-4 py-3 text-right font-mono font-medium {{ $mvt->estEncaissement() ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }}">{{ $mvt->estEncaissement() ? '+' : '-' }}{{ number_format($mvt->montant, 2) }}</td>
                                        <td class="px-4 py-3 text-right font-mono text-gray-500 dark:text-gray-400">{{ number_format($mvt->solde_apres, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-4 py-12 text-center">
                                            <p class="text-gray-500 dark:text-gray-400 font-medium">Aucun mouvement sur ce compte</p>
                                            <p class="text-gray-400 dark:text-gray-500 text-sm mt-1">Les encaissements et décaissements apparaîtront ici.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">
                        {{ $mouvements->links() }}
                    </div>
                @elseif ($onglet === 'flux')
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <div>
                            <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-4">Flux par provenance</h3>
                            <div class="space-y-4">
                                @forelse($fluxParModule as $flux)
                                    @php
                                        $total = $flux->entrees + $flux->sorties;
                                        $pctEntrees = $total > 0 ? ($flux->entrees / $total) * 100 : 0;
                                        $label = \App\Domain\Tresorerie\Enums\SourceModule::tryFrom($flux->source_module)?->label() ?? $flux->source_module ?? 'Divers';
                                    @endphp
                                    <div>
                                        <div class="flex items-center justify-between text-sm mb-1">
                                            <span class="text-gray-700 dark:text-gray-300">{{ $label }}</span>
                                            <span class="font-mono text-xs text-gray-500 dark:text-gray-400">+ {{ number_format($flux->entrees, 2) }} / - {{ number_format($flux->sorties, 2) }}</span>
                                        </div>
                                        <div class="flex h-2 rounded-full overflow-hidden bg-gray-200 dark:bg-gray-700">
                                            <div class="bg-green-500" style="width: {{ $pctEntrees }}%"></div>
                                            <div class="bg-red-500" style="width: {{ 100 - $pctEntrees }}%"></div>
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-sm text-gray-400 dark:text-gray-500 text-center py-4">Aucun flux enregistré</p>
                                @endforelse
                            </div>
                        </div>
                        <div>
                            <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-4">Flux par mode de paiement</h3>
                            <div class="space-y-4">
                                @forelse($fluxParPaiement as $flux)
                                    @php
                                        $libelle = match(strtoupper($flux->methode)) {
                                            'ESPECES' => 'Espèces',
                                            'CHEQUE' => 'Chèque',
                                            'VIREMENT' => 'Virement',
                                            'CARTE' => 'Carte Bancaire',
                                            'PRELEVEMENT' => 'Prélèvement',
                                            'MOBILE' => 'Mobile Money',
                                            default => $flux->methode,
                                        };
                                    @endphp
                                    <div class="flex items-center justify-between px-4 py-3 rounded-lg border border-gray-200 dark:border-gray-700">
                                        <div>
                                            <p class="text-sm font-medium text-gray-800 dark:text-gray-200">{{ $libelle }}</p>
                                            <p class="text-xs text-gray-400 dark:text-gray-500">{{ $flux->nombre }} opération(s)</p>
                                        </div>
                                        <span class="text-sm font-mono font-medium text-gray-900 dark:text-gray-100">{{ number_format($flux->total, 2) }}</span>
                                    </div>
                                @empty
                                    <p class="text-sm text-gray-400 dark:text-gray-500 text-center py-4">Aucun mode de paiement</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                @elseif ($onglet === 'performances')
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300">Évolution sur 12 mois</h3>
                        </div>
                        <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-4">
                            <div id="performancesChart" class="h-80"></div>
                        </div>
                        <div class="mt-6 overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="bg-gray-50 dark:bg-gray-700/50">
                                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Mois</th>
                                        <th class="px-4 py-3 text-right font-semibold text-green-600 dark:text-green-400">Encaissements</th>
                                        <th class="px-4 py-3 text-right font-semibold text-red-600 dark:text-red-400">Décaissements</th>
                                        <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Solde cumulé</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                    @foreach($performances as $perf)
                                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                                            <td class="px-4 py-2.5 text-gray-700 dark:text-gray-300">{{ $perf['mois'] }}</td>
                                            <td class="px-4 py-2.5 text-right font-mono text-green-600 dark:text-green-400">+ {{ number_format($perf['entrees'], 2) }}</td>
                                            <td class="px-4 py-2.5 text-right font-mono text-red-600 dark:text-red-400">- {{ number_format($perf['sorties'], 2) }}</td>
                                            <td class="px-4 py-2.5 text-right font-mono font-medium text-gray-900 dark:text-gray-100">{{ number_format($perf['solde'], 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @elseif ($onglet === 'audit')
                    <div>
                        <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-4">Traçabilité du compte et de ses mouvements</h3>
                        <ol class="relative border-l border-gray-200 dark:border-gray-700 ml-3 space-y-6">
                            @forelse($audit as $entree)
                                <li class="ml-6">
                                    <span @class([
                                        'absolute -left-[7px] w-3.5 h-3.5 rounded-full border-2 border-white dark:border-gray-800 mt-1',
                                        'bg-green-500' => $entree->action === 'CREATE',
                                        'bg-blue-500' => $entree->action === 'UPDATE',
                                        'bg-red-500' => $entree->action === 'DELETE',
                                        'bg-purple-500' => !in_array($entree->action, ['CREATE', 'UPDATE', 'DELETE']),
                                    ])></span>
                                    <div class="flex items-center justify-between flex-wrap gap-2">
                                        <p class="text-sm font-medium text-gray-800 dark:text-gray-200">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold uppercase {{ match($entree->action) { 'CREATE' => 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400', 'UPDATE' => 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400', 'DELETE' => 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400', default => 'bg-purple-100 text-purple-700 dark:bg-purple-900/30 dark:text-purple-400' } }}">{{ $entree->action }}</span>
                                            {{ $entree->table_cible }}
                                        </p>
                                        <span class="text-xs text-gray-400 dark:text-gray-500">{{ $entree->created_at?->format('d/m/Y H:i:s') }}</span>
                                    </div>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Enregistrement #{{ $entree->enregistrement_id }} · par {{ $entree->user?->name ?? '—' }} · IP {{ $entree->adresse_ip ?? '—' }}</p>
                                </li>
                            @empty
                                <li class="ml-6 text-sm text-gray-400 dark:text-gray-500">Aucune trace d'audit enregistrée.</li>
                            @endforelse
                        </ol>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @livewire('tresorerie.financial-account-form')
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js" defer></script>
<script>
function initCompteChart() {
    if (typeof Chart === 'undefined') return setTimeout(initCompteChart, 400);
    const el = document.getElementById('performancesChart');
    if (!el) return;
    const canvas = el.querySelector('canvas');
    if (canvas) canvas.remove();

    const isDark = document.documentElement.classList.contains('dark');
    const textColor = isDark ? '#e5e7eb' : '#374151';
    const gridColor = isDark ? '#374151' : '#e5e7eb';

    const data = @json($performances);

    new Chart(el, {
        type: 'bar',
        data: {
            labels: data.map(d => d.mois),
            datasets: [{
                label: 'Encaissements',
                data: data.map(d => d.entrees),
                backgroundColor: 'rgba(16,185,129,0.7)',
                borderColor: '#10b981',
                borderWidth: 1
            }, {
                label: 'Décaissements',
                data: data.map(d => d.sorties),
                backgroundColor: 'rgba(239,68,68,0.7)',
                borderColor: '#ef4444',
                borderWidth: 1
            }, {
                label: 'Solde cumulé',
                data: data.map(d => d.solde),
                type: 'line',
                borderColor: '#6366f1',
                backgroundColor: 'rgba(99,102,241,0.1)',
                tension: 0.4,
                fill: true,
                yAxisID: 'y1'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { labels: { color: textColor } } },
            scales: {
                x: { ticks: { color: textColor }, grid: { color: gridColor } },
                y: { ticks: { color: textColor, callback: v => (v/1000).toFixed(0)+'k' }, grid: { color: gridColor } },
                y1: { position: 'right', ticks: { color: textColor, callback: v => (v/1000).toFixed(0)+'k' }, grid: { drawOnChartArea: false } }
            }
        }
    });
}
document.addEventListener('livewire:navigated', initCompteChart);
document.addEventListener('DOMContentLoaded', initCompteChart);
</script>
@endpush
