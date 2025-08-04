<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Email Controller Test
 * @author dev@maarch.org
 */

namespace Functional\Email\Infrastructure\Controller;

use Contact\controllers\ContactController;
use Convert\models\AdrModel;
use Email\controllers\EmailController;
use Email\models\EmailModel;
use Exception;
use Group\models\PrivilegeModel;
use MaarchCourrier\Tests\CourrierTestCase;
use Resource\controllers\ResController;
use SrcCore\http\Response;
use SrcCore\models\DatabaseModel;

class EmailControllerTest extends CourrierTestCase
{
    private static int $idSeqContactBeforeTest = 0;
    private static int $idSeqResourceBeforeTest = 0;
    private static int $idSeqListinstanceBeforeTest = 0;
    private static int $idSeqEmailBeforeTest = 0;
    private string $currentUser;
    private string $currentUserGroup;
    private bool $hasCreateContactsPrivilege;
    private bool $hasUpdateConfidentialityPrivilege;
    private bool $hasViewConfidentialityPrivilege;
    private ?int $contactId = null;
    private ?int $mainResourceId = null;
    private ?int $emailId = null;
    private array $bodyEmail = [];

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
        self::$idSeqEmailBeforeTest = DatabaseModel::getNextSequenceValue([
                'sequenceId' => 'emails_id_seq'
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

        if (self::$idSeqEmailBeforeTest !== 0) {
            DatabaseModel::updateSequence([
                'id' => 'emails_id_seq', 'value' => self::$idSeqEmailBeforeTest
            ]);
        } else {
            DatabaseModel::updateSequence([
                'id' => 'emails_id_seq', 'value' => 1, 'isCalled' => false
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

        $this->bodyEmail = [
            "document"   => [
                "id"       => 228,
                "isLinked" => false,
                "original" => false
            ],
            "sender"     => [
                "email"    => "mairie@maarchlesbains.fr" // Le mail doit être celui de l'utilisateur en BDD
            ],
            "recipients" => [
                [
                    "id"   => $this->contactId,
                    "type" => "contact"
                ],
                [
                    "email" => "custom@email.fr",
                    "type"  => "email"
                ]
            ],
            "cc"         => [
                [
                    "id"   => 6,
                    "type" => "contact"
                ],
                [
                    "email" => "custom@email.fr",
                    "type"  => "email"
                ]
            ],
            "cci"        => [
                [
                    "id"   => 6,
                    "type" => "contact"
                ],
                [
                    "email" => "custom@email.fr",
                    "type"  => "email"
                ]
            ],
            "object"     => "[MAARCH/2025A/125] Test accusé de réception",
            "body"       => "Contenu test",
            "isHtml"     => true,
            "status"     => "DRAFT"
        ];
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

        if (!empty($this->emailId)) {
            EmailModel::delete([
                'where' => ['id = ?'],
                'data'  => [$this->emailId]
            ]);
        }
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCanCreateNewDraftEmail(): void
    {
        $this->createNewContact(true);
        $this->createMainResource();

        $emailController = new EmailController();

        $emailId = $emailController::createEmail(['userId' => $this->currentUser, 'data' => $this->bodyEmail]);
        $this->assertIsInt($emailId);
        $this->emailId = $emailId;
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

        $this->bodyEmail['recipients'][0]['id'] = $this->contactId;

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
        $this->bodyEmail['document']['id'] = $this->mainResourceId;

        $this->connectAsUser('ccharles');
    }
}
