<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief EnvironnementMock
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\Core\Mock;

use MaarchCourrier\Core\Domain\Port\EnvironmentInterface;

class EnvironmentMock implements EnvironmentInterface
{
    public bool $debug = false;
    public bool $isNewInternalParapheurEnabled = false;
    public string $tmpPath = '/tmp';
    public array $pluginsLicense = [
        'MAARCH_PLUGINS_TEST_LICENSE' => 'Hello World!'
    ];
    public string $loggingMethod = 'standard';
    public array $serverVariables = [];
    public bool $isLegacyConversionEnabled = true;

    public function isDebug(): bool
    {
        return $this->debug;
    }

    /**
     * @return bool
     */
    public function isNewInternalParapheurEnabled(): bool
    {
        return $this->isNewInternalParapheurEnabled;
    }

    public function getTmpDir(): string
    {
        return $this->tmpPath;
    }

    public function getPluginLicense(string $pluginEnvName): ?string
    {
        return $this->pluginsLicense[$pluginEnvName] ?? null;
    }

    public function getPluginsLicense(): array
    {
        return $this->pluginsLicense;
    }

    public function getServerVariables(): array
    {
        return $this->serverVariables;
    }

    public function getGlobalVariables(): array
    {
        return $GLOBALS;
    }

    public function setGlobalVariable(string $key, string $value): void
    {
        $GLOBALS[$key] = $value;
    }

    public function getLoggingMethod(): string
    {
        return $this->loggingMethod;
    }

    public function isLegacyConversionEnabled(): bool
    {
        return $this->isLegacyConversionEnabled;
    }

    public function getUniqueId(): string
    {
        return "random-unique-id";
    }

    public function getLanguageType(): string
    {
        return "fr";
    }

    /**
     * @param string $command
     * @return array -> `[output: array, code: int]`
     */
    public function executeCommand(string $command): array
    {
        return ['output' => [], 'code' => 0];
    }
}
