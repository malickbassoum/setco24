<?php

/**
 * Copyright Maarch since 2008 under license GPLv3.
 * See the LICENSE.txt file in the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Goodflag Delete Template Test class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\ExternalSignatureBook\Application\Goodflag;

use MaarchCourrier\ExternalSignatureBook\Application\Goodflag\GoodflagDeleteTemplate;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagConfigNotFoundProblem;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagTemplateIdNotFound;
use MaarchCourrier\Tests\Unit\Core\Mock\ConfigurationRepositoryMock;
use PHPUnit\Framework\TestCase;

class GoodflagDeleteTemplateTest extends TestCase
{
    public ConfigurationRepositoryMock $configurationRepository;
    public GoodflagDeleteTemplate $goodflagDeleteTemplate;

    protected function setUp(): void
    {
        $this->configurationRepository = new ConfigurationRepositoryMock();
        $this->goodflagDeleteTemplate = new GoodflagDeleteTemplate($this->configurationRepository);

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
     * @throws GoodflagConfigNotFoundProblem
     * @throws GoodflagTemplateIdNotFound
     */
    public function testCannotDeleteTemplateIfGoodflagConfigurationNotFound(): void
    {
        $this->configurationRepository->doesExist = false;
        $this->expectExceptionObject(new GoodflagConfigNotFoundProblem());
        $this->goodflagDeleteTemplate->execute("test_91e9032f_20250718151447");
    }

    /**
     * @return void
     * @throws GoodflagConfigNotFoundProblem
     * @throws GoodflagTemplateIdNotFound
     */
    public function testCannotDeleteTemplateIdTemplateIdNotFound(): void
    {
        $this->expectExceptionObject(new GoodflagTemplateIdNotFound("test_unexistant"));
        $this->goodflagDeleteTemplate->execute("test_unexistant");
    }

    /**
     * @return void
     * @throws GoodflagConfigNotFoundProblem
     * @throws GoodflagTemplateIdNotFound
     */
    public function testCanDeleteTemplateIfTemplateIdIsFound(): void
    {
        $this->goodflagDeleteTemplate->execute("test_91e9032f_20250718151447");
        $this->assertTrue($this->configurationRepository->isUpdated);

        $newConfiguration = $this->configurationRepository->configurationValue;
        $this->assertCount(1, $newConfiguration['templates']);
        foreach ($newConfiguration['templates'] as $template) {
            $this->assertNotEquals("test_91e9032f_20250718151447", $template['id']);
        }
    }
}
