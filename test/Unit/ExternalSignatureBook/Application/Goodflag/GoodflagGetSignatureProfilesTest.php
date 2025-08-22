<?php

namespace MaarchCourrier\Tests\Unit\ExternalSignatureBook\Application\Goodflag;

use MaarchCourrier\ExternalSignatureBook\Application\Goodflag\GoodflagGetSignatureProfiles;
use MaarchCourrier\ExternalSignatureBook\Application\Goodflag\GoodflagRetrieveConfiguration;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagConfigNotFoundProblem;
use MaarchCourrier\Tests\Unit\Core\Mock\ConfigurationRepositoryMock;
use MaarchCourrier\Tests\Unit\ExternalSignatureBook\Mock\ExternalSignatureBookConfigServiceMock;
use MaarchCourrier\Tests\Unit\ExternalSignatureBook\Mock\Goodflag\GoodflagApiServiceMock;
use PHPUnit\Framework\TestCase;

class GoodflagGetSignatureProfilesTest extends TestCase
{
    public ConfigurationRepositoryMock $configurationRepository;
    public GoodflagApiServiceMock $goodflagApiService;
    public GoodflagGetSignatureProfiles $goodflagGetSignatureProfiles;
    public ExternalSignatureBookConfigServiceMock $externalSignatureBookConfigServiceMock;

    protected function setUp(): void
    {
        $this->configurationRepository = new ConfigurationRepositoryMock();
        $this->externalSignatureBookConfigServiceMock = new ExternalSignatureBookConfigServiceMock();
        $this->goodflagApiService = new GoodflagApiServiceMock();

        $this->goodflagGetSignatureProfiles = new GoodflagGetSignatureProfiles(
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
    public function testCannotRetrieveSignatureProfilesIfGoodflagConfigurationNotFound(): void
    {
        $this->configurationRepository->doesExist = false;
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
