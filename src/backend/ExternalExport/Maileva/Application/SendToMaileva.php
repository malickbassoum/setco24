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
use MaarchCourrier\Core\Domain\Problem\ParameterMustBeGreaterThanZeroException;
use MaarchCourrier\ExternalExport\Maileva\Domain\Port\MailevaTemplateRepositoryInterface;
use MaarchCourrier\ExternalExport\Maileva\Domain\Problem\MailevaConfigNotFoundProblem;
use MaarchCourrier\ExternalExport\Maileva\Domain\Problem\MailevaIsDisabledProblem;
use MaarchCourrier\ExternalExport\Maileva\Domain\Problem\MailevaTemplateNotFoundProblem;
use Psr\Log\LoggerInterface;
use Resource\Domain\Exceptions\ConvertedResultException;
use Resource\Domain\Exceptions\ResourceDocserverDoesNotExistException;
use Resource\Domain\Exceptions\ResourceDoesNotExistException;
use Resource\Domain\Exceptions\ResourceFailedToGetDocumentFromDocserverException;
use Resource\Domain\Exceptions\ResourceFingerPrintDoesNotMatchException;
use Resource\Domain\Exceptions\ResourceHasNoFileException;
use Resource\Domain\Exceptions\ResourceNotFoundInDocserverException;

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

    /**
     * @throws MailevaIsDisabledProblem
     * @throws ConvertedResultException
     * @throws MailevaTemplateNotFoundProblem
     * @throws ResourceDoesNotExistProblem
     * @throws ResourceNotFoundInDocserverException
     * @throws ParameterMustBeGreaterThanZeroException
     * @throws ResourceHasNoFileException
     * @throws ResourceDoesNotExistException
     * @throws ResourceDocserverDoesNotExistException
     * @throws MailevaConfigNotFoundProblem
     * @throws ResourceFailedToGetDocumentFromDocserverException
     * @throws ResourceFingerPrintDoesNotMatchException
     */
    public function send(int $shippingTemplateId, array $data): void
    {
        $config = $this->mailevaConfiguration->getMailevaConfiguration();
        $template = $this->mailevaTemplateRepository->getById($shippingTemplateId);
        if ($template === null) {
            throw new MailevaTemplateNotFoundProblem();
        }

        $documents = $this->prepareDocumentsToSend($data);
    }

    /**
     * @throws ConvertedResultException
     * @throws ResourceDoesNotExistProblem
     * @throws ResourceNotFoundInDocserverException
     * @throws ParameterMustBeGreaterThanZeroException
     * @throws ResourceHasNoFileException
     * @throws ResourceDocserverDoesNotExistException
     * @throws ResourceDoesNotExistException
     * @throws ResourceFailedToGetDocumentFromDocserverException
     * @throws ResourceFingerPrintDoesNotMatchException
     */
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

                if ($mainResource->isInMailevaShipping()) {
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
