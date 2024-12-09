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

use MaarchCourrier\Core\Domain\Plugin\Port\PluginsManagerServiceInterface;
use MaarchCourrier\Core\Domain\Plugin\Problem\CouldNotFindPluginLicenseProblem;
use MaarchCourrier\Core\Domain\Problem\ParameterStringCanNotBeEmptyProblem;

class RetrievePluginLicense
{
    public function __construct(
        public readonly PluginsManagerServiceInterface $pluginsManagerService,
    ) {
    }

    /**
     * @param string $pluginName
     *
     * @return array
     * @throws CouldNotFindPluginLicenseProblem
     * @throws ParameterStringCanNotBeEmptyProblem
     */
    public function get(string $pluginName): array
    {
        if (empty($pluginName)) {
            throw new ParameterStringCanNotBeEmptyProblem('pluginName');
        }

        $plugins = $this->pluginsManagerService->fetchPlugins();
        $license = $plugins[$pluginName]->getConfig()['license'] ?? null;

        if (empty($license)) {
            throw new CouldNotFindPluginLicenseProblem($pluginName);
        } else {
            return $license;
        }
    }
}
