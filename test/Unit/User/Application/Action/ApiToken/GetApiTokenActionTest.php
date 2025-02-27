<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @file GetApiTokenActionTest.php
 * @brief Get Api Token Action Test Class
 */

declare(strict_types=1);

namespace MaarchCourrier\Tests\Unit\User\Application\Action\ApiToken;

use MaarchCourrier\Core\Domain\User\Problem\UserDoesNotExistProblem;
use MaarchCourrier\Tests\CourrierTestCase;
use MaarchCourrier\Tests\Unit\User\Mock\ApiTokenRepositoryMock;
use MaarchCourrier\Tests\Unit\User\Mock\UserRepositoryMock;
use MaarchCourrier\Tests\Unit\User\Mock\ApiTokenMock;
use MaarchCourrier\User\Application\Action\ApiToken\GetApiTokenAction;
use MaarchCourrier\User\Domain\Problem\UserTokenNotFoundProblem;

class GetApiTokenActionTest extends CourrierTestCase
{
    private ApiTokenRepositoryMock $apiTokenRepository;
    private UserRepositoryMock $userRepository;
    private GetApiTokenAction $getApiTokenAction;

    protected function setUp(): void
    {
        $this->apiTokenRepository = new ApiTokenRepositoryMock();
        $this->userRepository = new UserRepositoryMock();
        $this->getApiTokenAction = new GetApiTokenAction(
            $this->apiTokenRepository,
            $this->userRepository
        );
    }

    public function testExecuteThrowsProblemWhenUserDoesNotExist(): void
    {
        $this->userRepository->user = null;

        $this->expectException(UserDoesNotExistProblem::class);

        $this->getApiTokenAction->execute(0);
    }

    public function testExecuteThrowsProblemWhenUserHasNoToken(): void
    {
        $this->apiTokenRepository->token = null;

        $this->expectException(UserTokenNotFoundProblem::class);

        $this->getApiTokenAction->execute(1);
    }

    public function testExecuteReturnsApiTokenSuccessfully(): void
    {
        $this->apiTokenRepository->token = new ApiTokenMock();

        $result = $this->getApiTokenAction->execute(1);

        $this->assertSame($this->apiTokenRepository->token, $result);
    }
} 