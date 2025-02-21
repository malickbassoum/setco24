<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Api Token Repository Interface
 * @author dev@maarch.org
 */

namespace MaarchCourrier\User\Domain\Port;

use DateTimeImmutable;
use MaarchCourrier\Core\Domain\User\Port\UserInterface;
use MaarchCourrier\User\Domain\ApiToken;

interface ApiTokenRepositoryInterface
{
    public function getByUser(UserInterface $user): ?ApiToken;

    public function save(ApiToken $token): void;

    public function delete(ApiToken $token): void;

    public function updateLastUsedDate(ApiToken $token): void;

    public function generateToken(
        int $userId,
        DateTimeImmutable $creationDate,
        DateTimeImmutable $expirationDate
    ): string;
}
