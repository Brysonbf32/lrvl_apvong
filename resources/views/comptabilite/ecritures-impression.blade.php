<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Journal des écritures comptables</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', Arial, sans-serif; color: #111827; margin: 0; padding: 24px; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { font-size: 20px; margin: 0 0 4px; }
        .header p { margin: 2px 0; color: #374151; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f3f4f6; text-align: left; font-weight: 600; border: 1px solid #d1d5db; padding: 6px 8px; }
        td { border: 1px solid #d1d5db; padding: 5px 8px; }
        .num { text-align: right; font-variant-numeric: tabular-nums; }
        .footer { margin-top: 24px; font-size: 11px; color: #6b7280; text-align: center; }
        .actions { margin-bottom: 16px; }
        .actions button { padding: 8px 16px; background: #4f46e5; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-size: 13px; }
        .no-print { display: block; }
        @media print {
            .no-print { display: none; }
            body { padding: 8px; }
            th { background: #f3f4f6 !important; -webkit-print-color-adjust: exact; }
        }
    </style>
</head>
<body>
    <div class="no-print actions">
        <button onclick="window.print()">Imprimer / Enregistrer en PDF</button>
    </div>

    <div class="header">
        <h1>Journal des écritures comptables</h1>
        <p>{{ config('app.name') }} — Édité le {{ now()->format('d/m/Y H:i') }} par {{ auth()->user()->prenom }} {{ auth()->user()->nom }}</p>
        <p>{{ $ecritures->count() }} écriture(s)</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>N° Écriture</th>
                <th>Journal</th>
                <th>Date</th>
                <th>Libellé</th>
                <th>Pièce</th>
                <th>Module</th>
                <th>Débit</th>
                <th>Crédit</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($ecritures as $ecriture)
                @php
                    $debit = (float) $ecriture->lignes->sum('debit');
                    $credit = (float) $ecriture->lignes->sum('credit');
                @endphp
                <tr>
                    <td>{{ $ecriture->numero_ecriture }}</td>
                    <td>{{ $ecriture->journal?->code }}</td>
                    <td>{{ $ecriture->date_ecriture?->format('d/m/Y') }}</td>
                    <td>{{ $ecriture->libelle }}</td>
                    <td>{{ $ecriture->reference_piece ?? '' }}</td>
                    <td>{{ $ecriture->module_source_label }}</td>
                    <td class="num">{{ number_format($debit, 2, ',', ' ') }}</td>
                    <td class="num">{{ number_format($credit, 2, ',', ' ') }}</td>
                    <td>{{ $ecriture->statut }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Document généré par l'application ERP — Les montants sont exprimés en USD.
    </div>
</body>
</html>
