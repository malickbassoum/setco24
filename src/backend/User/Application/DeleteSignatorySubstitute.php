<?php

namespace MaarchCourrier\User\Application;

use MaarchCourrier\Core\Domain\User\Port\CurrentUserInterface;
use MaarchCourrier\Core\Domain\User\Port\UserRepositoryInterface;
use MaarchCourrier\User\Domain\Problem\NotSignatorySubstituteProblem;

class DeleteSignatorySubstitute
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
        private readonly CurrentUserInterface $currentUserInformations
    ) {
    }

    public function execute(
        int $ownerSignatoryId,
        int $signatorySubstituteId
    ): array {
        $ownerSignatory = $this->userRepository->getUserById($ownerSignatoryId);
        $signatorySubstitute = $this->userRepository->getUserById($signatorySubstituteId);

        if (!in_array($signatorySubstitute->getId(), $ownerSignatory->getSignatureSubstitutes())) {
            throw new NotSignatorySubstituteProblem(
                ['ownerSignatory' => $ownerSignatoryId, 'signatorySubstitute' => $signatorySubstituteId]
            );
        }

        return [
            'ownerSignatory'      => $ownerSignatory,
            'signatorySubstitute' => $signatorySubstitute
        ];
    }
}
