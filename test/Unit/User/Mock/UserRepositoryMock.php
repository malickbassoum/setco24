<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief   UserRepositoryMock
 * @author  dev@maarch.org
 */

declare(strict_types=1);

namespace MaarchCourrier\Tests\Unit\User\Mock;

use MaarchCourrier\Core\Domain\Basket\Port\BasketInterface;
use MaarchCourrier\Core\Domain\Group\Port\GroupInterface;
use MaarchCourrier\Core\Domain\User\Port\UserInterface;
use MaarchCourrier\Core\Domain\User\Port\UserRepositoryInterface;
use MaarchCourrier\Core\Domain\User\UserMode;
use MaarchCourrier\Group\Domain\Group;
use MaarchCourrier\User\Domain\User;

class UserRepositoryMock implements UserRepositoryInterface
{
    public bool $doesUserExist = true;
    public bool $doesInternalParapheurExist = false;
    public array $userArray = [];
    public array $userByGroupArray = [];
    public bool $userUpdated = false;
    public array $updatedValues = [];
    public bool $signatorySubstituteAdded = false;
    public bool $signatorySubstituteRemoved = false;
    public string $signatorySubstitutes = '[]';
    public array $userGroup = [
        'group_id'    => 'TEST',
        'group_desc'  => 'Groupe de test',
        'external_id' => '{}'
    ];
    public bool $userLinkProConnectWithSub = false;
    public bool $userLinkProConnectWithEmail = false;
    public bool $multiUsersWithSameEmail = false;
    public ?UserInterface $user;
    public UserMode $userMode = UserMode::STANDARD;
    public bool $isMaarchCourrierMobileEnabled = false;
    public ?UserInterface $redirectedUser = null;

    public function getByLogin(string $login): ?UserInterface
    {
        if (empty($login) || !$this->doesUserExist) {
            return null;
        }

        $this->userArray = [
            'id'          => 1,
            'user_id'     => $login,
            'firstName'   => 'first',
            'lastName'    => 'last',
            'mail'        => 'test@test.com',
            'phone'       => '0712345678',
            'external_id' => '[]',
            'mode'        => $this->userMode->value
        ];

        return User::createFromArray($this->userArray);
    }

    /**
     * @param int $userId
     * @return UserInterface|null
     */
    public function getUserById(int $userId): ?UserInterface
    {
        if ($userId <= 0 || !$this->doesUserExist) {
            return null;
        }

        $this->userArray = [
            'id'                    => $userId,
            'user_id'               => 'testLogin',
            'firstName'             => 'first',
            'lastName'              => 'last',
            'mail'                  => 'test@test.com',
            'phone'                 => '0712345678',
            'external_id'           => [],
            'signature_substitutes' => $this->signatorySubstitutes,
            'mode'                  => $this->userMode->value
        ];


        if ($this->doesInternalParapheurExist) {
            $this->userArray['external_id']['internalParapheur'] = 1;
        }

        if ($this->isMaarchCourrierMobileEnabled) {
            $this->userArray['external_id'] = [
                'tokenMCM'           => ['token1', 'token2'],
                'preferenceNotifMCM' => ['bannette1', 'bannette2']
            ];
        }

        $this->userArray['external_id'] = json_encode($this->userArray['external_id']);

        return User::createFromArray($this->userArray);
    }

    public function getUsersByIds(array $userIds): array
    {
        return [];
    }

    /**
     * @return UserInterface[]
     */
    public function getUsersWithoutLink(): array
    {
        $externalId = json_decode($this->userArray['external_id'], true);
        if (!empty($externalId)) {
            return [];
        }

        $users = [];
        $this->userArray['login'] = $this->userArray['user_id'];
        $users[] = User::createFromArray($this->userArray);
        return $users;
    }

    /**
     * @param UserInterface $user
     * @param array $values
     * @return void
     */
    public function updateUser(UserInterface $user, array $values): void
    {
        $this->updatedValues = $values;
        $this->userUpdated = true;
    }

    /**
     * @param UserInterface $user
     * @return GroupInterface[]
     */
    public function getGroupsById(UserInterface $user): array
    {
        $externalId = json_decode($this->userGroup['external_id'], true);

        $group = (new Group())
            ->setGroupId($this->userGroup['group_id'])
            ->setLabel($this->userGroup['group_desc'])
            ->setExternalId($externalId);

        return [$group];
    }

    /**
     * @param UserInterface $ownerSignatory
     * @param UserInterface $signatorySubstitutes
     * @return void
     */
    public function addSignatorySubstitute(UserInterface $ownerSignatory, UserInterface $signatorySubstitutes): void
    {
        $this->signatorySubstituteAdded = true;
    }

    /**
     * @param UserInterface $ownerSignatory
     * @param UserInterface $signatorySubstitute
     * @return void
     */
    public function removeSignatorySubstitute(UserInterface $ownerSignatory, UserInterface $signatorySubstitute): void
    {
        $this->signatorySubstituteRemoved = true;
    }

    public function getOwnerIdsBySignatorySubstituteId(int $substituteId): array
    {
        return [1];
    }


    public function getSuperAdmin(): UserInterface
    {
        return User::createFromArray([
            'id'                    => 1,
            'user_id'               => 'superadmin',
            'firstName'             => 'Super',
            'lastName'              => 'Admin',
            'mail'                  => 'test@test.com',
            'phone'                 => '0712345678',
            'external_id'           => '[]',
            'signature_substitutes' => '[]',
            'mode'                  => UserMode::INVISIBLE_ROOT
        ]);
    }

    /**
     * @return UserInterface[]
     */
    public function getRootUsers(): array
    {
        return [
            $this->getSuperAdmin(),
            User::createFromArray([
                'id'                    => 1,
                'user_id'               => 'admin2',
                'firstName'             => 'Second',
                'lastName'              => 'Admin',
                'mail'                  => 'test@test.com',
                'phone'                 => '0712345999',
                'external_id'           => '[]',
                'signature_substitutes' => '[]',
                'mode'                  => UserMode::VISIBLE_ROOT
            ])
        ];
    }

    /**
     * @return UserInterface[]
     */
    public function getAllWebServiceUsers(): array
    {
        return [
            User::createFromArray([
                'id'                    => 1,
                'user_id'               => 'admin2',
                'firstName'             => 'Second',
                'lastName'              => 'Admin',
                'mail'                  => 'test@test.com',
                'phone'                 => '0712345999',
                'external_id'           => '[]',
                'signature_substitutes' => '[]',
                'mode'                  => UserMode::REST,
                'long_time_token'       => '[]'
            ])
        ];
    }

    public function getUserLinkedWithProConnect(array $proConnect): UserInterface|array
    {
        if ($this->userLinkProConnectWithSub || $this->userLinkProConnectWithEmail) {
            $this->userArray = [
                'id'          => 1,
                'user_id'     => 'logintest',
                'firstName'   => 'first',
                'lastName'    => 'last',
                'mail'        => 'test@fia1.fr',
                'phone'       => '0712345678',
                'external_id' => '[]',
                'mode'        => $this->userMode->value
            ];

            $this->user = User::createFromArray($this->userArray);
        }

        if ($this->multiUsersWithSameEmail) {
            return ['error' => _NO_UNIQUE_USER_MAIL];
        } elseif (empty($this->user)) {
            return ['error' => _NO_MATCHING_USER_FOUND];
        } elseif ($this->userLinkProConnectWithSub) {
            return $this->user;
        } else {
            return ['user' => $this->user, 'info' => _NEED_LINK_USER];
        }
    }

    public function linkUserWithProConnect(UserInterface $user, array $userInfos): void
    {
        $this->userUpdated = true;
    }

    public function getUsersFromEntityStringIds(array $entityIds): array
    {
        return [];
    }

    public function getUsersByGroupId(string $groupId): array
    {
        return array_map(fn(array $user) => User::createFromArray($user), $this->userByGroupArray);
    }

    public function getUsersByEntityStringIds(array $entityStringIds): array
    {
        return array_map(fn(array $user) => User::createFromArray($user), $this->userArray);
    }

    public function getRedirectedUser(
        UserInterface $owner,
        BasketInterface $basket,
        GroupInterface $group
    ): UserInterface|null {
        return $this->redirectedUser;
    }
}
