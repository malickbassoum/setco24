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
use MaarchCourrier\Core\Domain\User\UserMode;
use MaarchCourrier\Tests\Unit\Core\Mock\DatabaseServiceMock;
use MaarchCourrier\Tests\Unit\User\Mock\ApiTokenRepositoryMock;
use MaarchCourrier\Tests\Unit\User\Mock\ApiTokenMock;
use MaarchCourrier\Tests\Unit\User\Mock\ApiTokenScheduleServiceMock;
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
    private DatabaseServiceMock $databaseService;
    private ApiTokenScheduleServiceMock $apiTokenScheduleService;
    private CreateApiTokenAction $createApiTokenAction;

    public ApiTokenMock $token;

    protected function setUp(): void
    {
        $this->apiTokenRepository = new ApiTokenRepositoryMock();
        $this->userRepository = new UserRepositoryMock();
        $this->databaseService = new DatabaseServiceMock();
        $this->apiTokenScheduleService = new ApiTokenScheduleServiceMock();
        $this->createApiTokenAction = new CreateApiTokenAction(
            $this->apiTokenRepository,
            $this->userRepository,
            $this->databaseService,
            $this->apiTokenScheduleService
        );

        $this->token = new ApiTokenMock();
        $this->userRepository->doesUserExist = true;
        $this->userRepository->userMode = UserMode::REST;
    }

    /**
     * @throws UserIsNotInRestModeProblem
     * @throws ExpirationDateMustBeInTheFutureProblem
     * @throws UserHaveAlreadyTokenProblem
     * @throws TokenExpirationDateExceedProblem
     */
    public function testItShouldThrowProblemWhenUserNotFound(): void
    {
        $this->userRepository->user = null;
        $this->expectException(UserDoesNotExistProblem::class);

        $this->createApiTokenAction->execute(0, new DateTimeImmutable('+1 day'));
    }

    /**
     * @throws UserDoesNotExistProblem
     * @throws UserIsNotInRestModeProblem
     * @throws UserHaveAlreadyTokenProblem
     * @throws TokenExpirationDateExceedProblem
     */
    public function testItShouldThrowProblemWhenExpirationDateIsInPast(): void
    {
        $this->expectException(ExpirationDateMustBeInTheFutureProblem::class);

        $this->createApiTokenAction->execute(1, new DateTimeImmutable('-1 day'));
    }

    /**
     * @throws UserDoesNotExistProblem
     * @throws UserIsNotInRestModeProblem
     * @throws ExpirationDateMustBeInTheFutureProblem
     * @throws UserHaveAlreadyTokenProblem
     */
    public function testItShouldThrowProblemWhenExpirationDateExceedsOneYear(): void
    {
        $this->expectException(TokenExpirationDateExceedProblem::class);
        $this->expectExceptionMessage(_TOKEN_DURATION_TOO_LONG_ERROR);

        $this->createApiTokenAction->execute(1, new DateTimeImmutable('+2 years'));
    }

    /**
     * @throws UserDoesNotExistProblem
     * @throws UserIsNotInRestModeProblem
     * @throws ExpirationDateMustBeInTheFutureProblem
     * @throws TokenExpirationDateExceedProblem
     */
    public function testItShouldThrowProblemWhenUserHasValidToken(): void
    {
        $this->token->isExpired = false;
        $this->apiTokenRepository->token = $this->token;

        $this->expectException(UserHaveAlreadyTokenProblem::class);

        $this->createApiTokenAction->execute(1, new DateTimeImmutable('+1 day'));
    }

    /**
     * @throws UserDoesNotExistProblem
     * @throws ExpirationDateMustBeInTheFutureProblem
     * @throws UserHaveAlreadyTokenProblem
     * @throws TokenExpirationDateExceedProblem
     */
    public function testItShouldThrowProblemWhenUserIsNotInRestMode(): void
    {
        $this->userRepository->userMode = UserMode::STANDARD;
        $this->expectException(UserIsNotInRestModeProblem::class);

        $this->createApiTokenAction->execute(1, new DateTimeImmutable('+1 day'));
    }

    /**
     * @throws UserDoesNotExistProblem
     * @throws UserIsNotInRestModeProblem
     * @throws ExpirationDateMustBeInTheFutureProblem
     * @throws UserHaveAlreadyTokenProblem
     * @throws TokenExpirationDateExceedProblem
     */
    public function testItShouldCreateApiTokenSuccessfully(): void
    {
        $userId = 1;
        $expirationDate = new DateTimeImmutable('+1 day');

        $token = $this->createApiTokenAction->execute($userId, $expirationDate);

        $this->assertEquals('generated_token', $token->getToken());
        $this->assertEquals($expirationDate, $token->getExpirationDate());
    }
}
