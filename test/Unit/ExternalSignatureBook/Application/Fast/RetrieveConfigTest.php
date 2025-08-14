<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See the LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 * @brief Retrieve Config Test class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\ExternalSignatureBook\Application\Fast;

use MaarchCourrier\ExternalSignatureBook\Application\Fast\RetrieveConfig;
use MaarchCourrier\ExternalSignatureBook\Domain\ExternalSignatureBookType;
use MaarchCourrier\ExternalSignatureBook\Domain\Fast\Port\FastParapheurConfigInterface;
use MaarchCourrier\ExternalSignatureBook\Domain\Problem\ExternalSignatureBookConfigurationFileMissingOrEmptyProblem;
use MaarchCourrier\ExternalSignatureBook\Domain\Problem\ExternalSignatureBookFailedToGetConfigurationOfIdProblem;
use MaarchCourrier\Tests\Unit\ExternalSignatureBook\Mock\ExternalSignatureBookConfigServiceMock;
use PHPUnit\Framework\TestCase;

class RetrieveConfigTest extends TestCase
{
    private ExternalSignatureBookConfigServiceMock $externalSignatureBookConfigServiceMock;
    private RetrieveConfig $retrieveConfig;

    protected function setUp(): void
    {
        $this->externalSignatureBookConfigServiceMock = new ExternalSignatureBookConfigServiceMock();
        $this->externalSignatureBookConfigServiceMock->useConfig = ExternalSignatureBookType::FAST;
        $this->retrieveConfig = new RetrieveConfig($this->externalSignatureBookConfigServiceMock);
    }

    public function testCouldNotFindExternalSignatureBookConfigFileExpectProblem(): void
    {
        $this->externalSignatureBookConfigServiceMock->doesExternalConfigFileExist = false;
        $this->expectExceptionObject(new ExternalSignatureBookConfigurationFileMissingOrEmptyProblem());
        $this->retrieveConfig->get();
    }

    public function testCouldNotFindFastParapheurExternalSignatureBookConfigExpectProblem(): void
    {
        $this->externalSignatureBookConfigServiceMock->doesExternalSignatureBookConfigExist = false;
        $this->expectExceptionObject(
            new ExternalSignatureBookFailedToGetConfigurationOfIdProblem(ExternalSignatureBookType::FAST->value)
        );
        $this->retrieveConfig->get();
    }

    public function testCanGetNotIntegratedConfiguration(): void
    {
        $this->externalSignatureBookConfigServiceMock->isFastIntegrated = false;
        $config = $this->retrieveConfig->get();

        $this->assertNotEmpty($config);
        $this->assertInstanceOf(FastParapheurConfigInterface::class, $config);

        $this->assertIsBool($config->isEnabled());
        $this->assertNotEmpty($config->getSubscriberId());
        $this->assertFalse($config->isIntegratedWorkflow());
        $this->assertIsBool($config->isOptionOtp());
        $this->assertIsArray($config->getSignatureModes());
        $this->assertEmpty($config->getSignatureModes());
        $this->assertIsArray($config->getWorkflowTypes());
        $this->assertEmpty($config->getWorkflowTypes());
        $this->assertNotEmpty($config->getUrl());
        $this->assertNotEmpty($config->getCertPath());
        $this->assertIsString($config->getCertPass());
        $this->assertNotEmpty($config->getCertType());
        $this->assertNotEmpty($config->getValidatedState());
        $this->assertNotEmpty($config->getRefusedState());
        $this->assertNotEmpty($config->getValidatedVisaState());
        $this->assertNotEmpty($config->getRefusedVisaState());
    }

    public function testCanGetIntegratedConfiguration(): void
    {
        $config = $this->retrieveConfig->get();

        $this->assertNotEmpty($config);
        $this->assertInstanceOf(FastParapheurConfigInterface::class, $config);

        $this->assertIsBool($config->isEnabled());
        $this->assertNotEmpty($config->getSubscriberId());
        $this->assertTrue($config->isIntegratedWorkflow());
        $this->assertIsBool($config->isOptionOtp());
        $this->assertIsArray($config->getSignatureModes());
        $this->assertNotEmpty($config->getSignatureModes());
        $this->assertArrayHasKey('id', $config->getSignatureModes()[0]);
        $this->assertArrayHasKey('label', $config->getSignatureModes()[0]);
        $this->assertIsArray($config->getWorkflowTypes());
        $this->assertNotEmpty($config->getWorkflowTypes());
        $this->assertArrayHasKey('id', $config->getWorkflowTypes()[0]);
        $this->assertArrayHasKey('label', $config->getWorkflowTypes()[0]);
        $this->assertNotEmpty($config->getUrl());
        $this->assertNotEmpty($config->getCertPath());
        $this->assertIsString($config->getCertPass());
        $this->assertNotEmpty($config->getCertType());
        $this->assertNotEmpty($config->getValidatedState());
        $this->assertNotEmpty($config->getRefusedState());
        $this->assertNotEmpty($config->getValidatedVisaState());
        $this->assertNotEmpty($config->getRefusedVisaState());
    }
}