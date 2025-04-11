<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Maileva Afnor Address Builder Test class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\ExternalExport\Application\Maileva;

use MaarchCourrier\Contact\Domain\Contact;
use MaarchCourrier\Core\Domain\Contact\Port\ContactInterface;
use MaarchCourrier\ExternalExport\Application\Maileva\MailevaAfnorAddressBuilder;
use MaarchCourrier\Tests\Unit\Contact\Mock\AfnorContactServiceMock;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class MailevaAfnorAddressBuilderTest extends TestCase
{
    public AfnorContactServiceMock $afnorContactServiceMock;
    public MailevaAfnorAddressBuilder $mailevaAfnorAddressBuilder;
    public ContactInterface $contact;

    protected function setUp(): void
    {
        $this->initContact();
        $this->afnorContactServiceMock = new AfnorContactServiceMock();
        $this->mailevaAfnorAddressBuilder = new MailevaAfnorAddressBuilder(
            new NullLogger(),
            $this->afnorContactServiceMock
        );
    }

    private function initContact(): void
    {
        $this->contact = (new Contact())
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
            ->setAddressCountry('France');
    }

    public function testCannotBuildAddressIfContactCountryIsEmpty(): void
    {
        $this->contact = $this->contact->setAddressCountry(null);

        $address = $this->mailevaAfnorAddressBuilder->buildAddress($this->contact);

        $this->assertIsArray($address);
        $this->assertArrayHasKey('error', $address);
        $this->assertEquals(
            "Contact country of '{$this->contact->getId()} {$this->contact->getFirstname()} {$this->contact->getLastname()}' is not in France.",
            $address['error']
        );
    }

    public function testCannotBuildAddressThatIsNotInFrance(): void
    {
        $this->contact = $this->contact->setAddressCountry('Belgium');

        $address = $this->mailevaAfnorAddressBuilder->buildAddress($this->contact);

        $this->assertIsArray($address);
        $this->assertArrayHasKey('error', $address);
        $this->assertEquals(
            "Contact country of '{$this->contact->getId()} {$this->contact->getFirstname()} {$this->contact->getLastname()}' is not in France.",
            $address['error']
        );
    }

    public function contactProvider(): array
    {
        $this->initContact();
        return [
            'address without the company' => [
                'contact' => $this->contact->setCompany(null),
            ],
            'address without the civility, firstname and lastname' => [
                'contact' => $this->contact->setCivility(null)->setFirstName(null)->setLastName(null),
            ],
            'address without the postcode and town' => [
                'contact' => $this->contact->setAddressPostcode(null)->setAddressTown(null),
            ]
        ];
    }

    /**
     * @dataProvider contactProvider
     */
    public function testCannotBuildAddressThatIsNotCompleteEnough(ContactInterface $contact): void
    {
        $contactFullName = "{$contact->getFirstname()} {$contact->getLastname()}";

        $address = $this->mailevaAfnorAddressBuilder->buildAddress($contact);

        $this->assertIsArray($address);
        $this->assertArrayHasKey('error', $address);
        $this->assertEquals(
            "Contact address of '$contactFullName' is not complete enough.",
            $address['error']
        );
    }

    public function testCanBuildAddress(): void
    {
        $address = $this->mailevaAfnorAddressBuilder->buildAddress($this->contact);
        $this->assertIsString($address);
        $this->assertStringContainsString('|', $address);
        $this->assertEquals(
            'Afnor|Maarch|1 John Doe|Département R&D|12 Boulevard de Maarch||75000 Paris|France',
            $address
        );
    }
}
