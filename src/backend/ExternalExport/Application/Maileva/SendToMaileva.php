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

use Exception;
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
use MaarchCourrier\Core\Domain\Port\EnvironmentInterface;
use MaarchCourrier\Core\Domain\Problem\ParameterMustBeGreaterThanZeroException;
use MaarchCourrier\Core\Domain\Problem\Problem;
use MaarchCourrier\Core\Domain\User\Port\CurrentUserInterface;
use MaarchCourrier\DocumentStorage\Domain\Port\FileSystemServiceInterface;
use MaarchCourrier\DocumentStorage\Domain\Problem\DocServerDoesNotExistProblem;
use MaarchCourrier\DocumentStorage\Domain\Problem\DocumentFingerprintDoesNotMatchInDocServerProblem;
use MaarchCourrier\DocumentStorage\Domain\Problem\FileNotFoundInDocServerProblem;
use MaarchCourrier\ExternalExport\Domain\Maileva\Port\MailevaApiServiceInterface;
use MaarchCourrier\ExternalExport\Domain\Maileva\Port\MailevaTemplateRepositoryInterface;
use MaarchCourrier\ExternalExport\Domain\Maileva\Port\ShippingRepositoryInterface;
use MaarchCourrier\ExternalExport\Domain\Maileva\Problem\MailevaConfigNotFoundProblem;
use MaarchCourrier\ExternalExport\Domain\Maileva\Problem\MailevaIsDisabledProblem;
use MaarchCourrier\ExternalExport\Domain\Maileva\Problem\MailevaTemplateNotFoundProblem;
use MaarchCourrier\ExternalExport\Domain\Maileva\Shipping;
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
        public readonly EnvironmentInterface $environment,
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
        public readonly CurrentUserInterface $currentUser,
        public readonly ShippingRepositoryInterface $shippingRepository
    ) {
    }

    /**
     * Processes and sends documents via the Maileva API based on the given action, template, and data.
     * Handles the creation of sending records, document uploads, recipient assignments, and shipping options.
     *
     * @param int $actionId
     * @param int $shippingTemplateId
     * @param array $data
     *
     * @return array Returns an associative array with the following keys:
     *  - `errors` (array<string>): An array of error messages encountered during the process.
     *
     *  Workflow:
     *  - Retrieves the Maileva configuration and template by ID.
     *  - Prepares documents for sending, grouping them by contact's AFNOR-compliant address.
     *  - Authorizes the Maileva API and creates sending records for each document and recipient.
     *  - Uploads documents and assigns sending options (e.g., color printing, duplex printing).
     *  - Sends the finalized "sendings" to the Maileva service.
     *  - Logs errors encountered during document preparation or while interacting with the Maileva API.
     *
     *  Process Details:
     *  - **Document Preparation**: Groups documents by recipient's AFNOR address.
     * Logs and skips invalid address configurations.
     *  - **Sending Creation**: Constructs sending configurations based on template and recipient data.
     *  - **Shipping Record**: Creates local database records for tracking shipping details,
     * user, recipient, account, and fees.
     *
     *  Problems:
     *  - May throw problems indirectly through sub-methods
     * (e.g., if Maileva API authentication or sending creation fails).
     *  - Catches problems (`Problem $p`) and appends their messages to the returned `errors` array.
     *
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
     * @throws Exception
     */
    public function send(int $actionId, int $shippingTemplateId, array $data): array
    {
        $return = [];
        $config = $this->mailevaConfiguration->getMailevaConfiguration();
        $template = $this->mailevaTemplateRepository->getById($shippingTemplateId);
        if ($template === null) {
            throw new MailevaTemplateNotFoundProblem();
        }

        $preparedDocuments = $this->prepareDocumentsToSend($data);
        if (!empty($preparedDocuments['errors'] ?? null)) {
            $return['errors'] = $preparedDocuments['errors'];
        }
        $documentsByContactAfnorByEnvelopeName = $preparedDocuments['documentByContactAfnor'];

        $this->mailevaApiService->setConfig($config, $template);

        $this->mailevaApiService->getAuthToken();

        $isRegisteredMail = false;
        if (str_contains($template->getOptions()['sendMode'], 'digital_registered_mail')) {
            $isRegisteredMail = true;
        }

        $senderAddress = $this->contactService->getAfnorByCurrentUserPrimaryEntity($this->currentUser);
        // Checking the validity of $senderAddress
        $isSenderAddressValid = isset($senderAddress[1], $senderAddress[2], $senderAddress[6]) &&
            preg_match("/^\d{5}\s/", $senderAddress[6]);

        if (!$isSenderAddressValid) {
            $this->logger->warning('The Sender primary entity address is not filled enough.');
            $this->logger->warning('It won’t be added to all sendings.');
            $senderAddress = null;
        }

        foreach ($documentsByContactAfnorByEnvelopeName as $envelopeName => $recipientContacts) {
            foreach ($recipientContacts as $recipientContactAfnorAddress => $documents) {
                try {
                    //Create sending
                    $body = [
                        'name' => mb_strimwidth($envelopeName, 0, 255)
                    ];
                    if ($isSenderAddressValid) {
                        $body = array_merge($body, [
                            'sender_address_line_1' => $senderAddress[1] ?? null,
                            'sender_address_line_2' => $senderAddress[2] ?? null,
                            'sender_address_line_3' => $senderAddress[3] ?? null,
                            'sender_address_line_4' => $senderAddress[4] ?? null,
                            'sender_address_line_5' => $senderAddress[5] ?? null,
                            'sender_address_line_6' => $senderAddress[6] ?? null,
                            'sender_country_code' => 'FR',
                        ]);
                    }
                    if ($isRegisteredMail) {
                        $body['acknowledgement_of_receipt'] = $template->getOptions()['sendMode'] ==
                            'digital_registered_mail_with_AR';
                    }

                    $sendingId = $this->mailevaApiService->createSending($body);
                } catch (Exception $e) {
                    $return['errors'][] = $e->getMessage();
                    continue;
                }

                foreach ($documents as $document) {
                    try {
                        //Send the document
                        $resource = $document['resource'];
                        $resourceName = $resource instanceof MainResourceInterface
                            ? $resource->getSubject()
                            : $resource->getTitle();


                        $this->mailevaApiService->setDocumentForSending(
                            $sendingId,
                            $resourceName,
                            $document['fileContent']
                        );

                        $return['setDocuments'][$sendingId]['resources'][] = $resource;
                    } catch (Exception $e) {
                        $return['errors'][] = $e->getMessage();
                        continue;
                    }
                }

                try {
                    //Set recipients
                    $recipientOfSending = $this->mailevaApiService->setRecipientForSending(
                        $sendingId,
                        explode('|', $recipientContactAfnorAddress)
                    );
                    $return['setDocuments'][$sendingId]['recipientOfSending'] = $recipientOfSending;
                    $return['setDocuments'][$sendingId]['contactAfnorAddress'] = $recipientContactAfnorAddress;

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
                } catch (Exception $e) {
                    $return['errors'][] = $e->getMessage();
                    unset($return['setDocuments'][$sendingId]);
                    continue;
                }
            }
        }

        foreach ($return['setDocuments'] as $sendingId => $info) {
            foreach ($info['resources'] as $resource) {
                //Update the associative document with the sendingId
                $this->externalExportService->updateExternalField(
                    'mailevaSendingId',
                    $sendingId,
                    $resource
                );

                //Create Shipping record in db
                $theProcessingEntityOfMainDocument = $resource instanceof MainResourceInterface ?
                    $resource->getDestination() : $resource->getDestinationFromMainResource();

                $shipping = (new Shipping())
                    ->setUser($this->currentUser->getCurrentUser())
                    ->setSendingId($sendingId)
                    ->setResource($resource)
                    ->setOptions($template->getOptions())
                    ->setFee(0) // TODO : Calculate the shipping fee
                    ->setRecipientEntity($theProcessingEntityOfMainDocument)
                    ->setAccountId($template->getAccount()['id'])
                    ->setRecipients(
                        array_merge(explode('|', $info['contactAfnorAddress']), $info['recipientOfSending'])
                    )
                    ->setActionId($actionId);
                $this->shippingRepository->create($shipping);
            }
        }
        unset($return['setDocuments']);

        return $return;
    }

    /**
     * Prepares the documents and records errors associated with each main resource to be sent.
     *
     * @param array $mainResourceIds List of main resource IDs to process.
     *
     * @return array Returns an array with the following structure:
     *  - `documentByContactAfnor`:
     *      Key: AFNOR address (string),
     *      Value: List of elements containing:
     *          - `resource`: The main resource or attachment object.
     *          - `fileContent`: The file content associated with the resource.
     *  - `errors`: List of errors encountered, represented as strings.
     *
     * @throws ConvertedResultException
     * @throws ResourceDocserverDoesNotExistException
     * @throws ResourceDoesNotExistException
     * @throws ResourceFailedToGetDocumentFromDocserverException
     * @throws ResourceFingerPrintDoesNotMatchException
     * @throws ResourceHasNoFileException
     * @throws ResourceNotFoundInDocserverException
     */
    private function prepareDocumentsToSend(array $mainResourceIds): array
    {
        $errors = [];
        $documents = [];

        foreach ($mainResourceIds as $mainResourceId) {
            $mainResource = $this->mainResourceRepository->getMainResourceByResId($mainResourceId);
            if ($mainResource === null) {
                $info = "The MainResource id '$mainResourceId' does not exist.";
                $info = "$info Neither it nor its attachments will be sent, skip.";
                $this->logger->warning($info);
                $errors[] = $info;
                continue;
            }

            $envelopeName = $mainResource->getChrono() || $mainResource->getSubject()
                ? trim(sprintf('%s - %s', $mainResource->getChrono() ?? '', $mainResource->getSubject() ?? ''), ' -')
                : $this->environment->getUniqueId();


            if ($mainResource->isInMailevaShipping()) {
                $resourceContacts = $this->resourceContactsRepository->getRecipientContactsFromMainResource(
                    $mainResource
                );

                try {
                    $resourceFileInfo = ($this->retrieveMainResourceFileFactory::create())
                        ->getResourceFile($mainResource->getResId(), false);
                } catch (Problem $p) {
                    $info = "MainResource '{$mainResource->getChrono()}' : {$p->getMessage()}";
                    $info = "$info. Won't be send, skip.";
                    $this->logger->warning($info);
                    $errors[] = $info;
                    continue;
                }

                foreach ($resourceContacts as $resourceContact) {
                    if ($resourceContact->getType() === ResourceContactType::CONTACT) {
                        $afnorAddress = $this->prepareAfnorAddressString(
                            $resourceContact->getItem(),
                            $mainResource
                        );

                        if (gettype($afnorAddress) === 'array' && !empty($afnorAddress['error'])) {
                            $errors[] = $afnorAddress['error'];
                            continue;
                        }

                        $documents[$envelopeName][$afnorAddress][] = [
                            'resource'    => $mainResource,
                            'fileContent' => $resourceFileInfo->getFileContent()
                        ];
                    }
                }
            }

            $attachments = $this->attachmentRepository->getAttachmentsForMaileva($mainResource);

            foreach ($attachments as $attachment) {
                if (empty($attachment->getRecipient()) || $attachment->getRecipientType() !== 'contact') {
                    $info = "Attachment '{$attachment->getChrono()}' won't be send.";
                    $info = "$info Attachment recipient is not assigned or not a contact. Skip.";
                    $this->logger->warning($info);
                    $errors[] = $info;
                    continue;
                }

                $afnorAddress = $this->prepareAfnorAddressString(
                    $attachment->getRecipient(),
                    $attachment
                );
                if (gettype($afnorAddress) === 'array' && !empty($afnorAddress['error'])) {
                    $errors[] = $afnorAddress['error'];
                    continue;
                }

                try {
                    $attachmentFileRetriever = $this->attachmentFileRetrieverFactory::create();
                    $fileInfo = $attachmentFileRetriever->getById($attachment->getResId(), false);
                    $fileContent = $this->fileSystemService->getFileContent($fileInfo['path']);
                } catch (Problem $p) {
                    $info = "Attachment '{$attachment->getChrono()}' won't be send.";
                    $info = "$info {$p->getMessage()}. Skip";
                    $this->logger->warning($info);
                    $errors[] = $info;
                    continue;
                }

                $documents[$envelopeName][$afnorAddress][] = [
                    'resource'    => $attachment,
                    'fileContent' => $fileContent
                ];
            }
        }

        return ['documentByContactAfnor' => $documents, 'errors' => $errors];
    }

    /**
     * Formats a contact's AFNOR-compliant address as a string or returns an error array.
     *
     * @param ContactInterface $contact The contact to be formatted into an AFNOR address.
     * @param MainResourceInterface|AttachmentInterface $resource The main resource or attachment
     *  associated with the contact.
     *
     * @return array|string Returns:
     *  - A formatted AFNOR address as a string when the contact's information meets the requirements.
     *  - An array with an `error` key (containing the reason as a string) if the contact does not meet criteria.
     *
     * Behavior:
     *  - If the contact's country is not France (`addressCountry` attribute is empty or not "France"),
     *  an error is returned.
     *  - If the AFNOR address is incomplete (missing required fields like postal code, etc.), an error is returned.
     *  - Valid AFNOR address values are concatenated using a "|" delimiter and returned as a string.
     *
     * Logging:
     *  - Warnings are logged when the method determines that the contact's address is invalid for sending.
     */
    private function prepareAfnorAddressString(
        ContactInterface $contact,
        MainResourceInterface|AttachmentInterface $resource,
    ): array|string {
        $resourceType = $resource instanceof MainResourceInterface ? 'MainResource' : 'Attachment';
        $chrono = !empty($resource->getChrono()) ? $resource->getChrono() : '';

        if (
            empty($contact->getAddressCountry()) &&
            strtoupper(trim($contact->getAddressCountry())) !== 'FRANCE'
        ) {
            $info = "$resourceType $chrono won't be send, contact country is not in France. Skip.";
            $this->logger->warning($info);
            return ['error' => $info];
        }

        $afnorAddress = $this->contactService->getAfnor($contact);
        if (
            (empty($afnorAddress[1]) && empty($afnorAddress[2])) || empty($afnorAddress[6]) ||
            !preg_match("/^\d{5}\s/", $afnorAddress[6])
        ) {
            $info = "$resourceType $chrono won't be send, contact is not fill enough for current resource. Skip.";
            $this->logger->warning($info);
            return ['error' => $info];
        }

        return implode('|', $afnorAddress);
    }
}
