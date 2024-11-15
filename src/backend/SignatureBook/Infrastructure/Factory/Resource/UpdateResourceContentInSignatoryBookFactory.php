<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Update Resource Content In Signatory Book Factory
 * @author dev@maarch.org
 */

namespace MaarchCourrier\SignatureBook\Infrastructure\Factory\Resource;

use MaarchCourrier\Attachment\Infrastructure\Repository\AttachmentRepository;
use MaarchCourrier\MainResource\Infrastructure\Repository\MainResourceRepository;
use MaarchCourrier\SignatureBook\Application\Resource\CreateAnnotatedResourceVersion;
use MaarchCourrier\SignatureBook\Application\Resource\UpdateResourceContentInSignatoryBook;
use MaarchCourrier\SignatureBook\Application\Resource\UseCase\CreateAnnotatedVersionAndSynchroInSignatoryBook;
use MaarchCourrier\SignatureBook\Infrastructure\Service\CreateVersionService;
use MaarchCourrier\SignatureBook\Infrastructure\Service\MaarchParapheurResourceService;
use MaarchCourrier\SignatureBook\Infrastructure\SignatureServiceJsonConfigLoader;
use MaarchCourrier\Template\Infrastructure\Repository\TemplateRepository;
use MaarchCourrier\User\Infrastructure\Repository\UserRepository;

class CreateVersionAndUpdateResourceContentInSignatoryBookFactory
{
    public function create(): CreateAnnotatedVersionAndSynchroInSignatoryBook
    {
        $templateRepository = new TemplateRepository();
        $userRepository = new UserRepository();
        $mainResourceRepository = new MainResourceRepository($userRepository, $templateRepository);
        $attachmentRepository = new AttachmentRepository($userRepository, $mainResourceRepository, $templateRepository);
        $createVersionService = new CreateVersionService();

        $createVersionResource = new CreateAnnotatedResourceVersion(
            $mainResourceRepository,
            $attachmentRepository,
            $createVersionService
        );

        $updateResourceInSignatoryBook = new UpdateResourceContentInSignatoryBook(
            new SignatureServiceJsonConfigLoader(),
            new MaarchParapheurResourceService(),
            $mainResourceRepository,
            $attachmentRepository
        );

        return new CreateAnnotatedVersionAndSynchroInSignatoryBook(
            $createVersionResource,
            $updateResourceInSignatoryBook
        );
    }
}
