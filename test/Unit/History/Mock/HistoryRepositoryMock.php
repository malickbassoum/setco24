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

use MaarchCourrier\History\Domain\HistoryRecord;
use MaarchCourrier\History\Domain\Port\HistoryRepositoryInterface;

class HistoryRepositoryMock implements HistoryRepositoryInterface
{
    public bool $isHistorySaved = false;

    public function save(HistoryRecord $record): void
    {
        $this->isHistorySaved = true;
    }
}