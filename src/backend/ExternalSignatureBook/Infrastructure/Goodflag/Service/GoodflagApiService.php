<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Goodflag Api Service class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\ExternalSignatureBook\Infrastructure\Goodflag\Service;

use MaarchCourrier\Core\Domain\Port\CurlErrorInterface;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Port\GoodflagApiServiceInterface;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Port\GoodflagConfigInterface;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Port\GoodflagInstanceConfigInterface;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagApiCouldNotRetrieveSignatureProfilesProblem;
use Psr\Log\LoggerInterface;
use SrcCore\models\CurlModel;

class GoodflagApiService implements GoodflagApiServiceInterface
{
    private GoodflagConfigInterface $goodflagConfig;
    private ?GoodflagInstanceConfigInterface $goodflagInstanceConfig;

    /**
     * @param LoggerInterface $logger
     */
    public function __construct(private readonly LoggerInterface $logger)
    {

    }

    /**
     * @param GoodflagConfigInterface $goodflagConfig
     * @param GoodflagInstanceConfigInterface|null $goodflagInstanceConfig
     * @return void
     */
    public function setConfig(
        GoodflagConfigInterface $goodflagConfig,
        ?GoodflagInstanceConfigInterface $goodflagInstanceConfig = null
    ): void {
        $this->goodflagConfig = $goodflagConfig;
        $this->goodflagInstanceConfig = $goodflagInstanceConfig;
    }

    /**
     * @param GoodflagConfigInterface $goodflagConfig
     * @return CurlErrorInterface|array
     * @throws GoodflagApiCouldNotRetrieveSignatureProfilesProblem
     */
    public function retrieveSignatureProfiles(GoodflagConfigInterface $goodflagConfig): CurlErrorInterface|array
    {
        $curlResponse = CurlModel::exec([
            'url'        => $this->goodflagConfig->getUrl() . "/api/signatureProfiles",
            'bearerAuth' => ['token' => $this->goodflagConfig->getAccessToken()],
            'headers'    => ['Content-Type: application/json'],
            'method'     => 'GET'
        ]);

        if ($curlResponse['code'] != 200) {
            $this->logger->error(
                '[Goodflag API] Retrieve signature profiles failed',
                ['httpCode' => $curlResponse['code'], 'errors' => $curlResponse['errors']]
            );
            throw new GoodflagApiCouldNotRetrieveSignatureProfilesProblem(
                $curlResponse['errors'],
                $curlResponse['code']
            );
        }

        return $curlResponse['response']['items'];
    }

    public function retrieveConsentPages(GoodflagConfigInterface $goodflagConfig): CurlErrorInterface|array
    {
        $curlResponse = CurlModel::exec([
            'url'        => $this->goodflagConfig->getUrl() . "/api/consentPages",
            'bearerAuth' => ['token' => $this->goodflagConfig->getAccessToken()],
            'headers'    => ['Content-Type: application/json'],
            'method'     => 'GET'
        ]);

        if ($curlResponse['code'] != 200) {
            $this->logger->error(
                '[Goodflag API] Retrieve consent pages failed',
                ['httpCode' => $curlResponse['code'], 'errors' => $curlResponse['errors']]
            );
            throw new GoodflagApiCouldNotRetrieveSignatureProfilesProblem(
                $curlResponse['errors'],
                $curlResponse['code']
            );
        }

        return $curlResponse['response']['items'];
    }
}
