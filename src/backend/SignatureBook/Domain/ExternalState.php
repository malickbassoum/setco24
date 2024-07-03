<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief ExternalState class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\SignatureBook\Domain;

use MaarchCourrier\Core\Domain\SignatureBook\Port\ExternalStateInterface;

class ExternalState implements ExternalStateInterface
{
    private ?bool $hasStampSignature = null;
    private ?bool $hasDigitalSignature = null;

    /**
     * @return bool|null
     */
    public function getHasStampSignature(): ?bool
    {
        return $this->hasStampSignature;
    }

    /**
     * @param  bool|null  $hasStampSignature
     * @return $this
     */
    public function setHasStampSignature(?bool $hasStampSignature): ExternalState
    {
        $this->hasStampSignature = $hasStampSignature;
        return $this;
    }

    /**
     * @return bool|null
     */
    public function getHasDigitalSignature(): ?bool
    {
        return $this->hasDigitalSignature;
    }

    /**
     * @param  bool|null  $hasDigitalSignature
     * @return $this
     */
    public function setHasDigitalSignature(?bool $hasDigitalSignature): ExternalState
    {
        $this->hasDigitalSignature = $hasDigitalSignature;
        return $this;
    }

    public static function createFromString(string $externalState): ExternalStateInterface
    {
        $decoded = json_decode($externalState, true);

        return (new ExternalState())
            ->setHasStampSignature($decoded['hasDigitalSignature'] ?? null)
            ->setHasDigitalSignature($decoded['hasStampSignature'] ?? null);
    }
}
