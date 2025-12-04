<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Retrieve Nature Details By Id Test class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\ExternalSignatureBook\Application\Ixbus;

use MaarchCourrier\Core\Domain\CurlError;
use MaarchCourrier\ExternalSignatureBook\Application\Ixbus\RetrieveConfig;
use MaarchCourrier\ExternalSignatureBook\Application\Ixbus\RetrieveNatureDetailsById;
use MaarchCourrier\ExternalSignatureBook\Domain\ExternalSignatureBookType;
use MaarchCourrier\ExternalSignatureBook\Domain\Ixbus\Problem\CouldNotGetIxbusEditorUsersFromNatureApiServiceProblem;
use MaarchCourrier\ExternalSignatureBook\Domain\Ixbus\Problem\CouldNotGetIxbusNatureInfoFromApiServiceProblem;
use MaarchCourrier\Tests\Unit\ExternalSignatureBook\Mock\ExternalSignatureBookConfigServiceMock;
use MaarchCourrier\Tests\Unit\ExternalSignatureBook\Mock\Ixbus\IxbusApiServiceMock;
use PHPUnit\Framework\TestCase;

class RetrieveNatureDetailsByIdTest extends TestCase
{
    public ExternalSignatureBookConfigServiceMock $externalSignatureBookConfigServiceMock;
    public RetrieveConfig $retrieveConfig;
    public IxbusApiServiceMock $apiService;
    public RetrieveNatureDetailsById $retrieveNatureDetailsById;

    protected function setUp(): void
    {
        $this->externalSignatureBookConfigServiceMock = new ExternalSignatureBookConfigServiceMock();
        $this->externalSignatureBookConfigServiceMock->useConfig = ExternalSignatureBookType::IXBUS;
        $this->retrieveConfig = new RetrieveConfig(
            $this->externalSignatureBookConfigServiceMock
        );
        $this->apiService = new IxbusApiServiceMock();
        $this->retrieveNatureDetailsById = new RetrieveNatureDetailsById(
            $this->retrieveConfig,
            $this->apiService
        );
    }

    public function provideInstances(): array
    {
        return [
            'using the old config format' => [
                'instanceId' => null
            ],
            'using the new config format' => [
                'instanceId' => 'instance-1'
            ]
        ];
    }

    /**
     * @dataProvider provideInstances
     */
    public function testCouldNotGetNatureByIdFromAnApiErrorExpectProblem(?string $instanceId): void
    {
        $this->apiService->returnErrorInGetNatureById = true;
        $curlError = (new CurlError())
            ->setCode(400)
            ->setMessage('Error in getNatureById');
        $this->expectExceptionObject(new CouldNotGetIxbusNatureInfoFromApiServiceProblem($curlError, 'nature1'));
        $this->retrieveNatureDetailsById->get($instanceId, 'nature1');
    }

    /**
     * @dataProvider provideInstances
     */
    public function testCouldNotGetEditorUsersFromAnApiErrorExpectProblem(?string $instanceId): void
    {
        $this->apiService->returnErrorInGetEditorUsersFromNatureById = true;
        $curlError = (new CurlError())
            ->setCode(400)
            ->setMessage('Error in getEditorUsersFromNatureById');
        $this->expectExceptionObject(new CouldNotGetIxbusEditorUsersFromNatureApiServiceProblem($curlError, 'nature1'));
        $this->retrieveNatureDetailsById->get($instanceId, 'nature1');
    }

    /**
     * @dataProvider provideInstances
     */
    public function testCanGetNatureDetailsFromApiExpectNoProblems(?string $instanceId): void
    {
        $result = $this->retrieveNatureDetailsById->get($instanceId, 'nature1');
        $this->assertNotEmpty($result);

        $this->assertArrayHasKey('messageModels', $result);
        $this->assertNotEmpty($result['messageModels']);
        $this->assertTrue(count($result['messageModels']) > 0);
        $this->assertArrayNotHasKey('etapes', $result['messageModels'][0]);
        $this->assertArrayNotHasKey('options', $result['messageModels'][0]);
        $this->assertArrayHasKey('label', $result['messageModels'][0]);
        $this->assertSame('Test Nature Label 1', $result['messageModels'][0]['label']);
        $this->assertArrayHasKey('users', $result);
        $this->assertNotEmpty($result['users']);
        $this->assertTrue(count($result['users']) > 0);
        $this->assertArrayHasKey('label', $result['users'][0]);
        $this->assertSame('User 1', $result['users'][0]['label']);

    }
}
