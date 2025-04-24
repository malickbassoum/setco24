<?php

/**
 * Copyright Maarch since 2008 under license GPLv3.
 * See the LICENSE.txt file in the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief ProConnect Authentication class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Authentication\Application\ProConnect;

use Exception;
use MaarchCourrier\Authentication\Domain\ProConnect\Port\ProConnectApiServiceInterface;
use MaarchCourrier\Authentication\Domain\ProConnect\Problem\NoMatchingUserFoundProblem;
use MaarchCourrier\Authentication\Domain\ProConnect\Problem\NoUniqueUserMailProblem;
use MaarchCourrier\Authentication\Domain\ProConnect\Problem\ProConnectConfigNotFoundProblem;
use MaarchCourrier\Authentication\Domain\ProConnect\Problem\ProConnectInvalidTokenProblem;
use MaarchCourrier\Authentication\Domain\ProConnect\Problem\ProConnectIsDisabledProblem;
use MaarchCourrier\Core\Domain\User\Port\UserInterface;
use MaarchCourrier\Core\Domain\User\Port\UserRepositoryInterface;
use Psr\Log\LoggerInterface;

class ProConnectAuthentication
{
    public function __construct(
        private readonly LoggerInterface $logger,
        private readonly ProConnectConfiguration $proConnectConfiguration,
        private readonly ProConnectApiServiceInterface $proConnectApiService,
        private readonly UserRepositoryInterface $userRepository
    ) {
    }

    /**
     * @param string $authorizationCode
     * @param string $nonce
     * @return UserInterface|null
     * @throws NoMatchingUserFoundProblem
     * @throws NoUniqueUserMailProblem
     * @throws ProConnectConfigNotFoundProblem
     * @throws ProConnectInvalidTokenProblem
     * @throws ProConnectIsDisabledProblem
     */
    public function execute(string $authorizationCode, string $nonce): ?UserInterface
    {
        $proConnectConfigurationValues = $this->proConnectConfiguration->getProConnectConfiguration();
        $this->proConnectApiService->setConfig(
            $proConnectConfigurationValues,
            $authorizationCode,
            $nonce
        );

        $this->proConnectApiService->generateToken();

        if ($this->proConnectApiService->isTokenValid()) {
            $userInfos = $this->proConnectApiService->getUserInfos();
            $user = $this->userRepository->getUserLinkedWithProConnect($userInfos);
            if ($user instanceof UserInterface) {
                return $user;
            } elseif (str_contains($user['error'], _NO_MATCHING_USER_FOUND)) {
                throw new NoMatchingUserFoundProblem();
            } elseif (str_contains($user['error'], _NO_UNIQUE_USER_MAIL)) {
                throw new NoUniqueUserMailProblem();
            }
        } else {
            throw new ProConnectInvalidTokenProblem();
        }

        return null;
    }
}
