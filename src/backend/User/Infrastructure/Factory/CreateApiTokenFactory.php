<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Create And Update Group In Signatory Group Factory
 * @author dev@maarch.org
 */

namespace MaarchCourrier\User\Infrastructure\Factory;

use MaarchCourrier\User\Application\Action\ApiToken\CreateApiTokenAction;
use MaarchCourrier\User\Infrastructure\Repository\ApiTokenRepository;
use MaarchCourrier\User\Infrastructure\Repository\UserRepository;

class CreateApiTokenFactory
{
    public function createTokenAction(): CreateApiTokenAction
    {
        $tokenRepository = new ApiTokenRepository();
        $userRepository = new UserRepository();
        return new CreateApiTokenAction($tokenRepository, $userRepository);
    }
}
