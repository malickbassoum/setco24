<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Contact Service
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Contact\Infrastructure\Service;

use Contact\controllers\ContactController;
use MaarchCourrier\Core\Domain\Contact\Port\ContactInterface;
use MaarchCourrier\Core\Domain\Contact\Port\ContactServiceInterface;

class ContactService implements ContactServiceInterface
{
    public function getAfnor(ContactInterface $contact): array
    {
        return ContactController::getContactAfnor([
            'company'             => $contact->getCompany(),
            'firstname'           => $contact->getFirstname(),
            'lastname'            => $contact->getLastname(),
            'civility'            => $contact->getCivility(),
            'address_number'      => $contact->getAddressNumber(),
            'address_street'      => $contact->getAddressStreet(),
            'address_additional1' => $contact->getAddressAdditional1(),
            'address_additional2' => $contact->getAddressAdditional2(),
            'address_postcode'    => $contact->getAddressPostcode(),
            'address_town'        => $contact->getAddressTown(),
            'address_country'     => $contact->getAddressCountry()
        ]);
    }
}
