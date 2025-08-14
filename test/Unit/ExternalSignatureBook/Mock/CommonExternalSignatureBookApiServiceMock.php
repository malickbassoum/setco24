<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See the LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 * @brief Common External Signature Book Api Service Mock class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\ExternalSignatureBook\Mock;

use MaarchCourrier\Core\Domain\Attachment\Port\AttachmentInterface;
use MaarchCourrier\Core\Domain\MainResource\Port\MainResourceInterface;
use MaarchCourrier\ExternalSignatureBook\Domain\Port\CommonExternalSignatureBookApiServiceInterface;
use MaarchCourrier\ExternalSignatureBook\Domain\WorkflowItem;

class CommonExternalSignatureBookApiServiceMock implements CommonExternalSignatureBookApiServiceInterface
{
    public bool $isExternalSignatureBookConfigLoaded = false;

    public function getName(): string
    {
        return 'Common';
    }

    public function loadConfig(): CommonExternalSignatureBookApiServiceInterface
    {
        $this->isExternalSignatureBookConfigLoaded = true;
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function fetchDocumentWorkflow(MainResourceInterface|AttachmentInterface $resource): array
    {
        return [
            (new WorkflowItem())
                ->setUserDisplay('Username that perform the action')
                ->setStatus('Status of the action')
                ->setOrder(1)
        ];
    }
}