<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Retrive Ixbus Config class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\ExternalSignatureBook\Application\Goodflag;

use MaarchCourrier\Core\Domain\Configuration\Port\ConfigurationRepositoryInterface;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\GoodflagConfig;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\GoodflagPrivilege;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagConfigNotFoundProblem;

class GoodflagRetrieveConfiguration
{
    public function __construct(
        public ConfigurationRepositoryInterface $configurationRepository
    ) {
    }

    /**
     * @return GoodflagConfig
     * @throws GoodflagConfigNotFoundProblem
     */
    public function execute(): GoodflagConfig
    {
        $configuration = $this->configurationRepository->getByPrivilege(new GoodflagPrivilege());
        if ($configuration == null) {
            throw new GoodflagConfigNotFoundProblem();
        }

        $configuration = $configuration->getValue();

        return (new GoodflagConfig())
            ->setUrl($configuration['url'] ?? '')
            ->setAccessToken($configuration['accessToken'] ?? '');
    }
}
