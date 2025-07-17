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
use MaarchCourrier\History\Application\AddHistoryRecord;
use MaarchCourrier\Tests\Unit\History\Mock\HistoryRepositoryMock;
use MaarchCourrier\Tests\Unit\Notification\NotificationsEventsServiceSpy;
use MaarchCourrier\Tests\Unit\User\Mock\UserRepositoryMock;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class LinkTokenTest extends TestCase
{
    private AddHistoryRecord $addHistoryRecord;
    private UserRepositoryMock $userRepository;
    private HistoryRepositoryMock $historyRepository;
    private NotificationsEventsServiceSpy $notificationsEventsService;
    private LinkToken $linkToken;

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

        $this->linkToken = new LinkToken(
            $logger,
            $this->addHistoryRecord,
            $this->userRepository
        );
    }

    /**
     * @return void
     * @throws UserDoesNotExistProblem
     */
    public function testCannotLinkTokenToAnUnknownUserExpectProblem(): void
    {
        $this->expectExceptionObject(new UserDoesNotExistProblem(-1));
        $this->linkToken->execute(-1, [], []);
    }

    /**
     * @return void
     * @throws UserDoesNotExistProblem
     */
    public function testCanLinkTokenSeparatelyToAnUser(): void
    {
        $tokens = ['token1', 'token2'];
        $this->linkToken->execute(1, $tokens, []);
        $expected = ['external_id' => json_encode(['tokenMCM' => $tokens])];
        $this->assertSame($expected, $this->userRepository->updatedValues);
    }

    /**
     * @return void
     * @throws UserDoesNotExistProblem
     */
    public function testCanLinkPreferenceNotificationMcmSeparatelyToAnUser(): void
    {
        $preference = ['bannette1', 'bannette2'];
        $this->linkToken->execute(1, [], $preference);
        $expected = ['external_id' => json_encode(['preferenceNotifMCM' => $preference])];
        $this->assertSame($expected, $this->userRepository->updatedValues);
    }

    /**
     * @return void
     * @throws UserDoesNotExistProblem
     */
    public function testCanLinkTokensAndPreferenceNotificationMcmToAnUser(): void
    {
        $tokens = ['token1', 'token2'];
        $preference = ['bannette1', 'bannette2'];

        $this->linkToken->execute(1, $tokens, $preference);

        $expected = ['external_id' => json_encode(['tokenMCM' => $tokens, 'preferenceNotifMCM' => $preference])];
        $this->assertSame($expected, $this->userRepository->updatedValues);
    }
}