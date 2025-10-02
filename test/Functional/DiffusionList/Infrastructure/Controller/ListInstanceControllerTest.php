<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief ListInstance Controller Test
 * @author dev@maarch.org
 */

namespace DiffusionList\Infrastructure\Controller;

use Attachment\controllers\AttachmentController;
use Attachment\models\AttachmentModel;
use Convert\models\AdrModel;
use Entity\controllers\ListInstanceController;
use Entity\models\ListInstanceModel;
use Exception;
use MaarchCourrier\Tests\CourrierTestCase;
use Resource\controllers\ResController;
use Resource\models\ResModel;
use SrcCore\http\Response;
use SrcCore\models\DatabaseModel;
use User\models\UserModel;

class ListInstanceControllerTest extends CourrierTestCase
{
    private int $connectedUser;
    private array $body = [];
    private ?int $mainResourceId = null;
    private ?int $attachmentId = null;
    private static int $idSeqResourceBeforeTest = 0;
    private static int $idSeqAttachmentBeforeTest = 0;
    private static int $idSeqListinstanceBeforeTest = 0;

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

        if (self::$idSeqAttachmentBeforeTest !== 0) {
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
        $this->connectAsUser('mmanfred');
        $this->connectedUser = $GLOBALS['id'];

        $this->createResourceForCurrentUser();

        $this->body = [];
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

        if (!empty($this->attachmentId)) {
            DatabaseModel::delete([
                'table' => 'res_attachments',
                'where' => ['res_id = ?'],
                'data'  => [$this->attachmentId]
            ]);
            AdrModel::deleteAttachmentAdr(['where' => ['res_id = ?'], 'data' => [$this->attachmentId]]);
        }
    }

    /**
     * Test creating a Visa Circuit with positions on the main resource.
     *
     * @return void
     * @throws Exception
     */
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
                            'item_id'             => 10,
                            'item_mode'           => 'sign',
                            'item_type'           => 'user',
                            'requested_signature' => true,
                            'sequence'            => 1,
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

        $fullRequest = $this->createRequestWithBody('POST', $this->body);
        $response = $listinstanceController->updateCircuits($fullRequest, new Response(), ['type' => 'visaCircuit']);
        $this->assertSame(204, $response->getStatusCode());

        $positionsSignature = $this->getPositionsSignatureForMainResource();
        $this->assertCount(2, $positionsSignature);
        $this->assertSame(0, $positionsSignature[0]['sequence']);
        $this->assertSame(13.5, $positionsSignature[0]['positionX']);
        $this->assertSame(65.77086280056577, $positionsSignature[0]['positionY']);
        $this->assertSame(17, $positionsSignature[0]['userId']);
        $this->assertSame(1, $positionsSignature[1]['sequence']);
        $this->assertSame(55.1, $positionsSignature[1]['positionX']);
        $this->assertSame(75.60113154172561, $positionsSignature[1]['positionY']);
        $this->assertSame(10, $positionsSignature[1]['userId']);

        $visaCircuit = $this->getVisaCircuit();
        $this->assertCount(2, $visaCircuit);
        $this->assertSame(0, $visaCircuit[0]['sequence']);
        $this->assertSame(17, $visaCircuit[0]['item_id']);
        $this->assertSame(1, $visaCircuit[1]['sequence']);
        $this->assertSame(10, $visaCircuit[1]['item_id']);
    }

    /**
     * Test creating a Visa Circuit with positions on attachment only.
     *
     * @return void
     * @throws Exception
     */
    public function testCreateVisaCircuitWithPositionsOnAttachmentOnly(): void
    {
        $listinstanceController = new ListInstanceController();
        $this->createAttachment();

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
                                    'mainDocument' => false,
                                    'page'         => 1,
                                    'positionX'    => 13.5,
                                    'positionY'    => 65.77086280056577,
                                    'resId'        => $this->attachmentId,
                                    'sequence'     => 0
                                ]
                            ]
                        ],
                        [
                            'difflist_type'       => 'VISA_CIRCUIT',
                            'item_id'             => 10,
                            'item_mode'           => 'sign',
                            'item_type'           => 'user',
                            'requested_signature' => true,
                            'sequence'            => 1,
                            'signaturePositions'  => [
                                [
                                    'mainDocument' => false,
                                    'page'         => 1,
                                    'positionX'    => 55.1,
                                    'positionY'    => 75.60113154172561,
                                    'resId'        => $this->attachmentId,
                                    'sequence'     => 1
                                ]
                            ]
                        ]
                    ]
                ]
            ]
        ];

        $fullRequest = $this->createRequestWithBody('POST', $this->body);
        $response = $listinstanceController->updateCircuits($fullRequest, new Response(), ['type' => 'visaCircuit']);
        $this->assertSame(204, $response->getStatusCode());

        $positionsSignatureMainResource = $this->getPositionsSignatureForMainResource();
        $this->assertCount(0, $positionsSignatureMainResource);

        $positionsSignatureAttachment = $this->getPositionsSignatureForAttachment();
        $this->assertCount(2, $positionsSignatureAttachment);
        $this->assertSame(0, $positionsSignatureAttachment[0]['sequence']);
        $this->assertSame(13.5, $positionsSignatureAttachment[0]['positionX']);
        $this->assertSame(65.77086280056577, $positionsSignatureAttachment[0]['positionY']);
        $this->assertSame(17, $positionsSignatureAttachment[0]['userId']);
        $this->assertSame(1, $positionsSignatureAttachment[1]['sequence']);
        $this->assertSame(55.1, $positionsSignatureAttachment[1]['positionX']);
        $this->assertSame(75.60113154172561, $positionsSignatureAttachment[1]['positionY']);
        $this->assertSame(10, $positionsSignatureAttachment[1]['userId']);

        $visaCircuit = $this->getVisaCircuit();
        $this->assertCount(2, $visaCircuit);
        $this->assertSame(0, $visaCircuit[0]['sequence']);
        $this->assertSame(17, $visaCircuit[0]['item_id']);
        $this->assertSame(1, $visaCircuit[1]['sequence']);
        $this->assertSame(10, $visaCircuit[1]['item_id']);
    }

    /**
     * Test synchronization of signature positions for a resource on Visa Circuit change order.
     *
     * @return void
     * @throws Exception
     */
    public function testSynchroSignaturePositionsForResourceOnVisaCircuitChangeOrder(): void
    {
        $listinstanceController = new ListInstanceController();

        //Initial circuit creation
        $this->initializeVisaCircuit();

        $this->body = [
            'resources' => [
                [
                    'resId'         => $this->mainResourceId,
                    'listInstances' => [
                        [
                            'difflist_type'       => 'VISA_CIRCUIT',
                            'item_id'             => 10,
                            'item_mode'           => 'sign',
                            'item_type'           => 'user',
                            'requested_signature' => true,
                            'sequence'            => 0
                        ],
                        [
                            'difflist_type'       => 'VISA_CIRCUIT',
                            'item_id'             => 17,
                            'item_mode'           => 'sign',
                            'item_type'           => 'user',
                            'requested_signature' => true,
                            'sequence'            => 1
                        ]
                    ]
                ]
            ]
        ];

        $fullRequest = $this->createRequestWithBody('POST', $this->body);
        $response = $listinstanceController->updateCircuits($fullRequest, new Response(), ['type' => 'visaCircuit']);
        $this->assertSame(204, $response->getStatusCode());

        $positionsSignature = $this->getPositionsSignatureForMainResource();
        $this->assertCount(2, $positionsSignature);
        $this->assertSame(0, $positionsSignature[0]['sequence']);
        $this->assertSame(55.1, $positionsSignature[0]['positionX']);
        $this->assertSame(75.60113154172561, $positionsSignature[0]['positionY']);
        $this->assertSame(10, $positionsSignature[0]['userId']);

        $this->assertSame(1, $positionsSignature[1]['sequence']);
        $this->assertSame(13.5, $positionsSignature[1]['positionX']);
        $this->assertSame(65.77086280056577, $positionsSignature[1]['positionY']);
        $this->assertSame(17, $positionsSignature[1]['userId']);

        $visaCircuit = $this->getVisaCircuit();
        $this->assertCount(2, $visaCircuit);
        $this->assertSame(0, $visaCircuit[0]['sequence']);
        $this->assertSame(10, $visaCircuit[0]['item_id']);
        $this->assertSame(1, $visaCircuit[1]['sequence']);
        $this->assertSame(17, $visaCircuit[1]['item_id']);
    }

    /**
     * Test synchronization of signature positions for a specific resource on Visa Circuit user addition.
     *
     * @return void
     * @throws Exception
     */
    public function testSynchroSignaturePositionsForResourceOnVisaCircuitUserAddition(): void
    {
        $listinstanceController = new ListInstanceController();

        //Initial circuit creation
        $this->initializeVisaCircuit();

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
                            'sequence'            => 0
                        ],
                        [
                            'difflist_type'       => 'VISA_CIRCUIT',
                            'item_id'             => 18,
                            'item_mode'           => 'sign',
                            'item_type'           => 'user',
                            'requested_signature' => true,
                            'sequence'            => 1
                        ],
                        [
                            'difflist_type'       => 'VISA_CIRCUIT',
                            'item_id'             => 10,
                            'item_mode'           => 'sign',
                            'item_type'           => 'user',
                            'requested_signature' => true,
                            'sequence'            => 2
                        ]
                    ]
                ]
            ]
        ];

        $fullRequest = $this->createRequestWithBody('POST', $this->body);
        $response = $listinstanceController->updateCircuits($fullRequest, new Response(), ['type' => 'visaCircuit']);

        $this->assertSame(204, $response->getStatusCode());

        $positionsSignature = $this->getPositionsSignatureForMainResource();
        $this->assertCount(2, $positionsSignature);
        $this->assertSame(0, $positionsSignature[0]['sequence']);
        $this->assertSame(13.5, $positionsSignature[0]['positionX']);
        $this->assertSame(65.77086280056577, $positionsSignature[0]['positionY']);
        $this->assertSame(17, $positionsSignature[0]['userId']);
        $this->assertSame(2, $positionsSignature[1]['sequence']);
        $this->assertSame(55.1, $positionsSignature[1]['positionX']);
        $this->assertSame(75.60113154172561, $positionsSignature[1]['positionY']);
        $this->assertSame(10, $positionsSignature[1]['userId']);

        $visaCircuit = $this->getVisaCircuit();
        $this->assertCount(3, $visaCircuit);
        $this->assertSame(0, $visaCircuit[0]['sequence']);
        $this->assertSame(17, $visaCircuit[0]['item_id']);
        $this->assertSame(1, $visaCircuit[1]['sequence']);
        $this->assertSame(18, $visaCircuit[1]['item_id']);
        $this->assertSame(2, $visaCircuit[2]['sequence']);
        $this->assertSame(10, $visaCircuit[2]['item_id']);
    }

    /**
     * This method tests the synchronization of signature positions for a resource on user deletion from Visa circuit
     *
     * @return void
     * @throws Exception
     */
    public function testSynchroSignaturePositionsForResourceOnVisaCircuitUserDeletion(): void
    {
        $listinstanceController = new ListInstanceController();

        //Initial circuit creation
        $this->initializeVisaCircuit();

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
                            'sequence'            => 0
                        ]
                    ]
                ]
            ]
        ];

        $fullRequest = $this->createRequestWithBody('POST', $this->body);
        $response = $listinstanceController->updateCircuits($fullRequest, new Response(), ['type' => 'visaCircuit']);
        $this->assertSame(204, $response->getStatusCode());

        $positionsSignature = $this->getPositionsSignatureForMainResource();
        $this->assertCount(1, $positionsSignature);
        $this->assertSame(0, $positionsSignature[0]['sequence']);
        $this->assertSame(13.5, $positionsSignature[0]['positionX']);
        $this->assertSame(65.77086280056577, $positionsSignature[0]['positionY']);
        $this->assertSame(17, $positionsSignature[0]['userId']);

        $visaCircuit = $this->getVisaCircuit();
        $this->assertCount(1, $visaCircuit);
        $this->assertSame(0, $visaCircuit[0]['sequence']);
        $this->assertSame(17, $visaCircuit[0]['item_id']);
    }

    /**
     * Test synchronization of signature positions for attachment on Visa Circuit change order.
     *
     * @return void
     * @throws Exception
     */
    public function testSynchroSignaturePositionsForAttachmentOnVisaCircuitChangeOrder(): void
    {
        $listinstanceController = new ListInstanceController();

        $this->createAttachment();
        //Initial circuit creation
        $this->initializeVisaCircuit(true);

        $this->body = [
            'resources' => [
                [
                    'resId'         => $this->mainResourceId,
                    'listInstances' => [
                        [
                            'difflist_type'       => 'VISA_CIRCUIT',
                            'item_id'             => 10,
                            'item_mode'           => 'sign',
                            'item_type'           => 'user',
                            'requested_signature' => true,
                            'sequence'            => 0
                        ],
                        [
                            'difflist_type'       => 'VISA_CIRCUIT',
                            'item_id'             => 17,
                            'item_mode'           => 'sign',
                            'item_type'           => 'user',
                            'requested_signature' => true,
                            'sequence'            => 1
                        ]
                    ]
                ]
            ]
        ];

        $fullRequest = $this->createRequestWithBody('POST', $this->body);
        $response = $listinstanceController->updateCircuits($fullRequest, new Response(), ['type' => 'visaCircuit']);
        $this->assertSame(204, $response->getStatusCode());

        $positionsSignatureMainResource = $this->getPositionsSignatureForMainResource();
        $this->assertCount(0, $positionsSignatureMainResource);

        $positionsSignatureAttachment = $this->getPositionsSignatureForAttachment();
        $this->assertCount(2, $positionsSignatureAttachment);
        $this->assertSame(0, $positionsSignatureAttachment[0]['sequence']);
        $this->assertSame(55.1, $positionsSignatureAttachment[0]['positionX']);
        $this->assertSame(75.60113154172561, $positionsSignatureAttachment[0]['positionY']);
        $this->assertSame(10, $positionsSignatureAttachment[0]['userId']);

        $this->assertSame(1, $positionsSignatureAttachment[1]['sequence']);
        $this->assertSame(13.5, $positionsSignatureAttachment[1]['positionX']);
        $this->assertSame(65.77086280056577, $positionsSignatureAttachment[1]['positionY']);
        $this->assertSame(17, $positionsSignatureAttachment[1]['userId']);

        $visaCircuit = $this->getVisaCircuit();
        $this->assertCount(2, $visaCircuit);
        $this->assertSame(0, $visaCircuit[0]['sequence']);
        $this->assertSame(10, $visaCircuit[0]['item_id']);
        $this->assertSame(1, $visaCircuit[1]['sequence']);
        $this->assertSame(17, $visaCircuit[1]['item_id']);
    }

    /**
     * Test synchronization of signature positions for attachment on Visa Circuit User Addition.
     *
     * @return void
     * @throws Exception
     */
    public function testSynchroSignaturePositionsForAttachmentOnVisaCircuitUserAddition(): void
    {
        $listinstanceController = new ListInstanceController();

        $this->createAttachment();
        //Initial circuit creation
        $this->initializeVisaCircuit(true);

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
                            'sequence'            => 0
                        ],
                        [
                            'difflist_type'       => 'VISA_CIRCUIT',
                            'item_id'             => 18,
                            'item_mode'           => 'sign',
                            'item_type'           => 'user',
                            'requested_signature' => true,
                            'sequence'            => 1
                        ],
                        [
                            'difflist_type'       => 'VISA_CIRCUIT',
                            'item_id'             => 10,
                            'item_mode'           => 'sign',
                            'item_type'           => 'user',
                            'requested_signature' => true,
                            'sequence'            => 2
                        ]
                    ]
                ]
            ]
        ];

        $fullRequest = $this->createRequestWithBody('POST', $this->body);
        $response = $listinstanceController->updateCircuits($fullRequest, new Response(), ['type' => 'visaCircuit']);

        $this->assertSame(204, $response->getStatusCode());

        $positionsSignatureMainResource = $this->getPositionsSignatureForMainResource();
        $this->assertCount(0, $positionsSignatureMainResource);

        $positionsSignatureAttachment = $this->getPositionsSignatureForAttachment();
        $this->assertCount(2, $positionsSignatureAttachment);
        $this->assertSame(0, $positionsSignatureAttachment[0]['sequence']);
        $this->assertSame(13.5, $positionsSignatureAttachment[0]['positionX']);
        $this->assertSame(65.77086280056577, $positionsSignatureAttachment[0]['positionY']);
        $this->assertSame(17, $positionsSignatureAttachment[0]['userId']);
        $this->assertSame(2, $positionsSignatureAttachment[1]['sequence']);
        $this->assertSame(55.1, $positionsSignatureAttachment[1]['positionX']);
        $this->assertSame(75.60113154172561, $positionsSignatureAttachment[1]['positionY']);
        $this->assertSame(10, $positionsSignatureAttachment[1]['userId']);

        $visaCircuit = $this->getVisaCircuit();
        $this->assertCount(3, $visaCircuit);
        $this->assertSame(0, $visaCircuit[0]['sequence']);
        $this->assertSame(17, $visaCircuit[0]['item_id']);
        $this->assertSame(1, $visaCircuit[1]['sequence']);
        $this->assertSame(18, $visaCircuit[1]['item_id']);
        $this->assertSame(2, $visaCircuit[2]['sequence']);
        $this->assertSame(10, $visaCircuit[2]['item_id']);
    }


    /**
     * @return void
     * @throws Exception
     */
    public function testSynchroSignaturePositionsForAttachmentOnVisaCircuitUserDeletion(): void
    {
        $listinstanceController = new ListInstanceController();

        $this->createAttachment();
        //Initial circuit creation
        $this->initializeVisaCircuit(true);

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
                            'sequence'            => 0
                        ]
                    ]
                ]
            ]
        ];

        $fullRequest = $this->createRequestWithBody('POST', $this->body);
        $response = $listinstanceController->updateCircuits($fullRequest, new Response(), ['type' => 'visaCircuit']);

        $this->assertSame(204, $response->getStatusCode());

        $positionsSignatureMainResource = $this->getPositionsSignatureForMainResource();
        $this->assertCount(0, $positionsSignatureMainResource);

        $positionsSignatureAttachment = $this->getPositionsSignatureForAttachment();
        $this->assertCount(1, $positionsSignatureAttachment);
        $this->assertSame(0, $positionsSignatureAttachment[0]['sequence']);
        $this->assertSame(13.5, $positionsSignatureAttachment[0]['positionX']);
        $this->assertSame(65.77086280056577, $positionsSignatureAttachment[0]['positionY']);
        $this->assertSame(17, $positionsSignatureAttachment[0]['userId']);

        $visaCircuit = $this->getVisaCircuit();
        $this->assertCount(1, $visaCircuit);
        $this->assertSame(0, $visaCircuit[0]['sequence']);
        $this->assertSame(17, $visaCircuit[0]['item_id']);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testGetVisaCircuitWithUserDelegationAndUserAbs(): void
    {
        $listinstanceController = new ListInstanceController();

        $this->initializeVisaCircuit();

        $originalStatutUser = $this->getUserStatus(17);
        $this->setUserStatus(17, 'ABS');
        $this->processVisaStep(0, 10);

        $request = $this->createRequest('GET');
        $response = $listinstanceController->getVisaCircuitByResId(
            $request,
            new Response(),
            ['resId' => $this->mainResourceId]
        );
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(200, $response->getStatusCode());
        $this->assertCount(2, $responseBody['circuit']);
        $this->assertSame(10, $responseBody['circuit'][0]['delegate']);
        $this->assertSame(0, $responseBody['circuit'][0]['sequence']);
        $this->assertNotEmpty($responseBody['circuit'][0]['process_date']);
        $this->assertSame(17, $responseBody['circuit'][0]['item_id']);
        $this->assertTrue($responseBody['circuit'][0]['requested_signature']);
        $this->assertSame('OK', $responseBody['circuit'][0]['status']);

        $this->assertNull($responseBody['circuit'][1]['delegate']);
        $this->assertSame(1, $responseBody['circuit'][1]['sequence']);
        $this->assertEmpty($responseBody['circuit'][1]['process_date']);
        $this->assertSame(10, $responseBody['circuit'][1]['item_id']);
        $this->assertTrue($responseBody['circuit'][1]['requested_signature']);
        $this->assertSame('OK', $responseBody['circuit'][1]['status']);

        $this->setUserStatus(17, $originalStatutUser);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testGetVisaCircuitWithoutUserDelegationAndUserAbs(): void
    {
        $listinstanceController = new ListInstanceController();

        $this->initializeVisaCircuit();
        $originalStatutUser = $this->getUserStatus(17);
        $this->setUserStatus(17, 'ABS');

        $this->processVisaStep(0);

        $request = $this->createRequest('GET');
        $response = $listinstanceController->getVisaCircuitByResId(
            $request,
            new Response(),
            ['resId' => $this->mainResourceId]
        );

        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(200, $response->getStatusCode());
        $this->assertCount(2, $responseBody['circuit']);

        $this->assertNull($responseBody['circuit'][0]['delegate']);
        $this->assertSame(0, $responseBody['circuit'][0]['sequence']);
        $this->assertNotEmpty($responseBody['circuit'][0]['process_date']);
        $this->assertSame(17, $responseBody['circuit'][0]['item_id']);
        $this->assertTrue($responseBody['circuit'][0]['requested_signature']);
        $this->assertSame('ABS', $responseBody['circuit'][0]['status']);

        $this->assertNull($responseBody['circuit'][1]['delegate']);
        $this->assertSame(1, $responseBody['circuit'][1]['sequence']);
        $this->assertEmpty($responseBody['circuit'][1]['process_date']);
        $this->assertSame(10, $responseBody['circuit'][1]['item_id']);
        $this->assertTrue($responseBody['circuit'][1]['requested_signature']);
        $this->assertSame('OK', $responseBody['circuit'][1]['status']);

        $this->setUserStatus(17, $originalStatutUser);
    }

    /**
     * Creates a new resource for the current user
     *
     * @return void
     * @throws Exception
     */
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

    /**
     * Creates an attachment using file content from 'test/Functional/samples/test.txt'
     *
     * @return void
     * @throws Exception
     */
    private function createAttachment(): void
    {
        $fileContent = file_get_contents('test/Functional/samples/test.txt');
        $encodedFile = base64_encode($fileContent);

        $bodyAttachment = [
            "resIdMaster"     => $this->mainResourceId,
            "type"            => "response_project",
            "title"           => "Reponse PASCONTENT",
            "recipientId"     => 6,
            "recipientType"   => "contact",
            "validationDate"  => null,
            "encodedFile"     => $encodedFile,
            "format"          => "txt",
            "inSignatureBook" => true,
            "status"          => "A_TRA"
        ];

        $attachmentController = new AttachmentController();
        $fullRequest = $this->createRequestWithBody('POST', $bodyAttachment);

        $response = $attachmentController->create($fullRequest, new Response());
        $responseBody = json_decode((string)$response->getBody());

        $this->attachmentId = $responseBody->id;
    }

    /**
     * Retrieves the signature positions for the main resource from the database.
     *
     * @return array The signature positions as an associative array.
     * @throws Exception
     */
    private function getPositionsSignatureForMainResource(): array
    {
        return json_decode(
            ResModel::getById(['resId' => $this->mainResourceId, 'select' => ['signature_positions']]
            )['signature_positions'],
            true
        );
    }

    /**
     * Retrieves the signature positions for the attachment from the database.
     *
     * @return array The signature positions as an associative array.
     * @throws Exception
     */
    private function getPositionsSignatureForAttachment(): array
    {
        return json_decode(
            AttachmentModel::getById(['id' => $this->attachmentId, 'select' => ['signature_positions']]
            )['signature_positions'],
            true
        );
    }

    /**
     * Retrieves the visa circuit for the main resource from the database.
     *
     * @return array The visa circuit as an associative array.
     * @throws Exception
     */
    private function getVisaCircuit(): array
    {
        return ListInstanceModel::getVisaCircuitByResId(['id' => $this->mainResourceId]);
    }

    /**
     * Initializes the visa circuit with the specified positions.
     *
     * @param bool $positionsForAttachment Whether to initialize positions for attachment or not.
     * @throws Exception
     */
    private function initializeVisaCircuit(bool $positionsForAttachment = false): void
    {
        $listinstanceController = new ListInstanceController();

        $body = [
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
                                    'mainDocument' => !$positionsForAttachment,
                                    'page'         => 1,
                                    'positionX'    => 13.5,
                                    'positionY'    => 65.77086280056577,
                                    'resId'        => ($positionsForAttachment) ? $this->attachmentId : $this->mainResourceId,
                                    'sequence'     => 0
                                ]
                            ]
                        ],
                        [
                            'difflist_type'       => 'VISA_CIRCUIT',
                            'item_id'             => 10,
                            'item_mode'           => 'sign',
                            'item_type'           => 'user',
                            'requested_signature' => true,
                            'sequence'            => 1,
                            'signaturePositions'  => [
                                [
                                    'mainDocument' => !$positionsForAttachment,
                                    'page'         => 1,
                                    'positionX'    => 55.1,
                                    'positionY'    => 75.60113154172561,
                                    'resId'        => ($positionsForAttachment) ? $this->attachmentId : $this->mainResourceId,
                                    'sequence'     => 1
                                ]
                            ]
                        ]
                    ]
                ]
            ]
        ];

        $fullRequest = $this->createRequestWithBody('POST', $body);
        $listinstanceController->updateCircuits($fullRequest, new Response(), ['type' => 'visaCircuit']);
    }

    /**
     * Retrieves the status of a specific user from the database.
     *
     * @param int $userId The ID of the user whose status is to be retrieved.
     * @return string The status of the user.
     * @throws Exception
     */
    private function getUserStatus(int $userId): string
    {
        $user = UserModel::getById(['id' => $userId, 'select' => ['status']]);

        return $user['status'];
    }

    /**
     * Updates the status of a user in the database.
     *
     * @param int $userId The ID of the user whose status needs to be updated.
     * @param string $status The new status to set for the user.
     * @throws Exception
     */
    private function setUserStatus(int $userId, string $status): void
    {
        UserModel::updateStatus(['id' => $userId, 'status' => $status]);
    }

    /**
     * @param int $numSequence
     * @param $delegatedUserId
     * @return void
     * @throws Exception
     */
    private function processVisaStep(int $numSequence, $delegatedUserId = null): void
    {
        $currentVisaCircuit = $this->getVisaCircuit();
        foreach ($currentVisaCircuit as $stepVisa) {
            if ($stepVisa['sequence'] === $numSequence) {
                $set = ['process_date' => 'CURRENT_TIMESTAMP'];
                if (!empty($delegatedUserId)) {
                    $set['delegate'] = $delegatedUserId;
                }

                ListInstanceModel::update([
                    'set'   => $set,
                    'where' => ['listinstance_id = ?'],
                    'data'  => [$stepVisa['listinstance_id']]
                ]);

                break;
            }
        }
    }
}
