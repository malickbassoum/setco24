<?php

namespace MaarchCourrier\SignatureBook\Domain\Problem;

use MaarchCourrier\Core\Domain\Problem\Problem;

class UserInfoRetrievalFailedProblem extends Problem
{
    public function __construct()
    {
        parent::__construct(
            'Failed to retrieve user info',
            500,
            lang: 'signatoryBookUserInfoRetrievalFailed'
        );
    }
}
