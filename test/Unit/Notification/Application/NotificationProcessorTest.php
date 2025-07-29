<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Notification Processor Test
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\Notification\Application;

use MaarchCourrier\Notification\Application\NotificationProcessor;
use MaarchCourrier\Notification\Application\NotificationRecipientFilter;
use MaarchCourrier\Notification\Domain\Problem\NotificationIsDisabledProblem;
use MaarchCourrier\Notification\Domain\Problem\NotificationNotFoundProblem;
use MaarchCourrier\Tests\Unit\Basket\Mock\BasketClauseServiceMock;
use MaarchCourrier\Tests\Unit\Basket\Mock\BasketRepositoryMock;
use MaarchCourrier\Tests\Unit\DiffusionList\Mock\ListInstanceRepositoryMock;
use MaarchCourrier\Tests\Unit\Entity\Mock\EntityRepositoryMock;
use MaarchCourrier\Tests\Unit\Group\Mock\GroupRepositoryMock;
use MaarchCourrier\Tests\Unit\MainResource\Mock\MainResourceRepositoryMock;
use MaarchCourrier\Tests\Unit\Notification\Mock\NotificationEventRepositoryMock;
use MaarchCourrier\Tests\Unit\Notification\Mock\NotificationRepositoryMock;
use MaarchCourrier\Tests\Unit\Notification\NotificationChannelSpy;
use MaarchCourrier\Tests\Unit\User\Mock\UserRepositoryMock;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class NotificationProcessorTest extends TestCase
{
    private NotificationRepositoryMock $notificationRepositoryMock;
    private BasketRepositoryMock $basketRepositoryMock;
    private GroupRepositoryMock $groupRepositoryMock;
    private UserRepositoryMock $userRepositoryMock;
    private BasketClauseServiceMock $basketClauseServiceMock;
    private MainResourceRepositoryMock $mainResourceRepositoryMock;
    private NotificationEventRepositoryMock $notificationEventRepositoryMock;
    private EntityRepositoryMock $entityRepositoryMock;
    private ListInstanceRepositoryMock $listInstanceRepositoryMock;
    private NotificationRecipientFilter $notificationRecipientFilter;
    private NotificationChannelSpy $channelSpy;
    private NotificationProcessor $notificationProcessor;

    protected function setUp(): void
    {
        $this->notificationRepositoryMock = new NotificationRepositoryMock();
        $this->basketRepositoryMock = new BasketRepositoryMock();
        $this->groupRepositoryMock = new GroupRepositoryMock();
        $this->userRepositoryMock = new UserRepositoryMock();
        $this->basketClauseServiceMock = new BasketClauseServiceMock();
        $this->mainResourceRepositoryMock = new MainResourceRepositoryMock();
        $this->notificationEventRepositoryMock = new NotificationEventRepositoryMock();
        $this->entityRepositoryMock = new EntityRepositoryMock();
        $this->listInstanceRepositoryMock = new ListInstanceRepositoryMock();

        $this->notificationRecipientFilter = new NotificationRecipientFilter(
            $this->userRepositoryMock,
            $this->entityRepositoryMock,
            $this->listInstanceRepositoryMock
        );

        $this->channelSpy = new NotificationChannelSpy();

        $this->notificationProcessor = new NotificationProcessor(
            $this->notificationRepositoryMock,
            $this->basketRepositoryMock,
            $this->groupRepositoryMock,
            $this->userRepositoryMock,
            $this->basketClauseServiceMock,
            $this->mainResourceRepositoryMock,
            $this->notificationEventRepositoryMock,
            $this->notificationRecipientFilter,
            $this->channelSpy,
            new NullLogger()
        );
    }

    /**
     * @throws NotificationNotFoundProblem
     * @throws NotificationIsDisabledProblem
     */
    public function testNotificationNotFoundExpectProblem(): void
    {
        $this->notificationRepositoryMock->doesNotificationExist = false;
        $this->expectExceptionObject(new NotificationNotFoundProblem('TEST_ID'));
        $this->notificationProcessor->processNotification('TEST_ID');
    }

    /**
     * @throws NotificationIsDisabledProblem
     * @throws NotificationNotFoundProblem
     */
    public function testNotificationIsDisabledExpectProblem(): void
    {
        $this->notificationRepositoryMock->notificationsDatabaseArray = [
            [
                'notification_sid'  => 1,
                'notification_id'   => 'TEST_ID',
                'is_enabled'        => 'N',
                'description'       => 'Test Notification',
                'event_id'          => 'baskets',
                'notification_mode' => 'EMAIL',
                'diffusion_type'    => 'dest_user'
            ]
        ];
        $notification = $this->notificationRepositoryMock->getByStringId('TEST_ID');
        $this->expectExceptionObject(new NotificationIsDisabledProblem($notification));
        $this->notificationProcessor->processNotification($notification->getStringId());
    }

    /**
     * @throws NotificationNotFoundProblem
     * @throws NotificationIsDisabledProblem
     */
    public function testProcessNotificationForDiffusionGroupType(): void
    {
        $this->notificationRepositoryMock->notificationsDatabaseArray = [
            [
                'notification_sid'     => 1,
                'notification_id'      => 'TEST_ID',
                'is_enabled'           => 'Y',
                'description'          => 'Test Notification',
                'event_id'             => 'baskets',
                'notification_mode'    => 'EMAIL',
                'diffusion_type'       => 'user',
                'diffusion_properties' => '10'
            ]
        ];

        $this->basketRepositoryMock->notifiableBasketDatabaseList = [
            [
                'id'        => 1,
                'basket_id' => 'TEST_BASKET'
            ]
        ];

        $this->userRepositoryMock->userByGroupArray = [
            ['id' => 10, 'login' => 'tTest'],
            ['id' => 20, 'login' => 'uTest']
        ];

        $this->mainResourceRepositoryMock->onViewMainResources = [
            ['res_id' => 100]
        ];

        $this->notificationEventRepositoryMock->pendingEventsInDatabaseArray = [
            [
                'event_stack_sid' => 1,
                'notification_id' => 'TEST_ID',
                'table_name'      => 'res_letterbox',
                'record_id'       => 100,
                'user_id'         => 10,
                'event_info'      => 'Notification [TEST_BASKET] tTest',
                'event_date'      => 'now',
                'exec_date'       => null,
                'result'          => null
            ]
        ];

        $this->notificationProcessor->processNotification('TEST_ID');

        $this->assertTrue($this->notificationEventRepositoryMock->didEventsInserted);
        $this->assertTrue($this->channelSpy->isInitialize);
        $this->assertTrue($this->channelSpy->isSendNotificationCalled);
    }
}
