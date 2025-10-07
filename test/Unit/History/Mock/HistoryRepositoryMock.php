<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief History Repository Mock
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\History\Mock;

use DateTimeImmutable;
use MaarchCourrier\History\Domain\HistoryRecord;
use MaarchCourrier\History\Domain\Port\HistoryRepositoryInterface;

class HistoryRepositoryMock implements HistoryRepositoryInterface
{
    public bool $isHistorySaved = false;
    public bool $doesHistoryRecordExist = false;
    public ?HistoryRecord $newRecord = null;

    public function save(HistoryRecord $record, bool $useDatabaseDateTime = true): void
    {
        $this->isHistorySaved = true;
        $this->newRecord = $record;
    }

    /**
     * @inheritdoc
     */
    public function doesHistoryRecordExistFromInfoMsgAndEventDate(
        string $info,
        string|DateTimeImmutable $eventDate
    ): bool {
        return $this->doesHistoryRecordExist;
    }

    public function doesHistoryRecordExistFromInfoMsgAndEventDateAndRecordId(
        string $info,
        DateTimeImmutable|string $eventDate,
        string $recordId,
        string $tableName
    ): bool {
        return $this->doesHistoryRecordExist;
    }
}
