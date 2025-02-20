<?php

namespace MaarchCourrier\User\Infrastructure\Factory;

use MaarchCourrier\User\Application\Action\ApiToken\RevokeApiTokenAction;
use MaarchCourrier\User\Infrastructure\Repository\ApiTokenRepository;
use MaarchCourrier\User\Infrastructure\Repository\UserRepository;

class RevokeApiTokenActionFactory
{

    public function RevokeApiTokenAction(): RevokeApiTokenAction
    {
        $tokenRepository = new ApiTokenRepository();
        $userRepository = new UserRepository();
        return new RevokeApiTokenAction($tokenRepository, $userRepository);
    }

}