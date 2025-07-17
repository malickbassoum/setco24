<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Ixbus Get Natures Controller class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\ExternalSignatureBook\Infrastructure\Goodflag\Controller;

use MaarchCourrier\Core\Infrastructure\Configuration\ConfigurationRepository;
use MaarchCourrier\ExternalSignatureBook\Application\Goodflag\GoodflagRetrieveConfiguration;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagConfigNotFoundProblem;
use Slim\Psr7\Request;
use SrcCore\http\Response;

class GoodflagController
{
    /**
     * @param Request $request
     * @param Response $response
     * @return Response
     * @throws GoodflagConfigNotFoundProblem
     */
    public function getConfiguration(Request $request, Response $response): Response
    {
        $retrieveGoodflagConfiguration = (new GoodflagRetrieveConfiguration(
            new ConfigurationRepository()
        ))->execute();
        return $response->withJson($retrieveGoodflagConfiguration);
    }

    public function getTemplates(Request $request, Response $response): Response
    {
        return $response->withJson([]);
    }

    public function getTemplateById(Request $request, Response $response, array $args): Response
    {
        return $response->withJson([]);
    }
}
