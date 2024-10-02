<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Mime Type Service Spy
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\DocumentTemplate\Spy;

use MaarchCourrier\DocumentTemplate\Domain\Port\MimeTypeServiceInterface;

class MimeTypeServiceSpy implements MimeTypeServiceInterface
{
    public bool $isAuthorizedMimeType = true;

    public function isAuthorizedMimeType(string $mimeType): bool
    {
        return $this->isAuthorizedMimeType;
    }
}
