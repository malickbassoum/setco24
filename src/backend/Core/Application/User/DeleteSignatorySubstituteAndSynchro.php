<?php
namespace MaarchCourrier\Core\Application\User;

use MaarchCourrier\SignatureBook\Application\User\DeleteSubstituteInSignatoryBook;
use MaarchCourrier\User\Application\DeleteSignatorySubstitute;
use MaarchCourrier\User\Domain\User;

class DeleteSignatorySubstituteAndSynchro
{
    public function __construct(
        private readonly DeleteSignatorySubstitute $deleteSignatorySubstitute,
        private readonly DeleteSubstituteInSignatoryBook $deleteSubstituteInSignatoryBook
    ) {
    }

    public function execute(
        int $ownerSignatoryId,
        int $signatorySubstituteId
    ): void {
        $users = $this->deleteSignatorySubstitute->execute($ownerSignatoryId, $signatorySubstituteId);

        $this->deleteSubstituteInSignatoryBook->deleteSubstitute(
            $users['ownerSignatory'],
            $users['signatorySubstitute']
        );
    }
}