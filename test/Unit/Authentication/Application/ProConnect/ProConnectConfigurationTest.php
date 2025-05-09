<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Fetch ProConnect Configuration Test class
 * @author dev@maarch.org
 */

namespace Authentication\Application\ProConnect;

use MaarchCourrier\Authentication\Application\ProConnect\ProConnectConfiguration;
use MaarchCourrier\Authentication\Domain\ProConnect\Problem\ProConnectConfigNotFoundProblem;
use MaarchCourrier\Authentication\Domain\ProConnect\Problem\ProConnectIsDisabledProblem;
use MaarchCourrier\Tests\Unit\Core\Mock\ConfigurationRepositoryMock;
use PHPUnit\Framework\TestCase;

class ProConnectConfigurationTest extends TestCase
{
    public ConfigurationRepositoryMock $configurationRepositoryMock;
    public ProConnectConfiguration $proConnectConfiguration;

    public function setUp(): void
    {
        $this->configurationRepositoryMock = new ConfigurationRepositoryMock();
        $this->proConnectConfiguration = new ProConnectConfiguration($this->configurationRepositoryMock);
    }

    /**
     * @return void
     * @throws ProConnectConfigNotFoundProblem
     * @throws ProConnectIsDisabledProblem
     */
    public function testCannotFetchProConnectConfigurationWhenNoConfigurationIsDefined(): void
    {
        $this->configurationRepositoryMock->doesExist = false;
        $this->expectException(ProConnectConfigNotFoundProblem::class);
        $this->proConnectConfiguration->getProConnectConfiguration();
    }

    /**
     * @return void
     * @throws ProConnectConfigNotFoundProblem
     * @throws ProConnectIsDisabledProblem
     */
    public function testCannotFetchProConnectConfigurationWhenIsDisabled(): void
    {
        $this->configurationRepositoryMock->doesExist = true;
        $this->configurationRepositoryMock->configurationValue = ['enabled' => false];
        $this->expectException(ProConnectIsDisabledProblem::class);
        $this->proConnectConfiguration->getProConnectConfiguration();
    }

    /**
     * @return void
     * @throws ProConnectConfigNotFoundProblem
     * @throws ProConnectIsDisabledProblem
     */
    public function testFetchProConnectConfiguration(): void
    {
        $this->configurationRepositoryMock->configurationValue = [
            'enabled'      => true,
            'url'          => 'fca.integ01.dev-agentconnect.fr',
            'clientId'     => 'testClientId',
            'clientSecret' => 'testClientSecret'
        ];

        $config = $this->proConnectConfiguration->getProConnectConfiguration();

        $this->assertNotEmpty($config);
        $this->assertIsArray($config);
        $this->assertArrayHasKey('enabled', $config);
        $this->assertIsBool($config['enabled']);
        $this->assertTrue($config['enabled']);
        $this->assertArrayHasKey('connectionUrl', $config);
        $this->assertIsString($config['connectionUrl']);
        $this->assertSame($this->configurationRepositoryMock->configurationValue['url'], $config['connectionUrl']);
        $this->assertArrayHasKey('clientId', $config);
        $this->assertIsString($config['clientId']);
        $this->assertSame($this->configurationRepositoryMock->configurationValue['clientId'], $config['clientId']);
        $this->assertArrayHasKey('clientSecret', $config);
        $this->assertIsString($config['clientSecret']);
        $this->assertSame(
            $this->configurationRepositoryMock->configurationValue['clientSecret'],
            $config['clientSecret']
        );
    }
}
