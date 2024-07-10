<?php

namespace MaarchCourrier\Core\Domain\SignatureBook\Port;

interface HasSignatureInterface
{
    public function getHasStampSignature(): ?bool;
    public function getHasDigitalSignature(): ?bool;
}