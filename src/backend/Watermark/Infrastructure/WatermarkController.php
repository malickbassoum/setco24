<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Watermark Controller
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Watermark\Infrastructure;

use MaarchCourrier\Authorization\Infrastructure\PrivilegeChecker;
use MaarchCourrier\Core\Infrastructure\Configuration\ConfigurationRepository;
use MaarchCourrier\User\Infrastructure\CurrentUserInformations;
use MaarchCourrier\Watermark\Application\CreateOrUpdateWatermarkConfiguration;
use MaarchCourrier\Watermark\Application\RetrieveWatermarkConfiguration;
use Slim\Psr7\Request;
use Slim\Psr7\Response;

class WatermarkController
{
    public function getWatermarkConfiguration(Request $request, Response $response): Response
    {
        $result = (new RetrieveWatermarkConfiguration(
            new PrivilegeChecker(),
            new CurrentUserInformations(),
            new ConfigurationRepository()
        ))->get();

        return $response->withJson($result);
    }

    public function updateWatermarkConfiguration(Request $request, Response $response): Response
    {
        $body = $request->getParsedBody();

        (new CreateOrUpdateWatermarkConfiguration(
            new PrivilegeChecker(),
            new CurrentUserInformations(),
            new ConfigurationRepository()
        ))->execute($body);

        return $response->withStatus(204);
    }
}