<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See the LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 * @brief Retrieve Document Workflow Test class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\ExternalSignatureBook\Application;

use MaarchCourrier\Attachment\Domain\Attachment;
use MaarchCourrier\Core\Domain\Attachment\AttachmentNotFoundProblem;
use MaarchCourrier\Core\Domain\Problem\ParameterStringMustBeOfValueProblem;
use MaarchCourrier\ExternalSignatureBook\Application\RetrieveDocumentWorkflow;
use MaarchCourrier\ExternalSignatureBook\Domain\Problem\ResourceIsNotLinkedToAnExternalSignatureBookProblem;
use MaarchCourrier\MainResource\Domain\MainResource;
use MaarchCourrier\MainResource\Domain\Problem\MainResourceDoesNotExistProblem;
use MaarchCourrier\Tests\Unit\Attachment\Mock\AttachmentRepositoryMock;
use MaarchCourrier\Tests\Unit\Authorization\Mock\MainResourcePerimeterCheckerServiceMock;
use MaarchCourrier\Tests\Unit\ExternalSignatureBook\Mock\CommonExternalSignatureBookApiServiceMock;
use MaarchCourrier\Tests\Unit\MainResource\Mock\MainResourceRepositoryMock;
use MaarchCourrier\Tests\Unit\User\Mock\CurrentUserInformationsMock;
use PHPUnit\Framework\TestCase;

class RetrieveDocumentWorkflowTest extends TestCase
{
    private CurrentUserInformationsMock $currentUserInformations;
    private MainResourceRepositoryMock $mainResourceRepositoryMock;
    private MainResourcePerimeterCheckerServiceMock $mainResourcePerimeterCheckerServiceMock;
    private AttachmentRepositoryMock $attachmentRepositoryMock;
    private CommonExternalSignatureBookApiServiceMock $commonExternalSignatureBookApiServiceMock;
    private RetrieveDocumentWorkflow $retrieveDocumentWorkflow;

    protected function setUp(): void
    {
        $this->currentUserInformations = new CurrentUserInformationsMock();
        $this->mainResourceRepositoryMock = new MainResourceRepositoryMock();
        $this->mainResourcePerimeterCheckerServiceMock = new MainResourcePerimeterCheckerServiceMock();
        $this->attachmentRepositoryMock = new AttachmentRepositoryMock();

        $this->commonExternalSignatureBookApiServiceMock = new CommonExternalSignatureBookApiServiceMock();

        $this->createMainResourceInstance();
        $this->createAttachmentInstance();

        $this->retrieveDocumentWorkflow = new RetrieveDocumentWorkflow(
            $this->currentUserInformations,
            $this->mainResourceRepositoryMock,
            $this->mainResourcePerimeterCheckerServiceMock,
            $this->attachmentRepositoryMock,
            $this->commonExternalSignatureBookApiServiceMock
        );
    }

    private function createMainResourceInstance(): void
    {
        $this->mainResourceRepositoryMock->mainResource = (new MainResource())
            ->setResId(100)
            ->setChrono('MAARCH/2021/D/M10')
            ->setSubject('Test main resource subject');
    }

    private function createAttachmentInstance(): void
    {
        $this->attachmentRepositoryMock->attachment = (new Attachment())
            ->setResId(100)
            ->setMainResource($this->mainResourceRepositoryMock->mainResource)
            ->setChrono('MAARCH/2021/D/A10')
            ->setTitle('Test attachment subject');
    }

    public function testCanNotGetWorkflowWithInvalidTypeExpectProblem(): void
    {
        $this->expectExceptionObject(new ParameterStringMustBeOfValueProblem('type', 'resource | attachment'));
        $this->retrieveDocumentWorkflow->getByTypeAndId('', 100);
    }

    public function testCannotGetWorkflowOfNonExistentMainResourceExpectProblem(): void
    {
        $this->mainResourceRepositoryMock->mainResource = null;
        $this->expectExceptionObject(new MainResourceDoesNotExistProblem());
        $this->retrieveDocumentWorkflow->getByTypeAndId('resource', 100);
    }

    public function testCannotGetWorkflowOfMainResourceIfCurrentUserDoesNotHaveRightsExpectProblem(): void
    {
        $this->mainResourcePerimeterCheckerServiceMock->doesUserHasRight = false;
        $this->expectExceptionObject(new MainResourceDoesNotExistProblem());
        $this->retrieveDocumentWorkflow->getByTypeAndId('resource', 100);
    }

    public function testCannotGetWorkflowOfNonExistentAttachmentExpectProblem(): void
    {
        $this->attachmentRepositoryMock->attachmentNotExists = true;
        $this->expectExceptionObject(new AttachmentNotFoundProblem(100));
        $this->retrieveDocumentWorkflow->getByTypeAndId('attachment', 100);
    }

    public function testCannotGetWorkflowOfAttachmentIfCurrentUserDoesNotHaveRightsToMainResourceExpectProblem(): void
    {
        $this->mainResourcePerimeterCheckerServiceMock->doesUserHasRight = false;
        $this->expectExceptionObject(new MainResourceDoesNotExistProblem());
        $this->retrieveDocumentWorkflow->getByTypeAndId('attachment', 100);
    }

    public function testCannotGetWorkflowOfMainResourceIfIsNotLinkedToAnExternalSignatureBookExpectProblem(): void
    {
        $exceptionObject = new ResourceIsNotLinkedToAnExternalSignatureBookProblem(
            $this->mainResourceRepositoryMock->mainResource,
            $this->commonExternalSignatureBookApiServiceMock->getName()
        );
        $this->expectExceptionObject($exceptionObject);
        $this->retrieveDocumentWorkflow->getByTypeAndId('resource', 100);
    }

    public function testCannotGetWorkflowOfAttachmentIfIsNotLinkedToAnExternalSignatureBookExpectProblem(): void
    {
        $exceptionObject = new ResourceIsNotLinkedToAnExternalSignatureBookProblem(
            $this->attachmentRepositoryMock->attachment,
            $this->commonExternalSignatureBookApiServiceMock->getName()
        );
        $this->expectExceptionObject($exceptionObject);
        $this->retrieveDocumentWorkflow->getByTypeAndId('attachment', 100);
    }
}