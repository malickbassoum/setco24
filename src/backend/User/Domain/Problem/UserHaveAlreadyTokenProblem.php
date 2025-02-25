<?php

namespace MaarchCourrier\User\Domain\Problem;

use MaarchCourrier\Core\Domain\Problem\Problem;

class UserHaveAlreadyTokenProblem extends Problem
{
    public function __construct()
    {
        parent::__construct(
            "User already has a valid token",
            400
        );
    }
}