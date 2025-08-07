<?php

namespace MaarchCourrier\ExternalSignatureBook\Infrastructure\Goodflag\Factory;

use MaarchCourrier\Attachment\Infrastructure\Repository\AttachmentRepository;
use MaarchCourrier\Contact\Infrastructure\Repository\ContactRepository;
use MaarchCourrier\Core\Infrastructure\Configuration\ConfigurationRepository;
use MaarchCourrier\Entity\Infrastructure\Repository\EntityRepository;
use MaarchCourrier\ExternalSignatureBook\Application\Goodflag\GoodflagRetrieveConfiguration;
use MaarchCourrier\ExternalSignatureBook\Application\Goodflag\GoodflagSendDocumentToSign;
use MaarchCourrier\ExternalSignatureBook\Infrastructure\Goodflag\Service\GoodflagApiService;
use MaarchCourrier\MainResource\Infrastructure\Repository\MainResourceRepository;
use MaarchCourrier\Template\Infrastructure\Repository\TemplateRepository;
use MaarchCourrier\User\Infrastructure\Repository\UserRepository;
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

        $templateRepository = new TemplateRepository();
        $userRepository = new UserRepository();
        $mainResourceRepository = new MainResourceRepository(
            $userRepository,
            $templateRepository,
            new EntityRepository()
        );
        $attachmentRepository = new AttachmentRepository(
            $userRepository,
            $mainResourceRepository,
            $templateRepository,
            new ContactRepository()
        );

        return new GoodflagSendDocumentToSign(
            $goodflagRetrieveConfiguration,
            $goodflagApiService,
            $mainResourceRepository,
            $attachmentRepository
        );
    }
}
