<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief External State Interface
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Core\Domain\SignatureBook\Port;

interface ExternalStateInterface
{
    public function getHasStampSignature(): ?bool;
    public function setHasStampSignature(?bool $hasStampSignature): self;
    public function getHasDigitalSignature(): ?bool;
    public function setHasDigitalSignature(?bool $hasDigitalSignature): self;
    public static function createFromString(string $externalState): ExternalStateInterface;
}
