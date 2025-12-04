<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Attachment File Retriever Factory Mock
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\Attachment;

use MaarchCourrier\Attachment\Application\AttachmentFileRetriever;
use MaarchCourrier\Core\Domain\Attachment\Port\AttachmentFileRetrieverFactoryInterface;
use MaarchCourrier\DocumentStorage\Application\FilePathBuilder;
use MaarchCourrier\Tests\Unit\Attachment\Mock\AttachmentRepositoryMock;
use MaarchCourrier\Tests\Unit\DocumentConversion\Mock\ConvertPdfServiceMock;
use MaarchCourrier\Tests\Unit\DocumentStorage\Mock\DocServerRepositoryMock;
use MaarchCourrier\Tests\Unit\DocumentStorage\Mock\DocServerTypeRepositoryMock;
use MaarchCourrier\Tests\Unit\DocumentStorage\Mock\FileSystemServiceMock;

class AttachmentFileRetrieverFactoryMock implements AttachmentFileRetrieverFactoryInterface
{
    public static ?FileSystemServiceMock $fileSystemServiceMock = null;

    public static function create(): AttachmentFileRetriever
    {
        if (self::$fileSystemServiceMock == null) {
            self::$fileSystemServiceMock = new FileSystemServiceMock();
        }

        return new AttachmentFileRetriever(
            new AttachmentRepositoryMock(),
            new ConvertPdfServiceMock(),
            new FilePathBuilder(
                new DocServerRepositoryMock(new DocServerTypeRepositoryMock()),
                self::$fileSystemServiceMock
            )
        );
    }
}
