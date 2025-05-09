<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Generate Encoded Pdf Factory Mock class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\Note\Factory;

use MaarchCourrier\Core\Domain\Note\Port\GenerateEncodedPdfFactoryInterface;
use MaarchCourrier\Note\Application\GenerateEncodedPdf;
use MaarchCourrier\Tests\Unit\Note\Mock\GeneratePdfNotesServiceMock;
use MaarchCourrier\Tests\Unit\Note\Mock\NoteRepositoryMock;

class GenerateEncodedPdfFactoryMock implements GenerateEncodedPdfFactoryInterface
{
    public static function create(): GenerateEncodedPdf
    {
        return new GenerateEncodedPdf(
            new NoteRepositoryMock(),
            new GeneratePdfNotesServiceMock()
        );
    }
}
