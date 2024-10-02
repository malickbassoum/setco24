<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Template Repository
 * @author dev@maarch.org
 */

namespace MaarchCourrier\DocumentTemplate\Infrastructure\Repository;

use Exception;
use MaarchCourrier\DocumentTemplate\Domain\Port\TemplateInterface;
use MaarchCourrier\DocumentTemplate\Domain\Port\TemplateRepositoryInterface;
use MaarchCourrier\DocumentTemplate\Domain\Template;
use Template\models\TemplateModel;

class TemplateRepository implements TemplateRepositoryInterface
{
    /**
     * @throws Exception
     */
    public function getById(int $id): ?TemplateInterface
    {
        $template = TemplateModel::getById(['id' => $id]);

        if (empty($template)) {
            return null;
        }

        return Template::createFromArray($template);
    }
}
