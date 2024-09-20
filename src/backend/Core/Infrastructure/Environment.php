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
}
