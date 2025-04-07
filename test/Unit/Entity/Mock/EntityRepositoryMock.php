<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief   EntityRepositoryMock
 * @author  dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\Entity\Mock;

use MaarchCourrier\Core\Domain\Entity\Port\EntityInterface;
use MaarchCourrier\Core\Domain\Entity\Port\EntityRepositoryInterface;
use MaarchCourrier\Entity\Domain\Entity;

class EntityRepositoryMock implements EntityRepositoryInterface
{
    public bool $doesEntityExist = true;
    public array $entityArray = [];

    public function getEntityById(int $id): ?EntityInterface
    {
        if ($id <= 0 || !$this->doesEntityExist) {
            return null;
        }

        return Entity::createFromArray($this->entityArray);
    }

    public function getEntityByEntityId(string $entityId): ?EntityInterface
    {
        if (!$this->doesEntityExist) {
            return null;
        }

        return Entity::createFromArray($this->entityArray);
    }

    public function getEntityByEntityIds(array $entityIds): array
    {
        return [];
    }
}
