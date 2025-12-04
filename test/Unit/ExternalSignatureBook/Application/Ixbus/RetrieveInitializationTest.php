<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Retrieve Instances Test class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\ExternalSignatureBook\Application\Ixbus;

use MaarchCourrier\ExternalSignatureBook\Application\Ixbus\RetrieveConfig;
use MaarchCourrier\ExternalSignatureBook\Application\Ixbus\RetrieveInitialization;
use MaarchCourrier\ExternalSignatureBook\Domain\ExternalSignatureBookType;
use MaarchCourrier\Tests\Unit\ExternalSignatureBook\Mock\ExternalSignatureBookConfigServiceMock;
use MaarchCourrier\Tests\Unit\ExternalSignatureBook\Mock\Ixbus\IxbusApiServiceMock;
use PHPUnit\Framework\TestCase;

class RetrieveInitializationTest extends TestCase
{
    public ExternalSignatureBookConfigServiceMock $externalSignatureBookConfigServiceMock;
    public RetrieveConfig $retrieveConfig;
    public IxbusApiServiceMock $apiService;
    public RetrieveInitialization $retrieveInitialization;

    protected function setUp(): void
    {
        $this->externalSignatureBookConfigServiceMock = new ExternalSignatureBookConfigServiceMock();
        $this->externalSignatureBookConfigServiceMock->useConfig = ExternalSignatureBookType::IXBUS;
        $this->retrieveConfig = new RetrieveConfig(
            $this->externalSignatureBookConfigServiceMock
        );
        $this->apiService = new IxbusApiServiceMock();

        $this->retrieveInitialization = new RetrieveInitialization(
            $this->retrieveConfig,
            $this->apiService
        );
    }

    public function testGetInitFromOldConfig(): void
    {
        $this->externalSignatureBookConfigServiceMock->useNewIxbusConfig = false;
        $this->externalSignatureBookConfigServiceMock->useOldIxbusConfig = true;

        $init = $this->retrieveInitialization->getInitialize();

        $this->assertArrayNotHasKey('instances', $init);
        $this->assertArrayHasKey('natures', $init);
    }

    public function testGetInitFromNewConfig(): void
    {
        $init = $this->retrieveInitialization->getInitialize();

        $this->assertArrayNotHasKey('natures', $init);
        $this->assertArrayHasKey('instances', $init);
    }
}
