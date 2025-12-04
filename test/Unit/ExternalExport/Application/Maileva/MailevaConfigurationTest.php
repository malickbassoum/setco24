<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Fetch Maileva Configuration Test class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\ExternalExport\Application\Maileva;

use MaarchCourrier\ExternalExport\Application\Maileva\MailevaConfiguration;
use MaarchCourrier\ExternalExport\Domain\Maileva\Problem\MailevaConfigNotFoundProblem;
use MaarchCourrier\ExternalExport\Domain\Maileva\Problem\MailevaIsDisabledProblem;
use MaarchCourrier\Tests\Unit\Core\Mock\ConfigurationRepositoryMock;
use PHPUnit\Framework\TestCase;

class MailevaConfigurationTest extends TestCase
{
    public ConfigurationRepositoryMock $configurationRepositoryMock;
    public MailevaConfiguration $mailevaConfiguration;

    /**
     * @return void
     */
    public function setUp(): void
    {
        $this->configurationRepositoryMock = new ConfigurationRepositoryMock();
        $this->mailevaConfiguration = new MailevaConfiguration($this->configurationRepositoryMock);
    }

    /**
     * @return void
     * @throws MailevaConfigNotFoundProblem
     * @throws MailevaIsDisabledProblem
     */
    public function testCannotFetchMailevaConfigurationWhenNoConfigurationIsDefined(): void
    {
        $this->configurationRepositoryMock->doesExist = false;
        $this->expectExceptionObject(new MailevaConfigNotFoundProblem());
        $this->mailevaConfiguration->getMailevaConfiguration();
    }

    /**
     * @return void
     * @throws MailevaConfigNotFoundProblem
     * @throws MailevaIsDisabledProblem
     */
    public function testCannotFetchMailevaConfigurationWhenIsDisabled(): void
    {
        $this->configurationRepositoryMock->configurationValue = ['enabled' => false];
        $this->expectExceptionObject(new MailevaIsDisabledProblem());
        $this->mailevaConfiguration->getMailevaConfiguration();
    }

    /**
     * @return void
     * @throws MailevaConfigNotFoundProblem
     * @throws MailevaIsDisabledProblem
     */
    public function testFetchMailevaConfiguration(): void
    {
        $this->configurationRepositoryMock->configurationValue = [
            'enabled' => true,
            'authUri' => 'http://uri.auth',
            'uri'     => 'https://api.maileva.com'
        ];

        $config = $this->mailevaConfiguration->getMailevaConfiguration();

        $this->assertNotEmpty($config);
        $this->assertIsArray($config);
        $this->assertArrayHasKey('enabled', $config);
        $this->assertIsBool($config['enabled']);
        $this->assertTrue($config['enabled']);
        $this->assertArrayHasKey('connectionUri', $config);
        $this->assertIsString($config['connectionUri']);
        $this->assertArrayHasKey('uri', $config);
        $this->assertIsString($config['uri']);
        $this->assertArrayHasKey('clientId', $config);
        $this->assertIsString($config['clientId']);
        $this->assertArrayHasKey('clientSecret', $config);
        $this->assertIsString($config['clientSecret']);
    }
}
