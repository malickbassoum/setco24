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
use MaarchCourrier\ExternalExport\Application\MaarchMobile\LinkToken;
use MaarchCourrier\ExternalExport\Application\MaarchMobile\UnlinkPreferenceNotification;
use MaarchCourrier\ExternalExport\Application\MaarchMobile\UnlinkTokens;
use MaarchCourrier\History\Application\AddHistoryRecord;
use MaarchCourrier\Tests\Unit\History\Mock\HistoryRepositoryMock;
use MaarchCourrier\Tests\Unit\Notification\NotificationsEventsServiceSpy;
use MaarchCourrier\Tests\Unit\User\Mock\UserRepositoryMock;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class UnlinkTokensTest extends TestCase
{
    private AddHistoryRecord $addHistoryRecord;
    private UserRepositoryMock $userRepository;
    private HistoryRepositoryMock $historyRepository;
    private NotificationsEventsServiceSpy $notificationsEventsService;
    private UnlinkTokens $unlinkTokens;

    protected function setUp(): void
    {
        $logger = new NullLogger();
        $this->userRepository = new UserRepositoryMock();
        $this->historyRepository = new HistoryRepositoryMock();
        $this->notificationsEventsService = new NotificationsEventsServiceSpy();

        $this->addHistoryRecord = new AddHistoryRecord(
            $logger,
            $this->historyRepository,
            $this->notificationsEventsService
        );

        $this->unlinkTokens = new UnlinkTokens(
            $logger,
            $this->addHistoryRecord,
            $this->userRepository
        );
    }

    /**
     * @return void
     * @throws UserDoesNotExistProblem
     */
    public function testCannotUnlinkTokensToAnUnknownUserExpectProblem(): void
    {
        $this->expectExceptionObject(new UserDoesNotExistProblem(-1));
        $this->unlinkTokens->execute(-1);
    }

    /**
     * @return void
     * @throws UserDoesNotExistProblem
     */
    public function testUnlinkTokensToAnUserThatHasNoTokens(): void
    {
        $this->unlinkTokens->execute(1);
        $this->assertFalse($this->userRepository->userUpdated);
        $this->assertEmpty($this->userRepository->updatedValues);
    }

    /**
     * @return void
     * @throws UserDoesNotExistProblem
     */
    public function testUnlinkTokensToAnUserThatHasTokens(): void
    {
        $this->userRepository->isMaarchCourrierMobileEnabled = true;
        $this->unlinkTokens->execute(1);
        $expected = ['external_id' => '{"preferenceNotifMCM":["bannette1","bannette2"]}'];
        $this->assertSame($expected, $this->userRepository->updatedValues);
    }
}