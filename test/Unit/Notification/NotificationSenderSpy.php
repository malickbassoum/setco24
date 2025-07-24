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

use MaarchCourrier\Core\Domain\Notification\Port\NotificationSenderInterface;
use MaarchCourrier\Core\Domain\User\Port\UserInterface;
use MaarchCourrier\Notification\Domain\Notification;

class NotificationSenderSpy implements NotificationSenderInterface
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
    public function initialize(): bool
    {
        $this->isInitialize = true;
        return true;
    }

    /**
     * @inheritDoc
     */
    public function sendNotification(Notification $notification, UserInterface $recipient, array $basketsEvents): void
    {
        $this->isSendNotificationCalled = true;
    }
}