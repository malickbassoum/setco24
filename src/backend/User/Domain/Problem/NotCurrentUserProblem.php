<?php

namespace MaarchCourrier\User\Domain\Problem;

use MaarchCourrier\Core\Domain\Problem\Problem;

class NotCurrentUserProblem extends Problem
{
    public function __construct()
    {
        parent::__construct(
            "Current user and signatory owner are different",
            400
        );
    }
}
