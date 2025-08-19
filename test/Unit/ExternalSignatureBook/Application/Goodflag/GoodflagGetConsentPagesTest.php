<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Goodflag Get Consent Pages Test class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\ExternalSignatureBook\Application\Goodflag;

use MaarchCourrier\ExternalSignatureBook\Application\Goodflag\GoodflagGetConsentPages;
use MaarchCourrier\ExternalSignatureBook\Application\Goodflag\GoodflagRetrieveConfiguration;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagConfigNotFoundProblem;
use MaarchCourrier\Tests\Unit\Core\Mock\ConfigurationRepositoryMock;
use MaarchCourrier\Tests\Unit\ExternalSignatureBook\Mock\ExternalSignatureBookConfigServiceMock;
use MaarchCourrier\Tests\Unit\ExternalSignatureBook\Mock\Goodflag\GoodflagApiServiceMock;
use PHPUnit\Framework\TestCase;

class GoodflagGetConsentPagesTest extends TestCase
{
    public ConfigurationRepositoryMock $configurationRepository;
    public GoodflagApiServiceMock $goodflagApiService;
    public GoodflagGetConsentPages $goodflagGetConsentPages;
    public ExternalSignatureBookConfigServiceMock $externalSignatureBookConfigServiceMock;

    protected function setUp(): void
    {
        $this->configurationRepository = new ConfigurationRepositoryMock();
        $this->externalSignatureBookConfigServiceMock = new ExternalSignatureBookConfigServiceMock();
        $this->goodflagApiService = new GoodflagApiServiceMock();

        $this->goodflagGetConsentPages = new GoodflagGetConsentPages(
            new GoodflagRetrieveConfiguration(
                $this->configurationRepository,
                $this->externalSignatureBookConfigServiceMock
            ),
            $this->goodflagApiService
        );

        $this->externalSignatureBookConfigServiceMock->useIxbusConfig = false;
        $this->externalSignatureBookConfigServiceMock->doesIxbusConfigHasInstances = false;
        $this->externalSignatureBookConfigServiceMock->useOldIxbusConfig = false;
        $this->externalSignatureBookConfigServiceMock->useGoodflagConfig = true;
    }

    /**
     * @return void
     * @throws GoodflagConfigNotFoundProblem
     */
    public function testCannotRetrieveConsentPagesIfGoodflagConfigurationNotFound(): void
    {
        $this->configurationRepository->doesExist = false;
        $this->expectExceptionObject(new GoodflagConfigNotFoundProblem());
        $this->goodflagGetConsentPages->execute();
    }

    /**
     * @return void
     * @throws GoodflagConfigNotFoundProblem
     */
    public function testCanRetrieveConsentPagesIfGoodflagConfigurationExist(): void
    {
        $listConsentPages = $this->goodflagGetConsentPages->execute();
        $this->assertIsArray($listConsentPages);
        $this->assertNotEmpty($listConsentPages);
    }

    /**
     * @return void
     * @throws GoodflagConfigNotFoundProblem
     */
    public function testAllConsentPagesRespectRules(): void
    {
        $listConsentPages = $this->goodflagGetConsentPages->execute();
        $this->assertIsArray($listConsentPages);
        $this->assertNotEmpty($listConsentPages);

        foreach ($listConsentPages as $consentPage) {
            $this->assertIsArray($consentPage);
            $this->assertArrayHasKey('id', $consentPage);
            $this->assertEquals('signature', $consentPage['stepType']);
            $this->assertTrue(in_array($consentPage['signingMode'], ['local', 'server']));
            $this->assertFalse($consentPage['isDisabled']);
        }
    }
}
