<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Resource Contacts Repository Mock class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\MainResource\Mock;

use MaarchCourrier\Core\Domain\MainResource\Port\MainResourceInterface;
use MaarchCourrier\Core\Domain\MainResource\Port\ResourceContactsRepositoryInterface;
use MaarchCourrier\Core\Domain\MainResource\ResourceContactMode;
use MaarchCourrier\Core\Domain\MainResource\ResourceContactType;
use MaarchCourrier\MainResource\Domain\ResourceContact;

class ResourceContactsRepositoryMock implements ResourceContactsRepositoryInterface
{
    public bool $doesRecipientContactExist = true;
    public array $resourceContacts = [];

    /**
     * @inheritDoc
     */
    public function getRecipientContactsFromMainResource(MainResourceInterface $resource): array
    {
        if (!$this->doesRecipientContactExist) {
            return [];
        }

        if (empty($this->resourceContacts)) {
            $this->resourceContacts[] = (new ResourceContact())
                ->setId(1)
                ->setMainResource($resource)
                ->setItem(1)
                ->setMode(ResourceContactMode::RECIPIENT)
                ->setType(ResourceContactType::CONTACT);
        }

        return $this->resourceContacts;
    }
}
