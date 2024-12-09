<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Retrieve Plugins Licenses Test class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\Core\Application\Plugin;

use MaarchCourrier\Core\Application\Plugin\RetrievePluginLicense;
use MaarchCourrier\Core\Domain\Plugin\Problem\CouldNotFindPluginLicenseProblem;
use MaarchCourrier\Core\Domain\Plugin\Problem\CouldNotFindPluginProblem;
use MaarchCourrier\Core\Domain\Problem\ParameterStringCanNotBeEmptyProblem;
use MaarchCourrier\Tests\Unit\Core\Mock\Plugin\PluginsManagerServiceMock;
use PHPUnit\Framework\TestCase;

class RetrievePluginLicenseTest extends TestCase
{
    public PluginsManagerServiceMock $pluginsManagerService;
    public RetrievePluginLicense $retrievePluginLicense;

    protected function setUp(): void
    {
        $this->pluginsManagerService = new PluginsManagerServiceMock();
        $this->retrievePluginLicense = new RetrievePluginLicense(
            $this->pluginsManagerService
        );
    }

    public function testCannotGetPluginsLicenseWithoutProvidingPluginNameExpectProblem(): void
    {
        $this->expectExceptionObject(new ParameterStringCanNotBeEmptyProblem('pluginName'));
        $this->retrievePluginLicense->get('');
    }

    public function testCanGetAllPluginsLicenseIfNoPluginNameIsProvided(): void
    {
        $licenses = $this->retrievePluginLicense->get();

        var_dump($licenses);

        $this->assertIsArray($licenses);
        $this->assertArrayHasKey('test-1', $licenses);
        $this->assertArrayHasKey('test-2', $licenses);
    }

    public function testCannotGetPluginLicenseIfPluginNotFoundExpectProblem(): void
    {
        $this->expectException(CouldNotFindPluginProblem::class);
        $this->retrievePluginLicense->get('non-existent-plugin');
    }

    public function testCannotGetPluginLicenseIfPluginHasNoLicenseExpectProblem (): void
    {
        $this->expectException(CouldNotFindPluginLicenseProblem::class);
        $this->retrievePluginLicense->get('test-3');
    }

    public function testCanGetPluginLicenseIfPluginHasALicense (): void
    {
        $license = $this->retrievePluginLicense->get('test-1');
        $this->assertIsString($license);
        $this->assertNotEmpty($license);
        $this->assertEquals('key Info', $license);
    }
}
