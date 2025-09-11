<?php

/**
 * Copyright Maarch since 2008 under license GPLv3.
 * See the LICENSE.txt file in the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Autocomplete Controller Test class
 * @author dev@maarch.org
 */

namespace Functional\Core\Infrastructure\Controller;

use Contact\controllers\ContactController;
use Contact\models\ContactModel;
use Exception;
use Group\models\PrivilegeModel;
use MaarchCourrier\Tests\CourrierTestCase;
use SrcCore\controllers\AutoCompleteController;
use SrcCore\http\Response;
use SrcCore\models\DatabaseModel;

class AutocompleteControllerTest extends CourrierTestCase
{
    private static int $idSeqContactBeforeTest = 0;
    private string $currentUserGroup;
    private bool $hasCreateContactsPrivilege;
    private bool $hasUpdateConfidentialityPrivilege;
    private bool $hasViewConfidentialityPrivilege;
    private array $bodyContact = [];
    private ?int $contactId = null;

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
    public function testCannotGetConfidentialContactOnGetCorrespondantsAutocompletionWithoutViewPrivilege(): void
    {

        if (!empty($this->bodyContact['lastname'])) {
            $existing = ContactModel::get([
                'select' => ['id'],
                'where'  => ['lastname = ?'],
                'data'   => [$this->bodyContact['lastname']]
            ]);
            if (!empty($existing)) {
                $toDelete = array_column($existing, 'id');
                ContactModel::delete(['where' => ['id in (?)'], 'data' => [$toDelete]]);
            }
        }

        $this->bodyContact['isConfidential'] = true;
        $this->createNewContact();

        $this->removeUsergroupPrivilege('update_confidential_contact_information');
        if ($this->hasViewConfidentialityPrivilege) {
            $this->removeUsergroupPrivilege('view_confidential_contact_information');
        }

        $queryParams = [
            'search' => $this->bodyContact['lastname']
        ];

        $request = $this->createRequestWithBody('GET');
        $request = $request->withQueryParams($queryParams);
        $response = AutoCompleteController::getCorrespondents($request, new Response());
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(200, $response->getStatusCode());

        foreach ($responseBody as $contact) {
            if ($contact['id'] === $this->contactId) {
                $this->assertArrayNotHasKey('addressNumber', $contact);
                $this->assertArrayNotHasKey('addressStreet', $contact);
                $this->assertArrayNotHasKey('addressPostcode', $contact);
                $this->assertArrayNotHasKey('addressTown', $contact);
            }
        }
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCanGetNonConfidentialContactOnGetCorrespondantsAutocompletionWithoutViewPrivilege(): void
    {
        $this->bodyContact['isConfidential'] = false;
        $this->createNewContact();

        $this->removeUsergroupPrivilege('update_confidential_contact_information');
        if ($this->hasViewConfidentialityPrivilege) {
            $this->removeUsergroupPrivilege('view_confidential_contact_information');
        }

        $queryParams = [
            'search' => $this->bodyContact['lastname']
        ];

        $request = $this->createRequestWithBody('GET');
        $request = $request->withQueryParams($queryParams);
        $response = AutoCompleteController::getCorrespondents($request, new Response());
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(200, $response->getStatusCode());

        foreach ($responseBody as $contact) {
            if ($contact['id'] === $this->contactId) {
                $this->assertArrayHasKey('addressNumber', $contact);
                $this->assertArrayHasKey('addressStreet', $contact);
                $this->assertArrayHasKey('addressPostcode', $contact);
                $this->assertArrayHasKey('addressTown', $contact);
            }
        }
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCanGetConfidentialContactOnGetCorrespondantsAutocompletionWithViewPrivilege(): void
    {
        if (!empty($this->bodyContact['lastname'])) {
            $existing = ContactModel::get([
                'select' => ['id'],
                'where'  => ['lastname = ?'],
                'data'   => [$this->bodyContact['lastname']]
            ]);
            if (!empty($existing)) {
                $toDelete = array_column($existing, 'id');
                ContactModel::delete(['where' => ['id in (?)'], 'data' => [$toDelete]]);
            }
        }

        $this->bodyContact['isConfidential'] = true;
        $this->createNewContact();

        $this->removeUsergroupPrivilege('update_confidential_contact_information');
        if (!$this->hasViewConfidentialityPrivilege) {
            $this->addUsergroupPrivilege('view_confidential_contact_information');
        }

        $queryParams = [
            'search' => $this->bodyContact['lastname']
        ];

        $request = $this->createRequestWithBody('GET');
        $request = $request->withQueryParams($queryParams);
        $response = AutoCompleteController::getCorrespondents($request, new Response());
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(200, $response->getStatusCode());

        foreach ($responseBody as $contact) {
            if ($contact['id'] === $this->contactId) {
                $this->assertArrayHasKey('addressNumber', $contact);
                $this->assertArrayHasKey('addressStreet', $contact);
                $this->assertArrayHasKey('addressPostcode', $contact);
                $this->assertArrayHasKey('addressTown', $contact);
            }
        }
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCannotGetConfidentialContactOnGetContactsAutocompletionWithoutViewPrivilege(): void
    {
        $this->bodyContact['isConfidential'] = true;
        $this->createNewContact();

        $this->removeUsergroupPrivilege('update_confidential_contact_information');
        if ($this->hasViewConfidentialityPrivilege) {
            $this->removeUsergroupPrivilege('view_confidential_contact_information');
        }

        $queryParams = [
            'search' => $this->bodyContact['lastname']
        ];

        $request = $this->createRequestWithBody('GET');
        $request = $request->withQueryParams($queryParams);
        $response = AutoCompleteController::getContacts($request, new Response());
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(200, $response->getStatusCode());

        foreach ($responseBody as $contact) {
            if ($contact['id'] === $this->contactId) {
                $this->assertArrayHasKey('address', $contact);
                $this->assertEmpty($contact['address']);

                $this->assertArrayHasKey('email', $contact);
                $this->assertArrayNotHasKey('value', $contact['email']);
                $this->assertTrue($contact['email']['confidential']);

                $this->assertArrayHasKey('idToDisplay', $contact);
                $this->assertFalse(
                    str_contains(strtoupper($contact['idToDisplay']), strtoupper($this->bodyContact['addressStreet']))
                );
                $this->assertArrayHasKey('otherInfo', $contact);
                $this->assertFalse(
                    str_contains(strtoupper($contact['otherInfo']), strtoupper($this->bodyContact['addressStreet']))
                );
            }
        }
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCanGetNonConfidentialContactOnGetContactsAutocompletionWithoutViewPrivilege(): void
    {
        $this->bodyContact['isConfidential'] = false;
        $this->createNewContact();

        $this->removeUsergroupPrivilege('update_confidential_contact_information');
        if ($this->hasViewConfidentialityPrivilege) {
            $this->removeUsergroupPrivilege('view_confidential_contact_information');
        }

        $queryParams = [
            'search' => $this->bodyContact['lastname']
        ];

        $request = $this->createRequestWithBody('GET');
        $request = $request->withQueryParams($queryParams);
        $response = AutoCompleteController::getContacts($request, new Response());
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(200, $response->getStatusCode());

        foreach ($responseBody as $contact) {
            if ($contact['id'] === $this->contactId) {
                $this->assertArrayHasKey('address', $contact);
                $this->assertNotEmpty($contact['address']);

                $this->assertArrayHasKey('email', $contact);
                $this->assertArrayHasKey('value', $contact['email']);
                $this->assertFalse($contact['email']['confidential']);
                $this->assertSame($contact['email']['value'], $this->bodyContact['email']);

                $this->assertArrayHasKey('idToDisplay', $contact);
                $this->assertTrue(
                    str_contains(strtoupper($contact['idToDisplay']), strtoupper($this->bodyContact['addressStreet']))
                );
                $this->assertArrayHasKey('otherInfo', $contact);
                $this->assertTrue(
                    str_contains(strtoupper($contact['otherInfo']), strtoupper($this->bodyContact['addressStreet']))
                );
            }
        }
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCanGetConfidentialContactOnGetContactsAutocompletionWithViewPrivilege(): void
    {
        $this->bodyContact['isConfidential'] = true;
        $this->createNewContact();

        $this->removeUsergroupPrivilege('update_confidential_contact_information');
        if (!$this->hasViewConfidentialityPrivilege) {
            $this->addUsergroupPrivilege('view_confidential_contact_information');
        }

        $queryParams = [
            'search' => $this->bodyContact['lastname']
        ];

        $request = $this->createRequestWithBody('GET');
        $request = $request->withQueryParams($queryParams);
        $response = AutoCompleteController::getContacts($request, new Response());
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(200, $response->getStatusCode());

        foreach ($responseBody as $contact) {
            if ($contact['id'] === $this->contactId) {
                $this->assertArrayHasKey('address', $contact);
                $this->assertNotEmpty($contact['address']);

                $this->assertArrayHasKey('email', $contact);
                $this->assertArrayHasKey('value', $contact['email']);
                $this->assertTrue($contact['email']['confidential']);
                $this->assertSame($contact['email']['value'], $this->bodyContact['email']);

                $this->assertArrayHasKey('idToDisplay', $contact);
                $this->assertTrue(
                    str_contains(strtoupper($contact['idToDisplay']), strtoupper($this->bodyContact['addressStreet']))
                );
                $this->assertArrayHasKey('otherInfo', $contact);
                $this->assertTrue(
                    str_contains(strtoupper($contact['otherInfo']), strtoupper($this->bodyContact['addressStreet']))
                );
            }
        }
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCannotGetConfidentialContactOnGetCompanyAutocompletionWithoutViewPrivilege(): void
    {
        $criteria = [];
        $data = [];
        if (!empty($this->bodyContact['company'])) {
            $criteria[] = 'company = ?';
            $data[] = $this->bodyContact['company'];
        }
        if (!empty($this->bodyContact['lastname'])) {
            $criteria[] = 'lastname = ?';
            $data[] = $this->bodyContact['lastname'];
        }
        if (!empty($criteria)) {
            $existing = ContactModel::get([
                'select' => ['id'],
                'where'  => $criteria,
                'data'   => $data
            ]);
            if (!empty($existing)) {
                $toDelete = array_column($existing, 'id');
                ContactModel::delete(['where' => ['id in (?)'], 'data' => [$toDelete]]);
            }
        }

        $this->bodyContact['isConfidential'] = true;
        $this->createNewContact();

        $this->removeUsergroupPrivilege('update_confidential_contact_information');
        if ($this->hasViewConfidentialityPrivilege) {
            $this->removeUsergroupPrivilege('view_confidential_contact_information');
        }

        $queryParams = [
            'search' => $this->bodyContact['company']
        ];

        $request = $this->createRequestWithBody('GET');
        $request = $request->withQueryParams($queryParams);
        $response = AutoCompleteController::getContactsCompany($request, new Response());
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(200, $response->getStatusCode());

        foreach ($responseBody as $contact) {
            if ($contact['id'] === $this->contactId) {
                $this->assertArrayHasKey('company', $contact);
                $this->assertSame($contact['company'], $this->bodyContact['company']);

                $this->assertArrayNotHasKey('addressNumber', $contact);
                $this->assertArrayNotHasKey('addressStreet', $contact);
                $this->assertArrayNotHasKey('addressAdditional1', $contact);
                $this->assertArrayNotHasKey('addressAdditional2', $contact);
                $this->assertArrayNotHasKey('addressPostcode', $contact);
                $this->assertArrayNotHasKey('addressTown', $contact);
                $this->assertArrayNotHasKey('addressCountry', $contact);
            }
        }
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCanGetNonConfidentialContactOnGetCompanyAutocompletionWithoutViewPrivilege(): void
    {
        $this->bodyContact['isConfidential'] = false;
        $this->createNewContact();

        $this->removeUsergroupPrivilege('update_confidential_contact_information');
        if ($this->hasViewConfidentialityPrivilege) {
            $this->removeUsergroupPrivilege('view_confidential_contact_information');
        }

        $queryParams = [
            'search' => $this->bodyContact['company']
        ];

        $request = $this->createRequestWithBody('GET');
        $request = $request->withQueryParams($queryParams);
        $response = AutoCompleteController::getContactsCompany($request, new Response());
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(200, $response->getStatusCode());

        foreach ($responseBody as $contact) {
            if ($contact['id'] === $this->contactId) {
                $this->assertArrayHasKey('company', $contact);
                $this->assertSame($contact['company'], $this->bodyContact['company']);

                $this->assertArrayHasKey('addressNumber', $contact);
                $this->assertSame($contact['addressNumber'], $this->bodyContact['addressNumber']);

                $this->assertArrayHasKey('addressStreet', $contact);
                $this->assertSame($contact['addressStreet'], $this->bodyContact['addressStreet']);

                $this->assertArrayHasKey('addressAdditional1', $contact);
                $this->assertSame($contact['addressAdditional1'], $this->bodyContact['addressAdditional1']);

                $this->assertArrayHasKey('addressPostcode', $contact);
                $this->assertSame($contact['addressPostcode'], $this->bodyContact['addressPostcode']);

                $this->assertArrayHasKey('addressTown', $contact);
                $this->assertSame($contact['addressTown'], $this->bodyContact['addressTown']);

                $this->assertArrayHasKey('addressCountry', $contact);
                $this->assertSame($contact['addressCountry'], $this->bodyContact['addressCountry']);
            }
        }
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCanGetConfidentialContactOnGetCompanyAutocompletionWithViewPrivilege(): void
    {
        $this->bodyContact['isConfidential'] = true;
        $this->createNewContact();

        $this->removeUsergroupPrivilege('update_confidential_contact_information');
        if (!$this->hasViewConfidentialityPrivilege) {
            $this->addUsergroupPrivilege('view_confidential_contact_information');
        }

        $queryParams = [
            'search' => $this->bodyContact['company']
        ];

        $request = $this->createRequestWithBody('GET');
        $request = $request->withQueryParams($queryParams);
        $response = AutoCompleteController::getContactsCompany($request, new Response());
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(200, $response->getStatusCode());

        foreach ($responseBody as $contact) {
            if ($contact['id'] === $this->contactId) {
                $this->assertArrayHasKey('company', $contact);
                $this->assertSame($contact['company'], $this->bodyContact['company']);

                $this->assertArrayHasKey('addressNumber', $contact);
                $this->assertSame($contact['addressNumber'], $this->bodyContact['addressNumber']);

                $this->assertArrayHasKey('addressStreet', $contact);
                $this->assertSame($contact['addressStreet'], $this->bodyContact['addressStreet']);

                $this->assertArrayHasKey('addressAdditional1', $contact);
                $this->assertSame($contact['addressAdditional1'], $this->bodyContact['addressAdditional1']);

                $this->assertArrayHasKey('addressPostcode', $contact);
                $this->assertSame($contact['addressPostcode'], $this->bodyContact['addressPostcode']);

                $this->assertArrayHasKey('addressTown', $contact);
                $this->assertSame($contact['addressTown'], $this->bodyContact['addressTown']);

                $this->assertArrayHasKey('addressCountry', $contact);
                $this->assertSame($contact['addressCountry'], $this->bodyContact['addressCountry']);
            }
        }
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCannotGetConfidentialContactOnGetContactsByNameAutocompletionWithoutViewPrivilege(): void
    {
        $this->bodyContact['isConfidential'] = true;
        $this->createNewContact();

        $this->removeUsergroupPrivilege('update_confidential_contact_information');
        if ($this->hasViewConfidentialityPrivilege) {
            $this->removeUsergroupPrivilege('view_confidential_contact_information');
        }

        $queryParams = [
            'firstname' => $this->bodyContact['firstname'],
            'lastname'  => $this->bodyContact['lastname']
        ];

        $request = $this->createRequestWithBody('GET');
        $request = $request->withQueryParams($queryParams);
        $response = AutoCompleteController::getContactsByName($request, new Response());
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(200, $response->getStatusCode());

        foreach ($responseBody as $contact) {
            if ($contact['id'] === $this->contactId) {
                $this->assertArrayHasKey('firstname', $contact);
                $this->assertSame($contact['firstname'], $this->bodyContact['firstname']);
                $this->assertArrayHasKey('lastname', $contact);
                $this->assertSame($contact['lastname'], $this->bodyContact['lastname']);

                $this->assertArrayNotHasKey('addressNumber', $contact);
                $this->assertArrayNotHasKey('addressStreet', $contact);
                $this->assertArrayNotHasKey('addressAdditional1', $contact);
                $this->assertArrayNotHasKey('addressAdditional2', $contact);
                $this->assertArrayNotHasKey('addressPostcode', $contact);
                $this->assertArrayNotHasKey('addressTown', $contact);
                $this->assertArrayNotHasKey('addressCountry', $contact);
            }
        }
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCanGetNonConfidentialContactOnGetContactsByNameAutocompletionWithoutViewPrivilege(): void
    {
        $this->bodyContact['isConfidential'] = false;
        $this->createNewContact();

        $this->removeUsergroupPrivilege('update_confidential_contact_information');
        if ($this->hasViewConfidentialityPrivilege) {
            $this->removeUsergroupPrivilege('view_confidential_contact_information');
        }

        $queryParams = [
            'firstname' => $this->bodyContact['firstname'],
            'lastname'  => $this->bodyContact['lastname']
        ];

        $request = $this->createRequestWithBody('GET');
        $request = $request->withQueryParams($queryParams);
        $response = AutoCompleteController::getContactsByName($request, new Response());
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(200, $response->getStatusCode());

        foreach ($responseBody as $contact) {
            if ($contact['id'] === $this->contactId) {
                $this->assertArrayHasKey('firstname', $contact);
                $this->assertSame($contact['firstname'], $this->bodyContact['firstname']);
                $this->assertArrayHasKey('lastname', $contact);
                $this->assertSame($contact['lastname'], $this->bodyContact['lastname']);


                $this->assertArrayHasKey('addressNumber', $contact);
                $this->assertSame($contact['addressNumber'], $this->bodyContact['addressNumber']);

                $this->assertArrayHasKey('addressStreet', $contact);
                $this->assertSame($contact['addressStreet'], $this->bodyContact['addressStreet']);

                $this->assertArrayHasKey('addressAdditional1', $contact);
                $this->assertSame($contact['addressAdditional1'], $this->bodyContact['addressAdditional1']);

                $this->assertArrayHasKey('addressPostcode', $contact);
                $this->assertSame($contact['addressPostcode'], $this->bodyContact['addressPostcode']);

                $this->assertArrayHasKey('addressTown', $contact);
                $this->assertSame($contact['addressTown'], $this->bodyContact['addressTown']);

                $this->assertArrayHasKey('addressCountry', $contact);
                $this->assertSame($contact['addressCountry'], $this->bodyContact['addressCountry']);
            }
        }
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCanGetConfidentialContactOnGetContactsByNameAutocompletionWithViewPrivilege(): void
    {
        $this->bodyContact['isConfidential'] = true;
        $this->createNewContact();

        $this->removeUsergroupPrivilege('update_confidential_contact_information');
        if (!$this->hasViewConfidentialityPrivilege) {
            $this->addUsergroupPrivilege('view_confidential_contact_information');
        }

        $queryParams = [
            'firstname' => $this->bodyContact['firstname'],
            'lastname'  => $this->bodyContact['lastname']
        ];

        $request = $this->createRequestWithBody('GET');
        $request = $request->withQueryParams($queryParams);
        $response = AutoCompleteController::getContactsByName($request, new Response());
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(200, $response->getStatusCode());

        foreach ($responseBody as $contact) {
            if ($contact['id'] === $this->contactId) {
                $this->assertArrayHasKey('firstname', $contact);
                $this->assertSame($contact['firstname'], $this->bodyContact['firstname']);
                $this->assertArrayHasKey('lastname', $contact);
                $this->assertSame($contact['lastname'], $this->bodyContact['lastname']);

                $this->assertArrayHasKey('addressNumber', $contact);
                $this->assertSame($contact['addressNumber'], $this->bodyContact['addressNumber']);

                $this->assertArrayHasKey('addressStreet', $contact);
                $this->assertSame($contact['addressStreet'], $this->bodyContact['addressStreet']);

                $this->assertArrayHasKey('addressAdditional1', $contact);
                $this->assertSame($contact['addressAdditional1'], $this->bodyContact['addressAdditional1']);

                $this->assertArrayHasKey('addressPostcode', $contact);
                $this->assertSame($contact['addressPostcode'], $this->bodyContact['addressPostcode']);

                $this->assertArrayHasKey('addressTown', $contact);
                $this->assertSame($contact['addressTown'], $this->bodyContact['addressTown']);

                $this->assertArrayHasKey('addressCountry', $contact);
                $this->assertSame($contact['addressCountry'], $this->bodyContact['addressCountry']);
            }
        }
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
}
