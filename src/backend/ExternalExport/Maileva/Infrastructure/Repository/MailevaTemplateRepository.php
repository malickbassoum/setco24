<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Maileva Template Repository
 * @author dev@maarch.org
 */

namespace MaarchCourrier\ExternalExport\Maileva\Infrastructure\Repository;

use DateTimeImmutable;
use Exception;
use MaarchCourrier\ExternalExport\Maileva\Domain\MailevaTemplate;
use MaarchCourrier\ExternalExport\Maileva\Domain\Port\MailevaTemplateInterface;
use MaarchCourrier\ExternalExport\Maileva\Domain\Port\MailevaTemplateRepositoryInterface;
use SrcCore\models\DatabaseModel;

class MailevaTemplateRepository implements MailevaTemplateRepositoryInterface
{
    /**
     * @param int $id
     * @return MailevaTemplateInterface|null
     * @throws Exception
     */
    public function getById(int $id): ?MailevaTemplateInterface
    {
        $shipping = DatabaseModel::select([
            'select' => ['*'],
            'table'  => ['shipping_templates'],
            'where'  => ['id = ?'],
            'data'   => [$id]
        ]);

        if (empty($shipping[0])) {
            return null;
        }
        $shipping = $shipping[0];

        return (new MailevaTemplate())
            ->setId($shipping['id'])
            ->setLabel($shipping['label'])
            ->setDescription($shipping['description'])
            ->setOptions(json_decode($shipping['options'] ?? '[]', true))
            ->setFee(json_decode($shipping['fee'] ?? '[]', true))
            ->setEntities(json_decode($shipping['entities'] ?? '[]', true))
            ->setAccount(json_decode($shipping['account'] ?? '[]', true))
            ->setSubscriptions(json_decode($shipping['subscriptions'] ?? '[]', true))
            ->setTokenMinLat(new DateTimeImmutable($shipping['token_min_lat'] ?? 'now'));
    }
}
