<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief   RetrieveProofFileTest
 * @author  dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\SignatureBook\Application\ProofFile;

use DateTimeImmutable;
use MaarchCourrier\Attachment\Domain\Attachment;
use MaarchCourrier\Attachment\Domain\AttachmentType;
use MaarchCourrier\Authorization\Domain\Problem\PrivilegeForbiddenProblem;
use MaarchCourrier\Core\Domain\MainResource\Problem\ResourceDoesNotExistProblem;
use MaarchCourrier\DocumentStorage\Domain\Document;
use MaarchCourrier\MainResource\Domain\Integration;
use MaarchCourrier\MainResource\Domain\MainResource;
use MaarchCourrier\SignatureBook\Application\ProofFile\RetrieveProofFile;
use MaarchCourrier\DiffusionList\Domain\ListInstance;
use MaarchCourrier\Core\Domain\DiffusionList\Mode;
use MaarchCourrier\SignatureBook\Domain\Problem\DocumentIsNotSignedProblem;
use MaarchCourrier\SignatureBook\Domain\Problem\ExternalIdNotFoundProblem;
use MaarchCourrier\SignatureBook\Domain\Problem\SignatureBookNoConfigFoundProblem;
use MaarchCourrier\Tests\Unit\Attachment\Mock\AttachmentRepositoryMock;
use MaarchCourrier\Tests\Unit\Authorization\Mock\PrivilegeCheckerMock;
use MaarchCourrier\Tests\Unit\MainResource\Mock\MainResourceRepositoryMock;
use MaarchCourrier\Tests\Unit\SignatureBook\Mock\Action\MaarchParapheurProofServiceMock;
use MaarchCourrier\Tests\Unit\SignatureBook\Mock\Config\SignatureServiceConfigLoaderMock;
use MaarchCourrier\Tests\Unit\User\Mock\CurrentUserInformationsMock;
use MaarchCourrier\Tests\Unit\SignatureBook\Mock\Repository\VisaWorkflowRepositoryMock;
use MaarchCourrier\Tests\Unit\User\Mock\UserRepositoryMock;
use MaarchCourrier\Tests\Unit\SignatureBook\Mock\Webhook\ResourceToSignRepositoryMock;
use MaarchCourrier\Tests\Unit\SignatureBook\Spy\ProofFileConstructorServiceSpy;
use MaarchCourrier\User\Domain\User;
use PHPUnit\Framework\TestCase;

class RetrieveProofFileTest extends TestCase
{
    private CurrentUserInformationsMock $currentUserInformationsMock;
    private MaarchParapheurProofServiceMock $maarchParapheurProofServiceMock;
    private ResourceToSignRepositoryMock $resourceToSignRepositoryMock;
    private SignatureServiceConfigLoaderMock $signatureBookConfigRepositoryMock;
    private PrivilegeCheckerMock $privilegeCheckerMock;
    private RetrieveProofFile $retrieveProofFile;

    private UserRepositoryMock $userRepositoryMock;
    private VisaWorkflowRepositoryMock $visaWorkflowRepositoryMock;
    private MainResourceRepositoryMock $mainResourceRepositoryMock;
    private AttachmentRepositoryMock $attachmentRepositoryMock;
    private ProofFileConstructorServiceSpy $proofFileConstructorServiceSpy;

    private int $resId = 100;

    protected function setUp(): void
    {
        $this->currentUserInformationsMock = new CurrentUserInformationsMock();
        $this->signatureBookConfigRepositoryMock = new SignatureServiceConfigLoaderMock();
        $this->resourceToSignRepositoryMock = new ResourceToSignRepositoryMock();
        $this->maarchParapheurProofServiceMock = new MaarchParapheurProofServiceMock();
        $this->privilegeCheckerMock = new PrivilegeCheckerMock();
        $this->visaWorkflowRepositoryMock = new VisaWorkflowRepositoryMock();
        $this->mainResourceRepositoryMock = new MainResourceRepositoryMock();
        $this->attachmentRepositoryMock = new AttachmentRepositoryMock();
        $this->userRepositoryMock = new UserRepositoryMock();
        $this->proofFileConstructorServiceSpy = new ProofFileConstructorServiceSpy();


        $this->user = (new User())
            ->setId(1);
        $document = (new Document())
            ->setFileName('the-file.pdf')
            ->setFileExtension('pdf')
            ->setFingerprint('123azertyuiop');
        $integration = (new Integration())->setInSignatureBook(false);

        $this->mainResourceRepositoryMock->mainResource = (new MainResource())
            ->setResId(100)
            ->setSubject('Courrier Test')
            ->setTypist($this->user)
            ->setChrono('MAARCH/2024/100')
            ->setDocument($document)
            ->setIntegration($integration)
            ->setCreationDate(new DateTimeImmutable())
            ->setModificationDate(new DateTimeImmutable());

        $this->attachmentRepositoryMock->attachment = (new Attachment())
            ->setResId(1)
            ->setTitle('Demande de document')
            ->setChrono('MAARCH/2024/1')
            ->setMainResource($this->mainResourceRepositoryMock->mainResource)
            ->setTypist($this->user)
            ->setRelation(1)
            ->setType(
                (new AttachmentType())
                    ->setType('response_project')
                    ->setLabel('Projet de réponse')
                    ->setSignable(true)
            )
            ->setDocument($document)
            ->setCreationDate(new DateTimeImmutable())
            ->setModificationDate(new DateTimeImmutable());

        $listinstance = (new ListInstance())
            ->setResId(100)
            ->setSequence(1)
            ->setItemId(10)
            ->setItemType('user_id')
            ->setSignatory(false)
            ->setItemMode(Mode::VISA)
            ->setRequestedSignature(true)
            ->setProcessDate(new DateTimeImmutable())
            ->setListInstanceId(1);
        $listinstance2 = (new ListInstance())
            ->setResId(100)
            ->setSequence(2)
            ->setItemId(10)
            ->setItemType('user_id')
            ->setSignatory(false)
            ->setItemMode(Mode::SIGN)
            ->setRequestedSignature(true)
            ->setProcessDate(new DateTimeImmutable())
            ->setListInstanceId(2);

        $this->visaWorkflowRepositoryMock->fullWorkflow[] = $listinstance;
        $this->visaWorkflowRepositoryMock->fullWorkflow[] = $listinstance2;

        $this->retrieveProofFile = new RetrieveProofFile(
            $this->currentUserInformationsMock,
            $this->privilegeCheckerMock,
            $this->maarchParapheurProofServiceMock,
            $this->resourceToSignRepositoryMock,
            $this->signatureBookConfigRepositoryMock,
            $this->visaWorkflowRepositoryMock,
            $this->mainResourceRepositoryMock,
            $this->attachmentRepositoryMock,
            $this->userRepositoryMock,
            $this->proofFileConstructorServiceSpy
        );

        $this->privilegeCheckerMock->hasPrivilege = true;
        $this->resourceToSignRepositoryMock->resourceNotExists = false;
        $this->resourceToSignRepositoryMock->attachmentNotExists = false;
        $this->resourceToSignRepositoryMock->resourceAlreadySigned = true;
    }

    /**
     * @return void
     * @throws DocumentIsNotSignedProblem
     * @throws ExternalIdNotFoundProblem
     * @throws ResourceDoesNotExistProblem
     * @throws SignatureBookNoConfigFoundProblem
     */
    public function testCannotGetProofFileIfPrivilegeIsForbidden(): void
    {
        $this->privilegeCheckerMock->hasPrivilege = false;
        $this->expectException(PrivilegeForbiddenProblem::class);
        $this->retrieveProofFile->execute($this->resId, false);
    }

    /**
     * @throws ResourceDoesNotExistProblem
     * @throws SignatureBookNoConfigFoundProblem
     * @throws DocumentIsNotSignedProblem
     */
    public function testCannotGetProofFileIfExternalIdNotFound(): void
    {
        $this->resourceToSignRepositoryMock->resourceInformations['external_id'] = null;
        $this->expectException(ExternalIdNotFoundProblem::class);
        $this->retrieveProofFile->execute($this->resId, false);
    }

    /**
     * @return void
     * @throws DocumentIsNotSignedProblem
     * @throws ExternalIdNotFoundProblem
     * @throws ResourceDoesNotExistProblem
     * @throws SignatureBookNoConfigFoundProblem
     */
    public function testCannotGetProofFileIfConfigNotFound(): void
    {
        $this->signatureBookConfigRepositoryMock->isFileLoaded = false;
        $this->resourceToSignRepositoryMock->resourceInformations['external_id'] = '{"internalParapheur":20}';

        $this->expectException(SignatureBookNoConfigFoundProblem::class);
        $this->retrieveProofFile->execute($this->resId, false);
    }

    /**
     * @return void
     * @throws ResourceDoesNotExistProblem
     * @throws DocumentIsNotSignedProblem
     * @throws ExternalIdNotFoundProblem
     * @throws SignatureBookNoConfigFoundProblem
     */
    public function testCanGetProofFileForSignedResource(): void
    {
        $this->resourceToSignRepositoryMock->resourceInformations['external_id'] = '{"internalParapheur":20}';
        $proofFile = $this->retrieveProofFile->execute($this->resId, false);
        $this->assertSame(
            $proofFile['encodedProofDocument'],
            base64_encode($this->proofFileConstructorServiceSpy->filecontentZip)
        );
        $this->assertSame(
            $proofFile['format'],
            'zip'
        );
    }

    /**
     * @throws DocumentIsNotSignedProblem
     * @throws SignatureBookNoConfigFoundProblem
     * @throws ResourceDoesNotExistProblem
     * @throws ExternalIdNotFoundProblem
     */
    public function testCanGetProofFileForSignedAttachment(): void
    {
        $proofFile = $this->retrieveProofFile->execute($this->resId, true);
        $this->assertSame(
            $proofFile['encodedProofDocument'],
            base64_encode($this->proofFileConstructorServiceSpy->filecontentZip)
        );
        $this->assertSame(
            $proofFile['format'],
            'zip'
        );
    }

    /**
     * @throws SignatureBookNoConfigFoundProblem
     * @throws DocumentIsNotSignedProblem
     * @throws ExternalIdNotFoundProblem
     */
    public function testCannotGetProofFileForNonExistentResource(): void
    {
        $this->resourceToSignRepositoryMock->resourceNotExists = true;
        $this->expectException(ResourceDoesNotExistProblem::class);
        $proofFile = $this->retrieveProofFile->execute($this->resId, false);
    }

    /**
     * @throws SignatureBookNoConfigFoundProblem
     * @throws ExternalIdNotFoundProblem
     * @throws DocumentIsNotSignedProblem
     */
    public function testCannotGetProofFileForNonExistentAttachment(): void
    {
        $this->resourceToSignRepositoryMock->attachmentNotExists = true;
        $this->expectException(ResourceDoesNotExistProblem::class);
        $proofFile = $this->retrieveProofFile->execute($this->resId, true);
    }

    /**
     * @throws SignatureBookNoConfigFoundProblem
     * @throws ResourceDoesNotExistProblem
     * @throws ExternalIdNotFoundProblem
     */
    public function testCannotGetProofFileForUnsignedResource(): void
    {
        $this->resourceToSignRepositoryMock->resourceAlreadySigned = false;
        $this->expectException(DocumentIsNotSignedProblem::class);
        $proofFile = $this->retrieveProofFile->execute($this->resId, false);
    }

    /**
     * @throws ResourceDoesNotExistProblem
     * @throws SignatureBookNoConfigFoundProblem
     * @throws ExternalIdNotFoundProblem
     */
    public function testCannotGetProofFileForUnsignedAttachment(): void
    {
        $this->resourceToSignRepositoryMock->resourceAlreadySigned = false;
        $this->expectException(DocumentIsNotSignedProblem::class);
        $proofFile = $this->retrieveProofFile->execute($this->resId, true);
    }

    /**
     * @throws ResourceDoesNotExistProblem
     * @throws SignatureBookNoConfigFoundProblem
     * @throws DocumentIsNotSignedProblem
     */
    public function testCannotGetProofFileIfMaarchParapheurExternalIdIsNotSet(): void
    {
        $this->resourceToSignRepositoryMock->resourceInformations['external_id'] = '{}';
        $this->expectException(ExternalIdNotFoundProblem::class);
        $proofFile = $this->retrieveProofFile->execute($this->resId, false);
    }
}
