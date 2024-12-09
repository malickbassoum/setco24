<?php

namespace MaarchCourrier\Core\Application\User;

use MaarchCourrier\SignatureBook\Application\User\AddSubstituteInSignatoryBook;
use MaarchCourrier\User\Application\AddSignatorySubstitute;

class AddSignatorySubstituteAndSynchro
{
    public function __construct(
        private readonly AddSignatorySubstitute $addSignatorySubstitute,
        private readonly AddSubstituteInSignatoryBook $addSubstituteInSignatoryBook
    ) {
    }

    public function execute(
        int $ownerSignatoryId,
        int $signatorySubstituteId
    ): void {
        $users = $this->addSignatorySubstitute->execute($ownerSignatoryId, $signatorySubstituteId);

        $this->addSubstituteInSignatoryBook->addSignatorySubstitute(
            $users['ownerSignatory'],
            $users['signatorySubstitute']
        );
    }
}