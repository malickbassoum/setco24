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

namespace MaarchCourrier\ExternalExport\Maileva\Infrastructure\Service;

use Exception;
use MaarchCourrier\ExternalExport\Maileva\Domain\Port\MailevaApiServiceInterface;
use Psr\Log\LoggerInterface;
use SrcCore\controllers\PasswordController;
use SrcCore\models\CurlModel;

class MailevaApiService implements MailevaApiServiceInterface
{
    private string $connectionUri;
    private int $shippingTemplateAccountId;
    private int $shippingTemplateAccountPwd;
    private string $clientId;
    private string $clientSecret;
    private string $token = '';
    private string $urlComplement = 'registered_mail/v4';

    public function __construct(private readonly LoggerInterface $logger)
    {
    }

    public function setConfig(array $mailevaConfig): void
    {
        $this->connectionUri = $mailevaConfig['connectionUri'];
        $this->shippingTemplateAccountId = $mailevaConfig['account']['id'];
        $this->shippingTemplateAccountPwd = $mailevaConfig['account']['password'];
        $this->clientId = $mailevaConfig['clientId'];
        $this->clientSecret = $mailevaConfig['clientSecret'];
    }

    /**
     * @throws Exception
     */
    public function getAuthToken(): array|bool
    {
        $data = [
            'grant_type' => 'password',
            'username'   => $this->shippingTemplateAccountId,
            'password'   => PasswordController::decrypt(['encryptedData' => $this->shippingTemplateAccountPwd])
        ];

        $body = http_build_query($data);

        $curlAuth = CurlModel::exec([
            'url'       => "$this->connectionUri/auth/realms/services/protocol/openid-connect/token",
            'basicAuth' => ['user' => $this->clientId, 'password' => $this->clientSecret],
            'headers'   => ['Content-Type: application/x-www-form-urlencoded'],
            'method'    => 'POST',
            'body'      => $body
        ]);

        if ($curlAuth['code'] != 200) {
            $this->logger->error(
                'Maileva authentication failed',
                ['httpCode' => $curlAuth['code'], 'errors' => $curlAuth['errors']]
            );
            return ['error' => $curlAuth['errors']];
        }

        $this->token = $curlAuth['response']['access_token'];

        return true;
    }

    /**
     * @throws Exception
     */
    public function createSending(array $body): array
    {
        if (empty($this->token)) {
            $auth = $this->getAuthToken();
            if ($auth !== true) {
                return $auth;
            }
        }

        $createSending = CurlModel::exec([
            'url'        => "{$this->connectionUri}/{$this->urlComplement}/sendings",
            'bearerAuth' => ['token' => $this->token],
            'headers'    => ['Content-Type: application/json'],
            'method'     => 'POST',
            'body'       => json_encode($body)
        ]);

        if ($createSending['code'] != 201) {
            $this->logger->error(
                'Maileva create sending failed',
                ['httpCode' => $createSending['code'], 'errors' => $createSending['errors']]
            );
            return ['error' => $createSending['errors']];
        }

        return $createSending['response'];
    }

    /**
     * @throws Exception
     */
    public function setDocumentForSending(int $sendingId, string $fileContent): array
    {
        if (empty($this->token)) {
            $auth = $this->getAuthToken();
            if ($auth !== true) {
                return $auth;
            }
        }

        $createDocument = CurlModel::exec([
            'url'           => "{$this->connectionUri}/{$this->urlComplement}/sendings/{$sendingId}/documents",
            'bearerAuth'    => ['token' => $this->token],
            'headers'       => ['Content-Type: application/pdf'],
            'method'        => 'POST',
            'multipartBody' => [
                'document' => [
                    'isFile'   => true,
                    'filename' => '',
                    'content'  => $fileContent,
                ],
                'metadata' => ['priority' => 1, 'name' => '']
            ]
        ]);

        if ($createDocument['code'] != 201) {
            $this->logger->error(
                'Maileva document creation failed',
                ['httpCode' => $createDocument['code'], 'errors' => $createDocument['errors']]
            );
            return ['error' => $createDocument['errors']];
        }

        return $createDocument['response'];
    }

    /**
     * @throws Exception
     */
    public function setRecipientForSending(int $sendingId, array $recipient): array
    {
        if (empty($this->token)) {
            $auth = $this->getAuthToken();
            if ($auth !== true) {
                return $auth;
            }
        }

        $createRecipient = CurlModel::exec([
            'url'        => "{$this->connectionUri}/{$this->urlComplement}/sendings/{$sendingId}/recipients",
            'bearerAuth' => ['token' => $this->token],
            'headers'    => ['Content-Type: application/json'],
            'method'     => 'POST',
            'body'       => json_encode($recipient)
        ]);

        if ($createRecipient['code'] != 201) {
            $this->logger->error(
                'Maileva recipient creation failed',
                ['httpCode' => $createRecipient['code'], 'errors' => $createRecipient['errors']]
            );
            return ['error' => $createRecipient['errors']];
        }

        return $createRecipient['response'];
    }

    /**
     * @throws Exception
     */
    public function setSendingOptions(int $sendingId, array $options): array
    {
        if (empty($this->token)) {
            $auth = $this->getAuthToken();
            if ($auth !== true) {
                return $auth;
            }
        }

        $setOptions = CurlModel::exec([
            'url'     => "{$this->connectionUri}/{$this->urlComplement}/sendings/{$sendingId}",
            'headers' => ['Authorization: Bearer ' . $this->token, 'Content-Type: application/json'],
            'method'  => 'PATCH',
            'body'    => json_encode($options)
        ]);

        if ($setOptions['code'] != 201) {
            $this->logger->error(
                'Maileva options modification failed',
                ['httpCode' => $setOptions['code'], 'errors' => $setOptions['errors']]
            );
            return ['error' => $setOptions['errors']];
        }

        return $setOptions['response'];
    }

    /**
     * @throws Exception
     */
    public function send(int $sendingId): array
    {
        if (empty($this->token)) {
            $auth = $this->getAuthToken();
            if ($auth !== true) {
                return $auth;
            }
        }

        $submit = CurlModel::exec([
            'url'        => "{$this->connectionUri}/{$this->urlComplement}/sendings/{$sendingId}/submit",
            'bearerAuth' => ['token' => $this->token],
            'headers'    => ['Content-Type: application/json'],
            'method'     => 'POST',
        ]);

        if ($submit['code'] != 200) {
            $this->logger->error(
                'Maileva submit failed',
                ['httpCode' => $submit['code'], 'errors' => $submit['errors']]
            );
            return ['error' => $submit['errors']];
        }

        return $submit['response'];
    }
}
