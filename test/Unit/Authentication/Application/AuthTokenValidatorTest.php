<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Auth Token Validator Test class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\Authentication\Application;

use Exception;
use MaarchCourrier\Authentication\Application\AuthTokenValidator;
use MaarchCourrier\Core\Domain\User\Port\UserInterface;
use MaarchCourrier\Tests\Unit\Core\Mock\TokenServiceMock;
use MaarchCourrier\Tests\Unit\User\Mock\ApiTokenMock;
use MaarchCourrier\Tests\Unit\User\Mock\ApiTokenRepositoryMock;
use MaarchCourrier\Tests\Unit\User\Mock\UserRepositoryMock;
use MaarchCourrier\User\Domain\User;
use PHPUnit\Framework\TestCase;
use stdClass;

class AuthTokenValidatorTest extends TestCase
{
    public UserRepositoryMock $userRepositoryMock;
    public AuthTokenValidator $authTokenValidator;
    public TokenServiceMock $tokenServiceMock;
    public ApiTokenRepositoryMock $apiTokenRepositoryMock;

    protected function setUp(): void
    {
        $this->userRepositoryMock = new UserRepositoryMock();
        $this->tokenServiceMock = new TokenServiceMock();
        $this->apiTokenRepositoryMock = new ApiTokenRepositoryMock();

        $this->authTokenValidator = new AuthTokenValidator(
            $this->userRepositoryMock,
            $this->tokenServiceMock,
            $this->apiTokenRepositoryMock
        );
    }

    /**
     * @throws Exception
     */
    public function testCannotValidateLegacyToken(): void
    {
        /*$decodedToken = new stdClass();
        $decodedToken->user = new stdClass();
        $decodedToken->user->iid = 99;*/
        $this->tokenServiceMock->canDecodeToken = false;

        $result = $this->authTokenValidator->validate('testToken');

        $this->assertNull($result);
    }

    /**
     * @throws Exception
     */
    public function testCanValidateLegacyToken(): void
    {
        $decodedToken = new stdClass();
        $decodedToken->user = new stdClass();
        $decodedToken->user->id = 1;

        $this->tokenServiceMock->decodedToken = $decodedToken;
        $this->tokenServiceMock->canDecodeToken = true;

        $result = $this->authTokenValidator->validate('testToken');

        $this->assertNotNull($result);
        $this->assertInstanceOf(UserInterface::class, $result);
        $this->assertSame($decodedToken->user->id, $result->getId());
    }

    /**
     * @throws Exception
     */
    public function testCannotValidateWebserviceTokenWhenBothTokenFormatArePresent(): void
    {
        $decodedToken = new stdClass();
        $decodedToken->user = new stdClass();
        $decodedToken->sub = new stdClass();

        $decodedToken->user->id = 1;
        $decodedToken->sub->id = 1;

        $this->tokenServiceMock->decodedToken = $decodedToken;
        $this->tokenServiceMock->canDecodeToken = true;

        $result = $this->authTokenValidator->validate('testToken');

        $this->assertNull($result);
    }

    /**
     * @throws Exception
     */
    public function testCannotValidateWebserviceTokenWhenLongTimeTokenIsSendButNotSameAsUser(): void
    {
        $decodedToken = new stdClass();
        $decodedToken->sub = new stdClass();
        $decodedToken->sub->id = 1;

        $this->tokenServiceMock->decodedToken = $decodedToken;
        $this->tokenServiceMock->canDecodeToken = true;

        $result = $this->authTokenValidator->validate('testToken');

        $this->assertNull($result);
    }

    public function testCanValidateWebserviceTokenWhenLongTimeTokenIsSendAndSameAsUser(): void
    {
        $decodedToken = new stdClass();
        $decodedToken->sub = new stdClass();
        $decodedToken->sub->id = 1;

        $this->tokenServiceMock->decodedToken = $decodedToken;
        $this->tokenServiceMock->canDecodeToken = true;

        $user = new User();
        $user->setId($decodedToken->sub->id);

        $this->userRepositoryMock->user = $user;
        $this->apiTokenRepositoryMock->token = new ApiTokenMock();
        $this->apiTokenRepositoryMock->token->setUser($user);

        $result = $this->authTokenValidator->validate('fake-token');

        $this->assertNotNull($result);
        $this->assertInstanceOf(UserInterface::class, $result);
        $this->assertSame($decodedToken->sub->id, $result->getId());
    }
}
