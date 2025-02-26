<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Api Authentication Test class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\Authentication\Application;

use MaarchCourrier\Authentication\Application\ApiAuthentication;
use MaarchCourrier\Core\Domain\User\Port\UserInterface;
use MaarchCourrier\Core\Domain\User\UserMode;
use MaarchCourrier\Tests\Unit\Authentication\Mock\AuthenticateServiceSpy;
use MaarchCourrier\Tests\Unit\Core\Mock\EnvironmentMock;
use MaarchCourrier\Tests\Unit\Core\Mock\TokenServiceMock;
use MaarchCourrier\Tests\Unit\User\Mock\ApiTokenRepositoryMock;
use MaarchCourrier\Tests\Unit\User\Mock\UserRepositoryMock;
use MaarchCourrier\User\Domain\ApiToken;
use PHPUnit\Framework\TestCase;
use stdClass;

class ApiAuthenticationTest extends TestCase
{
    public EnvironmentMock $environment;
    public UserRepositoryMock $userRepositoryMock;
    public AuthenticateServiceSpy $authenticateServiceSpy;
    public TokenServiceMock $tokenServiceMock;
    public ApiTokenRepositoryMock $apiTokenRepositoryMock;
    public ApiAuthentication $apiAuthentication;

    protected function setUp(): void
    {
        $this->environment = new EnvironmentMock();
        $this->userRepositoryMock = new UserRepositoryMock();
        $this->authenticateServiceSpy = new AuthenticateServiceSpy();
        $this->tokenServiceMock = new TokenServiceMock();
        $this->apiTokenRepositoryMock = new ApiTokenRepositoryMock();

        $this->apiAuthentication = new ApiAuthentication(
            $this->environment,
            $this->userRepositoryMock,
            $this->authenticateServiceSpy,
            $this->tokenServiceMock,
            $this->apiTokenRepositoryMock
        );
    }

    public function testCannotValidBasicAuthenticationWhenBasicAuthNotAllowed(): void
    {
        $this->environment->loggingMethod = 'ldap';
        $this->environment->serverVariables = [
            'PHP_AUTH_USER' => 'username',
            'PHP_AUTH_PW'   => 'password'
        ];

        $user = $this->apiAuthentication->execute();

        $this->assertEmpty($user);
        $this->assertFalse($this->apiAuthentication->isBasicAuthAllowed());
        $this->assertFalse($this->userRepositoryMock->userUpdated);
    }

    public function testCannotValidBasicAuthenticationWhenWebServiceUserAsAnApiToken(): void
    {
        $this->userRepositoryMock->userMode = UserMode::REST;
        $this->apiTokenRepositoryMock->token = (new ApiToken())
            ->setToken('my token here');
        $this->environment->serverVariables = [
            'PHP_AUTH_USER' => 'username',
            'PHP_AUTH_PW'   => 'password'
        ];

        $user = $this->apiAuthentication->execute();

        $this->assertEmpty($user);
        $this->assertFalse($this->apiAuthentication->isBasicAuthAllowed());
        $this->assertFalse($this->userRepositoryMock->userUpdated);
    }

    public function testCannotValidBasicAuthenticationWhenUserDoesNotExist(): void
    {
        $this->environment->serverVariables = [
            'PHP_AUTH_USER' => 'username',
            'PHP_AUTH_PW'   => 'password'
        ];
        $this->authenticateServiceSpy->userExist = false;

        $user = $this->apiAuthentication->execute();

        $this->assertEmpty($user);
        $this->assertFalse($this->userRepositoryMock->userUpdated);
    }

    public function testCannotValidBasicAuthenticationWhenUserPasswordDoesNotMatch(): void
    {
        $this->environment->serverVariables = [
            'PHP_AUTH_USER' => 'username',
            'PHP_AUTH_PW'   => 'password'
        ];
        $this->authenticateServiceSpy->passwordVerificationSuccessful = false;

        $user = $this->apiAuthentication->execute();

        $this->assertEmpty($user);
        $this->assertFalse($this->userRepositoryMock->userUpdated);
    }

    public function testCanValidBasicAuthentication(): void
    {
        $this->environment->serverVariables = [
            'PHP_AUTH_USER' => 'username',
            'PHP_AUTH_PW'   => 'password'
        ];

        $user = $this->apiAuthentication->execute();

        $this->assertNotEmpty($user);
        $this->assertInstanceOf(UserInterface::class, $user);
        $this->assertNotEmpty($user->getId());
        $this->assertTrue($this->userRepositoryMock->userUpdated);
    }

    public function testCannotValidBearerAuthenticationWithoutBearerToken(): void
    {
        $authorizationHeaders = [];
        $user = $this->apiAuthentication->execute($authorizationHeaders);
        $this->assertEmpty($user);
        $this->assertFalse($this->userRepositoryMock->userUpdated);
    }

    public function testCannotDecodeBearerTokenForAuthentication(): void
    {
        $this->tokenServiceMock->canDecodeToken = false;
        $token = "eyJ0eXAiOiJKV1.QiLCJhbGciOiJI.UzI1NiJ9";
        $authorizationHeaders = ["Bearer $token"];

        $user = $this->apiAuthentication->execute($authorizationHeaders);

        $this->assertEmpty($user);
        $this->assertSame($token, $this->tokenServiceMock->latestToken);
        $this->assertSame($token, $this->environment->getGlobalVariables()['token']);
        $this->assertFalse($this->userRepositoryMock->userUpdated);
    }

    public function testCanValidBearerAuthentication(): void
    {
        $token = "eyJ0eXAiOiJKV1.QiLCJhbGciOiJI.UzI1NiJ9";
        $authorizationHeaders = ["Bearer $token"];
        $this->tokenServiceMock->decodedToken = new stdClass();
        $this->tokenServiceMock->decodedToken->user = new stdClass();
        $this->tokenServiceMock->decodedToken->user->id = 1;

        $user = $this->apiAuthentication->execute($authorizationHeaders);

        $this->assertNotEmpty($user);
        $this->assertSame($token, $this->tokenServiceMock->latestToken);
        $this->assertSame($token, $this->environment->getGlobalVariables()['token']);
        $this->assertTrue($this->userRepositoryMock->userUpdated);
    }
}
