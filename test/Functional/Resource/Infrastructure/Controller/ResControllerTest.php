<?php

namespace MaarchCourrier\Tests\Functional\Resource\Infrastructure\Controller;

use Convert\models\AdrModel;
use MaarchCourrier\Tests\CourrierTestCase;
use Resource\controllers\ResController;
use Resource\models\ResModel;
use SrcCore\http\Response;
use SrcCore\models\DatabaseModel;

class ResControllerTest extends CourrierTestCase
{
    private int $connectedUser;
    private array $body = [];
    private ?int $mainResourceId = null;

    private static int $idSeqResourceBeforeTest = 0;
    private static int $idSeqAdrLetterboxBeforeTest = 0;
    private static int $idSeqAttachmentBeforeTest = 0;
    private static int $idSeqAdrAttachmentBeforeTest = 0;

    public static function setUpBeforeClass(): void
    {
        self::$idSeqResourceBeforeTest = DatabaseModel::getNextSequenceValue(['sequenceId' => 'res_id_mlb_seq']) - 1;
        //self::$idSeqAdrLetterboxBeforeTest = DatabaseModel::getNextSequenceValue(['sequenceId' => 'adr_letterbox_id_seq']) - 1;
        self::$idSeqAttachmentBeforeTest = DatabaseModel::getNextSequenceValue(['sequenceId' => 'res_attachment_res_id_seq']) - 1;
        //self::$idSeqAdrAttachmentBeforeTest = DatabaseModel::getNextSequenceValue(['sequenceId' => 'adr_attachments_id_seq']) - 1;
    }
    public static function tearDownAfterClass(): void
    {
        $sequenceResId = self::$idSeqResourceBeforeTest ?? 100;
        DatabaseModel::updateSequence(['id' => 'res_id_mlb_seq', 'value' => $sequenceResId]);
        $sequenceAttachment = self::$idSeqAttachmentBeforeTest ?? 1;
        DatabaseModel::updateSequence(['id' => 'res_attachment_res_id_seq', 'value' => $sequenceAttachment]);
        //DatabaseModel::updateSequence(['id' => 'adr_letterbox_id_seq', 'value' => self::$idSeqAdrLetterboxBeforeTest]);
        //DatabaseModel::updateSequence(['id' => 'adr_attachments_id_seq', 'value' => self::$idSeqAdrAttachmentBeforeTest]);
    }

    protected function setUp(): void
    {
        $this->connectAsUser('mmanfred');
        $this->connectedUser = $GLOBALS['id'];

        $fileContent = file_get_contents('test/Functional/samples/test.txt');
        $encodedFile = base64_encode($fileContent);

        $this->body = [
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
    }

    protected function tearDown(): void
    {
        if (!empty($this->mainResourceId)) {
            ResModel::delete(['where' => ['res_id = ?'], 'data' => [$this->mainResourceId]]);
            AdrModel::deleteDocumentAdr(['where' => ['res_id = ?'], 'data' => [$this->mainResourceId]]);
        }
    }

    public function testCanCreateResourceWithTemplateIdLink(): void
    {
        $this->body['templateId'] = 1040;

        $fullRequest = $this->createRequestWithBody('POST', $this->body);

        $resController = new ResController();
        $response = $resController->create($fullRequest, new Response());
        $responseBody = json_decode((string)$response->getBody());

        $this->assertIsInt($responseBody->resId);

        $this->mainResourceId = $responseBody->resId;
    }

    public function testCannotCreateResourceIfTemplateIdIsNotInteger(): void
    {
        $this->body['templateId'] = 'toto';

        $fullRequest = $this->createRequestWithBody('POST', $this->body);

        $resController = new ResController();
        $response = $resController->create($fullRequest, new Response());
        $responseBody = json_decode((string)$response->getBody());
        $this->assertSame(400, $response->getStatusCode());
        $this->assertSame("Body templateId is not an integer", $responseBody->errors);
    }

    public function testCannotCreateResourceIfTemplateIdNotExists(): void
    {
        $this->body['templateId'] = 99999999;

        $fullRequest = $this->createRequestWithBody('POST', $this->body);

        $resController = new ResController();
        $response = $resController->create($fullRequest, new Response());
        $responseBody = json_decode((string)$response->getBody());

        $this->assertSame(400, $response->getStatusCode());
        $this->assertSame("Body templateId does not exist", $responseBody->errors);
    }
}
