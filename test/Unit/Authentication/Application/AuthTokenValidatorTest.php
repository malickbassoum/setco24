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

use DateTimeImmutable;
use Exception;
use MaarchCourrier\Authentication\Application\AuthTokenValidator;
use MaarchCourrier\Core\Domain\User\Port\UserInterface;
use MaarchCourrier\Tests\Unit\User\Mock\UserRepositoryMock;
use PHPUnit\Framework\TestCase;
use stdClass;

class AuthTokenValidatorTest extends TestCase
{
    public UserRepositoryMock $userRepositoryMock;
    public AuthTokenValidator $authTokenValidator;

    protected function setUp(): void
    {
        $this->userRepositoryMock = new UserRepositoryMock();
        $this->authTokenValidator = new AuthTokenValidator($this->userRepositoryMock);
    }

    /**
     * @throws Exception
     */
    public function testCannotValidateANullToken(): void
    {
        $result = $this->authTokenValidator->validate(null);
        $this->assertNull($result);
    }

    /**
     * @throws Exception
     */
    public function testCannotValidateLegacyToken(): void
    {
        $decodedToken = new stdClass();
        $decodedToken->user = new stdClass();
        $decodedToken->user->iid = 99;

        $result = $this->authTokenValidator->validate($decodedToken);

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

        $result = $this->authTokenValidator->validate($decodedToken);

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
        $decodedToken->iat = new DateTimeImmutable();
        $decodedToken->exp = new DateTimeImmutable();
        $decodedToken->sub->id = 1;


        $result = $this->authTokenValidator->validate($decodedToken);

        $this->assertNull($result);
    }

    /**
     * @throws Exception
     */
    public function testCannotValidateWebserviceTokenWhenTheTokenIsExpired(): void
    {
        $decodedToken = new stdClass();
        $decodedToken->sub = new stdClass();
        $decodedToken->sub->id = 1;
        $decodedToken->iat = (new DateTimeImmutable())->getTimestamp();
        $decodedToken->exp = (new DateTimeImmutable())->modify('-1 hour')->getTimestamp();

        $result = $this->authTokenValidator->validate($decodedToken);

        $this->assertNull($result);
    }

    /**
     * @throws Exception
     */
    public function testCanValidateWebserviceTokenWhenTheTokenIsNotExpired(): void
    {
        $decodedToken = new stdClass();
        $decodedToken->sub = new stdClass();
        $decodedToken->sub->id = 1;
        $decodedToken->iat = (new DateTimeImmutable())->getTimestamp();
        $decodedToken->exp = (new DateTimeImmutable())->modify('+1 hour')->getTimestamp();

        $result = $this->authTokenValidator->validate($decodedToken);

        $this->assertNotNull($result);
        $this->assertInstanceOf(UserInterface::class, $result);
        $this->assertSame($decodedToken->sub->id, $result->getId());
    }
}
