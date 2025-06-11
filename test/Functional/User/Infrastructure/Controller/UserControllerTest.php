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
    private static array $backupProfile = [];
    private static bool $canUpdateProfileInformations = false;
    private static bool $hasAdminUsersPrivilege = false;

    /**
     * @throws Exception
     */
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

        self::$backupProfile = $this->getProfileInformations();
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

        $this->resetProfileInformations();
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
     * @return array
     * @throws Exception
     */
    private function getProfileInformations(): array
    {
        return UserModel::getById([
            'select' => ['firstname', 'lastname', 'mail', 'phone', 'initials'],
            'id'     => $GLOBALS['id']
        ]);
    }

    /**
     * @return void
     * @throws Exception
     */
    private function resetProfileInformations(): void
    {
        $set = [
            'firstname' => self::$backupProfile['firstname'],
            'lastname'  => self::$backupProfile['lastname'],
            'mail'      => self::$backupProfile['mail'],
            'phone'     => self::$backupProfile['phone'],
            'initials'  => self::$backupProfile['initials']
        ];


        UserModel::update([
            'set'   => $set,
            'where' => ['id = ?'],
            'data'  => [$GLOBALS['id']]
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
    public function testGetInfosProfileNotUpdatableIfParameterIsFalseAndPrivilegeIsFalse(): void
    {
        $this->setCanUpdateProfileInformationsParameter(false);
        $this->removeAdminUsersPrivilege();

        $userController = new UserController();
        $request = $this->createRequest('GET');
        $response = $userController->getProfile($request, new Response());
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(200, $response->getStatusCode());
        $this->assertFalse($responseBody['canModifyInformations']);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCanUpdateProfileIfParameterIsTrueAndPrivilegeIsTrue(): void
    {
        $this->setCanUpdateProfileInformationsParameter(true);
        $this->addAdminUsersPrivilege();

        $userController = new UserController();

        //  UPDATE
        $args = [
            'firstname' => 'Barbara',
            'lastname'  => 'BAINUPDATED',
            'mail'      => 'mail@updated.com',
            'phone'     => '0600000000',
            'initials'  => 'BB'
        ];
        $fullRequest = $this->createRequestWithBody('PUT', $args);

        $response = $userController->updateProfile($fullRequest, new Response());
        $this->assertSame(204, $response->getStatusCode());

        $infosProfile = $this->getProfileInformations();
        $this->assertSame($infosProfile['firstname'], 'Barbara');
        $this->assertSame($infosProfile['lastname'], 'BAINUPDATED');
        $this->assertSame($infosProfile['mail'], 'mail@updated.com');
        $this->assertSame($infosProfile['phone'], '0600000000');
        $this->assertSame($infosProfile['initials'], 'BB');
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCanUpdateProfileIfParameterIsTrueAndPrivilegeIsFalse(): void
    {
        $this->setCanUpdateProfileInformationsParameter(true);
        $this->removeAdminUsersPrivilege();

        $userController = new UserController();

        $args = [
            'firstname' => 'Barbara',
            'lastname'  => 'BAINUPDATED',
            'mail'      => 'mail@updated.com',
            'phone'     => '0600000000',
            'initials'  => 'BB'
        ];
        $fullRequest = $this->createRequestWithBody('PUT', $args);

        $response = $userController->updateProfile($fullRequest, new Response());
        $this->assertSame(204, $response->getStatusCode());

        $infosProfile = $this->getProfileInformations();
        $this->assertSame($infosProfile['firstname'], 'Barbara');
        $this->assertSame($infosProfile['lastname'], 'BAINUPDATED');
        $this->assertSame($infosProfile['mail'], 'mail@updated.com');
        $this->assertSame($infosProfile['phone'], '0600000000');
        $this->assertSame($infosProfile['initials'], 'BB');
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCanUpdateProfileIfParameterIsFalseAndPrivilegeIsTrue(): void
    {
        $this->setCanUpdateProfileInformationsParameter(false);
        $this->addAdminUsersPrivilege();

        $userController = new UserController();

        $args = [
            'firstname' => 'Barbara',
            'lastname'  => 'BAINUPDATED',
            'mail'      => 'mail@updated.com',
            'phone'     => '0600000000',
            'initials'  => 'BB'
        ];
        $fullRequest = $this->createRequestWithBody('PUT', $args);

        $response = $userController->updateProfile($fullRequest, new Response());
        $this->assertSame(204, $response->getStatusCode());

        $infosProfile = $this->getProfileInformations();
        $this->assertSame($infosProfile['firstname'], 'Barbara');
        $this->assertSame($infosProfile['lastname'], 'BAINUPDATED');
        $this->assertSame($infosProfile['mail'], 'mail@updated.com');
        $this->assertSame($infosProfile['phone'], '0600000000');
        $this->assertSame($infosProfile['initials'], 'BB');
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCannotUpdateProfileIfParameterIsFalseAndPrivilegeIsFalse(): void
    {
        $this->setCanUpdateProfileInformationsParameter(false);
        $this->removeAdminUsersPrivilege();

        $userController = new UserController();

        $args = [
            'firstname' => 'Barbara',
            'lastname'  => 'BAINUPDATED',
            'mail'      => 'mail@updated.com',
            'phone'     => '0600000000',
            'initials'  => 'BB'
        ];
        $fullRequest = $this->createRequestWithBody('PUT', $args);

        $response = $userController->updateProfile($fullRequest, new Response());
        $this->assertSame(403, $response->getStatusCode());
        $responseBody = json_decode((string)$response->getBody(), true);
        $this->assertSame('Profile information modification is forbidden', $responseBody['errors']);

        $infosProfile = $this->getProfileInformations();
        $this->assertSame($infosProfile['firstname'], self::$backupProfile['firstname']);
        $this->assertSame($infosProfile['lastname'], self::$backupProfile['lastname']);
        $this->assertSame($infosProfile['mail'], self::$backupProfile['mail']);
        $this->assertSame($infosProfile['phone'], self::$backupProfile['phone']);
        $this->assertSame($infosProfile['initials'], self::$backupProfile['initials']);
    }
}
