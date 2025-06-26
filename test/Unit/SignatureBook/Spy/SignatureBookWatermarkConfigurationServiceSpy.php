<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Signature Book Watermark Configuration Service Spy
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\SignatureBook\Spy;

use MaarchCourrier\SignatureBook\Domain\Watermark\Port\SignatureBookWatermarkConfigurationServiceInterface;

class SignatureBookWatermarkConfigurationServiceSpy implements SignatureBookWatermarkConfigurationServiceInterface
{
    public bool $isUpdate = false;

    public function loadConfig(): SignatureBookWatermarkConfigurationServiceInterface
    {
        return $this;
    }

    public function fetch(): array
    {
        return [
            'enabled'     => true,
            'font'        => 'courierB',
            'text'        => 'Signé électroniquement par [user_firstname] [user_lastname] le [current_date]',
            'angle'       => 0,
            'fontSize'    => 5,
            'fontColor'   => '#813d9c',
            'xPosition'   => 10,
            'yPosition'   => 800,
            'dateFormat'  => 'Y-m-d H:i:s',
            'fontOpacity' => 0.5
        ];
    }

    public function update(array $config): void
    {
        $this->isUpdate = true;
    }
}
