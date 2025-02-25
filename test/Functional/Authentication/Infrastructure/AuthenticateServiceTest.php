<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Authenticate Service Test
 * @author dev@maarch.org
 */

namespace Functional\Authentication\Infrastructure;

use Exception;
use MaarchCourrier\Authentication\Infrastructure\AuthenticateService;
use MaarchCourrier\Tests\CourrierTestCase;

class AuthenticateServiceTest extends CourrierTestCase
{
    public AuthenticateService $authenticateService;

    protected function setUp(): void
    {
        $this->authenticateService = new AuthenticateService();
    }

    public function credentialProvider(): array
    {
        return [
            'login and password are empty. Expect no authentication'                            => [
                'parameters'     => [
                    'login'    => '',
                    'password' => '',
                ],
                'expectedResult' => false
            ],
            'login in lowercase but password is still empty. Expect no authentication'          => [
                'parameters'     => [
                    'login'    => 'superadmin',
                    'password' => '',
                ],
                'expectedResult' => false
            ],
            'login and password are in lowercase, but wrong login. Expect no authentication'    => [
                'parameters'     => [
                    'login'    => 'superadmin_',
                    'password' => 'superadmin',
                ],
                'expectedResult' => false
            ],
            'login and password are in lowercase, but wrong password. Expect no authentication' => [
                'parameters'     => [
                    'login'    => 'superadmin',
                    'password' => 'superadmin_',
                ],
                'expectedResult' => false
            ],
            'login and password are in uppercase, but wrong password. Expect no authentication' => [
                'parameters'     => [
                    'login'    => 'SUPERADMIN',
                    'password' => 'SUPERADMIN',
                ],
                'expectedResult' => false
            ],
            'login and password are good credentials and in lowercase. Expect authentication'   => [
                'parameters'     => [
                    'login'    => 'superadmin',
                    'password' => 'superadmin',
                ],
                'expectedResult' => true
            ]
        ];
    }

    /**
     * @dataProvider credentialProvider
     * @throws Exception
     */
    public function testTryToAuthenticateWithCredentials(array $parameters, bool $expectedResult): void
    {
        $result = $this->authenticateService->authentication($parameters['login'], $parameters['password']);
        $this->assertSame($expectedResult, $result);
    }
}
