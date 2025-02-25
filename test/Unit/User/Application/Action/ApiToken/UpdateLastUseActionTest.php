<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Update Last Use Action class
 * @author dev@maarch.org
 */


declare(strict_types=1);

namespace MaarchCourrier\Tests\Unit\User\Application\Action\ApiToken;

use Exception;
use MaarchCourrier\Tests\CourrierTestCase;
use MaarchCourrier\Tests\Unit\User\Mock\ApiTokenRepositoryMock;
use MaarchCourrier\Tests\Unit\User\Mock\UserRepositoryMock;
use MaarchCourrier\Tests\Unit\User\Mock\UserMock;
use MaarchCourrier\Tests\Unit\User\Mock\ApiTokenMock;
use MaarchCourrier\User\Application\Action\ApiToken\UpdateLastUseAction;

class UpdateLastUseActionTest extends CourrierTestCase
{
    private ApiTokenRepositoryMock $apiTokenRepository;
    private UserRepositoryMock $userRepository;
    private UpdateLastUseAction $updateLastUseAction;

    protected function setUp(): void
    {
        $this->apiTokenRepository = new ApiTokenRepositoryMock();
        $this->userRepository = new UserRepositoryMock();
        $this->updateLastUseAction = new UpdateLastUseAction(
            $this->apiTokenRepository,
            $this->userRepository
        );
    }

    public function testExecuteThrowsExceptionWhenUserDoesNotExist(): void
    {

        $this->userRepository->user = null;

        $this->expectException(Exception::class);
        $this->expectExceptionMessage('No token found for this user');

        $this->updateLastUseAction->execute(1);
    }

    public function testExecuteThrowsExceptionWhenUserHasNoToken(): void
    {
        $this->apiTokenRepository->token = null;

        $this->expectException(Exception::class);
        $this->expectExceptionMessage('No token found for this user');

        $this->updateLastUseAction->execute(1);
    }

    public function testExecuteUpdatesLastUseDateSuccessfully(): void
    {
        $this->userRepository->user = new UserMock();
        $this->apiTokenRepository->token = new ApiTokenMock();

        $result = $this->updateLastUseAction->execute(1);

        $this->assertTrue($this->apiTokenRepository->lastUsedDateUpdated);
        $this->assertSame($this->apiTokenRepository->token, $result);
    }
}
