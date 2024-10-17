<?php

namespace MaarchCourrier\Tests\Functional\Resource\Infrastructure\Controller;

use Convert\models\AdrModel;
use MaarchCourrier\Tests\CourrierTestCase;
use Resource\controllers\ResController;
use Resource\models\ResModel;
use SrcCore\http\Response;
use SrcCore\models\DatabaseModel;
use Template\controllers\TemplateController;
use User\models\UserModel;

class ResControllerTest extends CourrierTestCase
{
    private int $connectedUser;
    private array $body = [];
    private ?int $mainResourceId = null;

    private static int $idSeqResourceBeforeTest = 0;
    private static int $idSeqListinstanceBeforeTest = 0;
    private static int $idCreatedTemplate = 0;

    public static function setUpBeforeClass(): void
    {
        self::$idSeqResourceBeforeTest = DatabaseModel::getNextSequenceValue(['sequenceId' => 'res_id_mlb_seq']) - 1;
        self::$idSeqListinstanceBeforeTest = DatabaseModel::getNextSequenceValue(['sequenceId' => 'listinstance_id_seq']) - 1;
        self::$idCreatedTemplate = (new ResControllerTest)->createNewTemplateAndSetPositions();
    }

    public static function tearDownAfterClass(): void
    {
        /* if (!empty(self::$idSeqResourceBeforeTest)) {
            DatabaseModel::updateSequence(['id' => 'res_id_mlb_seq', 'value' => self::$idSeqResourceBeforeTest]);
        }

        if (!empty(self::$idSeqListinstanceBeforeTest)) {
            DatabaseModel::updateSequence(['id' => 'listinstance_id_seq', 'value' => self::$idSeqListinstanceBeforeTest]);
        } */
        DatabaseModel::resetSequence(['id' => 'res_id_mlb_seq', 'key' => 'res_id', 'table' => 'res_letterbox']);
        DatabaseModel::resetSequence(['id' => 'listinstance_id_seq', 'key' => 'listinstance_id', 'table' => 'listinstance']);

        if (!empty(self::$idCreatedTemplate)) {
            DatabaseModel::delete([
                'table' => 'templates_association',
                'where' => ['template_id = ?'],
                'data'  => [self::$idCreatedTemplate]
            ]);

            DatabaseModel::delete([
                'table' => 'templates',
                'where' => ['template_id = ?'],
                'data'  => [self::$idCreatedTemplate]
            ]);
        }
    }

    protected function setUp(): void
    {
        $this->connectAsUser('mmanfred');
        $this->connectedUser = $GLOBALS['id'];

        $this->mainResourceId = null;

        $fileContent = file_get_contents('test/Functional/samples/test.txt');
        $encodedFile = base64_encode($fileContent);

        $this->body = [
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
            'destination'      => 9,
            'subject'          => 'Breaking News : Superman is alive - PHP unit',
            'typist'           => $this->connectedUser,
            'priority'         => 'poiuytre1357nbvc',
            'senders'          => [['type' => 'contact', 'id' => 6, 'label' => 'Bernard PASCONTENT']],
            'integrations'     => ['inSignatureBook' => true],
            'diffusionList'    => [['id' => $this->connectedUser, 'mode' => 'dest', 'type' => 'user']]
        ];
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
                'table' => 'listinstance',
                'where' => ['res_id = ?'],
                'data'  => [$this->mainResourceId]
            ]);

            DatabaseModel::delete([
                'table' => 'resource_contacts',
                'where' => ['res_id = ?'],
                'data'  => [$this->mainResourceId]
            ]);

            DatabaseModel::delete([
                'table' => 'history',
                'where' => ['record_id = ?', 'table_name = ?'],
                'data'  => [$this->mainResourceId, 'res_letterbox']
            ]);

            DatabaseModel::delete([
                'table' => 'notes',
                'where' => ['identifier = ?'],
                'data'  => [$this->mainResourceId]
            ]);

            AdrModel::deleteDocumentAdr(['where' => ['res_id = ?'], 'data' => [$this->mainResourceId]]);
        }
    }

    public function testCanCreateResourceWithTemplateIdLink(): void
    {
        $this->body['templateId'] = self::$idCreatedTemplate;

        $fullRequest = $this->createRequestWithBody('POST', $this->body);

        $resController = new ResController();

        echo "Création du document : ";
        $response = $resController->create($fullRequest, new Response());
        $responseBody = json_decode((string)$response->getBody());

        $this->assertIsInt($responseBody->resId);

        $this->mainResourceId = $responseBody->resId;
        echo $this->mainResourceId . "\n";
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

    /* public function testCanGetResourceInformationsWithTemplateLink(): void
    {
        $resController = new ResController();

        $this->body['templateId'] = self::$idCreatedTemplate;
        $fullRequest = $this->createRequestWithBody('POST', $this->body);
        $response = $resController->create($fullRequest, new Response());
        $responseBody = json_decode((string)$response->getBody());
        $this->mainResourceId = $responseBody->resId;

        $fullRequest = $this->createRequest('GET');
        $response = $resController->getById($fullRequest, new Response(), ['resId' => $this->mainResourceId]);
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(200, $response->getStatusCode());
        $this->assertNotEmpty($responseBody['template']);
        $this->assertSame(self::$idCreatedTemplate, $responseBody['template']['id']);
        $this->assertSame(2, count($responseBody['template']['signaturePositions']));
        $this->assertSame(0, $responseBody['template']['signaturePositions'][0]['sequence']);
        $this->assertSame(54.9, $responseBody['template']['signaturePositions'][0]['positionX']);
        $this->assertSame(71.92362093352192, $responseBody['template']['signaturePositions'][0]['positionY']);
    } */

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
            ]
        ];
        $fullRequest = $this->createRequestWithBody('POST', $args);

        $GLOBALS['login'] = 'superadmin';
        $userInfo = UserModel::getByLogin(['login' => $GLOBALS['login'], 'select' => ['id']]);
        $GLOBALS['id'] = $userInfo['id'];

        $response = $templateController->create($fullRequest, new Response());
        $responseBody = json_decode((string)$response->getBody());

        return $responseBody->template;
    }
}
