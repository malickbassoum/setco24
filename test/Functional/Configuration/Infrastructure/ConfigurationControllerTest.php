<?php

namespace Configuration\Infrastructure;

use Configuration\controllers\ConfigurationController;
use Exception;
use MaarchCourrier\Tests\CourrierTestCase;
use SrcCore\http\Response;
use SrcCore\models\DatabaseModel;

class ConfigurationControllerTest extends CourrierTestCase
{
    private static ?array $configurationProconnectBeforeTest = [];
    private static int $idSeqConfigBeforeTest = 0;

    /**
     * @return void
     * @throws Exception
     */
    public static function setUpBeforeClass(): void
    {
        self::$idSeqConfigBeforeTest = DatabaseModel::getNextSequenceValue(['sequenceId' => 'configurations_id_seq']) - 1;

        self::$configurationProconnectBeforeTest = DatabaseModel::select([
            'select' => ['*'],
            'table'  => ['configurations'],
            'where'  => ['privilege = ?'],
            'data'   => ['admin_proconnect']
        ])[0];

        if (!empty(self::$configurationProconnectBeforeTest)) {
            DatabaseModel::delete([
                'table' => 'configurations',
                'where' => ['privilege = ?'],
                'data'  => ['admin_proconnect']
            ]);
        }
    }

    /**
     * @return void
     * @throws Exception
     */
    public static function tearDownAfterClass(): void
    {
        DatabaseModel::updateSequence(['id' => 'configurations_id_seq', 'value' => self::$idSeqConfigBeforeTest]);

        if (!empty(self::$configurationProconnectBeforeTest)) {
            DatabaseModel::insert([
                'table'         => 'configurations',
                'columnsValues' => [
                    'id'        => self::$configurationProconnectBeforeTest['id'],
                    'privilege' => self::$configurationProconnectBeforeTest['privilege'],
                    'value'     => self::$configurationProconnectBeforeTest['value']
                ]
            ]);
        }
    }

    /**
     * @return void
     */
    protected function setUp(): void
    {
        $this->connectAsUser('superadmin');
        $this->connectedUser = $GLOBALS['id'];
    }

    /**
     * @return void
     * @throws Exception
     */
    protected function tearDown(): void
    {
        DatabaseModel::delete([
            'table' => 'configurations',
            'where' => ['privilege = ?'],
            'data'  => ['admin_proconnect']
        ]);
    }

    /**
     * Test that the ConfigurationController can retrieve an empty Proconnect configuration if it does not exist
     *
     * @return void
     * @throws Exception
     */
    public function testCanGetEmptyProconnectConfigurationIfNotExists(): void
    {
        $configurationController = new ConfigurationController();
        $request = $this->createRequest('GET');

        $response = $configurationController->getByPrivilege($request, new Response(), ['privilege' => 'admin_proconnect']);
        $responseBody = json_decode((string)$response->getBody());

        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame('admin_proconnect', $responseBody->configuration->privilege);
        $this->assertNull($responseBody->configuration->value);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCanUpdateProconnectConfigurationEmptyAndDisabled(): void
    {
        $configurationController = new ConfigurationController();

        $args = [
            'url'          => '',
            'clientId'     => '',
            'clientSecret' => '',
            'enabled'      => false
        ];
        $fullRequest = $this->createRequestWithBody('PUT', $args);
        $response = $configurationController->update($fullRequest, new Response(), ['privilege' => 'admin_proconnect']);
        $responseBody = json_decode((string)$response->getBody());

        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame('success', $responseBody->success);
    }

    /**
     * Test that the Proconnect configuration cannot be updated if the enabled parameter is not set.
     *
     * @return void
     * @throws Exception
     */
    public function testCannotUpdateProconnectConfigurationIfEnabledParamIsNotSet(): void
    {
        $configurationController = new ConfigurationController();

        $args = [
            'url'          => '',
            'clientId'     => '',
            'clientSecret' => ''
        ];
        $fullRequest = $this->createRequestWithBody('PUT', $args);
        $response = $configurationController->update($fullRequest, new Response(), ['privilege' => 'admin_proconnect']);
        $responseBody = json_decode((string)$response->getBody());

        $this->assertSame(400, $response->getStatusCode());
        $this->assertSame('Body enabled is not set or not a boolean', $responseBody->errors);
    }

    /**
     * Test case to verify that proconnect configuration cannot be updated when url is empty and proconnect is enabled
     *
     * @return void
     * @throws Exception
     */
    public function testCannotUpdateProconnectConfigurationEmptyAndEnabled(): void
    {
        $configurationController = new ConfigurationController();

        $args = [
            'url'          => '',
            'clientId'     => '',
            'clientSecret' => '',
            'enabled'      => true
        ];
        $fullRequest = $this->createRequestWithBody('PUT', $args);
        $response = $configurationController->update($fullRequest, new Response(), ['privilege' => 'admin_proconnect']);
        $responseBody = json_decode((string)$response->getBody());

        $this->assertSame(400, $response->getStatusCode());
        $this->assertSame('Body url is empty or not a string', $responseBody->errors);
    }

    /**
     * Test that updating Proconnect configuration fails if URL is set and Client ID is empty.
     *
     * @return void
     * @throws Exception
     */
    public function testCannotUpdateProconnectConfigurationIdUrlIsSetAndClientIdEmpty(): void
    {
        $configurationController = new ConfigurationController();

        $args = [
            'url'          => 'test.toto.fr',
            'clientId'     => '',
            'clientSecret' => 'newClientSecret',
            'enabled'      => true
        ];
        $fullRequest = $this->createRequestWithBody('PUT', $args);
        $response = $configurationController->update($fullRequest, new Response(), ['privilege' => 'admin_proconnect']);
        $responseBody = json_decode((string)$response->getBody());

        $this->assertSame(400, $response->getStatusCode());
        $this->assertSame('Body clientId is empty or not a string', $responseBody->errors);
    }

    /**
     * Test that updating Proconnect configuration fails if URL is set and Client Secret is empty.
     *
     * @return void
     * @throws Exception
     */
    public function testCannotUpdateProconnectConfigurationIdUrlIsSetAndClientSecretEmpty(): void
    {
        $configurationController = new ConfigurationController();

        $args = [
            'url'          => 'test.toto.fr',
            'clientId'     => 'newClientId',
            'clientSecret' => '',
            'enabled'      => true
        ];
        $fullRequest = $this->createRequestWithBody('PUT', $args);
        $response = $configurationController->update($fullRequest, new Response(), ['privilege' => 'admin_proconnect']);
        $responseBody = json_decode((string)$response->getBody());

        $this->assertSame(400, $response->getStatusCode());
        $this->assertSame('Body clientSecret is empty or not a string', $responseBody->errors);
    }

    /**
     * Test that updating and getting Proconnect configuration succeeds if all parameters are set.
     *
     * @return void
     * @throws Exception
     */
    public function testCanUpdateAndGetProconnectConfigurationIfAllParamsAreSet(): void
    {
        $configurationController = new ConfigurationController();

        $args = [
            'url'          => 'test.toto.fr',
            'clientId'     => 'newClientId',
            'clientSecret' => 'newClientSecret',
            'enabled'      => true
        ];
        $fullRequest = $this->createRequestWithBody('PUT', $args);
        $response = $configurationController->update($fullRequest, new Response(), ['privilege' => 'admin_proconnect']);
        $responseBody = json_decode((string)$response->getBody());

        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame('success', $responseBody->success);


        $request = $this->createRequest('GET');

        $response = $configurationController->getByPrivilege($request, new Response(), ['privilege' => 'admin_proconnect']);
        $responseBody = json_decode((string)$response->getBody());

        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame('admin_proconnect', $responseBody->configuration->privilege);
        $this->assertSame('test.toto.fr', $responseBody->configuration->value->url);
        $this->assertSame('newClientId', $responseBody->configuration->value->clientId);
        $this->assertSame('newClientSecret', $responseBody->configuration->value->clientSecret);
        $this->assertTrue($responseBody->configuration->value->enabled);
    }
}
