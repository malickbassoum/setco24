<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Goodflag Workflow Database Service Mock class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\ExternalSignatureBook\Mock\Goodflag;

use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Port\GoodflagWorkflowDatabaseServiceInterface;

class GoodflagWorkflowDatabaseServiceMock implements GoodflagWorkflowDatabaseServiceInterface
{
    public bool $saveWorkflowInfosToDatabaseCalledForLetterbox = false;
    public bool $saveWorkflowInfosToDatabaseCalledForAttachment = false;

    public array $resourcesWithWorkflowId = [];
    public array $attachmentsWithWorkflowId = [];

    public function saveWorkflowInfosToDatabase(
        int $resId,
        string $collId,
        string $workflowId,
        array $workflowData
    ): void {
        if ($collId === 'attachments_coll') {
            $this->saveWorkflowInfosToDatabaseCalledForAttachment = true;
        } else {
            $this->saveWorkflowInfosToDatabaseCalledForLetterbox = true;
        }
    }

    public function retrieveResourcesByWorkflowId(string $workflowId): array
    {
        return [
            'resources'   => $this->resourcesWithWorkflowId,
            'attachments' => $this->attachmentsWithWorkflowId
        ];
    }

    public function updateWorkflowStateInDatabase(
        string $workflowId,
        array $workflowData,
        ?string $lastSignatoryLabel = null
    ): void {
        // TODO: Implement updateWorkflowStateInDatabase() method.
    }
}
