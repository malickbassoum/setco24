<?php

namespace MaarchCourrier\Authorization\Domain\Problem;

use MaarchCourrier\Core\Domain\Problem\Problem;

class PrivilegeForbiddenProblem extends Problem
{
    public function __construct(string $privilege)
    {
        parent::__construct(
            'Privilege forbidden : ' . $privilege,
            403,
            [
                "privilege" => $privilege
            ]
        );
    }
}
