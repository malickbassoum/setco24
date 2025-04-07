<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Entity Repository Interface
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Core\Domain\Entity\Port;

interface EntityRepositoryInterface
{
    public function getEntityById(int $id): ?EntityInterface;

    public function getEntityByEntityId(string $entityId): ?EntityInterface;

    public function getEntityByEntityIds(array $entityIds): array;
}
