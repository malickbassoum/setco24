<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Maileva Afnor Address Builder class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\ExternalExport\Application\Maileva;

use MaarchCourrier\Core\Domain\Contact\Port\ContactInterface;
use MaarchCourrier\Core\Domain\Contact\Port\AfnorContactServiceInterface;
use Psr\Log\LoggerInterface;

class MailevaAfnorAddressBuilder
{
    public function __construct(
        private readonly LoggerInterface $logger,
        private readonly AfnorContactServiceInterface $afnorContactService
    ) {
    }

    /**
     * Prepares an AFNOR-compliant address for a contact.
     *
     * @param ContactInterface $contact The contact to format into an AFNOR address.
     *
     * @return array|string
     */


    /**
     * Formats a contact's AFNOR-compliant address as a string or returns an error array.
     *
     * @param ContactInterface $contact The contact to be formatted into an AFNOR address.
     *
     * @return array|string Returns:
     *  - A formatted AFNOR address as a string when the contact's information meets the requirements.
     *  - An array with an `error` key (containing the reason as a string) if the contact does not meet criteria.
     *
     * Behavior:
     *  - If the contact's country is not France (`addressCountry` attribute is empty or not "France"),
     *  an error is returned.
     *  - If the AFNOR address is incomplete (missing required fields like postal code, etc.), an error is returned.
     *  - Valid AFNOR address values are concatenated using a "|" delimiter and returned as a string.
     *
     * Logging:
     *  - Warnings are logged when the method determines that the contact's address is invalid for sending.
     */
    public function buildAddress(ContactInterface $contact): array|string
    {
        if (
            empty($contact->getAddressCountry()) ||
            strtoupper(trim($contact->getAddressCountry())) !== 'FRANCE'
        ) {
            $contactId = $contact->getId();
            $contactFirstName = $contact->getFirstname();
            $contactLastName = $contact->getLastname();
            $info = "Contact country of '$contactId $contactFirstName $contactLastName' is not in France.";
            $this->logger->warning($info);
            return ['error' => $info];
        }

        $afnorAddress = $this->afnorContactService->getAfnor($contact);

        if (
            (empty($afnorAddress[1]) && empty($afnorAddress[2])) || empty($afnorAddress[6]) ||
            !preg_match("/^\d{5}\s/", $afnorAddress[6])
        ) {
            $contactFullName = "{$contact->getFirstname()} {$contact->getLastname()}";
            $info = "Contact address of '$contactFullName' is not complete enough.";
            $this->logger->warning($info);
            return ['error' => $info];
        }

        return implode('|', $afnorAddress);
    }
}
