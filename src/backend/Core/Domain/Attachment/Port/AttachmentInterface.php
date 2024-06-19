<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Attachment Interface
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Core\Domain\Attachment\Port;

use MaarchCourrier\Core\Domain\MainResource\Port\MainResourceInterface;
use MaarchCourrier\Core\Domain\User\Port\UserInterface;

interface AttachmentInterface
{
    /**
     * @return int
     */
    public function getResId(): int;

    /**
     * @return MainResourceInterface
     */
    public function getMainResource(): MainResourceInterface;

    /**
     * @return string|null
     */
    public function getTitle(): ?string;

    /**
     * @return string|null
     */
    public function getChrono(): ?string;

    /**
     * @return UserInterface
     */
    public function getTypist(): UserInterface;

    /**
     * @return int
     */
    public function getRelation(): int;

    /**
     * @return string
     */
    public function getTypeIdentifier(): string;

    /**
     * @return string
     */
    public function getTypeLabel(): string;

    /**
     * @return bool
     */
    public function isSignable(): bool;

    /**
     * @return string|null
     */
    public function getFilename(): ?string;

    /**
     * @return string|null
     */
    public function getFileFormat(): ?string;

    /**
     * @return int|null
     */
    public function getExternalDocumentId(): ?int;

    /**
     * @param int|null $externalDocumentId
     * @return self
     */
    public function setExternalDocumentId(?int $externalDocumentId): self;

    /**
     * @return int|null
     */
    public function getRecipientId(): ?int;

    /**
     * @return string|null
     */
    public function getRecipientType(): ?string;

    /**
     * @return string
     */
    public function getStatus(): string;

    public function getOriginId(): ?int;
}
