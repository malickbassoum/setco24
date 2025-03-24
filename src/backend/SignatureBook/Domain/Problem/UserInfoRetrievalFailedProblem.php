<?php

namespace MaarchCourrier\SignatureBook\Domain\Problem;

use Exception;

class UserInfoRetrievalFailedProblem extends Exception
{
    public function __construct()
    {
        parent::__construct(
            'Failed to retrieve user info',
            500,
            lang: 'signatoryBookUserInfoRetrievalFailed',
        );
    }
}
