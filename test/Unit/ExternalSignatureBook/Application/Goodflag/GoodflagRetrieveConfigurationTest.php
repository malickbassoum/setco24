<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Goodflag Retrieve Configuration Test class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\ExternalSignatureBook\Application\Goodflag;

use MaarchCourrier\ExternalSignatureBook\Application\Goodflag\GoodflagRetrieveConfiguration;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagConfigNotFoundProblem;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagTemplateIdNotFound;
use MaarchCourrier\Tests\Unit\Core\Mock\ConfigurationRepositoryMock;
use MaarchCourrier\Tests\Unit\ExternalSignatureBook\Mock\ExternalSignatureBookConfigServiceMock;
use PHPUnit\Framework\TestCase;

class GoodflagRetrieveConfigurationTest extends TestCase
{
    public ConfigurationRepositoryMock $configurationRepository;
    public GoodflagRetrieveConfiguration $goodflagRetrieveConfiguration;
    public ExternalSignatureBookConfigServiceMock $externalSignatureBookConfigServiceMock;

    protected function setUp(): void
    {
        $this->configurationRepository = new ConfigurationRepositoryMock();
        $this->externalSignatureBookConfigServiceMock = new ExternalSignatureBookConfigServiceMock();
        $this->goodflagRetrieveConfiguration = new GoodflagRetrieveConfiguration(
            $this->configurationRepository,
            $this->externalSignatureBookConfigServiceMock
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
     */
    public function testCannotRetrieveAccountConfigurationIfConfigurationNotFound(): void
    {
        $this->configurationRepository->doesExist = false;
        $this->expectExceptionObject(new GoodflagConfigNotFoundProblem());
        $this->goodflagRetrieveConfiguration->retrieveAccountConfiguration();
    }

    /**
     * @return void
     * @throws GoodflagConfigNotFoundProblem
     */
    public function testCanRetrieveAccountConfigurationIfConfigurationIsFound(): void
    {
        $goodflagConfig = $this->goodflagRetrieveConfiguration->retrieveAccountConfiguration();

        $this->assertEquals($this->configurationRepository->configurationValue['url'], $goodflagConfig->getUrl());
        $this->assertEquals(
            $this->configurationRepository->configurationValue['accessToken'],
            $goodflagConfig->getAccessToken()
        );
        $this->assertEquals('8553600000', $goodflagConfig->getOptions()['validityPeriod']);
        $this->assertEquals('86400000', $goodflagConfig->getOptions()['invitePeriod']);
        $this->assertEquals('true', $goodflagConfig->getOptions()['optionOtp']);
    }

    /**
     * @return void
     * @throws GoodflagConfigNotFoundProblem
     */
    public function testCannotRetrieveListTemplatesIfConfigurationNotFound(): void
    {
        $this->configurationRepository->doesExist = false;
        $this->expectExceptionObject(new GoodflagConfigNotFoundProblem());
        $this->goodflagRetrieveConfiguration->retrieveListTemplates();
    }

    /**
     * @return void
     * @throws GoodflagConfigNotFoundProblem
     */
    public function testCanRetrieveListTemplatesIfConfigurationIsFound(): void
    {
        $listTemplates = $this->goodflagRetrieveConfiguration->retrieveListTemplates();
        $this->assertCount(2, $listTemplates);

        $this->assertEquals("test_91e9032f_20250718151447", $listTemplates[0]->getId());
        $this->assertEquals("test", $listTemplates[0]->getLabel());
        $this->assertEquals("", $listTemplates[0]->getDescription());
        $this->assertEquals("cop_consentPageTest1", $listTemplates[0]->getConsentPageId());
        $this->assertEquals("sip_signatureProfileTest1", $listTemplates[0]->getSignatureProfileId());

        $this->assertEquals("nouveau_template_780f5b02_20250718163312", $listTemplates[1]->getId());
        $this->assertEquals("Nouveau template", $listTemplates[1]->getLabel());
        $this->assertEquals("Description du template", $listTemplates[1]->getDescription());
        $this->assertEquals("cop_consentPageTest2", $listTemplates[1]->getConsentPageId());
        $this->assertEquals("sip_signatureProfileTest2", $listTemplates[1]->getSignatureProfileId());
    }

    /**
     * @return void
     * @throws GoodflagConfigNotFoundProblem
     * @throws GoodflagTemplateIdNotFound
     */
    public function testCannotRetrieveSpecificTemplateIfConfigurationNotFound(): void
    {
        $this->configurationRepository->doesExist = false;
        $this->expectExceptionObject(new GoodflagConfigNotFoundProblem());
        $this->goodflagRetrieveConfiguration->retrieveTemplateConfiguration("test_91e9032f_20250718151447");
    }

    /**
     * @return void
     * @throws GoodflagConfigNotFoundProblem
     * @throws GoodflagTemplateIdNotFound
     */
    public function testCannotRetrieveSpecificTemplateIfTemplateIdNotFound(): void
    {
        $this->expectExceptionObject(new GoodflagTemplateIdNotFound("test_unexistant"));
        $this->goodflagRetrieveConfiguration->retrieveTemplateConfiguration("test_unexistant");
    }

    /**
     * @return void
     * @throws GoodflagConfigNotFoundProblem
     * @throws GoodflagTemplateIdNotFound
     */
    public function testCannotRetrieveSpecificTemplateIfTemplateIdIsFound(): void
    {
        $template = $this->goodflagRetrieveConfiguration->retrieveTemplateConfiguration(
            "test_91e9032f_20250718151447"
        );

        $this->assertEquals("test_91e9032f_20250718151447", $template->getId());
        $this->assertEquals("test", $template->getLabel());
        $this->assertEquals("", $template->getDescription());
        $this->assertEquals("cop_consentPageTest1", $template->getConsentPageId());
        $this->assertEquals("sip_signatureProfileTest1", $template->getSignatureProfileId());
    }
}
