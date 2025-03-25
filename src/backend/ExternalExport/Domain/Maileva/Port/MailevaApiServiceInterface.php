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

namespace MaarchCourrier\ExternalExport\Domain\Maileva\Port;

use MaarchCourrier\Core\Domain\Problem\Problem;

interface MailevaApiServiceInterface
{
    public function setConfig(array $mailevaConfig, MailevaTemplateInterface $template): void;

    public function getAuthToken(): bool;

    public function createSending(array $body): string;

    public function setDocumentForSending(string $sendingId, string $fileName, string $fileContent): void;

    public function setRecipientForSending(string $sendingId, array $recipient): string;

    public function setSendingOptions(string $sendingId, array $options): void;

    public function send(string $sendingId): void;
}
