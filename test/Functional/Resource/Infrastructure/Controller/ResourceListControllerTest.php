<?php

namespace Resource\Infrastructure\Controller;

use Basket\models\BasketModel;
use Convert\models\AdrModel;
use MaarchCourrier\Tests\CourrierTestCase;
use Resource\controllers\ResController;
use Resource\controllers\ResourceListController;
use SrcCore\http\Response;
use SrcCore\models\DatabaseModel;
use Template\controllers\TemplateController;
use User\models\UserModel;

class ResourceListControllerTest extends CourrierTestCase
{
    private int $connectedUser;
    private int $groupId;
    private int $basketId;
    private array $createdResources = [];
    private static int $idSeqListinstanceBeforeTest = 0;
    private static int $idSeqResourceBeforeTest = 0;
    private static int $idCreatedTemplate = 0;

    public static function setUpBeforeClass(): void
    {
        self::$idSeqResourceBeforeTest = DatabaseModel::getNextSequenceValue(['sequenceId' => 'res_id_mlb_seq']) - 1;
        self::$idSeqListinstanceBeforeTest = DatabaseModel::getNextSequenceValue(['sequenceId' => 'listinstance_id_seq']) - 1;
        self::$idCreatedTemplate = (new ResourceListControllerTest)->createNewTemplateAndSetPositions();
    }

    public static function tearDownAfterClass(): void
    {
        if (self::$idSeqResourceBeforeTest !== 0) {
            DatabaseModel::updateSequence(['id' => 'res_id_mlb_seq', 'value' => self::$idSeqResourceBeforeTest]);
        } else {
            DatabaseModel::updateSequence(['id' => 'res_id_mlb_seq', 'value' => 1, 'isCalled' => false]);
        }

        if (self::$idSeqListinstanceBeforeTest !== 0) {
            DatabaseModel::updateSequence(['id' => 'listinstance_id_seq', 'value' => self::$idSeqListinstanceBeforeTest]);
        } else {
            DatabaseModel::updateSequence(['id' => 'listinstance_id_seq', 'value' => 1, 'isCalled' => false]);
        }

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
        $this->connectAsUser('bbain');
        $this->connectedUser = $GLOBALS['id'];
        $this->createdResources = [];

        $myBasket = BasketModel::getByBasketId(['basketId' => 'Basket_COU', 'select' => ['id', 'basket_id']]);
        $this->groupId = 4;
        if (empty($myBasket)) {
            // Ancien jeu de données
            $myBasket = BasketModel::getByBasketId(['basketId' => 'MyBasket', 'select' => ['id', 'basket_id']]);
            $this->groupId = 2;
        }

        $this->basketId = $myBasket['id'];
    }

    protected function tearDown(): void
    {
        foreach ($this->createdResources as $resId) {
            DatabaseModel::delete([
                'table' => 'res_letterbox',
                'where' => ['res_id = ?'],
                'data'  => [$resId]
            ]);
            DatabaseModel::delete([
                'table' => 'resource_contacts',
                'where' => ['res_id = ?'],
                'data'  => [$resId]
            ]);
            DatabaseModel::delete([
                'table' => 'listinstance',
                'where' => ['res_id = ?'],
                'data'  => [$resId]
            ]);
            AdrModel::deleteDocumentAdr(['where' => ['res_id = ?'], 'data' => [$resId]]);
        }
    }

    public function testCanGetResourcesInformationsWithSomeTemplateLinkInList(): void
    {
        $resourceListController = new ResourceListController();

        /* Creation of 3 resources */
        $this->createResourceForCurrentUser(true);
        $this->createResourceForCurrentUser(false);
        $this->createResourceForCurrentUser(true);

        $args = [
            'limit'  => 3,
            'offset' => 0,
            'order'  => 'creation_date DESC'
        ];
        $request = $this->createRequest('GET');
        $fullRequest = $request->withQueryParams($args);

        $response = $resourceListController->get(
            $fullRequest,
            new Response(),
            ['userId' => $this->connectedUser, 'groupId' => $this->groupId, 'basketId' => $this->basketId]
        );
        $responseBody = json_decode((string)$response->getBody(), true);
        $this->assertIsInt($responseBody['count']);
        $this->assertCount(3, $responseBody['resources']);
        foreach ($this->createdResources as $resId) {
            $this->assertTrue(in_array($resId, $responseBody['allResources']));
        }
        $this->assertSame($this->createdResources[2], $responseBody['resources'][0]['resId']);
        $this->assertNotEmpty($responseBody['resources'][0]['template']);
        $this->assertSame(self::$idCreatedTemplate, $responseBody['resources'][0]['template']['id']);
        $this->assertCount(2, $responseBody['resources'][0]['template']['signaturePositions']);

        $this->assertSame($this->createdResources[1], $responseBody['resources'][1]['resId']);
        $this->assertEmpty($responseBody['resources'][1]['template']);

        $this->assertSame($this->createdResources[0], $responseBody['resources'][2]['resId']);
        $this->assertNotEmpty($responseBody['resources'][2]['template']);
        $this->assertSame(self::$idCreatedTemplate, $responseBody['resources'][2]['template']['id']);
        $this->assertCount(2, $responseBody['resources'][2]['template']['signaturePositions']);
    }


    private function createResourceForCurrentUser(bool $addTemplateId): void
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
            'templateId'       => ($addTemplateId) ? self::$idCreatedTemplate : null
        ];

        $fullRequest = $this->createRequestWithBody('POST', $bodyMainResource);

        $response = $resController->create($fullRequest, new Response());
        $responseBody = json_decode((string)$response->getBody());

        $this->createdResources[] = $responseBody->resId;
    }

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