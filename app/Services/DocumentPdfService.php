<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\ParametreSysteme;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Service centralisé de génération de documents PDF.
 *
 * Tous les documents de l'ERP (reçus, bons, écritures, rapports…) passent
 * par ce service afin de garantir une charte graphique homogène :
 * en-tête (logo + coordonnées), pied de page, pagination, QR code.
 *
 * Chaque génération est tracée dans `audit_trail` (action IMPRESSION/PDF).
 */
class DocumentPdfService
{
    /**
     * Récupère une valeur de paramètre système avec repli sur une valeur par défaut.
     */
    public function parametre(string $cle, string $default = ''): string
    {
        $value = ParametreSysteme::where('cle', $cle)->value('valeur');

        return $value !== null ? (string) $value : $default;
    }

    /**
     * Coordonnées de l'organisation pour l'en-tête/pied des documents.
     */
    public function organisation(): array
    {
        return [
            'nom' => $this->parametre('org.nom', config('app.name', 'APV ERP')),
            'adresse' => $this->parametre('org.adresse', ''),
            'telephone' => $this->parametre('org.telephone', ''),
            'email' => $this->parametre('org.email', ''),
            'site_web' => $this->parametre('org.site_web', ''),
            'registre' => $this->parametre('org.registre', ''),
            'logo' => $this->parametre('org.logo', ''),
            'ville' => $this->parametre('org.ville', ''),
            'pays' => $this->parametre('org.pays', ''),
            'devise' => $this->parametre('org.devise', 'USD'),
        ];
    }

    /**
     * Rendu HTML d'un document.
     *
     * @param string $template Chemin de la vue blade (ex : 'pdf.tresorerie.reçu-encaissement')
     * @param array  $data     Données injectées dans la vue
     * @param bool   $withChrome Inclut l'en-tête/pied de page standard de l'ERP
     */
    public function html(string $template, array $data = [], bool $withChrome = true): string
    {
        $data = array_merge([
            'organisation' => $this->organisation(),
            'generateur' => auth()->user(),
            'date_impression' => now(),
        ], $data);

        return View::make($template, $data)->render();
    }

    /**
     * Rendu PDF (DomPDF) d'un document.
     *
     * @return string Contenu binaire du PDF
     */
    public function renduPdf(string $template, array $data = [], array $options = []): string
    {
        $opt = new Options([
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => (bool) ($options['enable_remote'] ?? config('dompdf.enable_remote', false)),
            'isPhpEnabled' => true,
            'isJavascriptEnabled' => false,
            'defaultFont' => $options['default_font'] ?? config('dompdf.default_font', 'dejavu sans'),
            'isFontSubsettingEnabled' => true,
            'tempDir' => storage_path('framework/cache/dompdf'),
        ]);

        $dompdf = new Dompdf($opt);
        $dompdf->loadHtml($this->html($template, $data));

        $orientation = $options['orientation'] ?? config('dompdf.default_paper_orientation', 'portrait');
        $paperSize = $options['paper_size'] ?? config('dompdf.default_paper_size', 'a4');
        $dompdf->setPaper($paperSize, $orientation);

        $dompdf->render();

        return $dompdf->output();
    }

    /**
     * Téléchargement (download) d'un document PDF.
     *
     * @param string $filename Nom du fichier (ex : 'recu-encaissement-TRS-2026-000001.pdf')
     */
    public function telecharger(string $template, array $data = [], array $options = []): StreamedResponse
    {
        $filename = $options['filename'] ?? 'document-' . now()->format('Ymd-His') . '.pdf';

        $this->journaliser($template, $data);

        return response()->streamDownload(function () use ($template, $data, $options) {
            echo $this->renduPdf($template, $data, $options);
        }, $filename, ['Content-Type' => 'application/pdf']);
    }

    /**
     * Affichage en ligne (inline) d'un document PDF.
     */
    public function afficher(string $template, array $data = [], array $options = []): StreamedResponse
    {
        $filename = $options['filename'] ?? 'document-' . now()->format('Ymd-His') . '.pdf';

        $this->journaliser($template, $data);

        return response()->streamDownload(function () use ($template, $data, $options) {
            echo $this->renduPdf($template, $data, $options);
        }, $filename, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $filename . '"',
        ]);
    }

    /**
     * Enregistre l'impression/téléchargement dans le journal d'audit.
     */
    protected function journaliser(string $template, array $data): void
    {
        try {
            app(AuditService::class)->logCustom(
                action: 'IMPRESSION',
                table: 'pdf_documents',
                recordId: 0,
                newValues: [
                    'template' => $template,
                    'reference' => $data['document']['reference'] ?? ($data['reference'] ?? null),
                    'type' => $data['type_document'] ?? $template,
                    'taille' => $data['taille'] ?? null,
                ],
            );
        } catch (\Throwable $e) {
            // La traçabilité ne doit jamais bloquer la génération du document.
            report($e);
        }
    }
}
