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

namespace MaarchCourrier\ExternalExport\Application\Maileva;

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
use MaarchCourrier\ExternalExport\Domain\Maileva\Port\MailevaApiServiceInterface;
use MaarchCourrier\ExternalExport\Domain\Maileva\Port\MailevaTemplateRepositoryInterface;
use MaarchCourrier\ExternalExport\Domain\Maileva\Problem\MailevaConfigNotFoundProblem;
use MaarchCourrier\ExternalExport\Domain\Maileva\Problem\MailevaCouldNotGetAuthTokenProblem;
use MaarchCourrier\ExternalExport\Domain\Maileva\Problem\MailevaIsDisabledProblem;
use MaarchCourrier\ExternalExport\Domain\Maileva\Problem\MailevaTemplateNotFoundProblem;
use MaarchCourrier\ExternalExport\Domain\Port\ExternalExportServiceInterface;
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
        public readonly ExternalExportServiceInterface $externalExportService,
    ) {
    }

    /**
     * @param int $shippingTemplateId
     * @param array $data
     *
     * @return void
     * @throws AttachmentNotFoundProblem
     * @throws ConvertedResultException
     * @throws DocServerDoesNotExistProblem
     * @throws DocumentFingerprintDoesNotMatchInDocServerProblem
     * @throws FileNotFoundInDocServerProblem
     * @throws MailevaConfigNotFoundProblem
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

        $documentByContactAfnor = $this->prepareDocumentsToSend($data);

        $this->mailevaApiService->setConfig($config, $template);

        $result = $this->mailevaApiService->getAuthToken();

        //get entity address from current user
        $isRegisteredMail = false;
        if (str_contains($template->getOptions()['sendMode'], 'digital_registered_mail')) {
            $isRegisteredMail = true;
        }

        foreach ($documentByContactAfnor as $contactAfnorAdress => $documents) {
            foreach ($documents as $document) {
                //Create sending
                $body = [];
                if ($isRegisteredMail) {
                    $address = explode('|', $contactAfnorAdress);
                    $body = [
                        'acknowledgement_of_receipt' => $template->getOptions()['sendMode'] ==
                            'digital_registered_mail_with_AR',
                        "sender_address_line_1"      => $address[1] ?? null,
                        "sender_address_line_2"      => $address[2] ?? null,
                        "sender_address_line_3"      => $address[3] ?? null,
                        "sender_address_line_4"      => $address[4] ?? null,
                        "sender_address_line_5"      => $address[5] ?? null,
                        "sender_address_line_6"      => $address[6] ?? null,
                        "sender_country_code"        => "FR"
                    ];
                }

                //MainResource
                if (isset($document['resource']) && $document['resource'] instanceof MainResourceInterface) {
                    //TODO: Refacto body name because resource chrono, subject and title can be null or string
                    $sendingName = mb_strimwidth(
                        $document['resource']->getChrono() . ' - ' .
                        $document['resource']->getSubject(),
                        0,
                        255
                    );
                    $body['name'] = $sendingName;

                } elseif (isset($document['resource']) && $document['resource'] instanceof AttachmentInterface) {
                    //TODO: Refacto body name because resource chrono, subject and title can be null or string
                    $sendingName = mb_strimwidth(
                        $document['resource']->getChrono() . ' - ' .
                        $document['resource']->getTitle(),
                        0,
                        255
                    );
                    $body['name'] = $sendingName;

                }

                $sendingId = $this->mailevaApiService->createSending($body);

                //Send the document
                $fileName = explode('.', $document['resource']->getDocument()->getFileName())[0];
                $fileName = "$fileName.pdf";

                //MainResource
                if (isset($document['resource']) && $document['resource'] instanceof MainResourceInterface) {
                    $this->mailevaApiService->setDocumentForSending(
                        $sendingId,
                        $fileName,
                        $document['fileContent']
                    );
                } elseif (isset($document['resource']) && $document['resource'] instanceof AttachmentInterface) {
                    $this->mailevaApiService->setDocumentForSending(
                        $sendingId,
                        $fileName,
                        $document['fileContent']
                    );
                }

                //Set recipients
                $apiReturn = $this->mailevaApiService->setRecipientForSending(
                    $sendingId,
                    explode('|', $contactAfnorAdress)
                );

                //Set any options
                $body = [
                    'color_printing'         => in_array(
                        'color',
                        $template->getOptions()['shapingOptions']
                    ),
                    'duplex_printing'        => in_array(
                        'duplexPrinting',
                        $template->getOptions()['shapingOptions']
                    ),
                    'optional_address_sheet' => in_array(
                        'addressPage',
                        $template->getOptions()['shapingOptions']
                    ),
                    'envelope_windows_type'  => in_array(
                        'envelopeWindowsType',
                        $template->getOptions()['shapingOptions']
                    ),
                ];
                if (!$isRegisteredMail) {
                    $body['postage_type'] = strtoupper($template->getOptions()['sendMode']);
                }
                if ($body['envelope_windows_type']) {
                    $body['envelope_windows_type'] = 'DOUBLE';
                } else {
                    $body['envelope_windows_type'] = 'SIMPLE';
                }
                $this->mailevaApiService->setSendingOptions($sendingId, $body);


                //Send to Maileva
                $this->mailevaApiService->send($sendingId);


                //Update the associative document with the sendingId
                $this->externalExportService->updateExternalField(
                    'mailevaSendingId',
                    $sendingId,
                    $document['resource']
                );

                //Create Shipping record in db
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
