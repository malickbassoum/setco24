<?php

namespace DiffusionList\Infrastructure\Controller;

use Attachment\controllers\AttachmentController;
use Convert\models\AdrModel;
use Entity\controllers\ListInstanceController;
use MaarchCourrier\Tests\CourrierTestCase;
use Resource\controllers\ResController;
use SrcCore\http\Response;
use SrcCore\models\DatabaseModel;

class ListInstanceControllerTest extends CourrierTestCase
{
    private int $connectedUser;
    private array $body = [];
    private ?int $mainResourceId = null;
    private ?int $attachmentId = null;

    private static int $idSeqResourceBeforeTest = 0;
    private static int $idSeqAttachmentBeforeTest = 0;
    private static int $idSeqListinstanceBeforeTest = 0;

    public static function setUpBeforeClass(): void
    {
        self::$idSeqResourceBeforeTest = DatabaseModel::getNextSequenceValue(['sequenceId' => 'res_id_mlb_seq']) - 1;
        self::$idSeqAttachmentBeforeTest = DatabaseModel::getNextSequenceValue(['sequenceId' => 'res_attachment_res_id_seq']) - 1;
        self::$idSeqListinstanceBeforeTest = DatabaseModel::getNextSequenceValue(['sequenceId' => 'listinstance_id_seq']) - 1;
    }

    public static function tearDownAfterClass(): void
    {
        if (self::$idSeqResourceBeforeTest !== 0) {
            DatabaseModel::updateSequence(['id' => 'res_id_mlb_seq', 'value' => self::$idSeqResourceBeforeTest]);
        } else {
            DatabaseModel::updateSequence(['id' => 'res_id_mlb_seq', 'value' => 1, 'isCalled' => false]);
        }

        if (self::$idSeqAttachmentBeforeTest !== 0) {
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

    protected function setUp(): void
    {
        $this->connectAsUser('mmanfred');
        $this->connectedUser = $GLOBALS['id'];

        $this->createResourceForCurrentUser();

        $this->body = [];
    }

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

        if (!empty($this->attachmentId)) {
            DatabaseModel::delete([
                'table' => 'res_attachments',
                'where' => ['res_id = ?'],
                'data'  => [$this->attachmentId]
            ]);
            AdrModel::deleteAttachmentAdr(['where' => ['res_id = ?'], 'data' => [$this->attachmentId]]);
        }
    }

    public function testCreateVisaCircuitWithPositionsOnMainResource(): void
    {
        $listinstanceController = new ListInstanceController();
        $this->body = [
            'resources' => [
                [
                    'resId'         => $this->mainResourceId,
                    'listInstances' => [
                        [
                            'difflist_type'       => 'VISA_CIRCUIT',
                            'item_id'             => 17,
                            'item_mode'           => 'sign',
                            'item_type'           => 'user',
                            'requested_signature' => true,
                            'sequence'            => 0,
                            'signaturePositions'  => [
                                [
                                    'mainDocument' => true,
                                    'page'         => 1,
                                    'positionX'    => 13.5,
                                    'positionY'    => 65.77086280056577,
                                    'resId'        => $this->mainResourceId,
                                    'sequence'     => 0
                                ]
                            ]
                        ],
                        [
                            'difflist_type'       => 'VISA_CIRCUIT',
                            'item_id'             => 17,
                            'item_mode'           => 'sign',
                            'item_type'           => 'user',
                            'requested_signature' => true,
                            'sequence'            => 0,
                            'signaturePositions'  => [
                                [
                                    'mainDocument' => true,
                                    'page'         => 1,
                                    'positionX'    => 55.1,
                                    'positionY'    => 75.60113154172561,
                                    'resId'        => $this->mainResourceId,
                                    'sequence'     => 1
                                ]
                            ]
                        ]
                    ]
                ]
            ]
        ];
    }

    public function testCreateVisaCircuitWithPositionsOnAttachment(): void
    {

    }

    public function testSynchroSignaturePositionsForResourceOnVisaCircuitChangeOrder(): void
    {

    }

    public function testSynchroSignaturePositionsForResourceOnVisaCircuitUserAddition(): void
    {

    }

    public function testSynchroSignaturePositionsForResourceOnVisaCircuitUserDeletion(): void
    {

    }

    public function testSynchroSignaturePositionsForAttachmentOnVisaCircuitChangeOrder(): void
    {

    }

    public function testSynchroSignaturePositionsForAttachmentOnVisaCircuitUserAddition(): void
    {

    }

    public function testSynchroSignaturePositionsForAttachmentOnVisaCircuitUserDeletion(): void
    {

    }

    private function createResourceForCurrentUser(): void
    {
        $resController = new ResController();

        $fileContent = file_get_contents('test/Functional/samples/test.txt');
        $encodedFile = base64_encode($fileContent);

        $bodyMainResource = [
            'modelId'          => 1,
            'status'           => 'COU',
            'encodedFile'      => $encodedFile,
            'format'           => 'txt',
            'confidentiality'  => false,
            'chrono'           => true,
            'documentDate'     => '2019-01-01 17:18:47',
            'arrivalDate'      => '2019-01-01 17:18:47',
            'processLimitDate' => '2029-01-01',
            'doctype'          => 101,
            'destination'      => 6,
            'subject'          => 'Breaking News : Superman is alive - PHP unit',
            'typist'           => $this->connectedUser,
            'priority'         => 'poiuytre1357nbvc',
            'senders'          => [['type' => 'contact', 'id' => 6, 'label' => 'Bernard PASCONTENT']],
            'integrations'     => ['inSignatureBook' => true],
            'diffusionList'    => [['id' => $this->connectedUser, 'mode' => 'dest', 'type' => 'user']],
            'templateId'       => null
        ];

        $fullRequest = $this->createRequestWithBody('POST', $bodyMainResource);

        $response = $resController->create($fullRequest, new Response());
        $responseBody = json_decode((string)$response->getBody());

        $this->mainResourceId = $responseBody->resId;
    }
    private function createAttachment(): void
    {
        $fileContent = file_get_contents('test/Functional/samples/test.txt');
        $encodedFile = base64_encode($fileContent);

        $bodyAttachment = [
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

        $attachmentController = new AttachmentController();
        $fullRequest = $this->createRequestWithBody('POST', $bodyAttachment);

        $response = $attachmentController->create($fullRequest, new Response());
        $responseBody = json_decode((string)$response->getBody());

        $this->attachmentId = $responseBody->id;
    }

    private function getInformationsMainResource(): array
    {
        return [];
    }

    private function getInformationsAttachment(): array
    {
        return [];
    }
}