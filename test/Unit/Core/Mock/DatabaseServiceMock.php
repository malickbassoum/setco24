<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief   Database Service Mock
 * @author  dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\Core\Mock;

use MaarchCourrier\Core\Domain\Port\DatabaseServiceInterface;

class DatabaseServiceMock implements DatabaseServiceInterface
{
    private bool $beginTransactionCalled = false;
    private bool $commitTransactionCalled = false;
    private bool $rollbackTransactionCalled = false;

    /**
     * @return bool
     */
    public function beginTransaction(): bool
    {
        $this->beginTransactionCalled = true;
        return $this->beginTransactionCalled;
    }

    /**
     * @return bool
     */
    public function commitTransaction(): bool
    {
        $this->commitTransactionCalled = true;
        return $this->commitTransactionCalled;
    }

    /**
     * @return bool
     */
    public function rollbackTransaction(): bool
    {
        $this->rollbackTransactionCalled = true;
        return $this->rollbackTransactionCalled;
    }
}
