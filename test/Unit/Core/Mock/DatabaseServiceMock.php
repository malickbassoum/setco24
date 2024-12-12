<?php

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
