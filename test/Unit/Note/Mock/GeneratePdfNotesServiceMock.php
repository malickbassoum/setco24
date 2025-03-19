<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Generate Pdf Notes Service Mock
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\Note\Mock;

use MaarchCourrier\Note\Domain\Port\GeneratePdfNotesServiceInterface;

class GeneratePdfNotesServiceMock implements GeneratePdfNotesServiceInterface
{
    /**
     * @inheritDoc
     */
    public function getPdfFileContent(array $notes): string
    {
        return base64_encode('encodedPdf');
    }
}
