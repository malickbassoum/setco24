<?php

/**
 * Copyright Maarch since 2008 under license GPLv3.
 * See the LICENSE.txt file in the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief ProConnect Api Service
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Authentication\Infrastructure\ProConnect;

use Exception;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use MaarchCourrier\Authentication\Domain\ProConnect\Port\ProConnectApiServiceInterface;
use MaarchCourrier\Authentication\Domain\ProConnect\Problem\ProConnectCouldNotGenerateTokenProblem;
use MaarchCourrier\Authentication\Domain\ProConnect\Problem\ProConnectCouldNotRetrieveUserInfosProblem;
use Psr\Log\LoggerInterface;
use SrcCore\controllers\PasswordController;
use SrcCore\models\CoreConfigModel;
use SrcCore\models\CurlModel;
use stdClass;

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
     * @param array $proConnectConfig
     * @param string $authenticationCode
     * @return void
     * @throws Exception
     */
    public function setConfig(array $proConnectConfig, string $authenticationCode): void
    {
        $this->connectionUrl = $proConnectConfig['connectionUrl'];
        $this->clientId = PasswordController::decrypt(['encryptedData' => $proConnectConfig['clientId']]);
        $this->clientSecret = PasswordController::decrypt(['encryptedData' => $proConnectConfig['clientSecret']]);
        $this->authenticationCode = $authenticationCode;
    }

    /**
     * @return void
     * @throws ProConnectCouldNotGenerateTokenProblem
     * @throws Exception
     */
    public function generateToken(): void
    {
        $data = [
            'grant_type'    => 'authorization_code',
            'client_id'     => $this->clientId,
            'client_secret' => $this->clientSecret,
            'redirect_uri'  => CoreConfigModel::getApplicationUrl() . "/dist/index.html",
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

            throw new ProConnectCouldNotGenerateTokenProblem($curlResponse['errors'], $curlResponse['code']);
        }

        $this->accessToken = $curlResponse['response']['access_token'];
        $this->idToken = $curlResponse['response']['id_token'];
    }

    /**
     * @return bool
     */
    public function isTokenValid(): bool
    {
        $headers = new stdClass();
        $headers->headers = ['RS256'];
        $encryptKey = CoreConfigModel::getEncryptKey();
        $key = new Key($encryptKey, 'RS256');

        try {
            $jwt = JWT::decode($this->accessToken, $key, $headers);
        } catch (Exception) {
            return false;
        }

        return true;
    }

    /**
     * @return array
     * @throws ProConnectCouldNotRetrieveUserInfosProblem
     * @throws Exception
     */
    public function getUserInfos(): array
    {
        $curlResponse = CurlModel::exec([
            'url'        => "https://$this->connectionUrl/api/v2/userinfo",
            'bearerAuth' => ['token' => $this->accessToken],
            'headers'    => ['Content-Type: application/json'],
            'method'     => 'GET',
        ]);

        if ($curlResponse['code'] != 200) {
            $this->logger->error(
                'ProConnect authentication failed',
                ['httpCode' => $curlResponse['code'], 'errors' => $curlResponse['errors']]
            );

            throw new ProConnectCouldNotRetrieveUserInfosProblem($curlResponse['errors'], $curlResponse['code']);
        }

        return $curlResponse['response'];
    }
}
