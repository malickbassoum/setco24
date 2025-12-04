<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Configuration Repository Mock
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\Core\Mock;

use MaarchCourrier\Core\Domain\Authorization\Port\PrivilegeInterface;
use MaarchCourrier\Core\Domain\Configuration\Configuration;
use MaarchCourrier\Core\Domain\Configuration\Port\ConfigurationInterface;
use MaarchCourrier\Core\Domain\Configuration\Port\ConfigurationRepositoryInterface;

class ConfigurationRepositoryMock implements ConfigurationRepositoryInterface
{
    public bool $doesExist = true;
    public array $configurationValue = [];
    public bool $isCreated = false;
    public bool $isUpdated = false;
    public bool $isDeleted = false;

    public function getByPrivilege(PrivilegeInterface $privilege): ?ConfigurationInterface
    {
        if (!$this->doesExist) {
            return null;
        }

        return (new Configuration())
            ->setId(1)
            ->setPrivilege($privilege->getName())
            ->setValue($this->configurationValue);
    }

    public function createByPrivilege(PrivilegeInterface $privilege, array $value): void
    {
        $this->isCreated = true;
        $this->configurationValue = $value;
    }

    public function updateByPrivilege(PrivilegeInterface $privilege, array $value): void
    {
        $this->isUpdated = true;
        $this->configurationValue = $value;
    }

    public function deleteByPrivilege(PrivilegeInterface $privilege): void
    {
        $this->isDeleted = true;
    }
}
