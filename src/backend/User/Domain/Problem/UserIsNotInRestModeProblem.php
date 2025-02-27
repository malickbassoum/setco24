<?php

namespace MaarchCourrier\User\Domain\Problem;

use MaarchCourrier\Core\Domain\Problem\Problem;

class UserIsNotInRestModeProblem extends Problem
{
    public function __construct(?int $userId = null)
    {
        parent::__construct(
            'User ' . $userId . ' is not in rest mode',
            400
        );
    }
}
