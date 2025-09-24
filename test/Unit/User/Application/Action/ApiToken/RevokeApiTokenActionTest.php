<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Revoke Api Token Action Test class
 * @author dev@maarch.org
 */

declare(strict_types=1);

namespace MaarchCourrier\Tests\Unit\User\Application\Action\ApiToken;

use MaarchCourrier\Core\Domain\User\Problem\UserDoesNotExistProblem;
use MaarchCourrier\Tests\CourrierTestCase;
use MaarchCourrier\Tests\Unit\Core\Mock\DatabaseServiceMock;
use MaarchCourrier\Tests\Unit\User\Mock\ApiTokenRepositoryMock;
use MaarchCourrier\Tests\Unit\User\Mock\ApiTokenScheduleServiceMock;
use MaarchCourrier\Tests\Unit\User\Mock\UserRepositoryMock;
use MaarchCourrier\Tests\Unit\User\Mock\ApiTokenMock;
use MaarchCourrier\User\Application\Action\ApiToken\RevokeApiTokenAction;
use MaarchCourrier\User\Domain\Problem\UserTokenNotFoundProblem;

class RevokeApiTokenActionTest extends CourrierTestCase
{
    private ApiTokenRepositoryMock $apiTokenRepository;
    private UserRepositoryMock $userRepository;
    private RevokeApiTokenAction $revokeApiTokenAction;

    protected function setUp(): void
    {
        $this->apiTokenRepository = new ApiTokenRepositoryMock();
        $this->userRepository = new UserRepositoryMock();
        $databaseService = new DatabaseServiceMock();
        $apiTokenScheduleService = new ApiTokenScheduleServiceMock();
        $this->revokeApiTokenAction = new RevokeApiTokenAction(
            $this->apiTokenRepository,
            $this->userRepository,
            $databaseService,
            $apiTokenScheduleService
        );
    }

    /**
     * @throws UserTokenNotFoundProblem
     */
    public function testExecuteThrowsProblemWhenUserDoesNotExist(): void
    {
        $this->userRepository->user = null;

        $this->expectException(UserDoesNotExistProblem::class);

        $this->revokeApiTokenAction->execute(0);
    }

    /**
     * @throws UserDoesNotExistProblem
     */
    public function testExecuteThrowsProblemWhenUserHasNoToken(): void
    {
        $this->apiTokenRepository->token = null;

        $this->expectException(UserTokenNotFoundProblem::class);

        $this->revokeApiTokenAction->execute(1);
    }

    /**
     * @throws UserDoesNotExistProblem
     * @throws UserTokenNotFoundProblem
     */
    public function testExecuteRevokesTokenSuccessfully(): void
    {
        $this->apiTokenRepository->token = new ApiTokenMock();

        $this->revokeApiTokenAction->execute(1);

        $this->assertTrue($this->apiTokenRepository->tokenDeleted);
    }
}
