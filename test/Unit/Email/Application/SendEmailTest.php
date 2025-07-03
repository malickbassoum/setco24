<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Send Email Test class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\Email\Application;

use DateTimeImmutable;
use MaarchCourrier\Core\Domain\Attachment\AttachmentNotFoundProblem;
use MaarchCourrier\Core\Domain\Attachment\Port\AttachmentFileRetrieverFactoryInterface;
use MaarchCourrier\Core\Domain\Configuration\Configuration;
use MaarchCourrier\Core\Domain\Entity\Port\EntityRepositoryInterface;
use MaarchCourrier\Core\Domain\MainResource\Port\RetrieveMainResourceFileFactoryInterface;
use MaarchCourrier\Core\Domain\MainResource\Port\RetrieveOriginalMainResourceFileFactoryInterface;
use MaarchCourrier\Core\Domain\MessageExchange\Port\MessageExchangeFileServiceInterface;
use MaarchCourrier\Core\Domain\Note\Port\GenerateEncodedPdfFactoryInterface;
use MaarchCourrier\Core\Domain\Note\Problem\CouldNotFindNotesProblem;
use MaarchCourrier\Core\Domain\Problem\Configuration\EmailServerConfigurationNotFoundProblem;
use MaarchCourrier\Core\Domain\Problem\ParameterArrayCanNotBeEmptyProblem;
use MaarchCourrier\Core\Domain\Problem\ParameterMustBeGreaterThanZeroException;
use MaarchCourrier\DocumentStorage\Domain\Problem\DocServerDoesNotExistProblem;
use MaarchCourrier\DocumentStorage\Domain\Problem\DocumentFingerprintDoesNotMatchInDocServerProblem;
use MaarchCourrier\DocumentStorage\Domain\Problem\FileNotFoundInDocServerProblem;
use MaarchCourrier\Email\Application\SendEmail;
use MaarchCourrier\Email\Domain\AdminEmailServerPrivilege;
use MaarchCourrier\Email\Domain\Email;
use MaarchCourrier\Email\Domain\EmailStatus;
use MaarchCourrier\Email\Domain\Port\EmailInterface;
use MaarchCourrier\Tests\Unit\Attachment\AttachmentFileRetrieverFactoryMock;
use MaarchCourrier\Tests\Unit\Email\EmailServiceAdapterFake;
use MaarchCourrier\Tests\Unit\Entity\Mock\EntityRepositoryMock;
use MaarchCourrier\Tests\Unit\MainResource\Factory\RetrieveMainResourceFileFactoryMock;
use MaarchCourrier\Tests\Unit\MainResource\Factory\RetrieveOriginalMainResourceFileFactoryMock;
use MaarchCourrier\Tests\Unit\MessageExchangeService\Mock\MessageExchangeFileServiceMock;
use MaarchCourrier\Tests\Unit\Note\Factory\GenerateEncodedPdfFactoryMock;
use MaarchCourrier\User\Domain\User;
use PHPUnit\Framework\TestCase;
use Resource\Domain\Exceptions\ConvertedResultException;
use Resource\Domain\Exceptions\ResourceDocserverDoesNotExistException;
use Resource\Domain\Exceptions\ResourceDoesNotExistException;
use Resource\Domain\Exceptions\ResourceFailedToGetDocumentFromDocserverException;
use Resource\Domain\Exceptions\ResourceFingerPrintDoesNotMatchException;
use Resource\Domain\Exceptions\ResourceHasNoFileException;
use Resource\Domain\Exceptions\ResourceNotFoundInDocserverException;

class SendEmailTest extends TestCase
{
    public EmailServiceAdapterFake $emailServiceAdapterFake;
    public EntityRepositoryInterface $entityRepository;
    public MessageExchangeFileServiceInterface $messageExchangeFileService;
    public RetrieveOriginalMainResourceFileFactoryInterface $retrieveOriginalMainResourceFileFactory;
    public RetrieveMainResourceFileFactoryInterface $retrieveMainResourceFileFactory;
    public AttachmentFileRetrieverFactoryInterface $attachmentFileRetrieverFactory;
    public GenerateEncodedPdfFactoryInterface $generateEncodedPdfFactory;
    public SendEmail $sendEmail;
    public EmailInterface $email;

    public function setUp(): void
    {
        $sendByUser = new User();
        $this->email = (new Email())
            ->setId(1)
            ->setUser($sendByUser)
            ->setSender(['email' => 'sender.1@maarch.com'])
            ->setRecipients(['recipient.1@maarch.com'])
            ->setCc(['cc.1@maarch.com'])
            ->setCci(['bcc.1@maarch.com'])
            ->setObject('Test object')
            ->setBody('Test body')
            ->setDocuments([])
            ->setIsHtml(false)
            ->setStatus(EmailStatus::WAITING)
            ->setMessageExchangeId(null)
            ->setCreationDate(new DateTimeImmutable())
            ->setSendDate(new DateTimeImmutable());

        $this->emailServiceAdapterFake = new EmailServiceAdapterFake();
        $this->entityRepository = new EntityRepositoryMock();
        $this->messageExchangeFileService = new MessageExchangeFileServiceMock();
        $this->retrieveOriginalMainResourceFileFactory = new RetrieveOriginalMainResourceFileFactoryMock();
        $this->retrieveMainResourceFileFactory = new RetrieveMainResourceFileFactoryMock();
        $this->attachmentFileRetrieverFactory = new AttachmentFileRetrieverFactoryMock();
        $this->generateEncodedPdfFactory = new GenerateEncodedPdfFactoryMock();
        $this->sendEmail = new SendEmail(
            $this->emailServiceAdapterFake,
            $this->entityRepository,
            $this->messageExchangeFileService,
            $this->retrieveOriginalMainResourceFileFactory,
            $this->retrieveMainResourceFileFactory,
            $this->attachmentFileRetrieverFactory,
            $this->generateEncodedPdfFactory
        );
    }

    /**
     * @return void
     * @throws EmailServerConfigurationNotFoundProblem
     * @throws AttachmentNotFoundProblem
     * @throws CouldNotFindNotesProblem
     * @throws ParameterArrayCanNotBeEmptyProblem
     * @throws ParameterMustBeGreaterThanZeroException
     * @throws DocServerDoesNotExistProblem
     * @throws DocumentFingerprintDoesNotMatchInDocServerProblem
     * @throws FileNotFoundInDocServerProblem
     * @throws ConvertedResultException
     * @throws ResourceDocserverDoesNotExistException
     * @throws ResourceDoesNotExistException
     * @throws ResourceFailedToGetDocumentFromDocserverException
     * @throws ResourceFingerPrintDoesNotMatchException
     * @throws ResourceHasNoFileException
     * @throws ResourceNotFoundInDocserverException
     */
    public function testCannotSendEmailWithoutEmailServerConfigured(): void
    {
        $this->expectExceptionObject(new EmailServerConfigurationNotFoundProblem());
        $this->sendEmail->execute($this->email);
    }

    /**
     * @return void
     * @throws AttachmentNotFoundProblem
     * @throws ConvertedResultException
     * @throws CouldNotFindNotesProblem
     * @throws DocServerDoesNotExistProblem
     * @throws DocumentFingerprintDoesNotMatchInDocServerProblem
     * @throws EmailServerConfigurationNotFoundProblem
     * @throws FileNotFoundInDocServerProblem
     * @throws ParameterArrayCanNotBeEmptyProblem
     * @throws ParameterMustBeGreaterThanZeroException
     * @throws ResourceDocserverDoesNotExistException
     * @throws ResourceDoesNotExistException
     * @throws ResourceFailedToGetDocumentFromDocserverException
     * @throws ResourceFingerPrintDoesNotMatchException
     * @throws ResourceHasNoFileException
     * @throws ResourceNotFoundInDocserverException
     */
    public function testSendEmailWithoutRedundantEmailAddresses(): void
    {
        $this->email->setRecipients(['recipient.1@maarch.com', 'cc.1@maarch.com', 'cc.1@maarch.com']);
        $this->email->setCc(['cc.1@maarch.com', 'bcc.1@maarch.com']);
        $this->email->setCci(['bcc.1@maarch.com', 'recipient.1@maarch.com']);
        $sendMailConfig = (new Configuration())
            ->setId(1)
            ->setPrivilege((new AdminEmailServerPrivilege())->getName())
            ->setValue(['from' => 'test@email.com']);
        $this->sendEmail->setEmailServerConfig($sendMailConfig);

        $this->sendEmail->execute($this->email);

        $this->assertEquals(
            json_encode(['recipient.1@maarch.com', 'cc.1@maarch.com']),
            json_encode($this->emailServiceAdapterFake->pastRecipientEmails)
        );
        $this->assertEquals(
            json_encode(['bcc.1@maarch.com']),
            json_encode($this->emailServiceAdapterFake->pastCcEmails)
        );
        $this->assertEquals('[]', json_encode($this->emailServiceAdapterFake->pastBccEmails));
    }

    /**
     * @return void
     * @throws AttachmentNotFoundProblem
     * @throws ConvertedResultException
     * @throws CouldNotFindNotesProblem
     * @throws DocServerDoesNotExistProblem
     * @throws DocumentFingerprintDoesNotMatchInDocServerProblem
     * @throws EmailServerConfigurationNotFoundProblem
     * @throws FileNotFoundInDocServerProblem
     * @throws ParameterArrayCanNotBeEmptyProblem
     * @throws ParameterMustBeGreaterThanZeroException
     * @throws ResourceDocserverDoesNotExistException
     * @throws ResourceDoesNotExistException
     * @throws ResourceFailedToGetDocumentFromDocserverException
     * @throws ResourceFingerPrintDoesNotMatchException
     * @throws ResourceHasNoFileException
     * @throws ResourceNotFoundInDocserverException
     */
    public function testExpectSenderEmailToBeFromEmailObject(): void
    {
        $sendMailConfig = (new Configuration())
            ->setId(1)
            ->setPrivilege((new AdminEmailServerPrivilege())->getName())
            ->setValue(['from' => 'test@email.com']);
        $this->sendEmail->setEmailServerConfig($sendMailConfig);

        $this->sendEmail->execute($this->email);

        $this->assertEquals($this->email->getSender()['email'], $this->emailServiceAdapterFake->senderEmail);
        $this->assertEquals($this->email->getUser()->getFullName(), $this->emailServiceAdapterFake->senderName);
    }

    /**
     * @return void
     * @throws AttachmentNotFoundProblem
     * @throws ConvertedResultException
     * @throws CouldNotFindNotesProblem
     * @throws DocServerDoesNotExistProblem
     * @throws DocumentFingerprintDoesNotMatchInDocServerProblem
     * @throws EmailServerConfigurationNotFoundProblem
     * @throws FileNotFoundInDocServerProblem
     * @throws ParameterArrayCanNotBeEmptyProblem
     * @throws ParameterMustBeGreaterThanZeroException
     * @throws ResourceDocserverDoesNotExistException
     * @throws ResourceDoesNotExistException
     * @throws ResourceFailedToGetDocumentFromDocserverException
     * @throws ResourceFingerPrintDoesNotMatchException
     * @throws ResourceHasNoFileException
     * @throws ResourceNotFoundInDocserverException
     */
    public function testExpectSenderEmailToBeFromEmailServerConfig(): void
    {
        $this->email->setSender([]);
        $sendMailConfig = (new Configuration())
            ->setId(1)
            ->setPrivilege((new AdminEmailServerPrivilege())->getName())
            ->setValue(['from' => 'test@email.com']);
        $this->sendEmail->setEmailServerConfig($sendMailConfig);

        $this->sendEmail->execute($this->email);

        $this->assertEquals($sendMailConfig->getValue()['from'], $this->emailServiceAdapterFake->senderEmail);
        $this->assertEquals($this->email->getUser()->getFullName(), $this->emailServiceAdapterFake->senderName);
    }

    /**
     * @return void
     * @throws AttachmentNotFoundProblem
     * @throws ConvertedResultException
     * @throws CouldNotFindNotesProblem
     * @throws DocServerDoesNotExistProblem
     * @throws DocumentFingerprintDoesNotMatchInDocServerProblem
     * @throws EmailServerConfigurationNotFoundProblem
     * @throws FileNotFoundInDocServerProblem
     * @throws ParameterArrayCanNotBeEmptyProblem
     * @throws ParameterMustBeGreaterThanZeroException
     * @throws ResourceDocserverDoesNotExistException
     * @throws ResourceDoesNotExistException
     * @throws ResourceFailedToGetDocumentFromDocserverException
     * @throws ResourceFingerPrintDoesNotMatchException
     * @throws ResourceHasNoFileException
     * @throws ResourceNotFoundInDocserverException
     */
    public function testExpectSenderNameToBeFromUserEntityLabel(): void
    {
        $this->entityRepository->entityArray = [
            'id'           => 1,
            'entity_id'    => 'ENTITY_TEST',
            'entity_label' => 'Entité test',
            'short_label'  => 'Entité test',
            'entity_type'  => 'Direction',
            'enabled'      => 'true',
        ];
        $this->email->setSender(['email' => 'sender.1@maarch.com', 'entityId' => 1]);
        $sendMailConfig = (new Configuration())
            ->setId(1)
            ->setPrivilege((new AdminEmailServerPrivilege())->getName())
            ->setValue(['from' => 'test@email.com']);
        $this->sendEmail->setEmailServerConfig($sendMailConfig);

        $this->sendEmail->execute($this->email);

        $this->assertEquals($this->email->getSender()['email'], $this->emailServiceAdapterFake->senderEmail);
        $this->assertEquals(
            $this->entityRepository->entityArray['short_label'],
            $this->emailServiceAdapterFake->senderName
        );
    }

    /**
     * @return void
     * @throws AttachmentNotFoundProblem
     * @throws ConvertedResultException
     * @throws CouldNotFindNotesProblem
     * @throws DocServerDoesNotExistProblem
     * @throws DocumentFingerprintDoesNotMatchInDocServerProblem
     * @throws EmailServerConfigurationNotFoundProblem
     * @throws FileNotFoundInDocServerProblem
     * @throws ParameterArrayCanNotBeEmptyProblem
     * @throws ParameterMustBeGreaterThanZeroException
     * @throws ResourceDocserverDoesNotExistException
     * @throws ResourceDoesNotExistException
     * @throws ResourceFailedToGetDocumentFromDocserverException
     * @throws ResourceFingerPrintDoesNotMatchException
     * @throws ResourceHasNoFileException
     * @throws ResourceNotFoundInDocserverException
     */
    public function testSendEmailWithMessageExchangeAttachment(): void
    {
        $this->email->setDocuments([]);
        $this->email->setMessageExchangeId(1);
        $sendMailConfig = (new Configuration())
            ->setId(1)
            ->setPrivilege((new AdminEmailServerPrivilege())->getName())
            ->setValue(['from' => 'test@email.com']);
        $this->sendEmail->setEmailServerConfig($sendMailConfig);

        $this->sendEmail->execute($this->email);

        $this->assertSame(
            [['fileContent' => 'file-content', 'filename' => "test.zip"]],
            $this->emailServiceAdapterFake->pastAttachments
        );
    }

    /**
     * @return void
     * @throws AttachmentNotFoundProblem
     * @throws ConvertedResultException
     * @throws CouldNotFindNotesProblem
     * @throws DocServerDoesNotExistProblem
     * @throws DocumentFingerprintDoesNotMatchInDocServerProblem
     * @throws EmailServerConfigurationNotFoundProblem
     * @throws FileNotFoundInDocServerProblem
     * @throws ParameterArrayCanNotBeEmptyProblem
     * @throws ParameterMustBeGreaterThanZeroException
     * @throws ResourceDocserverDoesNotExistException
     * @throws ResourceDoesNotExistException
     * @throws ResourceFailedToGetDocumentFromDocserverException
     * @throws ResourceFingerPrintDoesNotMatchException
     * @throws ResourceHasNoFileException
     * @throws ResourceNotFoundInDocserverException
     */
    public function testSendEmailWithAllOtherAttachments(): void
    {
        $this->email->setDocuments([
            'isLinked' => true,
            'id'       => 1,
            'original' => true,
            //'attachments' => [['id' => 1, 'original' => true]],
            'notes'    => [1]
        ]);
        $sendMailConfig = (new Configuration())
            ->setId(1)
            ->setPrivilege((new AdminEmailServerPrivilege())->getName())
            ->setValue(['from' => 'test@email.com']);
        $this->sendEmail->setEmailServerConfig($sendMailConfig);

        $this->sendEmail->execute($this->email);

        $expected = [
            [
                'path'     => 'install/samples/resources/2021/03/0001/0001_960655724.pdf',
                'filename' => "Maarch Courrier Test.pdf"
            ],
            ['fileContent' => 'ZW5jb2RlZFBkZg==', 'filename' => "notes.pdf"]
        ];
        $this->assertSame($expected, $this->emailServiceAdapterFake->pastAttachments);
    }
}
