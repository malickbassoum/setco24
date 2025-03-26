<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Shipping
 * @author dev@maarch.org
 */

namespace MaarchCourrier\ExternalExport\Domain\Maileva;

use DateTimeImmutable;
use MaarchCourrier\Core\Domain\Attachment\Port\AttachmentInterface;
use MaarchCourrier\Core\Domain\Entity\Port\EntityInterface;
use MaarchCourrier\Core\Domain\MainResource\Port\MainResourceInterface;
use MaarchCourrier\Core\Domain\User\Port\UserInterface;
use MaarchCourrier\ExternalExport\Domain\Maileva\Port\ShippingInterface;

class Shipping implements ShippingInterface
{
    private ?int $id = null;
    private UserInterface $user;
    private MainResourceInterface|AttachmentInterface $resource;
    private array $options = [];
    private float $fee;
    private EntityInterface $recipientEntity;
    private array $recipients = [];
    private string $accountId;
    private DateTimeImmutable $creationDate;
    private array $history = [];
    private ?string $sendingId = null;
    private array $attachments = [];
    private int $actionId;

    // Getters
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUser(): UserInterface
    {
        return $this->user;
    }

    public function getResource(): MainResourceInterface|AttachmentInterface
    {
        return $this->resource;
    }

    public function getResourceType(): string
    {
        return $this->resource instanceof MainResourceInterface ? 'resource' : 'attachment';
    }

    public function getOptions(): array
    {
        return $this->options;
    }

    public function getFee(): float
    {
        return $this->fee;
    }

    public function getRecipientEntity(): EntityInterface
    {
        return $this->recipientEntity;
    }

    public function getRecipients(): array
    {
        return $this->recipients;
    }

    public function getAccountId(): string
    {
        return $this->accountId;
    }

    public function getCreationDate(): DateTimeImmutable
    {
        return $this->creationDate;
    }

    public function getHistory(): array
    {
        return $this->history;
    }

    public function getSendingId(): ?string
    {
        return $this->sendingId;
    }

    public function getAttachments(): array
    {
        return $this->attachments;
    }

    public function getActionId(): int
    {
        return $this->actionId;
    }

    // Setters
    public function setId(int $id): ShippingInterface
    {
        $this->id = $id;
        return $this;
    }

    public function setUser(UserInterface $user): ShippingInterface
    {
        $this->user = $user;
        return $this;
    }

    public function setResource(MainResourceInterface|AttachmentInterface $resource): ShippingInterface
    {
        $this->resource = $resource;
        return $this;
    }

    public function setOptions(array $options): ShippingInterface
    {
        $this->options = $options;
        return $this;
    }

    public function setFee(float $fee): ShippingInterface
    {
        $this->fee = $fee;
        return $this;
    }

    public function setRecipientEntity(EntityInterface $recipientEntity): ShippingInterface
    {
        $this->recipientEntity = $recipientEntity;
        return $this;
    }

    public function setRecipients(array $recipients): ShippingInterface
    {
        $this->recipients = $recipients;
        return $this;
    }

    public function setAccountId(string $accountId): ShippingInterface
    {
        $this->accountId = $accountId;
        return $this;
    }

    public function setCreationDate(DateTimeImmutable $creationDate): ShippingInterface
    {
        $this->creationDate = $creationDate;
        return $this;
    }

    public function setHistory(array $history): ShippingInterface
    {
        $this->history = $history;
        return $this;
    }

    public function setSendingId(?string $sendingId): ShippingInterface
    {
        $this->sendingId = $sendingId;
        return $this;
    }

    public function setAttachments(array $attachments): ShippingInterface
    {
        $this->attachments = $attachments;
        return $this;
    }

    public function setActionId(int $actionId): ShippingInterface
    {
        $this->actionId = $actionId;
        return $this;
    }
}
