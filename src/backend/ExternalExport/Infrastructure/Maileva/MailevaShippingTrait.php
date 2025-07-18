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

namespace MaarchCourrier\ExternalExport\Infrastructure\Maileva;

use Exception;
use MaarchCourrier\Attachment\Infrastructure\Factory\AttachmentFileRetrieverFactory;
use MaarchCourrier\Attachment\Infrastructure\Repository\AttachmentRepository;
use MaarchCourrier\Contact\Infrastructure\Repository\ContactRepository;
use MaarchCourrier\Contact\Infrastructure\Service\AfnorContactService;
use MaarchCourrier\Core\Domain\Attachment\AttachmentNotFoundProblem;
use MaarchCourrier\Core\Domain\MainResource\Problem\ResourceDoesNotExistProblem;
use MaarchCourrier\Core\Domain\Problem\ParameterMustBeGreaterThanZeroException;
use MaarchCourrier\Core\Infrastructure\Configuration\ConfigurationRepository;
use MaarchCourrier\Core\Infrastructure\Environment;
use MaarchCourrier\DocumentStorage\Domain\Problem\DocServerDoesNotExistProblem;
use MaarchCourrier\DocumentStorage\Domain\Problem\DocumentFingerprintDoesNotMatchInDocServerProblem;
use MaarchCourrier\DocumentStorage\Domain\Problem\FileNotFoundInDocServerProblem;
use MaarchCourrier\DocumentStorage\Infrastructure\Service\FileSystemService;
use MaarchCourrier\Entity\Infrastructure\Repository\EntityRepository;
use MaarchCourrier\ExternalExport\Application\Maileva\MailevaContactExporter;
use MaarchCourrier\ExternalExport\Application\Maileva\MailevaConfiguration;
use MaarchCourrier\ExternalExport\Application\Maileva\MailevaDocumentToSendPreparation;
use MaarchCourrier\ExternalExport\Application\Maileva\MailevaShippingFeeCalculation;
use MaarchCourrier\ExternalExport\Application\Maileva\SendToMaileva;
use MaarchCourrier\ExternalExport\Domain\Maileva\Problem\MailevaConfigNotFoundProblem;
use MaarchCourrier\ExternalExport\Domain\Maileva\Problem\MailevaIsDisabledProblem;
use MaarchCourrier\ExternalExport\Domain\Maileva\Problem\MailevaTemplateNotFoundProblem;
use MaarchCourrier\ExternalExport\Infrastructure\Maileva\Repository\MailevaTemplateRepository;
use MaarchCourrier\ExternalExport\Infrastructure\Maileva\Repository\ShippingRepository;
use MaarchCourrier\ExternalExport\Infrastructure\Maileva\Service\MailevaApiService;
use MaarchCourrier\ExternalExport\Infrastructure\Service\ExternalFieldUpdaterService;
use MaarchCourrier\MainResource\Infrastructure\Factory\RetrieveMainResourceFileFactory;
use MaarchCourrier\MainResource\Infrastructure\Repository\MainResourceRepository;
use MaarchCourrier\MainResource\Infrastructure\Repository\ResourceContactsRepository;
use MaarchCourrier\Template\Infrastructure\Repository\TemplateRepository;
use MaarchCourrier\User\Infrastructure\CurrentUserInformations;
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
        $environment = new Environment();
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

        $afnorContactService = new AfnorContactService();
        $mailevaContactExporter = new MailevaContactExporter(
            $logger,
            $afnorContactService
        );

        $retrieveMainResourceFileFactory = new RetrieveMainResourceFileFactory();
        $attachmentFileRetrieverFactory = new AttachmentFileRetrieverFactory();
        $fileSystemService = new FileSystemService();

        $mailevaDocumentToSendPreparation = new MailevaDocumentToSendPreparation(
            $environment,
            $logger,
            $mainResourceRepository,
            $attachmentRepository,
            new ResourceContactsRepository(),
            $mailevaContactExporter,
            $retrieveMainResourceFileFactory,
            $attachmentFileRetrieverFactory,
            $fileSystemService
        );

        $mailevaShippingFeeCalculation = new MailevaShippingFeeCalculation(
            $retrieveMainResourceFileFactory,
            $attachmentFileRetrieverFactory,
            $fileSystemService
        );

        $mailevaTemplateRepository = new MailevaTemplateRepository();

        $potentialWarnings = (new SendToMaileva(
            $environment,
            $logger,
            new MailevaConfiguration($configurationRepository),
            $mailevaTemplateRepository,
            $mailevaDocumentToSendPreparation,
            new MailevaApiService($logger, $mailevaContactExporter),
            $afnorContactService,
            new ExternalFieldUpdaterService($mainResourceRepository, $attachmentRepository),
            new CurrentUserInformations(),
            new ShippingRepository($mailevaTemplateRepository),
            $mailevaShippingFeeCalculation
        ))->send($args['action']['id'], $args['data']['shippingTemplateId'], $args['resources']);

        return ['data' => array_merge($args['data'], $potentialWarnings)];
    }
}
