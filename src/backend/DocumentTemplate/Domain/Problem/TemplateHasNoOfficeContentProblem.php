<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Template Has No Office Content Problem class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\DocumentTemplate\Domain\Problem;

use MaarchCourrier\Core\Domain\Problem\Problem;
use MaarchCourrier\DocumentTemplate\Domain\Port\TemplateInterface;

class TemplateHasNoOfficeContentProblem extends Problem
{
    public function __construct(TemplateInterface $template)
    {
        parent::__construct(
            "Template {$template->getLabel()} has no office content",
            400,
            [
                'id' => $template->getId(),
                'label' => $template->getLabel()
            ],
            'templateHasNoOfficeContent'
        );
    }
}
