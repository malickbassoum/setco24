<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Could Not Generate Pdf Of Notes Problem class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Core\Domain\Note\Problem;

use MaarchCourrier\Core\Domain\Problem\Problem;

class CouldNotGeneratePdfOfNotesProblem extends Problem
{
    public function __construct()
    {
        parent::__construct(
            "Could Not Generate Pdf Of Notes",
            400
        );
    }
}
