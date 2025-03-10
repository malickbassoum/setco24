<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Generate Pdf Notes Service
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Note\Infrastructure\Service;

use MaarchCourrier\Core\Domain\Note\Port\NoteInterface;
use MaarchCourrier\Note\Domain\Port\GeneratePdfNotesServiceInterface;
use setasign\Fpdi\Tcpdf\Fpdi;
use SrcCore\models\CoreConfigModel;

class GeneratePdfNotesService implements GeneratePdfNotesServiceInterface
{
    /**
     * @param NoteInterface[] $notes
     *
     * @return ?string Encoded string
     */
    public function getEncodedPdf(array $notes): ?string
    {
        if (empty($notes)) {
            return null;
        }

        $libPath = CoreConfigModel::getFpdiPdfParserLibrary();
        if (file_exists($libPath)) {
            require_once($libPath);
        }
        $pdf = new Fpdi('P', 'pt');
        $pdf->setPrintHeader(false);
        $pdf->AddPage();

        foreach ($notes as $note) {
            $date = $note->getCreationDate();
            $date = $date->format('d-m-Y H:i');

            $pdf->Cell(0, 20, "{$note->getCreator()->getFullName()} : $date", 1, 2, 'C');
            $pdf->MultiCell(0, 20, $note['note_text'], 1, 'L');
            $pdf->SetY($pdf->GetY() + 40);
        }
        $fileContent = $pdf->Output('', 'S');

        return base64_encode($fileContent);
    }
}
