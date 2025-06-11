<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief User Controller Test
 * @author dev@maarch.org
 */

namespace Functional\User\Infrastructure\Controller;

use Exception;
use Group\models\PrivilegeModel;
use MaarchCourrier\Tests\CourrierTestCase;
use Parameter\models\ParameterModel;
use SrcCore\http\Response;
use User\controllers\UserController;
use User\models\UserModel;

class UserControllerTest extends CourrierTestCase
{
    private static string $groupId;

    private static bool $canUpdateProfileInformations = false;
    private static bool $hasAdminUsersPrivilege = false;

    public static function setUpBeforeClass(): void
    {
        self::$canUpdateProfileInformations = ParameterModel::getById([
                'id'     => 'canUpdateProfile',
                'select' => ['param_value_int']
            ])['param_value_int'] === 1;
    }

    /**
     * @return void
     * @throws Exception
     */
    public static function tearDownAfterClass(): void
    {
        ParameterModel::update([
            'id'              => 'canUpdateProfile',
            'param_value_int' => self::$canUpdateProfileInformations ? 1 : 0
        ]);
    }

    /**
     * @return void
     * @throws Exception
     */
    protected function setUp(): void
    {
        $this->connectAsUser('bbain');
        self::$groupId = UserModel::getGroupsById(['id' => $GLOBALS['id']])[0]['group_id'];

        self::$hasAdminUsersPrivilege = PrivilegeModel::groupHasPrivilege([
            'groupId'     => self::$groupId,
            'privilegeId' => 'admin_users',
        ]);
    }

    /**
     * @return void
     * @throws Exception
     */
    protected function tearDown(): void
    {
        $currentPrivilege = PrivilegeModel::groupHasPrivilege([
            'groupId'     => self::$groupId,
            'privilegeId' => 'admin_users',
        ]);

        if ($currentPrivilege && !self::$hasAdminUsersPrivilege) {
            $this->removeAdminUsersPrivilege();
        } elseif (!$currentPrivilege && self::$hasAdminUsersPrivilege) {
            $this->addAdminUsersPrivilege();
        }
    }

    /**
     * @return void
     * @throws Exception
     */
    private function addAdminUsersPrivilege(): void
    {
        PrivilegeModel::addPrivilegeToGroup([
            'groupId'     => self::$groupId,
            'privilegeId' => 'admin_users',
        ]);
    }

    /**
     * @return void
     * @throws Exception
     */
    private function removeAdminUsersPrivilege(): void
    {
        PrivilegeModel::removePrivilegeToGroup([
            'groupId'     => self::$groupId,
            'privilegeId' => 'admin_users',
        ]);
    }

    /**
     * @param bool $canUpdateProfile
     * @return void
     * @throws Exception
     */
    private function setCanUpdateProfileInformationsParameter(bool $canUpdateProfile): void
    {
        ParameterModel::update([
            'id'              => 'canUpdateProfile',
            'param_value_int' => $canUpdateProfile ? 1 : 0
        ]);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testGetInfosProfileUpdatableIfParameterIsTrueAndPrivilegeIsFalse(): void
    {
        $this->setCanUpdateProfileInformationsParameter(true);
        $this->removeAdminUsersPrivilege();

        $userController = new UserController();

        $request = $this->createRequest('GET');
        $response = $userController->getProfile($request, new Response());
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(200, $response->getStatusCode());
        $this->assertTrue($responseBody['canModifyInformations']);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testGetInfosProfileUpdatableIfParameterIsTrueAndPrivilegeIsTrue(): void
    {
        $this->setCanUpdateProfileInformationsParameter(true);
        $this->addAdminUsersPrivilege();

        $userController = new UserController();

        $request = $this->createRequest('GET');
        $response = $userController->getProfile($request, new Response());
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(200, $response->getStatusCode());
        $this->assertTrue($responseBody['canModifyInformations']);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testGetInfosProfileUpdatableIfParameterIsFalseAndPrivilegeIsTrue(): void
    {
        $this->setCanUpdateProfileInformationsParameter(false);
        $this->addAdminUsersPrivilege();

        $userController = new UserController();
        $request = $this->createRequest('GET');
        $response = $userController->getProfile($request, new Response());
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(200, $response->getStatusCode());
        $this->assertTrue($responseBody['canModifyInformations']);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testGetInfosProfileNotUpdatableIfParameterIsFalseAndPrivilegeIsFalse(): void {
        $this->setCanUpdateProfileInformationsParameter(false);
        $this->removeAdminUsersPrivilege();

        $userController = new UserController();
        $request = $this->createRequest('GET');
        $response = $userController->getProfile($request, new Response());
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(200, $response->getStatusCode());
        $this->assertFalse($responseBody['canModifyInformations']);
    }
}
