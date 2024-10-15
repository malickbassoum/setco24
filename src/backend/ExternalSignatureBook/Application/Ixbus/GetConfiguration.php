<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Ixbus Get Configuration class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\ExternalSignatureBook\Application\Ixbus;

use MaarchCourrier\DocumentStorage\Domain\Port\FileSystemServiceInterface;
use MaarchCourrier\ExternalSignatureBook\Domain\Ixbus\IxbusConfig;
use MaarchCourrier\ExternalSignatureBook\Domain\Ixbus\Port\IxbusConfigInterface;

class GetConfiguration
{
    public function __construct(
        public readonly FileSystemServiceInterface $fileSystemService
    ) {
    }

    public function get(): IxbusConfigInterface
    {
        $loadedXml = $this->fileSystemService->
        return new IxbusConfig();
    }
}
