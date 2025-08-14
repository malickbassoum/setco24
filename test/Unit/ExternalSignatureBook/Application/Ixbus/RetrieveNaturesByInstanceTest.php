<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Retrieve Natures Test class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\ExternalSignatureBook\Application\Ixbus;

use MaarchCourrier\Core\Domain\CurlError;
use MaarchCourrier\ExternalSignatureBook\Application\Ixbus\RetrieveConfig;
use MaarchCourrier\ExternalSignatureBook\Application\Ixbus\RetrieveNaturesByInstance;
use MaarchCourrier\ExternalSignatureBook\Domain\ExternalSignatureBookType;
use MaarchCourrier\ExternalSignatureBook\Domain\Ixbus\Problem\CouldNotGetIxbusNaturesFromApiServiceProblem;
use MaarchCourrier\ExternalSignatureBook\Domain\Ixbus\Problem\IxbusInstanceIdIsNotDefinedProblem;
use MaarchCourrier\Tests\Unit\ExternalSignatureBook\Mock\ExternalSignatureBookConfigServiceMock;
use MaarchCourrier\Tests\Unit\ExternalSignatureBook\Mock\Ixbus\IxbusApiServiceMock;
use PHPUnit\Framework\TestCase;

class RetrieveNaturesByInstanceTest extends TestCase
{
    public ExternalSignatureBookConfigServiceMock $externalSignatureBookConfigServiceMock;
    public RetrieveConfig $retrieveConfig;
    public IxbusApiServiceMock $apiService;
    public RetrieveNaturesByInstance $retrieveNatures;

    protected function setUp(): void
    {
        $this->externalSignatureBookConfigServiceMock = new ExternalSignatureBookConfigServiceMock();
        $this->externalSignatureBookConfigServiceMock->useConfig = ExternalSignatureBookType::IXBUS;
        $this->retrieveConfig = new RetrieveConfig(
            $this->externalSignatureBookConfigServiceMock
        );
        $this->apiService = new IxbusApiServiceMock();

        $this->retrieveNatures = new RetrieveNaturesByInstance(
            $this->retrieveConfig,
            $this->apiService
        );
    }

    public function provideInstanceIds(): array
    {
        return [
            'instanceId is null' => [
                'instanceId' => null,
            ],
            'instanceId is empty' => [
                'instanceId' => '',
            ]
        ];
    }

    /**
     * @dataProvider provideInstanceIds
     */
    public function testCannotGetNaturesFromAnUndefinedInstanceIdExpectProblem(?string $instanceId): void
    {
        $this->expectExceptionObject(new IxbusInstanceIdIsNotDefinedProblem());
        $this->retrieveNatures->getNatures($instanceId);
    }

    public function testCouldNotGetNaturesFromAnApiErrorExpectProblem(): void
    {
        $this->apiService->returnErrorInGetNatures = true;
        $curlError = (new CurlError())
            ->setCode(400)
            ->setMessage('Error in getNature');
        $this->expectExceptionObject(new CouldNotGetIxbusNaturesFromApiServiceProblem($curlError));
        $this->retrieveNatures->getNatures('instance-1');
    }

    public function testCanGetNaturesExpectNoProblems(): void
    {
        $result = $this->retrieveNatures->getNatures('instance-1');
        $this->assertIsArray($result);
        $this->assertNotEmpty($result);
        $this->assertArrayHasKey('identifiant', $result[0]);
        $this->assertArrayHasKey('nom', $result[0]);
    }
}
