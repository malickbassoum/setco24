<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Attachment Controller Test
 * @author dev@maarch.org
 */

namespace Attachment\Infrastructure\Controller;

use Attachment\controllers\AttachmentController;
use Attachment\models\AttachmentModel;
use Convert\models\AdrModel;
use Exception;
use MaarchCourrier\Tests\CourrierTestCase;
use Resource\controllers\ResController;
use Resource\models\ResModel;
use SrcCore\http\Response;
use SrcCore\models\DatabaseModel;
use Template\controllers\TemplateController;
use User\models\UserModel;

class AttachmentControllerTest extends CourrierTestCase
{
    private int $connectedUser;
    private array $body = [];
    private ?int $mainResourceId = null;
    private array $createdAttachmentId = [];
    private static int $idSeqResourceBeforeTest = 0;
    private static int $idSeqAttachmentBeforeTest = 0;
    private static int $idSeqListinstanceBeforeTest = 0;
    private static int $idCreatedTemplate = 0;

    /**
     * @return void
     * @throws Exception
     */
    public static function setUpBeforeClass(): void
    {
        self::$idSeqResourceBeforeTest = DatabaseModel::getNextSequenceValue(['sequenceId' => 'res_id_mlb_seq']) - 1;
        self::$idSeqAttachmentBeforeTest = DatabaseModel::getNextSequenceValue(['sequenceId' => 'res_attachment_res_id_seq']) - 1;
        self::$idSeqListinstanceBeforeTest = DatabaseModel::getNextSequenceValue(['sequenceId' => 'listinstance_id_seq']) - 1;
        self::$idCreatedTemplate = (new AttachmentControllerTest())->createNewTemplateAndSetPositions();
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
            DatabaseModel::updateSequence(['id' => 'res_attachment_res_id_seq', 'value' => self::$idSeqAttachmentBeforeTest]);
        } else {
            DatabaseModel::updateSequence(['id' => 'res_attachment_res_id_seq', 'value' => 1, 'isCalled' => false]);
        }

        if (self::$idSeqListinstanceBeforeTest !== 0) {
            DatabaseModel::updateSequence(['id' => 'listinstance_id_seq', 'value' => self::$idSeqListinstanceBeforeTest]);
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
        $this->connectAsUser('mmanfred');
        $this->connectedUser = $GLOBALS['id'];
        $this->mainResourceId = null;
        $this->createdAttachmentId = [];
        $this->createMainResource();

        $fileContent = file_get_contents('test/Functional/samples/test.txt');
        $encodedFile = base64_encode($fileContent);
        $this->body = [
            "resIdMaster"    => $this->mainResourceId,
            "type"           => "response_project",
            "title"          => "Reponse PASCONTENT",
            "recipientId"    => 6,
            "recipientType"  => "contact",
            "validationDate" => null,
            "encodedFile"    => $encodedFile,
            "format"         => "txt",
            "status"         => "A_TRA"
        ];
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
     * @return void
     * @throws Exception
     */
    public function testCanCreateAttachmentWithTemplateIdLink(): void
    {
        $this->body['templateId'] = self::$idCreatedTemplate;
        $fullRequest = $this->createRequestWithBody('POST', $this->body);

        $attachmentController = new AttachmentController();
        $response = $attachmentController->create($fullRequest, new Response());
        $responseBody = json_decode((string)$response->getBody());
        $this->assertIsInt($responseBody->id);

        $this->createdAttachmentId[] = $responseBody->id;
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCannotCreateAttachmentIfTemplateIdIsNotInteger(): void
    {
        $this->body['templateId'] = 'toto';
        $fullRequest = $this->createRequestWithBody('POST', $this->body);

        $attachmentController = new AttachmentController();
        $response = $attachmentController->create($fullRequest, new Response());

        $responseBody = json_decode((string)$response->getBody());
        $this->assertSame(400, $response->getStatusCode());
        $this->assertSame("Body templateId is not an integer", $responseBody->errors);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCannotCreateAttachmentIfTemplateIdNotExists(): void
    {
        $this->body['templateId'] = 99999999;
        $fullRequest = $this->createRequestWithBody('POST', $this->body);

        $attachmentController = new AttachmentController();
        $response = $attachmentController->create($fullRequest, new Response());

        $responseBody = json_decode((string)$response->getBody());
        $this->assertSame(400, $response->getStatusCode());
        $this->assertSame("Body templateId does not exist", $responseBody->errors);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCanGetAttachmentInformationsWithTemplateLink(): void
    {
        $attachmentController = new AttachmentController();

        /* Attachment creation */
        $this->body['templateId'] = self::$idCreatedTemplate;
        $fullRequest = $this->createRequestWithBody('POST', $this->body);
        $response = $attachmentController->create($fullRequest, new Response());
        $responseBody = json_decode((string)$response->getBody());
        $this->createdAttachmentId[] = $responseBody->id;

        $fullRequest = $this->createRequest('GET');
        $response = $attachmentController->getById($fullRequest, new Response(), ['id' => $this->createdAttachmentId[0]]);
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(200, $response->getStatusCode());
        $this->assertNotEmpty($responseBody['template']);
        $this->assertSame(self::$idCreatedTemplate, $responseBody['template']['id']);
        $this->assertSame(2, count($responseBody['template']['signaturePositions']));
        $this->assertSame(0, $responseBody['template']['signaturePositions'][0]['sequence']);
        $this->assertSame(54.9, $responseBody['template']['signaturePositions'][0]['positionX']);
        $this->assertSame(71.92362093352192, $responseBody['template']['signaturePositions'][0]['positionY']);
        $this->assertTrue($responseBody['canUpdate']);
    }

    public function testCanGetAttachmentInformationsOfAnnotatedVersion(): void
    {
        $attachmentController = new AttachmentController();

        /* Attachment creation */
        $fullRequest = $this->createRequestWithBody('POST', $this->body);
        $response = $attachmentController->create($fullRequest, new Response());
        $responseBody = json_decode((string)$response->getBody());
        $this->createdAttachmentId[] = $responseBody->id;

        /* Version Creation */
        $bodyNewVersion = $this->body;
        $bodyNewVersion['originId'] = $this->createdAttachmentId[0];
        $fullRequest = $this->createRequestWithBody('POST', $bodyNewVersion);
        $response = $attachmentController->create($fullRequest, new Response());
        $responseBody = json_decode((string)$response->getBody());
        $this->createdAttachmentId[] = $responseBody->id;

        $this->setAttachmentAsAnnotated($this->createdAttachmentId[1]);

        $fullRequest = $this->createRequest('GET');
        $response = $attachmentController->getById($fullRequest, new Response(), ['id' => $this->createdAttachmentId[1]]);
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(200, $response->getStatusCode());
        $this->assertTrue($responseBody['isAnnotated']);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCanGetAttachmentInformationsByResIdMasterWithTemplateLink(): void
    {
        $attachmentController = new AttachmentController();

        /* Attachment creation */
        $this->body['templateId'] = self::$idCreatedTemplate;
        $fullRequest = $this->createRequestWithBody('POST', $this->body);
        $response = $attachmentController->create($fullRequest, new Response());
        $responseBody = json_decode((string)$response->getBody());
        $this->createdAttachmentId[] = $responseBody->id;

        $fullRequest = $this->createRequest('GET');
        $response = $attachmentController->getByResId($fullRequest, new Response(), ['resId' => $this->mainResourceId]);
        $responseBody = json_decode((string)$response->getBody(), true);
        $this->assertNotEmpty($responseBody['attachments']);
        $this->assertCount(1, $responseBody['attachments']);
        $this->assertNotEmpty($responseBody['attachments'][0]['template']);
        $this->assertCount(2, $responseBody['attachments'][0]['template']['signaturePositions']);
        $this->assertTrue($responseBody['attachments'][0]['canUpdate']);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCannotRetrieveOriginalContentIfIdIsNotAnInteger(): void
    {
        $attachmentController = new AttachmentController();

        $request = $this->createRequest('GET');
        $response = $attachmentController->getOriginalFileContent($request, new Response(), ['id' => 'toto']);
        $responseBody = json_decode((string)$response->getBody(), true);
        $this->assertSame(400, $response->getStatusCode());
        $this->assertSame('Route id is not an integer', $responseBody['errors']);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCannotRetrieveOriginalContentIfAttachmentIsNotFound(): void
    {
        $attachmentController = new AttachmentController();

        $request = $this->createRequest('GET');
        $response = $attachmentController->getOriginalFileContent($request, new Response(), ['id' => self::$idSeqAttachmentBeforeTest + 100]);
        $responseBody = json_decode((string)$response->getBody(), true);
        $this->assertSame(400, $response->getStatusCode());
        $this->assertSame('Attachment not found', $responseBody['errors']);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCanRetrieveOriginalContent(): void
    {
        $attachmentController = new AttachmentController();

        /* Attachment creation */
        $fullRequest = $this->createRequestWithBody('POST', $this->body);
        $response = $attachmentController->create($fullRequest, new Response());
        $responseBody = json_decode((string)$response->getBody());
        $this->createdAttachmentId[] = $responseBody->id;

        $fileContent = file_get_contents('test/Functional/samples/test.txt');
        $encodedFile = base64_encode($fileContent);

        $request = $this->createRequest('GET');
        $aArgs = [
            'mode'  => 'base64'
        ];
        $fullRequest = $request->withQueryParams($aArgs);

        $response = $attachmentController->getOriginalFileContent($fullRequest, new Response(), ['id' => $this->createdAttachmentId[0]]);
        $responseBody = json_decode((string)$response->getBody(), true);
        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame($encodedFile, $responseBody['encodedDocument']);
        $this->assertSame('txt', $responseBody['extension']);
        $this->assertSame('text/plain', $responseBody['mimeType']);
        $this->assertSame('Reponse PASCONTENT.txt', $responseBody['filename']);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCanRetrieveOriginalContentOfLastAnnotatedVersion(): void
    {
        $attachmentController = new AttachmentController();

        /* Attachment creation */
        $fullRequest = $this->createRequestWithBody('POST', $this->body);
        $response = $attachmentController->create($fullRequest, new Response());
        $responseBody = json_decode((string)$response->getBody());
        $this->createdAttachmentId[] = $responseBody->id;


        /* Version Creation */
        $bodyNewVersion = $this->body;
        $bodyNewVersion['originId'] = $this->createdAttachmentId[0];
        $fullRequest = $this->createRequestWithBody('POST', $bodyNewVersion);
        $response = $attachmentController->create($fullRequest, new Response());
        $responseBody = json_decode((string)$response->getBody());
        $this->createdAttachmentId[] = $responseBody->id;

        $this->setAttachmentAsAnnotated($this->createdAttachmentId[1]);


        $fileContent = file_get_contents('test/Functional/samples/test.txt');
        $encodedFile = base64_encode($fileContent);

        $request = $this->createRequest('GET');
        $aArgs = [
            'mode'     => 'base64'
        ];
        $fullRequest = $request->withQueryParams($aArgs);

        $response = $attachmentController->getOriginalFileContent($fullRequest, new Response(), ['id' => $this->createdAttachmentId[1]]);
        $responseBody = json_decode((string)$response->getBody(), true);
        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame($encodedFile, $responseBody['encodedDocument']);
        $this->assertSame('txt', $responseBody['extension']);
        $this->assertSame('text/plain', $responseBody['mimeType']);
        $this->assertSame('Reponse PASCONTENT_V2.txt', $responseBody['filename']);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCanRetrieveOriginalContentOfLastNotAnnotatedVersion(): void
    {
        $attachmentController = new AttachmentController();

        /* Attachment creation */
        $fullRequest = $this->createRequestWithBody('POST', $this->body);
        $response = $attachmentController->create($fullRequest, new Response());
        $responseBody = json_decode((string)$response->getBody());
        $this->createdAttachmentId[] = $responseBody->id;

        /* Version Creation */
        $bodyNewVersion = $this->body;
        $bodyNewVersion['originId'] = $this->createdAttachmentId[0];
        $fullRequest = $this->createRequestWithBody('POST', $bodyNewVersion);
        $response = $attachmentController->create($fullRequest, new Response());
        $responseBody = json_decode((string)$response->getBody());
        $this->createdAttachmentId[] = $responseBody->id;

        $this->setAttachmentAsAnnotated($this->createdAttachmentId[1]);

        $fileContent = file_get_contents('test/Functional/samples/test.txt');
        $encodedFile = base64_encode($fileContent);

        $request = $this->createRequest('GET');
        $aArgs = [
            'mode'               => 'base64',
            'unannotatedVersion' => true
        ];
        $fullRequest = $request->withQueryParams($aArgs);

        $response = $attachmentController->getOriginalFileContent($fullRequest, new Response(), ['id' => $this->createdAttachmentId[1]]);
        $responseBody = json_decode((string)$response->getBody(), true);
        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame($encodedFile, $responseBody['encodedDocument']);
        $this->assertSame('txt', $responseBody['extension']);
        $this->assertSame('text/plain', $responseBody['mimeType']);
        $this->assertSame('Reponse PASCONTENT.txt', $responseBody['filename']);
    }

    /**
     * @return void
     * @throws Exception
     */

    public function testCheckCanUpdateAttributeIsFalseIfStatusIsSign(): void
    {
        $attachmentController = new AttachmentController();

        $this->body['templateId'] = self::$idCreatedTemplate;
        $fullRequest = $this->createRequestWithBody('POST', $this->body);
        $response = $attachmentController->create($fullRequest, new Response());
        $responseBody = json_decode((string)$response->getBody());
        $this->createdAttachmentId[] = $responseBody->id;

        $this->updateAttachmentStatus($this->createdAttachmentId[0], 'SIGN');

        $fullRequest = $this->createRequest('GET');
        $response = $attachmentController->getById($fullRequest, new Response(), ['id' => $this->createdAttachmentId[0]]);
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(200, $response->getStatusCode());
        $this->assertFalse($responseBody['canUpdate']);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCanRetrieveContent(): void
    {
        $attachmentController = new AttachmentController();

        /* Attachment creation */
        $fullRequest = $this->createRequestWithBody('POST', $this->body);
        $response = $attachmentController->create($fullRequest, new Response());
        $responseBody = json_decode((string)$response->getBody());
        $this->createdAttachmentId[] = $responseBody->id;

        $request = $this->createRequest('GET');
        $aArgs = [
            'mode'  => 'base64'
        ];
        $fullRequest = $request->withQueryParams($aArgs);

        $response = $attachmentController->getFileContent($fullRequest, new Response(), ['id' => $this->createdAttachmentId[0]]);
        $responseBody = json_decode((string)$response->getBody(), true);
        $this->assertSame(200, $response->getStatusCode());
        $this->assertNotEmpty($responseBody['encodedDocument']);
        $this->assertSame('txt', $responseBody['originalFormat']);
        $this->assertSame('application/pdf', $responseBody['mimeType']);
        $this->assertSame('Reponse PASCONTENT.txt', $responseBody['filename']);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCanRetrieveContentOfLastAnnotatedVersion(): void
    {
        $attachmentController = new AttachmentController();

        /* Attachment creation */
        $fullRequest = $this->createRequestWithBody('POST', $this->body);
        $response = $attachmentController->create($fullRequest, new Response());
        $responseBody = json_decode((string)$response->getBody());
        $this->createdAttachmentId[] = $responseBody->id;

        /* Version Creation */
        $fileContent = file_get_contents('test/Functional/samples/test.pdf');
        $encodedFile = base64_encode($fileContent);

        $bodyNewVersion = $this->body;
        $bodyNewVersion['originId'] = $this->createdAttachmentId[0];
        $bodyNewVersion['format'] = 'pdf';
        $bodyNewVersion['encodedFile'] = $encodedFile;

        $fullRequest = $this->createRequestWithBody('POST', $bodyNewVersion);
        $response = $attachmentController->create($fullRequest, new Response());
        $responseBody = json_decode((string)$response->getBody());
        $this->createdAttachmentId[] = $responseBody->id;

        $this->setAttachmentAsAnnotated($this->createdAttachmentId[1]);

        $request = $this->createRequest('GET');
        $aArgs = [
            'mode'     => 'base64'
        ];
        $fullRequest = $request->withQueryParams($aArgs);

        $response = $attachmentController->getFileContent($fullRequest, new Response(), ['id' => $this->createdAttachmentId[1]]);
        $responseBody = json_decode((string)$response->getBody(), true);
        $this->assertSame(200, $response->getStatusCode());
        $this->assertNotEmpty($responseBody['encodedDocument']);
        $this->assertSame('pdf', $responseBody['originalFormat']);
        $this->assertSame('application/pdf', $responseBody['mimeType']);
        $this->assertSame('Reponse PASCONTENT.pdf', $responseBody['filename']);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCanRetrieveContentOfLastNotAnnotatedVersion(): void
    {
        $attachmentController = new AttachmentController();

        /* Attachment creation */
        $fullRequest = $this->createRequestWithBody('POST', $this->body);
        $response = $attachmentController->create($fullRequest, new Response());
        $responseBody = json_decode((string)$response->getBody());
        $this->createdAttachmentId[] = $responseBody->id;

        /* Version Creation */
        $fileContent = file_get_contents('test/Functional/samples/test.pdf');
        $encodedFile = base64_encode($fileContent);

        $bodyNewVersion = $this->body;
        $bodyNewVersion['originId'] = $this->createdAttachmentId[0];
        $bodyNewVersion['format'] = 'pdf';
        $bodyNewVersion['encodedFile'] = $encodedFile;

        $fullRequest = $this->createRequestWithBody('POST', $bodyNewVersion);
        $response = $attachmentController->create($fullRequest, new Response());
        $responseBody = json_decode((string)$response->getBody());
        $this->createdAttachmentId[] = $responseBody->id;

        $this->setAttachmentAsAnnotated($this->createdAttachmentId[1]);

        $request = $this->createRequest('GET');
        $aArgs = [
            'mode'               => 'base64',
            'unannotatedVersion' => true
        ];
        $fullRequest = $request->withQueryParams($aArgs);

        $response = $attachmentController->getFileContent($fullRequest, new Response(), ['id' => $this->createdAttachmentId[1]]);
        $responseBody = json_decode((string)$response->getBody(), true);
        $this->assertSame(200, $response->getStatusCode());
        $this->assertNotEmpty($responseBody['encodedDocument']);
        $this->assertSame('txt', $responseBody['originalFormat']);
        $this->assertSame('text/plain', $responseBody['mimeType']);
        $this->assertSame('Reponse PASCONTENT.txt', $responseBody['filename']);
    }

    private function updateAttachmentStatus(int $id, string $status): void
    {
        AttachmentModel::update([
            'set'   => [
                'status' => $status,
            ],
            'where' => ['res_id = ?'],
            'data'  => [$id]
        ]);
    }

    private function createMainResource(): void
    {
        $resController = new ResController();

        $fileContent = file_get_contents('test/Functional/samples/test.txt');
        $encodedFile = base64_encode($fileContent);

        $bodyMainResource = [
            'modelId'          => 1,
            'status'           => 'NEW',
            'encodedFile'      => $encodedFile,
            'format'           => 'txt',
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
    }

    /**
     * @return int
     * @throws Exception
     */
    private function createNewTemplateAndSetPositions(): int
    {
        $templateController = new TemplateController();

        $fileContent = file_get_contents('modules/templates/templates/styles/AR_Masse_Simple.docx');
        $encodedFile = base64_encode($fileContent);

        $args = [
            'label'                    => 'TEMPLATE TEST OFFICE',
            'description'              => 'TEMPLATE TEST OFFICE',
            'target'                   => 'indexingFile',
            'template_attachment_type' => 'all',
            'type'                     => 'OFFICE',
            'datasource'               => 'letterbox_attachment',
            'entities'                 => ['TST', 'BAD'],
            'file'                     => [
                'content' => $encodedFile,
                'format'  => 'docx'
            ],
            'signaturePositions'      => [
                [
                    "page"      => 1,
                    "sequence"  => 0,
                    "positionX" => 54.9,
                    "positionY" => 71.92362093352192
                ],
                [
                    "page"      => 1,
                    "sequence"  => 1,
                    "positionX" => 13.8,
                    "positionY" => 64.002828854314
                ]
            ],
            'docserver_id' => 'TEMPLATES'
        ];
        $fullRequest = $this->createRequestWithBody('POST', $args);

        $GLOBALS['login'] = 'superadmin';
        $userInfo = UserModel::getByLogin(['login' => $GLOBALS['login'], 'select' => ['id']]);
        $GLOBALS['id'] = $userInfo['id'];

        $response = $templateController->create($fullRequest, new Response());
        $responseBody = json_decode((string)$response->getBody());

        return $responseBody->template;
    }

    /**
     * @param  int  $resId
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
}
