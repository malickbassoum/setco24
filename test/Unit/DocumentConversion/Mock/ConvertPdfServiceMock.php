<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief   Convert Pdf Service Mock
 * @author  dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\DocumentConversion\Mock;

use MaarchCourrier\DocumentConversion\Domain\Port\ConvertPdfServiceInterface;

class ConvertPdfServiceMock implements ConvertPdfServiceInterface
{
    public bool $isConvertable = true;
    public bool $isConvertSuccessful = true;

    /**
     * @param string $extension
     *
     * @return bool
     */
    public function canConvert(string $extension): bool
    {
        return $this->isConvertable;
    }

    public function getAttachmentPdfById(int $id): array
    {
        if (!$this->isConvertSuccessful) {
            return ['errors' => 'Error from test'];
        }
        return [
            'id'           => $id,
            'docserver_id' => 'DOCSERVER_OF_CONVERTED_DOCS',
            'path'         => 'DOCSERVER_PATH_OF_CONVERTED_DOCS/',
            'filename'     => 'CONVERTED_FILE_NAME',
            'fingerprint'  => 'CONVERTED_FILE_FINGERPRINT'
        ];
    }
}
