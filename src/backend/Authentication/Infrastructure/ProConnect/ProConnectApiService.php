<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief ProConnect Api Service
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Authentication\Infrastructure\ProConnect;

use Exception;
use MaarchCourrier\Authentication\Domain\ProConnect\Port\ProConnectApiServiceInterface;
use MaarchCourrier\Authentication\Domain\ProConnect\Problem\ProConnectCouldGenerateTokenProblem;
use Psr\Log\LoggerInterface;
use SrcCore\controllers\PasswordController;
use SrcCore\models\CoreConfigModel;
use SrcCore\models\CurlModel;

class ProConnectApiService implements ProConnectApiServiceInterface
{
    private string $connectionUrl;
    private string $clientId;
    private string $clientSecret;
    private ?string $authenticationCode = null;
    private ?string $accessToken = null;
    private ?string $idToken = null;

    public function __construct(private readonly LoggerInterface $logger)
    {
    }

    /**
     * @param  array  $proConnectConfig
     * @param  string  $authenticationCode
     * @return void
     * @throws Exception
     */
    public function setConfig(array $proConnectConfig, string $authenticationCode): void
    {
        $this->connectionUrl = $proConnectConfig['connectionUrl'];
        $this->clientId = PasswordController::decrypt(['encryptedData' => $proConnectConfig['clientId']]);
        $this->clientSecret = PasswordController::decrypt(['encryptedData' => $proConnectConfig['clientSecret']]);
    }

    /**
     * @return void
     * @throws ProConnectCouldGenerateTokenProblem
     * @throws Exception
     */
    public function generateToken(): void
    {
        $data = [
            'grant_type'    => 'authorization_code',
            'client_id'     => $this->clientId,
            'client_secret' => $this->clientSecret,
            'redirect_uri'  => CoreConfigModel::getApplicationUrl() . "/dist/#/login",
            'code'          => $this->authenticationCode
        ];

        $body = http_build_query($data);

        $curlResponse = CurlModel::exec([
            'url'     => "https://$this->connectionUrl/api/v2/token",
            'headers' => ['Content-Type: application/x-www-form-urlencoded'],
            'method'  => 'POST',
            'body'    => $body
        ]);

        if ($curlResponse['code'] != 200) {
            $this->logger->error(
                'ProConnect authentication failed',
                ['httpCode' => $curlResponse['code'], 'errors' => $curlResponse['errors']]
            );

            throw new ProConnectCouldGenerateTokenProblem($curlResponse['errors'], $curlResponse['code']);
        }

        $this->accessToken = $curlResponse['response']['access_token'];
        $this->idToken = $curlResponse['response']['id_token'];
    }

    public function isTokenValid(): bool
    {
        return true;
    }

    public function getUserInfos(): array
    {
        // TODO: Implement getUserInfos() method.
        return [];
    }
}
