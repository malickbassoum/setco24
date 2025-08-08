<?php

namespace MaarchCourrier\ExternalSignatureBook\Infrastructure\Goodflag\Factory;

use MaarchCourrier\Attachment\Infrastructure\Factory\AttachmentFileRetrieverFactory;

use MaarchCourrier\Core\Infrastructure\Configuration\ConfigurationRepository;
use MaarchCourrier\ExternalSignatureBook\Application\Goodflag\GoodflagRetrieveConfiguration;
use MaarchCourrier\ExternalSignatureBook\Application\Goodflag\GoodflagSendDocumentToSign;
use MaarchCourrier\ExternalSignatureBook\Infrastructure\Goodflag\Service\GoodflagApiService;
use MaarchCourrier\MainResource\Infrastructure\Factory\RetrieveMainResourceFileFactory;
use SrcCore\controllers\LogsController;
use SrcCore\models\CoreConfigModel;

class GoodflagSendTocumentToSignFactory
{
    public static function create(): GoodflagSendDocumentToSign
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

        return new GoodflagSendDocumentToSign(
            $goodflagRetrieveConfiguration,
            $goodflagApiService,
            new RetrieveMainResourceFileFactory(),
            new AttachmentFileRetrieverFactory()
        );
    }
}
