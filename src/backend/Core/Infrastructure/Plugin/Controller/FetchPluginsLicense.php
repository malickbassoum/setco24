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

use MaarchCourrier\Core\Application\Plugin\RetrievePluginLicense;
use MaarchCourrier\Core\Domain\Plugin\Problem\CouldNotFindPluginLicenseProblem;
use MaarchCourrier\Core\Infrastructure\Plugin\Service\PluginsManagerService;
use Slim\Psr7\Request;
use SrcCore\http\Response;

class FetchPluginsLicense
{
    /**
     * @param Request $request
     * @param Response $response
     *
     * @return Response
     * @throws CouldNotFindPluginLicenseProblem
     */
    public function getByName(Request $request, Response $response)
    {
        $queryParams = $request->getQueryParams();
        $pluginName = $queryParams['pluginName'] ?? null;

        $license = (new RetrievePluginLicense(
            new PluginsManagerService()
        ))->get($pluginName);

        return $response->withStatus(200)->withJson($license);
    }
}
