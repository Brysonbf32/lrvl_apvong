{{--
    Layout de document ERP standard.

    Fournit :
    - en-tête uniforme : logo + nom + coordonnées (adresse, téléphone, email, site web)
    - zone titre : type de document + référence + statut
    - contenu injecté via $slot
    - pied de page uniforme : date d'impression, générateur, pagination

    Usage :
    <x-document.layout :type="'Reçu d'encaissement'" :reference="$mouvement->reference" :statut="$mouvement->statut">
        ... contenu ...
    </x-document.layout>
--}}
@props([
    'type' => 'Document',
    'reference' => null,
    'statut' => null,
    'organisation' => [],
    'generateur' => null,
    'date_impression' => null,
    'soustitre' => null,
])
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>{{ $type }}@if($reference) — {{ $reference }}@endif</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 11px;
            color: #1f2937;
            line-height: 1.45;
        }
        .page { position: relative; }

        /* ===== En-tête ===== */
        .document-header {
            border-bottom: 3px solid #4f46e5;
            padding-bottom: 12px;
            margin-bottom: 18px;
            display: table;
            width: 100%;
        }
        .org-block { display: table-cell; vertical-align: middle; }
        .org-logo { display: table-cell; vertical-align: middle; width: 84px; text-align: left; }
        .org-logo img { max-width: 80px; max-height: 60px; }
        .org-name { font-size: 16px; font-weight: 700; color: #4f46e5; text-transform: uppercase; letter-spacing: 0.5px; }
        .org-line { font-size: 10px; color: #6b7280; }
        .doc-type { display: table-cell; vertical-align: middle; text-align: right; width: 45%; }
        .doc-type h1 { font-size: 15px; color: #111827; font-weight: 700; }
        .doc-type .ref { font-size: 11px; font-weight: 600; color: #4f46e5; }

        /* ===== Statut ===== */
        .status-badge {
            display: inline-block;
            padding: 2px 10px;
            border-radius: 10px;
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .status-ACTIVE, .status-VALIDE, .status-ACTIF, .status-PAYE, .status-COMPTABILISE { background: #dcfce7; color: #166534; }
        .status-BROUILLON, .status-EN_ATTENTE, .status-ATTENDUE, .status-PREVU, .status-prevu { background: #fef9c3; color: #854d0e; }
        .status-ANNULE, .status-SUSPENDU, .status-REJETE { background: #fee2e2; color: #991b1b; }
        .status-INACTIVE, .status-TERMINE { background: #f3f4f6; color: #374151; }

        /* ===== Méta info ===== */
        .meta-table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        .meta-table td { padding: 3px 6px; font-size: 10px; }
        .meta-label { color: #6b7280; width: 22%; }

        /* ===== Contenu ===== */
        .document-body { margin-bottom: 24px; }

        /* ===== Tableaux de lignes ===== */
        table.data { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        table.data th {
            background: #eef2ff;
            color: #3730a3;
            font-weight: 700;
            font-size: 10px;
            text-align: left;
            padding: 7px 8px;
            border: 1px solid #c7d2fe;
        }
        table.data td { padding: 6px 8px; border: 1px solid #e5e7eb; font-size: 10.5px; vertical-align: top; }
        table.data tr:nth-child(even) td { background: #fafafa; }
        .num { text-align: right; font-variant-numeric: tabular-nums; }
        .total-row td { font-weight: 700; background: #eef2ff !important; }

        /* ===== Totaux ===== */
        .totals { width: 100%; margin-bottom: 18px; }
        .totals table { width: 45%; margin-left: auto; border-collapse: collapse; }
        .totals td { padding: 4px 8px; border: 1px solid #e5e7eb; font-size: 10.5px; }
        .totals .label { background: #f9fafb; color: #374151; }
        .totals .grand { font-size: 13px; font-weight: 700; background: #4f46e5; color: #fff; }

        /* ===== Signatures ===== */
        .signatures { width: 100%; margin-top: 34px; }
        .signatures .sig-col { display: inline-block; width: 45%; vertical-align: top; }
        .signatures .sig-space { margin-top: 46px; border-top: 1px solid #9ca3af; padding-top: 4px; font-size: 10px; color: #374151; }

        /* ===== Pied de page ===== */
        .document-footer {
            margin-top: 26px;
            padding-top: 8px;
            border-top: 2px solid #4f46e5;
            font-size: 9px;
            color: #6b7280;
            display: table;
            width: 100%;
        }
        .document-footer .left, .document-footer .right { display: table-cell; }
        .document-footer .right { text-align: right; }

        .page-number {
            position: fixed;
            bottom: -8px;
            right: 0;
            font-size: 9px;
            color: #6b7280;
        }
        @page { margin: 20px 22px 26px 22px; }
    </style>
</head>
<body>
<div class="page">

    <!-- ===== EN-TÊTE ===== -->
    <div class="document-header">
        <div class="org-logo">
            @if($organisation['logo'] ?? null)
                <img src="{{ $organisation['logo'] }}" alt="Logo">
            @endif
        </div>
        <div class="org-block">
            <div class="org-name">{{ $organisation['nom'] ?? config('app.name') }}</div>
            @if(!empty($organisation['adresse']))
                <div class="org-line">{{ $organisation['adresse'] }}</div>
            @endif
            <div class="org-line">
                @if(!empty($organisation['telephone'])) Tél : {{ $organisation['telephone'] }} @endif
                @if(!empty($organisation['email'])) | {{ $organisation['email'] }} @endif
                @if(!empty($organisation['site_web'])) | {{ $organisation['site_web'] }} @endif
            </div>
            @if(!empty($organisation['registre']))
                <div class="org-line">RCCM : {{ $organisation['registre'] }}</div>
            @endif
        </div>
        <div class="doc-type">
            <h1>{{ $type }}</h1>
            @if($reference)
                <div class="ref">N° {{ $reference }}</div>
            @endif
            @if($statut)
                <div style="margin-top:4px;">
                    <span class="status-badge status-{{ \Illuminate\Support\Str::upper((string) $statut) }}">{{ $statut }}</span>
                </div>
            @endif
            @if($soustitre)
                <div style="font-size:10px;color:#6b7280;margin-top:3px;">{{ $soustitre }}</div>
            @endif
        </div>
    </div>

    <!-- ===== CORPS ===== -->
    <div class="document-body">
        {{ $slot }}
    </div>

    <!-- ===== PIED DE PAGE ===== -->
    <div class="document-footer">
        <div class="left">
            Document généré par l'ERP le {{ \Illuminate\Support\Carbon::parse($date_impression ?? now())->format('d/m/Y à H:i') }}
            @if($generateur)
                par {{ $generateur->prenom ?? '' }} {{ $generateur->nom ?? '' }}
            @endif
        </div>
        <div class="right">
            {{ $organisation['nom'] ?? config('app.name') }} — Document traçable & sécurisé
        </div>
    </div>
</div>
</body>
</html>
