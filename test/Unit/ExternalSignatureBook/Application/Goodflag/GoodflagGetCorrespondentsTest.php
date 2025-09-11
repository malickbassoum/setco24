<?php

/**
 * Copyright Maarch since 2008 under license GPLv3.
 * See the LICENSE.txt file in the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Goodflag Get Correspondents Test class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\ExternalSignatureBook\Application\Goodflag;

use MaarchCourrier\ExternalSignatureBook\Application\Goodflag\GoodflagCheckWebhookEvent;
use MaarchCourrier\ExternalSignatureBook\Application\Goodflag\GoodflagGetCorrespondents;
use MaarchCourrier\ExternalSignatureBook\Application\Goodflag\GoodflagRetrieveConfiguration;
use MaarchCourrier\ExternalSignatureBook\Domain\ExternalSignatureBookType;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagApiCouldNotRetrieveContactsProblem;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagApiCouldNotRetrieveUsersProblem;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagConfigNotFoundProblem;
use MaarchCourrier\Tests\Unit\Core\Mock\ConfigurationRepositoryMock;
use MaarchCourrier\Tests\Unit\ExternalSignatureBook\Mock\ExternalSignatureBookConfigServiceMock;
use MaarchCourrier\Tests\Unit\ExternalSignatureBook\Mock\Goodflag\GoodflagApiServiceMock;
use PHPUnit\Framework\TestCase;

class GoodflagGetCorrespondentsTest extends TestCase
{
    public GoodflagGetCorrespondents $goodflagGetCorrespondents;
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

        $goodflagRetrieveConfiguration = new GoodflagRetrieveConfiguration(
            $this->configurationRepository,
            $this->externalSignatureBookConfigServiceMock
        );

        $this->goodflagGetCorrespondents = new GoodflagGetCorrespondents(
            $goodflagRetrieveConfiguration,
            $this->goodflagApiService
        );
    }

    /**
     * @return void
     * @throws GoodflagConfigNotFoundProblem
     */
    public function testCannotRetrieveCorrespondantsIfConfigurationDoesNotExist(): void
    {
        $this->configurationRepository->doesExist = false;
        $this->expectExceptionObject(new GoodflagConfigNotFoundProblem());
        $this->goodflagGetCorrespondents->execute();
    }

    /**
     * @return void
     * @throws GoodflagConfigNotFoundProblem
     */
    public function testCannotRetrieveCorrespondantsOnApiUserError(): void
    {
        $this->goodflagApiService->curlRequestRetrieveUserError = "Error on retrieve user";
        $this->expectExceptionObject(new GoodflagApiCouldNotRetrieveUsersProblem(
            "Error on retrieve user",
            400
        ));
        $this->goodflagGetCorrespondents->execute();
    }

    /**
     * @return void
     * @throws GoodflagConfigNotFoundProblem
     */
    public function testCannotRetrieveCorrespondantsOnApiContactError(): void
    {
        $this->goodflagApiService->curlRequestRetrieveContactError = "Error on retrieve contact";
        $this->expectExceptionObject(new GoodflagApiCouldNotRetrieveContactsProblem(
            "Error on retrieve contact",
            400
        ));
        $this->goodflagGetCorrespondents->execute();
    }

    /**
     * @return void
     * @throws GoodflagConfigNotFoundProblem
     */
    public function testCanRetrieveCorrespondantsWithoutApiError(): void
    {
        $listCorrespondants = $this->goodflagGetCorrespondents->execute();
        $this->assertIsArray($listCorrespondants);
        $this->assertNotEmpty($listCorrespondants);

        $this->assertCount(4, $listCorrespondants);
        $this->assertEquals("user", $listCorrespondants[0]['type']);
        $this->assertEquals("user", $listCorrespondants[1]['type']);
        $this->assertEquals("contact", $listCorrespondants[2]['type']);
        $this->assertEquals("contact", $listCorrespondants[3]['type']);
    }
}
