<?php

namespace MaarchCourrier\Tests\Unit\Attachment\Mock;

use MaarchCourrier\Core\Domain\Attachment\Port\AttachmentInterface;
use MaarchCourrier\Core\Domain\Attachment\Port\AttachmentServiceInterface;

class AttachmentServiceMock implements AttachmentServiceInterface
{
    public bool $canUpdateAttachment = false;
    public bool $canDeleteAttachment = false;

    public function canUpdateAttachment(AttachmentInterface $attachment): bool
    {
        return $this->canUpdateAttachment;
    }

    public function canDeleteAttachment(AttachmentInterface $attachment): bool
    {
        return $this->canDeleteAttachment;
    }
}
