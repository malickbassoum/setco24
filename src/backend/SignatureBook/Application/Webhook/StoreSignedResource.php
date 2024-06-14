<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief StoreSignedResource class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\SignatureBook\Application\Webhook;

use MaarchCourrier\Core\Domain\Attachment\Port\AttachmentRepositoryInterface;
use MaarchCourrier\SignatureBook\Domain\Port\ResourceToSignRepositoryInterface;
use MaarchCourrier\SignatureBook\Domain\Port\StoreSignedResourceServiceInterface;
use MaarchCourrier\SignatureBook\Domain\Problem\StoreResourceProblem;
use MaarchCourrier\SignatureBook\Domain\SignedResource;

class StoreSignedResource
{
    public function __construct(
        private readonly ResourceToSignRepositoryInterface $resourceToSignRepository,
        private readonly StoreSignedResourceServiceInterface $storeSignedResourceService,
        private readonly AttachmentRepositoryInterface $attachmentRepository
    ) {
    }


    public function store(SignedResource $signedResource): int
    {
        if ($signedResource->getResIdMaster() !== null) { //pour les PJ
            $attachment = $this->attachmentRepository->getAttachmentByResId($signedResource->getResIdSigned());

            $isLastStepVisa = $this->resourceToSignRepository->isLastStepVisaCircuit($signedResource->getResIdMaster());

            $id = $this->storeSignedResourceService->storeAttachement($signedResource, $attachment, $isLastStepVisa);

            if ($isLastStepVisa) {
                $this->attachmentRepository->updateAttachment($attachment, ['status' => 'SIGN']);
            } else {
                $this->attachmentRepository->updateAttachment($attachment, ['status' => 'OBS']);

                $newAttachment = $this->attachmentRepository->getAttachmentByResId($id);
                $this->attachmentRepository->updateAttachment($newAttachment, ['relation' => $attachment->getRelation() + 1]);
            }

            $externalId = [
                'internalParapheur' => $signedResource->getId()
            ];
            $this->attachmentRepository->updateAttachment(
                $attachment,
                ['external_id' => json_encode($externalId)]
            );

        } else { //pour les resources
            $isLastStepVisa = $this->resourceToSignRepository->isLastStepVisaCircuit($signedResource->getResIdSigned());

            $storeResource = $this->storeSignedResourceService->storeResource($signedResource);
            if (!empty($storeResource['errors'])) {
                throw new StoreResourceProblem($storeResource['errors']);
            } else {
                if ($isLastStepVisa) {
                    $this->resourceToSignRepository->createSignVersionForResource(
                        $signedResource->getResIdSigned(),
                        $storeResource
                    );
                } else {
                    $this->resourceToSignRepository->createIntermediateSignedVersionForResource(
                        $signedResource->getResIdSigned(),
                        $storeResource
                    );
                }
                $this->resourceToSignRepository->setResourceExternalId(
                    $signedResource->getResIdSigned(),
                    $signedResource->getId()
                );

                $id = $signedResource->getResIdSigned();
            }
        }

        return $id;
    }
}
