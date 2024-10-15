<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief External Signature Book Config Interface
 * @author dev@maarch.org
 */

namespace MaarchCourrier\ExternalSignatureBook\Domain\Port;

use MaarchCourrier\ExternalSignatureBook\Domain\Ixbus\Port\IxbusConfigInterface;

interface ExternalSignatureBookConfigInterface
{
    public function getId(): string;
    public function setId(string $id): self;
    // TODO: in the future change config type to accept multiple connectors
    public function getConfig(): IxbusConfigInterface;
    public function setConfig(IxbusConfigInterface $config): self;
}
