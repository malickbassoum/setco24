<?php

/**
 * Copyright Maarch since 2008 under license GPLv3.
 * See the LICENSE.txt file in the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Goodflag Update Template Test class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\ExternalSignatureBook\Application\Goodflag;

use MaarchCourrier\Core\Domain\Problem\ParameterStringCanNotBeEmptyProblem;
use MaarchCourrier\ExternalSignatureBook\Application\Goodflag\GoodflagCheckTemplate;
use MaarchCourrier\ExternalSignatureBook\Application\Goodflag\GoodflagGetConsentPages;
use MaarchCourrier\ExternalSignatureBook\Application\Goodflag\GoodflagGetSignatureProfiles;
use MaarchCourrier\ExternalSignatureBook\Application\Goodflag\GoodflagRetrieveConfiguration;
use MaarchCourrier\ExternalSignatureBook\Application\Goodflag\GoodflagUpdateTemplate;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagConfigNotFoundProblem;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagConsentPageInvalidProblem;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagSignatureProfileInvalidProblem;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagTemplateIdNotFound;
use MaarchCourrier\Tests\Unit\Core\Mock\ConfigurationRepositoryMock;
use MaarchCourrier\Tests\Unit\ExternalSignatureBook\Mock\ExternalSignatureBookConfigServiceMock;
use MaarchCourrier\Tests\Unit\ExternalSignatureBook\Mock\Goodflag\GoodflagApiServiceMock;
use PHPUnit\Framework\TestCase;

class GoodflagUpdateTemplateTest extends TestCase
{
    public ConfigurationRepositoryMock $configurationRepository;
    public ExternalSignatureBookConfigServiceMock $externalSignatureBookConfigServiceMock;
    public GoodflagApiServiceMock $goodflagApiService;
    public GoodflagUpdateTemplate $goodflagUpdateTemplate;

    protected function setUp(): void
    {
        $this->configurationRepository = new ConfigurationRepositoryMock();
        $this->externalSignatureBookConfigServiceMock = new ExternalSignatureBookConfigServiceMock();
        $this->goodflagApiService = new GoodflagApiServiceMock();
        $goodflagRetrieveConfiguration = new GoodflagRetrieveConfiguration(
            $this->configurationRepository,
            $this->externalSignatureBookConfigServiceMock
        );
        $goodflagGetSignatureProfiles = new GoodflagGetSignatureProfiles(
            $goodflagRetrieveConfiguration,
            $this->goodflagApiService
        );

        $goodflagGetConsentPages = new GoodflagGetConsentPages(
            $goodflagRetrieveConfiguration,
            $this->goodflagApiService
        );

        $goodflagCheckTemplate = new GoodflagCheckTemplate(
            $goodflagGetSignatureProfiles,
            $goodflagGetConsentPages
        );

        $this->goodflagUpdateTemplate = new GoodflagUpdateTemplate(
            $this->configurationRepository,
            $goodflagCheckTemplate
        );

        $this->configurationRepository->configurationValue = [
            "url"         => "https://urlGoodflag.com",
            "templates"   => [
                [
                    "id"                 => "test_91e9032f_20250718151447",
                    "label"              => "test",
                    "description"        => "Description du template 1",
                    "consentPageId"      => "cop_consentPageTest1",
                    "signatureProfileId" => "sip_signatureProfileTest1"
                ],
                [
                    "id"                 => "nouveau_template_780f5b02_20250718163312",
                    "label"              => "Nouveau template",
                    "description"        => "Description du template",
                    "consentPageId"      => "cop_consentPageTest2",
                    "signatureProfileId" => "sip_signatureProfileTest2"
                ]
            ],
            "accessToken" => "act_accessTokenContent"
        ];

        $this->externalSignatureBookConfigServiceMock->useIxbusConfig = false;
        $this->externalSignatureBookConfigServiceMock->doesIxbusConfigHasInstances = false;
        $this->externalSignatureBookConfigServiceMock->useOldIxbusConfig = false;
        $this->externalSignatureBookConfigServiceMock->useGoodflagConfig = true;
    }

    /**
     * @return void
     * @throws GoodflagConfigNotFoundProblem
     * @throws GoodflagConsentPageInvalidProblem
     * @throws GoodflagSignatureProfileInvalidProblem
     * @throws GoodflagTemplateIdNotFound
     * @throws ParameterStringCanNotBeEmptyProblem
     */
    public function testCannotUpdateTemplateIfLabelIsMissing(): void
    {
        $body = [
            'consentPageId'      => 'azerty-uiop',
            'signatureProfileId' => 'qsdfgh-jklm'
        ];

        $this->expectExceptionObject(new ParameterStringCanNotBeEmptyProblem('label'));
        $this->goodflagUpdateTemplate->execute($body, "test_91e9032f_20250718151447");
    }

    /**
     * @return void
     * @throws GoodflagConfigNotFoundProblem
     * @throws GoodflagConsentPageInvalidProblem
     * @throws GoodflagSignatureProfileInvalidProblem
     * @throws GoodflagTemplateIdNotFound
     * @throws ParameterStringCanNotBeEmptyProblem
     */
    public function testCannotUpdateTemplateIfConsentPageIdIsMissing(): void
    {
        $body = [
            'label'              => 'Template maileva test',
            'signatureProfileId' => 'qsdfgh-jklm'
        ];

        $this->expectExceptionObject(new ParameterStringCanNotBeEmptyProblem('consentPageId'));
        $this->goodflagUpdateTemplate->execute($body, "test_91e9032f_20250718151447");
    }

    /**
     * @return void
     * @throws GoodflagConfigNotFoundProblem
     * @throws GoodflagConsentPageInvalidProblem
     * @throws GoodflagSignatureProfileInvalidProblem
     * @throws GoodflagTemplateIdNotFound
     * @throws ParameterStringCanNotBeEmptyProblem
     */
    public function testCannotUpdateTemplateIfSignatureProfileIdIsMissing(): void
    {
        $body = [
            'label'         => 'Template maileva test',
            'consentPageId' => 'azerty-uiop'
        ];

        $this->expectExceptionObject(new ParameterStringCanNotBeEmptyProblem('signatureProfileId'));
        $this->goodflagUpdateTemplate->execute($body, "test_91e9032f_20250718151447");
    }

    /**
     * @return void
     * @throws GoodflagConfigNotFoundProblem
     * @throws GoodflagConsentPageInvalidProblem
     * @throws GoodflagSignatureProfileInvalidProblem
     * @throws GoodflagTemplateIdNotFound
     * @throws ParameterStringCanNotBeEmptyProblem
     */
    public function testCannotUpdateTemplateIfGoodflagConfigurationNotFound(): void
    {
        $body = [
            'label'              => 'Template goodflag test',
            'consentPageId'      => 'azerty-uiop',
            'signatureProfileId' => 'qsdfgh-jklm'
        ];
        $this->configurationRepository->doesExist = false;

        $this->expectExceptionObject(new GoodflagConfigNotFoundProblem());
        $this->goodflagUpdateTemplate->execute($body, "test_91e9032f_20250718151447");
    }

    /**
     * @return void
     * @throws GoodflagConfigNotFoundProblem
     * @throws GoodflagConsentPageInvalidProblem
     * @throws GoodflagSignatureProfileInvalidProblem
     * @throws GoodflagTemplateIdNotFound
     * @throws ParameterStringCanNotBeEmptyProblem
     */
    public function testCannotUpdateTemplateIfConsentPageIdDoesNotExist(): void
    {
        $body = [
            'label'              => 'Template maileva test',
            'consentPageId'      => 'consent-page-id-does-not-exist',
            'signatureProfileId' => 'qsdfgh-jklm'
        ];

        $this->expectExceptionObject(new GoodflagConsentPageInvalidProblem($body['consentPageId']));
        $this->goodflagUpdateTemplate->execute($body, "test_91e9032f_20250718151447");
    }

    /**
     * @return void
     * @throws GoodflagConfigNotFoundProblem
     * @throws GoodflagConsentPageInvalidProblem
     * @throws GoodflagSignatureProfileInvalidProblem
     * @throws GoodflagTemplateIdNotFound
     * @throws ParameterStringCanNotBeEmptyProblem
     */
    public function testCannotUpdateTemplateIfSignatureProfileIdDoesNotExist(): void
    {
        $body = [
            'label'              => 'Template maileva test',
            'consentPageId'      => 'azerty-uiop',
            'signatureProfileId' => 'signature-profile-id-does-not-exist'
        ];

        $this->expectExceptionObject(new GoodflagSignatureProfileInvalidProblem($body['signatureProfileId']));
        $this->goodflagUpdateTemplate->execute($body, "test_91e9032f_20250718151447");
    }

    /**
     * @return void
     * @throws GoodflagConfigNotFoundProblem
     * @throws GoodflagConsentPageInvalidProblem
     * @throws GoodflagSignatureProfileInvalidProblem
     * @throws ParameterStringCanNotBeEmptyProblem
     * @throws GoodflagTemplateIdNotFound
     */
    public function testCannotUpdateTemplateIfTemplateIdDoesNotExist(): void
    {
        $body = [
            'label'              => 'Template goodflag test 1',
            'consentPageId'      => 'azerty-uiop',
            'signatureProfileId' => 'qsdfgh-jklm',
            'description'        => 'Description test'
        ];

        $this->expectExceptionObject(new GoodflagTemplateIdNotFound("test_unexistant"));
        $this->goodflagUpdateTemplate->execute($body, "test_unexistant");
    }


    /**
     * @return void
     * @throws GoodflagConfigNotFoundProblem
     * @throws GoodflagConsentPageInvalidProblem
     * @throws GoodflagSignatureProfileInvalidProblem
     * @throws GoodflagTemplateIdNotFound
     * @throws ParameterStringCanNotBeEmptyProblem
     */
    public function testCanUpdateTemplateIfAllParamsAreValid(): void
    {
        $body = [
            'label'              => 'Template goodflag test 1',
            'consentPageId'      => 'azerty-uiop',
            'signatureProfileId' => 'qsdfgh-jklm',
            'description'        => 'Description test'
        ];

        $this->goodflagUpdateTemplate->execute($body, "test_91e9032f_20250718151447");
        $this->assertTrue($this->configurationRepository->isUpdated);

        $newConfiguration = $this->configurationRepository->configurationValue;
        foreach ($newConfiguration['templates'] as $template) {
            if ($template['id'] === "test_91e9032f_20250718151447") {
                $this->assertEquals($body['label'], $template['label']);
                $this->assertEquals($body['description'], $template['description']);
                $this->assertEquals($body['consentPageId'], $template['consentPageId']);
                $this->assertEquals($body['signatureProfileId'], $template['signatureProfileId']);
            }
        }
    }

    /**
     * @return void
     * @throws GoodflagConfigNotFoundProblem
     * @throws GoodflagConsentPageInvalidProblem
     * @throws GoodflagSignatureProfileInvalidProblem
     * @throws GoodflagTemplateIdNotFound
     * @throws ParameterStringCanNotBeEmptyProblem
     */
    public function testCanUpdateTemplateIfAllParamsAreValidAndDescriptionEmpty(): void
    {
        $body = [
            'label'              => 'Template goodflag test 1',
            'consentPageId'      => 'azerty-uiop',
            'signatureProfileId' => 'qsdfgh-jklm'
        ];

        $this->goodflagUpdateTemplate->execute($body, "test_91e9032f_20250718151447");

        $this->assertTrue($this->configurationRepository->isUpdated);

        $newConfiguration = $this->configurationRepository->configurationValue;
        foreach ($newConfiguration['templates'] as $template) {
            if ($template['id'] === "test_91e9032f_20250718151447") {
                $this->assertArrayNotHasKey('description', $template);
                $this->assertEquals($body['label'], $template['label']);
                $this->assertEquals($body['consentPageId'], $template['consentPageId']);
                $this->assertEquals($body['signatureProfileId'], $template['signatureProfileId']);
            }
        }
    }
}
