<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Acknowledgement Receipt Controller Test
 * @author dev@maarch.org
 */

namespace Functional\AcknowledgementReceipt\Infrastructure\Controller;

use AcknowledgementReceipt\controllers\AcknowledgementReceiptController;
use AcknowledgementReceipt\models\AcknowledgementReceiptModel;
use Contact\controllers\ContactController;
use Convert\models\AdrModel;
use Exception;
use Group\models\PrivilegeModel;
use MaarchCourrier\Tests\CourrierTestCase;
use Resource\controllers\ResController;
use SrcCore\http\Response;
use SrcCore\models\DatabaseModel;

class AcknowledgementReceiptControllerTest extends CourrierTestCase
{
    private static int $idSeqContactBeforeTest = 0;
    private static int $idSeqResourceBeforeTest = 0;
    private static int $idSeqListinstanceBeforeTest = 0;
    private static int $idSeqAckBeforeTest = 0;
    private string $currentUser;
    private string $currentUserGroup;
    private bool $hasCreateContactsPrivilege;
    private bool $hasUpdateConfidentialityPrivilege;
    private bool $hasViewConfidentialityPrivilege;
    private ?int $contactId = null;
    private ?int $mainResourceId = null;
    private ?int $ackId = null;

    /**
     * @return void
     * @throws Exception
     */
    public static function setUpBeforeClass(): void
    {
        self::$idSeqContactBeforeTest = DatabaseModel::getNextSequenceValue(['sequenceId' => 'contacts_id_seq']) - 1;
        self::$idSeqResourceBeforeTest = DatabaseModel::getNextSequenceValue(['sequenceId' => 'res_id_mlb_seq']) - 1;
        self::$idSeqListinstanceBeforeTest = DatabaseModel::getNextSequenceValue(['sequenceId' => 'listinstance_id_seq']
            ) - 1;
        self::$idSeqAckBeforeTest = DatabaseModel::getNextSequenceValue([
                'sequenceId' => 'acknowledgement_receipts_id_seq'
            ]) - 1;
    }

    /**
     * @return void
     * @throws Exception
     */
    public static function tearDownAfterClass(): void
    {
        if (self::$idSeqContactBeforeTest !== 0) {
            DatabaseModel::updateSequence(['id' => 'contacts_id_seq', 'value' => self::$idSeqContactBeforeTest]);
        } else {
            DatabaseModel::updateSequence(['id' => 'contacts_id_seq', 'value' => 1, 'isCalled' => false]);
        }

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

        if (self::$idSeqAckBeforeTest !== 0) {
            DatabaseModel::updateSequence([
                'id' => 'acknowledgement_receipts_id_seq', 'value' => self::$idSeqAckBeforeTest
            ]);
        } else {
            DatabaseModel::updateSequence([
                'id' => 'acknowledgement_receipts_id_seq', 'value' => 1, 'isCalled' => false
            ]);
        }
    }

    /**
     * @return void
     * @throws Exception
     */
    protected function setUp(): void
    {
        //ccharles has only 1 group
        $this->connectAsUser('ccharles');
        $this->currentUser = $GLOBALS['id'];
        $this->currentUserGroup = 'AGENT';

        $this->hasCreateContactsPrivilege = $this->getCurrentPrivilegeValue('create_contacts');
        $this->hasUpdateContactsPrivilege = $this->getCurrentPrivilegeValue('update_contacts');
        $this->hasUpdateConfidentialityPrivilege = $this->getCurrentPrivilegeValue(
            'update_confidential_contact_information'
        );
        $this->hasViewConfidentialityPrivilege = $this->getCurrentPrivilegeValue(
            'view_confidential_contact_information'
        );
    }

    /**
     * @return void
     * @throws Exception
     */
    protected function tearDown(): void
    {
        if (!empty($this->contactId)) {
            DatabaseModel::delete([
                'table' => 'contacts',
                'where' => ['id = ?'],
                'data'  => [$this->contactId]
            ]);
        }

        $this->removeUsergroupPrivilege('create_contacts');
        $this->removeUsergroupPrivilege('update_confidential_contact_information');
        $this->removeUsergroupPrivilege('view_confidential_contact_information');

        if ($this->hasCreateContactsPrivilege) {
            $this->addUsergroupPrivilege('create_contacts');
        }
        if ($this->hasUpdateConfidentialityPrivilege) {
            $this->addUsergroupPrivilege('update_confidential_contact_information');
        }
        if ($this->hasUpdateConfidentialityPrivilege) {
            $this->addUsergroupPrivilege('view_confidential_contact_information');
        }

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

        if (!empty($this->ackId)) {
            AcknowledgementReceiptModel::delete([
                'where' => ['id = ?'],
                'data'  => [$this->ackId]
            ]);
        }
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCannotGetPersonalInfosOfConfidentialContactWithoutPrivilegeOnGetAcknowledgementByResId(): void
    {
        $this->createNewContact(true);
        $this->createMainResource();
        $this->createAcknowledgementReceipt();

        $this->removeUsergroupPrivilege('update_confidential_contact_information');
        if ($this->hasViewConfidentialityPrivilege) {
            $this->removeUsergroupPrivilege('view_confidential_contact_information');
        }

        $request = $this->createRequestWithBody('GET');
        $ackController = new AcknowledgementReceiptController();

        $response = $ackController->getByResId($request, new Response(), ['resId' => $this->mainResourceId]);
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertIsArray($responseBody);

        $this->assertSame($this->ackId, $responseBody[0]['id']);
        $this->assertSame($this->mainResourceId, $responseBody[0]['resId']);
        $this->assertIsArray($responseBody[0]['contact']);
        $this->assertSame("Prénom", $responseBody[0]['contact']['firstname']);
        $this->assertSame("NOMCONTACT", $responseBody[0]['contact']['lastname']);
        $this->assertSame("Prénom NOMCONTACT", $responseBody[0]['contact']['labelToDisplay']);
        $this->assertIsArray($responseBody[0]['contact']['email']);
        $this->assertArrayNotHasKey('value', $responseBody[0]['contact']['email']);
        $this->assertTrue($responseBody[0]['contact']['email']['confidential']);

        $this->assertIsArray($responseBody[0]['cc']);
        $this->assertSame('email', $responseBody[0]['cc'][0]['type']);
        $this->assertSame('test@maarch.fr', $responseBody[0]['cc'][0]['email']);
        $this->assertSame('contact', $responseBody[0]['cc'][1]['type']);
        $this->assertSame('Prénom NOMCONTACT', $responseBody[0]['cc'][1]['labelToDisplay']);
        $this->assertIsArray($responseBody[0]['cc'][1]['email']);
        $this->assertArrayNotHasKey('value', $responseBody[0]['cc'][1]['email']);
        $this->assertTrue($responseBody[0]['cc'][1]['email']['confidential']);

        $this->assertIsArray($responseBody[0]['cci']);
        $this->assertSame('email', $responseBody[0]['cci'][0]['type']);
        $this->assertSame('test@maarch.fr', $responseBody[0]['cci'][0]['email']);
        $this->assertSame('contact', $responseBody[0]['cci'][1]['type']);
        $this->assertSame('Prénom NOMCONTACT', $responseBody[0]['cci'][1]['labelToDisplay']);
        $this->assertIsArray($responseBody[0]['cci'][1]['email']);
        $this->assertArrayNotHasKey('value', $responseBody[0]['cci'][1]['email']);
        $this->assertTrue($responseBody[0]['cci'][1]['email']['confidential']);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCanGetPersonalInfosNonConfidentialContactWithoutPrivilegeOnGetAcknowledgementByResId(): void
    {
        $this->createNewContact();
        $this->createMainResource();
        $this->createAcknowledgementReceipt();

        $this->removeUsergroupPrivilege('update_confidential_contact_information');
        if ($this->hasViewConfidentialityPrivilege) {
            $this->removeUsergroupPrivilege('view_confidential_contact_information');
        }

        $request = $this->createRequestWithBody('GET');
        $ackController = new AcknowledgementReceiptController();

        $response = $ackController->getByResId($request, new Response(), ['resId' => $this->mainResourceId]);
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertIsArray($responseBody);

        $this->assertSame($this->ackId, $responseBody[0]['id']);
        $this->assertSame($this->mainResourceId, $responseBody[0]['resId']);
        $this->assertIsArray($responseBody[0]['contact']);
        $this->assertSame("Prénom", $responseBody[0]['contact']['firstname']);
        $this->assertSame("NOMCONTACT", $responseBody[0]['contact']['lastname']);
        $this->assertSame("Prénom NOMCONTACT", $responseBody[0]['contact']['labelToDisplay']);
        $this->assertIsArray($responseBody[0]['contact']['email']);
        $this->assertSame('email@test.fr', $responseBody[0]['contact']['email']['value']);
        $this->assertFalse($responseBody[0]['contact']['email']['confidential']);

        $this->assertIsArray($responseBody[0]['cc']);
        $this->assertSame('email', $responseBody[0]['cc'][0]['type']);
        $this->assertSame('test@maarch.fr', $responseBody[0]['cc'][0]['email']);
        $this->assertSame('contact', $responseBody[0]['cc'][1]['type']);
        $this->assertSame('Prénom NOMCONTACT', $responseBody[0]['cc'][1]['labelToDisplay']);
        $this->assertIsArray($responseBody[0]['cc'][1]['email']);
        $this->assertSame('email@test.fr', $responseBody[0]['cc'][1]['email']['value']);
        $this->assertFalse($responseBody[0]['cc'][1]['email']['confidential']);

        $this->assertIsArray($responseBody[0]['cci']);
        $this->assertSame('email', $responseBody[0]['cci'][0]['type']);
        $this->assertSame('test@maarch.fr', $responseBody[0]['cci'][0]['email']);
        $this->assertSame('contact', $responseBody[0]['cci'][1]['type']);
        $this->assertSame('Prénom NOMCONTACT', $responseBody[0]['cci'][1]['labelToDisplay']);
        $this->assertIsArray($responseBody[0]['cci'][1]['email']);
        $this->assertSame('email@test.fr', $responseBody[0]['cci'][1]['email']['value']);
        $this->assertFalse($responseBody[0]['cci'][1]['email']['confidential']);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCanGetPersonalInfosOfConfidentialContactWithPrivilegeOnGetAcknowledgementByResId(): void
    {
        $this->createNewContact(true);
        $this->createMainResource();
        $this->createAcknowledgementReceipt();

        $this->removeUsergroupPrivilege('update_confidential_contact_information');
        if (!$this->hasViewConfidentialityPrivilege) {
            $this->addUsergroupPrivilege('view_confidential_contact_information');
        }

        $request = $this->createRequestWithBody('GET');
        $ackController = new AcknowledgementReceiptController();

        $response = $ackController->getByResId($request, new Response(), ['resId' => $this->mainResourceId]);
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertIsArray($responseBody);

        $this->assertSame($this->ackId, $responseBody[0]['id']);
        $this->assertSame($this->mainResourceId, $responseBody[0]['resId']);
        $this->assertIsArray($responseBody[0]['contact']);
        $this->assertSame("Prénom", $responseBody[0]['contact']['firstname']);
        $this->assertSame("NOMCONTACT", $responseBody[0]['contact']['lastname']);
        $this->assertSame("Prénom NOMCONTACT", $responseBody[0]['contact']['labelToDisplay']);
        $this->assertIsArray($responseBody[0]['contact']['email']);
        $this->assertSame('email@test.fr', $responseBody[0]['contact']['email']['value']);
        $this->assertTrue($responseBody[0]['contact']['email']['confidential']);

        $this->assertIsArray($responseBody[0]['cc']);
        $this->assertSame('email', $responseBody[0]['cc'][0]['type']);
        $this->assertSame('test@maarch.fr', $responseBody[0]['cc'][0]['email']);
        $this->assertSame('contact', $responseBody[0]['cc'][1]['type']);
        $this->assertSame('Prénom NOMCONTACT', $responseBody[0]['cc'][1]['labelToDisplay']);
        $this->assertIsArray($responseBody[0]['cc'][1]['email']);
        $this->assertSame('email@test.fr', $responseBody[0]['cc'][1]['email']['value']);
        $this->assertTrue($responseBody[0]['cc'][1]['email']['confidential']);

        $this->assertIsArray($responseBody[0]['cci']);
        $this->assertSame('email', $responseBody[0]['cci'][0]['type']);
        $this->assertSame('test@maarch.fr', $responseBody[0]['cci'][0]['email']);
        $this->assertSame('contact', $responseBody[0]['cci'][1]['type']);
        $this->assertSame('Prénom NOMCONTACT', $responseBody[0]['cci'][1]['labelToDisplay']);
        $this->assertIsArray($responseBody[0]['cci'][1]['email']);
        $this->assertSame('email@test.fr', $responseBody[0]['cci'][1]['email']['value']);
        $this->assertTrue($responseBody[0]['cci'][1]['email']['confidential']);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCannotGetPersonalInfosOfConfidentialContactWithoutPrivilegeOnGetSpecificAcknowledgement(): void
    {
        $this->createNewContact(true);
        $this->createMainResource();
        $this->createAcknowledgementReceipt();

        $this->removeUsergroupPrivilege('update_confidential_contact_information');
        if ($this->hasViewConfidentialityPrivilege) {
            $this->removeUsergroupPrivilege('view_confidential_contact_information');
        }

        $request = $this->createRequestWithBody('GET');
        $ackController = new AcknowledgementReceiptController();

        $response = $ackController->getById($request, new Response(), ['id' => $this->ackId]);
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertIsArray($responseBody);

        $responseBody = $responseBody['acknowledgementReceipt'];
        $this->assertSame($this->ackId, $responseBody['id']);
        $this->assertSame($this->mainResourceId, $responseBody['resId']);
        $this->assertIsArray($responseBody['contact']);
        $this->assertSame("Prénom", $responseBody['contact']['firstname']);
        $this->assertSame("NOMCONTACT", $responseBody['contact']['lastname']);
        $this->assertSame("Prénom NOMCONTACT", $responseBody['contact']['labelToDisplay']);
        $this->assertIsArray($responseBody['contact']['email']);
        $this->assertArrayNotHasKey('value', $responseBody['contact']['email']);
        $this->assertTrue($responseBody['contact']['email']['confidential']);

        $this->assertIsArray($responseBody['cc']);
        $this->assertSame('email', $responseBody['cc'][0]['type']);
        $this->assertSame('test@maarch.fr', $responseBody['cc'][0]['email']);
        $this->assertSame('contact', $responseBody['cc'][1]['type']);
        $this->assertSame('Prénom NOMCONTACT', $responseBody['cc'][1]['labelToDisplay']);
        $this->assertIsArray($responseBody['cc'][1]['email']);
        $this->assertArrayNotHasKey('value', $responseBody['cc'][1]['email']);
        $this->assertTrue($responseBody['cc'][1]['email']['confidential']);

        $this->assertIsArray($responseBody['cci']);
        $this->assertSame('email', $responseBody['cci'][0]['type']);
        $this->assertSame('test@maarch.fr', $responseBody['cci'][0]['email']);
        $this->assertSame('contact', $responseBody['cci'][1]['type']);
        $this->assertSame('Prénom NOMCONTACT', $responseBody['cci'][1]['labelToDisplay']);
        $this->assertIsArray($responseBody['cci'][1]['email']);
        $this->assertArrayNotHasKey('value', $responseBody['cci'][1]['email']);
        $this->assertTrue($responseBody['cci'][1]['email']['confidential']);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCanGetPersonalInfosNonConfidentialContactWithoutPrivilegeOnGetSpecificAcknowledgement(): void
    {
        $this->createNewContact();
        $this->createMainResource();
        $this->createAcknowledgementReceipt();

        $this->removeUsergroupPrivilege('update_confidential_contact_information');
        if ($this->hasViewConfidentialityPrivilege) {
            $this->removeUsergroupPrivilege('view_confidential_contact_information');
        }

        $request = $this->createRequestWithBody('GET');
        $ackController = new AcknowledgementReceiptController();

        $response = $ackController->getById($request, new Response(), ['id' => $this->ackId]);
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertIsArray($responseBody);

        $responseBody = $responseBody['acknowledgementReceipt'];
        $this->assertSame($this->ackId, $responseBody['id']);
        $this->assertSame($this->mainResourceId, $responseBody['resId']);
        $this->assertIsArray($responseBody['contact']);
        $this->assertSame("Prénom", $responseBody['contact']['firstname']);
        $this->assertSame("NOMCONTACT", $responseBody['contact']['lastname']);
        $this->assertSame("Prénom NOMCONTACT", $responseBody['contact']['labelToDisplay']);
        $this->assertIsArray($responseBody['contact']['email']);
        $this->assertSame('email@test.fr', $responseBody['contact']['email']['value']);
        $this->assertFalse($responseBody['contact']['email']['confidential']);

        $this->assertIsArray($responseBody['cc']);
        $this->assertSame('email', $responseBody['cc'][0]['type']);
        $this->assertSame('test@maarch.fr', $responseBody['cc'][0]['email']);
        $this->assertSame('contact', $responseBody['cc'][1]['type']);
        $this->assertSame('Prénom NOMCONTACT', $responseBody['cc'][1]['labelToDisplay']);
        $this->assertIsArray($responseBody['cc'][1]['email']);
        $this->assertSame('email@test.fr', $responseBody['cc'][1]['email']['value']);
        $this->assertFalse($responseBody['cc'][1]['email']['confidential']);

        $this->assertIsArray($responseBody['cci']);
        $this->assertSame('email', $responseBody['cci'][0]['type']);
        $this->assertSame('test@maarch.fr', $responseBody['cci'][0]['email']);
        $this->assertSame('contact', $responseBody['cci'][1]['type']);
        $this->assertSame('Prénom NOMCONTACT', $responseBody['cci'][1]['labelToDisplay']);
        $this->assertIsArray($responseBody['cci'][1]['email']);
        $this->assertSame('email@test.fr', $responseBody['cci'][1]['email']['value']);
        $this->assertFalse($responseBody['cci'][1]['email']['confidential']);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCanGetPersonalInfosOfConfidentialContactWithPrivilegeOnGetSpecificAcknowledgement(): void
    {
        $this->createNewContact(true);
        $this->createMainResource();
        $this->createAcknowledgementReceipt();

        $this->removeUsergroupPrivilege('update_confidential_contact_information');
        if (!$this->hasViewConfidentialityPrivilege) {
            $this->addUsergroupPrivilege('view_confidential_contact_information');
        }

        $request = $this->createRequestWithBody('GET');
        $ackController = new AcknowledgementReceiptController();

        $response = $ackController->getById($request, new Response(), ['id' => $this->ackId]);
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertIsArray($responseBody);

        $responseBody = $responseBody['acknowledgementReceipt'];
        $this->assertSame($this->ackId, $responseBody['id']);
        $this->assertSame($this->mainResourceId, $responseBody['resId']);
        $this->assertIsArray($responseBody['contact']);
        $this->assertSame("Prénom", $responseBody['contact']['firstname']);
        $this->assertSame("NOMCONTACT", $responseBody['contact']['lastname']);
        $this->assertSame("Prénom NOMCONTACT", $responseBody['contact']['labelToDisplay']);
        $this->assertIsArray($responseBody['contact']['email']);
        $this->assertSame('email@test.fr', $responseBody['contact']['email']['value']);
        $this->assertTrue($responseBody['contact']['email']['confidential']);

        $this->assertIsArray($responseBody['cc']);
        $this->assertSame('email', $responseBody['cc'][0]['type']);
        $this->assertSame('test@maarch.fr', $responseBody['cc'][0]['email']);
        $this->assertSame('contact', $responseBody['cc'][1]['type']);
        $this->assertSame('Prénom NOMCONTACT', $responseBody['cc'][1]['labelToDisplay']);
        $this->assertIsArray($responseBody['cc'][1]['email']);
        $this->assertSame('email@test.fr', $responseBody['cc'][1]['email']['value']);
        $this->assertTrue($responseBody['cc'][1]['email']['confidential']);

        $this->assertIsArray($responseBody['cci']);
        $this->assertSame('email', $responseBody['cci'][0]['type']);
        $this->assertSame('test@maarch.fr', $responseBody['cci'][0]['email']);
        $this->assertSame('contact', $responseBody['cci'][1]['type']);
        $this->assertSame('Prénom NOMCONTACT', $responseBody['cci'][1]['labelToDisplay']);
        $this->assertIsArray($responseBody['cci'][1]['email']);
        $this->assertSame('email@test.fr', $responseBody['cci'][1]['email']['value']);
        $this->assertTrue($responseBody['cci'][1]['email']['confidential']);
    }

    /**
     * @param string $privilege
     * @return bool
     * @throws Exception
     */
    private function getCurrentPrivilegeValue(string $privilege): bool
    {
        return PrivilegeModel::groupHasPrivilege([
            'groupId'     => $this->currentUserGroup,
            'privilegeId' => $privilege
        ]);
    }

    /**
     * @param string $privilege
     * @return void
     * @throws Exception
     */
    private function addUsergroupPrivilege(string $privilege): void
    {
        PrivilegeModel::addPrivilegeToGroup([
            'groupId'     => $this->currentUserGroup,
            'privilegeId' => $privilege
        ]);
    }

    /**
     * @param string $privilege
     * @return void
     * @throws Exception
     */
    private function removeUsergroupPrivilege(string $privilege): void
    {
        PrivilegeModel::removePrivilegeToGroup([
            'groupId'     => $this->currentUserGroup,
            'privilegeId' => $privilege
        ]);
    }

    /**
     * @param bool $isConfidential
     * @return void
     * @throws Exception
     */
    private function createNewContact(bool $isConfidential = false): void
    {
        if (!$this->hasUpdateConfidentialityPrivilege) {
            $this->addUsergroupPrivilege('update_confidential_contact_information');
        }
        if (!$this->hasCreateContactsPrivilege) {
            $this->addUsergroupPrivilege('create_contacts');
        }

        $bodyContact = [
            "customFields"         => [],
            "externalId"           => [],
            "company"              => "Nouvelle organisation",
            "firstname"            => "Prénom",
            "lastname"             => "NOMCONTACT",
            "email"                => "email@test.fr",
            "phone"                => "0612345678",
            "addressAdditional1"   => "Immeuble 2",
            "addressNumber"        => "12",
            "addressStreet"        => "AVENUE DE LA REPUBLIQUE",
            "addressPostcode"      => "75011",
            "addressTown"          => "PARIS 11E ARRONDISSEMENT",
            "addressCountry"       => "FRANCE",
            "correspondentsGroups" => null,
            "communicationMeans"   => null,
            'isConfidential'       => $isConfidential
        ];

        $fullRequest = $this->createRequestWithBody('POST', $bodyContact);
        $contactController = new ContactController();
        $response = $contactController->create($fullRequest, new Response());
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->contactId = $responseBody['id'];

        $this->removeUsergroupPrivilege('update_confidential_contact_information');
    }

    /**
     * @throws Exception
     */
    private function createMainResource(): void
    {
        $this->connectAsUser('bblier');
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
            'destination'      => 10, //Pole technique pour ccharles
            'subject'          => 'Breaking News : Superman is alive - PHP unit',
            'typist'           => $GLOBALS['id'],
            'priority'         => 'poiuytre1357nbvc',
            'senders'          => [['type' => 'contact', 'id' => $this->contactId]],
            'integrations'     => ['inSignatureBook' => true]
        ];

        $fullRequest = $this->createRequestWithBody('POST', $bodyMainResource);

        $response = $resController->create($fullRequest, new Response());
        $responseBody = json_decode((string)$response->getBody());

        $this->mainResourceId = $responseBody->resId;

        $this->connectAsUser('ccharles');
    }

    /**
     * @return void
     * @throws Exception
     */
    private function createAcknowledgementReceipt(): void
    {
        $this->ackId = AcknowledgementReceiptModel::create([
            'resId'       => $this->mainResourceId,
            'type'        => 'simple',
            'format'      => 'html',
            'userId'      => $this->currentUser,
            'contactId'   => $this->contactId,
            'docserverId' => 'ACKNOWLEDGEMENT_RECEIPTS',
            'path'        => '2025/07/0001/',
            'filename'    => '0001_762682475.html',
            'fingerprint' => 'fakeFingerprint',
            'cc'          => json_encode([
                [
                    "type"  => "email",
                    "email" => "test@maarch.fr",
                    "label" => "test@maarch.fr"
                ],
                [
                    "type" => "contact",
                    "id"   => $this->contactId,
                ]
            ]),
            'cci'         => json_encode([
                [
                    "type"  => "email",
                    "email" => "test@maarch.fr",
                    "label" => "test@maarch.fr"
                ],
                [
                    "type" => "contact",
                    "id"   => $this->contactId,
                ]
            ])
        ]);
    }
}
