<?php

namespace MaarchCourrier\Tests\Unit\ExternalSignatureBook\Application\Goodflag;

use MaarchCourrier\ExternalSignatureBook\Application\Goodflag\GoodflagCreateTemplate;
use MaarchCourrier\ExternalSignatureBook\Application\Goodflag\GoodflagGetConsentPages;
use MaarchCourrier\ExternalSignatureBook\Application\Goodflag\GoodflagGetSignatureProfiles;
use MaarchCourrier\ExternalSignatureBook\Application\Goodflag\GoodflagRetrieveConfiguration;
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
}
