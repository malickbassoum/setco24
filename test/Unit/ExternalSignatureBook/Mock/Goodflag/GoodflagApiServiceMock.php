<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Goodflag Api Service Mock class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\ExternalSignatureBook\Mock\Goodflag;

use MaarchCourrier\Core\Domain\Port\CurlErrorInterface;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Port\GoodflagApiServiceInterface;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Port\GoodflagConfigInterface;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Port\GoodflagInstanceConfigInterface;

class GoodflagApiServiceMock implements GoodflagApiServiceInterface
{
    public function setConfig(
        GoodflagConfigInterface $goodflagConfig,
        ?GoodflagInstanceConfigInterface $goodflagInstanceConfig = null
    ): void {
        // TODO: Implement setConfig() method.
    }

    public function retrieveSignatureProfiles(): CurlErrorInterface|array
    {
        return [];
    }

    public function retrieveConsentPages(): CurlErrorInterface|array
    {
        return [];
    }
}
