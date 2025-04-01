<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Message Exchange File Service Mock class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\MessageExchangeService\Mock;

use MaarchCourrier\Core\Domain\MessageExchange\Port\MessageExchangeFileServiceInterface;

class MessageExchangeFileServiceMock implements MessageExchangeFileServiceInterface
{
    public bool $doesFileExist = true;

    /**
     * @param int $id
     *
     * @return array An empty array if no file was found, or an array that contains:
     *         - 'fileContent': File content.
     *         - 'filename': File name.
     */
    public function getFileNameAndContentById(int $id): array
    {
        if (!$this->doesFileExist) {
            return [];
        }

        return ['fileContent' => 'file-content', 'filename' => "test.zip"];
    }
}
