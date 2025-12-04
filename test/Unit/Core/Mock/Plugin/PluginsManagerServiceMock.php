<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Plugins Manager Service Interface
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\Core\Mock\Plugin;

use MaarchCourrier\Core\Domain\Plugin\Plugin;
use MaarchCourrier\Core\Domain\Plugin\Port\PluginInterface;
use MaarchCourrier\Core\Domain\Plugin\Port\PluginsManagerServiceInterface;
use MaarchCourrier\Core\Domain\Problem\CouldNotLoadJsonFileProblem;

class PluginsManagerServiceMock implements PluginsManagerServiceInterface
{
    public bool $isConfigFileFound = true;
    public bool $isReturnEmpty = false;

    /**
     * @return PluginInterface[]
     * @throws CouldNotLoadJsonFileProblem
     */
    public function fetchPlugins(): array
    {
        if (!$this->isConfigFileFound) {
            throw new CouldNotLoadJsonFileProblem('config.json');
        }

        if ($this->isReturnEmpty) {
            return [];
        }

        return [
            (new Plugin())
                ->setId('maarch-plugins-test')
                ->setUrl('https://demo.maarchcourrier.com')
                ->setConfig(['license' => 'key Info']),
            (new Plugin())
                ->setId('maarch-plugins-test2')
                ->setUrl('https://preview.maarchcourrier.com')
                ->setConfig(['license' => 'key Info']),

            (new Plugin())
                ->setId('maarch-plugins-test3')
                ->setUrl('https://example.maarchcourrier.com'),
        ];
    }
}
