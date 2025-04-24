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

class ProConnectApiServiceMock implements ProConnectApiServiceInterface
{
    public ?string $accessToken = null;
    public ?string $idToken = null;

    public function setConfig(array $proConnectConfig, string $authenticationCode, string $nonce): void
    {
        // TODO: Implement setConfig() method.
    }

    public function generateToken(): void
    {
        $this->accessToken = "m7KyOEhracSvMkUCcMcvN7NmCWr1s411v8BnyXQcLiE";
        $this->idToken = "eyJhbGciOiJSUzI1NiIsInR5cCI6IkpXVCIsImtpZCI6IkhNdUtEUXdpVzZFSXdpdzJhNTlhdWxJTUhxYlF4bEVacm9raFcyRS1oaU0ifQ";
    }

    public function isTokenValid(): bool
    {
        return true;
    }

    public function getUserInfos(): array
    {
        return [
            "sub"        => "e7a41249-942d-46b7-b362-5f00d3166ea1",
            "given_name" => "John",
            "usual_name" => "Doe",
            "email"      => "test@fia1.fr"
        ];
    }

    public function getIdToken(): ?string
    {
        return $this->idToken;
    }
}
