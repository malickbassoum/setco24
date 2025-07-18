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
use MaarchCourrier\ExternalSignatureBook\Application\Goodflag\GoodflagGetConsentPages;
use MaarchCourrier\ExternalSignatureBook\Application\Goodflag\GoodflagGetSignatureProfiles;
use MaarchCourrier\ExternalSignatureBook\Application\Goodflag\GoodflagRetrieveConfiguration;
use MaarchCourrier\ExternalSignatureBook\Application\Goodflag\GoodflagUpdateConfiguration;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagConfigNotFoundProblem;
use MaarchCourrier\ExternalSignatureBook\Infrastructure\Goodflag\Service\GoodflagApiService;
use Slim\Psr7\Request;
use SrcCore\controllers\LogsController;
use SrcCore\http\Response;
use SrcCore\models\CoreConfigModel;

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
        ))->retrieveAccountConfiguration();
        return $response->withJson($retrieveGoodflagConfiguration);
    }

    public function updateConfiguration(Request $request, Response $response): Response
    {
        $body = $request->getParsedBody();
        if (!empty($body)) {
            (new GoodflagUpdateConfiguration(
                new ConfigurationRepository()
            ))->execute($body);
        }

        return $response->withStatus(204);
    }

    /**
     * @param Request $request
     * @param Response $response
     * @return Response
     * @throws GoodflagConfigNotFoundProblem
     */
    public function getTemplates(Request $request, Response $response): Response
    {
        $retrieveGoodflagTemplates = (new GoodflagRetrieveConfiguration(
            new ConfigurationRepository()
        ))->retrieveListTemplates();
        return $response->withJson($retrieveGoodflagTemplates);
    }

    public function getTemplateById(Request $request, Response $response, array $args): Response
    {
        return $response->withJson([]);
    }

    /**
     * @param Request $request
     * @param Response $response
     * @return Response
     * @throws GoodflagConfigNotFoundProblem
     */
    public function getConsentPages(Request $request, Response $response): Response
    {
        $logConfig = LogsController::getLogConfig();
        $logTypeInfo = LogsController::getLogType('logTechnique');

        $logger = LogsController::initMonologLogger(
            $logConfig,
            $logTypeInfo,
            false,
            CoreConfigModel::getCustomId()
        );

        $retrieveGoodflagConsentPages = (new GoodflagGetConsentPages(
            new GoodflagRetrieveConfiguration(new ConfigurationRepository()),
            new GoodflagApiService($logger)
        ))->execute();
        return $response->withJson($retrieveGoodflagConsentPages);
    }

    /**
     * @param Request $request
     * @param Response $response
     * @return Response
     * @throws GoodflagConfigNotFoundProblem
     */
    public function getSignatureProfiles(Request $request, Response $response): Response
    {
        $logConfig = LogsController::getLogConfig();
        $logTypeInfo = LogsController::getLogType('logTechnique');

        $logger = LogsController::initMonologLogger(
            $logConfig,
            $logTypeInfo,
            false,
            CoreConfigModel::getCustomId()
        );

        $retrieveGoodflagSignatureProfiles = (new GoodflagGetSignatureProfiles(
            new GoodflagRetrieveConfiguration(new ConfigurationRepository()),
            new GoodflagApiService($logger)
        ))->execute();
        return $response->withJson($retrieveGoodflagSignatureProfiles);
    }
}
