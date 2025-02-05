<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Parameter Array Can Not Be Empty Problem class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Core\Domain\Problem;

class ParameterArrayCanNotBeEmptyProblem extends Problem
{
    public function __construct(string $parameterName)
    {
        parent::__construct("Parameter array '$parameterName' cannot be empty", 403);
    }
}
