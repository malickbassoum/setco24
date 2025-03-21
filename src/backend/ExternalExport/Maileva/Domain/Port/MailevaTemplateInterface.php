<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Maileva Template Interface
 * @author dev@maarch.org
 */

namespace MaarchCourrier\ExternalExport\Maileva\Domain\Port;

use DateTimeImmutable;

interface MailevaTemplateInterface
{
    // Getters
    public function getId(): int;

    public function getLabel(): string;

    public function getDescription(): string;

    public function getOptions(): array;

    public function getFee(): array;

    public function getEntities(): ?array;

    public function getAccount(): array;

    public function getSubscriptions(): array;

    public function getTokenMinLat(): DateTimeImmutable;

    // Setters
    public function setId(int $id): self;

    public function setLabel(string $label): self;

    public function setDescription(string $description): self;

    public function setOptions(array $options): self;

    public function setFee(array $fee): self;

    public function setEntities(?array $entities): self;

    public function setAccount(array $account): self;

    public function setSubscriptions(array $subscriptions): self;

    public function setTokenMinLat(DateTimeImmutable $tokenMinLat): self;
}
