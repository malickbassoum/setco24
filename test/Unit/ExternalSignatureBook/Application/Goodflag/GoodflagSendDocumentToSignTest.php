<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Goodflag Send Document To Sign Test class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\ExternalSignatureBook\Application\Goodflag;

use MaarchCourrier\ExternalSignatureBook\Application\Goodflag\GoodflagRetrieveConfiguration;
use MaarchCourrier\ExternalSignatureBook\Application\Goodflag\GoodflagSendDocumentToSign;
use MaarchCourrier\Tests\Unit\Attachment\AttachmentFileRetrieverFactoryMock;
use MaarchCourrier\Tests\Unit\Core\Mock\ConfigurationRepositoryMock;
use MaarchCourrier\Tests\Unit\ExternalSignatureBook\Mock\Goodflag\GoodflagApiServiceMock;
use MaarchCourrier\Tests\Unit\ExternalSignatureBook\Mock\Goodflag\GoodflagWorkflowDatabaseServiceMock;
use MaarchCourrier\Tests\Unit\MainResource\Factory\RetrieveMainResourceFileFactoryMock;
use MaarchCourrier\Tests\Unit\MainResource\Mock\MainResourceRepositoryMock;
use PHPUnit\Framework\TestCase;
class GoodflagSendDocumentToSignTest extends TestCase
{
    public ConfigurationRepositoryMock $configurationRepository;
    public GoodflagApiServiceMock $goodflagApiService;
    public MainResourceRepositoryMock $mainResourceRepository;
    public GoodflagWorkflowDatabaseServiceMock $goodflagWorkflowDatabaseService;

    public GoodflagSendDocumentToSign $goodflagSendDocumentToSign;
    protected function setUp(): void
    {
        $this->configurationRepository = new ConfigurationRepositoryMock();
        $this->goodflagApiService = new GoodflagApiServiceMock();
        $goodflagRetrieveConfiguration = new GoodflagRetrieveConfiguration($this->configurationRepository);

        $this->mainResourceRepository = new MainResourceRepositoryMock();
        $this->goodflagWorkflowDatabaseService = new GoodflagWorkflowDatabaseServiceMock();

        $this->goodflagSendDocumentToSign = new GoodflagSendDocumentToSign(
            $goodflagRetrieveConfiguration,
            $this->goodflagApiService,
            $this->mainResourceRepository,
            new RetrieveMainResourceFileFactoryMock(),
            new AttachmentFileRetrieverFactoryMock(),
            $this->goodflagWorkflowDatabaseService
        );
    }
}
