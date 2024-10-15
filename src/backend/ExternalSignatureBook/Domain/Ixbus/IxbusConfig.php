<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Ixbus Configuration class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\ExternalSignatureBook\Domain\Ixbus;

use JsonSerializable;
use MaarchCourrier\ExternalSignatureBook\Domain\Ixbus\Port\IxbusConfigInterface;

class IxbusConfig implements IxbusConfigInterface, JsonSerializable
{
    private string $id;
    private array $instances;

    public function getId(): string
    {
        return $this->id;
    }

    public function setId(string $id): IxbusConfigInterface
    {
        $this->id = $id;
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getInstances(): array
    {
        return $this->instances;
    }

    /**
     * @inheritDoc
     */
    public function setInstances(array $instances): IxbusConfigInterface
    {
        $this->instances = $instances;
        return $this;
    }

    public function jsonSerialize(): array
    {
        return [
            'id' => $this->getId(),
            'instances' => $this->getInstances()
        ];
    }
}
