<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Template Repository Mock
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\Template\Mock;

use MaarchCourrier\Core\Domain\Template\Port\TemplateInterface;
use MaarchCourrier\Core\Domain\Template\Port\TemplateRepositoryInterface;
use MaarchCourrier\Template\Domain\Template;

class TemplateRepositoryMock implements TemplateRepositoryInterface
{
    public bool $isTemplateFound = true;
    public array $templates = [];

    public function getById(int $id): ?TemplateInterface
    {
        if (!$this->isTemplateFound) {
            return null;
        }

        return (new Template())
            ->setId(1)
            ->setLabel('My Test Template')
            ->setType('TXT')
            ->setSignaturePositions([]);
    }

    public function getByIds(array $ids): array
    {
        return $this->templates;
    }
}
