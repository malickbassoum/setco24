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

use MaarchCourrier\ExternalExport\Application\Maileva\MailevaAfnorAddressBuilder;
use MaarchCourrier\ExternalExport\Application\Maileva\MailevaConfiguration;
use MaarchCourrier\ExternalExport\Application\Maileva\MailevaDocumentToSendPreparation;
use MaarchCourrier\ExternalExport\Application\Maileva\SendToMaileva;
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
    }

    public function testSendToMaileva(): void
    {
        $result = $this->sendToMaileva->send(1, 1, [100]);
        $this->assertNotEmpty($result);
    }
}
