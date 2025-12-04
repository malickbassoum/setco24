<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief   Delete Substitute In SignatoryBook Test
 * @author  dev@maarch.org
 */

namespace SignatureBook\Application\User;

use MaarchCourrier\SignatureBook\Application\User\DeleteSubstituteInSignatoryBook;
use MaarchCourrier\SignatureBook\Domain\Problem\DeleteSubstituteInSignatoryBookProblem;
use MaarchCourrier\SignatureBook\Domain\Problem\SignatureBookNoConfigFoundProblem;
use MaarchCourrier\SignatureBook\Domain\Problem\UserExternalIdNotFoundProblem;
use MaarchCourrier\Tests\Unit\SignatureBook\Mock\Action\SignatureServiceJsonConfigLoaderMock;
use MaarchCourrier\Tests\Unit\SignatureBook\Mock\User\MaarchParapheurUserServiceMock;
use MaarchCourrier\User\Domain\User;
use PHPUnit\Framework\TestCase;

class DeleteSubstituteInSignatoryBookTest extends TestCase
{
    private MaarchParapheurUserServiceMock $signatureBookUserServiceMock;
    private SignatureServiceJsonConfigLoaderMock $signatureServiceJsonConfigLoaderMock;
    private DeleteSubstituteInSignatoryBook $deleteSubstituteInSignatoryBook;

    private User $ownerUser;
    private User $substituteUser;
    protected function setUp(): void
    {
        $this->signatureBookUserServiceMock = new MaarchParapheurUserServiceMock();
        $this->signatureServiceJsonConfigLoaderMock = new SignatureServiceJsonConfigLoaderMock();
        $this->deleteSubstituteInSignatoryBook = new DeleteSubstituteInSignatoryBook(
            $this->signatureBookUserServiceMock,
            $this->signatureServiceJsonConfigLoaderMock
        );

        $externalId = ['internalParapheur' => 5];

        $this->ownerUser = (new User())->setId(1)->setExternalId($externalId);
        $this->substituteUser = (new User())->setId(2)->setExternalId($externalId);
    }

    public function testCannotDeleteSubstituteIfSignatureBookConfigNotFound(): void
    {
        $this->signatureServiceJsonConfigLoaderMock->signatureServiceConfigLoader = null;
        $this->expectException(SignatureBookNoConfigFoundProblem::class);
        $this->deleteSubstituteInSignatoryBook->deleteSubstitute($this->ownerUser, $this->substituteUser);
    }

    public function testCannotDeleteSubstituteIfOneOfUserHasNoExternalId(): void
    {
        $this->ownerUser->setExternalId([]);
        $this->expectException(UserExternalIdNotFoundProblem::class);
        $this->deleteSubstituteInSignatoryBook->deleteSubstitute($this->ownerUser, $this->substituteUser);
    }

    public function testCannotDeleteSubstituteIfParapheurReturnError(): void
    {
        $this->signatureBookUserServiceMock->errorOnExecution = 'Erreur à la synchronisation';

        $this->expectException(DeleteSubstituteInSignatoryBookProblem::class);
        $this->deleteSubstituteInSignatoryBook->deleteSubstitute($this->ownerUser, $this->substituteUser);
    }

    public function testCanDeleteIfAllIsGood(): void
    {
        $this->deleteSubstituteInSignatoryBook->deleteSubstitute($this->ownerUser, $this->substituteUser);
        $this->assertTrue($this->signatureBookUserServiceMock->substituteDeleted);
    }
}
