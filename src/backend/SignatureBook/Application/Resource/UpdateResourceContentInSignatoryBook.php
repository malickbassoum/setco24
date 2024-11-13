<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Update Resource Content In Signatory Book
 * @author dev@maarch.org
 */

namespace MaarchCourrier\SignatureBook\Application\Resource;

use MaarchCourrier\Core\Domain\Attachment\Port\AttachmentRepositoryInterface;
use MaarchCourrier\Core\Domain\MainResource\Port\MainResourceRepositoryInterface;
use MaarchCourrier\Core\Domain\MainResource\Problem\ResourceDoesNotExistProblem;
use MaarchCourrier\SignatureBook\Domain\Port\MaarchParapheurResourceServiceInterface;
use MaarchCourrier\SignatureBook\Domain\Port\SignatureServiceConfigLoaderInterface;
use MaarchCourrier\SignatureBook\Domain\Problem\Resource\CannotUpdateResourceContentInSignatoryBookProblem;
use MaarchCourrier\SignatureBook\Domain\Problem\SignatureBookNoConfigFoundProblem;
use MaarchCourrier\SignatureBook\Domain\SignatureBookResource;

class UpdateResourceContentInSignatoryBook
{
    public function __construct(
        private readonly SignatureServiceConfigLoaderInterface $signatureServiceJsonConfigLoader,
        private readonly MaarchParapheurResourceServiceInterface $maarchParapheurResourceService,
        private readonly MainResourceRepositoryInterface $mainResourceRepository,
        private readonly AttachmentRepositoryInterface $attachmentRepository
    ) {
    }

    public function execute(int $resId, string $encodedContent, bool $isAttachment = false): void
    {
        $signatureBook = $this->signatureServiceJsonConfigLoader->getSignatureServiceConfig();
        if ($signatureBook === null) {
            throw new SignatureBookNoConfigFoundProblem();
        }
        $this->maarchParapheurResourceService->setConfig($signatureBook);

        if ($isAttachment) {
            $attachment = $this->attachmentRepository->getAttachmentByResId($resId);
            if ($attachment === null) {
                throw new ResourceDoesNotExistProblem();
            }
            $signatureBookResource = (new SignatureBookResource())::createFromAttachment($attachment);
        } else {
            $mainResource = $this->mainResourceRepository->getMainResourceByResId($resId);
            if ($mainResource === null) {
                throw new ResourceDoesNotExistProblem();
            }
            $signatureBookResource = (new SignatureBookResource())::createFromMainResource($mainResource);
        }

        $result = $this->maarchParapheurResourceService->updateResourceContent($signatureBookResource, $encodedContent);
        if (is_array($result) && !empty($result['error'])) {
            throw new CannotUpdateResourceContentInSignatoryBookProblem($result['error']);
        }
    }
}
