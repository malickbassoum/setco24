<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Retrive Ixbus Config Test class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\ExternalSignatureBook\Application\Ixbus;

use MaarchCourrier\ExternalSignatureBook\Application\Ixbus\RetrieveConfig;
use MaarchCourrier\ExternalSignatureBook\Domain\ExternalSignatureBookType;
use MaarchCourrier\ExternalSignatureBook\Domain\Ixbus\IxbusInstanceConfig;
use MaarchCourrier\ExternalSignatureBook\Domain\Ixbus\Port\IxbusConfigInterface;
use MaarchCourrier\ExternalSignatureBook\Domain\Ixbus\Problem\IxbusMissingAttributeConfigProblem;
use MaarchCourrier\ExternalSignatureBook\Domain\Problem\ExternalSignatureBookConfigurationFileMissingOrEmptyProblem;
use MaarchCourrier\ExternalSignatureBook\Domain\Problem\ExternalSignatureBookFailedToGetConfigurationOfIdProblem;
use MaarchCourrier\Tests\Unit\ExternalSignatureBook\Mock\ExternalSignatureBookConfigServiceMock;
use PHPUnit\Framework\TestCase;

class RetrieveConfigTest extends TestCase
{
    public ExternalSignatureBookConfigServiceMock $externalSignatureBookConfigServiceMock;
    public RetrieveConfig $retrieveConfig;

    protected function setUp(): void
    {
        $this->externalSignatureBookConfigServiceMock = new ExternalSignatureBookConfigServiceMock();
        $this->retrieveConfig = new RetrieveConfig(
            $this->externalSignatureBookConfigServiceMock
        );
    }

    public function testCouldNotFindExternalSignatureBookConfigFileExpectProblem(): void
    {
        $this->externalSignatureBookConfigServiceMock->doesExternalConfigFileExist = false;
        $this->expectExceptionObject(new ExternalSignatureBookConfigurationFileMissingOrEmptyProblem());
        $this->retrieveConfig->get();
    }

    public function testCouldNotFindIxbusExternalSignatureBookConfigExpectProblem(): void
    {
        $this->externalSignatureBookConfigServiceMock->doesExternalSignatureBookConfigExist = false;
        $this->expectExceptionObject(
            new ExternalSignatureBookFailedToGetConfigurationOfIdProblem(ExternalSignatureBookType::IXBUS->value)
        );
        $this->retrieveConfig->get();
    }

    public function testCanGetConfigurationFromOldFormat(): void
    {
        $this->externalSignatureBookConfigServiceMock->useIxbusConfig = false;
        $this->externalSignatureBookConfigServiceMock->useOldIxbusConfig = true;

        $config = $this->retrieveConfig->get();

        $this->assertNotEmpty($config);
        $this->assertInstanceOf(IxbusConfigInterface::class, $config);
        $this->assertNotEmpty($config->getId());
        $this->assertNotEmpty($config->getTokenAPI());
        $this->assertNotEmpty($config->getUrl());
        $this->assertIsBool($config->isOptionSendOfficeDocument());
        $this->assertEmpty($config->getInstances());
    }

    public function testBothConfigFormatExpectToGetNewConfigFormat(): void
    {
        $this->externalSignatureBookConfigServiceMock->useIxbusConfig = true;
        $this->externalSignatureBookConfigServiceMock->useOldIxbusConfig = true;

        $config = $this->retrieveConfig->get();

        $this->assertNotEmpty($config);
        $this->assertInstanceOf(IxbusConfigInterface::class, $config);

        $this->assertNotEmpty($config->getId());
        $this->assertEmpty($config->getTokenAPI());
        $this->assertEmpty($config->getUrl());
        $this->assertIsBool($config->isOptionSendOfficeDocument());
        $this->assertNotEmpty($config->getInstances());

        $this->assertGreaterThan(0, $config->getInstances());
        $this->assertNotEmpty($config->getInstances()[0]->getId());
        $this->assertNotEmpty($config->getInstances()[0]->getLabel());
        $this->assertNotEmpty($config->getInstances()[0]->getTokenAPI());
        $this->assertNotEmpty($config->getInstances()[0]->getUrl());
        $this->assertIsBool($config->getInstances()[0]->isOptionSendOfficeDocument());
    }

    public function testCannotGetInstanceConfigFromNewFormatExpectProblem(): void
    {
        $this->externalSignatureBookConfigServiceMock->doesIxbusConfigHasInstances = false;
        $this->expectExceptionObject(new IxbusMissingAttributeConfigProblem('instances'));
        $this->retrieveConfig->get();
    }

    public function testCanGetConfiguration(): void
    {
        $config = $this->retrieveConfig->get();

        $this->assertNotEmpty($config);
        $this->assertInstanceOf(IxbusConfigInterface::class, $config);

        $this->assertNotEmpty($config->getId());
        $this->assertEmpty($config->getTokenAPI());
        $this->assertEmpty($config->getUrl());
        $this->assertIsBool($config->isOptionSendOfficeDocument());
        $this->assertNotEmpty($config->getInstances());

        $this->assertGreaterThan(0, $config->getInstances());
        $this->assertNotEmpty($config->getInstances()[0]->getId());
        $this->assertNotEmpty($config->getInstances()[0]->getLabel());
        $this->assertNotEmpty($config->getInstances()[0]->getTokenAPI());
        $this->assertNotEmpty($config->getInstances()[0]->getUrl());
        $this->assertIsBool($config->getInstances()[0]->isOptionSendOfficeDocument());
    }

    public function testCannotGetConfigFromAnInstanceWithNullAsParameter(): void
    {
        $config = $this->retrieveConfig->getByInstance(null);

        $this->assertNotEmpty($config);
        $this->assertInstanceOf(IxbusConfigInterface::class, $config);

        $this->assertNotEmpty($config->getId());
        $this->assertEmpty($config->getTokenAPI());
        $this->assertEmpty($config->getUrl());
        $this->assertIsBool($config->isOptionSendOfficeDocument());
        $this->assertNotEmpty($config->getInstances());

        $this->assertGreaterThan(0, $config->getInstances());
        $this->assertNotEmpty($config->getInstances()[0]->getId());
        $this->assertNotEmpty($config->getInstances()[0]->getLabel());
        $this->assertNotEmpty($config->getInstances()[0]->getTokenAPI());
        $this->assertNotEmpty($config->getInstances()[0]->getUrl());
        $this->assertIsBool($config->getInstances()[0]->isOptionSendOfficeDocument());
    }

    public function testCanGetConfigFromAnInstanceExpectCommonConfig(): void
    {
        $config = $this->retrieveConfig->getByInstance('instance-1');

        $this->assertNotEmpty($config);
        $this->assertInstanceOf(IxbusInstanceConfig::class, $config);

        $this->assertNotEmpty($config->getId());
        $this->assertNotEmpty($config->getLabel());
        $this->assertNotEmpty($config->getTokenAPI());
        $this->assertNotEmpty($config->getUrl());
        $this->assertIsBool($config->isOptionSendOfficeDocument());
    }
}
