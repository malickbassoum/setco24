<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Convert Thumbnail Service
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\DocumentConversion\Mock;

use MaarchCourrier\DocumentConversion\Domain\Port\ConvertThumbnailServiceInterface;

class ConvertThumbnailServiceMock implements ConvertThumbnailServiceInterface
{
    public bool $isConvertOnePageFromFileContentSuccessful = true;

    public function convertOnePageFromFileContent(string $fileContent, string $fileFormat, int $page): array
    {
        if ($this->isConvertOnePageFromFileContentSuccessful) {
            return ['fileContent' => "converted image file content", 'pageCount' => 1];
        } else {
            return ['errors' => "Error from test"];
        }
    }
}
