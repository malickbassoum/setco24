<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Res Controller Test
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Functional\Resource\Infrastructure\Controller;

use Convert\models\AdrModel;
use Exception;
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

    /**
     * @return void
     * @throws Exception
     */
    public static function setUpBeforeClass(): void
    {
        self::$idSeqResourceBeforeTest = DatabaseModel::getNextSequenceValue(['sequenceId' => 'res_id_mlb_seq']) - 1;
        self::$idSeqListinstanceBeforeTest = DatabaseModel::getNextSequenceValue(['sequenceId' => 'listinstance_id_seq']
            ) - 1;
        self::$idCreatedTemplate = (new ResControllerTest())->createNewTemplateAndSetPositions();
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

        if (self::$idSeqListinstanceBeforeTest !== 0) {
            DatabaseModel::updateSequence(['id' => 'listinstance_id_seq', 'value' => self::$idSeqListinstanceBeforeTest]
            );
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

    /**
     * @return void
     */
    protected function setUp(): void
    {
        $this->connectAsUser('mmanfred');
        $this->connectedUser = $GLOBALS['id'];

        $this->mainResourceId = null;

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
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCanCreateResourceWithTemplateIdLink(): void
    {
        $this->body['templateId'] = self::$idCreatedTemplate;

        $fullRequest = $this->createRequestWithBody('POST', $this->body);

        $resController = new ResController();
        $response = $resController->create($fullRequest, new Response());
        $responseBody = json_decode((string)$response->getBody());

        $this->assertIsInt($responseBody->resId);

        $this->mainResourceId = $responseBody->resId;
    }

    /**
     * @return void
     * @throws Exception
     */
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

    /**
     * @return void
     * @throws Exception
     */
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

    /**
     * @return void
     * @throws Exception
     */
    public function testCanGetResourceInformationsWithTemplateLink(): void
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
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCanGetResourceInformationsWithTemplateLinkOfNotAnnotatedVersion(): void
    {
        $this->connectAsUser('bblier');
        $this->connectedUser = $GLOBALS['id'];

        $resController = new ResController();
        $this->createMainResourceAndVersion();

        $fullRequest = $this->createRequest('GET');
        $response = $resController->getById($fullRequest, new Response(), ['resId' => $this->mainResourceId]);
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(200, $response->getStatusCode());
        $this->assertFalse($responseBody['isAnnotated']);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCanGetResourceInformationsWithTemplateLinkOfAnnotatedVersion(): void
    {
        $this->connectAsUser('bblier');
        $this->connectedUser = $GLOBALS['id'];

        $resController = new ResController();
        $this->createMainResourceAndVersion();
        $this->setResourceAsAnnotated();

        $fullRequest = $this->createRequest('GET');
        $response = $resController->getById($fullRequest, new Response(), ['resId' => $this->mainResourceId]);
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(200, $response->getStatusCode());
        $this->assertTrue($responseBody['isAnnotated']);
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
            'signaturePositions'       => [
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
            'docserver_id'             => 'TEMPLATES'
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
     * @return void
     * @throws Exception
     */
    public function testCannotCreateVersionOfResourceIfEncodedFileIsEmpty(): void
    {
        $this->connectAsUser('bblier');
        $this->connectedUser = $GLOBALS['id'];

        $resController = new ResController();

        $this->body['templateId'] = self::$idCreatedTemplate;

        $fullRequest = $this->createRequestWithBody('POST', $this->body);
        $response = $resController->create($fullRequest, new Response());
        $responseBody = json_decode((string)$response->getBody());
        $this->mainResourceId = $responseBody->resId;

        $bodyVersion = [
            "resId" => $this->mainResourceId
        ];

        $queryParams = [
            'onlyDocument' => true
        ];

        $fullRequest = $this->createRequestWithBody('PUT', $bodyVersion);
        $fullRequest = $fullRequest->withQueryParams($queryParams);
        $response = $resController->update($fullRequest, new Response(), ['resId' => $this->mainResourceId]);
        $responseBody = json_decode((string)$response->getBody(), true);
        $this->assertSame(400, $response->getStatusCode());
        $this->assertSame('Body encodedFile is not set or empty', $responseBody['errors']);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCanCreateVersionOfResource(): void
    {
        $this->connectAsUser('bblier');
        $this->connectedUser = $GLOBALS['id'];

        $resController = new ResController();

        $this->body['templateId'] = self::$idCreatedTemplate;

        $fullRequest = $this->createRequestWithBody('POST', $this->body);
        $response = $resController->create($fullRequest, new Response());
        $responseBody = json_decode((string)$response->getBody());
        $this->mainResourceId = $responseBody->resId;

        // Creation de la version
        $fileContent = file_get_contents('test/Functional/samples/test.txt');
        $encodedFile = base64_encode($fileContent);

        $bodyVersion = [
            "encodedFile" => $encodedFile,
            "format"      => "txt",
            "resId"       => $this->mainResourceId
        ];

        $queryParams = [
            'onlyDocument' => true
        ];

        $fullRequest = $this->createRequestWithBody('PUT', $bodyVersion);
        $fullRequest = $fullRequest->withQueryParams($queryParams);
        $response = $resController->update($fullRequest, new Response(), ['resId' => $this->mainResourceId]);
        $this->assertSame(204, $response->getStatusCode());
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCannotRetrieveOriginalContentIfIdIsNotAnInteger(): void
    {
        $resController = new ResController();
        $this->createMainResourceAndVersion();
        $this->setResourceAsAnnotated();

        $request = $this->createRequest('GET');
        $aArgs = [
            'mode'               => 'base64',
            'unannotatedVersion' => true
        ];
        $fullRequest = $request->withQueryParams($aArgs);
        $response = $resController->getOriginalFileContent($fullRequest, new Response(), ['resId' => 'toto']);
        $responseBody = json_decode((string)$response->getBody(), true);
        $this->assertSame(403, $response->getStatusCode());
        $this->assertSame('Document out of perimeter', $responseBody['errors']);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCannotRetrieveOriginalContentIfResourceIsNotFound(): void
    {
        $this->connectAsUser('bblier');
        $this->connectedUser = $GLOBALS['id'];

        $resController = new ResController();
        $this->createMainResourceAndVersion();
        $this->setResourceAsAnnotated();

        $request = $this->createRequest('GET');
        $aArgs = [
            'mode'               => 'base64',
            'unannotatedVersion' => true
        ];
        $fullRequest = $request->withQueryParams($aArgs);
        $response = $resController->getOriginalFileContent(
            $fullRequest,
            new Response(),
            ['resId' => self::$idSeqResourceBeforeTest + 100]
        );
        $responseBody = json_decode((string)$response->getBody(), true);
        $this->assertSame(403, $response->getStatusCode());
        $this->assertSame('Document out of perimeter', $responseBody['errors']);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCanRetrieveOriginalContentOfLastAnnotatedVersion(): void
    {
        $this->connectAsUser('bblier');
        $this->connectedUser = $GLOBALS['id'];

        $resController = new ResController();
        $this->createMainResourceAndVersion();
        $this->setResourceAsAnnotated();

        $request = $this->createRequest('GET');
        $aArgs = [
            'mode' => 'base64'
        ];

        $fileContent = file_get_contents('test/Functional/samples/test.pdf');
        $encodedFile = base64_encode($fileContent);

        $fullRequest = $request->withQueryParams($aArgs);
        $response = $resController->getOriginalFileContent(
            $fullRequest,
            new Response(),
            ['resId' => $this->mainResourceId]
        );
        $responseBody = json_decode((string)$response->getBody(), true);
        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame($encodedFile, $responseBody['encodedDocument']);
        $this->assertSame('pdf', $responseBody['extension']);
        $this->assertSame('application/pdf', $responseBody['mimeType']);
        $this->assertSame('Breaking News _ Superman is alive - PHP unit.pdf', $responseBody['filename']);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCanRetrieveOriginalContentOfLastNotAnnotatedVersion(): void
    {
        $this->connectAsUser('bblier');
        $this->connectedUser = $GLOBALS['id'];

        $resController = new ResController();
        $this->createMainResourceAndVersion();
        $this->setResourceAsAnnotated();

        $request = $this->createRequest('GET');
        $aArgs = [
            'mode'               => 'base64',
            'unannotatedVersion' => true
        ];

        $fileContent = file_get_contents('test/Functional/samples/test.txt');
        $encodedFile = base64_encode($fileContent);

        $fullRequest = $request->withQueryParams($aArgs);
        $response = $resController->getOriginalFileContent(
            $fullRequest,
            new Response(),
            ['resId' => $this->mainResourceId]
        );
        $responseBody = json_decode((string)$response->getBody(), true);
        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame($encodedFile, $responseBody['encodedDocument']);
        $this->assertSame('txt', $responseBody['extension']);
        $this->assertSame('text/plain', $responseBody['mimeType']);
        $this->assertSame('Breaking News _ Superman is alive - PHP unit.txt', $responseBody['filename']);
    }

    /**
     * @return void
     * @throws Exception
     */
    private function createMainResourceAndVersion(): void
    {
        $resController = new ResController();

        $fullRequest = $this->createRequestWithBody('POST', $this->body);
        $response = $resController->create($fullRequest, new Response());
        $responseBody = json_decode((string)$response->getBody());
        $this->mainResourceId = $responseBody->resId;

        $fileContent = file_get_contents('test/Functional/samples/test.pdf');
        $encodedFile = base64_encode($fileContent);

        $bodyVersion = [
            "encodedFile" => $encodedFile,
            "format"      => "pdf",
            "resId"       => $this->mainResourceId
        ];

        $queryParams = [
            'onlyDocument' => true
        ];

        $fullRequest = $this->createRequestWithBody('PUT', $bodyVersion);
        $fullRequest = $fullRequest->withQueryParams($queryParams);
        $resController->update($fullRequest, new Response(), ['resId' => $this->mainResourceId]);
    }

    /**
     * @throws Exception
     */
    private function setResourceAsAnnotated(): void
    {
        ResModel::update([
            'set'   => ['is_annotated' => 'true'],
            'where' => ['res_id = ?'],
            'data'  => [$this->mainResourceId]
        ]);
    }
}
