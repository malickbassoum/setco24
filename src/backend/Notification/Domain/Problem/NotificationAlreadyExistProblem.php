<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See the LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 * @brief Notification Already Exist Problem class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Notification\Domain\Problem;

use MaarchCourrier\Core\Domain\Problem\Problem;

class NotificationAlreadyExistProblem extends Problem
{
    public function __construct()
    {
        parent::__construct(_NOTIFICATION_ALREADY_EXIST, 400);
    }
}
