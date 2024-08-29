<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Main Resource Repository Interface
 * @author dev@maarch.org
 */

declare(strict_types=1);

namespace MaarchCourrier\Core\Domain\MainResource\Port;

interface MainResourceRepositoryInterface
{
    public function doesExistOnView(
        array $table = [],
        array $leftJoin = [],
        array $where = [],
        array $data = [],
        array $orderBy = [],
        array $groupBy = [],
        int $limit = 0,
        int $offset = 0
    ): bool;
    public function getMainResourceByResId(int $resId): ?MainResourceInterface;
    public function isMainResourceSigned(MainResourceInterface $mainResource): bool;
    public function removeSignatureBookLink(MainResourceInterface $mainResource): void;
}
