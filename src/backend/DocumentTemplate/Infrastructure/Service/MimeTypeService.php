<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Mime Type Service
 * @author dev@maarch.org
 */

namespace MaarchCourrier\DocumentTemplate\Infrastructure\Service;

use MaarchCourrier\DocumentTemplate\Domain\Port\MimeTypeServiceInterface;

class MimeTypeService implements MimeTypeServiceInterface
{
    private const AUTHORIZED_MIMETYPES = [
        'application/zip',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'application/vnd.ms-excel',
        'application/vnd.ms-powerpoint',
        'application/vnd.openxmlformats-officedocument.presentationml.slideshow',
        'application/vnd.oasis.opendocument.text',
        'application/vnd.oasis.opendocument.presentation',
        'application/vnd.oasis.opendocument.spreadsheet',
        'application/octet-stream'
    ];

    public function isAuthorizedMimeType(string $mimeType): bool
    {
        return in_array($mimeType, self::AUTHORIZED_MIMETYPES, true);
    }

    public function getAuthorizedMimeTypes(): array
    {
        return self::AUTHORIZED_MIMETYPES;
    }
}
