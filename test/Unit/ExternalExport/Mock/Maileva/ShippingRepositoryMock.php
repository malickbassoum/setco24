<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Shipping Repository Mock class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\ExternalExport\Mock\Maileva;

use MaarchCourrier\ExternalExport\Domain\Maileva\Port\ShippingInterface;
use MaarchCourrier\ExternalExport\Domain\Maileva\Port\ShippingRepositoryInterface;

class ShippingRepositoryMock implements ShippingRepositoryInterface
{
    public function create(ShippingInterface $shipping): void
    {
    }
}
