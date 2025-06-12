<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Retrieve SignatureBook Watermark Configuration
 * @author dev@maarch.org
 */

namespace MaarchCourrier\SignatureBook\Application\Watermark;

use MaarchCourrier\SignatureBook\Domain\Watermark\Port\SignatureBookWatermarkConfigurationServiceInterface;

class RetrieveSignatureBookWatermarkConfiguration
{
    public function __construct(
        private readonly SignatureBookWatermarkConfigurationServiceInterface $watermarkConfigurationService
    ) {
    }

    public function execute(): array
    {
        $this->watermarkConfigurationService->loadConfig();
        $config = $this->watermarkConfigurationService->fetchWatermarkConfiguration();
        return $config['configuration'] ?? [];
    }
}