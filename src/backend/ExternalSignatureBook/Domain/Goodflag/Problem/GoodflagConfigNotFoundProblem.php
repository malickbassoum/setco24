<?php

namespace MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem;

use MaarchCourrier\Core\Domain\Problem\Problem;

class GoodflagConfigNotFoundProblem extends Problem
{
    public function __construct()
    {
        parent::__construct(
            _GOODFLAG_CONFIG_NOT_FOUND_,
            400,
            lang: 'missingGoodflagConfig'
        );
    }
}
