<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief AddUserEntityAsCopyActionTest class
 * @author dev@maarch.org
 */

namespace DiffusionList\Application\Action;

use MaarchCourrier\Authorization\Domain\Problem\PrivilegeForbiddenProblem;
use MaarchCourrier\Core\Domain\Entity\Problem\EntityDoesNotExistProblem;
use MaarchCourrier\Core\Domain\MainResource\Problem\ResourceDoesNotExistProblem;
use MaarchCourrier\Core\Domain\Problem\ParameterArrayCanNotBeEmptyProblem;
use MaarchCourrier\Core\Domain\User\Problem\UserDoesNotExistProblem;
use MaarchCourrier\DiffusionList\Application\Action\AddUserEntityAsCopyAction;
use MaarchCourrier\MainResource\Domain\MainResource;
use MaarchCourrier\Tests\Unit\Authorization\Mock\PrivilegeCheckerMock;
use MaarchCourrier\Tests\Unit\DiffusionList\Mock\ListInstanceRepositoryMock;
use MaarchCourrier\Tests\Unit\Entity\Mock\EntityRepositoryMock;
use MaarchCourrier\Tests\Unit\MainResource\Mock\MainResourceRepositoryMock;
use MaarchCourrier\Tests\Unit\User\Mock\CurrentUserInformationsMock;
use MaarchCourrier\Tests\Unit\User\Mock\UserRepositoryMock;
use MaarchCourrier\User\Domain\User;
use PHPUnit\Framework\TestCase;

class AddUserEntityAsCopyActionTest extends TestCase
{
    private AddUserEntityAsCopyAction $addUserEntityAsCopyAction;
    private PrivilegeCheckerMock $privilegeCheckerMock;
    private MainResourceRepositoryMock $mainResourceRepositoryMock;
    private ListInstanceRepositoryMock $listInstanceRepositoryMock;
    private UserRepositoryMock $userRepositoryMock;
    private EntityRepositoryMock $entityRepositoryMock;

    public array $data = [];
    protected function setUp(): void
    {
        $currentUserRepositoryMock = new CurrentUserInformationsMock();
        $this->privilegeCheckerMock = new PrivilegeCheckerMock();
        $this->mainResourceRepositoryMock = new MainResourceRepositoryMock();
        $this->listInstanceRepositoryMock = new ListInstanceRepositoryMock();
        $this->userRepositoryMock = new UserRepositoryMock();
        $this->entityRepositoryMock = new EntityRepositoryMock();

        $this->addUserEntityAsCopyAction = new AddUserEntityAsCopyAction(
            $currentUserRepositoryMock,
            $this->privilegeCheckerMock,
            $this->mainResourceRepositoryMock,
            $this->listInstanceRepositoryMock,
            $this->userRepositoryMock,
            $this->entityRepositoryMock
        );

        $this->mainResourceRepositoryMock->mainResource =
            (new MainResource())
                ->setResId(1)
                ->setTypist((new User())->setId(13))
                ->setSubject('Courrier test');

        $this->listInstanceRepositoryMock->listInstances = [
            [
                'listinstance_id' => 1,
                'item_id'         => 12,
                'item_type'       => 'user_id',
                'item_mode'       => 'dest',
                'sequence'        => 0,
                'res_id'          => $this->mainResourceRepositoryMock->mainResource->getResId(),
                'added_by_user'   => 13,
                'entity_id'       => 'difflist_type',
                'process_date'    => null
            ],
            [
                'listinstance_id' => 2,
                'item_id'         => 15,
                'item_type'       => 'user_id',
                'item_mode'       => 'cc',
                'sequence'        => 1,
                'res_id'          => $this->mainResourceRepositoryMock->mainResource->getResId(),
                'added_by_user'   => 13,
                'entity_id'       => 'difflist_type',
                'process_date'    => null
            ]
        ];

        $this->data = [
            "usersEntitiesAsCopy" => [
                ["id" => 16, "type" => "user"]
            ]
        ];

        $this->privilegeCheckerMock->hasPrivilege = true;
        $this->userRepositoryMock->doesUserExist = true;

        $this->entityRepositoryMock->entityArray = [
            'id'           => 16,
            'entity_id'    => 'ENTITY_TEST',
            'entity_label' => 'Entité test',
            'short_label'  => 'Entité test',
            'entity_type'  => 'Direction',
            'enabled'      => 'true',
        ];
        $this->entityRepositoryMock->doesEntityExist = true;
    }

    /**
     * @return void
     * @throws EntityDoesNotExistProblem
     * @throws ParameterArrayCanNotBeEmptyProblem
     * @throws PrivilegeForbiddenProblem
     * @throws ResourceDoesNotExistProblem
     * @throws UserDoesNotExistProblem
     */
    public function testCannotAddUserAsCopyIfParameterIsEmpty(): void
    {
        $this->data = [];

        $this->expectException(ParameterArrayCanNotBeEmptyProblem::class);
        $this->addUserEntityAsCopyAction->execute(1, $this->data);
    }

    /**
     * @return void
     * @throws EntityDoesNotExistProblem
     * @throws ParameterArrayCanNotBeEmptyProblem
     * @throws PrivilegeForbiddenProblem
     * @throws ResourceDoesNotExistProblem
     * @throws UserDoesNotExistProblem
     */
    public function testCannotAddUserAsCopyIfUserHasNotPrivilege(): void
    {
        $this->privilegeCheckerMock->hasPrivilege = false;
        $this->expectException(PrivilegeForbiddenProblem::class);
        $this->addUserEntityAsCopyAction->execute(1, $this->data);
    }

    /**
     * @return void
     * @throws EntityDoesNotExistProblem
     * @throws ParameterArrayCanNotBeEmptyProblem
     * @throws PrivilegeForbiddenProblem
     * @throws ResourceDoesNotExistProblem
     * @throws UserDoesNotExistProblem
     */
    public function testCannotAddUserAsCopyIfResourceDoesNotExist(): void
    {
        $this->mainResourceRepositoryMock->mainResource = null;
        $this->expectException(ResourceDoesNotExistProblem::class);
        $this->addUserEntityAsCopyAction->execute(1, $this->data);
    }

    /**
     * @return void
     * @throws EntityDoesNotExistProblem
     * @throws ParameterArrayCanNotBeEmptyProblem
     * @throws PrivilegeForbiddenProblem
     * @throws ResourceDoesNotExistProblem
     * @throws UserDoesNotExistProblem
     */
    public function testCanAddNewUserAsCopy(): void
    {
        $result = $this->addUserEntityAsCopyAction->execute(1, $this->data);
        $this->assertTrue($result);
        $this->assertSame(3, count($this->listInstanceRepositoryMock->listInstances));

        $this->assertSame(12, $this->listInstanceRepositoryMock->listInstances[0]['item_id']);
        $this->assertSame('user_id', $this->listInstanceRepositoryMock->listInstances[0]['item_type']);
        $this->assertSame('dest', $this->listInstanceRepositoryMock->listInstances[0]['item_mode']);
        $this->assertSame(0, $this->listInstanceRepositoryMock->listInstances[0]['sequence']);

        $this->assertSame(15, $this->listInstanceRepositoryMock->listInstances[1]['item_id']);
        $this->assertSame('user_id', $this->listInstanceRepositoryMock->listInstances[1]['item_type']);
        $this->assertSame('cc', $this->listInstanceRepositoryMock->listInstances[1]['item_mode']);
        $this->assertSame(1, $this->listInstanceRepositoryMock->listInstances[1]['sequence']);

        $this->assertSame(16, $this->listInstanceRepositoryMock->listInstances[2]['item_id']);
        $this->assertSame('user_id', $this->listInstanceRepositoryMock->listInstances[2]['item_type']);
        $this->assertSame('cc', $this->listInstanceRepositoryMock->listInstances[2]['item_mode']);
        $this->assertSame(2, $this->listInstanceRepositoryMock->listInstances[2]['sequence']);
    }

    /**
     * @return void
     * @throws EntityDoesNotExistProblem
     * @throws ParameterArrayCanNotBeEmptyProblem
     * @throws PrivilegeForbiddenProblem
     * @throws ResourceDoesNotExistProblem
     * @throws UserDoesNotExistProblem
     */
    public function testCannotAddSameNewUserAsCopy(): void
    {
        $this->data = [
            "usersEntitiesAsCopy" => [
                ["id" => 15, "type" => "user"]
            ]
        ];
        $result = $this->addUserEntityAsCopyAction->execute(1, $this->data);
        $this->assertTrue($result);
        $this->assertSame(2, count($this->listInstanceRepositoryMock->listInstances));

        $this->assertSame(12, $this->listInstanceRepositoryMock->listInstances[0]['item_id']);
        $this->assertSame('user_id', $this->listInstanceRepositoryMock->listInstances[0]['item_type']);
        $this->assertSame('dest', $this->listInstanceRepositoryMock->listInstances[0]['item_mode']);
        $this->assertSame(0, $this->listInstanceRepositoryMock->listInstances[0]['sequence']);

        $this->assertSame(15, $this->listInstanceRepositoryMock->listInstances[1]['item_id']);
        $this->assertSame('user_id', $this->listInstanceRepositoryMock->listInstances[1]['item_type']);
        $this->assertSame('cc', $this->listInstanceRepositoryMock->listInstances[1]['item_mode']);
        $this->assertSame(1, $this->listInstanceRepositoryMock->listInstances[1]['sequence']);
    }

    /**
     * @return void
     * @throws EntityDoesNotExistProblem
     * @throws ParameterArrayCanNotBeEmptyProblem
     * @throws PrivilegeForbiddenProblem
     * @throws ResourceDoesNotExistProblem
     * @throws UserDoesNotExistProblem
     */
    public function testCanAddMultipleItemAsCopy(): void
    {
        $this->data = [
            "usersEntitiesAsCopy" => [
                ["id" => 16, "type" => "user"],
                ["id" => 15, "type" => "entity"]
            ]
        ];
        $result = $this->addUserEntityAsCopyAction->execute(1, $this->data);
        $this->assertTrue($result);
        $this->assertSame(4, count($this->listInstanceRepositoryMock->listInstances));

        $this->assertSame(12, $this->listInstanceRepositoryMock->listInstances[0]['item_id']);
        $this->assertSame('user_id', $this->listInstanceRepositoryMock->listInstances[0]['item_type']);
        $this->assertSame('dest', $this->listInstanceRepositoryMock->listInstances[0]['item_mode']);
        $this->assertSame(0, $this->listInstanceRepositoryMock->listInstances[0]['sequence']);

        $this->assertSame(15, $this->listInstanceRepositoryMock->listInstances[1]['item_id']);
        $this->assertSame('user_id', $this->listInstanceRepositoryMock->listInstances[1]['item_type']);
        $this->assertSame('cc', $this->listInstanceRepositoryMock->listInstances[1]['item_mode']);
        $this->assertSame(1, $this->listInstanceRepositoryMock->listInstances[1]['sequence']);

        $this->assertSame(16, $this->listInstanceRepositoryMock->listInstances[2]['item_id']);
        $this->assertSame('user_id', $this->listInstanceRepositoryMock->listInstances[2]['item_type']);
        $this->assertSame('cc', $this->listInstanceRepositoryMock->listInstances[2]['item_mode']);
        $this->assertSame(2, $this->listInstanceRepositoryMock->listInstances[2]['sequence']);

        $this->assertSame(15, $this->listInstanceRepositoryMock->listInstances[3]['item_id']);
        $this->assertSame('entity_id', $this->listInstanceRepositoryMock->listInstances[3]['item_type']);
        $this->assertSame('cc', $this->listInstanceRepositoryMock->listInstances[3]['item_mode']);
        $this->assertSame(3, $this->listInstanceRepositoryMock->listInstances[3]['sequence']);
    }

    /**
     * @return void
     * @throws EntityDoesNotExistProblem
     * @throws ParameterArrayCanNotBeEmptyProblem
     * @throws PrivilegeForbiddenProblem
     * @throws ResourceDoesNotExistProblem
     * @throws UserDoesNotExistProblem
     */
    public function testCannotAddEntityAsCopyIfDoesNotExist(): void
    {
        $this->entityRepositoryMock->doesEntityExist = false;
        $this->data = [
            "usersEntitiesAsCopy" => [
                ["id" => 15, "type" => "entity"]
            ]
        ];
        $this->expectException(EntityDoesNotExistProblem::class);
        $this->addUserEntityAsCopyAction->execute(1, $this->data);
    }


    /**
     * @return void
     * @throws EntityDoesNotExistProblem
     * @throws ParameterArrayCanNotBeEmptyProblem
     * @throws PrivilegeForbiddenProblem
     * @throws ResourceDoesNotExistProblem
     * @throws UserDoesNotExistProblem
     */
    public function testCannotAddUserAsCopyIfDoesNotExist(): void
    {
        $this->userRepositoryMock->doesUserExist = false;
        $this->data = [
            "usersEntitiesAsCopy" => [
                ["id" => 9999, "type" => "user"]
            ]
        ];

        $this->expectException(UserDoesNotExistProblem::class);
        $this->addUserEntityAsCopyAction->execute(1, $this->data);
    }
}
