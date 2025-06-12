<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Create Or Update Watermark In SignatureBook
 * @author dev@maarch.org
 */

namespace MaarchCourrier\SignatureBook\Application\Watermark;

use MaarchCourrier\Authorization\Domain\Privilege\AdminWatermarkParametersPrivilege;
use MaarchCourrier\Core\Domain\Configuration\Port\ConfigurationRepositoryInterface;
use MaarchCourrier\SignatureBook\Domain\Port\SignatureServiceConfigLoaderInterface;
use MaarchCourrier\SignatureBook\Domain\Problem\Watermark\UnableToFindTheElectronicSignatureWatermarkConfigProblem;

class CreateOrUpdateWatermarkInSignatureBook
{
    public function __construct(
        private readonly ConfigurationRepositoryInterface $configurationRepository,
        private readonly SignatureServiceConfigLoaderInterface $signatureServiceConfigLoader,
    ) {
    }

    public function execute(): void
    {
        $watermarksConfig = $this->configurationRepository->getByPrivilege(new AdminWatermarkParametersPrivilege());
        $electronicSignatureWatermarkConfig = $watermarksConfig->getValue()['electronicSignatureWatermark'] ?: [];

        if (empty($signatureBookWatermark)) {
            throw new UnableToFindTheElectronicSignatureWatermarkConfigProblem();
        }


    }
}