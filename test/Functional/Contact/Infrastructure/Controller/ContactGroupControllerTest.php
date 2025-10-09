<?php

namespace Functional\Contact\Infrastructure\Controller;

use Contact\controllers\ContactController;
use Contact\controllers\ContactGroupController;
use Contact\models\ContactModel;
use Exception;
use Group\models\PrivilegeModel;
use MaarchCourrier\Tests\CourrierTestCase;
use SrcCore\http\Response;
use SrcCore\models\DatabaseModel;

class ContactGroupControllerTest extends CourrierTestCase
{
    private static int $idSeqContactBeforeTest = 0;
    private static int $idSeqContactsGroupsBeforeTest = 0;
    private static int $idSeqContactsGroupsListsBeforeTest = 0;
    private string $currentUserGroup;
    private ?int $contactId = null;
    private ?int $contactGroupId = null;
    private bool $hasAdminContactsPrivilege;
    private bool $hasUpdateConfidentialityPrivilege;
    private bool $hasViewConfidentialityPrivilege;
    private array $bodyContact = [];

    /**
     * @return void
     * @throws Exception
     */
    public static function setUpBeforeClass(): void
    {
        self::$idSeqContactBeforeTest = DatabaseModel::getNextSequenceValue(['sequenceId' => 'contacts_id_seq']) - 1;
        self::$idSeqContactsGroupsBeforeTest = DatabaseModel::getNextSequenceValue([
                'sequenceId' => 'contacts_groups_id_seq'
            ]) - 1;
        self::$idSeqContactsGroupsListsBeforeTest = DatabaseModel::getNextSequenceValue([
                'sequenceId' => 'contacts_groups_lists_id_seq'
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

        if (self::$idSeqContactsGroupsBeforeTest !== 0) {
            DatabaseModel::updateSequence([
                'id'    => 'contacts_groups_id_seq',
                'value' => self::$idSeqContactsGroupsBeforeTest
            ]);
        } else {
            DatabaseModel::updateSequence(['id' => 'contacts_groups_id_seq', 'value' => 1, 'isCalled' => false]);
        }

        if (self::$idSeqContactsGroupsListsBeforeTest !== 0) {
            DatabaseModel::updateSequence([
                'id'    => 'contacts_groups_lists_id_seq',
                'value' => self::$idSeqContactsGroupsListsBeforeTest
            ]);
        } else {
            DatabaseModel::updateSequence(['id' => 'contacts_groups_lists_id_seq', 'value' => 1, 'isCalled' => false]);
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
        $this->currentUserGroup = 'AGENT';

        $this->hasAdminContactsPrivilege = $this->getCurrentPrivilegeValue('admin_contacts');
        $this->hasUpdateConfidentialityPrivilege = $this->getCurrentPrivilegeValue(
            'update_confidential_contact_information'
        );
        $this->hasViewConfidentialityPrivilege = $this->getCurrentPrivilegeValue(
            'view_confidential_contact_information'
        );

        $this->bodyContact = [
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
            "communicationMeans"   => null
        ];
    }

    /**
     * @return void
     * @throws Exception
     */
    protected function tearDown(): void
    {
        if (!empty($this->contactGroupId)) {
            DatabaseModel::delete([
                'table' => 'contacts_groups_lists',
                'where' => ['contacts_groups_id = ?'],
                'data'  => [$this->contactGroupId]
            ]);

            DatabaseModel::delete([
                'table' => 'contacts_groups',
                'where' => ['id = ?'],
                'data'  => [$this->contactGroupId]
            ]);
        }

        if (!empty($this->contactId)) {
            DatabaseModel::delete([
                'table' => 'contacts',
                'where' => ['id = ?'],
                'data'  => [$this->contactId]
            ]);
        }

        $this->removeUsergroupPrivilege('admin_contacts');
        $this->removeUsergroupPrivilege('update_confidential_contact_information');
        $this->removeUsergroupPrivilege('view_confidential_contact_information');
        if ($this->hasAdminContactsPrivilege) {
            $this->addUsergroupPrivilege('admin_contacts');
        }
        if ($this->hasUpdateConfidentialityPrivilege) {
            $this->addUsergroupPrivilege('update_confidential_contact_information');
        }
        if ($this->hasUpdateConfidentialityPrivilege) {
            $this->addUsergroupPrivilege('view_confidential_contact_information');
        }
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCanCreateNewContactsGroupWithoutPrivilegesAndEntityOfUser(): void
    {
        $bodyNewGroup = [
            "entities"    => [10],
            "label"       => "TestLabel",
            "description" => "TestDescription"
        ];

        $fullRequest = $this->createRequestWithBody('POST', $bodyNewGroup);
        $contactGroupController = new ContactGroupController();
        $response = $contactGroupController->create($fullRequest, new Response());
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(200, $response->getStatusCode());
        $this->assertIsInt($responseBody['id']);

        $this->contactGroupId = $responseBody['id'];
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCannotCreateNewContactsGroupWithoutPrivilegesAndOtherEntities(): void
    {
        $bodyNewGroup = [
            "entities"    => [1, 2, 3, 17, 18, 11, 16, 4, 5, 6, 7, 8, 9, 10, 12, 15, 13, 14, 19],
            "label"       => "TestLabel",
            "description" => "TestDescription"
        ];

        $fullRequest = $this->createRequestWithBody('POST', $bodyNewGroup);
        $contactGroupController = new ContactGroupController();
        $response = $contactGroupController->create($fullRequest, new Response());
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(400, $response->getStatusCode());
        $this->assertSame('Body entities has entities out of perimeter', $responseBody['errors']);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCannotCreateNewContactsGroupWithoutLabel(): void
    {
        $bodyNewGroup = [
            "entities"    => [10],
            "description" => "TestDescription"
        ];

        $fullRequest = $this->createRequestWithBody('POST', $bodyNewGroup);
        $contactGroupController = new ContactGroupController();
        $response = $contactGroupController->create($fullRequest, new Response());
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(400, $response->getStatusCode());
        $this->assertSame('Body label is empty or not a string', $responseBody['errors']);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCannotCreateNewContactsGroupWithoutDescription(): void
    {
        $bodyNewGroup = [
            "entities" => [10],
            "label"    => "TestLabel"
        ];

        $fullRequest = $this->createRequestWithBody('POST', $bodyNewGroup);
        $contactGroupController = new ContactGroupController();
        $response = $contactGroupController->create($fullRequest, new Response());
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(400, $response->getStatusCode());
        $this->assertSame('Body description is empty or not a string', $responseBody['errors']);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCanCreateNewContactsGroupWithAdminPrivilegesAndEntityOfUser(): void
    {
        if (!$this->hasAdminContactsPrivilege) {
            $this->addUsergroupPrivilege('admin_contacts');
        }

        $bodyNewGroup = [
            "entities"    => [1, 2, 3, 17, 18, 11, 16, 4, 5, 6, 7, 8, 9, 10, 12, 15, 13, 14, 19],
            "label"       => "TestLabel",
            "description" => "TestDescription"
        ];

        $fullRequest = $this->createRequestWithBody('POST', $bodyNewGroup);
        $contactGroupController = new ContactGroupController();
        $response = $contactGroupController->create($fullRequest, new Response());
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(200, $response->getStatusCode());
        $this->assertIsInt($responseBody['id']);

        $this->contactGroupId = $responseBody['id'];
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testAddContactToGroup(): void
    {
        if (!$this->hasAdminContactsPrivilege) {
            $this->addUsergroupPrivilege('admin_contacts');
        }

        $this->createNewContact();
        $this->createNewContactGroup();

        if (!$this->hasAdminContactsPrivilege) {
            $this->removeUsergroupPrivilege('admin_contacts');
        }

        $body = [
            "correspondents" =>
                [
                    ["type" => "contact", "id" => $this->contactId]
                ]
        ];

        $fullRequest = $this->createRequestWithBody('POST', $body);
        $contactGroupController = new ContactGroupController();
        $response = $contactGroupController->addCorrespondents(
            $fullRequest,
            new Response(),
            ['id' => $this->contactGroupId]
        );

        $this->assertSame(204, $response->getStatusCode());
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCannotAccessPersonalInformationsOfConfidentialContactWithoutPrivileges(): void
    {
        if (!$this->hasAdminContactsPrivilege) {
            $this->addUsergroupPrivilege('admin_contacts');
        }

        $this->bodyContact['isConfidential'] = true;
        $this->createNewContact();
        $this->createNewContactGroup();
        $this->addContactToGroup();

        if (!$this->hasAdminContactsPrivilege) {
            $this->removeUsergroupPrivilege('admin_contacts');
        }

        if ($this->hasViewConfidentialityPrivilege) {
            $this->removeUsergroupPrivilege('view_confidential_contact_information');
        }

        $request = $this->createRequestWithBody('GET');
        $contactGroupController = new ContactGroupController();

        $response = $contactGroupController->getCorrespondentsById(
            $request,
            new Response(),
            ['id' => $this->contactGroupId]
        );
        $responseBody = json_decode((string)$response->getBody(), true);
        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame(1, $responseBody['count']);
        $this->assertCount(1, $responseBody['correspondents']);
        $this->assertSame(
            "Prénom NOMCONTACT (Nouvelle organisation)",
            $responseBody['correspondents'][0]['name']
        );
        $this->assertIsArray($responseBody['correspondents'][0]['email']);
        $this->assertTrue($responseBody['correspondents'][0]['email']['confidential']);
        $this->assertArrayNotHasKey('value', $responseBody['correspondents'][0]['email']);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCanAccessPersonalInformationsOfNonConfidentialContactWithoutPrivileges(): void
    {
        if (!$this->hasAdminContactsPrivilege) {
            $this->addUsergroupPrivilege('admin_contacts');
        }

        $this->createNewContact();
        $this->createNewContactGroup();
        $this->addContactToGroup();

        if (!$this->hasAdminContactsPrivilege) {
            $this->removeUsergroupPrivilege('admin_contacts');
        }

        if ($this->hasViewConfidentialityPrivilege) {
            $this->removeUsergroupPrivilege('view_confidential_contact_information');
        }

        $request = $this->createRequestWithBody('GET');
        $contactGroupController = new ContactGroupController();

        $response = $contactGroupController->getCorrespondentsById(
            $request,
            new Response(),
            ['id' => $this->contactGroupId]
        );
        $responseBody = json_decode((string)$response->getBody(), true);
        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame(1, $responseBody['count']);
        $this->assertCount(1, $responseBody['correspondents']);
        $this->assertSame(
            "Prénom NOMCONTACT (Nouvelle organisation)",
            $responseBody['correspondents'][0]['name']
        );
        $this->assertIsArray($responseBody['correspondents'][0]['email']);
        $this->assertFalse($responseBody['correspondents'][0]['email']['confidential']);
        $this->assertSame($this->bodyContact['email'], $responseBody['correspondents'][0]['email']['value']);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCanAccessPersonalInformationsOfConfidentialContactWithPrivileges(): void
    {
        if (!$this->hasAdminContactsPrivilege) {
            $this->addUsergroupPrivilege('admin_contacts');
        }

        $this->bodyContact['isConfidential'] = true;
        $this->createNewContact();
        $this->createNewContactGroup();
        $this->addContactToGroup();

        if (!$this->hasAdminContactsPrivilege) {
            $this->removeUsergroupPrivilege('admin_contacts');
        }

        if (!$this->hasViewConfidentialityPrivilege) {
            $this->addUsergroupPrivilege('view_confidential_contact_information');
        }

        $request = $this->createRequestWithBody('GET');
        $contactGroupController = new ContactGroupController();

        $response = $contactGroupController->getCorrespondentsById(
            $request,
            new Response(),
            ['id' => $this->contactGroupId]
        );
        $responseBody = json_decode((string)$response->getBody(), true);
        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame(1, $responseBody['count']);
        $this->assertCount(1, $responseBody['correspondents']);
        $this->assertSame(
            "Prénom NOMCONTACT (Nouvelle organisation)",
            $responseBody['correspondents'][0]['name']
        );
        $this->assertIsArray($responseBody['correspondents'][0]['email']);
        $this->assertTrue($responseBody['correspondents'][0]['email']['confidential']);
        $this->assertSame($this->bodyContact['email'], $responseBody['correspondents'][0]['email']['value']);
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
     * @return void
     * @throws Exception
     */
    private function createNewContact(): void
    {
        if (!$this->hasUpdateConfidentialityPrivilege) {
            $this->addUsergroupPrivilege('update_confidential_contact_information');
        }

        $nextId = DatabaseModel::getNextSequenceValue(['sequenceId' => 'contacts_id_seq']);

        while (!empty(ContactModel::getById(['id' => $nextId, 'select' => ['id']]))) {
            $nextId++;
            DatabaseModel::updateSequence(['id' => 'contacts_id_seq', 'value' => $nextId]);
        }

        $fullRequest = $this->createRequestWithBody('POST', $this->bodyContact);
        $contactController = new ContactController();
        $response = $contactController->create($fullRequest, new Response());
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->contactId = $responseBody['id'];

        $this->removeUsergroupPrivilege('update_confidential_contact_information');
    }

    /**
     * @throws Exception
     */
    private function createNewContactGroup(): void
    {
        $bodyNewGroup = [
            "entities"    => [1, 2, 3, 17, 18, 11, 16, 4, 5, 6, 7, 8, 9, 10, 12, 15, 13, 14, 19],
            "label"       => "TestLabel",
            "description" => "TestDescription"
        ];

        $fullRequest = $this->createRequestWithBody('POST', $bodyNewGroup);
        $contactGroupController = new ContactGroupController();
        $response = $contactGroupController->create($fullRequest, new Response());
        $responseBody = json_decode((string)$response->getBody(), true);
        $this->contactGroupId = $responseBody['id'];
    }

    /**
     * @return void
     * @throws Exception
     */
    private function addContactToGroup(): void
    {
        $body = [
            "correspondents" =>
                [
                    ["type" => "contact", "id" => $this->contactId]
                ]
        ];

        $fullRequest = $this->createRequestWithBody('POST', $body);
        $contactGroupController = new ContactGroupController();
        $contactGroupController->addCorrespondents(
            $fullRequest,
            new Response(),
            ['id' => $this->contactGroupId]
        );
    }
}
