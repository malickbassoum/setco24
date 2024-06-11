<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief   StoreSignedResource test
 * @author  dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\SignatureBook\Application\Webhook;

use MaarchCourrier\SignatureBook\Application\Webhook\StoreSignedResource;
use MaarchCourrier\SignatureBook\Domain\Problem\StoreResourceProblem;
use MaarchCourrier\SignatureBook\Domain\SignedResource;
use MaarchCourrier\Tests\Unit\SignatureBook\Mock\Webhook\ResourceToSignRepositoryMock;
use MaarchCourrier\Tests\Unit\SignatureBook\Mock\Webhook\StoreSignedResourceServiceMock;
use PHPUnit\Framework\TestCase;

class StoreSignedResourceTest extends TestCase
{
    private ResourceToSignRepositoryMock $resourceToSignRepositoryMock;
    private StoreSignedResourceServiceMock $storeSignedResourceServiceMock;
    private StoreSignedResource $storeSignedResource;
    private array $returnFromCurlRequestParapheur = [];

    protected function setUp(): void
    {
        $this->resourceToSignRepositoryMock = new ResourceToSignRepositoryMock();
        $this->storeSignedResourceServiceMock = new StoreSignedResourceServiceMock();

        $this->storeSignedResource = new StoreSignedResource(
            $this->resourceToSignRepositoryMock,
            $this->storeSignedResourceServiceMock
        );

        $this->returnFromCurlRequestParapheur = [
            'encodedDocument' => 'ContenuDunNouveauFichier',
            'mimetype'        => "application/pdf",
            'filename'        => "PDF_signature.pdf"
        ];

        $this->resourceToSignRepositoryMock->resourceInformations = [
            'version'      => 1,
            'external_id'  => '{}',
            'format'       => 'docx',
            'docserver_id' => 'FASTHD_MAN',
            'path'         => '2024/06/001',
            'filename'     => 'toto.docx',
            'fingerprint'  => '123456azerty',
            'filesize'     => '123456',
        ];

        $this->resourceToSignRepositoryMock->attachmentInformations = [
            'res_id_master'   => 100,
            'title'           => 'PDF_Reponse_blocsignature',
            'typist'          => 19,
            'identifier'      => 'MAARCH/2024D/1000',
            'recipient_id'    => 6,
            'recipient_type'  => 'contact',
            'format'          => 'pdf',
            'status'          => 'TRA',
            'origin'          => null,
            'origin_id'       => null,
            'relation'        => 1,
            'attachment_type' => 'response_project',
            'external_id'     => '{"internalParapheur":20}'
        ];
    }

    /**
     * @throws StoreResourceProblem
     */
    public function testCanCreateIntermediateSignedVersionOfResource(): void
    {
        $this->resourceToSignRepositoryMock->lastStepVisa = false;

        $signedResource = new SignedResource();
        $signedResource->setResIdSigned(100);
        $signedResource->setResIdMaster(null);
        $signedResource->setStatus("VAL");
        $signedResource->setEncodedContent($this->returnFromCurlRequestParapheur['encodedDocument']);

        $newId = $this->storeSignedResource->store($signedResource);
        $this->assertSame($newId, $signedResource->getResIdSigned());
        $this->assertSame(
            $this->resourceToSignRepositoryMock->resourceInformations['version'] + 1,
            $this->resourceToSignRepositoryMock->numNewVersionResource
        );
        $this->assertFalse($this->resourceToSignRepositoryMock->signedVersionCreate);
    }

    public function testCanCreateFinalSignedVersionOrResource(): void
    {
        $this->resourceToSignRepositoryMock->lastStepVisa = true;

        $signedResource = new SignedResource();
        $signedResource->setResIdSigned(100);
        $signedResource->setResIdMaster(null);
        $signedResource->setStatus("VAL");
        $signedResource->setEncodedContent($this->returnFromCurlRequestParapheur['encodedDocument']);

        $newId = $this->storeSignedResource->store($signedResource);
        $this->assertSame($newId, $signedResource->getResIdSigned());
        $this->assertSame(1, $this->resourceToSignRepositoryMock->numNewVersionResource);
        $this->assertTrue($this->resourceToSignRepositoryMock->signedVersionCreate);
    }

    /**
     * @throws StoreResourceProblem
     */
    public function testCanCreateIntermediateSignedVersionOfAttachment(): void
    {
        $this->resourceToSignRepositoryMock->lastStepVisa = false;
        $this->resourceToSignRepositoryMock->attachmentInformations['origin'] = false;

        $this->storeSignedResourceServiceMock->resIdNewSignedDoc = 1;

        $signedResource = new SignedResource();
        $signedResource->setResIdSigned(100);
        $signedResource->setResIdMaster(10);
        $signedResource->setStatus("VAL");
        $signedResource->setEncodedContent($this->returnFromCurlRequestParapheur['encodedDocument']);

        $newId = $this->storeSignedResource->store($signedResource);
        $this->assertTrue($this->resourceToSignRepositoryMock->attachmentUpdated);
        $this->assertSame('OBS', $this->resourceToSignRepositoryMock->attachmentInformations['status']);
        $this->assertSame(
            $this->resourceToSignRepositoryMock->attachmentInformations['relation'] + 1,
            $this->resourceToSignRepositoryMock->numNewVersionAttachment
        );
    }

    public function testCanCreateFinalSignedVersionOrAttachment(): void
    {
        $this->resourceToSignRepositoryMock->lastStepVisa = true;

        $this->resourceToSignRepositoryMock->attachmentInformations['origin'] = '100,res_attachments';

        $signedResource = new SignedResource();
        $signedResource->setResIdSigned(101);
        $signedResource->setResIdMaster(10);
        $signedResource->setStatus("VAL");
        $signedResource->setEncodedContent($this->returnFromCurlRequestParapheur['encodedDocument']);

        $newId = $this->storeSignedResource->store($signedResource);
        $this->assertSame($newId, $this->storeSignedResourceServiceMock->resIdNewSignedDoc);
        $this->assertSame('SIGN', $this->resourceToSignRepositoryMock->attachmentInformations['status']);
        $this->assertTrue($this->resourceToSignRepositoryMock->attachmentUpdated);
    }

    /**
     * @throws StoreResourceProblem
     */
    public function testCannotStoreSignedVersionOfResourceIfStorageFunctionError(): void
    {
        $this->storeSignedResourceServiceMock->errorStorage = true;

        $signedResource = new SignedResource();
        $signedResource->setResIdSigned(10);
        $signedResource->setResIdMaster(null);
        $signedResource->setStatus("VAL");
        $signedResource->setEncodedContent($this->returnFromCurlRequestParapheur['encodedDocument']);

        $this->expectException(StoreResourceProblem::class);
        $newId = $this->storeSignedResource->store($signedResource);
    }
}
