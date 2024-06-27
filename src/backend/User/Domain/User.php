<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief User Class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\User\Domain;

use JsonSerializable;
use MaarchCourrier\Core\Domain\User\Port\UserInterface;

class User implements UserInterface, JsonSerializable
{
    private int $id;
    private array $externalId = [];
    private string $firstname;
    private string $lastname;
    private string $mail;
    private string $login;
    private string $phone;

    /**
     * Create User from an array
     *
     * @param array $array
     * @return User
     */
    public static function createFromArray(array $array = []): User
    {
        return (new User())
            ->setId($array['id'] ?? 0)
            ->setExternalId(json_decode($array['external_id'] ?? '[]', true))
            ->setFirstname($array['firstname'] ?? '')
            ->setLastname($array['lastname'] ?? '')
            ->setMail($array['mail'] ?? '')
            ->setLogin($array['login'] ?? '')
            ->setPhone($array['phone'] ?? '');
    }

    /**
     * @return int
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * @param int $id
     * @return $this
     */
    public function setId(int $id): User
    {
        $this->id = $id;
        return $this;
    }

    /**
     * @return array
     */
    public function getExternalId(): array
    {
        return $this->externalId;
    }

    /**
     * @param array $externalId
     * @return $this
     */
    public function setExternalId(array $externalId): User
    {
        $this->externalId = $externalId;
        return $this;
    }

    /**
     * @return string
     */
    public function getFirstname(): string
    {
        return $this->firstname;
    }

    /**
     * @param string $firstname
     * @return User
     */
    public function setFirstname(string $firstname): User
    {
        $this->firstname = $firstname;
        return $this;
    }

    /**
     * @return string
     */
    public function getLastname(): string
    {
        return $this->lastname;
    }

    /**
     * @param string $lastname
     * @return User
     */
    public function setLastname(string $lastname): User
    {
        $this->lastname = $lastname;
        return $this;
    }

    /**
     * @return string
     */
    public function getFullName(): string
    {
        return $this->firstname . ' ' . $this->lastname;
    }

    /**
     * @return string
     */
    public function getMail(): string
    {
        return $this->mail;
    }

    /**
     * @param string $mail
     * @return User
     */
    public function setMail(string $mail): User
    {
        $this->mail = $mail;
        return $this;
    }

    /**
     * @return string
     */
    public function getLogin(): string
    {
        return $this->login;
    }

    /**
     * @param string $login
     * @return User
     */
    public function setLogin(string $login): User
    {
        $this->login = $login;
        return $this;
    }

    /**
     * @return string
     */
    public function getPhone(): string
    {
        return $this->phone;
    }

    /**
     * @param string|null $phone
     * @return User
     */
    public function setPhone(?string $phone): User
    {
        $this->phone = $phone;
        return $this;
    }

    /**
     * @return int|null
     */
    public function getInternalParapheur(): ?int
    {
        return $this->getExternalId()['internalParapheur'] ?? null;
    }

    public function jsonSerialize(): array
    {
        return [
            'id'         => $this->getId(),
            'externalId' => $this->getExternalId(),
            'firstname'  => $this->getFirstname(),
            'lastname'   => $this->getLastname(),
            'fullName'   => $this->getFullName(),
            'mail'       => $this->getMail(),
            'login'      => $this->getLogin(),
            'phone'      => $this->getPhone()
        ];
    }
}
