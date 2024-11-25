<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief MaarchParapheurResourceServiceMock
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\SignatureBook\Mock\Resource;

use MaarchCourrier\SignatureBook\Domain\Port\MaarchParapheurResourceServiceInterface;
use MaarchCourrier\SignatureBook\Domain\SignatureBookResource;
use MaarchCourrier\SignatureBook\Domain\SignatureBookServiceConfig;

class MaarchParapheurResourceServiceMock implements MaarchParapheurResourceServiceInterface
{
    public SignatureBookServiceConfig $config;
    public bool $updateResourceContentIsCalled = false;
    public bool $errorReturnApi = false;
    public array $errorReturnApiContent = [];
    public function setConfig(SignatureBookServiceConfig $config): void
    {
        $this->config = $config;
    }

    public function updateResourceContent(SignatureBookResource $resource, string $encodedContent, string $accessToken): bool|array
    {
        if ($this->errorReturnApi) {
            return $this->errorReturnApiContent;
        }
        $this->updateResourceContentIsCalled = true;

        return $this->updateResourceContentIsCalled;
    }
}
