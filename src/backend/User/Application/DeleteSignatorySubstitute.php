<?php

namespace MaarchCourrier\User\Application;

use MaarchCourrier\Core\Domain\Basket\Port\RedirectBasketRepositoryInterface;
use MaarchCourrier\Core\Domain\SignatureBook\Port\DeleteSubstituteInSignatoryBookFactoryInterface;
use MaarchCourrier\Core\Domain\User\Port\CurrentUserInterface;
use MaarchCourrier\Core\Domain\User\Port\UserRepositoryInterface;
use MaarchCourrier\Core\Domain\User\Problem\UserDoesNotExistProblem;
use MaarchCourrier\User\Domain\Problem\NotCurrentUserProblem;
use MaarchCourrier\User\Domain\Problem\NotSignatorySubstituteProblem;

class DeleteSignatorySubstitute
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
        private readonly CurrentUserInterface $currentUserInformations,
        private readonly RedirectBasketRepositoryInterface $redirectBasketRepository,
        private readonly DeleteSubstituteInSignatoryBookFactoryInterface $deleteSubstituteInSignatoryBookFactory
    ) {
    }

    public function execute(
        int $ownerSignatoryId,
        int $signatorySubstituteId
    ): void {
        $ownerSignatory = $this->userRepository->getUserById($ownerSignatoryId);
        if (empty($ownerSignatory)) {
            throw new UserDoesNotExistProblem($ownerSignatoryId);
        }

        $signatorySubstitute = $this->userRepository->getUserById($signatorySubstituteId);
        if (empty($signatorySubstitute)) {
            throw new UserDoesNotExistProblem($signatorySubstituteId);
        }

        if ($this->currentUserInformations->getCurrentUserId() !== $ownerSignatory->getId()) {
            throw new NotCurrentUserProblem();
        }

        if (!in_array($signatorySubstitute->getId(), $ownerSignatory->getSignatureSubstitutes())) {
            throw new NotSignatorySubstituteProblem(
                ['ownerSignatory' => $ownerSignatoryId, 'signatorySubstitute' => $signatorySubstituteId]
            );
        }

        $this->userRepository->removeSignatorySubstitute($ownerSignatory, $signatorySubstitute);

        $redirectedBaskets = $this->redirectBasketRepository->getRedirectedBasketsByUser($ownerSignatory);

        //$deleteSubstituteInSignatoryBook = $this->deleteSubstituteInSignatoryBookFactory->create();
    }
}
