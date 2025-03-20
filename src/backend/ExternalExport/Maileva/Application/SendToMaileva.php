<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Send To Maileva class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\ExternalExport\Maileva\Application;

use MaarchCourrier\Core\Domain\Attachment\Port\AttachmentRepositoryInterface;
use MaarchCourrier\Core\Domain\MainResource\Port\MainResourceRepositoryInterface;
use MaarchCourrier\Core\Domain\MainResource\Port\RetrieveMainResourceFileFactoryInterface;
use MaarchCourrier\Core\Domain\MainResource\Problem\ResourceDoesNotExistProblem;
use MaarchCourrier\ExternalExport\Maileva\Domain\Port\MailevaTemplateRepositoryInterface;
use MaarchCourrier\ExternalExport\Maileva\Domain\Problem\MailevaTemplateNotFoundProblem;
use Psr\Log\LoggerInterface;

class SendToMaileva
{
    public function __construct(
        public readonly LoggerInterface $logger,
        public readonly MailevaConfiguration $mailevaConfiguration,
        public readonly MailevaTemplateRepositoryInterface $mailevaTemplateRepository,
        private readonly ContactRepositoryInterface $contactRepository,
        public readonly MainResourceRepositoryInterface $mainResourceRepository,
        public readonly RetrieveMainResourceFileFactoryInterface $retrieveMainResourceFileFactory,
        public readonly AttachmentRepositoryInterface $attachmentRepository
    ) {
    }

    public function send(int $shippingTemplateId, array $data): void
    {
        $config = $this->mailevaConfiguration->fetch();
        $template = $this->mailevaTemplateRepository->getById($shippingTemplateId);
        if ($template === null) {
            throw new MailevaTemplateNotFoundProblem();
        }

        $documents = $this->prepareDocumentsToSend($data);


    }

    private function prepareDocumentsToSend(array $resourcesPerContact): array
    {
        $documents = [];

        foreach ($resourcesPerContact as $contact => $resources) {
            foreach ($resources as $resource) {
                $mainResource = $this->mainResourceRepository->getMainResourceByResId($resource);
                if ($mainResource === null) {
                    throw new ResourceDoesNotExistProblem();
                }

                $attachments = $this->attachmentRepository->getAttachmentsForMaileva($mainResource);

                if ($mainResource->isInMaileva()) {
                    $resourceFileInfo = ($this->retrieveMainResourceFileFactory::create())
                        ->getResourceFile($resource, false);
                    $documents[$contact][] = $resourceFileInfo->getFileContent();
                }

                if (!empty($attachments)) {
                    foreach ($attachments as $attachment) {
                        if (empty($attachment->getRecipientId()) || $attachment->getRecipientType() !== 'contact') {
                            $this->logger->warning('Attachment recipient is not assigned or not a contact');
                            $this->logger->warning("Attachment '{$attachment->getChrono()}' wont be send, skip. ");
                            continue;
                        }

                        //#region TODO : Only set User or Contact to attachment recipient
                        
                        //#endregion
                    }
                }
            }
        }

        return $documents;
    }
}
