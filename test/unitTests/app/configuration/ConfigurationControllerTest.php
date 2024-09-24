<?php

/**
* Copyright Maarch since 2008 under licence GPLv3.
* See LICENCE.txt file at the root folder for more details.
* This file is part of Maarch software.
*
*/

namespace MaarchCourrier\Tests\app\configuration;

use Configuration\controllers\ConfigurationController;
use MaarchCourrier\Tests\CourrierTestCase;
use SrcCore\http\Response;

class ConfigurationControllerTest extends CourrierTestCase
{
    public function testUpdate()
    {
        $configurationController = new ConfigurationController();

        //  UPDATE
        $args = [
            'type'       => 'smtp',
            'host'       => 'smtp.outlook.com',
            'port'       => '45',
            'auth'       => true,
            'user'       => 'user@test.com',
            'password'   => '12345',
            'secure'     => 'ssl',
            'from'       => 'dev.maarch@maarch.org',
            'charset'    => 'utf-8',
            'default'    => null
        ];
        $fullRequest = $this->createRequestWithBody('PUT', $args);

        $response     = $configurationController->update($fullRequest, new Response(), ['privilege' => 'admin_email_server']);
        $responseBody = json_decode((string)$response->getBody());

        $this->assertSame('success', $responseBody->success);

        //  READ
        $request = $this->createRequest('GET');
        $response       = $configurationController->getByPrivilege($request, new Response(), ['privilege' => 'admin_email_server']);
        $responseBody   = json_decode((string)$response->getBody());

        $this->assertNotNull($responseBody->configuration);
        $this->assertIsInt($responseBody->configuration->id);
        $this->assertSame('admin_email_server', $responseBody->configuration->privilege);
        $this->assertNotNull($responseBody->configuration->value);

        $jsonTest = json_encode(
            [
                'type'       => 'smtp',
                'host'       => 'smtp.outlook.com',
                'port'       => '45',
                'auth'       => true,
                'user'       => 'user@test.com',
                'password'       => '',
                'secure'     => 'ssl',
                'from'       => 'dev.maarch@maarch.org',
                'charset'    => 'utf-8',
                'passwordAlreadyExists' => true,
                'default'    => null
            ]
        );

        $this->assertJsonStringEqualsJsonString($jsonTest, json_encode($responseBody->configuration->value));

        //  UPDATE auth false
        $args = [
            'type'       => 'smtp',
            'host'       => 'smtp.outlook.com',
            'port'       => '231',
            'auth'       => false,
            'user'       => '',
            'password'   => '',
            'secure'     => 'tls',
            'from'       => 'dev.maarch@maarch.org',
            'charset'    => 'utf-8',
            'default'    => null
        ];
        $fullRequest = $this->createRequestWithBody('PUT', $args);

        $response     = $configurationController->update($fullRequest, new Response(), ['privilege' => 'admin_email_server']);
        $responseBody = json_decode((string)$response->getBody());

        $this->assertSame('success', $responseBody->success);

        $request = $this->createRequest('GET');
        $response       = $configurationController->getByPrivilege($request, new Response(), ['privilege' => 'admin_email_server']);
        $responseBody   = json_decode((string)$response->getBody());

        $this->assertNotNull($responseBody->configuration);
        $this->assertIsInt($responseBody->configuration->id);
        $this->assertSame('admin_email_server', $responseBody->configuration->privilege);
        $this->assertNotNull($responseBody->configuration->value);

        $jsonTest = json_encode(
            [
                'type'       => 'smtp',
                'host'       => 'smtp.outlook.com',
                'port'       => '231',
                'auth'       => false,
                'user'       => '',
                'password'   => '',
                'secure'     => 'tls',
                'from'       => 'dev.maarch@maarch.org',
                'charset'    => 'utf-8',
                'passwordAlreadyExists' => false,
                'default'    => null
            ]
        );

        $this->assertJsonStringEqualsJsonString($jsonTest, json_encode($responseBody->configuration->value));


        //  UPDATE SENDMAIL
        $args = [
            'type' => 'sendmail',
            'from' => 'notifications@maarch.org'
        ];
        $fullRequest = $this->createRequestWithBody('PUT', $args);

        $response     = $configurationController->update($fullRequest, new Response(), ['privilege' => 'admin_email_server']);
        $responseBody = json_decode((string)$response->getBody());

        $this->assertSame('success', $responseBody->success);

        $request = $this->createRequest('GET');
        $response       = $configurationController->getByPrivilege($request, new Response(), ['privilege' => 'admin_email_server']);
        $responseBody   = json_decode((string)$response->getBody());

        $this->assertNotNull($responseBody->configuration);
        $this->assertIsInt($responseBody->configuration->id);
        $this->assertSame('admin_email_server', $responseBody->configuration->privilege);
        $this->assertNotNull($responseBody->configuration->value);

        $jsonTest = json_encode(
            [
                'type'                  => 'sendmail',
                'from'                  => 'notifications@maarch.org',
                'passwordAlreadyExists' => false,
                'charset'               => 'utf-8'
            ]
        );

        $this->assertJsonStringEqualsJsonString($jsonTest, json_encode($responseBody->configuration->value));

        //  UPDATE ERROR
        $args = [
            'type' => 'sendmail'
        ];
        $fullRequest = $this->createRequestWithBody('PUT', $args);

        $response     = $configurationController->update($fullRequest, new Response(), ['privilege' => 'admin_email_server_fail']);
        $responseBody = json_decode((string)$response->getBody());

        $this->assertSame('Unknown privilege', $responseBody->errors);

        //  UPDATE ERROR
        $args = [
        ];
        $fullRequest = $this->createRequestWithBody('PUT', $args);

        $response     = $configurationController->update($fullRequest, new Response(), ['privilege' => 'admin_email_server']);
        $responseBody = json_decode((string)$response->getBody());

        $this->assertSame('Configuration type is missing', $responseBody->errors);

        //  UPDATE ERROR
        $args = [
            'type'       => 'smtp',
            'port'       => '231',
            'auth'       => 'aze',
            'user'       => '',
            'password'   => '',
            'secure'     => 'tls',
            'from'       => 'dev.maarch@maarch.org',
            'charset'    => 'utf-8',
        ];
        $fullRequest = $this->createRequestWithBody('PUT', $args);

        $response     = $configurationController->update($fullRequest, new Response(), ['privilege' => 'admin_email_server']);
        $responseBody = json_decode((string)$response->getBody());

        $this->assertSame('Configuration data is missing or not well formatted', $responseBody->errors);
    }

    public function testReset()
    {
        $configurationController = new ConfigurationController();

        //  UPDATE
        $args = [
            'type'       => 'smtp',
            'host'       => 'smtp.gmail.com',
            'port'       => '465',
            'auth'       => true,
            'user'       => 'name@maarch.org',
            'password'   => '12345',
            'secure'     => 'ssl',
            'from'       => 'notifications@maarch.org',
            'charset'    => 'utf-8',
            'default'    => null
        ];
        $fullRequest = $this->createRequestWithBody('PUT', $args);

        $response     = $configurationController->update($fullRequest, new Response(), ['privilege' => 'admin_email_server']);
        $responseBody = json_decode((string)$response->getBody());

        $this->assertSame('success', $responseBody->success);

        //  READ
        $request = $this->createRequest('GET');
        $response       = $configurationController->getByPrivilege($request, new Response(), ['privilege' => 'admin_email_server']);
        $responseBody   = json_decode((string)$response->getBody());

        $this->assertNotNull($responseBody->configuration);
        $this->assertIsInt($responseBody->configuration->id);
        $this->assertSame('admin_email_server', $responseBody->configuration->privilege);
        $this->assertNotNull($responseBody->configuration->value);

        $jsonTest = json_encode(
            [
                'type'       => 'smtp',
                'host'       => 'smtp.gmail.com',
                'port'       => '465',
                'auth'       => true,
                'user'       => 'name@maarch.org',
                'password'       => '',
                'secure'     => 'ssl',
                'from'       => 'notifications@maarch.org',
                'charset'    => 'utf-8',
                'passwordAlreadyExists' => true,
                'default'    => null
            ]
        );

        $this->assertJsonStringEqualsJsonString($jsonTest, json_encode($responseBody->configuration->value));

        //  UPDATE TEST REST WITHOUT PASSWORD
        $args = [
            'type'       => 'smtp',
            'host'       => 'smtp.gmail.com',
            'port'       => '465',
            'auth'       => true,
            'user'       => 'name@maarch.org',
            'password'   => '',
            'secure'     => 'ssl',
            'from'       => 'notifications@maarch.org',
            'charset'    => 'utf-8',
            'default'    => null
        ];
        $fullRequest = $this->createRequestWithBody('PUT', $args);

        $response     = $configurationController->update($fullRequest, new Response(), ['privilege' => 'admin_email_server']);
        $responseBody = json_decode((string)$response->getBody());

        $this->assertSame('success', $responseBody->success);

        //  READ
        $request = $this->createRequest('GET');
        $response       = $configurationController->getByPrivilege($request, new Response(), ['privilege' => 'admin_email_server']);
        $responseBody   = json_decode((string)$response->getBody());

        $this->assertNotNull($responseBody->configuration);
        $this->assertIsInt($responseBody->configuration->id);
        $this->assertSame('admin_email_server', $responseBody->configuration->privilege);
        $this->assertNotNull($responseBody->configuration->value);

        $jsonTest = json_encode(
            [
                'type'       => 'smtp',
                'host'       => 'smtp.gmail.com',
                'port'       => '465',
                'auth'       => true,
                'user'       => 'name@maarch.org',
                'password'       => '',
                'secure'     => 'ssl',
                'from'       => 'notifications@maarch.org',
                'charset'    => 'utf-8',
                'passwordAlreadyExists' => true,
                'default'    => null
            ]
        );

        $this->assertJsonStringEqualsJsonString($jsonTest, json_encode($responseBody->configuration->value));
    }

    public function testCanUpdateAdminFolders()
    {
        $configurationController = new ConfigurationController();
        $data = [
            "listDisplay" => [
                "subInfos"        => [
                    [
                        "icon"       => "fa-traffic-light",
                        "label"      => "Priorité",
                        "value"      => "getPriority",
                        "sample"     => "Urgent",
                        "cssClasses" => ["align_leftData"]
                    ],
                    [
                        "icon"       => "fa-sitemap",
                        "label"      => "Attributaire (entité traitante)",
                        "value"      => "getAssignee",
                        "sample"     => "Barbara BAIN a(Pôle Jeunesse et Sport)",
                        "cssClasses" => ["align_leftData"]
                    ]
                ],
                "templateColumns" => 2
            ]
        ];

        $fullRequest = $this->createRequestWithBody('PUT', $data);

        $response     = $configurationController->update($fullRequest, new Response(), ['privilege' => 'admin_folders']);
        $responseBody = json_decode((string)$response->getBody());

        $this->assertSame('success', $responseBody->success);
    }

    public function testCannotUpdateAdminFoldersIfListDisplayIsEmpty()
    {
        $configurationController = new ConfigurationController();
        $data = [
            "listDisplay" => []
        ];

        $fullRequest = $this->createRequestWithBody('PUT', $data);

        $response     = $configurationController->update($fullRequest, new Response(), ['privilege' => 'admin_folders']);
        $responseBody = json_decode((string)$response->getBody());

        $this->assertSame(400, $response->getStatusCode());
        $this->assertSame('Body listDisplay is empty or not an array', $responseBody->errors);
    }

    public function testCannotUpdateAdminFoldersIfSubInfosIsEmpty()
    {
        $configurationController = new ConfigurationController();
        $data = [
            "listDisplay" => [
                "subInfos"        => [],
                "templateColumns" => 2
            ]
        ];

        $fullRequest = $this->createRequestWithBody('PUT', $data);

        $response     = $configurationController->update($fullRequest, new Response(), ['privilege' => 'admin_folders']);
        $responseBody = json_decode((string)$response->getBody());

        $this->assertSame(400, $response->getStatusCode());
        $this->assertSame('Body listDisplay[subInfos] is not set or not an array', $responseBody->errors);
    }

    public function testCannotUpdateAdminFoldersIfTemplateColumnsIsEmpty()
    {
        $configurationController = new ConfigurationController();
        $data = [
            "listDisplay" => [
                "subInfos"        => [
                    [
                        "icon"       => "fa-traffic-light",
                        "label"      => "Priorité",
                        "value"      => "getPriority",
                        "sample"     => "Urgent",
                        "cssClasses" => ["align_leftData"]
                    ],
                    [
                        "icon"       => "fa-sitemap",
                        "label"      => "Attributaire (entité traitante)",
                        "value"      => "getAssignee",
                        "sample"     => "Barbara BAIN a(Pôle Jeunesse et Sport)",
                        "cssClasses" => ["align_leftData"]
                    ]
                ]
            ]
        ];

        $fullRequest = $this->createRequestWithBody('PUT', $data);

        $response     = $configurationController->update($fullRequest, new Response(), ['privilege' => 'admin_folders']);
        $responseBody = json_decode((string)$response->getBody());

        $this->assertSame(400, $response->getStatusCode());
        $this->assertSame('Body listDisplay[templateColumns] is not set or not an integer', $responseBody->errors);
    }

    public function testCannotUpdateAdminFoldersIfValueIsEmpty()
    {
        $configurationController = new ConfigurationController();
        $data = [
            "listDisplay" => [
                "subInfos"        => [
                    [
                        "icon"       => "fa-traffic-light",
                        "label"      => "Priorité",
                        "sample"     => "Urgent",
                        "cssClasses" => ["align_leftData"]
                    ],
                    [
                        "icon"       => "fa-sitemap",
                        "label"      => "Attributaire (entité traitante)",
                        "value"      => "getAssignee",
                        "sample"     => "Barbara BAIN a(Pôle Jeunesse et Sport)",
                        "cssClasses" => ["align_leftData"]
                    ]
                ],
                "templateColumns" => 2
            ]
        ];

        $fullRequest = $this->createRequestWithBody('PUT', $data);

        $response     = $configurationController->update($fullRequest, new Response(), ['privilege' => 'admin_folders']);
        $responseBody = json_decode((string)$response->getBody());

        $this->assertSame(400, $response->getStatusCode());
        $this->assertSame('Body listDisplay[subInfos][value] is empty or not a string', $responseBody->errors);
    }

    public function testCannotUpdateAdminFoldersIfCssClassesIsEmpty()
    {
        $configurationController = new ConfigurationController();
        $data = [
            "listDisplay" => [
                "subInfos"        => [
                    [
                        "icon"       => "fa-traffic-light",
                        "label"      => "Priorité",
                        "value"      => "getPriority",
                        "sample"     => "Urgent"
                    ],
                    [
                        "icon"       => "fa-sitemap",
                        "label"      => "Attributaire (entité traitante)",
                        "value"      => "getAssignee",
                        "sample"     => "Barbara BAIN a(Pôle Jeunesse et Sport)",
                        "cssClasses" => ["align_leftData"]
                    ]
                ],
                "templateColumns" => 2
            ]
        ];

        $fullRequest = $this->createRequestWithBody('PUT', $data);

        $response     = $configurationController->update($fullRequest, new Response(), ['privilege' => 'admin_folders']);
        $responseBody = json_decode((string)$response->getBody());

        $this->assertSame(400, $response->getStatusCode());
        $this->assertSame('Body listDisplay[subInfos][cssClasses] is not set or not an array', $responseBody->errors);
    }
}
