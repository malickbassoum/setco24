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

use DateTimeImmutable;
use Exception;
use MaarchCourrier\Core\Domain\Notification\Port\NotificationEventRepositoryInterface;
use MaarchCourrier\Core\Domain\Notification\Port\NotificationInterface;
use MaarchCourrier\Notification\Domain\NotificationEvent;
use MaarchCourrier\Notification\Domain\Port\NotificationEventInterface;
use MaarchCourrier\User\Domain\User;

class NotificationEventRepositoryMock implements NotificationEventRepositoryInterface
{
    public bool $didEventsInserted = false;
    public bool $didEventExecResultUpdated = false;
    public array $pendingEventsInDatabaseArray = [];

    /**
     * @throws Exception
     */
    private function createEventFromArray(
        NotificationInterface $notification,
        array $data
    ): ?NotificationEventInterface {
        return (new NotificationEvent())
            ->setId($data['event_stack_sid'])
            ->setNotification($notification)
            ->setTableName($data['table_name'])
            ->setRecordId($data['record_id'])
            ->setUser((new User())->setId($data['user_id']))
            ->setInfo($data['event_info'])
            ->setDate(new DateTimeImmutable($data['event_date']))
            ->setExecDate(new DateTimeImmutable($data['exec_date']))
            ->setResult($data['result']);
    }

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
     * @throws Exception
     */
    public function getPendingEventsByNotification(NotificationInterface $notification): array
    {
        return array_map(
            fn(array $values) => $this->createEventFromArray($notification, $values),
            $this->pendingEventsInDatabaseArray
        );
    }

    public function setExecResultForIds(string $result, array $ids): void
    {
        $this->didEventExecResultUpdated = true;
    }
}
