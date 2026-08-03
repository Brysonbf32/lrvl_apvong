<?php

declare(strict_types=1);

namespace App\Http\Controllers\Tresorerie;

use App\Domain\Tresorerie\Models\MouvementTresorerie;
use App\Services\DocumentPdfService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentTresorerieController
{
    public function __construct(private DocumentPdfService $pdf)
    {
    }

    /**
     * Télécharge un reçu/bon PDF pour un mouvement de trésorerie.
     */
    public function mouvement(Request $request, int $id): StreamedResponse
    {
        $mouvement = MouvementTresorerie::with(['caisse', 'banque', 'creePar', 'validePar'])
            ->findOrFail($id);

        $template = $mouvement->estDecaissement()
            ? 'pdf.tresorerie.bon-decaissement'
            : 'pdf.tresorerie.recu-encaissement';

        $reference = $mouvement->reference_number ?? ('MVT-' . $mouvement->id);

        return $this->pdf->telecharger(
            $template,
            [
                'mouvement' => $mouvement,
                'reference' => $reference,
                'document' => [
                    'reference' => $reference,
                    'type' => $mouvement->estDecaissement() ? 'bon_decaissement' : 'recu_encaissement',
                ],
            ],
            [
                'filename' => sprintf('%s_%s.pdf', $mouvement->estDecaissement() ? 'Bon-decaissement' : 'Recu-encaissement', $reference),
            ]
        );
    }
}