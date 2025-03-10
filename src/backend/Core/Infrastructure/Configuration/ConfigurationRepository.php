<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Configuration Repository Interface
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Core\Infrastructure\Configuration;

use Exception;
use MaarchCourrier\Core\Domain\Authorization\Port\PrivilegeInterface;
use MaarchCourrier\Core\Domain\Configuration\Configuration;
use MaarchCourrier\Core\Domain\Configuration\Port\ConfigurationInterface;
use MaarchCourrier\Core\Domain\Configuration\Port\ConfigurationRepositoryInterface;
use SrcCore\models\DatabaseModel;

class ConfigurationRepository implements ConfigurationRepositoryInterface
{

    /**
     * @throws Exception
     */
    public function getByPrivilege(PrivilegeInterface $privilege): ?ConfigurationInterface
    {
        $configuration = DatabaseModel::select([
            'select'    => ['*'],
            'table'     => ['configurations'],
            'where'     => ['privilege = ?'],
            'data'      => [$privilege->getName()],
        ]);

        if (empty($configuration[0])) {
            return null;
        }

        return (new Configuration())
            ->setId((int) $configuration[0]['id'])
            ->setPrivilege($privilege->getName())
            ->setValue(json_decode($configuration[0]['value'], true));
    }
}
