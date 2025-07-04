<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Maileva Api Service
 * @author dev@maarch.org
 */

namespace MaarchCourrier\ExternalExport\Infrastructure\Maileva\Service;

use Exception;
use MaarchCourrier\ExternalExport\Domain\Maileva\MailevaTemplate;
use MaarchCourrier\ExternalExport\Domain\Maileva\Port\MailevaApiServiceInterface;
use MaarchCourrier\ExternalExport\Domain\Maileva\Problem\MailevaApiCouldNotAddRecipientProblem;
use MaarchCourrier\ExternalExport\Domain\Maileva\Problem\MailevaApiCouldNotCreateDocumentProblem;
use MaarchCourrier\ExternalExport\Domain\Maileva\Problem\MailevaApiCouldNotCreateSendingProblem;
use MaarchCourrier\ExternalExport\Domain\Maileva\Problem\MailevaApiCouldNotRetrieveSendersProblem;
use MaarchCourrier\ExternalExport\Domain\Maileva\Problem\MailevaApiCouldNotSetOptionsProblem;
use MaarchCourrier\ExternalExport\Domain\Maileva\Problem\MailevaApiUnableToDeleteSendingProblem;
use MaarchCourrier\ExternalExport\Domain\Maileva\Problem\MailevaApiUnableToSubmitSendingProblem;
use MaarchCourrier\ExternalExport\Domain\Maileva\Problem\MailevaCouldNotGetAuthTokenProblem;
use Psr\Log\LoggerInterface;
use SrcCore\controllers\PasswordController;
use SrcCore\models\CurlModel;
use SrcCore\models\TextFormatModel;

class MailevaApiService implements MailevaApiServiceInterface
{
    private string $connectionUri;
    private string $clientId;
    private string $clientSecret;
    private MailevaTemplate $template;
    private string $token = '';
    private string $baseApiUri;
    private string $urlComplement = 'mail/v2';
    private int $documentPosition = 1;

    public function __construct(private readonly LoggerInterface $logger)
    {
    }

    public function setConfig(array $mailevaConfig, ?MailevaTemplate $template): void
    {
        $this->connectionUri = $mailevaConfig['connectionUri'];
        $this->clientId = $mailevaConfig['clientId'];
        $this->clientSecret = $mailevaConfig['clientSecret'];
        $this->baseApiUri = $mailevaConfig['uri'];

        if (!empty($template)) {
            $this->template = $template;

            if (str_contains($template->getOptions()['sendMode'] ?? '', 'digital_registered_mail')) {
                $this->urlComplement = 'registered_mail/v4';
            }
        }
    }

    /**
     * @throws MailevaCouldNotGetAuthTokenProblem
     * @throws Exception
     */
    public function getAuthToken(?string $accountId = null, ?string $accountPassword = null): void
    {
        if (!empty($this->template)) {
            $accountId = $this->template->getAccount()['id'];
            $accountPassword = PasswordController::decrypt([
                'encryptedData' => $this->template->getAccount()['password']
            ]);
        }

        $data = [
            'grant_type' => 'password',
            'username'   => $accountId,
            'password'   => $accountPassword,
        ];

        $body = http_build_query($data);

        $curlResponse = CurlModel::exec([
            'url'       => "$this->connectionUri/auth/realms/services/protocol/openid-connect/token",
            'basicAuth' => ['user' => $this->clientId, 'password' => $this->clientSecret],
            'headers'   => ['Content-Type: application/x-www-form-urlencoded'],
            'method'    => 'POST',
            'body'      => $body
        ]);

        if ($curlResponse['code'] != 200) {
            $this->logger->error(
                'Maileva authentication failed',
                ['httpCode' => $curlResponse['code'], 'errors' => $curlResponse['errors']]
            );
            throw new MailevaCouldNotGetAuthTokenProblem($curlResponse['errors'], $curlResponse['code']);
        }

        $this->token = $curlResponse['response']['access_token'];
    }

    /**
     * @throws MailevaApiCouldNotCreateSendingProblem
     * @throws MailevaCouldNotGetAuthTokenProblem
     * @throws Exception
     */
    public function createSending(array $body): string
    {
        if (empty($this->token)) {
            $this->getAuthToken();
        }

        $curlResponse = CurlModel::exec([
            'url'        => "$this->baseApiUri/$this->urlComplement/sendings",
            'bearerAuth' => ['token' => $this->token],
            'headers'    => ['Content-Type: application/json'],
            'method'     => 'POST',
            'body'       => json_encode($body)
        ]);

        if ($curlResponse['code'] != 201) {
            $this->logger->error(
                'Maileva create sending failed',
                ['httpCode' => $curlResponse['code'], 'errors' => $curlResponse['errors']]
            );
            throw new MailevaApiCouldNotCreateSendingProblem($curlResponse['errors'], $curlResponse['code']);
        }

        return $curlResponse['response']['id'];
    }

    /**
     * @throws MailevaApiCouldNotCreateDocumentProblem
     * @throws MailevaCouldNotGetAuthTokenProblem
     * @throws Exception
     */
    public function setDocumentForSending(string $sendingId, string $resourceName, string $fileContent): void
    {
        if (empty($this->token)) {
            $this->getAuthToken();
        }

        $filename = TextFormatModel::formatFilename(['filename' => $resourceName]);

        $curlResponse = CurlModel::exec([
            'url'           => "$this->baseApiUri/$this->urlComplement/sendings/$sendingId/documents",
            'bearerAuth'    => ['token' => $this->token],
            'method'        => 'POST',
            'multipartBody' => [
                'document' => [
                    'isFile'   => true,
                    'filename' => "$filename.pdf",
                    'content'  => $fileContent,
                ],
                'metadata' => ['priority' => $this->documentPosition, 'name' => $resourceName]
            ]
        ]);
        $this->documentPosition++;

        if ($curlResponse['code'] != 201) {
            $errors = $curlResponse['errors'] ?? '';
            if ($curlResponse['code'] == 400) {
                foreach ($curlResponse['response']['errors'] as $error) {
                    $errors = "$errors. {$error['code']} : {$error['message']}.";
                }
            }

            $this->logger->error(
                'Maileva document creation failed',
                [
                    'httpCode' => $curlResponse['code'],
                    'errors'   => [$curlResponse['errors'] ?? [], $curlResponse['response']['errors'] ?? []]
                ]
            );
            throw new MailevaApiCouldNotCreateDocumentProblem($errors, $curlResponse['code']);
        }
    }

    /**
     * @return array
     *  ['recipientId' => "Recipient id", 'acknowledgement_of_receipt_url' => "acknowledgement url of recipient"]
     *
     * @throws MailevaApiCouldNotAddRecipientProblem
     * @throws MailevaCouldNotGetAuthTokenProblem
     * @throws Exception
     */
    public function setRecipientForSending(string $sendingId, array $recipient): array
    {
        if (empty($this->token)) {
            $this->getAuthToken();
        }

        $curlResponse = CurlModel::exec([
            'url'        => "$this->baseApiUri/$this->urlComplement/sendings/$sendingId/recipients",
            'bearerAuth' => ['token' => $this->token],
            'headers'    => ['Content-Type: application/json'],
            'method'     => 'POST',
            'body'       => json_encode([
                "address_line_1" => $recipient[1],
                "address_line_2" => $recipient[2],
                "address_line_3" => $recipient[3],
                "address_line_4" => $recipient[4],
                "address_line_5" => $recipient[5],
                "address_line_6" => $recipient[6],
                "country_code"   => 'FR'
            ])
        ]);

        if ($curlResponse['code'] != 201) {
            $this->logger->error(
                'Maileva recipient creation failed',
                ['httpCode' => $curlResponse['code'], 'errors' => $curlResponse['errors']]
            );
            throw new MailevaApiCouldNotAddRecipientProblem($curlResponse['errors'], $curlResponse['code']);
        }

        return [
            'recipientId'                    => $curlResponse['response']['id'],
            'acknowledgement_of_receipt_url' => $curlResponse['response']['acknowledgement_of_receipt_url'] ?? null
        ];
    }

    /**
     * @throws MailevaApiCouldNotSetOptionsProblem
     * @throws MailevaCouldNotGetAuthTokenProblem
     * @throws Exception
     */
    public function setSendingOptions(string $sendingId, array $options): void
    {
        if (empty($this->token)) {
            $this->getAuthToken();
        }

        $curlResponse = CurlModel::exec([
            'url'     => "$this->baseApiUri/$this->urlComplement/sendings/$sendingId",
            'headers' => ['Authorization: Bearer ' . $this->token, 'Content-Type: application/json'],
            'method'  => 'PATCH',
            'body'    => json_encode($options)
        ]);

        if ($curlResponse['code'] != 200) {
            $this->logger->error(
                'Maileva options modification failed',
                ['httpCode' => $curlResponse['code'], 'errors' => $curlResponse['errors']]
            );
            throw new MailevaApiCouldNotSetOptionsProblem($curlResponse['errors'], $curlResponse['code']);
        }
    }

    /**
     * @throws MailevaApiUnableToSubmitSendingProblem
     * @throws MailevaCouldNotGetAuthTokenProblem
     * @throws Exception
     */
    public function send(string $sendingId): void
    {
        if (empty($this->token)) {
            $this->getAuthToken();
        }

        $curlResponse = CurlModel::exec([
            'url'        => "$this->baseApiUri/$this->urlComplement/sendings/$sendingId/submit",
            'bearerAuth' => ['token' => $this->token],
            'headers'    => ['Content-Type: application/json'],
            'method'     => 'POST',
        ]);

        if ($curlResponse['code'] != 200) {
            $this->logger->error(
                'Maileva submit sending failed',
                ['httpCode' => $curlResponse['code'], 'errors' => $curlResponse['errors']]
            );
            throw new MailevaApiUnableToSubmitSendingProblem($curlResponse['errors'], $curlResponse['code']);
        }
    }

    /**
     * Can delete a sending. Only sendings in draft status can be deleted.
     *
     * @throws MailevaCouldNotGetAuthTokenProblem
     * @throws MailevaApiUnableToDeleteSendingProblem
     * @throws Exception
     */
    public function deleteSending(string $sendingId): void
    {
        if (empty($this->token)) {
            $this->getAuthToken();
        }

        $curlResponse = CurlModel::exec([
            'url'        => "$this->baseApiUri/$this->urlComplement/sendings/$sendingId",
            'bearerAuth' => ['token' => $this->token],
            'headers'    => ['Content-Type: application/json'],
            'method'     => 'DELETE',
        ]);

        if ($curlResponse['code'] != 200) {
            $errors = $curlResponse['errors'] ?? '';
            if ($curlResponse['code'] == 400) {
                foreach ($curlResponse['response']['errors'] as $error) {
                    $errors = "$errors. {$error['code']} : {$error['message']}.";
                }
            }

            $this->logger->error(
                'Maileva delete sending failed',
                ['httpCode' => $curlResponse['code'], 'errors' => $curlResponse['errors']]
            );
            throw new MailevaApiUnableToDeleteSendingProblem(
                $sendingId,
                $curlResponse['errors'],
                $curlResponse['code']
            );
        }
    }

    /**
     * @return array
     * @throws MailevaCouldNotGetAuthTokenProblem
     * @throws Exception
     */
    public function getEreSenders(): array
    {
        if (empty($this->token)) {
            $this->getAuthToken();
        }

        $curlResponse = CurlModel::exec([
            'url'        => "$this->baseApiUri/electronic_mail_emitter/v1/senders?start_index=1&count=20",
            'bearerAuth' => ['token' => $this->token],
            'headers'    => ['Content-Type: application/json'],
            'method'     => 'GET',
        ]);

        if ($curlResponse['code'] != 200) {
            $errors = $curlResponse['errors'] ?? '';
            if ($curlResponse['code'] == 400) {
                foreach ($curlResponse['response']['errors'] as $error) {
                    $errors = "$errors. {$error['code']} : {$error['message']}.";
                }
            }

            $this->logger->error(
                'Maileva delete sending failed',
                ['httpCode' => $curlResponse['code'], 'errors' => $curlResponse['errors']]
            );
            throw new MailevaApiCouldNotRetrieveSendersProblem(
                $curlResponse['errors'],
                $curlResponse['code']
            );
        } else {
            return $curlResponse['response']['senders'] ?? [];
        }
    }
}
