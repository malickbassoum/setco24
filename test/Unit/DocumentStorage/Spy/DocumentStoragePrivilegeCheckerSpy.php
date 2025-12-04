<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Document Storage Privilege Checker Spy
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\DocumentStorage\Spy;

use MaarchCourrier\Core\Domain\DocumentStorage\Port\DocumentStoragePrivilegeCheckerInterface;

class DocumentStoragePrivilegeCheckerSpy implements DocumentStoragePrivilegeCheckerInterface
{
    public bool $isFileAllowed = true;

    public function isFileAllowed(string $extension, string $mimeType): bool
    {
        return $this->isFileAllowed;
    }
}
