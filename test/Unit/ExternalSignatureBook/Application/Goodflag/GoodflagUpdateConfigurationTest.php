<?php

/**
 * Copyright Maarch since 2008 under license GPLv3.
 * See the LICENSE.txt file in the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Goodflag Update Configuration Test class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\ExternalSignatureBook\Application\Goodflag;

use MaarchCourrier\Core\Domain\Problem\InvalidUrlFormatProblem;
use MaarchCourrier\Core\Domain\Problem\ParameterStringCanNotBeEmptyProblem;
use MaarchCourrier\ExternalSignatureBook\Application\Goodflag\GoodflagUpdateConfiguration;
use MaarchCourrier\Tests\Unit\Core\Mock\ConfigurationRepositoryMock;
use PHPUnit\Framework\TestCase;

class GoodflagUpdateConfigurationTest extends TestCase
{
    public ConfigurationRepositoryMock $configurationRepository;
    public GoodflagUpdateConfiguration $goodflagUpdateConfiguration;

    protected function setUp(): void
    {
        $this->configurationRepository = new ConfigurationRepositoryMock();
        $this->goodflagUpdateConfiguration = new GoodflagUpdateConfiguration($this->configurationRepository);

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
     * @throws InvalidUrlFormatProblem
     * @throws ParameterStringCanNotBeEmptyProblem
     */
    public function testCannotUpdateConfigurationIfUrlIsNotSet(): void
    {
        $body = [
            "accessToken" => "act_accessTokenContentUpdated"
        ];
        $this->expectExceptionObject(new ParameterStringCanNotBeEmptyProblem('url'));
        $this->goodflagUpdateConfiguration->execute($body);
    }

    /**
     * @return void
     * @throws InvalidUrlFormatProblem
     * @throws ParameterStringCanNotBeEmptyProblem
     */
    public function testCannotCreateConfigurationIfAccessTokenIsNotSet(): void
    {
        $this->configurationRepository->configurationValue = [];
        $this->configurationRepository->doesExist = false;

        $body = [
            "url" => "https://urlGoodflag.com"
        ];
        $this->expectExceptionObject(new ParameterStringCanNotBeEmptyProblem('accessToken'));
        $this->goodflagUpdateConfiguration->execute($body);
    }

    /**
     * @return void
     * @throws InvalidUrlFormatProblem
     * @throws ParameterStringCanNotBeEmptyProblem
     */
    public function testCanUpdateConfigurationIfAccessTokenIsNotSet(): void
    {
        $body = [
            "url" => "https://urlGoodflag.com"
        ];
        $this->goodflagUpdateConfiguration->execute($body);
        $this->assertTrue($this->configurationRepository->isUpdated);
    }

    /**
     * @return void
     * @throws InvalidUrlFormatProblem
     * @throws ParameterStringCanNotBeEmptyProblem
     */
    public function testCannotUpdateConfigurationIfBadFormatUrl(): void
    {
        $body = [
            "url"         => "urlGoodflag",
            "accessToken" => "act_accessTokenContentUpdated"
        ];
        $this->expectExceptionObject(new InvalidUrlFormatProblem($body['url']));
        $this->goodflagUpdateConfiguration->execute($body);
    }

    /**
     * @return void
     * @throws InvalidUrlFormatProblem
     * @throws ParameterStringCanNotBeEmptyProblem
     */
    public function testCanCreateConfigurationIfConfigurationNotExist(): void
    {
        $body = [
            "url"         => "https://urlGoodflagUpdated.com",
            "accessToken" => "act_accessTokenContentUpdated"
        ];

        $this->configurationRepository->configurationValue = [];
        $this->configurationRepository->doesExist = false;

        $this->goodflagUpdateConfiguration->execute($body);

        $this->assertTrue($this->configurationRepository->isCreated);
        $this->assertEquals($body['url'], $this->configurationRepository->configurationValue['url']);
        $this->assertEquals($body['accessToken'], $this->configurationRepository->configurationValue['accessToken']);
    }

    /**
     * @return void
     * @throws InvalidUrlFormatProblem
     * @throws ParameterStringCanNotBeEmptyProblem
     */
    public function testCanUpdateConfigurationIfConfigurationAlreadyExists(): void
    {
        $body = [
            "url"         => "https://urlGoodflagUpdated.com",
            "accessToken" => "act_accessTokenContentUpdated"
        ];
        $this->goodflagUpdateConfiguration->execute($body);

        $this->assertTrue($this->configurationRepository->isUpdated);
        $this->assertEquals($body['url'], $this->configurationRepository->configurationValue['url']);
        $this->assertEquals($body['accessToken'], $this->configurationRepository->configurationValue['accessToken']);
    }
}
