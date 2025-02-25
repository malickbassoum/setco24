<?php

namespace MaarchCourrier\User\Domain\Problem;

use MaarchCourrier\Core\Domain\Problem\Problem;

class UserTokenNotFoundProblem extends Problem
{
    public function __construct(?int $userId = null)
    {
        parent::__construct(
            "User " . $userId . " token not found",
            400
        );
    }
}