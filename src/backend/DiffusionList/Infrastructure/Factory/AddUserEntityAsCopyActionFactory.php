<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief AddUserToCopyActionFactory class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\DiffusionList\Infrastructure\Factory;

use MaarchCourrier\Authorization\Infrastructure\PrivilegeChecker;
use MaarchCourrier\DiffusionList\Application\Action\AddUserEntityAsCopyAction;
use MaarchCourrier\DiffusionList\Infrastructure\Repository\ListInstanceRepository;
use MaarchCourrier\Entity\Infrastructure\Repository\EntityRepository;
use MaarchCourrier\MainResource\Infrastructure\Repository\MainResourceRepository;
use MaarchCourrier\Template\Infrastructure\Repository\TemplateRepository;
use MaarchCourrier\User\Infrastructure\CurrentUserInformations;
use MaarchCourrier\User\Infrastructure\Repository\UserRepository;

class AddUserEntityAsCopyActionFactory
{
    public static function create(): AddUserEntityAsCopyAction
    {
        $userRepository = new UserRepository();
        $templateRepository = new TemplateRepository();
        $mainResourceRepository = new MainResourceRepository(
            $userRepository, 
            $templateRepository, 
            new EntityRepository()
        );

        return new AddUserEntityAsCopyAction(
            new CurrentUserInformations(),
            new PrivilegeChecker(),
            $mainResourceRepository,
            new ListInstanceRepository(),
            new UserRepository(),
            new EntityRepository()
        );
    }
}
