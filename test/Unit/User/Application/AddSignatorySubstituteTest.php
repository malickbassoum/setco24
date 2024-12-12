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
    private UserRepositoryMock $userRepository;
    private CurrentUserInformationsMock $currentUserInformations;
    private RedirectBasketRepositoryMock $redirectBasketRepository;
    private AddSubstituteInSignatoryBookFactoryMock $addSubstituteInSignatoryBookFactory;
    private DatabaseServiceMock $databaseService;
    private MaarchParapheurUserServiceMock $maarchParapheurUserService;
    private SignatureServiceJsonConfigLoaderMock $jsonConfigLoader;

    protected function setUp(): void
    {
        $this->userRepository = new UserRepositoryMock();
        $this->redirectBasketRepository = new RedirectBasketRepositoryMock();
        $this->currentUserInformations = new CurrentUserInformationsMock();
        $this->maarchParapheurUserService = new MaarchParapheurUserServiceMock();
        $this->jsonConfigLoader = new SignatureServiceJsonConfigLoaderMock();
        $this->addSubstituteInSignatoryBookFactory = new AddSubstituteInSignatoryBookFactoryMock(
            $this->maarchParapheurUserService,
            $this->jsonConfigLoader,
            $this->redirectBasketRepository,
        );
        $this->databaseService = new DatabaseServiceMock();

        $this->addSignatorySubstitute = new AddSignatorySubstitute(
            $this->userRepository,
            $this->redirectBasketRepository,
            $this->addSubstituteInSignatoryBookFactory,
            $this->databaseService,
            $this->currentUserInformations,
        );

        $this->currentUserInformations->userId = 1;
    }

    /**
     * @throws Exception
     */
    public function testCannotAddSignatorySubstituteWhenUserDoesNotExists(): void
    {
        $this->expectException(UserDoesNotExistProblem::class);
        $this->addSignatorySubstitute->execute(0,2);
    }

    /**
     * @throws Exception
     */
    public function testCannotAddSignatorySubstituteWhenSubstituteDoesNotExist()
    {
        $this->expectException(UserDoesNotExistProblem::class);
        $this->addSignatorySubstitute->execute(1,0);
    }

    /**
     * @throws Exception
     */
    public function testCannotAddSignatorySubstituteWhenUserIsDifferentThanCurrentUser(): void
    {
        $this->currentUserInformations->userId = 100;
        $this->expectException(NotCurrentUserProblem::class);
        $this->addSignatorySubstitute->execute(1,2);
    }


}
