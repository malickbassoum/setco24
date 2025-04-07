<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief External Export Service Spy
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\ExternalExport\Mock;

use MaarchCourrier\Core\Domain\Attachment\Port\AttachmentInterface;
use MaarchCourrier\Core\Domain\MainResource\Port\MainResourceInterface;
use MaarchCourrier\ExternalExport\Domain\Port\ExternalFieldUpdaterServiceInterface;

class ExternalFieldUpdaterServiceSpy implements ExternalFieldUpdaterServiceInterface
{
    public bool $isExternalFieldSet = false;

    /**
     * @inheritDoc
     */
    public function updateExternalField(
        string $externalIdName,
        mixed $externalValue,
        MainResourceInterface|AttachmentInterface $resource
    ): void {
        $this->isExternalFieldSet = true;
    }
}
