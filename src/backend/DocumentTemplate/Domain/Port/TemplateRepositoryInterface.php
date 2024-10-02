<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Template Repository Interface
 * @author dev@maarch.org
 */

namespace MaarchCourrier\DocumentTemplate\Domain\Port;

interface TemplateRepositoryInterface
{
    public function getById(int $id): ?TemplateInterface;
}
