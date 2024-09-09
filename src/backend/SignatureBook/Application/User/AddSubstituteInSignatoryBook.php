<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Add Substitute In Signatory Book
 * @author dev@maarch.org
 */

namespace MaarchCourrier\SignatureBook\Application\User;

use MaarchCourrier\Basket\Infrastructure\Repository\RedirectBasketRepository;
use MaarchCourrier\Core\Domain\User\Port\UserInterface;
use MaarchCourrier\SignatureBook\Domain\Port\SignatureBookUserServiceInterface;
use MaarchCourrier\SignatureBook\Domain\Port\SignatureServiceConfigLoaderInterface;
use MaarchCourrier\SignatureBook\Domain\Problem\AddSubstituteInSignatoryBookProblem;
use MaarchCourrier\SignatureBook\Domain\Problem\SignatureBookNoConfigFoundProblem;
use MaarchCourrier\SignatureBook\Domain\Problem\UserExternalIdNotFoundProblem;
use MaarchCourrier\User\Infrastructure\Repository\UserRepository;

class AddSubstituteInSignatoryBook
{
    /**
     * @param SignatureBookUserServiceInterface $signatureBookUserService
     * @param SignatureServiceConfigLoaderInterface $signatureServiceConfigLoader
     */
    public function __construct(
        private readonly SignatureBookUserServiceInterface $signatureBookUserService,
        private readonly SignatureServiceConfigLoaderInterface $signatureServiceConfigLoader,
        private readonly RedirectBasketRepository $redirectBasketRepository,
        private readonly UserRepository $userRepository
    ) {
    }

    /**
     * @param UserInterface $targetUser
     * @param UserInterface $substitute
     * @return void
     * @throws AddSubstituteInSignatoryBookProblem
     * @throws SignatureBookNoConfigFoundProblem
     * @throws UserExternalIdNotFoundProblem
     */
    public function addSubstitute(UserInterface $targetUser, UserInterface $substitute): void
    {
        $signatureBook = $this->signatureServiceConfigLoader->getSignatureServiceConfig();
        if ($signatureBook === null) {
            throw new SignatureBookNoConfigFoundProblem();
        }
        $this->signatureBookUserService->setConfig($signatureBook);

        if (!empty($targetUser->getInternalParapheur()) && !empty($substitute->getInternalParapheur())) {
            //Suppression
            $deleteSubstitute = new DeleteSubstituteInSignatoryBook(
                $this->signatureBookUserService,
                $this->signatureServiceConfigLoader
            );

            $basketRedirectedToOwner = $this->redirectBasketRepository->getRedirectedBasketsByUser($targetUser);
            if (count($basketRedirectedToOwner) === 1) {
                $formerSubUserId = $basketRedirectedToOwner[0]['actual_user_id'];

                $deleteSubstitute->deleteSubstitute($targetUser, $this->userRepository->getUserById($formerSubUserId));
            }

            $isSubstituteAdded = $this->signatureBookUserService->addSubstitute($targetUser, $substitute);
            if (!empty($isSubstituteAdded['errors'])) {
                throw new AddSubstituteInSignatoryBookProblem($isSubstituteAdded);
            }
        } else {
            throw new UserExternalIdNotFoundProblem();
        }
    }
}
