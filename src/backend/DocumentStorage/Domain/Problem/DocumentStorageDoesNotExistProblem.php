<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Document Storage Does Not Exist Problem class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\DocumentStorage\Domain\Problem;

use MaarchCourrier\Core\Domain\Problem\Problem;

class DocumentStorageDoesNotExistProblem extends Problem
{
    public function __construct()
    {
        parent::__construct(
            "Docserver does not exist",
            404,
            lang: 'docserverDoesNotExists'
        );
    }
}
