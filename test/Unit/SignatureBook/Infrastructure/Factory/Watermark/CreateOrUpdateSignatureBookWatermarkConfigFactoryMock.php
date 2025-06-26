<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief   Create Or Update Signature Book Watermark Config Factory Mock
 * @author  dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\SignatureBook\Infrastructure\Factory\Watermark;

use MaarchCourrier\Core\Domain\SignatureBook\Port\CreateOrUpdateSignatureBookWatermarkConfigFactoryInterface;
use MaarchCourrier\SignatureBook\Application\Watermark\CreateOrUpdateSignatureBookWatermarkConfiguration;
use MaarchCourrier\Tests\Unit\SignatureBook\Spy\SignatureBookWatermarkConfigurationServiceSpy;

class CreateOrUpdateSignatureBookWatermarkConfigFactoryMock implements
    CreateOrUpdateSignatureBookWatermarkConfigFactoryInterface
{

    public static function create(): CreateOrUpdateSignatureBookWatermarkConfiguration
    {
        return new CreateOrUpdateSignatureBookWatermarkConfiguration(
            new SignatureBookWatermarkConfigurationServiceSpy()
        );
    }
}
