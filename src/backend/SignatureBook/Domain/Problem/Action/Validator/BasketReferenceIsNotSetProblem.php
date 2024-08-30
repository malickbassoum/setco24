<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Basket Reference Is Not Set Problem
 * @author dev@maarch.org
 */

namespace MaarchCourrier\SignatureBook\Domain\Problem\Action\Validator;

use MaarchCourrier\Core\Domain\Problem\Problem;

class BasketReferenceIsNotSetProblem extends Problem
{
    public function __construct()
    {
        parent::__construct(
            "Basket reference is not set",
            500
        );
    }
}
