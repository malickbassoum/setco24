<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Fetch Plugin License By Name class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Core\Infrastructure\Plugin\Controller;

use MaarchCourrier\Core\Application\Plugin\RetrievePlugin;
use MaarchCourrier\Core\Infrastructure\Environment;
use MaarchCourrier\Core\Infrastructure\Plugin\Service\PluginsManagerService;
use Slim\Psr7\Request;
use SrcCore\http\Response;

class FetchPlugins
{
    /**
     * @param Request $request
     * @param Response $response
     *
     * @return Response
     */
    public function getById(Request $request, Response $response)
    {
        $queryParams = $request->getQueryParams();
        $pluginName = $queryParams['pluginId'] ?? null;

        $license = (new RetrievePlugin(
            new Environment(),
            new PluginsManagerService()
        ))->get($pluginName);

        return $response->withStatus(200)->withJson($license);
    }
}
