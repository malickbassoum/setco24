<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Notifications Events Service Spy
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\Notification;

use MaarchCourrier\Core\Domain\Notification\Port\NotificationsEventsServiceInterface;

class NotificationsEventsServiceSpy implements NotificationsEventsServiceInterface
{
    public bool $isEventStackFilled = false;

    public function fillEventStack(array $eventRecord): void
    {
        $this->isEventStackFilled = true;
    }
}