<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Contact Service Mock
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\Contact\Mock;

use MaarchCourrier\Core\Domain\Contact\Port\ContactInterface;
use MaarchCourrier\Core\Domain\Contact\Port\AfnorContactServiceInterface;
use MaarchCourrier\Core\Domain\User\Port\CurrentUserInterface;

class AfnorContactServiceMock implements AfnorContactServiceInterface
{
    public array $afnorByCurrentUserPrimaryEntity = [
        'Afnor',
        'Pôle Jeunesse et Sport',
        'Sport du Adapté',
        'Hôtel de Ville',
        'Place de la liberté',
        '',
        '75000 Paris',
        'France',
    ];

    public function getAfnorByContact(ContactInterface $contact): array
    {
        return [
            'Afnor',
            trim($contact->getCompany()),
            trim(
                ($contact->getCivility() ?? '') . ' ' . ($contact->getFirstName() ?? '') . ' ' .
                ($contact->getLastName() ?? '')
            ),
            trim($contact->getAddressAdditional1() ?? ''),
            trim(($contact->getAddressNumber() ?? '') . ' ' . ($contact->getAddressStreet() ?? '')),
            trim($contact->getAddressAdditional2() ?? ''),
            trim(($contact->getAddressPostcode() ?? '') . ' ' . ($contact->getAddressTown())),
            trim($contact->getAddressCountry()),
        ];
    }

    /**
     * @inheritDoc
     */
    public function getAfnorByCurrentUserPrimaryEntity(CurrentUserInterface $currentUser): array
    {
        return $this->afnorByCurrentUserPrimaryEntity;
    }
}
