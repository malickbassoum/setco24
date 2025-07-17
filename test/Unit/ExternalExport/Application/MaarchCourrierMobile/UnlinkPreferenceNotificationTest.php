<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Unlink Preference Notification Test
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\ExternalExport\Application\MaarchCourrierMobile;

use MaarchCourrier\Core\Domain\User\Problem\UserDoesNotExistProblem;
use MaarchCourrier\ExternalExport\Application\MaarchMobile\LinkToken;
use MaarchCourrier\ExternalExport\Application\MaarchMobile\UnlinkPreferenceNotification;
use MaarchCourrier\History\Application\AddHistoryRecord;
use MaarchCourrier\Tests\Unit\History\Mock\HistoryRepositoryMock;
use MaarchCourrier\Tests\Unit\Notification\NotificationsEventsServiceSpy;
use MaarchCourrier\Tests\Unit\User\Mock\UserRepositoryMock;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class UnlinkPreferenceNotificationTest extends TestCase
{
    private AddHistoryRecord $addHistoryRecord;
    private UserRepositoryMock $userRepository;
    private HistoryRepositoryMock $historyRepository;
    private NotificationsEventsServiceSpy $notificationsEventsService;
    private UnlinkPreferenceNotification $unlinkPreferenceNotification;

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

        $this->unlinkPreferenceNotification = new UnlinkPreferenceNotification(
            $logger,
            $this->addHistoryRecord,
            $this->userRepository
        );
    }

    /**
     * @return void
     * @throws UserDoesNotExistProblem
     */
    public function testCannotUnlinkPreferenceNotificationToAnUnknownUserExpectProblem(): void
    {
        $this->expectExceptionObject(new UserDoesNotExistProblem(-1));
        $this->unlinkPreferenceNotification->execute(-1);
    }

    /**
     * @return void
     * @throws UserDoesNotExistProblem
     */
    public function testUnlinkPreferenceNotificationToAnUserThatHasNoPreference(): void
    {
        $this->unlinkPreferenceNotification->execute(1);
        $this->assertFalse($this->userRepository->userUpdated);
        $this->assertEmpty($this->userRepository->updatedValues);
    }

    /**
     * @return void
     * @throws UserDoesNotExistProblem
     */
    public function testUnlinkPreferenceNotificationToAnUserThatHasPreference(): void
    {
        $this->userRepository->isMaarchCourrierMobileEnabled = true;
        $this->unlinkPreferenceNotification->execute(1);
        $expected = ['external_id' => '{"tokenMCM":["token1","token2"]}'];
        $this->assertSame($expected, $this->userRepository->updatedValues);
    }
}