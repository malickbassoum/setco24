<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Delete User Substitution In Signatory Book
 * @author dev@maarch.org
 */

namespace MaarchCourrier\SignatureBook\Application\User;

use MaarchCourrier\Core\Domain\User\Port\UserInterface;
use MaarchCourrier\SignatureBook\Domain\Port\SignatureBookUserServiceInterface;
use MaarchCourrier\SignatureBook\Domain\Port\SignatureServiceConfigLoaderInterface;
use MaarchCourrier\SignatureBook\Domain\Problem\DeleteUserSubstitutionInSignatoryBookProblem;
use MaarchCourrier\SignatureBook\Domain\Problem\SignatureBookNoConfigFoundProblem;
use MaarchCourrier\SignatureBook\Domain\Problem\UserExternalIdNotFoundProblem;

class DeleteUserSubstitutionInSignatoryBook
{
    /**
     * @param SignatureBookUserServiceInterface $signatureBookUserService
     * @param SignatureServiceConfigLoaderInterface $signatureServiceConfigLoader
     */
    public function __construct(
        private readonly SignatureBookUserServiceInterface $signatureBookUserService,
        private readonly SignatureServiceConfigLoaderInterface $signatureServiceConfigLoader,
    ) {
    }

    /**
     * @param UserInterface $targetUser
     * @param UserInterface $substituteUser
     * @return void
     * @throws DeleteUserSubstitutionInSignatoryBookProblem
     * @throws SignatureBookNoConfigFoundProblem
     * @throws UserExternalIdNotFoundProblem
     */
    public function deleteUserSubstitution(UserInterface $targetUser, UserInterface $substituteUser): void
    {
        $signatureBook = $this->signatureServiceConfigLoader->getSignatureServiceConfig();
        if ($signatureBook === null) {
            throw new SignatureBookNoConfigFoundProblem();
        }
        $this->signatureBookUserService->setConfig($signatureBook);

        if (!empty($targetUser->getInternalParapheur()) && !empty($substituteUser->getInternalParapheur())) {
            $isSubstitutionDeleted = $this->signatureBookUserService->deleteUserSubstitute(
                $targetUser,
                $substituteUser
            );
            if (!empty($isSubstitutionDeleted['errors'])) {
                throw new DeleteUserSubstitutionInSignatoryBookProblem($isSubstitutionDeleted);
            }
        } else {
            throw new UserExternalIdNotFoundProblem();
        }
    }
}
