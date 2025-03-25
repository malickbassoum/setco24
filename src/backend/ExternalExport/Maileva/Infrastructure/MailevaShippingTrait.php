<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Maileva Shipping Trait
 * @author dev@maarch.org
 */

namespace MaarchCourrier\ExternalExport\Maileva\Infrastructure;

use Exception;
use MaarchCourrier\Attachment\Infrastructure\Factory\AttachmentFileRetrieverFactory;
use MaarchCourrier\Attachment\Infrastructure\Repository\AttachmentRepository;
use MaarchCourrier\Contact\Infrastructure\Repository\ContactRepository;
use MaarchCourrier\Contact\Infrastructure\Service\ContactService;
use MaarchCourrier\Core\Domain\Attachment\AttachmentNotFoundProblem;
use MaarchCourrier\Core\Domain\MainResource\Problem\ResourceDoesNotExistProblem;
use MaarchCourrier\Core\Domain\Problem\ParameterMustBeGreaterThanZeroException;
use MaarchCourrier\Core\Infrastructure\Configuration\ConfigurationRepository;
use MaarchCourrier\DocumentStorage\Domain\Problem\DocServerDoesNotExistProblem;
use MaarchCourrier\DocumentStorage\Domain\Problem\DocumentFingerprintDoesNotMatchInDocServerProblem;
use MaarchCourrier\DocumentStorage\Domain\Problem\FileNotFoundInDocServerProblem;
use MaarchCourrier\DocumentStorage\Infrastructure\Service\FileSystemService;
use MaarchCourrier\ExternalExport\Maileva\Application\MailevaConfiguration;
use MaarchCourrier\ExternalExport\Maileva\Application\SendToMaileva;
use MaarchCourrier\ExternalExport\Maileva\Domain\Problem\MailevaConfigNotFoundProblem;
use MaarchCourrier\ExternalExport\Maileva\Domain\Problem\MailevaCouldNotGetAuthTokenProblem;
use MaarchCourrier\ExternalExport\Maileva\Domain\Problem\MailevaIsDisabledProblem;
use MaarchCourrier\ExternalExport\Maileva\Domain\Problem\MailevaTemplateNotFoundProblem;
use MaarchCourrier\ExternalExport\Maileva\Infrastructure\Repository\MailevaTemplateRepository;
use MaarchCourrier\ExternalExport\Maileva\Infrastructure\Service\MailevaApiService;
use MaarchCourrier\MainResource\Infrastructure\Factory\RetrieveMainResourceFileFactory;
use MaarchCourrier\MainResource\Infrastructure\Repository\MainResourceRepository;
use MaarchCourrier\MainResource\Infrastructure\Repository\ResourceContactsRepository;
use MaarchCourrier\Template\Infrastructure\Repository\TemplateRepository;
use MaarchCourrier\User\Infrastructure\Repository\UserRepository;
use Resource\Domain\Exceptions\ConvertedResultException;
use Resource\Domain\Exceptions\ResourceDocserverDoesNotExistException;
use Resource\Domain\Exceptions\ResourceDoesNotExistException;
use Resource\Domain\Exceptions\ResourceFailedToGetDocumentFromDocserverException;
use Resource\Domain\Exceptions\ResourceFingerPrintDoesNotMatchException;
use Resource\Domain\Exceptions\ResourceHasNoFileException;
use Resource\Domain\Exceptions\ResourceNotFoundInDocserverException;
use SrcCore\controllers\LogsController;
use SrcCore\models\CoreConfigModel;

trait MailevaShippingTrait
{
    /**
     * @throws ConvertedResultException
     * @throws MailevaTemplateNotFoundProblem
     * @throws DocServerDoesNotExistProblem
     * @throws AttachmentNotFoundProblem
     * @throws ResourceNotFoundInDocserverException
     * @throws ParameterMustBeGreaterThanZeroException
     * @throws ResourceHasNoFileException
     * @throws ResourceDoesNotExistException
     * @throws MailevaConfigNotFoundProblem
     * @throws MailevaCouldNotGetAuthTokenProblem
     * @throws MailevaIsDisabledProblem
     * @throws FileNotFoundInDocServerProblem
     * @throws ResourceDoesNotExistProblem
     * @throws ResourceDocserverDoesNotExistException
     * @throws DocumentFingerprintDoesNotMatchInDocServerProblem
     * @throws ResourceFailedToGetDocumentFromDocserverException
     * @throws ResourceFingerPrintDoesNotMatchException
     * @throws Exception
     */
    public static function sendMailevaShippingAction(array $args): array
    {
        $logConfig = LogsController::getLogConfig();
        $logTypeInfo = LogsController::getLogType('logTechnique');
        $logger = LogsController::initMonologLogger(
            $logConfig,
            $logTypeInfo,
            false,
            CoreConfigModel::getCustomId()
        );

        $configurationRepository = new ConfigurationRepository();
        $userRepository = new UserRepository();
        $templateRepository = new TemplateRepository();
        $mainResourceRepository = new MainResourceRepository($userRepository, $templateRepository);

        (new SendToMaileva(
            $logger,
            new MailevaConfiguration($configurationRepository),
            new MailevaTemplateRepository(),
            $mainResourceRepository,
            new ResourceContactsRepository(),
            new RetrieveMainResourceFileFactory(),
            new AttachmentRepository(
                $userRepository,
                $mainResourceRepository,
                $templateRepository,
                new ContactRepository()
            ),
            new AttachmentFileRetrieverFactory(),
            new ContactService(),
            new FileSystemService(),
            new MailevaApiService($logger)
        ))->send($args['data']['shippingTemplateId'], $args['resources']);

        return [];
    }
}
