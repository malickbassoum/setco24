<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Autocomplete Controller Test class
 * @author dev@maarch.org
 */

namespace Functional\Core\Infrastructure\Controller;

use Contact\controllers\ContactController;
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
                $this->assertArrayNotHasKey('addressNumber', $contact);;
                $this->assertArrayNotHasKey('addressStreet', $contact);;
                $this->assertArrayNotHasKey('addressPostcode', $contact);;
                $this->assertArrayNotHasKey('addressTown', $contact);;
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
                $this->assertArrayHasKey('addressNumber', $contact);;
                $this->assertArrayHasKey('addressStreet', $contact);;
                $this->assertArrayHasKey('addressPostcode', $contact);;
                $this->assertArrayHasKey('addressTown', $contact);;
            }
        }
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testCanGetConfidentialContactOnGetCorrespondantsAutocompletionWithViewPrivilege(): void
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
        $response = AutoCompleteController::getCorrespondents($request, new Response());
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(200, $response->getStatusCode());

        foreach ($responseBody as $contact) {
            if ($contact['id'] === $this->contactId) {
                $this->assertArrayHasKey('addressNumber', $contact);;
                $this->assertArrayHasKey('addressStreet', $contact);;
                $this->assertArrayHasKey('addressPostcode', $contact);;
                $this->assertArrayHasKey('addressTown', $contact);;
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
