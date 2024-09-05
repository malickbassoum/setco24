<?php

namespace MaarchCourrier\SignatureBook\Domain\Problem;

use MaarchCourrier\Core\Domain\Problem\Problem;

class AddUserSubstitutionInSignatoryBookProblem extends Problem
{
    public function __construct(array $content)
    {
        parent::__construct(
            "Add user substitution in signatory book failed :  " . $content["errors"],
            500,
            [
                'errors' => $content["errors"]
            ],
            'AddUserSubstitutionInSignatoryBookFailed'
        );
    }
}
