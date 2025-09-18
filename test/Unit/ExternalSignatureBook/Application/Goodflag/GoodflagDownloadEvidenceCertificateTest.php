<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Goodflag Download Evidence Certificate Test class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\ExternalSignatureBook\Application\Goodflag;

use MaarchCourrier\ExternalSignatureBook\Application\Goodflag\GoodflagDownloadEvidenceCertificate;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagApiCouldNotDownloadEvidenceCertificateProblem;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagConfigNotFoundProblem;
use MaarchCourrier\Tests\Unit\Core\Mock\ConfigurationRepositoryMock;
use MaarchCourrier\Tests\Unit\ExternalSignatureBook\Mock\Goodflag\GoodflagApiServiceMock;
use PHPUnit\Framework\TestCase;

class GoodflagDownloadEvidenceCertificateTest extends TestCase
{
    public GoodflagDownloadEvidenceCertificate $goodflagDownloadEvidenceCertificate;
    public ConfigurationRepositoryMock $configurationRepository;
    public GoodflagApiServiceMock $goodflagApiService;

    protected function setUp(): void
    {
        $this->configurationRepository = new ConfigurationRepositoryMock();
        $this->goodflagApiService = new GoodflagApiServiceMock();
        $this->goodflagDownloadEvidenceCertificate = new GoodflagDownloadEvidenceCertificate($this->goodflagApiService);
    }

    /**
     * @return void
     * @throws GoodflagConfigNotFoundProblem
     */
    public function testCannotRetrieveDownloadCertificateIfGoodflagConfigurationNotFound(): void
    {
        $this->goodflagApiService->doesConfigExist = false;
        $this->expectExceptionObject(new GoodflagConfigNotFoundProblem());
        $this->goodflagDownloadEvidenceCertificate->execute('goodflag_workflow_id');
    }

    /**
     * @return void
     * @throws GoodflagConfigNotFoundProblem
     */
    public function testCannotRetrieveDownloadCertificateOnApiRequestError(): void
    {
        $this->goodflagApiService->curlRequestWebhookErrorDownloadCertificate = "Error on retrieve certificate";
        $this->expectExceptionObject(
            new GoodflagApiCouldNotDownloadEvidenceCertificateProblem(
                "Error on retrieve certificate",
                400
            )
        );

        $this->goodflagDownloadEvidenceCertificate->execute('goodflag_workflow_id');
    }

    public function testCanRetrieveDownloadCertificate(): void
    {
        $return = $this->goodflagDownloadEvidenceCertificate->execute('goodflag_workflow_id');

        $this->assertEquals("content_certificate", $return);
    }
}
