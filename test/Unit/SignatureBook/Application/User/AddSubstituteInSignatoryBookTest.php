<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief   Add Substitute In SignatoryBook Test
 * @author  dev@maarch.org
 */


namespace SignatureBook\Application\User;

use MaarchCourrier\SignatureBook\Application\User\AddSubstituteInSignatoryBook;
use MaarchCourrier\SignatureBook\Domain\Problem\AddSubstituteInSignatoryBookProblem;
use MaarchCourrier\SignatureBook\Domain\Problem\DeleteSubstituteInSignatoryBookProblem;
use MaarchCourrier\SignatureBook\Domain\Problem\SignatureBookNoConfigFoundProblem;
use MaarchCourrier\SignatureBook\Domain\Problem\UserExternalIdNotFoundProblem;
use MaarchCourrier\Tests\Unit\Basket\Mock\RedirectBasketRepositoryMock;
use MaarchCourrier\Tests\Unit\SignatureBook\Mock\Action\SignatureServiceJsonConfigLoaderMock;
use MaarchCourrier\Tests\Unit\SignatureBook\Mock\User\MaarchParapheurUserServiceMock;
use MaarchCourrier\User\Domain\User;
use PHPUnit\Framework\TestCase;

class AddSubstituteInSignatoryBookTest extends TestCase
{
    private MaarchParapheurUserServiceMock $signatureBookUserServiceMock;
    private SignatureServiceJsonConfigLoaderMock $signatureServiceJsonConfigLoaderMock;
    private AddSubstituteInSignatoryBook $addSubstituteInSignatoryBook;
    private User $ownerUser;
    private User $substituteUser;
    private User $intermediateUser;

    protected function setUp(): void
    {
        $this->signatureBookUserServiceMock = new MaarchParapheurUserServiceMock();
        $this->signatureServiceJsonConfigLoaderMock = new SignatureServiceJsonConfigLoaderMock();
        $this->redirectBasketRepositoryMock = new RedirectBasketRepositoryMock();
        $this->addSubstituteInSignatoryBook = new AddSubstituteInSignatoryBook(
            $this->signatureBookUserServiceMock,
            $this->signatureServiceJsonConfigLoaderMock,
            $this->redirectBasketRepositoryMock
        );
        $externalId = ['internalParapheur' => 5];
        $this->ownerUser = (new User())->setId(1)->setExternalId($externalId);
        $this->substituteUser = (new User())->setId(2)->setExternalId($externalId);
        $this->intermediateUser = (new User())->setId(3)->setExternalId($externalId);
    }

    /**
     * @throws DeleteSubstituteInSignatoryBookProblem
     * @throws UserExternalIdNotFoundProblem
     * @throws AddSubstituteInSignatoryBookProblem
     */
    public function testCannotAddSubstituteIfSignatureBookConfigNotFound(): void
    {
        $this->signatureServiceJsonConfigLoaderMock->signatureServiceConfigLoader = null;
        $this->expectException(SignatureBookNoConfigFoundProblem::class);
        $this->addSubstituteInSignatoryBook->addSubstitute(
            $this->ownerUser,
            $this->substituteUser,
            $this->intermediateUser
        );
    }

    /**
     * @throws SignatureBookNoConfigFoundProblem
     * @throws DeleteSubstituteInSignatoryBookProblem
     * @throws AddSubstituteInSignatoryBookProblem
     */
    public function testCannotAddSubstituteIfExternalIdNotFound(): void
    {
        $this->ownerUser->setExternalId([]);
        $this->expectException(UserExternalIdNotFoundProblem::class);
        $this->addSubstituteInSignatoryBook->addSubstitute(
            $this->ownerUser,
            $this->substituteUser,
            $this->intermediateUser
        );
    }

    /**
     * @throws SignatureBookNoConfigFoundProblem
     * @throws DeleteSubstituteInSignatoryBookProblem
     * @throws UserExternalIdNotFoundProblem
     */
    public function testCannotAddSubstituteIfParapheurReturnsError(): void
    {
        $this->signatureBookUserServiceMock->errorOnExecution = 'Erreur à la synchronisation';
        $this->expectException(AddSubstituteInSignatoryBookProblem::class);
        $this > $this->addSubstituteInSignatoryBook->addSubstitute(
            $this->ownerUser,
            $this->substituteUser,
            $this->intermediateUser
        );
    }

    /**
     * @throws DeleteSubstituteInSignatoryBookProblem
     * @throws UserExternalIdNotFoundProblem
     * @throws SignatureBookNoConfigFoundProblem
     * @throws AddSubstituteInSignatoryBookProblem
     */
    public function testCanAddSubstitute(): void
    {
        $this->addSubstituteInSignatoryBook->addSubstitute(
            $this->ownerUser,
            $this->substituteUser,
            $this->intermediateUser
        );
        $this->assertTrue($this->signatureBookUserServiceMock->substituteAdded);
    }

}
