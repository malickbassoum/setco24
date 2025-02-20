<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Auth Token Validator class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Authentication\Application;

use DateTimeImmutable;
use MaarchCourrier\Core\Domain\User\Port\UserInterface;
use MaarchCourrier\Core\Domain\User\Port\UserRepositoryInterface;
use stdClass;

class AuthTokenValidator
{
    public function __construct(public readonly UserRepositoryInterface $userRepository)
    {
    }

    public function validate(?stdClass $decodedToken): ?UserInterface
    {
        if ($decodedToken == null) {
            return null;
        }

        //Legacy user token - logic for tokens generated from :
        //- AuthenticationController::getJWT
        //- AuthenticationController::getRefreshJWT
        //- AuthenticationController::getResetJWT
        if (
            !empty($decodedToken->user->id ?? null) &&
            !isset($decodedToken->iat, $decodedToken->exp, $decodedToken->sub->id)
        ) {
            return $this->userRepository->getUserById((int)$decodedToken->user->id);
        } elseif (
            !isset($decodedToken->user) &&
            !empty($decodedToken->iat ?? null) &&
            !empty($decodedToken->exp ?? null) &&
            is_int($decodedToken->exp) &&
            !empty($decodedToken->sub->id ?? null)
        ) {
            //For webservice tokens
            $today = new DateTimeImmutable();
            $expirationDate = (new DateTimeImmutable())->setTimestamp($decodedToken->exp);

            if ($today < $expirationDate) {
                return $this->userRepository->getUserById((int)$decodedToken->sub->id);
            }
        }

        return null;
    }
}
