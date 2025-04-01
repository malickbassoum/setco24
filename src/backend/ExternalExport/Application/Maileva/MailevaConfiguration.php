<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Fetch Maileva Configuration class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\ExternalExport\Application\Maileva;

use MaarchCourrier\Core\Domain\Configuration\Port\ConfigurationRepositoryInterface;
use MaarchCourrier\ExternalExport\Domain\Maileva\MailevaPrivilege;
use MaarchCourrier\ExternalExport\Domain\Maileva\Problem\MailevaConfigNotFoundProblem;
use MaarchCourrier\ExternalExport\Domain\Maileva\Problem\MailevaIsDisabledProblem;

class MailevaConfiguration
{
    public function __construct(
        public ConfigurationRepositoryInterface $configurationRepository,
    ) {
    }

    /**
     * @throws MailevaConfigNotFoundProblem
     * @throws MailevaIsDisabledProblem
     */
    public function getMailevaConfiguration(): array
    {
        $mailevaConfig = ['enabled' => false];

        $configuration = $this->configurationRepository->getByPrivilege(new MailevaPrivilege());

        if ($configuration == null) {
            throw new MailevaConfigNotFoundProblem();
        }

        $configuration = $configuration->getValue();

        if (!($configuration['enabled'] ?? false)) {
            throw new MailevaIsDisabledProblem();
        }

        $mailevaConfig['enabled'] = $configuration['enabled'];
        $mailevaConfig['connectionUri'] = rtrim($configuration['authUri'], '/');
        $mailevaConfig['uri'] = rtrim($configuration['uri'], '/');

        if (!empty($mailevaConfig['uri']) && $mailevaConfig['uri'] == 'https://api.maileva.com') {
            $mailevaConfig['clientId'] = 'MAARCH';
            $mailevaConfig['clientSecret'] = '2GjUnmwE7e6U9WKovvAOUPA3WCJ1DaGi';
        }
        if (!empty($mailevaConfig['uri']) && $mailevaConfig['uri'] == 'https://api.sandbox.maileva.net') {
            $mailevaConfig['clientId'] = 'MAARCH-sandbox';
            $mailevaConfig['clientSecret'] = 'mWHPb3KDMvgHtuDJYCMgadxzi9i2PzDh';
        }

        return $mailevaConfig;
    }
}
