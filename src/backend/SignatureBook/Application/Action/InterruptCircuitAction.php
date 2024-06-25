<?php

namespace MaarchCourrier\SignatureBook\Application\Action;

use MaarchCourrier\Core\Domain\Attachment\Port\AttachmentRepositoryInterface;
use MaarchCourrier\Core\Domain\MainResource\Port\MainResourceRepositoryInterface;
use Resource\Domain\Exceptions\ResourceDoesNotExistException;

class InterruptCircuitAction
{
    public function __construct(
        private readonly MainResourceRepositoryInterface $mainResourceRepository,
        private readonly AttachmentRepositoryInterface $attachmentRepository,
        private readonly bool $isNewSignatureBookEnabled
    ) {
    }

    public function unfreezeAttachments(int $resId): bool
    {
        if (!$this->isNewSignatureBookEnabled) {
            return true;
        }

        $mainResource = $this->mainResourceRepository->getMainResourceByResId($resId);
        if (!$mainResource) {
            throw new ResourceDoesNotExistException();
        }

        $attachments = $this->attachmentRepository->getAttachmentsInSignatureBookByMainResource($mainResource);

        foreach ($attachments as $attachment) {
            $this->attachmentRepository->updateAttachment(
                $attachment,
                ['status' => 'TRA', 'external_id' => '{}']
            );
        }
        return true;
    }
}
