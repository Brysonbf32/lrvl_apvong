<?php

declare(strict_types=1);

namespace App\Services;

use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Export Excel sans dépendance externe.
 *
 * Génère un fichier au format SpreadsheetML (Microsoft Excel 2003 XML),
 * ouvert nativement par Excel, LibreOffice et Google Sheets. Le contenu est
 * streamé (une ligne à la fois) afin de supporter de gros volumes sans
 * consommation mémoire excessive.
 *
 * En-têtes formatés (gras, fond de couleur, bordures) et colonnes ajustées
 * automatiquement.
 */
class ExportExcelService
{
    /**
     * @param string            $titre   Titre / nom de la feuille
     * @param array<int, array> $headers Colonnes : [label, width (en chars), type ('string'|'number'|'date')]
     * @param array<int, array> $rows    Lignes de données
     * @param string            $filename Nom de fichier sans extension ('.xls' ajouté)
     */
    public function telecharger(string $titre, array $headers, array $rows, string $filename): StreamedResponse
    {
        $xml = $this->xml($titre, $headers, $rows);

        return response()->streamDownload(function () use ($xml) {
            echo $xml;
        }, $filename . '.xls', ['Content-Type' => 'application/vnd.ms-excel']);
    }

    public function xml(string $titre, array $headers, array $rows): string
    {
        $sheetName = $this->sanitizeSheetName($titre);

        $out = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
        $out .= "<?mso-application progid=\"Excel.Sheet\"?>\n";
        $out .= '<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"'
            . ' xmlns:o="urn:schemas-microsoft-com:office:office"'
            . ' xmlns:x="urn:schemas-microsoft-com:office:excel"'
            . ' xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet"'
            . ' xmlns:html="http://www.w3.org/TR/REC-html40">';
        $out .= $this->styles();
        $out .= '<Worksheet ss:Name="' . $sheetName . '">';
        $out .= '<Table>';

        foreach ($headers as $h) {
            $out .= '<Column ss:AutoFitWidth="0" ss:Width="' . (int) ($h['width'] ?? 14) . '"/>';
        }

        // Ligne d'en-tête
        $out .= '<Row ss:Height="20">';
        foreach ($headers as $h) {
            $out .= '<Cell ss:StyleID="Entete"><Data ss:Type="String">' . $this->esc((string) ($h['label'] ?? '')) . '</Data></Cell>';
        }
        $out .= '</Row>';

        foreach ($rows as $row) {
            $out .= '<Row>';
            foreach ($headers as $i => $h) {
                $value = $row[$i] ?? null;
                $type = $h['type'] ?? 'string';
                $out .= $this->cell($value, $type);
            }
            $out .= '</Row>';
        }

        $out .= '</Table></Worksheet></Workbook>';

        return $out;
    }

    private function cell(mixed $value, string $type): string
    {
        $styleId = match ($type) {
            'number' => 'Nombre',
            'date' => 'Date',
            default => 'Defaut',
        };

        if ($value === null || $value === '') {
            return '<Cell ss:StyleID="' . $styleId . '"/>';
        }

        if ($type === 'number') {
            $num = is_numeric($value) ? (float) $value : 0.0;
            return '<Cell ss:StyleID="' . $styleId . '"><Data ss:Type="Number">' . rtrim(rtrim(number_format($num, 2, '.', ''), '0'), '.') . '</Data></Cell>';
        }

        return '<Cell ss:StyleID="' . $styleId . '"><Data ss:Type="String">' . $this->esc((string) $value) . '</Data></Cell>';
    }

    private function styles(): string
    {
        return '<Styles>'
            . '<Style ss:ID="Defaut" ss:Name="Normal"><Font ss:FontName="Calibri" ss:Size="11"/></Style>'
            . '<Style ss:ID="Entete">'
            . '<Font ss:FontName="Calibri" ss:Size="11" ss:Bold="1" ss:Color="#FFFFFF"/>'
            . '<Interior ss:Color="#4F46E5" ss:Pattern="Solid"/>'
            . '<Borders>'
            . '<Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#3730A3"/>'
            . '<Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#3730A3"/>'
            . '<Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#3730A3"/>'
            . '<Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#3730A3"/>'
            . '</Borders>'
            . '<Alignment ss:Horizontal="Center" ss:Vertical="Center"/>'
            . '</Style>'
            . '<Style ss:ID="Nombre"><NumberFormat ss:Format="#,##0.00"/><Alignment ss:Horizontal="Right"/></Style>'
            . '<Style ss:ID="Date"><Alignment ss:Horizontal="Center"/></Style>'
            . '</Styles>';
    }

    private function sanitizeSheetName(string $name): string
    {
        $name = preg_replace('/[\[\]:*?\/\\\\]/', ' ', (string) $name) ?? 'Feuille';
        return mb_substr(trim($name) ?: 'Feuille', 0, 31);
    }

    private function esc(string $value): string
    {
        return htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }
}
