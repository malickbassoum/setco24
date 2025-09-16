<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See the LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 * @brief Notification Data Validator Problem class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Notification\Domain\Problem;

use MaarchCourrier\Core\Domain\Problem\Problem;

class NotificationDataValidatorProblem extends Problem
{
    public function __construct(array $errors)
    {
        parent::__construct(
            "Notification Data Validator Problem: " . implode(', ', $errors),
            500,
            ['errors' => $errors]
        );
    }
}
