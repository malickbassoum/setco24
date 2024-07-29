<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Reset Workflow In Signature Book
 * @author dev@maarch.org
 */

namespace MaarchCourrier\SignatureBook\Application\Workflow;

use MaarchCourrier\Core\Domain\Attachment\Port\AttachmentRepositoryInterface;
use MaarchCourrier\Core\Domain\MainResource\Port\MainResourceInterface;
use MaarchCourrier\Core\Domain\MainResource\Port\MainResourceRepositoryInterface;
use MaarchCourrier\Core\Domain\MainResource\Problem\ResourceDoesNotExistProblem;
use MaarchCourrier\Core\Domain\Port\EnvironmentInterface;
use MaarchCourrier\SignatureBook\Domain\Port\SignatureServiceConfigLoaderInterface;
use MaarchCourrier\SignatureBook\Domain\Port\VisaWorkflowRepositoryInterface;
use MaarchCourrier\SignatureBook\Domain\Port\Workflow\SignatureBookWorkflowServiceInterface;
use MaarchCourrier\SignatureBook\Domain\Problem\SignatureBookNoConfigFoundProblem;
use MaarchCourrier\SignatureBook\Domain\Problem\Workflow\DeleteResourceInSignatureBookProblem;
use MaarchCourrier\SignatureBook\Domain\Problem\Workflow\DeleteWorkflowExistenceInSignatureBookProblem;
use MaarchCourrier\SignatureBook\Domain\Problem\Workflow\NoWorkflowDefinedProblem;
use MaarchCourrier\SignatureBook\Domain\Problem\Workflow\WorkflowHasEndedProblem;
use MaarchCourrier\SignatureBook\Domain\SignatureBookResource;

class ResetWorkflowInSignatureBook
{
    /**
     * @param EnvironmentInterface $environment
     * @param SignatureServiceConfigLoaderInterface $signatureServiceJsonConfigLoader
     * @param SignatureBookWorkflowServiceInterface $signatureBookWorkflowService
     * @param VisaWorkflowRepositoryInterface $visaWorkflowRepository
     * @param MainResourceRepositoryInterface $mainResourceRepository
     * @param AttachmentRepositoryInterface $attachmentRepository
     */
    public function __construct(
        private readonly EnvironmentInterface $environment,
        private readonly SignatureServiceConfigLoaderInterface $signatureServiceJsonConfigLoader,
        private readonly SignatureBookWorkflowServiceInterface $signatureBookWorkflowService,
        private readonly VisaWorkflowRepositoryInterface $visaWorkflowRepository,
        private readonly MainResourceRepositoryInterface $mainResourceRepository,
        private readonly AttachmentRepositoryInterface $attachmentRepository
    ) {
    }

    /**
     * @param int $resourceId
     *
     * @return void
     * @throws DeleteResourceInSignatureBookProblem
     * @throws DeleteWorkflowExistenceInSignatureBookProblem
     * @throws NoWorkflowDefinedProblem
     * @throws ResourceDoesNotExistProblem
     * @throws SignatureBookNoConfigFoundProblem
     * @throws WorkflowHasEndedProblem
     */
    public function reset(int $resourceId): void
    {
        $mainResource = $this->mainResourceRepository->getMainResourceByResId($resourceId);
        if ($mainResource === null) {
            throw new ResourceDoesNotExistProblem();
        }

        if (!$this->visaWorkflowRepository->isInWorkflow($mainResource)) {
            if (!empty($this->visaWorkflowRepository->hasWorkflow($mainResource))) {
                throw new WorkflowHasEndedProblem();
            } else {
                throw new NoWorkflowDefinedProblem();
            }
        }

        if ($this->environment->isNewInternalParapheurEnabled()) {
            $signatureBook = $this->signatureServiceJsonConfigLoader->getSignatureServiceConfig();
            if ($signatureBook === null) {
                throw new SignatureBookNoConfigFoundProblem();
            }
            $this->signatureBookWorkflowService->setConfig($signatureBook);

            // get all resources to sign
            /**
             * @var SignatureBookResource[] $resourcesToSign
             */
            $resourcesToSign = array_merge(
                $mainResource->getExternalDocumentId() !== null ? [
                    SignatureBookResource::createFromMainResource($mainResource)
                ] : [],
                SignatureBookResource::createFromAttachments(
                    $this->attachmentRepository->getAttachmentsWithAnInternalParapheur($mainResource)
                )
            );

            foreach ($resourcesToSign as $resource) {
                if (
                    !$resource->getResource()->getHasDigitalSignature() &&
                    !empty($resource->getExternalDocumentId())
                ) {
                    // interrupt the workflow in MP API
                    $result = $this->signatureBookWorkflowService->interruptWorkflow($resource);
                    if (is_array($result) && !empty($result['error'])) {
                        throw new DeleteWorkflowExistenceInSignatureBookProblem($result['error']);
                    }

                    // delete resource in MP API
                    $result = $this->signatureBookWorkflowService->deleteResource($resource);
                    if (is_array($result) && !empty($result['error'])) {
                        throw new DeleteResourceInSignatureBookProblem($result['error']);
                    }

                    // remove link with signature book
                    if ($resource->getResource() instanceof MainResourceInterface) {
                        $this->mainResourceRepository->removeSignatureBookLink($resource->getResource());
                    } else {
                        $this->attachmentRepository->removeSignatureBookLink($resource->getResource());
                    }

                    // remove old versions main resource and attachments
                }
            }
        }

        $this->visaWorkflowRepository->restWorkflowByMainResource($mainResource);
    }
}
