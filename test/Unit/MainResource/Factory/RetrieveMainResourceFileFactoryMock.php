<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Retrieve Main Resource File Factory Mock
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\MainResource\Factory;

use MaarchCourrier\Core\Domain\MainResource\Port\RetrieveMainResourceFileFactoryInterface;
use MaarchCourrier\Tests\app\resource\Mock\ResourceDataMock;
use MaarchCourrier\Tests\app\resource\Mock\ResourceFileMock;
use Resource\Application\RetrieveDocserverAndFilePath;
use Resource\Application\RetrieveResource;

class RetrieveMainResourceFileFactoryMock implements RetrieveMainResourceFileFactoryInterface
{
    public static ?ResourceFileMock $resourceFileMock = null;

    public static function create(): RetrieveResource
    {
        $resourceRepository = new ResourceDataMock();
        if (self::$resourceFileMock == null) {
            self::$resourceFileMock = new ResourceFileMock();
        }

        return new RetrieveResource(
            $resourceRepository,
            self::$resourceFileMock,
            new RetrieveDocserverAndFilePath($resourceRepository, self::$resourceFileMock)
        );
    }
}
