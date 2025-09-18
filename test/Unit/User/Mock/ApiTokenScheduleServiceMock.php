<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See the LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 * @brief Api Token Schedule Service Mock class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\User\Mock;

use MaarchCourrier\User\Domain\Port\ApiTokenScheduleServiceInterface;

class ApiTokenScheduleServiceMock implements ApiTokenScheduleServiceInterface
{
    public bool $doesNotifAlertExist = false;
    public bool $isNotifAlertCreated = false;
    public bool $isNotifAlertDeleted = false;

    public function doesNotifAlert(): bool
    {
        return $this->doesNotifAlertExist;
    }

    public function deleteNotifAlert(): void
    {
        $this->isNotifAlertDeleted = true;
    }

    public function createNotifAlert(): void
    {
        $this->isNotifAlertCreated = true;
    }
}
