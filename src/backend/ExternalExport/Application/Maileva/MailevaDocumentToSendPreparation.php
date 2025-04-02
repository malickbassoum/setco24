<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Maileva Document To Send Preparation class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\ExternalExport\Application\Maileva;

use Exception;
use MaarchCourrier\Core\Domain\Attachment\Port\AttachmentFileRetrieverFactoryInterface;
use MaarchCourrier\Core\Domain\Attachment\Port\AttachmentInterface;
use MaarchCourrier\Core\Domain\Attachment\Port\AttachmentRepositoryInterface;
use MaarchCourrier\Core\Domain\Contact\Port\ContactInterface;
use MaarchCourrier\Core\Domain\MainResource\Port\MainResourceInterface;
use MaarchCourrier\Core\Domain\MainResource\Port\MainResourceRepositoryInterface;
use MaarchCourrier\Core\Domain\MainResource\Port\ResourceContactInterface;
use MaarchCourrier\Core\Domain\MainResource\Port\ResourceContactsRepositoryInterface;
use MaarchCourrier\Core\Domain\MainResource\Port\RetrieveMainResourceFileFactoryInterface;
use MaarchCourrier\Core\Domain\MainResource\ResourceContactType;
use MaarchCourrier\Core\Domain\Port\EnvironmentInterface;
use MaarchCourrier\Core\Domain\Problem\Problem;
use MaarchCourrier\DocumentStorage\Domain\Port\FileSystemServiceInterface;
use Psr\Log\LoggerInterface;

class MailevaDocumentToSendPreparation
{
    public function __construct(
        public readonly EnvironmentInterface $environment,
        public readonly LoggerInterface $logger,
        public readonly MainResourceRepositoryInterface $mainResourceRepository,
        public readonly AttachmentRepositoryInterface $attachmentRepository,
        public readonly ResourceContactsRepositoryInterface $resourceContactsRepository,
        public readonly MailevaAfnorAddressBuilder $mailevaAfnorAddressBuilder,
        public readonly RetrieveMainResourceFileFactoryInterface $retrieveMainResourceFileFactory,
        public readonly AttachmentFileRetrieverFactoryInterface $attachmentFileRetrieverFactory,
        public readonly FileSystemServiceInterface $fileSystemService
    ) {
    }

    /**
     * Prepares the documents and records errors associated with each main resource to be sent.
     *
     * @param int[] $mainResourceIds List of main resource IDs to process.
     *
     * @return array Returns an array with the following structure:
     *  - `documentByContactAfnor`:
     *      Key: AFNOR address (string),
     *      Value: List of elements containing:
     *          - `resource`: The main resource or attachment object.
     *          - `fileContent`: The file content associated with the resource.
     *  - `errors`: List of errors encountered, represented as strings.
     */
    public function prepareDocuments(array $mainResourceIds): array
    {
        $errors = [];
        $documents = [];

        foreach ($mainResourceIds as $mainResourceId) {
            $mainResource = $this->mainResourceRepository->getMainResourceByResId($mainResourceId);

            if (!$mainResource) {
                $info = "The MainResource id '$mainResourceId' does not exist.";
                $info = "$info Neither it nor its attachments will be sent, skip.";
                $this->logError($errors, $info);
                continue;
            }

            $envelopeName = $this->generateEnvelopeName($mainResource);

            if ($mainResource->isInMailevaShipping()) {
                $this->processMainResource($mainResource, $envelopeName, $documents, $errors);
            }

            $attachments = $this->attachmentRepository->getAttachmentsForMaileva($mainResource);

            foreach ($attachments as $attachment) {
                $this->processAttachment($attachment, $envelopeName, $documents, $errors);
            }
        }

        return ['documentByContactAfnor' => $documents, 'errors' => $errors];
    }

    /**
     * Formats a contact's AFNOR-compliant address as a string or returns an error array.
     * @param ContactInterface $contact The contact to be formatted into an AFNOR address.
     * @param MainResourceInterface|AttachmentInterface $resource The main resource or attachment
     *  associated with the contact.
     *
     * @return array|string Returns:
     *  - A formatted AFNOR address as a string when the contact's information meets the requirements.
     *  - An array with an `error` key (containing the reason as a string) if the contact does not meet criteria.
     *
     * Logging:
     *  - Warnings are logged when the method determines that the contact's address is invalid for sending.
     * @see MailevaAfnorAddressBuilder For full behavior logic
     *
     */
    private function prepareAfnorAddressString(
        ContactInterface $contact,
        MainResourceInterface|AttachmentInterface $resource,
    ): array|string {
        $resourceType = $resource instanceof MainResourceInterface ? 'MainResource' : 'Attachment';
        $chrono = !empty($resource->getChrono()) ? $resource->getChrono() : '';

        $address = $this->mailevaAfnorAddressBuilder->buildAddress($contact);

        if (!empty($address['error'] ?? null)) {
            $info = "$resourceType $chrono won't be send : {$address['error']} Skip.";
            $this->logger->warning($info);
            return ['error' => $info];
        }

        return $address;
    }

    private function processMainResource(
        MainResourceInterface $mainResource,
        string $envelopeName,
        array &$documents,
        array &$errors
    ): void {
        $resourceContacts = $this->resourceContactsRepository->getRecipientContactsFromMainResource($mainResource);

        try {
            $resourceFileInfo = $this->retrieveMainResourceFileFactory::create()->getResourceFile(
                $mainResource->getResId(),
                false
            );
        } catch (Exception $p) {
            $info = "MainResource '{$mainResource->getChrono()}' : {$p->getMessage()}";
            $info = "$info. Won't be send, skip.";
            $this->logError($errors, $info);
            return;
        }

        foreach ($resourceContacts as $resourceContact) {
            if ($resourceContact->getType() === ResourceContactType::CONTACT) {
                $this->processContactForMainResourceDocument(
                    $resourceContact,
                    $mainResource,
                    $envelopeName,
                    $resourceFileInfo->getFileContent(),
                    $documents,
                    $errors
                );
            }
        }
    }

    private function processAttachment(
        AttachmentInterface $attachment,
        string $envelopeName,
        array &$documents,
        array &$errors
    ): void {
        if (empty($attachment->getRecipient()) || $attachment->getRecipientType() !== 'contact') {
            $this->logError($errors, "Attachment '{$attachment->getChrono()}' won't be sent. Invalid recipient.");
            return;
        }

        $afnorAddress = $this->prepareAfnorAddressString($attachment->getRecipient(), $attachment);

        if (is_array($afnorAddress) && !empty($afnorAddress['error'])) {
            $errors[] = $afnorAddress['error'];
            return;
        }

        try {
            $fileInfo = $this->attachmentFileRetrieverFactory::create()->getById($attachment->getResId(), false);
            $fileContent = $this->fileSystemService->getFileContent($fileInfo['path']);
        } catch (Problem $p) {
            $this->logError($errors, "Attachment '{$attachment->getChrono()}' won't be sent. {$p->getMessage()}.");
            return;
        }

        $documents[$envelopeName][$afnorAddress][] = [
            'resource'    => $attachment,
            'fileContent' => $fileContent
        ];
    }

    private function processContactForMainResourceDocument(
        ResourceContactInterface $resourceContact,
        MainResourceInterface $mainResource,
        string $envelopeName,
        string $fileContent,
        array &$documents,
        array &$errors
    ): void {
        $afnorAddress = $this->prepareAfnorAddressString($resourceContact->getItem(), $mainResource);

        if (is_array($afnorAddress) && !empty($afnorAddress['error'])) {
            $errors[] = $afnorAddress['error'];
            return;
        }

        $documents[$envelopeName][$afnorAddress][] = [
            'resource'    => $mainResource,
            'fileContent' => $fileContent
        ];
    }

    private function generateEnvelopeName(MainResourceInterface $mainResource): string
    {
        $chrono = $mainResource->getChrono();
        $subject = $mainResource->getSubject();
        return $chrono || $subject
            ? trim(sprintf('%s - %s', $chrono ?? '', $subject ?? ''), ' -')
            : $this->environment->getUniqueId();
    }

    private function logError(array &$errors, string $message): void
    {
        $this->logger->warning($message);
        $errors[] = $message;
    }
}
