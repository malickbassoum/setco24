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
use MaarchCourrier\Core\Domain\Attachment\Port\AttachmentInterface;
use MaarchCourrier\Core\Domain\Contact\Port\AfnorContactServiceInterface;
use MaarchCourrier\Core\Domain\Contact\Port\ContactRepositoryInterface;
use MaarchCourrier\Core\Domain\MainResource\Port\MainResourceInterface;
use MaarchCourrier\Core\Domain\MainResource\Problem\ResourceDoesNotExistProblem;
use MaarchCourrier\Core\Domain\Port\EnvironmentInterface;
use MaarchCourrier\Core\Domain\Problem\ParameterMustBeGreaterThanZeroException;
use MaarchCourrier\Core\Domain\User\Port\CurrentUserInterface;
use MaarchCourrier\DocumentStorage\Domain\Problem\DocServerDoesNotExistProblem;
use MaarchCourrier\DocumentStorage\Domain\Problem\DocumentFingerprintDoesNotMatchInDocServerProblem;
use MaarchCourrier\DocumentStorage\Domain\Problem\FileNotFoundInDocServerProblem;
use MaarchCourrier\ExternalExport\Domain\Maileva\Port\MailevaApiServiceInterface;
use MaarchCourrier\ExternalExport\Domain\Maileva\Port\MailevaTemplateRepositoryInterface;
use MaarchCourrier\ExternalExport\Domain\Maileva\Port\ShippingRepositoryInterface;
use MaarchCourrier\ExternalExport\Domain\Maileva\Problem\MailevaConfigNotFoundProblem;
use MaarchCourrier\ExternalExport\Domain\Maileva\Problem\MailevaEreSenderNotFoundInTemplateProblem;
use MaarchCourrier\ExternalExport\Domain\Maileva\Problem\MailevaIsDisabledProblem;
use MaarchCourrier\ExternalExport\Domain\Maileva\Problem\MailevaTemplateNotFoundProblem;
use MaarchCourrier\ExternalExport\Domain\Maileva\Shipping;
use MaarchCourrier\ExternalExport\Domain\Port\ExternalFieldUpdaterServiceInterface;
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
        private readonly EnvironmentInterface $environment,
        private readonly LoggerInterface $logger,
        private readonly MailevaConfiguration $mailevaConfiguration,
        private readonly MailevaTemplateRepositoryInterface $mailevaTemplateRepository,
        private readonly MailevaDocumentToSendPreparation $mailevaDocumentToSendPreparation,
        private readonly MailevaApiServiceInterface $mailevaApiService,
        private readonly AfnorContactServiceInterface $afnorContactService,
        private readonly ExternalFieldUpdaterServiceInterface $externalExportService,
        private readonly CurrentUserInterface $currentUser,
        private readonly ShippingRepositoryInterface $shippingRepository,
        private readonly MailevaShippingFeeCalculation $mailevaShippingFeeCalculation
    ) {
    }

    private function logWarning(array &$array, string $message, array $context = []): void
    {
        $this->logger->warning($message, $context);
        $array['warnings'][] = $message;
    }

    private function deleteSending(string $sendingId, array &$array): void
    {
        try {
            $this->mailevaApiService->deleteSending($sendingId);
        } catch (Exception $e) {
            $this->logWarning($array, $e->getMessage(), $e->getTrace());
        }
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
     *  - `warnings` (array<string>): An array of warning messages encountered during the process.
     *
     *  Workflow:
     *  - Retrieves the Maileva configuration and template by ID.
     *  - Prepares documents for sending, grouping them by contact's AFNOR-compliant address.
     *  - Authorizes the Maileva API and creates sending records for each document and recipient.
     *  - Uploads documents and assigns sending options (e.g., color printing, duplex printing).
     *  - Sends the finalized "sendings" to the Maileva service.
     *  - Logs warnings encountered during document preparation or while interacting with the Maileva API.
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
     *  - Catches problems (`Problem $p`) and appends their messages to the returned `warnings` array.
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

        $isRegisteredMail = false;
        $isEre = false;

        if (str_contains($template->getOptions()['sendMode'] ?? '', 'digital_registered_mail')) {
            $isRegisteredMail = true;
        } elseif (str_contains($template->getOptions()['sendMode'] ?? '', 'ere')) {
            $isEre = true;
            if (empty($template->getOptions()['senderId'] ?? null)) {
                throw new MailevaEreSenderNotFoundInTemplateProblem($template);
            }
        }

        $preparedDocuments = $this->mailevaDocumentToSendPreparation->prepareDocuments($data, $isEre);
        if (!empty($preparedDocuments['errors'] ?? null)) {
            $return['warnings'] = $preparedDocuments['errors'];
        }
        $documentsByContactAfnorByEnvelopeName = $preparedDocuments['documentByContact'];
        $recipientContactsFromPreparedDocuments = $preparedDocuments['contacts'];

        $this->mailevaApiService->setConfig($config, $template);

        $this->mailevaApiService->getAuthToken();

        $senderAddress = null;
        $isSenderAddressValid = false;

        if (!$isEre) {
            $senderAddress = $this->afnorContactService->getAfnorByCurrentUserPrimaryEntity($this->currentUser);
            // Checking the validity of $senderAddress
            $isSenderAddressValid = !(empty($senderAddress[1]) || empty($senderAddress[2]) ||
                empty($senderAddress[6]) ||
                !preg_match("/^\d{5}\s/", $senderAddress[6]));

            if (!$isSenderAddressValid) {
                $info = 'The Sender primary entity address is not filled enough. It won’t be added to all sendings.';
                $this->logWarning($return, $info);
                $senderAddress = null;
            }
        }

        foreach ($documentsByContactAfnorByEnvelopeName as $envelopeName => $recipientContacts) {
            foreach ($recipientContacts as $recipientContactId => $documents) {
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
                            'sender_country_code'   => 'FR',
                        ]);
                    }
                    if ($isRegisteredMail) {
                        $body['acknowledgement_of_receipt'] = $template->getOptions()['sendMode'] ==
                            'digital_registered_mail_with_AR';
                    } elseif ($isEre) {
                        $body = array_merge($body, [
                            'sender_id' => $template->getOptions()['senderId'],
                            'notification_language' => strtoupper($this->environment->getLanguageType())
                        ]);
                    }

                    $sendingId = $this->mailevaApiService->createSending($body);
                } catch (Exception $e) {
                    $this->logWarning($return, $e->getMessage(), $e->getTrace());
                    continue;
                }

                foreach ($documents as $document) {
                    try {
                        //Set document(s)
                        $resource = $document['resource'];
                        $resourceName = $resource instanceof MainResourceInterface
                            ? $resource->getSubject()
                            : $resource->getTitle();


                        $this->mailevaApiService->setDocumentForSending(
                            $sendingId,
                            $resourceName,
                            $document['fileContent']
                        );

                        $return['sendDocs'][$envelopeName][$sendingId]['resources'][] = $resource;
                    } catch (Exception $e) {
                        $this->logWarning($return, $e->getMessage(), $e->getTrace());
                        continue;
                    }
                }

                if (empty($return['sendDocs'][$envelopeName][$sendingId]['resources'] ?? [])) {
                    $this->logWarning(
                        $return,
                        _NO_DOCUMENTS_WERE_TRANSMITTED_TO_MAILEVA_,
                        ['envelopeName' => $envelopeName]
                    );
                    $this->deleteSending($sendingId, $return);
                    continue;
                }

                try {
                    //Set recipients
                    $recipientContact = $recipientContactsFromPreparedDocuments[$recipientContactId];
                    $recipientOfSending = $this->mailevaApiService->setRecipientForSending(
                        $sendingId,
                        $recipientContact
                    );
                    $return['sendDocs'][$envelopeName][$sendingId]['recipientOfSending'] = $recipientOfSending;
                    $return['sendDocs'][$envelopeName][$sendingId]['contactInfo'] = $recipientContact;

                    //Set any options
                    if (!$isEre) {
                        $body = [
                            'color_printing'         => in_array(
                                'color',
                                $template->getOptions()['shapingOptions'] ?? []
                            ),
                            'duplex_printing'        => in_array(
                                'duplexPrinting',
                                $template->getOptions()['shapingOptions'] ?? []
                            ),
                            'optional_address_sheet' => in_array(
                                'addressPage',
                                $template->getOptions()['shapingOptions'] ?? []
                            ),
                            'envelope_windows_type'  => in_array(
                                'envelopeWindowsType',
                                $template->getOptions()['shapingOptions'] ?? []
                            ),
                        ];
                        if (!$isRegisteredMail) {
                            $body['postage_type'] = strtoupper($template->getOptions()['sendMode'] ?? 'FAST');
                        }
                        if ($body['envelope_windows_type']) {
                            $body['envelope_windows_type'] = 'DOUBLE';
                        } else {
                            $body['envelope_windows_type'] = 'SIMPLE';
                        }
                        $this->mailevaApiService->setSendingOptions($sendingId, $body);
                    }

                    //Send to Maileva
                    $this->mailevaApiService->send($sendingId);
                } catch (Exception $e) {
                    $this->logWarning($return, $e->getMessage(), $e->getTrace());
                    $this->deleteSending($sendingId, $return);
                    unset($return['sendDocs'][$envelopeName][$sendingId]);
                    continue;
                }
            }
        }

        if (!empty($return['sendDocs'] ?? null)) {
            foreach ($return['sendDocs'] as $envelopeName => $sendingIds) {
                foreach ($sendingIds as $sendingId => $info) {
                    $sendDocs[$envelopeName][$sendingId] = $info['resources'] ?? [];

                    $fee = $this->mailevaShippingFeeCalculation->calculateTotalFee(
                        template: $template,
                        groupedMailings: $sendDocs
                    );
                    $sendDocs = [];

                    foreach ($info['resources'] as $resource) {
                        //Update the associative document with the sendingId
                        $this->externalExportService->updateExternalField(
                            'mailevaSendingId',
                            $sendingId,
                            $resource
                        );

                        //Create Shipping record in db
                        $theProcessingEntityOfMainDocument = match (true) {
                            $resource instanceof MainResourceInterface => $resource->getDestination(),
                            $resource instanceof AttachmentInterface => $resource->getDestinationFromMainResource(),
                            default => null
                        };

                        $shipping = (new Shipping())
                            ->setUser($this->currentUser->getCurrentUser())
                            ->setSendingId($sendingId)
                            ->setResource($resource)
                            ->setOptions($template->getOptions())
                            ->setFee($fee)
                            ->setRecipientEntity($theProcessingEntityOfMainDocument)
                            ->setAccountId($template->getAccount()['id'])
                            ->setRecipients(
                                [array_merge(['contactInfo' => $info['contactInfo']], $info['recipientOfSending'])]
                            )
                            ->setActionId($actionId);
                        $this->shippingRepository->create($shipping);
                    }
                }
            }
            unset($return['sendDocs']);
        }

        return $return;
    }
}
