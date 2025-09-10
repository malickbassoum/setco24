<?php

namespace MaarchCourrier\Tests\Unit\SignatureBook\Mock\Resource;

use MaarchCourrier\Core\Domain\Attachment\Port\AttachmentInterface;
use MaarchCourrier\Core\Domain\MainResource\Port\MainResourceInterface;
use MaarchCourrier\Core\Domain\Problem\ParameterCannotBeEmptyProblem;
use MaarchCourrier\Core\Domain\SignatureBook\Port\CreateVersionServiceInterface;

class CreateVersionServiceMock implements CreateVersionServiceInterface
{
    public bool $mainResourceUpdated = false;
    public bool $attachmentUpdated = false;
    public int $newId = 101;

    public function createVersionForResource(MainResourceInterface $mainResource, array $infos): array
    {
        if (empty($infos['encodedFile'])) {
            throw new ParameterCannotBeEmptyProblem('encodedFile');
        }

        if (empty($infos['format'])) {
            return ['errors' => '[CreateVersionService createVersionForResource] format is mandatory'];
        }

        $this->mainResourceUpdated = true;

        return ['success' => true];
    }

    /**
     * @param MainResourceInterface $mainResource
     * @param array $infos
     * @return void
     * @throws ParameterCannotBeEmptyProblem
     */
    public function createSignedVersionForResource(MainResourceInterface $mainResource, array $infos): void
    {
        if (empty($infos['encodedFile'])) {
            throw new ParameterCannotBeEmptyProblem('encodedFile');
        }

        if (empty($infos['format'])) {
            throw new ParameterCannotBeEmptyProblem('format');
        }

        $this->mainResourceUpdated = true;
    }

    public function createVersionForAttachment(AttachmentInterface $attachment, array $infos): array
    {
        if (empty($infos['encodedFile'])) {
            return ['errors' => '[CreateVersionService createVersionForResource] encodedFile is mandatory'];
        }

        if (empty($infos['format'])) {
            return ['errors' => '[CreateVersionService createVersionForResource] format is mandatory'];
        }

        $this->attachmentUpdated = true;

        return ['newId' => $this->newId];
    }
}
