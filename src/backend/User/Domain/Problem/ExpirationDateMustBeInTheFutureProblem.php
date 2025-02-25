<?php

namespace MaarchCourrier\User\Domain\Problem;

use MaarchCourrier\Core\Domain\Problem\Problem;

class ExpirationDateMustBeInTheFutureProblem extends Problem
{
    public function __construct()
    {
        parent::__construct(
            "Expiration date must be in the future",
            400
        );
    }

}