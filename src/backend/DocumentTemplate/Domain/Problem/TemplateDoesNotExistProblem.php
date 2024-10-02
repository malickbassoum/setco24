<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Template Does Not Exist Problem
 * @author dev@maarch.org
 */

namespace MaarchCourrier\DocumentTemplate\Domain\Problem;

use MaarchCourrier\Core\Domain\Problem\Problem;

class TemplateDoesNotExistProblem extends Problem
{
    public function __construct()
    {
        parent::__construct('Template does not exist', 400);
    }
}
