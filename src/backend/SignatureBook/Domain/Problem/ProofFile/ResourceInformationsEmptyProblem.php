<?php

namespace MaarchCourrier\SignatureBook\Domain\Problem\ProofFile;

use MaarchCourrier\Core\Domain\Problem\Problem;

class ResourceInformationsEmptyProblem extends Problem
{
    public function __construct()
    {
        parent::__construct(
            "Resource informations are empty for creating proof file",
            400
        );
    }
}
