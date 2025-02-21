<?php

namespace MaarchCourrier\User\Infrastructure\Factory;

use MaarchCourrier\User\Application\Action\ApiToken\UpdateLastUseAction;
use MaarchCourrier\User\Infrastructure\Repository\ApiTokenRepository;
use MaarchCourrier\User\Infrastructure\Repository\UserRepository;

class UpdateLastUseActionFactory
{
    public function updateLastUseAction(): UpdateLastUseAction
    {
        $tokenRepository = new ApiTokenRepository();
        $userRepository = new UserRepository();
        return new UpdateLastUseAction($tokenRepository, $userRepository);
    }
}
