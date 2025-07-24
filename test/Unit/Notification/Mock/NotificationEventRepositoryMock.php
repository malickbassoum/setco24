<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Notification Event Repository Mock
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\Notification\Mock;

use MaarchCourrier\Core\Domain\Notification\Port\NotificationEventRepositoryInterface;
use MaarchCourrier\Core\Domain\Notification\Port\NotificationInterface;
use MaarchCourrier\Notification\Domain\Notification;

class NotificationEventRepositoryMock implements NotificationEventRepositoryInterface
{
    public bool $didEventsInserted = false;
    public bool $didEventExecResultUpdated = false;

    /**
     * @inheritDoc
     */
    public function insertMultiple(array $eventValues): void
    {
        $this->didEventsInserted = true;
    }

    /**
     * @inheritDoc
     */
    public function getRecordByInfoAndUser(string $info, int $userIdToNotify, ?int $redirectedUserId = null): array
    {
        return [];
    }

    /**
     * @inheritDoc
     */
    public function getPendingEventsByNotification(NotificationInterface $notification): array
    {
        return [];
    }

    public function setExecResultForIds(string $result, array $ids): void
    {
        $this->didEventExecResultUpdated = true;
    }
}