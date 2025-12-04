<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief   Retrieve Signature Book Watermark Config Factory Mock
 * @author  dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\SignatureBook\Infrastructure\Factory\Watermark;

use MaarchCourrier\Core\Domain\SignatureBook\Port\RetrieveSignatureBookWatermarkConfigFactoryInterface;
use MaarchCourrier\SignatureBook\Application\Watermark\RetrieveSignatureBookWatermarkConfiguration;
use MaarchCourrier\Tests\Unit\SignatureBook\Spy\SignatureBookWatermarkConfigurationServiceSpy;

class RetrieveSignatureBookWatermarkConfigFactoryMock implements RetrieveSignatureBookWatermarkConfigFactoryInterface
{
    public function create(): RetrieveSignatureBookWatermarkConfiguration
    {
        return new RetrieveSignatureBookWatermarkConfiguration(
            new SignatureBookWatermarkConfigurationServiceSpy()
        );
    }
}
