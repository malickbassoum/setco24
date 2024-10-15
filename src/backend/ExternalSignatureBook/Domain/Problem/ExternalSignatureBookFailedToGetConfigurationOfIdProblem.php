<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief External Signature Book Failed To Get Configuration Of Id class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\ExternalSignatureBook\Domain\Problem;

use MaarchCourrier\Core\Domain\Problem\Problem;

class ExternalSignatureBookFailedToGetConfigurationOfIdProblem extends Problem
{
    public function __construct(string $id)
    {
        parent::__construct(
            "Failed to get external signature book configuration for id '$id'",
            400,
            [
                'id' => $id
            ]
        );
    }
}
