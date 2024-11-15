<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief   UpdateResourceContentInSignatoryBook test
 * @author  dev@maarch.org
 */

namespace SignatureBook\Application\Resource;
use MaarchCourrier\SignatureBook\Application\Resource\UpdateResourceContentInSignatoryBook;
use MaarchCourrier\Tests\Unit\SignatureBook\Mock\Action\SignatureServiceJsonConfigLoaderMock;
use PHPUnit\Framework\TestCase;
class UpdateResourceContentInSignatoryBookTest extends TestCase
{
    private UpdateResourceContentInSignatoryBook $updateResourceContentInSignatoryBook;
    private SignatureServiceJsonConfigLoaderMock $signatureServiceJsonConfigLoaderMock;

    protected function setUp(): void
    {

    }

    protected function tearDown(): void
    {

    }
}
