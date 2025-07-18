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

namespace MaarchCourrier\Tests\Unit\ExternalExport\Application\Maileva;

use DateTimeImmutable;
use MaarchCourrier\Contact\Domain\Contact;
use MaarchCourrier\Core\Domain\Attachment\AttachmentNotFoundProblem;
use MaarchCourrier\Core\Domain\MainResource\Problem\ResourceDoesNotExistProblem;
use MaarchCourrier\Core\Domain\MainResource\ResourceContactMode;
use MaarchCourrier\Core\Domain\MainResource\ResourceContactType;
use MaarchCourrier\Core\Domain\Problem\ParameterMustBeGreaterThanZeroException;
use MaarchCourrier\DocumentStorage\Domain\Problem\DocServerDoesNotExistProblem;
use MaarchCourrier\DocumentStorage\Domain\Problem\DocumentFingerprintDoesNotMatchInDocServerProblem;
use MaarchCourrier\DocumentStorage\Domain\Problem\FileNotFoundInDocServerProblem;
use MaarchCourrier\Entity\Domain\Entity;
use MaarchCourrier\ExternalExport\Application\Maileva\MailevaContactExporter;
use MaarchCourrier\ExternalExport\Application\Maileva\MailevaConfiguration;
use MaarchCourrier\ExternalExport\Application\Maileva\MailevaDocumentToSendPreparation;
use MaarchCourrier\ExternalExport\Application\Maileva\MailevaShippingFeeCalculation;
use MaarchCourrier\ExternalExport\Application\Maileva\SendToMaileva;
use MaarchCourrier\ExternalExport\Domain\Maileva\MailevaTemplate;
use MaarchCourrier\ExternalExport\Domain\Maileva\Problem\MailevaConfigNotFoundProblem;
use MaarchCourrier\ExternalExport\Domain\Maileva\Problem\MailevaCouldNotGetAuthTokenProblem;
use MaarchCourrier\ExternalExport\Domain\Maileva\Problem\MailevaIsDisabledProblem;
use MaarchCourrier\ExternalExport\Domain\Maileva\Problem\MailevaTemplateNotFoundProblem;
use MaarchCourrier\MainResource\Domain\Integration;
use MaarchCourrier\MainResource\Domain\MainResource;
use MaarchCourrier\MainResource\Domain\ResourceContact;
use MaarchCourrier\Tests\Unit\Attachment\AttachmentFileRetrieverFactoryMock;
use MaarchCourrier\Tests\Unit\Attachment\Mock\AttachmentRepositoryMock;
use MaarchCourrier\Tests\Unit\Contact\Mock\AfnorContactServiceMock;
use MaarchCourrier\Tests\Unit\Core\Mock\ConfigurationRepositoryMock;
use MaarchCourrier\Tests\Unit\Core\Mock\EnvironmentMock;
use MaarchCourrier\Tests\Unit\DocumentStorage\Mock\FileSystemServiceMock;
use MaarchCourrier\Tests\Unit\ExternalExport\Fake\Maileva\MailevaApiServiceFake;
use MaarchCourrier\Tests\Unit\ExternalExport\Mock\ExternalFieldUpdaterServiceSpy;
use MaarchCourrier\Tests\Unit\ExternalExport\Mock\Maileva\MailevaTemplateRepositoryMock;
use MaarchCourrier\Tests\Unit\ExternalExport\Mock\Maileva\ShippingRepositoryMock;
use MaarchCourrier\Tests\Unit\MainResource\Factory\RetrieveMainResourceFileFactoryMock;
use MaarchCourrier\Tests\Unit\MainResource\Mock\MainResourceRepositoryMock;
use MaarchCourrier\Tests\Unit\MainResource\Mock\ResourceContactsRepositoryMock;
use MaarchCourrier\Tests\Unit\User\Mock\CurrentUserInformationsMock;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;
use Resource\Domain\Exceptions\ConvertedResultException;
use Resource\Domain\Exceptions\ResourceDocserverDoesNotExistException;
use Resource\Domain\Exceptions\ResourceDoesNotExistException;
use Resource\Domain\Exceptions\ResourceFailedToGetDocumentFromDocserverException;
use Resource\Domain\Exceptions\ResourceFingerPrintDoesNotMatchException;
use Resource\Domain\Exceptions\ResourceHasNoFileException;
use Resource\Domain\Exceptions\ResourceNotFoundInDocserverException;

class SendToMailevaTest extends TestCase
{
    public MainResourceRepositoryMock $mainResourceRepositoryMock;
    public ConfigurationRepositoryMock $configurationRepositoryMock;
    public MailevaTemplateRepositoryMock $mailevaTemplateRepositoryMock;
    public ResourceContactsRepositoryMock $resourceContactsRepositoryMock;
    public AttachmentRepositoryMock $attachmentRepositoryMock;
    public AfnorContactServiceMock $afnorContactServiceMock;
    public MailevaApiServiceFake $mailevaApiServiceFake;
    public ExternalFieldUpdaterServiceSpy $externalExportServiceSpy;
    public SendToMaileva $sendToMaileva;

    public function setUp(): void
    {
        $logger = new NullLogger();
        $environment = new EnvironmentMock();
        $this->mainResourceRepositoryMock = new MainResourceRepositoryMock();
        $this->configurationRepositoryMock = new ConfigurationRepositoryMock();
        $this->mailevaTemplateRepositoryMock = new MailevaTemplateRepositoryMock();
        $this->resourceContactsRepositoryMock = new ResourceContactsRepositoryMock();
        $this->attachmentRepositoryMock = new AttachmentRepositoryMock();
        $this->afnorContactServiceMock = new AfnorContactServiceMock();
        $this->mailevaApiServiceFake = new MailevaApiServiceFake();
        $this->externalExportServiceSpy = new ExternalFieldUpdaterServiceSpy();

        $mailevaContactExporter = new MailevaContactExporter($logger, $this->afnorContactServiceMock);

        $mailevaDocumentToSendPreparation = new MailevaDocumentToSendPreparation(
            $environment,
            new NullLogger(),
            $this->mainResourceRepositoryMock,
            $this->attachmentRepositoryMock,
            $this->resourceContactsRepositoryMock,
            $mailevaContactExporter,
            new RetrieveMainResourceFileFactoryMock(),
            new AttachmentFileRetrieverFactoryMock(),
            new FileSystemServiceMock()
        );

        $mailevaShippingFeeCalculation = new MailevaShippingFeeCalculation(
            new RetrieveMainResourceFileFactoryMock(),
            new AttachmentFileRetrieverFactoryMock(),
            new FileSystemServiceMock()
        );

        $this->sendToMaileva = new SendToMaileva(
            $environment,
            $logger,
            new MailevaConfiguration($this->configurationRepositoryMock),
            $this->mailevaTemplateRepositoryMock,
            $mailevaDocumentToSendPreparation,
            $this->mailevaApiServiceFake,
            $this->afnorContactServiceMock,
            $this->externalExportServiceSpy,
            new CurrentUserInformationsMock(),
            new ShippingRepositoryMock(),
            $mailevaShippingFeeCalculation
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
            ->setOptions(['shapingOptions' => [], 'sendMode' => 'fast'])
            ->setFee([])
            ->setEntities(null)
            ->setAccount(['id' => 'account-id'])
            ->setSubscriptions([])
            ->setTokenMinLat(new DateTimeImmutable());

        $this->mainResourceRepositoryMock->mainResources[] = (new MainResource())
            ->setResId(100)
            ->setChrono('MAARCH/2025/D/10')
            ->setSubject('Test subject')
            ->setIntegration((new Integration())->setInMailevaShipping(true))
            ->setDestination((new Entity())->setId(1));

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
    }

    /**
     * @throws ConvertedResultException
     * @throws DocServerDoesNotExistProblem
     * @throws AttachmentNotFoundProblem
     * @throws ResourceNotFoundInDocserverException
     * @throws ParameterMustBeGreaterThanZeroException
     * @throws ResourceHasNoFileException
     * @throws ResourceDoesNotExistException
     * @throws FileNotFoundInDocServerProblem
     * @throws ResourceDoesNotExistProblem
     * @throws MailevaIsDisabledProblem
     * @throws ResourceDocserverDoesNotExistException
     * @throws DocumentFingerprintDoesNotMatchInDocServerProblem
     * @throws MailevaTemplateNotFoundProblem
     * @throws ResourceFailedToGetDocumentFromDocserverException
     * @throws ResourceFingerPrintDoesNotMatchException
     * @throws MailevaConfigNotFoundProblem
     */
    public function testCannotSendToMailevaWithoutTheConfiguration(): void
    {
        $this->configurationRepositoryMock->doesExist = false;
        $this->expectExceptionObject(new MailevaConfigNotFoundProblem());
        $this->sendToMaileva->send(1, 1, [100]);
    }

    /**
     * @throws ConvertedResultException
     * @throws DocServerDoesNotExistProblem
     * @throws AttachmentNotFoundProblem
     * @throws ParameterMustBeGreaterThanZeroException
     * @throws ResourceNotFoundInDocserverException
     * @throws ResourceHasNoFileException
     * @throws ResourceDoesNotExistException
     * @throws FileNotFoundInDocServerProblem
     * @throws ResourceDoesNotExistProblem
     * @throws MailevaIsDisabledProblem
     * @throws DocumentFingerprintDoesNotMatchInDocServerProblem
     * @throws MailevaTemplateNotFoundProblem
     * @throws ResourceDocserverDoesNotExistException
     * @throws ResourceFailedToGetDocumentFromDocserverException
     * @throws MailevaConfigNotFoundProblem
     * @throws ResourceFingerPrintDoesNotMatchException
     */
    public function testCannotSendToMailevaWithoutAnEnabledConfiguration(): void
    {
        $this->configurationRepositoryMock->configurationValue['enabled'] = false;
        $this->expectExceptionObject(new MailevaIsDisabledProblem());
        $this->sendToMaileva->send(1, 1, [100]);
    }

    /**
     * @throws ConvertedResultException
     * @throws DocServerDoesNotExistProblem
     * @throws AttachmentNotFoundProblem
     * @throws ResourceNotFoundInDocserverException
     * @throws ParameterMustBeGreaterThanZeroException
     * @throws ResourceHasNoFileException
     * @throws ResourceDoesNotExistException
     * @throws FileNotFoundInDocServerProblem
     * @throws ResourceDoesNotExistProblem
     * @throws MailevaIsDisabledProblem
     * @throws MailevaTemplateNotFoundProblem
     * @throws ResourceDocserverDoesNotExistException
     * @throws DocumentFingerprintDoesNotMatchInDocServerProblem
     * @throws ResourceFailedToGetDocumentFromDocserverException
     * @throws MailevaConfigNotFoundProblem
     * @throws ResourceFingerPrintDoesNotMatchException
     */
    public function testCannotSendToMailevaWithoutMailevaTemplateConfiguration(): void
    {
        $this->mailevaTemplateRepositoryMock->doesTemplateExist = false;
        $this->expectExceptionObject(new MailevaTemplateNotFoundProblem());
        $this->sendToMaileva->send(1, 1, [100]);
    }

    /**
     * @throws ConvertedResultException
     * @throws DocServerDoesNotExistProblem
     * @throws AttachmentNotFoundProblem
     * @throws ParameterMustBeGreaterThanZeroException
     * @throws ResourceNotFoundInDocserverException
     * @throws ResourceHasNoFileException
     * @throws ResourceDoesNotExistException
     * @throws FileNotFoundInDocServerProblem
     * @throws ResourceDoesNotExistProblem
     * @throws MailevaIsDisabledProblem
     * @throws DocumentFingerprintDoesNotMatchInDocServerProblem
     * @throws MailevaTemplateNotFoundProblem
     * @throws ResourceDocserverDoesNotExistException
     * @throws ResourceFailedToGetDocumentFromDocserverException
     * @throws MailevaConfigNotFoundProblem
     * @throws ResourceFingerPrintDoesNotMatchException
     */
    public function testCannotSendToMailevaWithoutAuthTokenFromMaileva(): void
    {
        $this->mailevaApiServiceFake->couldFetchAuthToken = false;
        $this->expectExceptionObject(new MailevaCouldNotGetAuthTokenProblem('Api error test', 400));
        $this->sendToMaileva->send(1, 1, [$this->mainResourceRepositoryMock->mainResources[0]->getResId()]);
    }

    /**
     * @throws ConvertedResultException
     * @throws DocServerDoesNotExistProblem
     * @throws AttachmentNotFoundProblem
     * @throws ParameterMustBeGreaterThanZeroException
     * @throws ResourceNotFoundInDocserverException
     * @throws ResourceHasNoFileException
     * @throws ResourceDoesNotExistException
     * @throws FileNotFoundInDocServerProblem
     * @throws ResourceDoesNotExistProblem
     * @throws MailevaIsDisabledProblem
     * @throws MailevaTemplateNotFoundProblem
     * @throws ResourceDocserverDoesNotExistException
     * @throws DocumentFingerprintDoesNotMatchInDocServerProblem
     * @throws ResourceFailedToGetDocumentFromDocserverException
     * @throws MailevaConfigNotFoundProblem
     * @throws ResourceFingerPrintDoesNotMatchException
     */
    public function testReturnPotentialErrorsWhenPreparingDocuments(): void
    {
        $this->resourceContactsRepositoryMock->resourceContacts[] = (new ResourceContact())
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
            ->setType(ResourceContactType::CONTACT);

        $result = $this->sendToMaileva->send(1, 1, [$this->mainResourceRepositoryMock->mainResources[0]->getResId()]);

        $this->assertIsArray($result);
        $this->assertArrayHasKey('warnings', $result);
        $this->assertCount(1, $result['warnings']);
        $this->assertIsArray($result['warnings']);
        $this->assertIsString($result['warnings'][0]);
        $expected = _THE_CONTACT_POSTAL_ADDRESS . " " . _OF . " '2 MyFirstName MyLastName' " . _IS_NOT_IN_FRANCE;
        $this->assertEquals(
            "MainResource MAARCH/2025/D/10 won't be send : $expected. Skip.",
            $result['warnings'][0]
        );
    }

    /**
     * @throws ConvertedResultException
     * @throws DocServerDoesNotExistProblem
     * @throws AttachmentNotFoundProblem
     * @throws ResourceNotFoundInDocserverException
     * @throws ParameterMustBeGreaterThanZeroException
     * @throws ResourceHasNoFileException
     * @throws ResourceDoesNotExistException
     * @throws FileNotFoundInDocServerProblem
     * @throws ResourceDoesNotExistProblem
     * @throws MailevaIsDisabledProblem
     * @throws ResourceDocserverDoesNotExistException
     * @throws DocumentFingerprintDoesNotMatchInDocServerProblem
     * @throws MailevaTemplateNotFoundProblem
     * @throws ResourceFailedToGetDocumentFromDocserverException
     * @throws ResourceFingerPrintDoesNotMatchException
     * @throws MailevaConfigNotFoundProblem
     */
    public function testSendToMailevaEvenAnErrorWhenSenderAddressIsNotValid(): void
    {
        $this->afnorContactServiceMock->afnorByCurrentUserPrimaryEntity[2] = '';

        $result = $this->sendToMaileva->send(1, 1, [$this->mainResourceRepositoryMock->mainResources[0]->getResId()]);

        $this->assertIsArray($result);
        $this->assertArrayHasKey('warnings', $result);
        $this->assertCount(1, $result['warnings']);
        $this->assertIsArray($result['warnings']);
        $this->assertIsString($result['warnings'][0]);
        $this->assertEquals(
            "The Sender primary entity address is not filled enough. It won’t be added to all sendings.",
            $result['warnings'][0]
        );
    }

    /**
     * @throws ConvertedResultException
     * @throws DocServerDoesNotExistProblem
     * @throws AttachmentNotFoundProblem
     * @throws ParameterMustBeGreaterThanZeroException
     * @throws ResourceNotFoundInDocserverException
     * @throws ResourceHasNoFileException
     * @throws ResourceDoesNotExistException
     * @throws FileNotFoundInDocServerProblem
     * @throws ResourceDoesNotExistProblem
     * @throws MailevaIsDisabledProblem
     * @throws DocumentFingerprintDoesNotMatchInDocServerProblem
     * @throws MailevaTemplateNotFoundProblem
     * @throws ResourceDocserverDoesNotExistException
     * @throws ResourceFailedToGetDocumentFromDocserverException
     * @throws MailevaConfigNotFoundProblem
     * @throws ResourceFingerPrintDoesNotMatchException
     */
    public function testCannotSendDocumentToMailevaWhenAProblemOccurredWhenMailevaSendingCreation(): void
    {
        $this->mailevaApiServiceFake->couldCreatSending = false;

        $result = $this->sendToMaileva->send(1, 1, [$this->mainResourceRepositoryMock->mainResources[0]->getResId()]);

        $this->assertIsArray($result);
        $this->assertArrayHasKey('warnings', $result);
        $this->assertCount(1, $result['warnings']);
        $this->assertIsArray($result['warnings']);
        $this->assertIsString($result['warnings'][0]);
        $this->assertEquals(
            _MAILEVA_API_COULD_NOT_CREATE_SENDING_ . " : Api error test",
            $result['warnings'][0]
        );
    }

    /**
     * @throws ConvertedResultException
     * @throws DocServerDoesNotExistProblem
     * @throws AttachmentNotFoundProblem
     * @throws ResourceNotFoundInDocserverException
     * @throws ParameterMustBeGreaterThanZeroException
     * @throws ResourceHasNoFileException
     * @throws ResourceDoesNotExistException
     * @throws FileNotFoundInDocServerProblem
     * @throws ResourceDoesNotExistProblem
     * @throws MailevaIsDisabledProblem
     * @throws ResourceDocserverDoesNotExistException
     * @throws DocumentFingerprintDoesNotMatchInDocServerProblem
     * @throws MailevaTemplateNotFoundProblem
     * @throws ResourceFailedToGetDocumentFromDocserverException
     * @throws ResourceFingerPrintDoesNotMatchException
     * @throws MailevaConfigNotFoundProblem
     */
    public function testCannotSendDocumentToMailevaWhenAProblemOccurredWhenSettingADocumentToMaileva(): void
    {
        $this->mailevaApiServiceFake->couldSetDocument = false;

        $result = $this->sendToMaileva->send(1, 1, [$this->mainResourceRepositoryMock->mainResources[0]->getResId()]);

        $this->assertIsArray($result);
        $this->assertArrayHasKey('warnings', $result);
        $this->assertCount(2, $result['warnings']);
        $this->assertIsArray($result['warnings']);
        $this->assertIsString($result['warnings'][0]);
        $this->assertEquals(
            _MAILEVA_API_COULD_NOT_CREATE_DOCUMENT_ . " : Api error test",
            $result['warnings'][0]
        );

        //Also test if no document were transmitted
        //Because there's only one document here
        $this->assertIsString($result['warnings'][1]);
        $this->assertEquals(_NO_DOCUMENTS_WERE_TRANSMITTED_TO_MAILEVA_, $result['warnings'][1]);
    }

    /**
     * @throws ConvertedResultException
     * @throws DocServerDoesNotExistProblem
     * @throws AttachmentNotFoundProblem
     * @throws ParameterMustBeGreaterThanZeroException
     * @throws ResourceNotFoundInDocserverException
     * @throws ResourceHasNoFileException
     * @throws ResourceDoesNotExistException
     * @throws FileNotFoundInDocServerProblem
     * @throws ResourceDoesNotExistProblem
     * @throws MailevaIsDisabledProblem
     * @throws MailevaTemplateNotFoundProblem
     * @throws ResourceDocserverDoesNotExistException
     * @throws DocumentFingerprintDoesNotMatchInDocServerProblem
     * @throws ResourceFailedToGetDocumentFromDocserverException
     * @throws MailevaConfigNotFoundProblem
     * @throws ResourceFingerPrintDoesNotMatchException
     */
    public function testCannotSendDocumentToMailevaWhenAProblemOccurredWhenSettingARecipientToMaileva(): void
    {
        $this->mailevaApiServiceFake->couldSetRecipient = false;

        $result = $this->sendToMaileva->send(1, 1, [$this->mainResourceRepositoryMock->mainResources[0]->getResId()]);

        $this->assertIsArray($result);
        $this->assertArrayHasKey('warnings', $result);
        $this->assertCount(1, $result['warnings']);
        $this->assertIsArray($result['warnings']);
        $this->assertIsString($result['warnings'][0]);
        $this->assertEquals(
            _MAILEVA_API_COULD_NOT_ADD_RECIPIENT_ . " : Api error test",
            $result['warnings'][0]
        );
    }

    /**
     * @throws ConvertedResultException
     * @throws DocServerDoesNotExistProblem
     * @throws AttachmentNotFoundProblem
     * @throws ResourceNotFoundInDocserverException
     * @throws ParameterMustBeGreaterThanZeroException
     * @throws ResourceHasNoFileException
     * @throws ResourceDoesNotExistException
     * @throws FileNotFoundInDocServerProblem
     * @throws ResourceDoesNotExistProblem
     * @throws MailevaIsDisabledProblem
     * @throws ResourceDocserverDoesNotExistException
     * @throws DocumentFingerprintDoesNotMatchInDocServerProblem
     * @throws MailevaTemplateNotFoundProblem
     * @throws ResourceFailedToGetDocumentFromDocserverException
     * @throws ResourceFingerPrintDoesNotMatchException
     * @throws MailevaConfigNotFoundProblem
     */
    public function testCannotSendDocumentToMailevaWhenAProblemOccurredWhenSettingOptionsToMaileva(): void
    {
        $this->mailevaApiServiceFake->couldSetOptions = false;

        $result = $this->sendToMaileva->send(1, 1, [$this->mainResourceRepositoryMock->mainResources[0]->getResId()]);

        $this->assertIsArray($result);
        $this->assertArrayHasKey('warnings', $result);
        $this->assertCount(1, $result['warnings']);
        $this->assertIsArray($result['warnings']);
        $this->assertIsString($result['warnings'][0]);
        $this->assertEquals(
            _MAILEVA_API_UNABLE_TO_SET_OPTIONS_ . " : Api error test",
            $result['warnings'][0]
        );
    }

    /**
     * @throws ConvertedResultException
     * @throws DocServerDoesNotExistProblem
     * @throws AttachmentNotFoundProblem
     * @throws ParameterMustBeGreaterThanZeroException
     * @throws ResourceNotFoundInDocserverException
     * @throws ResourceHasNoFileException
     * @throws ResourceDoesNotExistException
     * @throws FileNotFoundInDocServerProblem
     * @throws ResourceDoesNotExistProblem
     * @throws MailevaIsDisabledProblem
     * @throws MailevaTemplateNotFoundProblem
     * @throws ResourceDocserverDoesNotExistException
     * @throws DocumentFingerprintDoesNotMatchInDocServerProblem
     * @throws ResourceFailedToGetDocumentFromDocserverException
     * @throws MailevaConfigNotFoundProblem
     * @throws ResourceFingerPrintDoesNotMatchException
     */
    public function testCannotSendDocumentToMailevaWhenAProblemOccurredWhenSendingToMaileva(): void
    {
        $this->mailevaApiServiceFake->couldSend = false;

        $result = $this->sendToMaileva->send(1, 1, [$this->mainResourceRepositoryMock->mainResources[0]->getResId()]);

        $this->assertIsArray($result);
        $this->assertArrayHasKey('warnings', $result);
        $this->assertCount(1, $result['warnings']);
        $this->assertIsArray($result['warnings']);
        $this->assertIsString($result['warnings'][0]);
        $this->assertEquals(
            _MAILEVA_API_UNABLE_TO_SUBMIT_SENDING_ . " : Api error test",
            $result['warnings'][0]
        );
    }

    /**
     * @throws ConvertedResultException
     * @throws DocServerDoesNotExistProblem
     * @throws AttachmentNotFoundProblem
     * @throws ParameterMustBeGreaterThanZeroException
     * @throws ResourceNotFoundInDocserverException
     * @throws ResourceHasNoFileException
     * @throws ResourceDoesNotExistException
     * @throws FileNotFoundInDocServerProblem
     * @throws ResourceDoesNotExistProblem
     * @throws MailevaIsDisabledProblem
     * @throws DocumentFingerprintDoesNotMatchInDocServerProblem
     * @throws MailevaTemplateNotFoundProblem
     * @throws ResourceDocserverDoesNotExistException
     * @throws ResourceFailedToGetDocumentFromDocserverException
     * @throws MailevaConfigNotFoundProblem
     * @throws ResourceFingerPrintDoesNotMatchException
     */
    public function testCannotDeleteSendingFromMaileva(): void
    {
        $this->mailevaApiServiceFake->couldSetDocument = false;
        $this->mailevaApiServiceFake->couldDeleteSending = false;

        $result = $this->sendToMaileva->send(1, 1, [$this->mainResourceRepositoryMock->mainResources[0]->getResId()]);

        $this->assertIsArray($result);
        $this->assertArrayHasKey('warnings', $result);
        $this->assertIsArray($result['warnings']);
        $this->assertContains(
            _MAILEVA_API_COULD_NOT_CREATE_DOCUMENT_ . " : Api error test",
            $result['warnings']
        );
        $this->assertContains(
            _MAILEVA_API_UNABLE_TO_DELETE_SENDING_ . " : Api error test",
            $result['warnings']
        );
    }
}
