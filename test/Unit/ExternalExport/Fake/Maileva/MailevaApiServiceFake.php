<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Maileva Api Service Fake
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\ExternalExport\Fake\Maileva;

use MaarchCourrier\Core\Domain\Contact\Port\ContactInterface;
use MaarchCourrier\ExternalExport\Domain\Maileva\MailevaTemplate;
use MaarchCourrier\ExternalExport\Domain\Maileva\Port\MailevaApiServiceInterface;
use MaarchCourrier\ExternalExport\Domain\Maileva\Problem\MailevaApiCouldNotAddRecipientProblem;
use MaarchCourrier\ExternalExport\Domain\Maileva\Problem\MailevaApiCouldNotCreateDocumentProblem;
use MaarchCourrier\ExternalExport\Domain\Maileva\Problem\MailevaApiCouldNotCreateSendingProblem;
use MaarchCourrier\ExternalExport\Domain\Maileva\Problem\MailevaApiCouldNotDownloadDepositProofProblem;
use MaarchCourrier\ExternalExport\Domain\Maileva\Problem\MailevaApiCouldNotDownloadProofOfReceiptProblem;
use MaarchCourrier\ExternalExport\Domain\Maileva\Problem\MailevaApiCouldNotRetrieveSendersProblem;
use MaarchCourrier\ExternalExport\Domain\Maileva\Problem\MailevaApiCouldNotSetOptionsProblem;
use MaarchCourrier\ExternalExport\Domain\Maileva\Problem\MailevaApiUnableToDeleteSendingProblem;
use MaarchCourrier\ExternalExport\Domain\Maileva\Problem\MailevaApiUnableToSubmitSendingProblem;
use MaarchCourrier\ExternalExport\Domain\Maileva\Problem\MailevaCouldNotGetAuthTokenProblem;

class MailevaApiServiceFake implements MailevaApiServiceInterface
{
    public bool $isConfigSet = false;
    public bool $isUsingApiV4 = false;
    public bool $isUsingApiEre = false;
    public bool $couldFetchAuthToken = true;
    public bool $couldCreatSending = true;
    public bool $couldSetDocument = true;
    public bool $couldSetRecipient = true;
    public bool $couldSetOptions = true;
    public bool $couldSend = true;
    public bool $couldDeleteSending = true;
    public bool $couldRetrieveSenders = true;
    public bool $couldDownloadDepositProof = true;
    public bool $couldDownloadProofOfReceipt = true;

    public function setConfig(array $mailevaConfig, MailevaTemplate $template): void
    {
        $this->isConfigSet = true;
        if (str_contains(($template->getOptions()['sendMode'] ?? ''), 'digital_registered_mail')) {
            $this->isUsingApiV4 = true;
        }
        if (str_contains(($template->getOptions()['sendMode'] ?? ''), 'ere')) {
            $this->isUsingApiEre = true;
        }
    }

    /**
     * @return void
     * @throws MailevaCouldNotGetAuthTokenProblem
     */
    public function getAuthToken(): void
    {
        if (!$this->couldFetchAuthToken) {
            throw new MailevaCouldNotGetAuthTokenProblem('Api error test', 400);
        }
    }

    /**
     * @param array $body
     *
     * @return string
     * @throws MailevaApiCouldNotCreateSendingProblem
     */
    public function createSending(array $body): string
    {
        if (!$this->couldCreatSending) {
            throw new MailevaApiCouldNotCreateSendingProblem('Api error test', 400);
        }
        return 'sendingId';
    }

    /**
     * @param string $sendingId
     * @param string $resourceName
     * @param string $fileContent
     *
     * @return void
     * @throws MailevaApiCouldNotCreateDocumentProblem
     */
    public function setDocumentForSending(string $sendingId, string $resourceName, string $fileContent): void
    {
        if (!$this->couldSetDocument) {
            throw new MailevaApiCouldNotCreateDocumentProblem('Api error test', 400);
        }
    }

    /**
     * @param string $sendingId
     * @param ContactInterface $recipient
     *
     * @return string[]
     * @throws MailevaApiCouldNotAddRecipientProblem
     */
    public function setRecipientForSending(string $sendingId, ContactInterface $recipient): array
    {
        if (!$this->couldSetRecipient) {
            throw new MailevaApiCouldNotAddRecipientProblem('Api error test', 400);
        }
        return [
            'recipientId' => '1234-azerty',
        ];
    }

    /**
     * @param string $sendingId
     * @param array $options
     *
     * @return void
     * @throws MailevaApiCouldNotSetOptionsProblem
     */
    public function setSendingOptions(string $sendingId, array $options): void
    {
        if (!$this->couldSetOptions) {
            throw new MailevaApiCouldNotSetOptionsProblem('Api error test', 400);
        }
    }

    /**
     * @param string $sendingId
     *
     * @return void
     * @throws MailevaApiUnableToSubmitSendingProblem
     */
    public function send(string $sendingId): void
    {
        if (!$this->couldSend) {
            throw new MailevaApiUnableToSubmitSendingProblem('Api error test', 400);
        }
    }

    /**
     * Can delete a sending. Only sendings in draft status can be deleted.
     * @throws MailevaApiUnableToDeleteSendingProblem
     */
    public function deleteSending(string $sendingId): void
    {
        if (!$this->couldDeleteSending) {
            throw new MailevaApiUnableToDeleteSendingProblem($sendingId, 'Api error test', 400);
        }
    }

    /**
     * @return array[]
     * @throws MailevaApiCouldNotRetrieveSendersProblem
     */
    public function getEreSenders(): array
    {
        if (!$this->couldRetrieveSenders) {
            throw new MailevaApiCouldNotRetrieveSendersProblem('Api error test', 400);
        }

        return [
            [
                'id'           => '1234-azerty',
                'last_name'    => 'DUPONT',
                'first_name'   => 'Jessica',
                'legal_status' => 'PROFESSIONAL',
                'email'        => 'test1@azerty.com',
                'company_name' => 'MAARCH',
                'country'      => 'FR'

            ],
            [
                'id'           => '5678-qwerty',
                'last_name'    => 'MARTIN',
                'first_name'   => 'Jacques',
                'legal_status' => 'INDIVIDUAL',
                'email'        => 'test2@qwerty.com',
                'company_name' => '',
                'country'      => 'DE'
            ]
        ];
    }

    /**
     * @param string $sendingId
     * @param string $recipientId
     * @return array
     * @throws MailevaApiCouldNotDownloadDepositProofProblem
     */
    public function downloadDepositProof(string $sendingId, string $recipientId): array
    {
        if (!$this->couldDownloadDepositProof) {
            throw new MailevaApiCouldNotDownloadDepositProofProblem(
                'Impossible de télécharger la preuve de dépôt',
                500
            );
        }

        return [
            'response' => 'Contenu de la preuve de dépôt'
        ];
    }

    /**
     * @param string $sendingId
     * @param string $recipientId
     * @return string[]
     * @throws MailevaApiCouldNotDownloadProofOfReceiptProblem
     */
    public function downloadProofOfReceipt(string $sendingId, string $recipientId): array
    {
        if (!$this->couldDownloadProofOfReceipt) {
            throw new MailevaApiCouldNotDownloadProofOfReceiptProblem(
                'Impossible de télécharger la preuve de réception',
                500
            );
        }

        return [
            'response' => 'Contenu de la preuve de réception'
        ];
    }
}
