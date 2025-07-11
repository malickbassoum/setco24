<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Maileva Document To Send Preparation Test
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\ExternalExport\Application\Maileva;

use MaarchCourrier\Attachment\Domain\Attachment;
use MaarchCourrier\Contact\Domain\Contact;
use MaarchCourrier\Core\Domain\Attachment\Port\AttachmentInterface;
use MaarchCourrier\Core\Domain\MainResource\Port\MainResourceInterface;
use MaarchCourrier\Core\Domain\MainResource\ResourceContactMode;
use MaarchCourrier\Core\Domain\MainResource\ResourceContactType;
use MaarchCourrier\Core\Domain\User\Port\UserInterface;
use MaarchCourrier\DocumentStorage\Domain\Document;
use MaarchCourrier\ExternalExport\Application\Maileva\MailevaContactExporter;
use MaarchCourrier\ExternalExport\Application\Maileva\MailevaDocumentToSendPreparation;
use MaarchCourrier\MainResource\Domain\Integration;
use MaarchCourrier\MainResource\Domain\MainResource;
use MaarchCourrier\MainResource\Domain\ResourceContact;
use MaarchCourrier\Tests\app\resource\Mock\ResourceFileMock;
use MaarchCourrier\Tests\Unit\Attachment\AttachmentFileRetrieverFactoryMock;
use MaarchCourrier\Tests\Unit\Attachment\Mock\AttachmentRepositoryMock;
use MaarchCourrier\Tests\Unit\Contact\Mock\AfnorContactServiceMock;
use MaarchCourrier\Tests\Unit\Core\Mock\EnvironmentMock;
use MaarchCourrier\Tests\Unit\DocumentStorage\Mock\FileSystemServiceMock;
use MaarchCourrier\Tests\Unit\MainResource\Factory\RetrieveMainResourceFileFactoryMock;
use MaarchCourrier\Tests\Unit\MainResource\Mock\MainResourceRepositoryMock;
use MaarchCourrier\Tests\Unit\MainResource\Mock\ResourceContactsRepositoryMock;
use MaarchCourrier\User\Domain\User;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class MailevaDocumentToSendPreparationTest extends TestCase
{
    public MainResourceRepositoryMock $mainResourceRepositoryMock;
    public AttachmentRepositoryMock $attachmentRepositoryMock;
    public ResourceContactsRepositoryMock $resourceContactsRepositoryMock;
    public RetrieveMainResourceFileFactoryMock $retrieveMainResourceFileFactoryMock;
    public AttachmentFileRetrieverFactoryMock $attachmentFileRetrieverFactoryMock;
    public MailevaDocumentToSendPreparation $mailevaDocumentToSendPreparation;

    protected function setUp(): void
    {
        $this->mainResourceRepositoryMock = new MainResourceRepositoryMock();
        $this->attachmentRepositoryMock = new AttachmentRepositoryMock();
        $this->resourceContactsRepositoryMock = new ResourceContactsRepositoryMock();
        $this->retrieveMainResourceFileFactoryMock = new RetrieveMainResourceFileFactoryMock();
        $this->retrieveMainResourceFileFactoryMock::$resourceFileMock = null;
        $this->attachmentFileRetrieverFactoryMock = new AttachmentFileRetrieverFactoryMock();
        $this->attachmentFileRetrieverFactoryMock::$fileSystemServiceMock = null;
        $this->mailevaDocumentToSendPreparation = new MailevaDocumentToSendPreparation(
            new EnvironmentMock(),
            new NullLogger(),
            $this->mainResourceRepositoryMock,
            $this->attachmentRepositoryMock,
            $this->resourceContactsRepositoryMock,
            new MailevaContactExporter(
                new NullLogger(),
                new AfnorContactServiceMock()
            ),
            $this->retrieveMainResourceFileFactoryMock,
            $this->attachmentFileRetrieverFactoryMock,
            new FileSystemServiceMock()
        );
    }

    public function testPrepareDocumentsWithEmptyResourceIds(): void
    {
        $result = $this->mailevaDocumentToSendPreparation->prepareDocuments([]);
        $this->assertIsArray($result);
        $this->assertArrayHasKey('documentByContact', $result);
        $this->assertArrayHasKey('errors', $result);
        $this->assertCount(0, $result['documentByContact']);
        $this->assertCount(0, $result['errors']);
    }

    public function testSkipMainResourceWhenTriggeringAProblemDuringThePreparation(): void
    {
        $this->mainResourceRepositoryMock->mainResources[] = (new MainResource())
            ->setResId(100)
            ->setChrono('MAARCH/2025/D/10')
            ->setSubject('Test subject')
            ->setDocument(
                (new Document())
                    ->setDocserverId('docserver-id')
                    ->setFileName('the-file.pdf')
                    ->setPath('file-path/')
                    ->setFileExtension('pdf')
                    ->setFingerprint('CONVERTED_FILE_FINGERPRINT')
            )
            ->setIntegration((new Integration())->setInMailevaShipping(true));
        $this->retrieveMainResourceFileFactoryMock::$resourceFileMock = new ResourceFileMock();
        $this->retrieveMainResourceFileFactoryMock::$resourceFileMock->documentFingerprint = 'WRONG_FINGERPRINT';

        $result = $this->mailevaDocumentToSendPreparation->prepareDocuments([1]);

        $this->assertIsArray($result);
        $this->assertArrayHasKey('documentByContact', $result);
        $this->assertArrayHasKey('errors', $result);
        $this->assertEmpty($result['documentByContact']);
        $this->assertNotEmpty($result['errors']);
        $this->assertEquals(
            "MainResource 'MAARCH/2025/D/10' : Fingerprints do not match. Won't be send, skip.",
            $result['errors'][0]
        );
    }

    public function testSkipPreparingMainResourceDocumentWithAnInvalidRecipientAfnorAddress(): void
    {
        $this->mainResourceRepositoryMock->mainResources[] = (new MainResource())
            ->setResId(100)
            ->setChrono('MAARCH/2021/D/10')
            ->setSubject('Test subject')
            ->setIntegration((new Integration())->setInMailevaShipping(true));

        $this->resourceContactsRepositoryMock->resourceContacts = [
            (new ResourceContact())
                ->setId(1)
                ->setMainResource($this->mainResourceRepositoryMock->mainResources[0])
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
                )
                ->setMode(ResourceContactMode::RECIPIENT)
                ->setType(ResourceContactType::CONTACT),
            (new ResourceContact())
                ->setId(2)
                ->setMainResource($this->mainResourceRepositoryMock->mainResources[0])
                ->setItem(
                    (new Contact())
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

        $result = $this->mailevaDocumentToSendPreparation->prepareDocuments([1]);

        $this->assertIsArray($result);
        $this->assertArrayHasKey('documentByContact', $result);
        $this->assertArrayHasKey('errors', $result);
        $this->assertCount(1, $result['documentByContact']);
        $this->assertCount(1, $result['errors']);
        $this->assertIsArray($result['errors']);
        $this->assertIsString($result['errors'][0]);
        $expected = _THE_CONTACT_POSTAL_ADDRESS . " " . _OF . " '2 MyFirstName MyLastName' " . _IS_NOT_IN_FRANCE;
        $this->assertEquals(
            "MainResource MAARCH/2021/D/10 won't be send : $expected. Skip.",
            $result['errors'][0]
        );
    }

    public function testSkipPreparingInEreModeWithAMainResourceDocumentAndAnInvalidRecipientEmail(): void
    {
        $this->mainResourceRepositoryMock->mainResources[] = (new MainResource())
            ->setResId(100)
            ->setChrono('MAARCH/2021/D/10')
            ->setSubject('Test subject')
            ->setIntegration((new Integration())->setInMailevaShipping(true));

        $this->resourceContactsRepositoryMock->resourceContacts = [
            (new ResourceContact())
                ->setId(1)
                ->setMainResource($this->mainResourceRepositoryMock->mainResources[0])
                ->setItem(
                    (new Contact())
                        ->setId(1)
                        ->setCompany('Maarch')
                        ->setCivility(1)
                        ->setFirstName('John')
                        ->setLastName('Doe')
                        ->setEmail('test@example.com')
                )
                ->setMode(ResourceContactMode::RECIPIENT)
                ->setType(ResourceContactType::CONTACT),
            (new ResourceContact())
                ->setId(2)
                ->setMainResource($this->mainResourceRepositoryMock->mainResources[0])
                ->setItem(
                    (new Contact())
                        ->setId(2)
                        ->setCompany('Maarch')
                        ->setCivility(1)
                        ->setFirstName('MyFirstName')
                        ->setLastName('MyLastName')
                        ->setEmail('test@@example.com')
                )
                ->setMode(ResourceContactMode::RECIPIENT)
                ->setType(ResourceContactType::CONTACT)
        ];

        $result = $this->mailevaDocumentToSendPreparation->prepareDocuments([1], true);

        $this->assertIsArray($result);
        $this->assertArrayHasKey('documentByContact', $result);
        $this->assertArrayHasKey('errors', $result);
        $this->assertCount(1, $result['documentByContact']);
        $this->assertCount(1, $result['errors']);
        $this->assertIsArray($result['errors']);
        $this->assertIsString($result['errors'][0]);
        $expected = _THE_CONTACT_EMAIL . " " . _OF . " 'MyFirstName MyLastName' " . _IS_INVALID;
        $this->assertEquals(
            "MainResource MAARCH/2021/D/10 won't be send : $expected. Skip.",
            $result['errors'][0]
        );
    }

    public function testPrepareDocumentsWithValidMainResource(): void
    {
        $expectedRecipientContactId = 1;
        $this->mainResourceRepositoryMock->mainResources[] = (new MainResource())
            ->setResId(100)
            ->setChrono('MAARCH/2021/D/10')
            ->setSubject('Test subject')
            ->setIntegration((new Integration())->setInMailevaShipping(true));

        $result = $this->mailevaDocumentToSendPreparation->prepareDocuments([1]);

        // Vérification de la structure du résultat
        $this->assertIsArray($result);
        $this->assertArrayHasKey('documentByContact', $result);
        $this->assertArrayHasKey('errors', $result);

        // Vérification des contenus principaux
        $this->assertCount(1, $result['documentByContact']);
        $this->assertEmpty($result['errors']);
        $this->assertNotEmpty($result['documentByContact']);

        $documentKey = 'MAARCH/2021/D/10 - Test subject';
        $this->assertArrayHasKey($documentKey, $result['documentByContact']);
        $this->assertCount(1, $result['documentByContact'][$documentKey]);

        $documentDetails = $result['documentByContact'][$documentKey];

        // Vérification des informations du destinataire
        $this->assertArrayHasKey($expectedRecipientContactId, $documentDetails);
        $this->assertCount(1, $documentDetails[$expectedRecipientContactId]);

        $documentResource = $documentDetails[$expectedRecipientContactId][0];

        // Vérification des détails de la ressource
        $this->assertArrayHasKey('resource', $documentResource);
        $this->assertArrayHasKey('fileContent', $documentResource);
        $this->assertInstanceOf(MainResourceInterface::class, $documentResource['resource']);
        $this->assertEquals(100, $documentResource['resource']->getResId());

        // Vérification du contenu du fichier
        $this->assertIsString($documentResource['fileContent']);
        $this->assertNotEmpty($documentResource['fileContent']);
    }

    private function attachmentRecipientProvider(): array
    {
        return [
            'recipient is null'   => ['recipient' => null],
            'recipient is a user' => ['recipient' => (new User())]
        ];
    }

    /**
     * @dataProvider attachmentRecipientProvider
     */
    public function testSkipPreparingAttachmentDocumentWithAnInvalidRecipient(
        UserInterface|null $recipient
    ): void {
        $this->mainResourceRepositoryMock->mainResources[] = (new MainResource())
            ->setResId(1)
            ->setChrono('MAARCH/2025/D/10')
            ->setSubject('Test subject')
            ->setIntegration((new Integration())->setInMailevaShipping(false));

        $this->attachmentRepositoryMock->attachmentsInMaileva = [
            (new Attachment())
                ->setResId(101)
                ->setMainResource($this->mainResourceRepositoryMock->mainResources[0])
                ->setChrono('MAARCH/2025/D/1')
                ->setTitle('Test attachment title')
                ->setRecipient($recipient)
                ->setExternalId(['inShipping', true])
        ];

        $result = $this->mailevaDocumentToSendPreparation->prepareDocuments([1]);

        $this->assertIsArray($result);
        $this->assertArrayHasKey('documentByContact', $result);
        $this->assertArrayHasKey('errors', $result);
        $this->assertCount(0, $result['documentByContact']);
        $this->assertNotEmpty($result['errors']);
        $this->assertStringContainsString(
            "Attachment 'MAARCH/2025/D/1' won't be sent. Invalid recipient.",
            $result['errors'][0]
        );
    }

    public function testSkipPreparingAttachmentDocumentWithAnInvalidRecipientAfnorAddress(): void
    {
        $this->mainResourceRepositoryMock->mainResources[] = (new MainResource())
            ->setResId(100)
            ->setChrono('MAARCH/2025/D/10')
            ->setSubject('Test subject')
            ->setIntegration((new Integration())->setInMailevaShipping(true));

        $this->attachmentRepositoryMock->attachmentsInMaileva = [
            (new Attachment())
                ->setResId(101)
                ->setMainResource($this->mainResourceRepositoryMock->mainResources[0])
                ->setChrono('MAARCH/2025/D/1')
                ->setTitle('Test attachment title')
                ->setRecipient(
                    (new Contact())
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
                ->setExternalId(['inShipping', true])
        ];

        $result = $this->mailevaDocumentToSendPreparation->prepareDocuments([1]);

        $this->assertIsArray($result);
        $this->assertArrayHasKey('documentByContact', $result);
        $this->assertArrayHasKey('errors', $result);
        $this->assertNotEmpty($result['documentByContact']);
        $this->assertNotEmpty($result['errors']);
        $expected = _THE_CONTACT_POSTAL_ADDRESS . " " . _OF . " '2 MyFirstName MyLastName' " . _IS_NOT_IN_FRANCE;
        $this->assertEquals(
            "Attachment MAARCH/2025/D/1 won't be send : $expected. Skip.",
            $result['errors'][0]
        );
    }

    public function testSkipAttachmentWhenTriggeringAProblemDuringThePreparation(): void
    {
        $this->mainResourceRepositoryMock->mainResources[] = (new MainResource())
            ->setResId(100)
            ->setChrono('MAARCH/2025/D/10')
            ->setSubject('Test subject')
            ->setIntegration((new Integration())->setInMailevaShipping(true));

        $this->attachmentRepositoryMock->attachmentsInMaileva = [
            (new Attachment())
                ->setResId(101)
                ->setMainResource($this->mainResourceRepositoryMock->mainResources[0])
                ->setChrono('MAARCH/2025/D/1')
                ->setTitle('Test attachment title')
                ->setRecipient(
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
                )
                ->setExternalId(['inShipping', true])
        ];

        $result = $this->mailevaDocumentToSendPreparation->prepareDocuments([1]);

        $this->assertIsArray($result);
        $this->assertArrayHasKey('documentByContact', $result);
        $this->assertArrayHasKey('errors', $result);
        $this->assertNotEmpty($result['documentByContact']);
        $this->assertNotEmpty($result['errors']);
        $this->assertEquals(
            "Attachment 'MAARCH/2025/D/1' won't be sent. " . _FINGERPRINT_DOESNT_MATCH_DOCSERVER_ERROR . ".",
            $result['errors'][0]
        );
    }

    public function testPrepareDocumentsWithValidAttachment(): void
    {
        $expectedRecipientContactId = 1;
        $this->mainResourceRepositoryMock->mainResources[] = (new MainResource())
            ->setResId(100)
            ->setChrono('MAARCH/2025/D/10')
            ->setSubject('Test subject')
            ->setIntegration((new Integration())->setInMailevaShipping(true));

        $this->resourceContactsRepositoryMock->resourceContacts = [
            (new ResourceContact())
                ->setId(1)
                ->setMainResource($this->mainResourceRepositoryMock->mainResources[0])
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
                )
                ->setMode(ResourceContactMode::RECIPIENT)
                ->setType(ResourceContactType::CONTACT)
        ];

        $this->attachmentRepositoryMock->attachmentsInMaileva = [
            (new Attachment())
                ->setResId(101)
                ->setMainResource($this->mainResourceRepositoryMock->mainResources[0])
                ->setChrono('MAARCH/2025/D/1')
                ->setTitle('Test attachment title')
                ->setRecipient(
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
                )
                ->setExternalId(['inShipping', true])
                ->setDocument(
                    (new Document())
                        ->setDocserverId('docserver-id')
                        ->setFileName('the-file.pdf')
                        ->setPath('file-path/')
                        ->setFileExtension('pdf')
                        ->setFingerprint('CONVERTED_FILE_FINGERPRINT')
                )
        ];
        $this->attachmentFileRetrieverFactoryMock::$fileSystemServiceMock = new FileSystemServiceMock();
        $this->attachmentFileRetrieverFactoryMock::$fileSystemServiceMock->fingerPrint = 'CONVERTED_FILE_FINGERPRINT';

        $result = $this->mailevaDocumentToSendPreparation->prepareDocuments([1]);

        // Vérification de la structure du résultat
        $this->assertIsArray($result);
        $this->assertArrayHasKey('documentByContact', $result);
        $this->assertArrayHasKey('errors', $result);

        // Vérification des contenus principaux
        $this->assertCount(1, $result['documentByContact']);
        $this->assertEmpty($result['errors']);
        $this->assertNotEmpty($result['documentByContact']);

        $documentKey = 'MAARCH/2025/D/10 - Test subject';
        $this->assertArrayHasKey($documentKey, $result['documentByContact']);
        $this->assertCount(1, $result['documentByContact'][$documentKey]);

        $documentDetails = $result['documentByContact'][$documentKey];

        // Vérification des informations du destinataire
        $this->assertArrayHasKey($expectedRecipientContactId, $documentDetails);
        $this->assertCount(2, $documentDetails[$expectedRecipientContactId]);

        $MainResourceDocument = $documentDetails[$expectedRecipientContactId][0];
        $AttachmentDocument = $documentDetails[$expectedRecipientContactId][1];

        // Vérification des détails de la ressource
        $this->assertArrayHasKey('resource', $MainResourceDocument);
        $this->assertArrayHasKey('fileContent', $MainResourceDocument);
        $this->assertInstanceOf(MainResourceInterface::class, $MainResourceDocument['resource']);
        $this->assertEquals(100, $MainResourceDocument['resource']->getResId());

        $this->assertArrayHasKey('resource', $AttachmentDocument);
        $this->assertArrayHasKey('fileContent', $AttachmentDocument);
        $this->assertInstanceOf(AttachmentInterface::class, $AttachmentDocument['resource']);
        $this->assertEquals(101, $AttachmentDocument['resource']->getResId());

        // Vérification du contenu du fichier
        $this->assertIsString($MainResourceDocument['fileContent']);
        $this->assertNotEmpty($MainResourceDocument['fileContent']);

        $this->assertIsString($AttachmentDocument['fileContent']);
        $this->assertNotEmpty($AttachmentDocument['fileContent']);
    }
}
