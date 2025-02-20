<?php

namespace MaarchCourrier\User\Infrastructure\Factory;

use MaarchCourrier\User\Application\Action\ApiToken\GetApiTokenAction;
use MaarchCourrier\User\Infrastructure\Repository\ApiTokenRepository;
use MaarchCourrier\User\Infrastructure\Repository\UserRepository;

class getApiTokenActionFactory
{

    public function getApiTokenAction(): getApiTokenAction
    {
        $tokenRepository = new ApiTokenRepository();
        $userRepository = new UserRepository();
        return new getApiTokenAction($tokenRepository, $userRepository);
    }

}