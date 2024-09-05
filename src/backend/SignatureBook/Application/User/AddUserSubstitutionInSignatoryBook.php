<?php

namespace MaarchCourrier\SignatureBook\Application\User;

use MaarchCourrier\Core\Domain\User\Port\UserInterface;
use MaarchCourrier\SignatureBook\Domain\Port\SignatureBookUserServiceInterface;
use MaarchCourrier\SignatureBook\Domain\Port\SignatureServiceConfigLoaderInterface;
use MaarchCourrier\SignatureBook\Domain\Problem\AddUserSubstitutionInSignatoryBookProblem;
use MaarchCourrier\SignatureBook\Domain\Problem\SignatureBookNoConfigFoundProblem;
use MaarchCourrier\SignatureBook\Domain\Problem\UserExternalIdNotFoundProblem;

class AddUserSubstitutionInSignatoryBook
{
    public function __construct(
        private readonly SignatureBookUserServiceInterface $signatureBookUserService,
        private readonly SignatureServiceConfigLoaderInterface $signatureServiceConfigLoader,
    ) {
    }

    /**
     * @param  UserInterface  $targetUser
     * @param  UserInterface  $substituteUser
     * @return void
     * @throws AddUserSubstitutionInSignatoryBookProblem
     * @throws SignatureBookNoConfigFoundProblem
     * @throws UserExternalIdNotFoundProblem
     */
    public function addUserSubstitution(UserInterface $targetUser, UserInterface $substituteUser): void
    {
        $signatureBook = $this->signatureServiceConfigLoader->getSignatureServiceConfig();
        if ($signatureBook === null) {
            throw new SignatureBookNoConfigFoundProblem();
        }
        $this->signatureBookUserService->setConfig($signatureBook);

        if (!empty($targetUser->getInternalParapheur()) && !empty($substituteUser->getInternalParapheur())) {
            $isSubstitutionAdded = $this->signatureBookUserService->addUserSubstitute($targetUser, $substituteUser);
            if (!empty($isSubstitutionAdded['errors'])) {
                throw new AddUserSubstitutionInSignatoryBookProblem($isSubstitutionAdded);
            }
        } else {
            throw new UserExternalIdNotFoundProblem();
        }
    }
}