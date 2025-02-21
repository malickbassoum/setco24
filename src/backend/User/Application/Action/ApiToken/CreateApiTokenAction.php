<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Create Api Token Action class
 * @author dev@maarch.org
 */

declare(strict_types=1);

namespace MaarchCourrier\User\Application\Action\ApiToken;

use DateTimeImmutable;
use Exception;
use MaarchCourrier\Core\Domain\User\Port\UserRepositoryInterface;
use MaarchCourrier\User\Domain\Port\ApiTokenRepositoryInterface;
use MaarchCourrier\User\Domain\ApiToken;

class CreateApiTokenAction
{
    public function __construct(
        private readonly ApiTokenRepositoryInterface $apiTokenRepository,
        private readonly UserRepositoryInterface $userRepository
    ) {
    }

    /**
     * @throws Exception
     */
    public function execute(int $userId, DateTimeImmutable $expirationDate): ApiToken
    {
        $user = $this->userRepository->getUserById($userId);
        if ($user === null) {
            throw new Exception('User not found');
        }

        if ($expirationDate < new DateTimeImmutable()) {
            throw new Exception('Expiration date must be in the future');
        }

        $maxDate = new DateTimeImmutable('+1 year');
        if ($expirationDate > $maxDate) {
            throw new Exception('Token expiration date cannot exceed 1 year');
        }

        $existingToken = $this->apiTokenRepository->getByUser($user);
        if ($existingToken !== null && !$existingToken->isExpired()) {
            throw new Exception('User already has a valid token');
        }

        $token = new ApiToken();
        $token->setUser($user)
            ->setToken($this->apiTokenRepository->generateToken($userId, new DateTimeImmutable(), $expirationDate))
            ->setCreationDate(new DateTimeImmutable())
            ->setExpirationDate($expirationDate);

        $this->apiTokenRepository->save($token);

        return $token;
    }
}
