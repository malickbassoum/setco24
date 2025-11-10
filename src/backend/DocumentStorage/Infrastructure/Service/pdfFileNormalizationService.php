<?php

/**
 * Copyright Maarch since 2008 under license GPLv3.
 * See the LICENSE.txt file in the root folder for more details.
 * This file is part of Maarch software.
 *
 * /

/**
 * @brief   pdfFileNormalization Service
 * @author  dev <dev@maarch.org>
 * @ingroup core
 */

namespace MaarchCourrier\DocumentStorage\Infrastructure\Service;

use MaarchCourrier\DocumentStorage\Domain\Port\pdfFileNormalizationServiceInterface;
use SrcCore\models\CoreConfigModel;
use setasign\Fpdi\Tcpdf\Fpdi;
use setasign\Fpdi\PdfParser\StreamReader;

class pdfFileNormalizationService implements pdfFileNormalizationServiceInterface
{
    /**
     * Normalizes a PDF string using the FPDI library. It processes the PDF to correct its
     * page dimensions and adds a slight white margin to prevent visual imperfections.
     * If the FPDI library is unavailable or an error occurs, the original PDF string is returned.
     *
     * @param string $pdfBytes The binary content of the PDF as a string.
     * @param array $options Optional configuration settings, such as:
     *                       - 'box': (string) The PDF bounding box to use ('/MediaBox' or '/CropBox').
     * @return string The normalized PDF as a binary string, or the original PDF content in case of errors.
     */
    private function normalizePdfWithFpdi(string $pdfBytes, array $options = []): string
    {
        $libPath = CoreConfigModel::getFpdiPdfParserLibrary();
        if (file_exists($libPath)) {
            require_once($libPath);

            try {
                // Options
                $box = $options['box'] ?? '/MediaBox'; // '/MediaBox' (par défaut) ou '/CropBox'

                // Source depuis une string
                $src = StreamReader::createByString($pdfBytes);

                // FPDI en points
                $pdf = new Fpdi('P', 'pt');
                $pdf->SetMargins(0, 0, 0);
                $pdf->SetAutoPageBreak(false);
                $pageCount = $pdf->setSourceFile($src); // IMPORTANT: un seul setSourceFile()

                for ($i = 1; $i <= $pageCount; $i++) {
                    // Import de la page comme template (rotation gérée par FPDI)
                    $tplId = $pdf->importPage($i, $box);
                    $size  = $pdf->getTemplateSize($tplId);

                    // Orientation physique de la page de sortie (pas de /Rotate)
                    $orientation = ($size['width'] >= $size['height']) ? 'L' : 'P';
                    $pdf->AddPage($orientation, [$size['width'], $size['height']]);

                    // Fond blanc très légèrement débordant pour éviter la "hairline"
                    $pdf->SetFillColor(255, 255, 255);
                    $pdf->Rect(-1, -1, $size['width'] + 2, $size['height'] + 2, 'F');

                    // Pose du template plein cadre
                    $pdf->useTemplate($tplId, 0, 0, $size['width'], $size['height'], false);

                    // (Optionnel – alternative au fond blanc : clipping très strict)
                    // $pdf->_out('q');
                    // $pdf->_out(sprintf('0 0 %.2F %.2F re W n', $size['width'], $size['height']));
                    // $pdf->useTemplate($tplId, 0, 0, $size['width'], $size['height'], false);
                    // $pdf->_out('Q');
                }

                // Retourne le PDF normalisé (string)
                return $pdf->Output("", 'S'); // 'S' = retourne la chaîne binaire
            } catch (\Throwable $e) {
                return $pdfBytes;
            }
        }
        return $pdfBytes;
    }

    public function normalize(string $pdfBytes): string
    {
        return $this->normalizePdfWithFpdi($pdfBytes);
    }
}
