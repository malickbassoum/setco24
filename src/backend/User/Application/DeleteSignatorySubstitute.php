<?php

namespace MaarchCourrier\User\Application;

use MaarchCourrier\Core\Domain\Basket\Port\RedirectBasketRepositoryInterface;
use MaarchCourrier\Core\Domain\User\Port\UserInterface;
use MaarchCourrier\Core\Domain\User\Port\UserRepositoryInterface;

class DeleteSignatorySubstitute
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
        private readonly RedirectBasketRepositoryInterface $redirectBasketRepository
    ) {
    }

    public function execute(
        int $ownerSignatoryId,
        int $signatorySubstituteId
    ): array {
        $ownerSignatory = $this->userRepository->getUserById($ownerSignatoryId);
        $signatorySubstitute = $this->userRepository->getUserById($signatorySubstituteId);
        return [
            'ownerSignatory' => $ownerSignatory,
            'signatorySubstitute' => $signatorySubstitute
        ];
    }
}