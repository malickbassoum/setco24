<?php

namespace MaarchCourrier\SignatureBook\Domain\Problem;

use MaarchCourrier\Core\Domain\Problem\Problem;

class UserExternalIdNotFoundProblem extends Problem
{
    public function __construct()
    {
        parent::__construct(
            "The user is not synchronized with the signature book",
            500,
            lang: 'userNotSynchronizedWithSignatureBook',
        );
    }
}
