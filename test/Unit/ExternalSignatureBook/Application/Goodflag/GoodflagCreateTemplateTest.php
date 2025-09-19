<?php

/**
 * Copyright Maarch since 2008 under license GPLv3.
 * See the LICENSE.txt file in the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Goodflag Create Template Test class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\ExternalSignatureBook\Application\Goodflag;

use MaarchCourrier\Core\Domain\Problem\ParameterStringCanNotBeEmptyProblem;
use MaarchCourrier\ExternalSignatureBook\Application\Goodflag\GoodflagCheckTemplate;
use MaarchCourrier\ExternalSignatureBook\Application\Goodflag\GoodflagCreateTemplate;
use MaarchCourrier\ExternalSignatureBook\Application\Goodflag\GoodflagGetConsentPages;
use MaarchCourrier\ExternalSignatureBook\Application\Goodflag\GoodflagGetSignatureProfiles;
use MaarchCourrier\ExternalSignatureBook\Domain\ExternalSignatureBookType;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagApiCouldNotRetrieveWebhookProblem;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagConfigNotFoundProblem;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagConsentPageInvalidProblem;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagSignatureProfileInvalidProblem;
use MaarchCourrier\Tests\Unit\Core\Mock\ConfigurationRepositoryMock;
use MaarchCourrier\Tests\Unit\ExternalSignatureBook\Mock\ExternalSignatureBookConfigServiceMock;
use MaarchCourrier\Tests\Unit\ExternalSignatureBook\Mock\Goodflag\GoodflagApiServiceMock;
use PHPUnit\Framework\TestCase;

class GoodflagCreateTemplateTest extends TestCase
{
    public GoodflagCreateTemplate $goodflagCreateTemplate;
    public ConfigurationRepositoryMock $configurationRepository;
    public GoodflagApiServiceMock $goodflagApiService;
    public ExternalSignatureBookConfigServiceMock $externalSignatureBookConfigServiceMock;

    protected function setUp(): void
    {
        $this->configurationRepository = new ConfigurationRepositoryMock();
        $this->goodflagApiService = new GoodflagApiServiceMock();
        $this->externalSignatureBookConfigServiceMock = new ExternalSignatureBookConfigServiceMock();
        $this->externalSignatureBookConfigServiceMock->useConfig = ExternalSignatureBookType::GOODFLAG;
        $this->externalSignatureBookConfigServiceMock->useGoodflagConfig = true;

        $goodflagGetSignatureProfiles = new GoodflagGetSignatureProfiles($this->goodflagApiService);
        $goodflagGetConsentPages = new GoodflagGetConsentPages($this->goodflagApiService);
        $goodflagCheckTemplate = new GoodflagCheckTemplate($goodflagGetSignatureProfiles, $goodflagGetConsentPages);

        $this->goodflagCreateTemplate = new GoodflagCreateTemplate(
            $this->configurationRepository,
            $goodflagCheckTemplate,
            $this->goodflagApiService
        );

        $this->configurationRepository->configurationValue = [
            "url"         => "https://urlGoodflag.com",
            "templates"   => [
                [
                    "id"                 => "test_91e9032f_20250718151447",
                    "label"              => "test",
                    "description"        => "",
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
            "accessToken" => "act_accessTokenContent",
            "options"     => [
                "optionOtp"              => true,
                "invitePeriod"           => 86400000,
                "validityPeriod"         => 604800000,
                "workflowStoppedStatus"  => "REJ_SIGN",
                "workflowFinishedStatus" => "EENV"
            ]
        ];
    }

    /**
     * @return void
     * @throws ParameterStringCanNotBeEmptyProblem
     * @throws GoodflagConfigNotFoundProblem
     * @throws GoodflagConsentPageInvalidProblem
     * @throws GoodflagSignatureProfileInvalidProblem
     */
    public function testCannotCreateTemplateIfLabelIsMissing(): void
    {
        $body = [
            'consentPageId'      => 'azerty-uiop',
            'signatureProfileId' => 'qsdfgh-jklm'
        ];
        $this->expectExceptionObject(new ParameterStringCanNotBeEmptyProblem('label'));
        $this->goodflagCreateTemplate->execute($body);
    }

    /**
     * @return void
     * @throws GoodflagConfigNotFoundProblem
     * @throws GoodflagConsentPageInvalidProblem
     * @throws GoodflagSignatureProfileInvalidProblem
     * @throws ParameterStringCanNotBeEmptyProblem
     */
    public function testCannotCreateTemplateIfConsentPageIdIsMissing(): void
    {
        $body = [
            'label'              => 'Template maileva test',
            'signatureProfileId' => 'qsdfgh-jklm'
        ];

        $this->expectExceptionObject(new ParameterStringCanNotBeEmptyProblem('consentPageId'));
        $this->goodflagCreateTemplate->execute($body);
    }

    /**
     * @return void
     * @throws GoodflagConfigNotFoundProblem
     * @throws GoodflagConsentPageInvalidProblem
     * @throws GoodflagSignatureProfileInvalidProblem
     * @throws ParameterStringCanNotBeEmptyProblem
     */
    public function testCannotCreateTemplateIfSignatureProfileIdIsMissing(): void
    {
        $body = [
            'label'         => 'Template maileva test',
            'consentPageId' => 'azerty-uiop'
        ];

        $this->expectExceptionObject(new ParameterStringCanNotBeEmptyProblem('signatureProfileId'));
        $this->goodflagCreateTemplate->execute($body);
    }

    /**
     * @return void
     * @throws GoodflagConfigNotFoundProblem
     * @throws GoodflagConsentPageInvalidProblem
     * @throws GoodflagSignatureProfileInvalidProblem
     * @throws ParameterStringCanNotBeEmptyProblem
     */
    public function testCannotCreateTemplateIfGoodflagConfigurationNotFound(): void
    {
        $body = [
            'label'              => 'Template goodflag test',
            'consentPageId'      => 'azerty-uiop',
            'signatureProfileId' => 'qsdfgh-jklm'
        ];
        $this->configurationRepository->doesExist = false;

        $this->expectExceptionObject(new GoodflagConfigNotFoundProblem());
        $this->goodflagCreateTemplate->execute($body);
    }

    /**
     * @return void
     * @throws GoodflagConfigNotFoundProblem
     * @throws GoodflagConsentPageInvalidProblem
     * @throws GoodflagSignatureProfileInvalidProblem
     * @throws ParameterStringCanNotBeEmptyProblem
     */
    public function testCannotCreateTemplateIfConsentPageIdDoesNotExist(): void
    {
        $body = [
            'label'              => 'Template maileva test',
            'consentPageId'      => 'consent-page-id-does-not-exist',
            'signatureProfileId' => 'qsdfgh-jklm'
        ];

        $this->expectExceptionObject(new GoodflagConsentPageInvalidProblem($body['consentPageId']));
        $this->goodflagCreateTemplate->execute($body);
    }

    /**
     * @return void
     * @throws GoodflagConfigNotFoundProblem
     * @throws GoodflagConsentPageInvalidProblem
     * @throws GoodflagSignatureProfileInvalidProblem
     * @throws ParameterStringCanNotBeEmptyProblem
     */
    public function testCannotCreateTemplateIfSignatureProfileIdDoesNotExist(): void
    {
        $body = [
            'label'              => 'Template maileva test',
            'consentPageId'      => 'azerty-uiop',
            'signatureProfileId' => 'signature-profile-id-does-not-exist'
        ];

        $this->expectExceptionObject(new GoodflagSignatureProfileInvalidProblem($body['signatureProfileId']));
        $this->goodflagCreateTemplate->execute($body);
    }

    /**
     * @return void
     * @throws GoodflagConfigNotFoundProblem
     * @throws GoodflagConsentPageInvalidProblem
     * @throws GoodflagSignatureProfileInvalidProblem
     * @throws ParameterStringCanNotBeEmptyProblem
     */
    public function testCanCreateTemplateIfAllParamsAreValid(): void
    {
        $body = [
            'label'              => 'Template goodflag test 1',
            'consentPageId'      => 'azerty-uiop',
            'signatureProfileId' => 'qsdfgh-jklm',
            'description'        => 'Description test'
        ];

        $this->goodflagCreateTemplate->execute($body);

        $this->assertTrue($this->configurationRepository->isUpdated);

        $newConfiguration = $this->configurationRepository->configurationValue;
        $this->assertCount(3, $newConfiguration['templates']);
        foreach ($newConfiguration['templates'] as $template) {
            if ($template['label'] === $body['label']) {
                $this->assertNotEmpty($template['id']);
                $this->assertEquals($body['consentPageId'], $template['consentPageId']);
                $this->assertEquals($body['signatureProfileId'], $template['signatureProfileId']);
                $this->assertEquals($body['description'], $template['description']);
            }
        }
    }

    /**
     * @return void
     * @throws GoodflagConfigNotFoundProblem
     * @throws GoodflagConsentPageInvalidProblem
     * @throws GoodflagSignatureProfileInvalidProblem
     * @throws ParameterStringCanNotBeEmptyProblem
     */
    public function testCanCreateTemplateIfAllParamsAreValidAndDescriptionEmpty(): void
    {
        $body = [
            'label'              => 'Template goodflag test 2',
            'consentPageId'      => 'azerty-uiop',
            'signatureProfileId' => 'qsdfgh-jklm'
        ];

        $this->goodflagCreateTemplate->execute($body);

        $this->assertTrue($this->configurationRepository->isUpdated);

        $newConfiguration = $this->configurationRepository->configurationValue;
        $this->assertCount(3, $newConfiguration['templates']);
        foreach ($newConfiguration['templates'] as $template) {
            if ($template['label'] === $body['label']) {
                $this->assertNotEmpty($template['id']);
                $this->assertEquals($body['consentPageId'], $template['consentPageId']);
                $this->assertEquals($body['signatureProfileId'], $template['signatureProfileId']);
            }
        }
    }

    /**
     * @throws GoodflagConfigNotFoundProblem
     * @throws ParameterStringCanNotBeEmptyProblem
     * @throws GoodflagSignatureProfileInvalidProblem
     * @throws GoodflagConsentPageInvalidProblem
     */
    public function testCanCreateWebhookOnTemplateCreationAndWebhookNonExistant(): void
    {
        $body = [
            'label'              => 'Template goodflag test 2',
            'consentPageId'      => 'azerty-uiop',
            'signatureProfileId' => 'qsdfgh-jklm',
            'webhookEndpoint'    => 'https://webhook.com/endpoint'
        ];

        $this->goodflagCreateTemplate->execute($body);

        $this->assertTrue($this->goodflagApiService->webhookCreated);
    }

    /**
     * @throws GoodflagConfigNotFoundProblem
     * @throws ParameterStringCanNotBeEmptyProblem
     * @throws GoodflagSignatureProfileInvalidProblem
     * @throws GoodflagConsentPageInvalidProblem
     */
    public function testWebhookNotCreatedIfAlreadyExistant(): void
    {
        $this->goodflagApiService->webhookExists = true;
        $body = [
            'label'              => 'Template goodflag test 2',
            'consentPageId'      => 'azerty-uiop',
            'signatureProfileId' => 'qsdfgh-jklm',
            'webhookEndpoint'    => 'https://webhook.com/endpoint'
        ];

        $this->goodflagCreateTemplate->execute($body);

        $this->assertFalse($this->goodflagApiService->webhookCreated);
    }

    /**
     * @throws GoodflagConfigNotFoundProblem
     * @throws GoodflagSignatureProfileInvalidProblem
     * @throws ParameterStringCanNotBeEmptyProblem
     * @throws GoodflagConsentPageInvalidProblem
     */
    public function testWebhookNotCreatedIfEndpointIsEmpty(): void
    {
        $body = [
            'label'              => 'Template goodflag test 2',
            'consentPageId'      => 'azerty-uiop',
            'signatureProfileId' => 'qsdfgh-jklm'
        ];

        $this->goodflagCreateTemplate->execute($body);

        $this->assertFalse($this->goodflagApiService->webhookCreated);
    }

    /**
     * @return void
     * @throws GoodflagConfigNotFoundProblem
     * @throws GoodflagConsentPageInvalidProblem
     * @throws GoodflagSignatureProfileInvalidProblem
     * @throws ParameterStringCanNotBeEmptyProblem
     */
    public function testCannotCreateWebhookOnTemplateCreationAndWebhookIfRequestError(): void
    {
        $this->goodflagApiService->curlRequestWebhookError = "Error on retrieve webhook event";
        $body = [
            'label'              => 'Template goodflag test 2',
            'consentPageId'      => 'azerty-uiop',
            'signatureProfileId' => 'qsdfgh-jklm',
            'webhookEndpoint'    => 'https://webhook.com/endpoint'
        ];

        $this->expectExceptionObject(
            new GoodflagApiCouldNotRetrieveWebhookProblem(
                "Error on retrieve webhook event",
                400
            )
        );
        $this->goodflagCreateTemplate->execute($body);
    }
}
