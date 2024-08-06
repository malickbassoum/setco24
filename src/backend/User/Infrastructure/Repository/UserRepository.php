<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief User Repository Repository
 * @author dev@maarch.org
 */

namespace MaarchCourrier\User\Infrastructure\Repository;

use Exception;
use MaarchCourrier\Core\Domain\User\Port\UserRepositoryInterface;
use MaarchCourrier\User\Domain\User;
use User\models\UserModel;

class UserRepository implements UserRepositoryInterface
{
    /**
     * @param int $userId
     *
     * @return ?User
     * @throws Exception
     */
    public function getUserById(int $userId): ?User
    {
        if ($userId <= 0) {
            return null;
        }

        $user = UserModel::getById([
            'id'     => $userId,
            'select' => ['id', 'user_id', 'firstName', 'lastName', 'mail', 'phone', 'external_id']
        ]);

        if (empty($user)) {
            return null;
        }

        return User::createFromArray($user);
    }
}
