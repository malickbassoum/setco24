<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Main Resource Interface
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Core\Domain\MainResource\Port;

use MaarchCourrier\Core\Domain\User\Port\UserInterface;

interface MainResourceInterface
{
    /**
     * @return int
     */
    public function getResId(): int;

    /**
     * @return string|null
     */
    public function getSubject(): ?string;

    /**
     * @return UserInterface
     */
    public function getTypist(): UserInterface;

    /**
     * @return string|null
     */
    public function getChrono(): ?string;

    /**
     * @return string|null
     */
    public function getFilename(): ?string;

    /**
     * @return string|null
     */
    public function getFileFormat(): ?string;

    /**
     * @return bool|null
     */
    public function isInSignatureBook(): ?bool;

    /**
     * @return int|null
     */
    public function getExternalDocumentId(): ?int;

    /**
     * @param int|null $externalDocumentId
     * @return self
     */
    public function setExternalDocumentId(?int $externalDocumentId): self;
}
