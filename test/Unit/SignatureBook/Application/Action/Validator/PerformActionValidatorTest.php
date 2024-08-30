<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Perform Action Validator Test class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\SignatureBook\Application\Action\Validator;

use MaarchCourrier\Basket\Problem\BasketNotFoundProblem;
use MaarchCourrier\Group\Domain\Problem\GroupDoesNotExistProblem;
use MaarchCourrier\MainResource\Domain\MainResource;
use MaarchCourrier\SignatureBook\Application\Action\Validator\PerformActionValidator;
use MaarchCourrier\SignatureBook\Domain\Problem\Action\Validator\BasketReferenceIsNotSetProblem;
use MaarchCourrier\Tests\Unit\Basket\Mock\BasketClauseServiceMock;
use MaarchCourrier\Tests\Unit\Basket\Mock\BasketRepositoryMock;
use MaarchCourrier\Tests\Unit\Basket\Mock\RedirectBasketRepositoryMock;
use MaarchCourrier\Tests\Unit\Group\Mock\GroupRepositoryMock;
use MaarchCourrier\Tests\Unit\MainResource\Mock\MainResourceRepositoryMock;
use MaarchCourrier\Tests\Unit\SignatureBook\Mock\Repository\VisaWorkflowRepositoryMock;
use MaarchCourrier\User\Domain\User;
use PHPUnit\Framework\TestCase;

class PerformActionValidatorTest extends TestCase
{
    public BasketRepositoryMock $basketRepositoryMock;
    public BasketClauseServiceMock $basketClauseServiceMock;
    public GroupRepositoryMock $groupRepositoryMock;
    public MainResourceRepositoryMock $mainResourceRepositoryMock;
    public VisaWorkflowRepositoryMock $visaWorkflowRepositoryMock;
    public RedirectBasketRepositoryMock $redirectBasketRepositoryMock;
    public PerformActionValidator $performActionValidator;
    public User $connectedUser;
    public User $basketOwner;


    protected function setUp(): void
    {
        $this->basketRepositoryMock = new BasketRepositoryMock();
        $this->basketClauseServiceMock = new BasketClauseServiceMock();
        $this->groupRepositoryMock = new GroupRepositoryMock();
        $this->mainResourceRepositoryMock = new MainResourceRepositoryMock();
        $this->visaWorkflowRepositoryMock = new VisaWorkflowRepositoryMock();
        $this->redirectBasketRepositoryMock = new RedirectBasketRepositoryMock();

        $this->mainResourceRepositoryMock->mainResource =
            (new MainResource())
                ->setResId(1)
                ->setSubject('Courrier test');

        $this->connectedUser = (new User())->setId(6);
        $this->basketOwner = (new User())->setId(19);

        $this->performActionValidator = new PerformActionValidator(
            $this->basketRepositoryMock,
            $this->basketClauseServiceMock,
            $this->groupRepositoryMock,
            $this->mainResourceRepositoryMock,
            $this->visaWorkflowRepositoryMock,
            $this->redirectBasketRepositoryMock
        );
    }

    /**
     * @return void
     * @throws GroupDoesNotExistProblem
     * @throws BasketNotFoundProblem
     * @throws BasketReferenceIsNotSetProblem
     */
    public function testCannotCheckForValidationIfGroupDoesNotExist(): void
    {
        $this->groupRepositoryMock->doesGroupExist = false;
        $this->expectException(GroupDoesNotExistProblem::class);
        $this->performActionValidator->validate(
            $this->mainResourceRepositoryMock->mainResource,
            $this->connectedUser,
            $this->basketOwner,
            1
        );
    }
}
