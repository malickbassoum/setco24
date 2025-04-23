<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief ProConnect Authentication class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Authentication\Application\ProConnect;

use Exception;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use MaarchCourrier\Authentication\Domain\ProConnect\Problem\ProConnectConfigNotFoundProblem;
use MaarchCourrier\Authentication\Domain\ProConnect\Problem\ProConnectInvalidTokenProblem;
use MaarchCourrier\Authentication\Domain\ProConnect\Problem\ProConnectIsDisabledProblem;
use MaarchCourrier\Authentication\Infrastructure\ProConnect\ProConnectApiService;
use MaarchCourrier\Core\Domain\User\Port\UserInterface;
use MaarchCourrier\Core\Domain\User\Port\UserRepositoryInterface;
use Psr\Log\LoggerInterface;

class ProConnectAuthentication
{
    public function __construct(
        private readonly LoggerInterface $logger,
        private readonly ProConnectConfiguration $proConnectConfiguration,
        private readonly ProConnectApiService $proConnectApiService,
        private readonly UserRepositoryInterface $userRepository
    ) {
    }

    /**
     * @param  string  $authorizationCode
     * @return UserInterface|null
     * @throws ProConnectConfigNotFoundProblem
     * @throws ProConnectIsDisabledProblem
     * @throws Exception
     */
    public function execute(string $authorizationCode): ?UserInterface
    {
        $proConnectConfigurationValues = $this->proConnectConfiguration->getProConnectConfiguration();
        $this->proConnectApiService->setConfig(
            $proConnectConfigurationValues,
            $authorizationCode
        );

        $this->proConnectApiService->generateToken();

        if (!$this->proConnectApiService->isTokenValid()) {
            $userInfos = $this->proConnectApiService->getUserInfos();

            echo print_r($userInfos, true);
        } else {
            throw new ProConnectInvalidTokenProblem();
        }
        return null;
    }
}
