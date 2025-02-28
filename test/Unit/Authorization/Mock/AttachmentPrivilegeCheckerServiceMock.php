<?php

namespace MaarchCourrier\Tests\Unit\Authorization\Mock;

use MaarchCourrier\Core\Domain\Attachment\Port\AttachmentInterface;
use MaarchCourrier\Core\Domain\Authorization\Port\AttachmentPrivilegeCheckerServiceInterface;

class AttachmentPrivilegeCheckerServiceMock implements AttachmentPrivilegeCheckerServiceInterface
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
