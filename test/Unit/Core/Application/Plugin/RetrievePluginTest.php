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

use MaarchCourrier\Core\Application\Plugin\RetrievePlugin;
use MaarchCourrier\Core\Domain\Plugin\Port\PluginInterface;
use MaarchCourrier\Core\Domain\Plugin\Problem\CouldNotFindPluginProblem;
use MaarchCourrier\Core\Domain\Problem\ParameterStringCanNotBeEmptyProblem;
use MaarchCourrier\Tests\Unit\Core\Mock\EnvironmentMock;
use MaarchCourrier\Tests\Unit\Core\Mock\Plugin\PluginsManagerServiceMock;
use PHPUnit\Framework\TestCase;

class RetrievePluginTest extends TestCase
{
    public EnvironmentMock $environment;
    public PluginsManagerServiceMock $pluginsManagerService;
    public RetrievePlugin $retrievePlugin;

    protected function setUp(): void
    {
        $this->environment = new EnvironmentMock();
        $this->pluginsManagerService = new PluginsManagerServiceMock();
        $this->retrievePlugin = new RetrievePlugin(
            $this->environment,
            $this->pluginsManagerService
        );
    }

    public function testCannotGetPluginWithoutProvidingPluginIdExpectProblem(): void
    {
        $this->expectExceptionObject(new ParameterStringCanNotBeEmptyProblem('pluginId'));
        $this->retrievePlugin->get('');
    }

    public function testCannotGetPluginIfPluginNotFoundExpectProblem(): void
    {
        $this->expectException(CouldNotFindPluginProblem::class);
        $this->retrievePlugin->get('non-existent-plugin');
    }

    public function testCanGetPlugin (): void
    {
        $plugin = $this->retrievePlugin->get('maarch-plugins-test');
        $this->assertInstanceOf(PluginInterface::class, $plugin);
        $this->assertNotEmpty($plugin->getId());
        $this->assertIsString($plugin->getId());
        $this->assertEquals('maarch-plugins-test', $plugin->getId());
        $this->assertNotEmpty($plugin->getUrl());
        $this->assertIsString($plugin->getUrl());
        $this->assertEquals('https://demo.maarchcourrier.com', $plugin->getUrl());
        $this->assertNotEmpty($plugin->getConfig());
        $this->assertIsArray($plugin->getConfig());
        $this->assertArrayHasKey('license', $plugin->getConfig());
        $this->assertIsString($plugin->getConfig()['license']);
        $this->assertEquals('Hello World!', $plugin->getConfig()['license']);
    }

    public function testCanGetAllPluginsFromConfigFileOnly(): void
    {
        $this->environment->pluginsLicense = [];

        $plugins = $this->retrievePlugin->get();

        $this->assertIsArray($plugins);
        $this->assertEquals(3, count($plugins));
        $this->assertEquals('maarch-plugins-test', $plugins[0]->getId());
        $this->assertEquals('key Info', $plugins[0]->getConfig()['license']);
        $this->assertEquals('maarch-plugins-test2', $plugins[1]->getId());
        $this->assertEquals('key Info', $plugins[1]->getConfig()['license']);
        $this->assertEquals('maarch-plugins-test3', $plugins[2]->getId());
        $this->assertArrayNotHasKey('license', $plugins[2]->getConfig());
    }

    public function testCanGetAllPluginsWithTheirOverwrittenLicenseFromEnvironmentVariables(): void
    {
        $this->environment->pluginsLicense = [
            'MAARCH_PLUGINS_TEST_LICENSE' => 'key Info from environment',
            'MAARCH_PLUGINS_TEST3_LICENSE' => 'key Info from environment',
        ];

        $plugins = $this->retrievePlugin->get();

        $this->assertIsArray($plugins);
        $this->assertEquals(3, count($plugins));
        $this->assertEquals('maarch-plugins-test', $plugins[0]->getId());
        $this->assertEquals('key Info from environment', $plugins[0]->getConfig()['license']);
        $this->assertEquals('maarch-plugins-test2', $plugins[1]->getId());
        $this->assertEquals('key Info', $plugins[1]->getConfig()['license']);
        $this->assertEquals('maarch-plugins-test3', $plugins[2]->getId());
        $this->assertArrayHasKey('license', $plugins[2]->getConfig());
        $this->assertEquals('key Info from environment', $plugins[2]->getConfig()['license']);
    }
}
