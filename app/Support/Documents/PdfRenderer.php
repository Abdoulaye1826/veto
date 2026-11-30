<?php

namespace App\Support\Documents;

use Barryvdh\DomPDF\PDF;

final class PdfRenderer
{
    public function render(array $document): PDF
    {
        $pdf = app('dompdf.wrapper')->loadView('documents.layouts.pdf', [
            'document' => $document,
            'documentCss' => DocumentAssets::stylesheet(),
        ]);
        $pdf->render();

        $dompdf = $pdf->getDomPDF();
        $canvas = $dompdf->getCanvas();
        $font = $dompdf->getFontMetrics()->getFont('DejaVu Sans', 'normal');
        $canvas->page_text(
            $canvas->get_width() - 105,
            $canvas->get_height() - 18,
            'Page {PAGE_NUM} / {PAGE_COUNT}',
            $font,
            8,
            [0.33, 0.38, 0.45]
        );

        return $pdf;
    }
}
