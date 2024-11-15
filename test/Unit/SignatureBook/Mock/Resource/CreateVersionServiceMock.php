<?php

namespace MaarchCourrier\Tests\Unit\SignatureBook\Mock\Resource;

use MaarchCourrier\Core\Domain\Attachment\Port\AttachmentInterface;
use MaarchCourrier\Core\Domain\MainResource\Port\MainResourceInterface;
use MaarchCourrier\SignatureBook\Domain\Port\Workflow\CreateVersionServiceInterface;

class CreateVersionServiceMock implements CreateVersionServiceInterface
{

    public function createVersionForResource(MainResourceInterface $mainResource, array $infos): array
    {
        if (empty($infos['encodedFile'])) {
            return ['errors' => '[CreateVersionService createVersionForResource] encodedFile is mandatory'];
        }

        if (empty($infos['format'])) {
            return ['errors' => '[CreateVersionService createVersionForResource] format is mandatory'];
        }

        return [];
    }

    public function createVersionForAttachment(AttachmentInterface $attachment, array $infos): array
    {
        if (empty($infos['encodedFile'])) {
            return ['errors' => '[CreateVersionService createVersionForResource] encodedFile is mandatory'];
        }

        if (empty($infos['format'])) {
            return ['errors' => '[CreateVersionService createVersionForResource] format is mandatory'];
        }

        return [];
    }
}
