<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Entity Repository
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Entity\Infrastructure\Repository;

use Entity\models\EntityModel;
use Exception;
use MaarchCourrier\Core\Domain\Entity\Port\EntityInterface;
use MaarchCourrier\Core\Domain\Entity\Port\EntityRepositoryInterface;
use MaarchCourrier\Entity\Domain\Entity;
use SrcCore\models\DatabaseModel;

class EntityRepository implements EntityRepositoryInterface
{
    /**
     * @param int $id
     * @return EntityInterface|null
     * @throws Exception
     */
    public function getEntityById(int $id): ?EntityInterface
    {
        if ($id <= 0) {
            return null;
        }

        $entity = EntityModel::getById([
            'id'     => $id,
            'select' => ['*']
        ]);

        if (empty($entity)) {
            return null;
        }

        return Entity::createFromArray($entity);
    }

    /**
     * @param string $entityId
     * @return EntityInterface|null
     * @throws Exception
     */
    public function getEntityByEntityId(string $entityId): ?EntityInterface
    {
        $entity = EntityModel::getByEntityId([
            'entityId' => $entityId
        ]);

        if (empty($entity)) {
            return null;
        }

        return Entity::createFromArray($entity);
    }

    /**
     * @param string[] $entityIds
     * @return EntityInterface[]
     * @throws Exception
     */
    public function getEntityByEntityIds(array $entityIds): array
    {
        if (empty($entityIds)) {
            return [];
        }

        $dbEntities = DatabaseModel::select([
            'select' => ['*'],
            'table'  => ['entities'],
            'where'  => ['entity_id in (?)'],
            'data'   => [$entityIds]
        ]);

        $entities = [];

        foreach ($dbEntities as $entity) {
            $entities[$entity['entity_id']] = Entity::createFromArray($entity);
        }

        return $entities;
    }
}
