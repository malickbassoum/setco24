<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief   DeleteSignatorySubstitute test
 * @author  dev@maarch.org
 */

namespace User\Application;

use MaarchCourrier\Core\Domain\User\Problem\UserDoesNotExistProblem;
use MaarchCourrier\SignatureBook\Domain\Problem\DeleteSubstituteInSignatoryBookProblem;
use MaarchCourrier\Tests\Unit\Basket\Mock\RedirectBasketRepositoryMock;
use MaarchCourrier\Tests\Unit\Core\Mock\DatabaseServiceMock;
use MaarchCourrier\Tests\Unit\SignatureBook\Infrastructure\Factory\DeleteSubstituteInSignatoryBookFactoryMock;
use MaarchCourrier\Tests\Unit\SignatureBook\Mock\Action\SignatureServiceJsonConfigLoaderMock;
use MaarchCourrier\Tests\Unit\SignatureBook\Mock\User\MaarchParapheurUserServiceMock;
use MaarchCourrier\Tests\Unit\User\Mock\CurrentUserInformationsMock;
use MaarchCourrier\Tests\Unit\User\Mock\UserRepositoryMock;
use MaarchCourrier\User\Application\DeleteSignatorySubstitute;
use MaarchCourrier\User\Domain\Problem\NotCurrentUserProblem;
use MaarchCourrier\User\Domain\Problem\NotSignatorySubstituteProblem;
use PHPUnit\Framework\TestCase;

class DeleteSignatorySubstituteTest extends TestCase
{
    private DeleteSignatorySubstitute $deleteSignatorySubstitute;
    private UserRepositoryMock $userRepository;
    private CurrentUserInformationsMock $currentUserInformations;
    private RedirectBasketRepositoryMock $redirectBasketRepository;
    private DeleteSubstituteInSignatoryBookFactoryMock $deleteSubstituteInSignatoryBookFactory;
    private DatabaseServiceMock $databaseService;

    private MaarchParapheurUserServiceMock $maarchParapheurUserServiceMock;
    private SignatureServiceJsonConfigLoaderMock $jsonConfigLoaderMock;

    protected function setUp(): void
    {
        $this->userRepository = new UserRepositoryMock();
        $this->redirectBasketRepository = new RedirectBasketRepositoryMock();
        $this->currentUserInformations = new CurrentUserInformationsMock();

        $this->maarchParapheurUserServiceMock = new MaarchParapheurUserServiceMock();
        $this->jsonConfigLoaderMock = new SignatureServiceJsonConfigLoaderMock();

        $this->deleteSubstituteInSignatoryBookFactory = new DeleteSubstituteInSignatoryBookFactoryMock(
            $this->maarchParapheurUserServiceMock,
            $this->jsonConfigLoaderMock,
        );
        $this->databaseService = new DatabaseServiceMock();

        $this->deleteSignatorySubstitute = new DeleteSignatorySubstitute(
            $this->userRepository,
            $this->currentUserInformations,
            $this->redirectBasketRepository,
            $this->deleteSubstituteInSignatoryBookFactory,
            $this->databaseService
        );

        $this->currentUserInformations->userId = 1;

        $this->maarchParapheurUserServiceMock->substituteDeleted = false;
    }

    public function testCannotDeleteSubstituteIfOwnerDoesNotExists(): void
    {
        $this->expectException(UserDoesNotExistProblem::class);
        $this->deleteSignatorySubstitute->execute(0,2);
    }

    public function testCannotDeleteSubstituteIfSubstituteDoesNotExists(): void
    {
        $this->expectException(UserDoesNotExistProblem::class);
        $this->deleteSignatorySubstitute->execute(1,0);
    }

    public function testCannotDeleteSubstituteIfOwnerIsDifferentThanCurrentUser(): void
    {
        $this->currentUserInformations->userId = 100;
        $this->expectException(NotCurrentUserProblem::class);
        $this->deleteSignatorySubstitute->execute(1,2);
    }

    public function testCanDeleteSubstituteIfOwnerIsDifferentThanCurrentUserAndSkipCheckingIsSet(): void
    {
        $this->currentUserInformations->userId = 100;
        $this->userRepository->signatorySubstitutes = '[2]';
        $this->userRepository->doesInternalParapheurExist = true;

        $this->deleteSignatorySubstitute->execute(1,2, true);
        $this->assertTrue($this->userRepository->signatorySubstituteRemoved);
        $this->assertTrue($this->maarchParapheurUserServiceMock->substituteDeleted);
        $this->assertTrue($this->databaseService->commitTransactionCalled);
    }

    public function testCannotDeleteSubstituteIfSubstituteUserNotInSignatorySubstituteUserOfOwner(): void
    {
        $this->userRepository->signatorySubstitutes = '[]';
        $this->expectException(NotSignatorySubstituteProblem::class);
        $this->deleteSignatorySubstitute->execute(1,2);
    }

    public function testCannnotDeleteSubstituteIfErrorOnSynchronization(): void
    {
        $this->userRepository->signatorySubstitutes = '[2]';
        $this->userRepository->doesInternalParapheurExist = true;

        $this->maarchParapheurUserServiceMock->errorOnExecution = 'Erreur à la synchronisation';

        $this->expectException(DeleteSubstituteInSignatoryBookProblem::class);
        $this->deleteSignatorySubstitute->execute(1,2);
    }

    public function testCanDeleteAndSynchroSignatorySubstituteUser(): void
    {
        $this->userRepository->signatorySubstitutes = '[2]';
        $this->userRepository->doesInternalParapheurExist = true;

        $this->deleteSignatorySubstitute->execute(1,2);
        $this->assertTrue($this->userRepository->signatorySubstituteRemoved);
        $this->assertTrue($this->maarchParapheurUserServiceMock->substituteDeleted);
        $this->assertTrue($this->databaseService->commitTransactionCalled);
    }

    public function testCanDeleteButNoSynchroSignatorySubstituteUserIfSubstituteUserIsInRedirectedBasketTarget(): void
    {
        $this->userRepository->signatorySubstitutes = '[2]';
        $this->userRepository->doesInternalParapheurExist = true;

        $this->redirectBasketRepository->redirectedBaskets = [
            [
                'actual_user_id' => 2,
                'basket_id'      => 'MyBasket',
                'group_id'       => 2
            ]
        ];

        $this->deleteSignatorySubstitute->execute(1,2);
        $this->assertTrue($this->userRepository->signatorySubstituteRemoved);
        $this->assertFalse($this->maarchParapheurUserServiceMock->substituteDeleted);
        $this->assertTrue($this->databaseService->commitTransactionCalled);
    }
}
