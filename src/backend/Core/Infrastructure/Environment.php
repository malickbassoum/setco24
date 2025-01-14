<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Environment class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Core\Infrastructure;

use Exception;
use MaarchCourrier\Core\Domain\Port\EnvironmentInterface;
use SrcCore\models\CoreConfigModel;

class Environment implements EnvironmentInterface
{
    /**
     * @return bool
     * @throws Exception
     */
    public function isDebug(): bool
    {
        $file = CoreConfigModel::getJsonLoaded(['path' => 'config/config.json']);
        $config = $file['config'];
        return !empty($config['debug']);
    }

    /**
     * @return bool
     * @throws Exception
     */
    public function isNewInternalParapheurEnabled(): bool
    {
        $file = CoreConfigModel::getJsonLoaded(['path' => 'config/config.json']);
        $config = $file['config'];
        return !empty($config['newInternalParaph']);
    }


    public function getTmpDir(): string
    {
        return CoreConfigModel::getTmpPath();
    }

    public function getPluginLicense(string $pluginEnvName): ?string
    {
        return $_ENV[$pluginEnvName] ?? $_SERVER[$pluginEnvName] ?? null;
    }

    public function getPluginsLicense(): array
    {
        // Loop through $_ENV and filter keys that match 'MAARCH_PLUGINS_*_LICENSE'
        $envArray = array_filter($_ENV, function ($key) {
            return preg_match('/^MAARCH_PLUGINS_.*_LICENSE$/', $key);
        }, ARRAY_FILTER_USE_KEY);
        // Loop through $_SERVER and filter keys that match 'MAARCH_PLUGINS_*_LICENSE'
        $serverArray = array_filter($_SERVER, function ($key) {
            return preg_match('/^MAARCH_PLUGINS_.*_LICENSE$/', $key);
        }, ARRAY_FILTER_USE_KEY);
        // Avoid duplicates
        return $envArray + $serverArray;
    }
}
