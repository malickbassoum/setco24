<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @file CreateApiTokenActionTest.php
 * @brief Create Api Token Action Test Class
 */

declare(strict_types=1);

namespace MaarchCourrier\Tests\Unit\User\Application\Action\ApiToken;

use DateTimeImmutable;
use MaarchCourrier\Core\Domain\User\Problem\UserDoesNotExistProblem;
use MaarchCourrier\Tests\Unit\User\Mock\ApiTokenRepositoryMock;
use MaarchCourrier\Tests\Unit\User\Mock\ApiTokenMock;
use MaarchCourrier\Tests\Unit\User\Mock\UserRepositoryMock;
use MaarchCourrier\User\Application\Action\ApiToken\CreateApiTokenAction;
use MaarchCourrier\User\Domain\Port\ApiTokenInterface;
use MaarchCourrier\User\Domain\Problem\ExpirationDateMustBeInTheFutureProblem;
use MaarchCourrier\User\Domain\Problem\TokenExpirationDateExceedProblem;
use MaarchCourrier\User\Domain\Problem\UserHaveAlreadyTokenProblem;
use MaarchCourrier\User\Domain\Problem\UserIsNotInRestModeProblem;
use PHPUnit\Framework\TestCase;

class CreateApiTokenActionTest extends TestCase
{
    private ApiTokenRepositoryMock $apiTokenRepository;
    private UserRepositoryMock $userRepository;
    private CreateApiTokenAction $createApiTokenAction;

    protected function setUp(): void
    {
        $this->apiTokenRepository = new ApiTokenRepositoryMock();
        $this->userRepository = new UserRepositoryMock();
        $this->createApiTokenAction = new CreateApiTokenAction($this->apiTokenRepository, $this->userRepository);
    }

    public function testItShouldThrowProblemWhenUserNotFound(): void
    {
        $this->userRepository->
        $this->expectException(UserDoesNotExistProblem::class);

        $this->createApiTokenAction->execute(0, new DateTimeImmutable('+1 day'));
    }

    public function testItShouldThrowProblemWhenExpirationDateIsInPast(): void
    {
//        $userArray =  $this->userRepository->userArray;
//        $userArray[0]['mode'] = 'rest';
//        $this->userRepository->userArray = $userArray;
        $
        $this->expectException(ExpirationDateMustBeInTheFutureProblem::class);

        $this->createApiTokenAction->execute(1, new DateTimeImmutable('-1 day'));
    }

    public function testItShouldThrowProblemWhenExpirationDateExceedsOneYear(): void
    {
        $this->expectException(TokenExpirationDateExceedProblem::class);
        $this->expectExceptionMessage('Token expiration date cannot exceed 1 year');

        $this->createApiTokenAction->execute(1, new DateTimeImmutable('+2 years'));
    }

    public function testItShouldThrowProblemWhenUserHasValidToken(): void
    {
        $this->token = new ApiTokenMock();
        $this->token->isExpired = false;
        $this->apiTokenRepository->token = $this->token;

        $this->expectException(UserHaveAlreadyTokenProblem::class);

        $this->createApiTokenAction->execute(1, new DateTimeImmutable('+1 day'));
    }

    public function testItShouldThrowProblemWhenUserIsNotInRestMode(): void
    {

        $this->expectException(UserIsNotInRestModeProblem::class);
        $this->expectExceptionMessage('User is not in rest mode');

        $this->createApiTokenAction->execute(1, new DateTimeImmutable('+1 day'));
    }

    public function testItShouldCreateApiTokenSuccessfully(): void
    {
        $userId = 1;
        $expirationDate = new DateTimeImmutable('+1 day');

        $token = $this->createApiTokenAction->execute($userId, $expirationDate);

        $this->assertInstanceOf(ApiTokenInterface::class, $token);
        $this->assertEquals('generated_token', $token->getToken());
        $this->assertEquals($expirationDate, $token->getExpirationDate());
    }
} 