<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Authenticate Service Mock class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\Authentication\Mock;

use MaarchCourrier\Authentication\Domain\AuthenticateServiceInterface;

class AuthenticateServiceSpy implements AuthenticateServiceInterface
{
    public bool $userExist = true;
    public bool $passwordVerificationSuccessful = true;

    public function authentication(string $login, string $password): bool
    {
        return $this->userExist && $this->passwordVerificationSuccessful;
    }
}
