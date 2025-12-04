<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Collabora Online Controller Test
 * @author dev@maarch.org
 */

namespace ContentManagement\Infrastructure\Controller;

use Attachment\controllers\AttachmentController;
use Attachment\models\AttachmentModel;
use ContentManagement\controllers\CollaboraOnlineController;
use Convert\models\AdrModel;
use Docserver\controllers\DocserverController;
use Exception;
use MaarchCourrier\Tests\CourrierTestCase;
use Resource\controllers\ResController;
use Resource\models\ResModel;
use SrcCore\http\Response;
use SrcCore\models\DatabaseModel;

class CollaboraOnlineControllerTest extends CourrierTestCase
{
    private int $connectedUser;
    private static int $idSeqResourceBeforeTest = 0;
    private static int $idSeqAttachmentBeforeTest = 0;
    private static int $idSeqListinstanceBeforeTest = 0;
    private ?int $mainResourceId = null;
    private array $createdAttachmentId = [];

    /**
     * @return void
     * @throws Exception
     */
    public static function setUpBeforeClass(): void
    {
        self::$idSeqResourceBeforeTest = DatabaseModel::getNextSequenceValue(['sequenceId' => 'res_id_mlb_seq']) - 1;
        self::$idSeqAttachmentBeforeTest = DatabaseModel::getNextSequenceValue(
                ['sequenceId' => 'res_attachment_res_id_seq']
            ) - 1;
        self::$idSeqListinstanceBeforeTest = DatabaseModel::getNextSequenceValue(['sequenceId' => 'listinstance_id_seq']
            ) - 1;
    }

    /**
     * @return void
     * @throws Exception
     */
    public static function tearDownAfterClass(): void
    {
        if (self::$idSeqResourceBeforeTest !== 0) {
            DatabaseModel::updateSequence(['id' => 'res_id_mlb_seq', 'value' => self::$idSeqResourceBeforeTest]);
        } else {
            DatabaseModel::updateSequence(['id' => 'res_id_mlb_seq', 'value' => 1, 'isCalled' => false]);
        }

        if (!empty(self::$idSeqAttachmentBeforeTest)) {
            DatabaseModel::updateSequence(
                ['id' => 'res_attachment_res_id_seq', 'value' => self::$idSeqAttachmentBeforeTest]
            );
        } else {
            DatabaseModel::updateSequence(['id' => 'res_attachment_res_id_seq', 'value' => 1, 'isCalled' => false]);
        }

        if (self::$idSeqListinstanceBeforeTest !== 0) {
            DatabaseModel::updateSequence(['id' => 'listinstance_id_seq', 'value' => self::$idSeqListinstanceBeforeTest]
            );
        } else {
            DatabaseModel::updateSequence(['id' => 'listinstance_id_seq', 'value' => 1, 'isCalled' => false]);
        }
    }

    /**
     * @return void
     * @throws Exception
     */
    protected function setUp(): void
    {
        $this->connectAsUser('bblier');
        $this->connectedUser = $GLOBALS['id'];
        $this->mainResourceId = null;
        $this->createdAttachmentId = [];

        $this->createMainResourceAndAnnotatedVersion();
    }

    /**
     * @return void
     * @throws Exception
     */
    protected function tearDown(): void
    {
        if (!empty($this->mainResourceId)) {
            DatabaseModel::delete([
                'table' => 'res_letterbox',
                'where' => ['res_id = ?'],
                'data'  => [$this->mainResourceId]
            ]);
            DatabaseModel::delete([
                'table' => 'resource_contacts',
                'where' => ['res_id = ?'],
                'data'  => [$this->mainResourceId]
            ]);
            DatabaseModel::delete([
                'table' => 'listinstance',
                'where' => ['res_id = ?'],
                'data'  => [$this->mainResourceId]
            ]);
            AdrModel::deleteDocumentAdr(['where' => ['res_id = ?'], 'data' => [$this->mainResourceId]]);
        }

        if (!empty($this->createdAttachmentId)) {
            DatabaseModel::delete([
                'table' => 'res_attachments',
                'where' => ['res_id IN (?)'],
                'data'  => [$this->createdAttachmentId]
            ]);
            AdrModel::deleteAttachmentAdr(['where' => ['res_id IN (?)'], 'data' => [$this->createdAttachmentId]]);
        }
    }

    /**
     * Test if can get document of last resource version on resource modification.
     *
     * @return void
     * @throws Exception
     */
    public function testCanGetDocumentOfLastResourceVersionOnResourceModification(): void
    {
        $data = [
            'id'                    => $this->mainResourceId,
            'type'                  => "resourceModification",
            'format'                => "docx",
            'path'                  => null,
            'getUnannotatedVersion' => false
        ];

        $document = CollaboraOnlineController::getDocument($data);

        $this->assertEmpty($document['errors']);
        $this->assertNotEmpty($document['docserver_id']);
        $this->assertNotEmpty($document['path']);
        $this->assertNotEmpty($document['filename']);
        $this->assertNotEmpty($document['fingerprint']);

        $extension = pathinfo($document['filename'], PATHINFO_EXTENSION);
        $this->assertSame('pdf', $extension);
    }

    /**
     * Test if can get document of last unannotated resource version on resource modification.
     *
     * @return void
     * @throws Exception
     */
    public function testCanGetDocumentOfLastUnannotatedResourceVersionOnResourceModification(): void
    {
        $data = [
            'id'                    => $this->mainResourceId,
            'type'                  => "resourceModification",
            'format'                => "docx",
            'path'                  => null,
            'getUnannotatedVersion' => true
        ];

        $document = CollaboraOnlineController::getDocument($data);

        $this->assertEmpty($document['errors']);
        $this->assertNotEmpty($document['docserver_id']);
        $this->assertNotEmpty($document['path']);
        $this->assertNotEmpty($document['filename']);
        $this->assertNotEmpty($document['fingerprint']);

        $extension = pathinfo($document['filename'], PATHINFO_EXTENSION);
        $this->assertSame('docx', $extension);
    }

    /**
     * Test that it is not possible to get a document on resource modification if document is out of perimeter.
     *
     * @return void
     * @throws Exception
     */
    public function testCannotGetDocumentOnResourceModificationIfDocumentIsOutOfPerimeter(): void
    {
        $data = [
            'id'                    => $this->mainResourceId + 100,
            'type'                  => "resourceModification",
            'format'                => "docx",
            'path'                  => null,
            'getUnannotatedVersion' => true
        ];

        $document = CollaboraOnlineController::getDocument($data);

        $this->assertNotEmpty($document['errors']);

        $this->assertSame("Document out of perimeter", $document['errors']);
        $this->assertSame(403, $document['code']);
    }

    /**
     * Test that document of a signed resource version cannot be retrieved on resource modification.
     *
     * @return void
     * @throws Exception
     */
    public function testCannotGetDocumentOfSignedResourceVersionOnResourceModification(): void
    {
        $this->createSignedResource($this->mainResourceId);

        $data = [
            'id'                    => $this->mainResourceId,
            'type'                  => "resourceModification",
            'format'                => "docx",
            'path'                  => null,
            'getUnannotatedVersion' => true
        ];

        $document = CollaboraOnlineController::getDocument($data);

        $this->assertNotEmpty($document['errors']);

        $this->assertSame("Document was signed : it cannot be edited", $document['errors']);
        $this->assertSame(400, $document['code']);
    }


    /**
     * @return void
     * @throws Exception
     */
    public function testCanGetDocumentOfLastAttachmentVersionOnAttachmentModification(): void
    {
        $this->createAttachmentAndVersion();

        $data = [
            'id'                    => $this->createdAttachmentId[1],
            'type'                  => "attachmentModification",
            'format'                => "docx",
            'path'                  => null,
            'getUnannotatedVersion' => false
        ];

        $document = CollaboraOnlineController::getDocument($data);

        $this->assertEmpty($document['errors']);
        $this->assertNotEmpty($document['docserver_id']);
        $this->assertNotEmpty($document['path']);
        $this->assertNotEmpty($document['filename']);
        $this->assertNotEmpty($document['fingerprint']);

        $extension = pathinfo($document['filename'], PATHINFO_EXTENSION);
        $this->assertSame('pdf', $extension);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCanGetDocumentOfLastUnannotatedAttachmentVersionOnAttachmentModification(): void
    {
        $this->createAttachmentAndVersion();

        $data = [
            'id'                    => $this->createdAttachmentId[1],
            'type'                  => "attachmentModification",
            'format'                => "docx",
            'path'                  => null,
            'getUnannotatedVersion' => true
        ];

        $document = CollaboraOnlineController::getDocument($data);

        $this->assertEmpty($document['errors']);
        $this->assertNotEmpty($document['docserver_id']);
        $this->assertNotEmpty($document['path']);
        $this->assertNotEmpty($document['filename']);
        $this->assertNotEmpty($document['fingerprint']);

        $extension = pathinfo($document['filename'], PATHINFO_EXTENSION);
        $this->assertSame('docx', $extension);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCannotGetDocumentOfSignedAttachmentVersionOnAttachmentModification(): void
    {
        $this->createAttachmentAndVersion();
        $this->setAttachmentAsSigned($this->createdAttachmentId[1]);

        $data = [
            'id'                    => $this->createdAttachmentId[1],
            'type'                  => "attachmentModification",
            'format'                => "docx",
            'path'                  => null,
            'getUnannotatedVersion' => true
        ];

        $document = CollaboraOnlineController::getDocument($data);

        $this->assertNotEmpty($document['errors']);

        $this->assertSame("Document was signed : it cannot be edited", $document['errors']);
        $this->assertSame(400, $document['code']);
    }

    /**
     * Test case to verify that cannot get document of an obsolete version of attachment on attachment modification.
     *
     * @return void
     * @throws Exception
     */
    public function testCannotGetDocumentOfObsoleteVersionOfAttachmentOnAttachmentModification(): void
    {
        $this->createAttachmentAndVersion();
        $this->setAttachmentAsSigned($this->createdAttachmentId[1]);

        $data = [
            'id'                    => $this->createdAttachmentId[0],
            'type'                  => "attachmentModification",
            'format'                => "docx",
            'path'                  => null,
            'getUnannotatedVersion' => true
        ];

        $document = CollaboraOnlineController::getDocument($data);

        $this->assertNotEmpty($document['errors']);

        $this->assertSame('Document does not exist', $document['errors']);
        $this->assertSame(400, $document['code']);
    }

    /**
     * @return void
     * @throws Exception
     */
    private function createMainResourceAndAnnotatedVersion(): void
    {
        $resController = new ResController();

        $fileContent = file_get_contents('test/Functional/samples/test.docx');
        $encodedFile = base64_encode($fileContent);

        $bodyMainResource = [
            'modelId'          => 1,
            'status'           => 'NEW',
            'encodedFile'      => $encodedFile,
            'format'           => 'docx',
            'confidentiality'  => false,
            'chrono'           => true,
            'documentDate'     => '2019-01-01 17:18:47',
            'arrivalDate'      => '2019-01-01 17:18:47',
            'processLimitDate' => '2029-01-01',
            'doctype'          => 103,
            'destination'      => 4,
            'subject'          => 'Breaking News : Superman is alive - PHP unit',
            'typist'           => $this->connectedUser,
            'priority'         => 'poiuytre1357nbvc',
            'senders'          => [['type' => 'user', 'id' => 19]],
            'integrations'     => ['inSignatureBook' => true]
        ];

        $fullRequest = $this->createRequestWithBody('POST', $bodyMainResource);

        $response = $resController->create($fullRequest, new Response());
        $responseBody = json_decode((string)$response->getBody());

        $this->mainResourceId = $responseBody->resId;

        $fileContent = file_get_contents('test/Functional/samples/test.pdf');
        $encodedFile = base64_encode($fileContent);

        $mainVersionCreation = [
            "encodedFile" => $encodedFile,
            "format"      => "pdf",
            "resId"       => $this->mainResourceId
        ];

        $queryParams = [
            'onlyDocument' => true
        ];
        $fullRequest = $this->createRequestWithBody('PUT', $mainVersionCreation);
        $fullRequest = $fullRequest->withQueryParams($queryParams);
        $resController->update($fullRequest, new Response(), ['resId' => $this->mainResourceId]);

        $this->setMainResourceAsAnnotated($this->mainResourceId);
    }

    /**
     * @return void
     * @throws Exception
     */
    private function createAttachmentAndVersion(): void
    {
        $fileContent = file_get_contents('test/Functional/samples/test.docx');
        $encodedFile = base64_encode($fileContent);

        $body = [
            "resIdMaster"    => $this->mainResourceId,
            "type"           => "response_project",
            "title"          => "Reponse PASCONTENT",
            "recipientId"    => 6,
            "recipientType"  => "contact",
            "validationDate" => null,
            "encodedFile"    => $encodedFile,
            "format"         => "docx",
            "status"         => "A_TRA"
        ];

        $fullRequest = $this->createRequestWithBody('POST', $body);

        $attachmentController = new AttachmentController();
        $response = $attachmentController->create($fullRequest, new Response());
        $responseBody = json_decode((string)$response->getBody());

        $this->createdAttachmentId[] = $responseBody->id;

        // Creation version
        $fileContent = file_get_contents('test/Functional/samples/test.pdf');
        $encodedFile = base64_encode($fileContent);

        $body['encodedFile'] = $encodedFile;
        $body['format'] = 'pdf';
        $body['originId'] = $this->createdAttachmentId[0];

        $fullRequest = $this->createRequestWithBody('POST', $body);
        $response = $attachmentController->create($fullRequest, new Response());
        $responseBody = json_decode((string)$response->getBody());
        $this->createdAttachmentId[] = $responseBody->id;

        $this->setAttachmentAsAnnotated($this->createdAttachmentId[1]);
    }

    /**
     * @param int $resId
     * @return void
     * @throws Exception
     */
    private function setAttachmentAsAnnotated(int $resId): void
    {
        AttachmentModel::update([
            'set'   => ['is_annotated' => 'true'],
            'where' => ['res_id = ?'],
            'data'  => [$resId]
        ]);
    }

    /**
     * @param int $resId
     * @return void
     * @throws Exception
     */
    private function setMainResourceAsAnnotated(int $resId): void
    {
        ResModel::update([
            'set'   => ['is_annotated' => 'true'],
            'where' => ['res_id = ?'],
            'data'  => [$resId]
        ]);
    }

    /**
     * @param int $resId
     * @return void
     * @throws Exception
     */
    private function createSignedResource(int $resId): void
    {
        $mainResource = ResModel::getById([
            'resId'  => $resId,
            'select' => ['version']
        ]);

        $fileContent = file_get_contents('test/Functional/samples/test.pdf');

        $storeResult = DocserverController::storeResourceOnDocServer([
            'collId'          => 'letterbox_coll',
            'docserverTypeId' => 'DOC',
            'encodedResource' => base64_encode($fileContent),
            'format'          => 'pdf'
        ]);

        AdrModel::createDocumentAdr([
            'resId'       => $resId,
            'type'        => 'SIGN',
            'docserverId' => $storeResult['docserver_id'],
            'path'        => $storeResult['directory'],
            'filename'    => $storeResult['file_destination_name'],
            'version'     => $mainResource['version'] + 1,
            'fingerprint' => $storeResult['fingerPrint']
        ]);

        ResModel::update([
            'set'   => ['version' => $mainResource['version'] + 1],
            'where' => ['res_id = ?'],
            'data'  => [$resId]
        ]);
    }

    /**
     * @param int $resId
     * @return void
     * @throws Exception
     */
    private function setAttachmentAsSigned(int $resId): void
    {
        AttachmentModel::update([
            'set'   => ['status' => 'SIGN'],
            'where' => ['res_id = ?'],
            'data'  => [$resId]
        ]);
    }
}
