<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Maileva Template Repository Mock class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\ExternalExport\Mock\Maileva;

use DateTimeImmutable;
use MaarchCourrier\ExternalExport\Domain\Maileva\MailevaTemplate;
use MaarchCourrier\ExternalExport\Domain\Maileva\Port\MailevaTemplateInterface;
use MaarchCourrier\ExternalExport\Domain\Maileva\Port\MailevaTemplateRepositoryInterface;

class MailevaTemplateRepositoryMock implements MailevaTemplateRepositoryInterface
{
    public bool $doesTemplateExist = true;
    public ?MailevaTemplate $template = null;

    public function getById(int $id): ?MailevaTemplateInterface
    {
        if (!$this->doesTemplateExist) {
            return null;
        }

        if ($this->template == null) {
            $this->template = (new MailevaTemplate())
                ->setId(1)
                ->setLabel('Test template')
                ->setDescription('Test description')
                ->setOptions([])
                ->setFee([])
                ->setEntities(null)
                ->setAccount([])
                ->setSubscriptions([])
                ->setTokenMinLat(new DateTimeImmutable());
        }

        return $this->template;
    }
}
