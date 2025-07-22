<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Goodflag Create Template Test class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\ExternalSignatureBook\Application\Goodflag;

use MaarchCourrier\Core\Domain\Problem\ParameterStringCanNotBeEmptyProblem;
use MaarchCourrier\ExternalSignatureBook\Application\Goodflag\GoodflagCreateTemplate;
use MaarchCourrier\ExternalSignatureBook\Application\Goodflag\GoodflagGetConsentPages;
use MaarchCourrier\ExternalSignatureBook\Application\Goodflag\GoodflagGetSignatureProfiles;
use MaarchCourrier\ExternalSignatureBook\Application\Goodflag\GoodflagRetrieveConfiguration;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagConfigNotFoundProblem;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagConsentPageInvalidProblem;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagSignatureProfileInvalidProblem;
use MaarchCourrier\Tests\Unit\Core\Mock\ConfigurationRepositoryMock;
use MaarchCourrier\Tests\Unit\ExternalSignatureBook\Mock\Goodflag\GoodflagApiServiceMock;
use PHPUnit\Framework\TestCase;

class GoodflagCreateTemplateTest extends TestCase
{
    public GoodflagCreateTemplate $goodflagCreateTemplate;
    public ConfigurationRepositoryMock $configurationRepository;
    public GoodflagApiServiceMock $goodflagApiService;
    protected function setUp(): void
    {
        $this->configurationRepository = new ConfigurationRepositoryMock();
        $this->goodflagApiService = new GoodflagApiServiceMock();
        $goodflagRetrieveConfiguration = new GoodflagRetrieveConfiguration($this->configurationRepository);
        $goodflagGetSignatureProfiles = new GoodflagGetSignatureProfiles(
            $goodflagRetrieveConfiguration,
            $this->goodflagApiService
        );
        $goodflagGetConsentPages = new GoodflagGetConsentPages(
            $goodflagRetrieveConfiguration,
            $this->goodflagApiService
        );
        $this->goodflagCreateTemplate = new GoodflagCreateTemplate(
            $this->configurationRepository,
            $goodflagGetSignatureProfiles,
            $goodflagGetConsentPages
        );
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

        $this->expectExceptionObject(new GoodflagConsentPageInvalidProblem($body['consentPageId']));;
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
    }
}
