<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Contact Controller Test
 * @author dev@maarch.org
 */

namespace Functional\Contact\Infrastructure\Controller;

use Contact\controllers\ContactController;
use Exception;
use Group\models\PrivilegeModel;
use MaarchCourrier\Tests\CourrierTestCase;
use SrcCore\http\Response;
use SrcCore\models\DatabaseModel;

class ContactControllerTest extends CourrierTestCase
{
    private static int $idSeqContactBeforeTest = 0;
    private string $currentUserGroup;
    private ?int $contactId = null;
    private bool $hasAdminContactsPrivilege;
    private bool $hasCreateContactsPrivilege;
    private bool $hasUpdateContactsPrivilege;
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

        $this->hasCreateContactsPrivilege = $this->getCurrentPrivilegeValue('create_contacts');
        $this->hasUpdateContactsPrivilege = $this->getCurrentPrivilegeValue('update_contacts');
        $this->hasUpdateConfidentialityPrivilege = $this->getCurrentPrivilegeValue(
            'update_confidential_contact_information'
        );
        $this->hasViewConfidentialityPrivilege = $this->getCurrentPrivilegeValue(
            'view_confidential_contact_information'
        );
        $this->hasAdminContactsPrivilege = $this->getCurrentPrivilegeValue(
            'admin_contacts'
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

        if ($this->hasAdminContactsPrivilege) {
            $this->removeUsergroupPrivilege('admin_contacts');
        }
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
        $this->removeUsergroupPrivilege('update_contacts');
        $this->removeUsergroupPrivilege('update_confidential_contact_information');
        $this->removeUsergroupPrivilege('view_confidential_contact_information');
        $this->removeUsergroupPrivilege('admin_contacts');

        if ($this->hasCreateContactsPrivilege) {
            $this->addUsergroupPrivilege('create_contacts');
        }
        if ($this->hasUpdateContactsPrivilege) {
            $this->addUsergroupPrivilege('update_contacts');
        }
        if ($this->hasUpdateConfidentialityPrivilege) {
            $this->addUsergroupPrivilege('update_confidential_contact_information');
        }
        if ($this->hasUpdateConfidentialityPrivilege) {
            $this->addUsergroupPrivilege('view_confidential_contact_information');
        }
        if ($this->hasAdminContactsPrivilege) {
            $this->addUsergroupPrivilege('admin_contacts');
        }
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCannotCreateContactWithoutCreateContactsPrivilege(): void
    {
        if ($this->hasCreateContactsPrivilege) {
            $this->removeUsergroupPrivilege('create_contacts');
        }

        $fullRequest = $this->createRequestWithBody('POST', $this->bodyContact);
        $contactController = new ContactController();
        $response = $contactController->create($fullRequest, new Response());
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(403, $response->getStatusCode());
        $this->assertSame('Service forbidden', $responseBody['errors']);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCannotCreateContactIfBodyIsEmpty(): void
    {
        if (!$this->hasCreateContactsPrivilege) {
            $this->addUsergroupPrivilege('create_contacts');
        }

        $this->bodyContact = [];

        $fullRequest = $this->createRequestWithBody('POST', $this->bodyContact);
        $contactController = new ContactController();
        $response = $contactController->create($fullRequest, new Response());
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(400, $response->getStatusCode());
        $this->assertSame('Body is not set or empty', $responseBody['errors']);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCannotCreateContactIfLastnameAndCompanyAreEmpty(): void
    {
        if (!$this->hasCreateContactsPrivilege) {
            $this->addUsergroupPrivilege('create_contacts');
        }

        $this->bodyContact['lastname'] = '';
        $this->bodyContact['company'] = '';

        $fullRequest = $this->createRequestWithBody('POST', $this->bodyContact);
        $contactController = new ContactController();
        $response = $contactController->create($fullRequest, new Response());
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(400, $response->getStatusCode());
        $this->assertSame('Body lastname or company is mandatory', $responseBody['errors']);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCannotCreateContactIfEmailBadFormat(): void
    {
        if (!$this->hasCreateContactsPrivilege) {
            $this->addUsergroupPrivilege('create_contacts');
        }

        $this->bodyContact['email'] = 'emailtest';

        $fullRequest = $this->createRequestWithBody('POST', $this->bodyContact);
        $contactController = new ContactController();
        $response = $contactController->create($fullRequest, new Response());
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(400, $response->getStatusCode());
        $this->assertSame('Body email is not valid', $responseBody['errors']);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCannotCreateContactIfPhoneBadFormat(): void
    {
        if (!$this->hasCreateContactsPrivilege) {
            $this->addUsergroupPrivilege('create_contacts');
        }

        $this->bodyContact['phone'] = 'phonetest';

        $fullRequest = $this->createRequestWithBody('POST', $this->bodyContact);
        $contactController = new ContactController();
        $response = $contactController->create($fullRequest, new Response());
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(400, $response->getStatusCode());
        $this->assertSame('Body phone is not valid', $responseBody['errors']);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCannotCreateConfidentialContactWithoutUpdateConfidentialityPrivilege(): void
    {
        if (!$this->hasCreateContactsPrivilege) {
            $this->addUsergroupPrivilege('create_contacts');
        }

        if ($this->hasUpdateConfidentialityPrivilege) {
            $this->removeUsergroupPrivilege('update_confidential_contact_information');
        }

        $this->bodyContact['isConfidential'] = true;

        $fullRequest = $this->createRequestWithBody('POST', $this->bodyContact);
        $contactController = new ContactController();
        $response = $contactController->create($fullRequest, new Response());
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(403, $response->getStatusCode());
        $this->assertSame('You cannot set a contact as confidential', $responseBody['errors']);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCanCreateConfidentialContactWithUpdateConfidentialityPrivilege(): void
    {
        if (!$this->hasCreateContactsPrivilege) {
            $this->addUsergroupPrivilege('create_contacts');
        }

        if (!$this->hasUpdateConfidentialityPrivilege) {
            $this->addUsergroupPrivilege('update_confidential_contact_information');
        }
        if (!$this->hasViewConfidentialityPrivilege) {
            $this->addUsergroupPrivilege('view_confidential_contact_information');
        }

        $this->bodyContact['isConfidential'] = true;

        $fullRequest = $this->createRequestWithBody('POST', $this->bodyContact);
        $contactController = new ContactController();
        $response = $contactController->create($fullRequest, new Response());
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(200, $response->getStatusCode());
        $this->assertArrayHasKey('id', $responseBody);
        $this->assertIsInt($responseBody['id']);

        $this->contactId = $responseBody['id'];

        $newContact = $this->getContactDetails();
        $this->assertSame(true, $newContact['isConfidential']);
        $this->assertSame($this->bodyContact['lastname'], $newContact['lastname']);
        $this->assertSame($this->bodyContact['firstname'], $newContact['firstname']);
        $this->assertSame($this->bodyContact['company'], $newContact['company']);

        $this->assertIsArray($newContact['email']);
        $this->assertArrayHasKey('confidential', $newContact['email']);
        $this->assertArrayHasKey('value', $newContact['email']);
        $this->assertSame($this->bodyContact['email'], $newContact['email']['value']);;

        $this->assertIsArray($newContact['phone']);
        $this->assertArrayHasKey('confidential', $newContact['phone']);
        $this->assertArrayHasKey('value', $newContact['phone']);
        $this->assertSame($this->bodyContact['phone'], $newContact['phone']['value']);

        $this->assertIsArray($newContact['addressAdditional1']);
        $this->assertArrayHasKey('confidential', $newContact['addressAdditional1']);
        $this->assertArrayHasKey('value', $newContact['addressAdditional1']);
        $this->assertSame($this->bodyContact['addressAdditional1'], $newContact['addressAdditional1']['value']);

        $this->assertIsArray($newContact['addressNumber']);
        $this->assertArrayHasKey('confidential', $newContact['addressNumber']);
        $this->assertArrayHasKey('value', $newContact['addressNumber']);
        $this->assertSame($this->bodyContact['addressNumber'], $newContact['addressNumber']['value']);

        $this->assertIsArray($newContact['addressStreet']);
        $this->assertArrayHasKey('confidential', $newContact['addressStreet']);
        $this->assertArrayHasKey('value', $newContact['addressStreet']);
        $this->assertSame($this->bodyContact['addressStreet'], $newContact['addressStreet']['value']);

        $this->assertIsArray($newContact['addressPostcode']);
        $this->assertArrayHasKey('confidential', $newContact['addressPostcode']);
        $this->assertArrayHasKey('value', $newContact['addressPostcode']);
        $this->assertSame($this->bodyContact['addressPostcode'], $newContact['addressPostcode']['value']);

        $this->assertIsArray($newContact['addressTown']);
        $this->assertArrayHasKey('confidential', $newContact['addressTown']);
        $this->assertArrayHasKey('value', $newContact['addressTown']);
        $this->assertSame($this->bodyContact['addressTown'], $newContact['addressTown']['value']);

        $this->assertIsArray($newContact['addressCountry']);
        $this->assertArrayHasKey('confidential', $newContact['addressCountry']);
        $this->assertArrayHasKey('value', $newContact['addressCountry']);
        $this->assertSame($this->bodyContact['addressCountry'], $newContact['addressCountry']['value']);

    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCannotUpdateContactWithoutUpdateContactsPrivilege(): void
    {
        $this->createNewContact();

        if ($this->hasUpdateContactsPrivilege) {
            $this->removeUsergroupPrivilege('update_contacts');
        }

        $fullRequest = $this->createRequestWithBody('PUT', $this->bodyContact);
        $contactController = new ContactController();
        $response = $contactController->update($fullRequest, new Response(), ['id' => $this->contactId]);
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(403, $response->getStatusCode());
        $this->assertSame('Service forbidden', $responseBody['errors']);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCannotUpdateContactIfIdentifierIsNotInteger(): void
    {
        $this->createNewContact();
        if (!$this->hasUpdateContactsPrivilege) {
            $this->addUsergroupPrivilege('update_contacts');
        }

        $fullRequest = $this->createRequestWithBody('PUT', $this->bodyContact);
        $contactController = new ContactController();
        $response = $contactController->update($fullRequest, new Response(), ['id' => 'notIntegerId']);
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(400, $response->getStatusCode());
        $this->assertSame('Route id is not an integer', $responseBody['errors']);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCannotUpdateContactDoesntExist(): void
    {
        $this->createNewContact();
        if (!$this->hasUpdateContactsPrivilege) {
            $this->addUsergroupPrivilege('update_contacts');
        }

        $fullRequest = $this->createRequestWithBody('PUT', $this->bodyContact);
        $contactController = new ContactController();
        $response = $contactController->update($fullRequest, new Response(), ['id' => $this->contactId + 5000]);
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(400, $response->getStatusCode());
        $this->assertSame('Contact does not exist', $responseBody['errors']);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCannotUpdateContactIfBodyIsEmpty(): void
    {
        $this->createNewContact();
        if (!$this->hasUpdateContactsPrivilege) {
            $this->addUsergroupPrivilege('update_contacts');
        }


        $this->bodyContact = [];

        $fullRequest = $this->createRequestWithBody('PUT', $this->bodyContact);
        $contactController = new ContactController();
        $response = $contactController->update($fullRequest, new Response(), ['id' => $this->contactId]);
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(400, $response->getStatusCode());
        $this->assertSame('Body is not set or empty', $responseBody['errors']);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCannotUpdateContactIfLastnameAndCompanyAreEmpty(): void
    {
        $this->createNewContact();
        if (!$this->hasUpdateContactsPrivilege) {
            $this->addUsergroupPrivilege('update_contacts');
        }

        $this->bodyContact['lastname'] = '';
        $this->bodyContact['company'] = '';

        $fullRequest = $this->createRequestWithBody('PUT', $this->bodyContact);
        $contactController = new ContactController();
        $response = $contactController->update($fullRequest, new Response(), ['id' => $this->contactId]);
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(400, $response->getStatusCode());
        $this->assertSame('Body lastname or company is mandatory', $responseBody['errors']);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCannotUpdateContactIfEmailBadFormat(): void
    {
        $this->createNewContact();
        if (!$this->hasUpdateContactsPrivilege) {
            $this->addUsergroupPrivilege('update_contacts');
        }

        $this->bodyContact['email'] = 'emailtest';

        $fullRequest = $this->createRequestWithBody('PUT', $this->bodyContact);
        $contactController = new ContactController();
        $response = $contactController->update($fullRequest, new Response(), ['id' => $this->contactId]);
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(400, $response->getStatusCode());
        $this->assertSame('Body email is not valid', $responseBody['errors']);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCannotUpdateContactIfPhoneBadFormat(): void
    {
        $this->createNewContact();
        if (!$this->hasUpdateContactsPrivilege) {
            $this->addUsergroupPrivilege('update_contacts');
        }

        $this->bodyContact['phone'] = 'phonetest';

        $fullRequest = $this->createRequestWithBody('PUT', $this->bodyContact);
        $contactController = new ContactController();
        $response = $contactController->update($fullRequest, new Response(), ['id' => $this->contactId]);
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(400, $response->getStatusCode());
        $this->assertSame('Body phone is not valid', $responseBody['errors']);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCannotChangeConfidentialityOfContactWithoutUpdateConfidentialityPrivilege(): void
    {
        $this->bodyContact['isConfidential'] = false;
        $this->createNewContact();
        if (!$this->hasUpdateContactsPrivilege) {
            $this->addUsergroupPrivilege('update_contacts');
        }

        if ($this->hasUpdateConfidentialityPrivilege) {
            $this->removeUsergroupPrivilege('update_confidential_contact_information');
        }

        $this->bodyContact['isConfidential'] = true;

        $fullRequest = $this->createRequestWithBody('PUT', $this->bodyContact);
        $contactController = new ContactController();
        $response = $contactController->update($fullRequest, new Response(), ['id' => $this->contactId]);
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(403, $response->getStatusCode());
        $this->assertSame('You cannot change contact confidentiality', $responseBody['errors']);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCanChangeConfidentialityOfContactWithUpdateConfidentialityPrivilege(): void
    {
        $this->bodyContact['isConfidential'] = false;
        $this->createNewContact();
        if (!$this->hasUpdateContactsPrivilege) {
            $this->addUsergroupPrivilege('update_contacts');
        }

        if (!$this->hasUpdateConfidentialityPrivilege) {
            $this->addUsergroupPrivilege('update_confidential_contact_information');
        }

        $this->bodyContact['isConfidential'] = true;
        $this->bodyContact['lastname'] = "LASTNAME UPDATED";

        $fullRequest = $this->createRequestWithBody('PUT', $this->bodyContact);
        $contactController = new ContactController();
        $response = $contactController->update($fullRequest, new Response(), ['id' => $this->contactId]);
        json_decode((string)$response->getBody(), true);

        $this->assertSame(204, $response->getStatusCode());

        $newContact = $this->getContactDetails();
        $this->assertSame(true, $newContact['isConfidential']);
        $this->assertSame("LASTNAME UPDATED", $newContact['lastname']);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCannotGetListContactsWithoutAdminContactsPrivilege(): void
    {
        $request = $this->createRequestWithBody('GET');
        $contactController = new ContactController();
        $response = $contactController->get($request, new Response());
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(403, $response->getStatusCode());
        $this->assertSame('Service forbidden', $responseBody['errors']);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCanGetListContactsWithAdminContactsPrivilege(): void
    {
        $this->addUsergroupPrivilege('admin_contacts');

        $request = $this->createRequestWithBody('GET');
        $contactController = new ContactController();
        $response = $contactController->get($request, new Response());
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(200, $response->getStatusCode());
        $this->assertArrayHasKey('contacts', $responseBody);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCanGetListContactsWithLimit(): void
    {
        $this->addUsergroupPrivilege('admin_contacts');

        $queryParams = [
            'limit' => 2
        ];

        $request = $this->createRequestWithBody('GET');
        $request = $request->withQueryParams($queryParams);

        $contactController = new ContactController();
        $response = $contactController->get($request, new Response());
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(200, $response->getStatusCode());
        $this->assertArrayHasKey('contacts', $responseBody);
        $this->assertCount(2, $responseBody['contacts']);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCanGetListContactsWithSearchParameter(): void
    {
        $this->addUsergroupPrivilege('admin_contacts');

        $queryParams = [
            'search' => 'PASCONTENT'
        ];

        $request = $this->createRequestWithBody('GET');
        $request = $request->withQueryParams($queryParams);

        $contactController = new ContactController();
        $response = $contactController->get($request, new Response());
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(200, $response->getStatusCode());
        $this->assertArrayHasKey('contacts', $responseBody);
        $this->assertCount(1, $responseBody['contacts']);
        $this->assertSame('PASCONTENT', $responseBody['contacts'][0]['lastname']);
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
        if (!$this->hasCreateContactsPrivilege) {
            $this->addUsergroupPrivilege('create_contacts');
        }

        $fullRequest = $this->createRequestWithBody('POST', $this->bodyContact);
        $contactController = new ContactController();
        $response = $contactController->create($fullRequest, new Response());
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->contactId = $responseBody['id'];
    }

    /**
     * @return array
     * @throws Exception
     */
    private function getContactDetails(): array
    {
        $request = $this->createRequestWithBody('GET');
        $contactController = new ContactController();
        $response = $contactController->getById($request, new Response(), ['id' => $this->contactId]);
        return json_decode((string)$response->getBody(), true);
    }
}
