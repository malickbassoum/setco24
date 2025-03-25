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

use MaarchCourrier\Core\Domain\Attachment\AttachmentNotFoundProblem;
use MaarchCourrier\Core\Domain\Attachment\Port\AttachmentFileRetrieverFactoryInterface;
use MaarchCourrier\Core\Domain\Attachment\Port\AttachmentInterface;
use MaarchCourrier\Core\Domain\Attachment\Port\AttachmentRepositoryInterface;
use MaarchCourrier\Core\Domain\Contact\Port\ContactInterface;
use MaarchCourrier\Core\Domain\Contact\Port\ContactServiceInterface;
use MaarchCourrier\Core\Domain\MainResource\Port\MainResourceInterface;
use MaarchCourrier\Core\Domain\MainResource\Port\MainResourceRepositoryInterface;
use MaarchCourrier\Core\Domain\MainResource\Port\ResourceContactsRepositoryInterface;
use MaarchCourrier\Core\Domain\MainResource\Port\RetrieveMainResourceFileFactoryInterface;
use MaarchCourrier\Core\Domain\MainResource\Problem\ResourceDoesNotExistProblem;
use MaarchCourrier\Core\Domain\MainResource\ResourceContactType;
use MaarchCourrier\Core\Domain\Problem\ParameterMustBeGreaterThanZeroException;
use MaarchCourrier\DocumentStorage\Domain\Port\FileSystemServiceInterface;
use MaarchCourrier\DocumentStorage\Domain\Problem\DocServerDoesNotExistProblem;
use MaarchCourrier\DocumentStorage\Domain\Problem\DocumentFingerprintDoesNotMatchInDocServerProblem;
use MaarchCourrier\DocumentStorage\Domain\Problem\FileNotFoundInDocServerProblem;
use MaarchCourrier\ExternalExport\Maileva\Domain\Port\MailevaApiServiceInterface;
use MaarchCourrier\ExternalExport\Maileva\Domain\Port\MailevaTemplateRepositoryInterface;
use MaarchCourrier\ExternalExport\Maileva\Domain\Problem\MailevaConfigNotFoundProblem;
use MaarchCourrier\ExternalExport\Maileva\Domain\Problem\MailevaCouldNotGetAuthTokenProblem;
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
        public readonly MainResourceRepositoryInterface $mainResourceRepository,
        public readonly ResourceContactsRepositoryInterface $resourceContactsRepository,
        public readonly RetrieveMainResourceFileFactoryInterface $retrieveMainResourceFileFactory,
        public readonly AttachmentRepositoryInterface $attachmentRepository,
        public readonly AttachmentFileRetrieverFactoryInterface $attachmentFileRetrieverFactory,
        public readonly ContactServiceInterface $contactService,
        public readonly FileSystemServiceInterface $fileSystemService,
        public readonly MailevaApiServiceInterface $mailevaApiService,
    ) {
    }

    /**
     * @throws AttachmentNotFoundProblem
     * @throws ConvertedResultException
     * @throws DocServerDoesNotExistProblem
     * @throws DocumentFingerprintDoesNotMatchInDocServerProblem
     * @throws FileNotFoundInDocServerProblem
     * @throws MailevaConfigNotFoundProblem
     * @throws MailevaCouldNotGetAuthTokenProblem
     * @throws MailevaIsDisabledProblem
     * @throws MailevaTemplateNotFoundProblem
     * @throws ParameterMustBeGreaterThanZeroException
     * @throws ResourceDocserverDoesNotExistException
     * @throws ResourceDoesNotExistException
     * @throws ResourceDoesNotExistProblem
     * @throws ResourceFailedToGetDocumentFromDocserverException
     * @throws ResourceFingerPrintDoesNotMatchException
     * @throws ResourceHasNoFileException
     * @throws ResourceNotFoundInDocserverException
     */
    public function send(int $shippingTemplateId, array $data): void
    {
        $config = $this->mailevaConfiguration->getMailevaConfiguration();
        $template = $this->mailevaTemplateRepository->getById($shippingTemplateId);
        if ($template === null) {
            throw new MailevaTemplateNotFoundProblem();
        }

        $documents = $this->prepareDocumentsToSend($data);

        $this->mailevaApiService->setConfig($config);

        $result = $this->mailevaApiService->getAuthToken();
        if (!empty($result['error'])) {
            throw new MailevaCouldNotGetAuthTokenProblem($result['error']);
        }

        //get entity address from current user
        $isRegisteredMail = false;
        if (str_contains($template->getOptions()['sendMode'], 'digital_registered_mail')) {
            $isRegisteredMail = true;
        }

        foreach ($documents as $contact => $document) {
            //MainDocument
            if (isset($document['resource']) && $document['resource'] instanceof MainResourceInterface) {
                $sendingName = mb_strimwidth(
                    $document['resource']->getChrono() . ' - ' .
                    $document['resource']->getSubject(),
                    0,
                    255
                );

                if ($isRegisteredMail) {
                    $body = [
                        'name'                       => $sendingName,
                        'acknowledgement_of_receipt' => $template->getOptions()['sendMode'] ==
                            'digital_registered_mail_with_AR',
                        "sender_address_line_1"      => $addressEntity[1] ?? null,
                        "sender_address_line_2"      => $addressEntity[2] ?? null,
                        "sender_address_line_3"      => $addressEntity[3] ?? null,
                        "sender_address_line_4"      => $addressEntity[4] ?? null,
                        "sender_address_line_5"      => $addressEntity[5] ?? null,
                        "sender_address_line_6"      => $addressEntity[6] ?? null,
                        "sender_country_code"        => "FR"
                    ];
                } else {
                    $body = [
                        'name' => $sendingName
                    ];
                }

                $createSending = $this->mailevaApiService->createSending($body);
            } else {
                // Attachments
            }
        }

        exit(1);
    }

    /**
     * @throws ConvertedResultException
     * @throws ParameterMustBeGreaterThanZeroException
     * @throws ResourceDocserverDoesNotExistException
     * @throws ResourceDoesNotExistException
     * @throws ResourceDoesNotExistProblem
     * @throws ResourceFailedToGetDocumentFromDocserverException
     * @throws ResourceFingerPrintDoesNotMatchException
     * @throws ResourceHasNoFileException
     * @throws ResourceNotFoundInDocserverException
     * @throws AttachmentNotFoundProblem
     * @throws DocServerDoesNotExistProblem
     * @throws DocumentFingerprintDoesNotMatchInDocServerProblem
     * @throws FileNotFoundInDocServerProblem
     */
    private function prepareDocumentsToSend(array $mainResourceIds): array
    {
        $documents = [];

        foreach ($mainResourceIds as $mainResourceId) {
            $mainResource = $this->mainResourceRepository->getMainResourceByResId($mainResourceId);
            if ($mainResource === null) {
                throw new ResourceDoesNotExistProblem();
            }

            if ($mainResource->isInMailevaShipping()) {
                $resourceContacts = $this->resourceContactsRepository->getRecipientContactsFromMainResource(
                    $mainResource
                );

                $resourceFileInfo = ($this->retrieveMainResourceFileFactory::create())
                    ->getResourceFile($mainResource->getResId(), false);

                foreach ($resourceContacts as $resourceContact) {
                    if ($resourceContact->getType() === ResourceContactType::CONTACT) {
                        $afnorAddress = $this->formatAfnorAddressForAString(
                            $resourceContact->getItem(),
                            $mainResource
                        );

                        if ($afnorAddress != null) {
                            $documents[$afnorAddress][] = [
                                'resource'    => $mainResource,
                                'fileContent' => $resourceFileInfo->getFileContent()
                            ];
                        }
                    }
                }
            }

            $attachments = $this->attachmentRepository->getAttachmentsForMaileva($mainResource);

            foreach ($attachments as $attachment) {
                if (empty($attachment->getRecipient()) || $attachment->getRecipientType() !== 'contact') {
                    $this->logger->warning('Attachment recipient is not assigned or not a contact');
                    $this->logger->warning("Attachment '{$attachment->getChrono()}' wont be send, skip. ");
                    continue;
                }

                $afnorAddress = $this->formatAfnorAddressForAString(
                    $attachment->getRecipient(),
                    $mainResource
                );
                if ($afnorAddress == null) {
                    continue;
                }

                $attachmentFileRetriever = $this->attachmentFileRetrieverFactory::create();
                $fileInfo = $attachmentFileRetriever->getById($attachment->getResId(), false);
                $fileContent = $this->fileSystemService->getFileContent($fileInfo['path']);
                $documents[$afnorAddress][] = [
                    'resource'    => $attachment,
                    'fileContent' => $fileContent
                ];
            }
        }

        return $documents;
    }

    private function formatAfnorAddressForAString(
        ContactInterface $contact,
        MainResourceInterface|AttachmentInterface $resource,
    ): ?string {
        $resourceType = $resource instanceof MainResourceInterface ? 'MainResource' : 'Attachment';
        $chrono = !empty($resource->getChrono()) ? $resource->getChrono() : '';

        if (
            empty($contact->getAddressCountry()) &&
            strtoupper(trim($contact->getAddressCountry())) !== 'FRANCE'
        ) {
            $this->logger->warning('Contact country is not France');
            $this->logger->warning("$resourceType $chrono wont be send, skip. ");
            return null;
        }

        $afnorAddress = $this->contactService->getAfnor($contact);
        if (
            (empty($afnorAddress[1]) && empty($afnorAddress[2])) || empty($afnorAddress[6]) ||
            !preg_match("/^\d{5}\s/", $afnorAddress[6])
        ) {
            $this->logger->warning("Contact is not fill enough for current resource");
            $this->logger->warning("$resourceType $chrono wont be send, skip. ");
            return null;
        }

        return implode('|', $afnorAddress);
    }
}
