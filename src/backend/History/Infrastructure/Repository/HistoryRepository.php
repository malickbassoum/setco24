<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief History Repository
 * @author dev@maarch.org
 */

namespace MaarchCourrier\History\Infrastructure\Repository;

use Exception;
use MaarchCourrier\History\Domain\HistoryRecord;
use MaarchCourrier\History\Domain\Port\HistoryRepositoryInterface;
use SrcCore\models\DatabaseModel;

class HistoryRepository implements HistoryRepositoryInterface
{
    /**
     * @throws Exception
     */
    public function save(HistoryRecord $record): void
    {
        // 1) Gather all values
        $values = [
            'table_name' => $record->getTableName(),
            'record_id'  => $record->getRecordId(),
            'event_type' => $record->getEventType(),
            'user_id'    => $record->getUser()?->getId(),
            'event_date' => 'CURRENT_TIMESTAMP',
            'info'       => $record->getInfo(),
            'id_module'  => $record->getModuleId(),
            'remote_ip'  => $_SERVER['REMOTE_ADDR'] ?? null,
            'event_id'   => $record->getEventId(),
        ];

        // 2) Filter out NULLs so they become actual SQL NULLs
        $columnsValues = array_filter(
            $values,
            fn($v) => $v !== null
        );

        // 3) Insert
        DatabaseModel::insert([
            'table' => 'history',
            'columnsValues' => $columnsValues,
        ]);
    }
}
