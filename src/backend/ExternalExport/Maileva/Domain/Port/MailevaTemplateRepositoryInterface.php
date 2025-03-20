<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Maileva Template Repository Interface
 * @author dev@maarch.org
 */

namespace MaarchCourrier\ExternalExport\Maileva\Domain\Port;

interface MailevaTemplateRepositoryInterface
{
    public function getById(int $id): ?MailevaTemplateInterface;
}
