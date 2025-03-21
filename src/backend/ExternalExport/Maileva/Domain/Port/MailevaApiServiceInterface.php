<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Maileva Api Service Interface
 * @author dev@maarch.org
 */

namespace MaarchCourrier\ExternalExport\Maileva\Domain\Port;

interface MailevaApiServiceInterface
{
    public function setConfig(array $mailevaConfig): void;

    public function fetchAuthToken(): array|bool;

    public function createSending(array $body): array;

    public function setDocumentForSending(int $sendingId, string $fileContent): array;

    public function setRecipientForSending(int $sendingId, array $recipient): array;

    public function setSendingOptions(int $sendingId, array $options): array;

    public function send(int $sendingId): array;
}
