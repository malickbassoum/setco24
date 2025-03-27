<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Send To Maileva Test class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\ExternalExport\Applcation\Maileva;

use MaarchCourrier\ExternalExport\Application\Maileva\SendToMaileva;
use PHPUnit\Framework\TestCase;

class SendToMailevaTest extends TestCase
{
    public SendToMaileva $SendToMaileva;

    public function setUp(): void
    {
        $this->SendToMaileva = new SendToMaileva();
    }
}
