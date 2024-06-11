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

use MaarchCourrier\SignatureBook\Domain\Port\ResourceToSignRepositoryInterface;
use MaarchCourrier\SignatureBook\Domain\Port\StoreSignedResourceServiceInterface;
use MaarchCourrier\SignatureBook\Domain\Problem\StoreResourceProblem;
use MaarchCourrier\SignatureBook\Domain\SignedResource;

class StoreSignedResource
{
    public function __construct(
        private readonly ResourceToSignRepositoryInterface $resourceToSignRepository,
        private readonly StoreSignedResourceServiceInterface $storeSignedResourceService
    ) {
    }


    public function store(SignedResource $signedResource): int
    {
        if ($signedResource->getResIdMaster() !== null) { //pour les PJ
            $attachment = $this->resourceToSignRepository->getAttachmentInformations($signedResource->getResIdSigned());

            $isLastStepVisa = $this->resourceToSignRepository->isLastStepVisaCircuit($signedResource->getResIdMaster());

            $id = $this->storeSignedResourceService->storeAttachement($signedResource, $attachment, $isLastStepVisa);
            if ($isLastStepVisa) {
                $this->resourceToSignRepository->updateAttachementStatus(
                    $signedResource->getResIdSigned(),
                    'SIGN'
                );
            } else {
                $this->resourceToSignRepository->updateAttachementStatus(
                    $signedResource->getResIdSigned(),
                    'OBS'
                );
                $this->resourceToSignRepository->setNewVersionForAttachment(
                    $id,
                    (int)$attachment['relation'] + 1,
                    $attachment['origin'],
                    $attachment['origin_id'] ?? $signedResource->getResIdSigned()
                );
            }

            $this->resourceToSignRepository->setAttachmentExternalId(
                $signedResource->getResIdSigned(),
                $signedResource->getId()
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
