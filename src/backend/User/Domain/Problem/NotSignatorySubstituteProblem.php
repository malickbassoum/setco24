<?php

namespace MaarchCourrier\User\Domain\Problem;

use MaarchCourrier\Core\Domain\Problem\Problem;

class NotSignatorySubstituteProblem extends Problem
{
    public function __construct(array $context)
    {
        parent::__construct(
            $context["signatorySubstitute"] . " is not signatory substitute user of " . $context["ownerSignatory"],
            400,
            [
                "signatorySubstitute" => $context["signatorySubstitute"],
                "ownerSignatory"      => $context["ownerSignatory"],
            ]
        );
    }
}
