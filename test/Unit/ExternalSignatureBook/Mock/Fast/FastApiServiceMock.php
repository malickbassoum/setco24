<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See the LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 * @brief Fast Api Service Mock class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\ExternalSignatureBook\Mock\Fast;

use MaarchCourrier\Core\Domain\Attachment\Port\AttachmentInterface;
use MaarchCourrier\Core\Domain\MainResource\Port\MainResourceInterface;
use MaarchCourrier\ExternalSignatureBook\Domain\Fast\Port\FastParapheurApiServiceInterface;
use MaarchCourrier\ExternalSignatureBook\Domain\Port\CommonExternalSignatureBookApiServiceInterface;

class FastApiServiceMock implements CommonExternalSignatureBookApiServiceInterface, FastParapheurApiServiceInterface
{
    public function getName(): string
    {
        return 'Fast Parapheur';
    }

    public function loadConfig(): FastApiServiceMock
    {
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function fetchDocumentWorkflow(MainResourceInterface|AttachmentInterface $resource): array
    {
        return [];
    }

    public function getHistory(string $externalDocumentId): array
    {
        return [];
    }

    /**
     * @inheritDoc
     */
    public function getUsers(bool $format = false): array
    {
        return [];
    }
}
