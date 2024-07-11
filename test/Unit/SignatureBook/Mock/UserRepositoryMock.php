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

namespace MaarchCourrier\Tests\Unit\SignatureBook\Mock;

use MaarchCourrier\Core\Domain\User\Port\UserRepositoryInterface;
use MaarchCourrier\User\Domain\User;

class UserRepositoryMock implements UserRepositoryInterface
{
    public bool $doesUserExist = true;
    public bool $doesInternalParapheurExist = false;

    public function getUserById(int $userId): ?User
    {
        if ($userId <= 0 || !$this->doesUserExist) {
            return null;
        }

        $userArray = [
            'id'          => $userId,
            'user_id'     => 'testLogin',
            'firstName'   => 'first',
            'lastName'    => 'last',
            'mail'        => 'test@test.com',
            'phone'       => '0712345678',
            'external_id' => '[]'
        ];

        if ($this->doesInternalParapheurExist) {
            $userArray['external_id'] = '{"internalParapheur": 1}';
        }

        return User::createFromArray($userArray);
    }
}
