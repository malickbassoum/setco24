<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief   Add Signatory Substitute Test
 * @author  dev@maarch.org
 */

namespace Unit\User\Application;

use Exception;
use MaarchCourrier\Core\Domain\User\Problem\UserDoesNotExistProblem;
use MaarchCourrier\SignatureBook\Domain\Problem\AddSubstituteInSignatoryBookProblem;
use MaarchCourrier\Tests\CourrierTestCase;
use MaarchCourrier\Tests\Unit\Basket\Mock\RedirectBasketRepositoryMock;
use MaarchCourrier\Tests\Unit\Core\Mock\DatabaseServiceMock;
use MaarchCourrier\Tests\Unit\SignatureBook\Infrastructure\Factory\AddSubstituteInSignatoryBookFactoryMock;
use MaarchCourrier\Tests\Unit\SignatureBook\Mock\Action\SignatureServiceJsonConfigLoaderMock;
use MaarchCourrier\Tests\Unit\SignatureBook\Mock\User\MaarchParapheurUserServiceMock;
use MaarchCourrier\Tests\Unit\User\Mock\CurrentUserInformationsMock;
use MaarchCourrier\Tests\Unit\User\Mock\UserRepositoryMock;
use MaarchCourrier\User\Application\AddSignatorySubstitute;
use MaarchCourrier\User\Domain\Problem\NotCurrentUserProblem;

class AddSignatorySubstituteTest extends CourrierTestCase
{
    private AddSignatorySubstitute $addSignatorySubstitute;
    private UserRepositoryMock $userRepositoryMock;
    private CurrentUserInformationsMock $currentUserInformationsMock;
    private RedirectBasketRepositoryMock $redirectBasketRepositoryMock;
    private AddSubstituteInSignatoryBookFactoryMock $addSubstituteInSignatoryBookFactory;
    private DatabaseServiceMock $databaseServiceMock;
    private MaarchParapheurUserServiceMock $maarchParapheurUserServiceMock;
    private SignatureServiceJsonConfigLoaderMock $jsonConfigLoaderMock;

    protected function setUp(): void
    {
        $this->userRepositoryMock = new UserRepositoryMock();
        $this->redirectBasketRepositoryMock = new RedirectBasketRepositoryMock();
        $this->currentUserInformationsMock = new CurrentUserInformationsMock();
        $this->maarchParapheurUserService = new MaarchParapheurUserServiceMock();
        $this->jsonConfigLoaderMock = new SignatureServiceJsonConfigLoaderMock();
        $this->addSubstituteInSignatoryBookFactory = new AddSubstituteInSignatoryBookFactoryMock(
            $this->maarchParapheurUserService,
            $this->jsonConfigLoaderMock,
            $this->redirectBasketRepositoryMock,
        );
        $this->databaseServiceMock = new DatabaseServiceMock();

        $this->addSignatorySubstitute = new AddSignatorySubstitute(
            $this->userRepositoryMock,
            $this->redirectBasketRepositoryMock,
            $this->addSubstituteInSignatoryBookFactory,
            $this->databaseServiceMock,
            $this->currentUserInformationsMock,
        );

        $this->currentUserInformationsMock->userId = 1;
    }

    /**
     * @throws Exception
     */
    public function testCannotAddSignatorySubstituteWhenUserDoesNotExists(): void
    {
        $this->expectException(UserDoesNotExistProblem::class);
        $this->addSignatorySubstitute->execute(0, 2);
    }

    /**
     * @throws Exception
     */
    public function testCannotAddSignatorySubstituteWhenSubstituteDoesNotExist()
    {
        $this->expectException(UserDoesNotExistProblem::class);
        $this->addSignatorySubstitute->execute(1, 0);
    }

    /**
     * @throws Exception
     */
    public function testCannotAddSignatorySubstituteWhenOwnerIsDifferentThanCurrentUser(): void
    {
        $this->currentUserInformationsMock->userId = 100;
        $this->expectException(NotCurrentUserProblem::class);
        $this->addSignatorySubstitute->execute(1, 2);
    }
}
