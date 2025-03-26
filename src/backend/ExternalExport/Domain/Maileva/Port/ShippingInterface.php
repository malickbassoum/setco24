<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Shipping Interface
 * @author dev@maarch.org
 */

namespace MaarchCourrier\ExternalExport\Domain\Maileva\Port;

use DateTimeImmutable;
use MaarchCourrier\Core\Domain\Attachment\Port\AttachmentInterface;
use MaarchCourrier\Core\Domain\Entity\Port\EntityInterface;
use MaarchCourrier\Core\Domain\MainResource\Port\MainResourceInterface;
use MaarchCourrier\Core\Domain\User\Port\UserInterface;

interface ShippingInterface
{
    // Getters
    public function getId(): ?int;

    public function getUser(): UserInterface;

    public function getResource(): MainResourceInterface|AttachmentInterface;

    public function getResourceType(): string;

    public function getOptions(): array;

    public function getFee(): float;

    public function getRecipientEntity(): EntityInterface;

    public function getRecipients(): array;

    public function getAccountId(): string;

    public function getCreationDate(): DateTimeImmutable;

    public function getHistory(): array;

    public function getSendingId(): ?string;

    public function getAttachments(): array;

    public function getActionId(): int;


    // Setters
    public function setId(int $id): self;

    public function setUser(UserInterface $user): self;

    public function setResource(MainResourceInterface|AttachmentInterface $resource): self;

    public function setOptions(array $options): self;

    public function setFee(float $fee): self;

    public function setRecipientEntity(EntityInterface $recipientEntity): self;

    public function setRecipients(array $recipients): self;

    public function setAccountId(string $accountId): self;

    public function setCreationDate(DateTimeImmutable $creationDate): self;

    public function setHistory(array $history): self;

    public function setSendingId(?string $sendingId): self;

    public function setAttachments(array $attachments): self;

    public function setActionId(int $actionId): self;
}
