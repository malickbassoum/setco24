<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Attachment Service Interface
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Core\Domain\Attachment\Port;

interface AttachmentServiceInterface
{
    public function canUpdateAttachment(AttachmentInterface $attachment): bool;
    public function canDeleteAttachment(AttachmentInterface $attachment): bool;
}
