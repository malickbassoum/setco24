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
use User\models\UserModel;

class UserControllerTest extends CourrierTestCase
{
    private int $connectedUser;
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
        $this->connectedUser = $GLOBALS['id'];
        self::$groupId = UserModel::getGroupsById(['id' => $this->connectedUser])[0]['group_id'];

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
}
