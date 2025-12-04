<?php

/**
 * Copyright Maarch since 2008 under license GPLv3.
 * See the LICENSE.txt file in the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Goodflag Get Signature Profiles Test class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\ExternalSignatureBook\Application\Goodflag;

use MaarchCourrier\ExternalSignatureBook\Application\Goodflag\GoodflagGetSignatureProfiles;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagConfigNotFoundProblem;
use MaarchCourrier\Tests\Unit\ExternalSignatureBook\Mock\Goodflag\GoodflagApiServiceMock;
use PHPUnit\Framework\TestCase;

class GoodflagGetSignatureProfilesTest extends TestCase
{
    public GoodflagApiServiceMock $goodflagApiService;
    public GoodflagGetSignatureProfiles $goodflagGetSignatureProfiles;

    protected function setUp(): void
    {
        $this->goodflagApiService = new GoodflagApiServiceMock();
        $this->goodflagGetSignatureProfiles = new GoodflagGetSignatureProfiles($this->goodflagApiService);
    }

    /**
     * @return void
     * @throws GoodflagConfigNotFoundProblem
     */
    public function testCannotRetrieveSignatureProfilesIfGoodflagConfigurationNotFound(): void
    {
        $this->goodflagApiService->doesConfigExist = false;
        $this->expectExceptionObject(new GoodflagConfigNotFoundProblem());
        $this->goodflagGetSignatureProfiles->execute();
    }

    /**
     * @return void
     * @throws GoodflagConfigNotFoundProblem
     */
    public function testCanRetrieveSignatureProfilesIfGoodflagConfigurationExist(): void
    {
        $listSignatureProfiles = $this->goodflagGetSignatureProfiles->execute();
        $this->assertIsArray($listSignatureProfiles);
        $this->assertNotEmpty($listSignatureProfiles);
    }

    /**
     * @return void
     * @throws GoodflagConfigNotFoundProblem
     */
    public function testAllSignatureProfilesRespectRules(): void
    {
        $listSignatureProfiles = $this->goodflagGetSignatureProfiles->execute();
        $this->assertIsArray($listSignatureProfiles);
        $this->assertNotEmpty($listSignatureProfiles);

        foreach ($listSignatureProfiles as $signatureProfile) {
            $this->assertIsArray($signatureProfile);
            $this->assertArrayHasKey('id', $signatureProfile);
            $this->assertEquals('pades', $signatureProfile['signatureType']);
            $this->assertFalse($signatureProfile['isDisabled']);
        }
    }
}
