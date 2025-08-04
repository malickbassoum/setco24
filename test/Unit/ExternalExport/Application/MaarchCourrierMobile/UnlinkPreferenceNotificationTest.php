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
use MaarchCourrier\ExternalExport\Application\MaarchMobile\UnlinkPreferenceNotification;
use MaarchCourrier\ExternalExport\Domain\MaarchMobile\Problem\CannotUnlinkAnOtherUserMobileInformationProblem;
use MaarchCourrier\History\Application\AddHistoryRecord;
use MaarchCourrier\Tests\Unit\History\Mock\HistoryRepositoryMock;
use MaarchCourrier\Tests\Unit\Notification\NotificationsEventsServiceSpy;
use MaarchCourrier\Tests\Unit\User\Mock\CurrentUserInformationsMock;
use MaarchCourrier\Tests\Unit\User\Mock\UserRepositoryMock;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class UnlinkPreferenceNotificationTest extends TestCase
{
    private AddHistoryRecord $addHistoryRecord;
    private UserRepositoryMock $userRepository;
    private CurrentUserInformationsMock $currentUserInformations;
    private HistoryRepositoryMock $historyRepository;
    private NotificationsEventsServiceSpy $notificationsEventsService;
    private UnlinkPreferenceNotification $unlinkPreferenceNotification;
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

        $this->unlinkPreferenceNotification = new UnlinkPreferenceNotification(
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
    public function testCannotUnlinkPreferenceNotificationToAnUnknownUserExpectProblem(): void
    {
        $this->apiUserId = -1;
        $this->expectExceptionObject(new UserDoesNotExistProblem($this->apiUserId));
        $this->unlinkPreferenceNotification->execute($this->apiUserId);
    }

    /**
     * @return void
     * @throws CannotUnlinkAnOtherUserMobileInformationProblem
     * @throws UserDoesNotExistProblem
     */
    public function testCannotLinkTokenOrPreferenceToAnOtherUserExpectProblem(): void
    {
        $this->currentUserInformations->userId = 13;
        $this->expectExceptionObject(
            new CannotUnlinkAnOtherUserMobileInformationProblem($this->apiUserId)
        );
        $this->unlinkPreferenceNotification->execute($this->apiUserId);
    }

    /**
     * @return void
     * @throws UserDoesNotExistProblem
     * @throws CannotUnlinkAnOtherUserMobileInformationProblem
     */
    public function testUnlinkPreferenceNotificationToAnUserThatHasNoPreference(): void
    {
        $this->unlinkPreferenceNotification->execute($this->apiUserId);
        $this->assertFalse($this->userRepository->userUpdated);
        $this->assertEmpty($this->userRepository->updatedValues);
    }

    /**
     * @return void
     * @throws UserDoesNotExistProblem
     * @throws CannotUnlinkAnOtherUserMobileInformationProblem
     */
    public function testUnlinkPreferenceNotificationToAnUserThatHasPreference(): void
    {
        $this->userRepository->isMaarchCourrierMobileEnabled = true;
        $this->unlinkPreferenceNotification->execute($this->apiUserId);
        $expected = ['external_id' => '{"tokenMCM":["token1","token2"]}'];
        $this->assertSame($expected, $this->userRepository->updatedValues);
    }
}