<?php

namespace MaarchCourrier\Authentication\Domain\ProConnect\Problem;

use MaarchCourrier\Core\Domain\Problem\Problem;

class ProConnectCouldGenerateTokenProblem extends Problem
{
    public function __construct(string $detail, int $code = 400)
    {
        parent::__construct(
            _PROCONNECT_COULD_NOT_GENERATE_TOKEN . " : $detail",
            $code,
            ['error' => $detail],
            'proConnectCouldNotGenerateToken'
        );
    }
}
