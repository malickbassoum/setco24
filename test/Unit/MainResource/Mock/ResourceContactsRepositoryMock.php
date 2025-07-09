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

use MaarchCourrier\Contact\Domain\Contact;
use MaarchCourrier\Core\Domain\MainResource\Port\MainResourceInterface;
use MaarchCourrier\Core\Domain\MainResource\Port\ResourceContactInterface;
use MaarchCourrier\Core\Domain\MainResource\Port\ResourceContactsRepositoryInterface;
use MaarchCourrier\Core\Domain\MainResource\ResourceContactMode;
use MaarchCourrier\Core\Domain\MainResource\ResourceContactType;
use MaarchCourrier\MainResource\Domain\ResourceContact;

class ResourceContactsRepositoryMock implements ResourceContactsRepositoryInterface
{
    public bool $doesRecipientContactExist = true;
    public array $resourceContacts = [];

    /**
     * @param MainResourceInterface $resource
     *
     * @return ResourceContactInterface[]
     */
    public function getResourceContactsFromMainResource(MainResourceInterface $resource): array
    {
        if (empty($this->resourceContacts)) {
            $this->resourceContacts[] = (new ResourceContact())
                ->setId(1)
                ->setMainResource($resource)
                ->setItem(
                    (new Contact())
                        ->setId(1)
                        ->setCompany('Maarch')
                        ->setCivility(1)
                        ->setFirstName('John')
                        ->setLastName('Doe')
                        ->setAddressAdditional1('Département R&D')
                        ->setAddressNumber('12')
                        ->setAddressStreet('Boulevard de Maarch')
                        ->setAddressPostcode('75000')
                        ->setAddressTown('Paris')
                        ->setAddressCountry('France')
                        ->setEmail('john.doe@maarch.com')
                )
                ->setMode(ResourceContactMode::RECIPIENT)
                ->setType(ResourceContactType::CONTACT);
        }

        return $this->resourceContacts;
    }

    /**
     * @param MainResourceInterface $resource
     *
     * @return ResourceContactInterface[]
     */
    public function getRecipientContactsFromMainResource(MainResourceInterface $resource): array
    {
        if (!$this->doesRecipientContactExist) {
            return [];
        }

        $resourceContacts = $this->getResourceContactsFromMainResource($resource);
        return array_filter($resourceContacts, function (ResourceContactInterface $resourceContact) {
            return $resourceContact->getMode() === ResourceContactMode::RECIPIENT
                && $resourceContact->getType() === ResourceContactType::CONTACT;
        });
    }
}
