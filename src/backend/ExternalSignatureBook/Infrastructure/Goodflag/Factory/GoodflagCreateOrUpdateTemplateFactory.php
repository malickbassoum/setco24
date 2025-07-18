<?php

namespace MaarchCourrier\ExternalSignatureBook\Infrastructure\Goodflag\Factory;

use MaarchCourrier\Core\Infrastructure\Configuration\ConfigurationRepository;
use MaarchCourrier\ExternalSignatureBook\Application\Goodflag\GoodflagCreateTemplate;
use MaarchCourrier\ExternalSignatureBook\Application\Goodflag\GoodflagGetConsentPages;
use MaarchCourrier\ExternalSignatureBook\Application\Goodflag\GoodflagGetSignatureProfiles;
use MaarchCourrier\ExternalSignatureBook\Application\Goodflag\GoodflagRetrieveConfiguration;
use MaarchCourrier\ExternalSignatureBook\Application\Goodflag\GoodflagUpdateTemplate;
use MaarchCourrier\ExternalSignatureBook\Infrastructure\Goodflag\Service\GoodflagApiService;
use SrcCore\controllers\LogsController;
use SrcCore\models\CoreConfigModel;

class GoodflagCreateOrUpdateTemplateFactory
{
    public static function create(string $mode): GoodflagCreateTemplate|GoodflagUpdateTemplate
    {
        $configurationRepository = new ConfigurationRepository();
        $logConfig = LogsController::getLogConfig();
        $logTypeInfo = LogsController::getLogType('logTechnique');

        $logger = LogsController::initMonologLogger(
            $logConfig,
            $logTypeInfo,
            false,
            CoreConfigModel::getCustomId()
        );

        $goodflagRetrieveConfiguration = new GoodflagRetrieveConfiguration($configurationRepository);
        $goodflagApiService = new GoodflagApiService($logger);

        $getSignaturesProfiles = new GoodflagGetSignatureProfiles(
            $goodflagRetrieveConfiguration,
            $goodflagApiService
        );

        $getConsentPages = new GoodflagGetConsentPages(
            $goodflagRetrieveConfiguration,
            $goodflagApiService
        );

        if ($mode === 'create') {
            return new GoodflagCreateTemplate(
                $configurationRepository,
                $getSignaturesProfiles,
                $getConsentPages
            );
        } else {
            return new GoodflagUpdateTemplate(
                $configurationRepository,
                $getSignaturesProfiles,
                $getConsentPages
            );
        }
    }
}
