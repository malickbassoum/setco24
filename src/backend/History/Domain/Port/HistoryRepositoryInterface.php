<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief History Repository Interface
 * @author dev@maarch.org
 */

namespace MaarchCourrier\History\Domain\Port;

use MaarchCourrier\History\Domain\HistoryRecord;

interface HistoryRepositoryInterface
{
    public function save(HistoryRecord $record): void;
}
