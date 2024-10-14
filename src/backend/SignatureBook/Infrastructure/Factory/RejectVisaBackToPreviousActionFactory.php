<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief RejectVisaBackToPreviousActionFactory Class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\SignatureBook\Infrastructure\Factory;

use Exception;
use MaarchCourrier\Attachment\Infrastructure\Repository\AttachmentRepository;
use MaarchCourrier\Basket\Infrastructure\Repository\BasketRepository;
use MaarchCourrier\Basket\Infrastructure\Repository\RedirectBasketRepository;
use MaarchCourrier\Basket\Infrastructure\Service\BasketClauseService;
use MaarchCourrier\Group\Infrastructure\Repository\GroupRepository;
use MaarchCourrier\MainResource\Infrastructure\Repository\MainResourceRepository;
use MaarchCourrier\SignatureBook\Application\Action\Checker\SignatureBookActionPermissionChecker;
use MaarchCourrier\SignatureBook\Application\Action\RejectVisaBackToPreviousAction;
use MaarchCourrier\SignatureBook\Infrastructure\MaarchParapheurSignatureService;
use MaarchCourrier\SignatureBook\Infrastructure\Repository\VisaWorkflowRepository;
use MaarchCourrier\SignatureBook\Infrastructure\SignatureServiceJsonConfigLoader;
use MaarchCourrier\Template\Infrastructure\Repository\TemplateRepository;
use MaarchCourrier\User\Infrastructure\CurrentUserInformations;
use MaarchCourrier\User\Infrastructure\Repository\UserRepository;
use MaarchCourrier\User\Infrastructure\UserFactory;

class RejectVisaBackToPreviousActionFactory
{
    /**
     * @return RejectVisaBackToPreviousAction
     * @throws Exception
     */
    public static function create(): RejectVisaBackToPreviousAction
    {
        $userRepository = new UserRepository();
        $templateRepository = new TemplateRepository();
        $mainResourceRepository = new MainResourceRepository($userRepository, $templateRepository);
        $attachmentRepository = new AttachmentRepository($userRepository, $mainResourceRepository, $templateRepository);

        return (new RejectVisaBackToPreviousAction(
            new CurrentUserInformations(),
            $mainResourceRepository,
            $attachmentRepository,
            new MaarchParapheurSignatureService(),
            new SignatureServiceJsonConfigLoader(),
            new SignatureBookActionPermissionChecker(
                new BasketRepository(),
                new BasketClauseService(),
                new GroupRepository(),
                $mainResourceRepository,
                new VisaWorkflowRepository(new UserFactory()),
                new RedirectBasketRepository()
            )
        ));
    }
}
