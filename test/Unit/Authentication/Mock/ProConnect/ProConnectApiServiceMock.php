<?php

/**
 * Copyright Maarch since 2008 under license GPLv3.
 * See the LICENSE.txt file in the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief ProConnectApiServiceMock class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\Authentication\Mock\ProConnect;

use MaarchCourrier\Authentication\Domain\ProConnect\Port\ProConnectApiServiceInterface;
use MaarchCourrier\Authentication\Domain\ProConnect\Problem\ProConnectCouldNotGenerateTokenProblem;
use MaarchCourrier\Authentication\Domain\ProConnect\Problem\ProConnectCouldNotRetrieveUserInfosProblem;

class ProConnectApiServiceMock implements ProConnectApiServiceInterface
{
    public ?string $accessToken = null;
    public ?string $idToken = null;

    public bool $tokenValidity = true;
    public bool $errorOnTokenGeneration = false;
    public bool $errorOnGetUserInfos = false;

    public function setConfig(array $proConnectConfig, string $authenticationCode, string $nonce): void
    {
        // TODO: Implement setConfig() method.
    }

    /**
     * @return void
     * @throws ProConnectCouldNotGenerateTokenProblem
     */
    public function generateToken(): void
    {
        if ($this->errorOnTokenGeneration) {
            throw new ProConnectCouldNotGenerateTokenProblem('Error on token generation', 400);
        }
        $this->accessToken = "m7KyOEhracSvMkUCcMcvN7NmCWr1s411v8BnyXQcLiE";
        $this->idToken = "eyJhbGciOiJSUzI1NiIsInR5cCI6IkpXVCIsImtpZCI6IkhNdUtEUXdpVzZFSXdpdzJhNTlhdWxJTUhxYlF4bEVacm9raFcyRS1oaU0ifQ";
    }

    /**
     * @return bool
     */
    public function isTokenValid(): bool
    {
        return $this->tokenValidity;
    }

    /**
     * @return string[]
     * @throws ProConnectCouldNotRetrieveUserInfosProblem
     */
    public function getUserInfos(): array
    {
        if ($this->errorOnGetUserInfos) {
            throw new ProConnectCouldNotRetrieveUserInfosProblem('Error on get user infos', 400);
        }

        return [
            "sub"        => "e7a41249-942d-46b7-b362-5f00d3166ea1",
            "given_name" => "John",
            "usual_name" => "Doe",
            "email"      => "test@fia1.fr"
        ];
    }

    /**
     * @return string|null
     */
    public function getIdToken(): ?string
    {
        return $this->idToken;
    }
}
