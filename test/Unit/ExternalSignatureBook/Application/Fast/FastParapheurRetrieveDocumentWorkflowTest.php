<?php

/*
 * Copyright Maarch since 2008 under licence GPLv3.
 * See the LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 * @brief x class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\ExternalSignatureBook\Application\Fast;

use MaarchCourrier\Attachment\Domain\Attachment;
use MaarchCourrier\Core\Domain\Problem\ParameterStringMustBeOfValueProblem;
use MaarchCourrier\ExternalSignatureBook\Application\RetrieveDocumentWorkflow;
use MaarchCourrier\ExternalSignatureBook\Domain\Port\CommonExternalSignatureBookApiServiceInterface;
use MaarchCourrier\MainResource\Domain\MainResource;
use MaarchCourrier\MainResource\Domain\Problem\MainResourceDoesNotExistProblem;
use MaarchCourrier\Tests\Unit\Attachment\Mock\AttachmentRepositoryMock;
use MaarchCourrier\Tests\Unit\Authorization\Mock\MainResourcePerimeterCheckerServiceMock;
use MaarchCourrier\Tests\Unit\ExternalSignatureBook\Mock\Fast\FastApiServiceMock;
use MaarchCourrier\Tests\Unit\MainResource\Mock\MainResourceRepositoryMock;
use MaarchCourrier\Tests\Unit\User\Mock\CurrentUserInformationsMock;
use PHPUnit\Framework\TestCase;

class FastParapheurRetrieveDocumentWorkflowTest extends TestCase
{
    private CurrentUserInformationsMock $currentUserInformations;
    private MainResourceRepositoryMock $mainResourceRepositoryMock;
    private MainResourcePerimeterCheckerServiceMock $mainResourcePerimeterCheckerServiceMock;
    private AttachmentRepositoryMock $attachmentRepositoryMock;
    private FastApiServiceMock $fastApiServiceMock;
    private RetrieveDocumentWorkflow $retrieveDocumentWorkflow;

    protected function setUp(): void
    {
        $this->currentUserInformations = new CurrentUserInformationsMock();
        $this->mainResourceRepositoryMock = new MainResourceRepositoryMock();
        $this->mainResourcePerimeterCheckerServiceMock = new MainResourcePerimeterCheckerServiceMock();
        $this->attachmentRepositoryMock = new AttachmentRepositoryMock();

        $this->fastApiServiceMock = new FastApiServiceMock();

        $this->createMainResourceInstance();
        $this->createAttachmentInstance();

        $this->retrieveDocumentWorkflow = new RetrieveDocumentWorkflow(
            $this->currentUserInformations,
            $this->mainResourceRepositoryMock,
            $this->mainResourcePerimeterCheckerServiceMock,
            $this->attachmentRepositoryMock,
            $this->fastApiServiceMock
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

    public function testSomething(): void
    {

    }
}