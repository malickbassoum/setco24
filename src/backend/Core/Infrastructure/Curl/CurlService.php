<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief CurlService class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Core\Infrastructure\Curl;

use MaarchCourrier\Core\Domain\Curl\CurlRequest;
use MaarchCourrier\Core\Domain\Curl\CurlResponse;
use MaarchCourrier\Core\Domain\Port\CurlServiceInterface;
use SrcCore\models\CurlModel;

class CurlService implements CurlServiceInterface
{
    public function call(CurlRequest $curlRequest): CurlRequest
    {
        $bearerAuth = empty($curlRequest->getAuthBearer()) ? null : ['token' => $curlRequest->getAuthBearer()];

        $params = [
            'url'        => $curlRequest->getUrl(),
            'method'     => $curlRequest->getMethod(),
            'headers'    => $curlRequest->getHeaders(),
            'basicAuth'  => $curlRequest->getBasicAuth(),
            'bearerAuth' => $bearerAuth,
            'body'       => http_build_query($curlRequest->getBody())
        ];

        $response = CurlModel::exec($params);

        if (!empty($response['response'])) {
            $responseContent = $response['response'];
        } elseif (!empty($response['errors'])) {
            $responseContent = ['errors' => $response['errors']];
        } else {
            $responseContent = $response['raw'];
        }

        $curlResponse = new CurlResponse($response['code'], $responseContent);
        $curlRequest->setCurlResponse($curlResponse);

        return $curlRequest;
    }
}
