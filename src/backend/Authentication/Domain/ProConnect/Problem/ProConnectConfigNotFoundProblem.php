<?php

namespace MaarchCourrier\Authentication\Domain\ProConnect\Problem;

use MaarchCourrier\Core\Domain\Problem\Problem;

class ProConnectConfigNotFoundProblem extends Problem
{
    public function __construct()
    {
        parent::__construct(
            _PROCONNECT_CONFIG_NOT_FOUND_,
            400,
            lang: 'missingProConnectConfig'
        );
    }
}
