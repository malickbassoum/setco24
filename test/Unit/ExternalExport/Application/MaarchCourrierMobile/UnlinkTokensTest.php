<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Unlink Tokens Test
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\ExternalExport\Application\MaarchCourrierMobile;

use MaarchCourrier\Core\Domain\User\Problem\UserDoesNotExistProblem;
use MaarchCourrier\ExternalExport\Application\MaarchMobile\UnlinkTokens;
use MaarchCourrier\ExternalExport\Domain\MaarchMobile\Problem\CannotUnlinkAnOtherUserMobileInformationProblem;
use MaarchCourrier\History\Application\AddHistoryRecord;
use MaarchCourrier\Tests\Unit\History\Mock\HistoryRepositoryMock;
use MaarchCourrier\Tests\Unit\Notification\NotificationsEventsServiceSpy;
use MaarchCourrier\Tests\Unit\User\Mock\CurrentUserInformationsMock;
use MaarchCourrier\Tests\Unit\User\Mock\UserRepositoryMock;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class UnlinkTokensTest extends TestCase
{
    private AddHistoryRecord $addHistoryRecord;
    private UserRepositoryMock $userRepository;
    private CurrentUserInformationsMock $currentUserInformations;
    private HistoryRepositoryMock $historyRepository;
    private NotificationsEventsServiceSpy $notificationsEventsService;
    private UnlinkTokens $unlinkTokens;
    private int $apiUserId;

    protected function setUp(): void
    {
        $logger = new NullLogger();
        $this->userRepository = new UserRepositoryMock();
        $this->currentUserInformations = new CurrentUserInformationsMock();
        $this->historyRepository = new HistoryRepositoryMock();
        $this->notificationsEventsService = new NotificationsEventsServiceSpy();

        // The logged-in user who updates their mobile app notification information
        $this->currentUserInformations->userId = 1;
        // The user to apply the changes to
        $this->apiUserId = 1;

        $this->addHistoryRecord = new AddHistoryRecord(
            $logger,
            $this->historyRepository,
            $this->notificationsEventsService
        );

        $this->unlinkTokens = new UnlinkTokens(
            $logger,
            $this->addHistoryRecord,
            $this->userRepository,
            $this->currentUserInformations
        );
    }

    /**
     * @return void
     * @throws UserDoesNotExistProblem
     * @throws CannotUnlinkAnOtherUserMobileInformationProblem
     */
    public function testCannotUnlinkTokensToAnUnknownUserExpectProblem(): void
    {
        $this->apiUserId = -1;
        $this->expectExceptionObject(new UserDoesNotExistProblem($this->apiUserId));
        $this->unlinkTokens->execute($this->apiUserId);
    }

    /**
     * @return void
     * @throws CannotUnlinkAnOtherUserMobileInformationProblem
     * @throws UserDoesNotExistProblem
     */
    public function testCannotUnlinkTokenToAnOtherUserExpectProblem(): void
    {
        $this->currentUserInformations->userId = 13;
        $this->expectExceptionObject(
            new CannotUnlinkAnOtherUserMobileInformationProblem($this->apiUserId)
        );
        $this->unlinkTokens->execute($this->apiUserId);
    }

    /**
     * @return void
     * @throws UserDoesNotExistProblem
     * @throws CannotUnlinkAnOtherUserMobileInformationProblem
     */
    public function testUnlinkTokensToAnUserThatHasNoTokens(): void
    {
        $this->unlinkTokens->execute($this->apiUserId);
        $this->assertFalse($this->userRepository->userUpdated);
        $this->assertEmpty($this->userRepository->updatedValues);
    }

    /**
     * @return void
     * @throws UserDoesNotExistProblem
     * @throws CannotUnlinkAnOtherUserMobileInformationProblem
     */
    public function testUnlinkTokensToAnUserThatHasTokens(): void
    {
        $this->userRepository->isMaarchCourrierMobileEnabled = true;
        $this->unlinkTokens->execute($this->apiUserId);
        $expected = ['external_id' => '{"preferenceNotifMCM":["bannette1","bannette2"]}'];
        $this->assertSame($expected, $this->userRepository->updatedValues);
    }
}