<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Link Token Test
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\ExternalExport\Application\MaarchCourrierMobile;

use MaarchCourrier\Core\Domain\User\Problem\UserDoesNotExistProblem;
use MaarchCourrier\ExternalExport\Application\MaarchMobile\LinkToken;
use MaarchCourrier\ExternalExport\Domain\MaarchMobile\Problem\CannotLinkAnOtherUserMobileInformationProblem;
use MaarchCourrier\History\Application\AddHistoryRecord;
use MaarchCourrier\Tests\Unit\History\Mock\HistoryRepositoryMock;
use MaarchCourrier\Tests\Unit\Notification\NotificationsEventsServiceSpy;
use MaarchCourrier\Tests\Unit\User\Mock\CurrentUserInformationsMock;
use MaarchCourrier\Tests\Unit\User\Mock\UserRepositoryMock;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class LinkTokenTest extends TestCase
{
    private AddHistoryRecord $addHistoryRecord;
    private UserRepositoryMock $userRepository;
    private CurrentUserInformationsMock $currentUserInformations;
    private HistoryRepositoryMock $historyRepository;
    private NotificationsEventsServiceSpy $notificationsEventsService;
    private LinkToken $linkToken;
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

        $this->linkToken = new LinkToken(
            $logger,
            $this->addHistoryRecord,
            $this->userRepository,
            $this->currentUserInformations
        );
    }

    /**
     * @return void
     * @throws UserDoesNotExistProblem
     * @throws CannotLinkAnOtherUserMobileInformationProblem
     */
    public function testCannotLinkTokenToAnUnknownUserExpectProblem(): void
    {
        $this->apiUserId = -1;
        $this->expectExceptionObject(new UserDoesNotExistProblem($this->apiUserId));
        $this->linkToken->execute($this->apiUserId, [], []);
    }

    /**
     * @return void
     * @throws CannotLinkAnOtherUserMobileInformationProblem
     * @throws UserDoesNotExistProblem
     */
    public function testCannotLinkTokenOrPreferenceToAnOtherUserExpectProblem(): void
    {
        $this->currentUserInformations->userId = 13;
        $this->expectExceptionObject(
            new CannotLinkAnOtherUserMobileInformationProblem($this->apiUserId)
        );
        $this->linkToken->execute($this->apiUserId, [], []);
    }

    /**
     * @return void
     * @throws UserDoesNotExistProblem
     * @throws CannotLinkAnOtherUserMobileInformationProblem
     */
    public function testCanLinkTokenSeparatelyToAnUser(): void
    {
        $tokens = ['token1', 'token2'];
        $this->linkToken->execute($this->apiUserId, $tokens, []);
        $expected = ['external_id' => json_encode(['tokenMCM' => $tokens])];
        $this->assertSame($expected, $this->userRepository->updatedValues);
    }

    /**
     * @return void
     * @throws UserDoesNotExistProblem
     * @throws CannotLinkAnOtherUserMobileInformationProblem
     */
    public function testCanLinkPreferenceNotificationMcmSeparatelyToAnUser(): void
    {
        $preference = ['bannette1', 'bannette2'];
        $this->linkToken->execute($this->apiUserId, [], $preference);
        $expected = ['external_id' => json_encode(['preferenceNotifMCM' => $preference])];
        $this->assertSame($expected, $this->userRepository->updatedValues);
    }

    /**
     * @return void
     * @throws UserDoesNotExistProblem
     * @throws CannotLinkAnOtherUserMobileInformationProblem
     */
    public function testCanLinkTokensAndPreferenceNotificationMcmToAnUser(): void
    {
        $tokens = ['token1', 'token2'];
        $preference = ['bannette1', 'bannette2'];

        $this->linkToken->execute($this->apiUserId, $tokens, $preference);

        $expected = ['external_id' => json_encode(['tokenMCM' => $tokens, 'preferenceNotifMCM' => $preference])];
        $this->assertSame($expected, $this->userRepository->updatedValues);
    }
}