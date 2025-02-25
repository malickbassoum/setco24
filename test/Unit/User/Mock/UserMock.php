<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @file UserMock.php
 * @brief User Mock Class
 */


declare(strict_types=1);

namespace MaarchCourrier\Tests\Unit\User\Mock;

use MaarchCourrier\Core\Domain\User\Port\UserInterface;

class UserMock implements UserInterface
{
    private int $userId = 1;
    private string $login = 'testUser';
    private string $firstName = 'Test';
    private string $lastName = 'User';
    private string $mail = 'test@test.com';
    private string $phone = '0123456789';
    private array $externalId = [];
    private array $signatorySubstitutes = [];

    public static function createFromArray(array $array = []): UserInterface
    {
        $user = new self();
        if (isset($array['id'])) {
            $user->setId($array['id']);
        }
        return $user;
    }

    public function getId(): int
    {
        return $this->userId;
    }

    public function setId(int $id): UserInterface
    {
        $this->userId = $id;
        return $this;
    }

    public function getUserId(): string
    {
        return $this->login;
    }

    public function getFirstName(): string
    {
        return $this->firstName;
    }

    public function setFirstname(string $firstname): UserInterface
    {
        $this->firstName = $firstname;
        return $this;
    }

    public function getLastName(): string
    {
        return $this->lastName;
    }

    public function setLastname(string $lastname): UserInterface
    {
        $this->lastName = $lastname;
        return $this;
    }

    public function getFullName(): ?string
    {
        return $this->firstName . ' ' . $this->lastName;
    }

    public function getMail(): string
    {
        return $this->mail;
    }

    public function setMail(string $mail): UserInterface
    {
        $this->mail = $mail;
        return $this;
    }

    public function getLogin(): string
    {
        return $this->login;
    }

    public function setLogin(string $login): UserInterface
    {
        $this->login = $login;
        return $this;
    }

    public function getPhone(): string
    {
        return $this->phone;
    }

    public function setPhone(?string $phone): UserInterface
    {
        $this->phone = $phone ?? '';
        return $this;
    }

    public function getExternalId(): array
    {
        return $this->externalId;
    }

    public function setExternalId(array $externalId): UserInterface
    {
        $this->externalId = $externalId;
        return $this;
    }

    public function getInternalParapheur(): ?int
    {
        return null;
    }

    public function getSignatureSubstitutes(): array
    {
        return $this->signatorySubstitutes;
    }

    public function setSignatureSubstitutes(array $signatureSubstitutes): UserInterface
    {
        $this->signatorySubstitutes = $signatureSubstitutes;
        return $this;
    }
} 