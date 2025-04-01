<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief DocServer Type Repository Mock
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\DocumentStorage\Mock;

use MaarchCourrier\DocumentStorage\Domain\DocServerType;
use MaarchCourrier\DocumentStorage\Domain\Port\DocServerTypeRepositoryInterface;

class DocServerTypeRepositoryMock implements DocServerTypeRepositoryInterface
{
    public bool $isDocServerTypeFound = true;

    public function getById(string $id): ?DocServerType
    {
        if (!$this->isDocServerTypeFound) {
            return null;
        }
        return (new DocServerType())
            ->setDocserverTypeId($id)
            ->setDocserverTypeLabel('DocServer Type Label')
            ->setEnabled(true)
            ->setFingerprintMode('SHA256');
    }
}
