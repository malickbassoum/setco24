<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Ixbus Api Service Interface class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\ExternalSignatureBook\Domain\Port;

use MaarchCourrier\Core\Domain\Port\CurlErrorInterface;
use MaarchCourrier\ExternalSignatureBook\Domain\Ixbus\Port\IxbusConfigInterface;
use MaarchCourrier\ExternalSignatureBook\Domain\Ixbus\Port\IxbusInstanceConfigInterface;

interface IxbusApiServiceInterface
{
    public function getNature(IxbusConfigInterface|IxbusInstanceConfigInterface $config): CurlErrorInterface|array;
    public function getNatureById(
        IxbusConfigInterface|IxbusInstanceConfigInterface $config,
        string $id
    ): CurlErrorInterface|array;
    public function getEditorUsersFromNatureById(
        IxbusConfigInterface|IxbusInstanceConfigInterface $config,
        string $id
    ): CurlErrorInterface|array;
}
