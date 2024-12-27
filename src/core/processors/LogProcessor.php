<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Logs Processor
 * @author dev@maarch.org
 * @ingroup core
 */

namespace SrcCore\processors;

// using Monolog version 2.6.0

use Monolog\LogRecord;

class LogProcessor
{
    private array $lineData;
    private bool $isSql;
    private $extraData;

    /**
     * @param array $lineData
     * @param bool $isSql
     * @param array $extraData
     */
    public function __construct(array $lineData = [], bool $isSql = false, array $extraData = [])
    {
        $this->lineData = $lineData;
        $this->isSql = $isSql;
        $this->extraData = $extraData;
    }

    /**
     * @param LogRecord $record
     * @return LogRecord
     */
    public function __invoke(LogRecord $record): LogRecord
    {
        $extra = $record->extra;
        $extra['processId'] = getmypid();
        $extra['extraData'] = $this->extraData;

        $extra = $this->prepareRecord($extra);

        if ($this->isSql) {
            $extra = $this->prepareSqlRecord($extra);
        }

        return $record->with(extra: $extra);
    }

    /**
     * @param array $extra
     * @return array
     */
    public function prepareRecord(array $extra): array
    {
        $newData = [
            'WHERE'     => $this->lineData['tableName'] ?? ':noTableName',
            'ID'        => $this->lineData['recordId'] ?? ':noRecordId',
            'HOW'       => $this->lineData['eventType'] ?? ':noEventType',
            'USER'      => $GLOBALS['login'] ?? ':noUser',
            'WHAT'      => $this->lineData['eventId'] ?? ':noEventId',
            'ID_MODULE' => $this->lineData['moduleId'] ?? ':noModuleId',
            'REMOTE_IP' => (
                empty($_SERVER['REMOTE_ADDR']) || $_SERVER['REMOTE_ADDR'] == '::1') ?
                gethostbyname(gethostname()) : $_SERVER['REMOTE_ADDR']
        ];

        return array_merge($extra, $newData);
    }

    /**
     * @param array $extra
     * @return array
     */
    public function prepareSqlRecord(array $extra): array
    {
        $sqlData = ':noSqlData';
        if (!empty($this->lineData['sqlData'])) {
            $sqlData = $this->lineData['sqlData'];

            if (is_array($this->lineData['sqlData'])) {
                $sqlData = json_encode($this->lineData['sqlData']);
            }
        }

        $extra['QUERY'] = $this->lineData['sqlQuery'] ?? ':noSqlQuery';
        $extra['DATA'] = $sqlData;
        $extra['EXCEPTION'] = $this->lineData['sqlException'] ?? ':noSqlException';

        return $extra;
    }
}
