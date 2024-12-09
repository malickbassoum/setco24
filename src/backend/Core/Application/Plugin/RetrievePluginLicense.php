<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Retrieve Plugins Licenses class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Core\Application\Plugin;

use MaarchCourrier\Core\Domain\Plugin\Plugin;
use MaarchCourrier\Core\Domain\Plugin\Port\PluginInterface;
use MaarchCourrier\Core\Domain\Plugin\Port\PluginsManagerServiceInterface;
use MaarchCourrier\Core\Domain\Plugin\Problem\CouldNotFindPluginLicenseProblem;
use MaarchCourrier\Core\Domain\Plugin\Problem\CouldNotFindPluginProblem;
use MaarchCourrier\Core\Domain\Problem\ParameterStringCanNotBeEmptyProblem;

class RetrievePluginLicense
{
    public function __construct(
        public readonly PluginsManagerServiceInterface $pluginsManagerService,
    ) {
    }

    /**
     * @param ?string $pluginName
     *
     * @return array|string
     * @throws ParameterStringCanNotBeEmptyProblem
     * @throws CouldNotFindPluginProblem
     * @throws CouldNotFindPluginLicenseProblem
     */
    public function get(?string $pluginName = null): array|string
    {
        if ($pluginName !== null && empty(trim($pluginName))) {
            throw new ParameterStringCanNotBeEmptyProblem('pluginName');
        }

        $plugins = $this->pluginsManagerService->fetchPlugins();

        if(empty($pluginName) || empty(trim($pluginName))) {
            return array_reduce($plugins, function (array $filtered, PluginInterface $plugin) {
                $license = $plugin->getConfig()['license'] ?? null;
                if (!empty($license)) {
                    $filtered[$plugin->getId()] = $license;
                }
                return $filtered;
            }, []);
        }

        $plugin = array_filter($plugins, function (PluginInterface $plugin) use ($pluginName) {
            return $plugin->getId() === $pluginName;
        });
        $plugin = array_shift($plugin);

        if(empty($plugin)) {
            throw new CouldNotFindPluginProblem($pluginName);
        }

        $license = $plugin->getConfig()['license'] ?? null;

        if (empty($license)) {
            throw new CouldNotFindPluginLicenseProblem($pluginName);
        }

        return $license;
    }
}
