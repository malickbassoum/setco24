<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See the LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 * @brief Admin Notification Privilege class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Notification\Domain\Privilege;

use MaarchCourrier\Core\Domain\Authorization\Port\PrivilegeInterface;

class AdminNotificationPrivilege implements PrivilegeInterface
{
    public function getName(): string
    {
        return 'admin_notif';
    }
}
