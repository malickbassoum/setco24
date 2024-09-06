<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Delete User Substitution In Signatory Book Problem
 * @author dev@maarch.org
 */

namespace MaarchCourrier\SignatureBook\Domain\Problem;

use MaarchCourrier\Core\Domain\Problem\Problem;

class DeleteUserSubstitutionInSignatoryBookProblem extends Problem
{
    /**
     * @param array $content
     */
    public function __construct(array $content)
    {
        parent::__construct(
            "Delete user substitution in signatory book failed :  " . $content["errors"],
            500,
            [
                'errors' => $content["errors"]
            ],
            'DeleteUserSubstitutionInSignatoryBookFailed'
        );
    }
}
