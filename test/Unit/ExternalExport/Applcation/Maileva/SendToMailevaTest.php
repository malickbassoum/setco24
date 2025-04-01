<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Send To Maileva Test class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\ExternalExport\Applcation\Maileva;

use DateTimeImmutable;
use MaarchCourrier\Contact\Domain\Contact;
use MaarchCourrier\Core\Domain\MainResource\ResourceContactMode;
use MaarchCourrier\Core\Domain\MainResource\ResourceContactType;
use MaarchCourrier\Entity\Domain\Entity;
use MaarchCourrier\ExternalExport\Application\Maileva\MailevaAfnorAddressBuilder;
use MaarchCourrier\ExternalExport\Application\Maileva\MailevaConfiguration;
use MaarchCourrier\ExternalExport\Application\Maileva\MailevaDocumentToSendPreparation;
use MaarchCourrier\ExternalExport\Application\Maileva\SendToMaileva;
use MaarchCourrier\ExternalExport\Domain\Maileva\MailevaTemplate;
use MaarchCourrier\ExternalExport\Domain\Maileva\Problem\MailevaConfigNotFoundProblem;
use MaarchCourrier\ExternalExport\Domain\Maileva\Problem\MailevaIsDisabledProblem;
use MaarchCourrier\ExternalExport\Domain\Maileva\Problem\MailevaTemplateNotFoundProblem;
use MaarchCourrier\MainResource\Domain\Integration;
use MaarchCourrier\MainResource\Domain\MainResource;
use MaarchCourrier\MainResource\Domain\ResourceContact;
use MaarchCourrier\Tests\Unit\Attachment\AttachmentFileRetrieverFactoryMock;
use MaarchCourrier\Tests\Unit\Attachment\Mock\AttachmentRepositoryMock;
use MaarchCourrier\Tests\Unit\Contact\Mock\ContactServiceMock;
use MaarchCourrier\Tests\Unit\Core\Mock\ConfigurationRepositoryMock;
use MaarchCourrier\Tests\Unit\Core\Mock\EnvironmentMock;
use MaarchCourrier\Tests\Unit\DocumentStorage\Mock\FileSystemServiceMock;
use MaarchCourrier\Tests\Unit\ExternalExport\Fake\Maileva\MailevaApiServiceFake;
use MaarchCourrier\Tests\Unit\ExternalExport\Mock\ExternalExportServiceSpy;
use MaarchCourrier\Tests\Unit\ExternalExport\Mock\Maileva\MailevaTemplateRepositoryMock;
use MaarchCourrier\Tests\Unit\ExternalExport\Mock\Maileva\ShippingRepositoryMock;
use MaarchCourrier\Tests\Unit\MainResource\Factory\RetrieveMainResourceFileFactoryMock;
use MaarchCourrier\Tests\Unit\MainResource\Mock\MainResourceRepositoryMock;
use MaarchCourrier\Tests\Unit\MainResource\Mock\ResourceContactsRepositoryMock;
use MaarchCourrier\Tests\Unit\User\Mock\CurrentUserInformationsMock;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class SendToMailevaTest extends TestCase
{
    public MainResourceRepositoryMock $mainResourceRepositoryMock;
    public ConfigurationRepositoryMock $configurationRepositoryMock;
    public MailevaTemplateRepositoryMock $mailevaTemplateRepositoryMock;
    public ResourceContactsRepositoryMock $resourceContactsRepositoryMock;
    public AttachmentRepositoryMock $attachmentRepositoryMock;
    public ContactServiceMock $contactServiceMock;
    public MailevaApiServiceFake $mailevaApiServiceFake;
    public ExternalExportServiceSpy $externalExportServiceSpy;
    public SendToMaileva $sendToMaileva;

    public function setUp(): void
    {
        $logger = new NullLogger();
        $this->mainResourceRepositoryMock = new MainResourceRepositoryMock();
        $this->configurationRepositoryMock = new ConfigurationRepositoryMock();
        $this->mailevaTemplateRepositoryMock = new MailevaTemplateRepositoryMock();
        $this->resourceContactsRepositoryMock = new ResourceContactsRepositoryMock();
        $this->attachmentRepositoryMock = new AttachmentRepositoryMock();
        $this->contactServiceMock = new ContactServiceMock();
        $this->mailevaApiServiceFake = new MailevaApiServiceFake();
        $this->externalExportServiceSpy = new ExternalExportServiceSpy();

        $mailevaAfnorAddressBuilder = new MailevaAfnorAddressBuilder($logger, $this->contactServiceMock);

        $mailevaDocumentToSendPreparation = new MailevaDocumentToSendPreparation(
            new EnvironmentMock(),
            new NullLogger(),
            $this->mainResourceRepositoryMock,
            $this->attachmentRepositoryMock,
            $this->resourceContactsRepositoryMock,
            $mailevaAfnorAddressBuilder,
            new RetrieveMainResourceFileFactoryMock(),
            new AttachmentFileRetrieverFactoryMock(),
            new FileSystemServiceMock()
        );

        $this->sendToMaileva = new SendToMaileva(
            $logger,
            new MailevaConfiguration($this->configurationRepositoryMock),
            $this->mailevaTemplateRepositoryMock,
            $mailevaDocumentToSendPreparation,
            $this->mailevaApiServiceFake,
            new ContactServiceMock(),
            $this->externalExportServiceSpy,
            new CurrentUserInformationsMock(),
            new ShippingRepositoryMock()
        );

        $this->configurationRepositoryMock->configurationValue = [
            'enabled' => true,
            'authUri' => 'http://uri.auth',
            'uri'     => 'https://api.maileva.com'
        ];

        $this->mailevaTemplateRepositoryMock->template = (new MailevaTemplate())
            ->setId(1)
            ->setLabel('Test template')
            ->setDescription('Test description')
            ->setOptions([])
            ->setFee([])
            ->setEntities(null)
            ->setAccount(['id' => 'account-id'])
            ->setSubscriptions([])
            ->setTokenMinLat(new DateTimeImmutable());
    }

    public function testCannotSendToMailevaWithoutTheConfiguration(): void
    {
        $this->configurationRepositoryMock->doesExist = false;
        $this->expectExceptionObject(new MailevaConfigNotFoundProblem());
        $this->sendToMaileva->send(1, 1, [100]);
    }

    public function testCannotSendToMailevaWithoutAnEnabledConfiguration(): void
    {
        $this->configurationRepositoryMock->configurationValue['enabled'] = false;
        $this->expectExceptionObject(new MailevaIsDisabledProblem());
        $this->sendToMaileva->send(1, 1, [100]);
    }

    public function testCannotSendToMailevaWithoutMailevaTemplateConfiguration(): void
    {
        $this->mailevaTemplateRepositoryMock->doesTemplateExist = false;
        $this->expectExceptionObject(new MailevaTemplateNotFoundProblem());
        $this->sendToMaileva->send(1, 1, [100]);
    }

    public function testReturnPotentialErrorsWhenPreparingDocuments(): void
    {
        $this->mainResourceRepositoryMock->mainResource = (new MainResource())
            ->setResId(100)
            ->setChrono('MAARCH/2025/D/10')
            ->setSubject('Test subject')
            ->setIntegration((new Integration())->setInMailevaShipping(true))
            ->setDestination((new Entity())->setId(1));

        $this->resourceContactsRepositoryMock->resourceContacts = [
            (new ResourceContact())
                ->setId(1)
                ->setMainResource($this->mainResourceRepositoryMock->mainResource)
                ->setItem((new Contact())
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
                )
                ->setMode(ResourceContactMode::RECIPIENT)
                ->setType(ResourceContactType::CONTACT),
            (new ResourceContact())
                ->setId(2)
                ->setMainResource($this->mainResourceRepositoryMock->mainResource)
                ->setItem((new Contact())
                    ->setId(2)
                    ->setCompany('Maarch')
                    ->setCivility(1)
                    ->setFirstName('MyFirstName')
                    ->setLastName('MyLastName')
                    ->setAddressAdditional1('Département R&D')
                    ->setAddressNumber('12')
                    ->setAddressStreet('Boulevard de Maarch')
                    ->setAddressPostcode('75000')
                    ->setAddressTown('Paris')
                )
                ->setMode(ResourceContactMode::RECIPIENT)
                ->setType(ResourceContactType::CONTACT)
        ];

        $result = $this->sendToMaileva->send(1, 1, [$this->mainResourceRepositoryMock->mainResource->getResId()]);

        $this->assertIsArray($result);
        $this->assertArrayHasKey('errors', $result);
        $this->assertCount(1, $result['errors']);
        $this->assertIsArray($result['errors']);
        $this->assertIsString($result['errors'][0]);
        $this->assertEquals(
            "MainResource MAARCH/2025/D/10 won't be send : Contact country of 'MyFirstName MyLastName' is not in France. Skip.",
            $result['errors'][0]
        );
    }
}
