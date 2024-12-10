<?php

namespace MaarchCourrier\Core\Domain\Port;

interface DatabaseServiceInterface
{
    public function beginTransaction(): bool;
    public function commitTransaction(): bool;
    public function rollbackTransaction(): bool;
}
