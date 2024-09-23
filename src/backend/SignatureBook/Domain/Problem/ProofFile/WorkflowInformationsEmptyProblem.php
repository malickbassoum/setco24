<?php

namespace MaarchCourrier\SignatureBook\Domain\Problem\ProofFile;

use MaarchCourrier\Core\Domain\Problem\Problem;

class WorkflowInformationsEmptyProblem extends Problem
{
    public function __construct()
    {
        parent::__construct(
            "Workflow informations are empty for creating proof file",
            400
        );
    }
}
