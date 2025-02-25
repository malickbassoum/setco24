<?php

namespace MaarchCourrier\User\Domain\Problem;

use MaarchCourrier\Core\Domain\Problem\Problem;

class TokenExpirationDateExceedProblem extends Problem
{
    public function __construct()
    {
        parent::__construct(
            "Token expiration date cannot exceed 1 year",
            400
        );
    }
}
