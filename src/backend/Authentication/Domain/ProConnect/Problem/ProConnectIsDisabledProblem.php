<?php

namespace MaarchCourrier\Authentication\Domain\ProConnect\Problem;

use MaarchCourrier\Core\Domain\Problem\Problem;

class ProConnectIsDisabledProblem extends Problem
{
    public function __construct()
    {
        parent::__construct(
            _PROCONNECT_IS_DISABLED_,
            400,
            lang: 'proConnectIsDisabled'
        );
    }
}
