<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Api Token Repository class
 * @author dev@maarch.org
 */

declare(strict_types=1);

namespace MaarchCourrier\User\Infrastructure\Repository;

use DateTimeImmutable;
use Exception;
use Firebase\JWT\JWT;
use MaarchCourrier\Core\Domain\User\Port\ApiTokenRepositoryInterface;
use MaarchCourrier\Core\Domain\User\Port\UserInterface;
use MaarchCourrier\User\Domain\ApiToken;
use MaarchCourrier\User\Domain\Port\ApiTokenInterface;
use SrcCore\models\CoreConfigModel;
use User\models\UserModel;

class ApiTokenRepository implements ApiTokenRepositoryInterface
{
    /**
     * Retrieves an API token by user.
     *
     * @param UserInterface $user The user object
     * @return ?ApiToken Returns an ApiToken object or null if token not found
     * @throws Exception
     */
    public function getByUser(UserInterface $user): ?ApiToken
    {
        $userData = UserModel::getById(['id' => $user->getId(), 'select' => ['long_time_token']]);
        if (empty($userData['long_time_token'])) {
            return null;
        }

        $tokenData = json_decode($userData['long_time_token'], true);
        if (
            empty($tokenData) || empty($tokenData['token']) || empty($tokenData['creation_date']) ||
            empty($tokenData['expiration_date'])
        ) {
            return null;
        }

        $token = new ApiToken();
        $token->setUser($user)
            ->setToken($tokenData['token'])
            ->setCreationDate(new DateTimeImmutable($tokenData['creation_date']))
            ->setExpirationDate(new DateTimeImmutable($tokenData['expiration_date']));

        if (!empty($tokenData['last_used_date'])) {
            $token->setLastUsedDate(new DateTimeImmutable($tokenData['last_used_date']));
        }

        return $token;
    }

    /**
     * @throws Exception
     */
    public function save(ApiTokenInterface $token): void
    {
        UserModel::update([
            'set'   => ['long_time_token' => json_encode($token->toArray())],
            'where' => ['id = ?'],
            'data'  => [$token->getUser()->getId()]
        ]);
    }

    /**
     * @throws Exception
     */
    public function delete(ApiTokenInterface $token): void
    {
        UserModel::update([
            'set'   => ['long_time_token' => '[]'],
            'where' => ['id = ?'],
            'data'  => [$token->getUser()->getId()]
        ]);
    }

    /**
     * @throws Exception
     */
    public function updateLastUsedDate(ApiTokenInterface $token): void
    {
        $token->setLastUsedDate(new DateTimeImmutable());
        $this->save($token);
    }

    /**
     * @throws Exception
     */
    public function generateToken(
        int $userId,
        DateTimeImmutable $creationDate,
        DateTimeImmutable $expirationDate
    ): string {
        $user = UserModel::getById([
            'id'     => $userId,
            'select' => ['id', 'firstname', 'lastname', 'status', 'user_id as login']
        ]);

        if (empty($user)) {
            throw new Exception('User not found');
        }

        $token = [
            'iat' => $creationDate->getTimestamp(),
            'exp' => $expirationDate->getTimestamp(),
            'sub' => $user
        ];

        return JWT::encode($token, CoreConfigModel::getEncryptKey(), 'HS256');
    }
}
