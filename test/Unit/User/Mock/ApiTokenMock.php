<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief   Api Token Mock
 * @author  dev@maarch.org
 */

declare(strict_types=1);

namespace MaarchCourrier\Tests\Unit\User\Mock;

use DateTimeImmutable;
use MaarchCourrier\User\Domain\Port\ApiTokenInterface;
use MaarchCourrier\Core\Domain\User\Port\UserInterface;

class ApiTokenMock implements ApiTokenInterface
{
    public UserInterface $user;
    public string $token = 'fake-token';
    public DateTimeImmutable $creationDate;
    public DateTimeImmutable $expirationDate;
    public ?DateTimeImmutable $lastUsedDate = null;
    public bool $isExpired = false;


    public function __construct()
    {
        $this->creationDate = new DateTimeImmutable();
        $this->expirationDate = new DateTimeImmutable('+1 day');
    }

    public function getUser(): UserInterface
    {
        return $this->user;
    }

    public function setUser(UserInterface $user): ApiTokenInterface
    {
        $this->user = $user;
        return $this;
    }

    public function getToken(): string
    {
        return $this->token;
    }

    public function setToken(string $token): ApiTokenInterface
    {
        $this->token = $token;
        return $this;
    }

    public function getCreationDate(): DateTimeImmutable
    {
        return $this->creationDate;
    }

    public function setCreationDate(DateTimeImmutable $creationDate): ApiTokenInterface
    {
        $this->creationDate = $creationDate;
        return $this;
    }

    public function getExpirationDate(): DateTimeImmutable
    {
        return $this->expirationDate;
    }

    public function setExpirationDate(DateTimeImmutable $expirationDate): ApiTokenInterface
    {
        $this->expirationDate = $expirationDate;
        return $this;
    }

    public function getLastUsedDate(): ?DateTimeImmutable
    {
        return $this->lastUsedDate;
    }

    public function setLastUsedDate(?DateTimeImmutable $lastUsedDate): ApiTokenInterface
    {
        $this->lastUsedDate = $lastUsedDate;
        return $this;
    }

    public function isExpired(): bool
    {
        if ($this->isExpired) {
            return true;
        }
        return false;
    }

    public function toArray(): array
    {
        return [
            'token'          => $this->token,
            'creationDate'   => $this->creationDate->format('Y-m-d H:i:s'),
            'expirationDate' => $this->expirationDate->format('Y-m-d H:i:s'),
            'lastUsedDate'   => $this->lastUsedDate?->format('Y-m-d H:i:s'),
        ];
    }
}
