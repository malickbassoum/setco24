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
use Exception;
use MaarchCourrier\Tests\Unit\User\Mock\ApiTokenRepositoryMock;
use MaarchCourrier\Tests\Unit\User\Mock\UserMock;
use MaarchCourrier\Tests\Unit\User\Mock\ApiTokenMock;
use MaarchCourrier\Tests\Unit\User\Mock\UserRepositoryMock;
use MaarchCourrier\User\Application\Action\ApiToken\CreateApiTokenAction;
use MaarchCourrier\User\Domain\Port\ApiTokenInterface;
use PHPUnit\Framework\TestCase;

class CreateApiTokenActionTest extends TestCase
{
    private ApiTokenRepositoryMock $apiTokenRepository;
    private UserRepositoryMock $userRepository;
    private CreateApiTokenAction $createApiTokenAction;
    private ApiTokenMock $token;

    protected function setUp(): void
    {
        $this->apiTokenRepository = new ApiTokenRepositoryMock();
        $this->userRepository = new UserRepositoryMock();
        $this->createApiTokenAction = new CreateApiTokenAction($this->apiTokenRepository, $this->userRepository);
        
        $this->user = new UserMock();
        $this->token = new ApiTokenMock();
        
    }

    public function testItShouldThrowExceptionWhenUserNotFound(): void
    {
        $this->expectException(Exception::class);
        $this->expectExceptionMessage('User not found');

        $this->createApiTokenAction->execute(0, new DateTimeImmutable('+1 day'));
    }

    public function testItShouldThrowExceptionWhenExpirationDateIsInPast(): void
    {
        $this->expectException(Exception::class);
        $this->expectExceptionMessage('Expiration date must be in the future');

        $this->createApiTokenAction->execute(1, new DateTimeImmutable('-1 day'));
    }

    public function testItShouldThrowExceptionWhenExpirationDateExceedsOneYear(): void
    {
        $this->expectException(Exception::class);
        $this->expectExceptionMessage('Token expiration date cannot exceed 1 year');

        $this->createApiTokenAction->execute(1, new DateTimeImmutable('+2 years'));
    }

    public function testItShouldThrowExceptionWhenUserHasValidToken(): void
    {
        $this->token->isExpired = false;
        $this->apiTokenRepository->token = $this->token;

        $this->expectException(Exception::class);
        $this->expectExceptionMessage('User already has a valid token');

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