<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @file ApiTokenRepositoryMock.php
 * @brief Api Token Repository Mock class
 */


declare(strict_types=1);

namespace MaarchCourrier\Tests\Unit\User\Mock;

use DateTimeImmutable;
use MaarchCourrier\Core\Domain\User\Port\ApiTokenRepositoryInterface;
use MaarchCourrier\Core\Domain\User\Port\UserInterface;
use MaarchCourrier\User\Domain\Port\ApiTokenInterface;

class ApiTokenRepositoryMock implements ApiTokenRepositoryInterface
{
    public ?ApiTokenInterface $token = null;
    public bool $tokenSaved = false;
    public bool $tokenDeleted = false;
    public bool $lastUsedDateUpdated = false;
    public string $generatedToken = 'generated_token';

    public function getByUser(UserInterface $user): ?ApiTokenInterface
    {
        return $this->token;
    }

    public function getAllTokens(): array
    {
        return [];
    }

    public function save(ApiTokenInterface $token): void
    {
        $this->tokenSaved = true;
    }

    public function delete(ApiTokenInterface $token): void
    {
        $this->tokenDeleted = true;
    }

    public function updateLastUsedDate(ApiTokenInterface $token): void
    {
        $this->lastUsedDateUpdated = true;
    }

    public function generateToken(
        int $userId,
        DateTimeImmutable $creationDate,
        DateTimeImmutable $expirationDate
    ): string {
        return $this->generatedToken;
    }
}
