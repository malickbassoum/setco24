<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Fetch Plugins Controller Test class
 * @author dev@maarch.org
 */

namespace Functional\Core\Infrastructure\Controller;

use MaarchCourrier\Core\Infrastructure\Plugin\Controller\FetchPluginsController;
use MaarchCourrier\Tests\CourrierTestCase;
use SrcCore\http\Response;

class FetchPluginsControllerTest extends CourrierTestCase
{
    private static ?string $generalConfigPath = null;
    private static ?array $generalConfigOriginal = null;
    public static function setUpBeforeClass(): void
    {
        self::$generalConfigPath = (
            file_exists("config/config.json") ? "config/config.json" : "config/config.json.default"
        );

        $generalConfig = file_get_contents(self::$generalConfigPath);
        $generalConfig = json_decode($generalConfig, true);
        self::$generalConfigOriginal = $generalConfig;

        $generalConfig['config']['plugins'] = $generalConfig['config']['plugins'] ?? [];

        array_unshift($generalConfig['config']['plugins'], [
            'id'     => 'maarch-plugins-plugin2',
            'url'    => 'https://preview.maarchcourrier.com',
            'config' => ['license' => 'Key Info']
        ]);

        array_unshift($generalConfig['config']['plugins'], [
            'id'     => 'maarch-plugins-plugin1',
            'url'    => 'https://demo.maarchcourrier.com',
            'config' => ['license' => 'Key Info']
        ]);

        file_put_contents(
            self::$generalConfigPath,
            json_encode(
                $generalConfig,
                JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES
            )
        );
    }

    public static function tearDownAfterClass(): void
    {
        file_put_contents(
            self::$generalConfigPath,
            json_encode(
                self::$generalConfigOriginal,
                JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES
            )
        );
    }

    public function testFetchPlugins(): void
    {
        $fullRequest = $this->createRequest('GET');
        $fetchPluginsController = new FetchPluginsController();
        $response = $fetchPluginsController->get($fullRequest, new Response());
        $responseBody = json_decode((string)$response->getBody());

        $this->assertEquals('maarch-plugins-plugin1', $responseBody[0]->id);
        $this->assertEquals('maarch-plugins-plugin2', $responseBody[1]->id);
    }

    public function testFetchPluginById(): void
    {
        $fullRequest = $this->createRequest('GET');
        $fullRequest = $fullRequest->withQueryParams(['pluginId' => 'maarch-plugins-plugin1']);
        $fetchPluginsController = new FetchPluginsController();
        $response = $fetchPluginsController->get($fullRequest, new Response());
        $responseBody = json_decode((string)$response->getBody());

        $this->assertEquals('maarch-plugins-plugin1', $responseBody->id);
    }
}
