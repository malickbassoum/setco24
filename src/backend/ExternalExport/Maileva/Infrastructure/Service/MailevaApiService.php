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
    public function fetchAuthToken(): array|bool
    {
        $data = [
            'grant_type' => 'password',
            'username'   => $this->shippingTemplateAccountId,
            'password'   => PasswordController::decrypt(['encryptedData' => $this->shippingTemplateAccountPwd])
        ];

        $body = http_build_query($data);

        $curlAuth = CurlModel::exec([
            'url' => "$this->connectionUri/auth/realms/services/protocol/openid-connect/token",
            'basicAuth' => ['user' => $this->clientId, 'password' => $this->clientSecret],
            'headers' => ['Content-Type: application/x-www-form-urlencoded'],
            'method' => 'POST',
            'body' => $body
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

    public function createSending(array $body): array
    {
        // TODO: Implement createSending() method.
    }

    public function setDocumentForSending(int $sendingId, string $fileContent): array
    {
        // TODO: Implement setDocumentForSending() method.
    }

    public function setRecipientForSending(int $sendingId, array $recipient): array
    {
        // TODO: Implement setRecipientForSending() method.
    }

    public function setSendingOptions(int $sendingId, array $options): array
    {
        // TODO: Implement setSendingOptions() method.
    }

    public function send(int $sendingId): array
    {
        // TODO: Implement send() method.
    }
}
