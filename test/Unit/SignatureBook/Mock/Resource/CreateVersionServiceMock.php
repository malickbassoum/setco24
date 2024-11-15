<?php

namespace MaarchCourrier\Tests\Unit\SignatureBook\Mock\Resource;

use MaarchCourrier\Core\Domain\Attachment\Port\AttachmentInterface;
use MaarchCourrier\Core\Domain\MainResource\Port\MainResourceInterface;
use MaarchCourrier\SignatureBook\Domain\Port\Workflow\CreateVersionServiceInterface;

class CreateVersionServiceMock implements CreateVersionServiceInterface
{

    public function createVersionForResource(MainResourceInterface $mainResource, array $infos): array
    {
        return [];
    }

    public function createVersionForAttachment(AttachmentInterface $attachment, array $infos): array
    {
        return [];
    }
}
