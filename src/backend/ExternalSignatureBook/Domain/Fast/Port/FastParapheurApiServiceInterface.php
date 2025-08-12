<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See the LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 * @brief Fast Parapheur Api Service Interface
 * @author dev@maarch.org
 */

namespace MaarchCourrier\ExternalSignatureBook\Domain\Fast\Port;

use DateTimeImmutable;

interface FastParapheurApiServiceInterface
{
    public function getHistory(string $externalDocumentId): array;

    public function getUsers(): array;
}