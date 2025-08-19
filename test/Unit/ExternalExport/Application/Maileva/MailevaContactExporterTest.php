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
use MaarchCourrier\Core\Domain\Contact\Problem\ContactEmailAddressIsInvalidProblem;
use MaarchCourrier\Core\Domain\Contact\Problem\ContactEmailAddressIsRequiredProblem;
use MaarchCourrier\Core\Domain\Contact\Problem\ContactPostalAddressIsNotCompleteEnoughProblem;
use MaarchCourrier\Core\Domain\Contact\Problem\ContactPostalAddressIsNotInFranceProblem;
use MaarchCourrier\ExternalExport\Application\Maileva\MailevaContactExporter;
use MaarchCourrier\Tests\Unit\Contact\Mock\AfnorContactServiceMock;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class MailevaContactExporterTest extends TestCase
{
    public AfnorContactServiceMock $afnorContactServiceMock;
    public MailevaContactExporter $mailevaContactExporter;
    public ContactInterface $contact;

    protected function setUp(): void
    {
        $this->initContact();
        $this->afnorContactServiceMock = new AfnorContactServiceMock();
        $this->mailevaContactExporter = new MailevaContactExporter(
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

    /**
     * @throws ContactPostalAddressIsNotCompleteEnoughProblem
     * @throws ContactPostalAddressIsNotInFranceProblem
     */
    public function testCannotBuildAddressIfContactCountryIsEmpty(): void
    {
        $this->contact = $this->contact->setAddressCountry(null);
        $this->expectExceptionObject(new ContactPostalAddressIsNotInFranceProblem($this->contact));
        $this->mailevaContactExporter->buildAfnorAddress($this->contact);
    }

    /**
     * @throws ContactPostalAddressIsNotCompleteEnoughProblem
     * @throws ContactPostalAddressIsNotInFranceProblem
     */
    public function testCannotBuildAddressThatIsNotInFrance(): void
    {
        $this->contact = $this->contact->setAddressCountry('Belgium');
        $this->expectExceptionObject(new ContactPostalAddressIsNotInFranceProblem($this->contact));
        $this->mailevaContactExporter->buildAfnorAddress($this->contact);
    }

    public function contactProvider(): array
    {
        $this->initContact();
        return [
            'address without the company'                          => [
                'contact' => $this->contact->setCompany(null),
            ],
            'address without the civility, firstname and lastname' => [
                'contact' => $this->contact->setCivility(null)->setFirstName(null)->setLastName(null),
            ],
            'address without the postcode and town'                => [
                'contact' => $this->contact->setAddressPostcode(null)->setAddressTown(null),
            ]
        ];
    }

    /**
     * @dataProvider contactProvider
     * @param ContactInterface $contact
     * @return void
     * @throws ContactPostalAddressIsNotCompleteEnoughProblem
     * @throws ContactPostalAddressIsNotInFranceProblem
     */
    public function testCannotBuildAddressThatIsNotCompleteEnough(ContactInterface $contact): void
    {
        $this->expectExceptionObject(new ContactPostalAddressIsNotCompleteEnoughProblem($contact));
        $this->mailevaContactExporter->buildAfnorAddress($contact);
    }

    /**
     * @throws ContactPostalAddressIsNotCompleteEnoughProblem
     * @throws ContactPostalAddressIsNotInFranceProblem
     */
    public function testCanBuildAddress(): void
    {
        $address = $this->mailevaContactExporter->buildAfnorAddress($this->contact);
        $this->assertIsString($address);
        $this->assertStringContainsString('|', $address);
        $this->assertEquals(
            'Afnor|Maarch|1 John Doe|Département R&D|12 Boulevard de Maarch||75000 Paris|France',
            $address
        );
    }

    /**
     * @throws ContactEmailAddressIsRequiredProblem
     * @throws ContactEmailAddressIsInvalidProblem
     */
    public function testCannotGetAnEmptyEmailExpectProblem(): void
    {
        $this->expectExceptionObject(new ContactEmailAddressIsRequiredProblem($this->contact));
        $this->mailevaContactExporter->getEmailAddress($this->contact);
    }

    public function invalidEmailContactsProvider(): array
    {
        $this->initContact();
        return [
            'null email'         => [
                'contact' => $this->contact->setEmail(null),
            ],
            'empty email'        => [
                'contact' => $this->contact->setEmail(''),
            ],
            'invalid format'     => [
                'contact' => $this->contact->setEmail('test.example.com'),
            ],
            'missing domain'     => [
                'contact' => $this->contact->setEmail('test@'),
            ],
            'multiple @ symbols' => [
                'contact' => $this->contact->setEmail('test@@example.com'),
            ],
            'special characters' => [
                'contact' => $this->contact->setEmail('test!@example.com'),
            ],
            'missing username'   => [
                'contact' => $this->contact->setEmail('@example.com'),
            ]
        ];
    }

    /**
     * @dataProvider invalidEmailContactsProvider
     * @param ContactInterface $contact
     * @return void
     * @throws ContactEmailAddressIsInvalidProblem
     * @throws ContactEmailAddressIsRequiredProblem
     */
    public function testCannotGetAnInvalidEmailExpectProblem(ContactInterface $contact): void
    {
        $this->expectExceptionObject(new ContactEmailAddressIsInvalidProblem($contact));
        $this->mailevaContactExporter->getEmailAddress($contact);
    }
}
