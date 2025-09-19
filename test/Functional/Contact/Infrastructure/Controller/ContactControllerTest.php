<?php

/**
 * Copyright Maarch since 2008 under license GPLv3.
 * See the LICENSE.txt file in the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Contact Controller Test
 * @author dev@maarch.org
 */

namespace Functional\Contact\Infrastructure\Controller;

use Contact\controllers\ContactController;
use Convert\models\AdrModel;
use Exception;
use Group\models\PrivilegeModel;
use MaarchCourrier\Tests\CourrierTestCase;
use Resource\controllers\ResController;
use SrcCore\http\Response;
use SrcCore\models\DatabaseModel;

class ContactControllerTest extends CourrierTestCase
{
    private static int $idSeqContactBeforeTest = 0;
    private static int $idSeqResourceBeforeTest = 0;
    private static int $idSeqListinstanceBeforeTest = 0;
    private string $currentUserGroup;
    private ?int $contactId = null;
    private bool $hasAdminContactsPrivilege;
    private bool $hasCreateContactsPrivilege;
    private bool $hasUpdateContactsPrivilege;
    private bool $hasUpdateConfidentialityPrivilege;
    private bool $hasViewConfidentialityPrivilege;
    private array $bodyContact = [];
    private ?int $mainResourceId = null;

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
            "communicationMeans"   => null,
            'isConfidential'       => false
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

        $this->assertIsString($newContact['lastname']);
        $this->assertSame($this->bodyContact['lastname'], $newContact['lastname']);

        $this->assertIsString($newContact['firstname']);
        $this->assertSame($this->bodyContact['firstname'], $newContact['firstname']);

        $this->assertIsString($newContact['company']);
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
    public function testCanCreateConfidentialContactWithUpdateConfidentialityPrivilegeNewBodyFormat(): void
    {
        $newBodyContact = [
            "customFields"         => [],
            "externalId"           => [],
            "company"              => "Nouvelle organisation",
            "firstname"            => "Prénom",
            "lastname"             => "NOMCONTACT",
            "email"                => [
                "value"        => "email@test.fr",
                "confidential" => true
            ],
            "phone"                => [
                "value"        => "0612345678",
                "confidential" => true
            ],
            "addressAdditional1"   => [
                "value"        => "Immeuble 2",
                "confidential" => true
            ],
            "addressNumber"        => [
                "value"        => "12",
                "confidential" => true
            ],
            "addressStreet"        => [
                "value"        => "AVENUE DE LA REPUBLIQUE",
                "confidential" => true
            ],
            "addressPostcode"      => [
                "value"        => "75011",
                "confidential" => true
            ],
            "addressTown"          => [
                "value"        => "PARIS 11E ARRONDISSEMENT",
                "confidential" => true
            ],
            "addressCountry"       => [
                "value"        => "FRANCE",
                "confidential" => true
            ],
            "correspondentsGroups" => null,
            "communicationMeans"   => null,
            'isConfidential'       => true
        ];
        if (!$this->hasCreateContactsPrivilege) {
            $this->addUsergroupPrivilege('create_contacts');
        }

        if (!$this->hasUpdateConfidentialityPrivilege) {
            $this->addUsergroupPrivilege('update_confidential_contact_information');
        }
        if (!$this->hasViewConfidentialityPrivilege) {
            $this->addUsergroupPrivilege('view_confidential_contact_information');
        }

        $fullRequest = $this->createRequestWithBody('POST', $newBodyContact);
        $contactController = new ContactController();
        $response = $contactController->create($fullRequest, new Response());
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(200, $response->getStatusCode());
        $this->assertArrayHasKey('id', $responseBody);
        $this->assertIsInt($responseBody['id']);

        $this->contactId = $responseBody['id'];

        $newContact = $this->getContactDetails();
        $this->assertSame(true, $newContact['isConfidential']);
        $this->assertSame($newBodyContact['lastname'], $newContact['lastname']);
        $this->assertSame($newBodyContact['firstname'], $newContact['firstname']);
        $this->assertSame($newBodyContact['company'], $newContact['company']);

        $this->assertIsArray($newContact['email']);
        $this->assertArrayHasKey('confidential', $newContact['email']);
        $this->assertArrayHasKey('value', $newContact['email']);
        $this->assertSame($newBodyContact['email']['value'], $newContact['email']['value']);

        $this->assertIsArray($newContact['phone']);
        $this->assertArrayHasKey('confidential', $newContact['phone']);
        $this->assertArrayHasKey('value', $newContact['phone']);
        $this->assertSame($newBodyContact['phone']['value'], $newContact['phone']['value']);

        $this->assertIsArray($newContact['addressAdditional1']);
        $this->assertArrayHasKey('confidential', $newContact['addressAdditional1']);
        $this->assertArrayHasKey('value', $newContact['addressAdditional1']);
        $this->assertSame($newBodyContact['addressAdditional1']['value'], $newContact['addressAdditional1']['value']);

        $this->assertIsArray($newContact['addressNumber']);
        $this->assertArrayHasKey('confidential', $newContact['addressNumber']);
        $this->assertArrayHasKey('value', $newContact['addressNumber']);
        $this->assertSame($newBodyContact['addressNumber']['value'], $newContact['addressNumber']['value']);

        $this->assertIsArray($newContact['addressStreet']);
        $this->assertArrayHasKey('confidential', $newContact['addressStreet']);
        $this->assertArrayHasKey('value', $newContact['addressStreet']);
        $this->assertSame($newBodyContact['addressStreet']['value'], $newContact['addressStreet']['value']);

        $this->assertIsArray($newContact['addressPostcode']);
        $this->assertArrayHasKey('confidential', $newContact['addressPostcode']);
        $this->assertArrayHasKey('value', $newContact['addressPostcode']);
        $this->assertSame($newBodyContact['addressPostcode']['value'], $newContact['addressPostcode']['value']);

        $this->assertIsArray($newContact['addressTown']);
        $this->assertArrayHasKey('confidential', $newContact['addressTown']);
        $this->assertArrayHasKey('value', $newContact['addressTown']);
        $this->assertSame($newBodyContact['addressTown']['value'], $newContact['addressTown']['value']);

        $this->assertIsArray($newContact['addressCountry']);
        $this->assertArrayHasKey('confidential', $newContact['addressCountry']);
        $this->assertArrayHasKey('value', $newContact['addressCountry']);
        $this->assertSame($newBodyContact['addressCountry']['value'], $newContact['addressCountry']['value']);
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
        $this->assertSame('Bad format for personal informations fields in body', $responseBody['errors']);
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
        $this->assertSame('Bad format for personal informations fields in body', $responseBody['errors']);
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
        $this->assertSame('Bad format for personal informations fields in body', $responseBody['errors']);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCannotUpdateConfidentialContactWithOldBodyFormatAndWithoutViewConfidentialityPrivilege(): void
    {
        $this->bodyContact['isConfidential'] = true;
        $this->createNewContact();
        if (!$this->hasUpdateContactsPrivilege) {
            $this->addUsergroupPrivilege('update_contacts');
        }
        if ($this->hasViewConfidentialityPrivilege) {
            $this->removeUsergroupPrivilege('view_confidential_contact_information');
        }

        $this->bodyContact['lastname'] = "LASTNAME UPDATED";

        $fullRequest = $this->createRequestWithBody('PUT', $this->bodyContact);
        $contactController = new ContactController();
        $response = $contactController->update($fullRequest, new Response(), ['id' => $this->contactId]);
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(400, $response->getStatusCode());
        $this->assertSame('Bad format for personal informations fields in body', $responseBody['errors']);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCannotUpdateConfidentialContactPersonalFieldsWithoutViewConfidentialityPrivilege(): void
    {
        $this->bodyContact['isConfidential'] = true;
        $this->createNewContact();
        if (!$this->hasUpdateContactsPrivilege) {
            $this->addUsergroupPrivilege('update_contacts');
        }
        if ($this->hasViewConfidentialityPrivilege) {
            $this->removeUsergroupPrivilege('view_confidential_contact_information');
        }

        $this->bodyContact = $this->getContactDetails();

        $this->bodyContact['email'] = [
            'confidential' => true
        ];

        $fullRequest = $this->createRequestWithBody('PUT', $this->bodyContact);
        $contactController = new ContactController();
        $response = $contactController->update($fullRequest, new Response(), ['id' => $this->contactId]);
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(403, $response->getStatusCode());
        $this->assertSame(
            'Forbidden to update personal informations fields for this contact',
            $responseBody['errors']
        );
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

        if (!$this->hasViewConfidentialityPrivilege) {
            $this->addUsergroupPrivilege('view_confidential_contact_information');
        }

        if ($this->hasUpdateConfidentialityPrivilege) {
            $this->removeUsergroupPrivilege('update_confidential_contact_information');
        }

        $this->bodyContact = $this->getContactDetails();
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

        $this->addUsergroupPrivilege('view_confidential_contact_information');
        $this->addUsergroupPrivilege('update_confidential_contact_information');

        $this->bodyContact = $this->getContactDetails();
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
     * @return void
     * @throws Exception
     */
    public function testCannotAccessPersonalFieldsValuesOfConfidentialContactWithoutPrivileges(): void
    {
        $this->bodyContact['isConfidential'] = true;
        $this->createNewContact();

        $this->removeUsergroupPrivilege('update_confidential_contact_information');
        if ($this->hasViewConfidentialityPrivilege) {
            $this->removeUsergroupPrivilege('view_confidential_contact_information');
        }

        $request = $this->createRequestWithBody('GET');
        $contactController = new ContactController();
        $response = $contactController->getById($request, new Response(), ['id' => $this->contactId]);
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(200, $response->getStatusCode());

        $this->assertIsString($responseBody['firstname']);
        $this->assertSame($this->bodyContact['firstname'], $responseBody['firstname']);
        $this->assertIsString($responseBody['lastname']);
        $this->assertSame($this->bodyContact['lastname'], $responseBody['lastname']);
        $this->assertIsString($responseBody['company']);
        $this->assertSame($this->bodyContact['company'], $responseBody['company']);

        $this->assertIsArray($responseBody['email']);
        $this->assertArrayHasKey('confidential', $responseBody['email']);
        $this->assertTrue($responseBody['email']['confidential']);
        $this->assertArrayNotHasKey('value', $responseBody['email']);

        $this->assertIsArray($responseBody['phone']);
        $this->assertArrayHasKey('confidential', $responseBody['phone']);
        $this->assertTrue($responseBody['phone']['confidential']);
        $this->assertArrayNotHasKey('value', $responseBody['phone']);

        $this->assertIsArray($responseBody['addressAdditional1']);
        $this->assertArrayHasKey('confidential', $responseBody['addressAdditional1']);
        $this->assertTrue($responseBody['addressAdditional1']['confidential']);
        $this->assertArrayNotHasKey('value', $responseBody['addressAdditional1']);

        $this->assertIsArray($responseBody['addressAdditional2']);
        $this->assertArrayHasKey('confidential', $responseBody['addressAdditional2']);
        $this->assertTrue($responseBody['addressAdditional2']['confidential']);
        $this->assertArrayNotHasKey('value', $responseBody['addressAdditional2']);

        $this->assertIsArray($responseBody['addressNumber']);
        $this->assertArrayHasKey('confidential', $responseBody['addressNumber']);
        $this->assertTrue($responseBody['addressNumber']['confidential']);
        $this->assertArrayNotHasKey('value', $responseBody['addressNumber']);

        $this->assertIsArray($responseBody['addressStreet']);
        $this->assertArrayHasKey('confidential', $responseBody['addressStreet']);
        $this->assertTrue($responseBody['addressStreet']['confidential']);
        $this->assertArrayNotHasKey('value', $responseBody['addressStreet']);

        $this->assertIsArray($responseBody['addressPostcode']);
        $this->assertArrayHasKey('confidential', $responseBody['addressPostcode']);
        $this->assertTrue($responseBody['addressPostcode']['confidential']);
        $this->assertArrayNotHasKey('value', $responseBody['addressPostcode']);

        $this->assertIsArray($responseBody['addressTown']);
        $this->assertArrayHasKey('confidential', $responseBody['addressTown']);
        $this->assertTrue($responseBody['addressTown']['confidential']);
        $this->assertArrayNotHasKey('value', $responseBody['addressTown']);

        $this->assertIsArray($responseBody['addressCountry']);
        $this->assertArrayHasKey('confidential', $responseBody['addressCountry']);
        $this->assertTrue($responseBody['addressCountry']['confidential']);
        $this->assertArrayNotHasKey('value', $responseBody['addressCountry']);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCanAccessPersonalFieldsValuesOfNonConfidentialContactWithoutPrivileges(): void
    {
        $this->bodyContact['isConfidential'] = false;
        $this->createNewContact();

        $this->removeUsergroupPrivilege('update_confidential_contact_information');

        $request = $this->createRequestWithBody('GET');
        $contactController = new ContactController();
        $response = $contactController->getById($request, new Response(), ['id' => $this->contactId]);
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(200, $response->getStatusCode());

        $this->assertIsString($responseBody['firstname']);
        $this->assertSame($this->bodyContact['firstname'], $responseBody['firstname']);
        $this->assertIsString($responseBody['lastname']);
        $this->assertSame($this->bodyContact['lastname'], $responseBody['lastname']);
        $this->assertIsString($responseBody['company']);
        $this->assertSame($this->bodyContact['company'], $responseBody['company']);

        $this->assertIsArray($responseBody['email']);
        $this->assertArrayHasKey('confidential', $responseBody['email']);
        $this->assertFalse($responseBody['email']['confidential']);
        $this->assertArrayHasKey('value', $responseBody['email']);
        $this->assertSame($this->bodyContact['email'], $responseBody['email']['value']);

        $this->assertIsArray($responseBody['phone']);
        $this->assertArrayHasKey('confidential', $responseBody['phone']);
        $this->assertFalse($responseBody['phone']['confidential']);
        $this->assertArrayHasKey('value', $responseBody['phone']);
        $this->assertSame($this->bodyContact['phone'], $responseBody['phone']['value']);

        $this->assertIsArray($responseBody['addressAdditional1']);
        $this->assertArrayHasKey('confidential', $responseBody['addressAdditional1']);
        $this->assertFalse($responseBody['addressAdditional1']['confidential']);
        $this->assertArrayHasKey('value', $responseBody['addressAdditional1']);
        $this->assertSame($this->bodyContact['addressAdditional1'], $responseBody['addressAdditional1']['value']);

        $this->assertIsArray($responseBody['addressNumber']);
        $this->assertArrayHasKey('confidential', $responseBody['addressNumber']);
        $this->assertFalse($responseBody['addressNumber']['confidential']);
        $this->assertArrayHasKey('value', $responseBody['addressNumber']);
        $this->assertSame($this->bodyContact['addressNumber'], $responseBody['addressNumber']['value']);

        $this->assertIsArray($responseBody['addressStreet']);
        $this->assertArrayHasKey('confidential', $responseBody['addressStreet']);
        $this->assertFalse($responseBody['addressStreet']['confidential']);
        $this->assertArrayHasKey('value', $responseBody['addressStreet']);
        $this->assertSame($this->bodyContact['addressStreet'], $responseBody['addressStreet']['value']);

        $this->assertIsArray($responseBody['addressPostcode']);
        $this->assertArrayHasKey('confidential', $responseBody['addressPostcode']);
        $this->assertFalse($responseBody['addressPostcode']['confidential']);
        $this->assertArrayHasKey('value', $responseBody['addressPostcode']);
        $this->assertSame($this->bodyContact['addressPostcode'], $responseBody['addressPostcode']['value']);

        $this->assertIsArray($responseBody['addressTown']);
        $this->assertArrayHasKey('confidential', $responseBody['addressTown']);
        $this->assertFalse($responseBody['addressTown']['confidential']);
        $this->assertArrayHasKey('value', $responseBody['addressTown']);
        $this->assertSame($this->bodyContact['addressTown'], $responseBody['addressTown']['value']);

        $this->assertIsArray($responseBody['addressCountry']);
        $this->assertArrayHasKey('confidential', $responseBody['addressCountry']);
        $this->assertFalse($responseBody['addressCountry']['confidential']);
        $this->assertArrayHasKey('value', $responseBody['addressCountry']);
        $this->assertSame($this->bodyContact['addressCountry'], $responseBody['addressCountry']['value']);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCanAccessPersonalFieldsValuesOfConfidentialContactWithPrivileges(): void
    {
        $this->bodyContact['isConfidential'] = true;
        $this->createNewContact();

        $this->removeUsergroupPrivilege('update_confidential_contact_information');
        if (!$this->hasViewConfidentialityPrivilege) {
            $this->addUsergroupPrivilege('view_confidential_contact_information');
        }

        $request = $this->createRequestWithBody('GET');
        $contactController = new ContactController();
        $response = $contactController->getById($request, new Response(), ['id' => $this->contactId]);
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(200, $response->getStatusCode());

        $this->assertIsString($responseBody['firstname']);
        $this->assertSame($this->bodyContact['firstname'], $responseBody['firstname']);
        $this->assertIsString($responseBody['lastname']);
        $this->assertSame($this->bodyContact['lastname'], $responseBody['lastname']);
        $this->assertIsString($responseBody['company']);
        $this->assertSame($this->bodyContact['company'], $responseBody['company']);

        $this->assertIsArray($responseBody['email']);
        $this->assertArrayHasKey('confidential', $responseBody['email']);
        $this->assertTrue($responseBody['email']['confidential']);
        $this->assertArrayHasKey('value', $responseBody['email']);
        $this->assertSame($this->bodyContact['email'], $responseBody['email']['value']);

        $this->assertIsArray($responseBody['phone']);
        $this->assertArrayHasKey('confidential', $responseBody['phone']);
        $this->assertTrue($responseBody['phone']['confidential']);
        $this->assertArrayHasKey('value', $responseBody['phone']);
        $this->assertSame($this->bodyContact['phone'], $responseBody['phone']['value']);

        $this->assertIsArray($responseBody['addressAdditional1']);
        $this->assertArrayHasKey('confidential', $responseBody['addressAdditional1']);
        $this->assertTrue($responseBody['addressAdditional1']['confidential']);
        $this->assertArrayHasKey('value', $responseBody['addressAdditional1']);
        $this->assertSame($this->bodyContact['addressAdditional1'], $responseBody['addressAdditional1']['value']);

        $this->assertIsArray($responseBody['addressNumber']);
        $this->assertArrayHasKey('confidential', $responseBody['addressNumber']);
        $this->assertTrue($responseBody['addressNumber']['confidential']);
        $this->assertArrayHasKey('value', $responseBody['addressNumber']);
        $this->assertSame($this->bodyContact['addressNumber'], $responseBody['addressNumber']['value']);

        $this->assertIsArray($responseBody['addressStreet']);
        $this->assertArrayHasKey('confidential', $responseBody['addressStreet']);
        $this->assertTrue($responseBody['addressStreet']['confidential']);
        $this->assertArrayHasKey('value', $responseBody['addressStreet']);
        $this->assertSame($this->bodyContact['addressStreet'], $responseBody['addressStreet']['value']);

        $this->assertIsArray($responseBody['addressPostcode']);
        $this->assertArrayHasKey('confidential', $responseBody['addressPostcode']);
        $this->assertTrue($responseBody['addressPostcode']['confidential']);
        $this->assertArrayHasKey('value', $responseBody['addressPostcode']);
        $this->assertSame($this->bodyContact['addressPostcode'], $responseBody['addressPostcode']['value']);

        $this->assertIsArray($responseBody['addressTown']);
        $this->assertArrayHasKey('confidential', $responseBody['addressTown']);
        $this->assertTrue($responseBody['addressTown']['confidential']);
        $this->assertArrayHasKey('value', $responseBody['addressTown']);
        $this->assertSame($this->bodyContact['addressTown'], $responseBody['addressTown']['value']);

        $this->assertIsArray($responseBody['addressCountry']);
        $this->assertArrayHasKey('confidential', $responseBody['addressCountry']);
        $this->assertTrue($responseBody['addressCountry']['confidential']);
        $this->assertArrayHasKey('value', $responseBody['addressCountry']);
        $this->assertSame($this->bodyContact['addressCountry'], $responseBody['addressCountry']['value']);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCannotGetContactsByResIdIfDocumentOufOfPerimeter(): void
    {
        $this->createNewContact();
        $this->createMainResource();

        $this->connectAsUser('ttong');

        $request = $this->createRequestWithBody('GET');
        $contactController = new ContactController();
        $response = $contactController->getByResId($request, new Response(), ['id' => $this->mainResourceId]);
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(403, $response->getStatusCode());
        $this->assertSame('Document out of perimeter', $responseBody['errors']);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCannotAccessPersonalFieldsValuesOfConfidentialContactByResIdWithoutPrivileges(): void
    {
        $this->bodyContact['isConfidential'] = true;
        $this->createNewContact();
        $this->createMainResource();

        $this->removeUsergroupPrivilege('update_confidential_contact_information');
        if ($this->hasViewConfidentialityPrivilege) {
            $this->removeUsergroupPrivilege('view_confidential_contact_information');
        }

        $queryParams = [
            'type' => 'senders'
        ];

        $request = $this->createRequestWithBody('GET');
        $request = $request->withQueryParams($queryParams);

        $contactController = new ContactController();
        $response = $contactController->getByResId($request, new Response(), ['resId' => $this->mainResourceId]);
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(200, $response->getStatusCode());

        $this->assertIsArray($responseBody['contacts']);
        $docContact = $responseBody['contacts'][0];

        if (isset($docContact['firstname'])) {
            $this->assertIsString($docContact['firstname']);
            $this->assertSame($this->bodyContact['firstname'], $docContact['firstname']);
        } else {
            $this->assertNull($docContact['firstname']);
        }

        if (isset($docContact['lastname'])) {
            $this->assertIsString($docContact['lastname']);
            $this->assertSame($this->bodyContact['lastname'], $docContact['lastname']);
        } else {
            $this->assertNull($docContact['lastname']);
        }

        if (isset($docContact['company'])) {
            $this->assertIsString($docContact['company']);
            $this->assertSame($this->bodyContact['company'], $docContact['company']);
        } else {
            $this->assertNull($docContact['company']);
        }

        if (isset($docContact['email'])) {
            $this->assertIsArray($docContact['email']);
            $this->assertArrayHasKey('confidential', $docContact['email']);
            $this->assertTrue($docContact['email']['confidential']);
            $this->assertArrayNotHasKey('value', $docContact['email']);
        } else {
            $this->assertFalse(isset($responseBody['email']));
        }

        if (isset($docContact['phone'])) {
            $this->assertIsArray($docContact['phone']);
            $this->assertArrayHasKey('confidential', $docContact['phone']);
            $this->assertTrue($docContact['email']['confidential']);
            $this->assertArrayNotHasKey('value', $docContact['phone']);
        } else {
            $this->assertFalse(isset($responseBody['phone']));
        }

        if (isset($docContact['addressAdditional1'])) {
            $this->assertIsArray($docContact['addressAdditional1']);
            $this->assertArrayHasKey('confidential', $docContact['addressAdditional1']);
            $this->assertTrue($docContact['email']['confidential']);
            $this->assertArrayNotHasKey('value', $docContact['addressAdditional1']);
        } else {
            $this->assertFalse(isset($responseBody['addressAdditional1']));
        }

        if (isset($docContact['addressAdditional2'])) {
            $this->assertIsArray($docContact['addressAdditional2']);
            $this->assertArrayHasKey('confidential', $docContact['addressAdditional2']);
            $this->assertTrue($docContact['email']['confidential']);
            $this->assertArrayNotHasKey('value', $docContact['addressAdditional2']);
        } else {
            $this->assertFalse(isset($responseBody['addressAdditional2']));
        }

        if (isset($docContact['addressNumber'])) {
            $this->assertIsArray($docContact['addressNumber']);
            $this->assertArrayHasKey('confidential', $docContact['addressNumber']);
            $this->assertTrue($docContact['email']['confidential']);
            $this->assertArrayNotHasKey('value', $docContact['addressNumber']);
        } else {
            $this->assertFalse(isset($responseBody['addressNumber']));
        }

        if (isset($docContact['addressStreet'])) {
            $this->assertIsArray($docContact['addressStreet']);
            $this->assertArrayHasKey('confidential', $docContact['addressStreet']);
            $this->assertTrue($docContact['email']['confidential']);
            $this->assertArrayNotHasKey('value', $docContact['addressStreet']);
        } else {
            $this->assertFalse(isset($responseBody['addressStreet']));
        }

        if (isset($docContact['addressPostcode'])) {
            $this->assertIsArray($docContact['addressPostcode']);
            $this->assertArrayHasKey('confidential', $docContact['addressPostcode']);
            $this->assertTrue($docContact['email']['confidential']);
            $this->assertArrayNotHasKey('value', $docContact['addressPostcode']);
        } else {
            $this->assertFalse(isset($responseBody['addressPostcode']));
        }

        if (isset($docContact['addressTown'])) {
            $this->assertIsArray($docContact['addressTown']);
            $this->assertArrayHasKey('confidential', $docContact['addressTown']);
            $this->assertTrue($docContact['email']['confidential']);
            $this->assertArrayNotHasKey('value', $docContact['addressTown']);
        } else {
            $this->assertFalse(isset($responseBody['addressTown']));
        }

        if (isset($docContact['addressCountry'])) {
            $this->assertIsArray($docContact['addressCountry']);
            $this->assertArrayHasKey('confidential', $docContact['addressCountry']);
            $this->assertTrue($docContact['email']['confidential']);
            $this->assertArrayNotHasKey('value', $docContact['addressCountry']);
        } else {
            $this->assertFalse(isset($responseBody['addressCountry']));
        }
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCanAccessPersonalFieldsValuesOfNonConfidentialContactByResIdWithoutPrivileges(): void
    {
        $this->bodyContact['isConfidential'] = false;
        $this->createNewContact();
        $this->createMainResource();

        $this->removeUsergroupPrivilege('update_confidential_contact_information');
        if ($this->hasViewConfidentialityPrivilege) {
            $this->removeUsergroupPrivilege('view_confidential_contact_information');
        }

        $queryParams = [
            'type' => 'senders'
        ];

        $request = $this->createRequestWithBody('GET');
        $request = $request->withQueryParams($queryParams);

        $contactController = new ContactController();
        $response = $contactController->getByResId($request, new Response(), ['resId' => $this->mainResourceId]);
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(200, $response->getStatusCode());

        $this->assertIsArray($responseBody['contacts']);
        $docContact = $responseBody['contacts'][0];

        $this->assertIsString($docContact['firstname']);
        $this->assertSame($this->bodyContact['firstname'], $docContact['firstname']);
        $this->assertIsString($docContact['lastname']);
        $this->assertSame($this->bodyContact['lastname'], $docContact['lastname']);
        $this->assertIsString($docContact['company']);
        $this->assertSame($this->bodyContact['company'], $docContact['company']);

        $this->assertIsArray($docContact['email']);
        $this->assertArrayHasKey('confidential', $docContact['email']);
        $this->assertFalse($docContact['email']['confidential']);
        $this->assertArrayHasKey('value', $docContact['email']);
        $this->assertSame($this->bodyContact['email'], $docContact['email']['value']);

        $this->assertIsArray($docContact['phone']);
        $this->assertArrayHasKey('confidential', $docContact['phone']);
        $this->assertFalse($docContact['phone']['confidential']);
        $this->assertArrayHasKey('value', $docContact['phone']);
        $this->assertSame($this->bodyContact['phone'], $docContact['phone']['value']);

        $this->assertIsArray($docContact['addressAdditional1']);
        $this->assertArrayHasKey('confidential', $docContact['addressAdditional1']);
        $this->assertFalse($docContact['addressAdditional1']['confidential']);
        $this->assertArrayHasKey('value', $docContact['addressAdditional1']);
        $this->assertSame($this->bodyContact['addressAdditional1'], $docContact['addressAdditional1']['value']);

        $this->assertIsArray($docContact['addressNumber']);
        $this->assertArrayHasKey('confidential', $docContact['addressNumber']);
        $this->assertFalse($docContact['addressNumber']['confidential']);
        $this->assertArrayHasKey('value', $docContact['addressNumber']);
        $this->assertSame($this->bodyContact['addressNumber'], $docContact['addressNumber']['value']);

        $this->assertIsArray($docContact['addressStreet']);
        $this->assertArrayHasKey('confidential', $docContact['addressStreet']);
        $this->assertFalse($docContact['addressStreet']['confidential']);
        $this->assertArrayHasKey('value', $docContact['addressStreet']);
        $this->assertSame($this->bodyContact['addressStreet'], $docContact['addressStreet']['value']);

        $this->assertIsArray($docContact['addressPostcode']);
        $this->assertArrayHasKey('confidential', $docContact['addressPostcode']);
        $this->assertFalse($docContact['addressPostcode']['confidential']);
        $this->assertArrayHasKey('value', $docContact['addressPostcode']);
        $this->assertSame($this->bodyContact['addressPostcode'], $docContact['addressPostcode']['value']);

        $this->assertIsArray($docContact['addressTown']);
        $this->assertArrayHasKey('confidential', $docContact['addressTown']);
        $this->assertFalse($docContact['addressTown']['confidential']);
        $this->assertArrayHasKey('value', $docContact['addressTown']);
        $this->assertSame($this->bodyContact['addressTown'], $docContact['addressTown']['value']);

        $this->assertIsArray($docContact['addressCountry']);
        $this->assertArrayHasKey('confidential', $docContact['addressCountry']);
        $this->assertFalse($docContact['addressCountry']['confidential']);
        $this->assertArrayHasKey('value', $docContact['addressCountry']);
        $this->assertSame($this->bodyContact['addressCountry'], $docContact['addressCountry']['value']);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCanAccessPersonalFieldsValuesOfConfidentialContactByResIdWithPrivileges(): void
    {
        $this->bodyContact['isConfidential'] = true;
        $this->createNewContact();
        $this->createMainResource();

        $this->removeUsergroupPrivilege('update_confidential_contact_information');
        if (!$this->hasViewConfidentialityPrivilege) {
            $this->addUsergroupPrivilege('view_confidential_contact_information');
        }

        $queryParams = [
            'type' => 'senders'
        ];

        $request = $this->createRequestWithBody('GET');
        $request = $request->withQueryParams($queryParams);

        $contactController = new ContactController();
        $response = $contactController->getByResId($request, new Response(), ['resId' => $this->mainResourceId]);
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(200, $response->getStatusCode());

        $this->assertIsArray($responseBody['contacts']);
        $docContact = $responseBody['contacts'][0];

        if (isset($docContact['firstname'])) {
            $this->assertIsString($docContact['firstname']);
            $this->assertSame($this->bodyContact['firstname'], $docContact['firstname']);
        } else {
            $this->assertNull($docContact['firstname']);
        }

        if (isset($docContact['lastname'])) {
            $this->assertIsString($docContact['lastname']);
            $this->assertSame($this->bodyContact['lastname'], $docContact['lastname']);
        } else {
            $this->assertNull($docContact['lastname']);
        }

        if (isset($docContact['company'])) {
            $this->assertIsString($docContact['company']);
            $this->assertSame($this->bodyContact['company'], $docContact['company']);
        } else {
            $this->assertNull($docContact['company']);
        }

        if (isset($docContact['email'])) {
            $this->assertIsArray($docContact['email']);
            $this->assertSame($this->bodyContact['email'], $docContact['email']['value']);
        } else {
            $this->assertNull($docContact['email']);
        }

        if (isset($docContact['phone'])) {
            $this->assertIsArray($docContact['phone']);
            $this->assertSame($this->bodyContact['phone'], $docContact['phone']['value']);
        } else {
            $this->assertNull($docContact['phone']);
        }

        if (isset($docContact['addressAdditional1'])) {
            $this->assertIsArray($docContact['addressAdditional1']);
            $this->assertSame($this->bodyContact['addressAdditional1'], $docContact['addressAdditional1']['value']);
        } else {
            $this->assertNull($docContact['addressAdditional1']);
        }

        if (isset($docContact['addressAdditional2'])) {
            $this->assertIsArray($docContact['addressAdditional2']);
            $this->assertSame($this->bodyContact['addressAdditional2'], $docContact['addressAdditional2']['value']);
        } else {
            $this->assertNull($docContact['addressAdditional2']);
        }

        if (isset($docContact['addressNumber'])) {
            $this->assertIsArray($docContact['addressNumber']);
            $this->assertSame($this->bodyContact['addressNumber'], $docContact['addressNumber']['value']);
        } else {
            $this->assertNull($docContact['addressNumber']);
        }

        if (isset($docContact['addressStreet'])) {
            $this->assertIsArray($docContact['addressStreet']);
            $this->assertSame($this->bodyContact['addressStreet'], $docContact['addressStreet']['value']);
        } else {
            $this->assertNull($docContact['addressStreet']);
        }

        if (isset($docContact['addressPostcode'])) {
            $this->assertIsArray($docContact['addressPostcode']);
            $this->assertSame($this->bodyContact['addressPostcode'], $docContact['addressPostcode']['value']);
        } else {
            $this->assertNull($docContact['addressPostcode']);
        }

        if (isset($docContact['addressTown'])) {
            $this->assertIsArray($docContact['addressTown']);
            $this->assertSame($this->bodyContact['addressTown'], $docContact['addressTown']['value']);
        } else {
            $this->assertNull($docContact['addressTown']);
        }

        if (isset($docContact['addressCountry'])) {
            $this->assertIsArray($docContact['addressCountry']);
            $this->assertSame($this->bodyContact['addressCountry'], $docContact['addressCountry']['value']);
        } else {
            $this->assertNull($docContact['addressCountry']);
        }
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCanGetLightFormattedConfidentialContactWithoutViewPrivilege(): void
    {
        $this->bodyContact['isConfidential'] = true;
        $this->createNewContact();

        $this->removeUsergroupPrivilege('update_confidential_contact_information');
        if ($this->hasViewConfidentialityPrivilege) {
            $this->removeUsergroupPrivilege('view_confidential_contact_information');
        }

        $request = $this->createRequestWithBody('GET');
        $contactController = new ContactController();
        $response = $contactController->getLightFormattedContact(
            $request,
            new Response(),
            ['id' => $this->contactId, 'type' => 'contact']
        );
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(200, $response->getStatusCode());

        $this->assertIsArray($responseBody['contact']);

        $contact = $responseBody['contact'];

        $this->assertIsString($contact['firstname']);
        $this->assertSame($this->bodyContact['firstname'], $contact['firstname']);
        $this->assertIsString($contact['lastname']);
        $this->assertSame($this->bodyContact['lastname'], $contact['lastname']);
        $this->assertIsString($contact['company']);
        $this->assertSame($this->bodyContact['company'], $contact['company']);


        $this->assertIsArray($contact['addressNumber']);
        $this->assertArrayHasKey('confidential', $contact['addressNumber']);
        $this->assertTrue($contact['addressNumber']['confidential']);
        $this->assertArrayNotHasKey('value', $contact['addressNumber']);

        $this->assertIsArray($contact['addressStreet']);
        $this->assertArrayHasKey('confidential', $contact['addressStreet']);
        $this->assertTrue($contact['addressStreet']['confidential']);
        $this->assertArrayNotHasKey('value', $contact['addressStreet']);

        $this->assertIsArray($contact['addressPostcode']);
        $this->assertArrayHasKey('confidential', $contact['addressPostcode']);
        $this->assertTrue($contact['addressPostcode']['confidential']);
        $this->assertArrayNotHasKey('value', $contact['addressPostcode']);

        $this->assertIsArray($contact['addressTown']);
        $this->assertArrayHasKey('confidential', $contact['addressTown']);
        $this->assertTrue($contact['addressTown']['confidential']);
        $this->assertArrayNotHasKey('value', $contact['addressTown']);

        $this->assertIsArray($contact['addressCountry']);
        $this->assertArrayHasKey('confidential', $contact['addressCountry']);
        $this->assertTrue($contact['addressCountry']['confidential']);
        $this->assertArrayNotHasKey('value', $contact['addressCountry']);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCanGetLightFormattedNonConfidentialContactWithoutViewPrivilege(): void
    {
        $this->bodyContact['isConfidential'] = false;
        $this->createNewContact();

        $this->removeUsergroupPrivilege('update_confidential_contact_information');
        if ($this->hasViewConfidentialityPrivilege) {
            $this->removeUsergroupPrivilege('view_confidential_contact_information');
        }

        $request = $this->createRequestWithBody('GET');
        $contactController = new ContactController();
        $response = $contactController->getLightFormattedContact(
            $request,
            new Response(),
            ['id' => $this->contactId, 'type' => 'contact']
        );
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(200, $response->getStatusCode());

        $this->assertIsArray($responseBody['contact']);

        $contact = $responseBody['contact'];

        $this->assertIsString($contact['firstname']);
        $this->assertSame($this->bodyContact['firstname'], $contact['firstname']);
        $this->assertIsString($contact['lastname']);
        $this->assertSame($this->bodyContact['lastname'], $contact['lastname']);
        $this->assertIsString($contact['company']);
        $this->assertSame($this->bodyContact['company'], $contact['company']);

        $this->assertIsArray($contact['addressNumber']);
        $this->assertArrayHasKey('confidential', $contact['addressNumber']);
        $this->assertFalse($contact['addressNumber']['confidential']);
        $this->assertArrayHasKey('value', $contact['addressNumber']);
        $this->assertSame($this->bodyContact['addressNumber'], $contact['addressNumber']['value']);

        $this->assertIsArray($contact['addressStreet']);
        $this->assertArrayHasKey('confidential', $contact['addressStreet']);
        $this->assertFalse($contact['addressStreet']['confidential']);
        $this->assertArrayHasKey('value', $contact['addressStreet']);
        $this->assertSame($this->bodyContact['addressStreet'], $contact['addressStreet']['value']);

        $this->assertIsArray($contact['addressPostcode']);
        $this->assertArrayHasKey('confidential', $contact['addressPostcode']);
        $this->assertFalse($contact['addressPostcode']['confidential']);
        $this->assertArrayHasKey('value', $contact['addressPostcode']);
        $this->assertSame($this->bodyContact['addressPostcode'], $contact['addressPostcode']['value']);

        $this->assertIsArray($contact['addressTown']);
        $this->assertArrayHasKey('confidential', $contact['addressTown']);
        $this->assertFalse($contact['addressTown']['confidential']);
        $this->assertArrayHasKey('value', $contact['addressTown']);
        $this->assertSame($this->bodyContact['addressTown'], $contact['addressTown']['value']);

        $this->assertIsArray($contact['addressCountry']);
        $this->assertArrayHasKey('confidential', $contact['addressCountry']);
        $this->assertFalse($contact['addressCountry']['confidential']);
        $this->assertArrayHasKey('value', $contact['addressCountry']);
        $this->assertSame($this->bodyContact['addressCountry'], $contact['addressCountry']['value']);
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCanGetLightFormattedConfidentialContactWithViewPrivilege(): void
    {
        $this->bodyContact['isConfidential'] = true;
        $this->createNewContact();

        $this->removeUsergroupPrivilege('update_confidential_contact_information');
        if (!$this->hasViewConfidentialityPrivilege) {
            $this->addUsergroupPrivilege('view_confidential_contact_information');
        }

        $request = $this->createRequestWithBody('GET');
        $contactController = new ContactController();
        $response = $contactController->getLightFormattedContact(
            $request,
            new Response(),
            ['id' => $this->contactId, 'type' => 'contact']
        );
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(200, $response->getStatusCode());

        $this->assertIsArray($responseBody['contact']);

        $contact = $responseBody['contact'];

        $this->assertIsString($contact['firstname']);
        $this->assertSame($this->bodyContact['firstname'], $contact['firstname']);
        $this->assertIsString($contact['lastname']);
        $this->assertSame($this->bodyContact['lastname'], $contact['lastname']);
        $this->assertIsString($contact['company']);
        $this->assertSame($this->bodyContact['company'], $contact['company']);

        $this->assertIsArray($contact['addressNumber']);
        $this->assertArrayHasKey('confidential', $contact['addressNumber']);
        $this->assertTrue($contact['addressNumber']['confidential']);
        $this->assertArrayHasKey('value', $contact['addressNumber']);
        $this->assertSame($this->bodyContact['addressNumber'], $contact['addressNumber']['value']);

        $this->assertIsArray($contact['addressStreet']);
        $this->assertArrayHasKey('confidential', $contact['addressStreet']);
        $this->assertTrue($contact['addressStreet']['confidential']);
        $this->assertArrayHasKey('value', $contact['addressStreet']);
        $this->assertSame($this->bodyContact['addressStreet'], $contact['addressStreet']['value']);

        $this->assertIsArray($contact['addressPostcode']);
        $this->assertArrayHasKey('confidential', $contact['addressPostcode']);
        $this->assertTrue($contact['addressPostcode']['confidential']);
        $this->assertArrayHasKey('value', $contact['addressPostcode']);
        $this->assertSame($this->bodyContact['addressPostcode'], $contact['addressPostcode']['value']);

        $this->assertIsArray($contact['addressTown']);
        $this->assertArrayHasKey('confidential', $contact['addressTown']);
        $this->assertTrue($contact['addressTown']['confidential']);
        $this->assertArrayHasKey('value', $contact['addressTown']);
        $this->assertSame($this->bodyContact['addressTown'], $contact['addressTown']['value']);

        $this->assertIsArray($contact['addressCountry']);
        $this->assertArrayHasKey('confidential', $contact['addressCountry']);
        $this->assertTrue($contact['addressCountry']['confidential']);
        $this->assertArrayHasKey('value', $contact['addressCountry']);
        $this->assertSame($this->bodyContact['addressCountry'], $contact['addressCountry']['value']);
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
        if (!$this->hasCreateContactsPrivilege) {
            $this->addUsergroupPrivilege('create_contacts');
        }

        $fullRequest = $this->createRequestWithBody('POST', $this->bodyContact);
        $contactController = new ContactController();
        $response = $contactController->create($fullRequest, new Response());
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->contactId = $responseBody['id'];

        $this->removeUsergroupPrivilege('update_confidential_contact_information');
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
}
