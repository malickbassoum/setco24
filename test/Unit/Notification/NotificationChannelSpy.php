<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Notification Sender Spy
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\Notification;

use MaarchCourrier\Core\Domain\Notification\Port\NotificationChannelInterface;
use MaarchCourrier\Core\Domain\Notification\Port\NotificationInterface;
use MaarchCourrier\Core\Domain\User\Port\UserInterface;

class NotificationChannelSpy implements NotificationChannelInterface
{
    public bool $isInitialize = false;
    public bool $isSendNotificationCalled = false;

    /**
     * @inheritDoc
     */
    public function getEventInfoPrefix(): string
    {
        return 'Test Notification of a sender';
    }

    /**
     * @inheritDoc
     */
    public function initialize(array $baskets): bool
    {
        $this->isInitialize = true;
        return true;
    }

    /**
     * @inheritDoc
     */
    public function sendNotification(
        NotificationInterface $notification,
        UserInterface $recipient,
        array $basketsEvents
    ): void {
        $this->isSendNotificationCalled = true;
    }
}