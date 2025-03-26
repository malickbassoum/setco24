<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Shipping Repository
 * @author dev@maarch.org
 */

namespace MaarchCourrier\ExternalExport\Infrastructure\Maileva\Repository;

use Exception;
use MaarchCourrier\ExternalExport\Domain\Maileva\Port\ShippingInterface;
use MaarchCourrier\ExternalExport\Domain\Maileva\Port\ShippingRepositoryInterface;
use SrcCore\models\DatabaseModel;

class ShippingRepository implements ShippingRepositoryInterface
{
    /**
     * @param ShippingInterface $shipping
     *
     * @return void
     * @throws Exception
     */
    public function create(ShippingInterface $shipping): void
    {
        DatabaseModel::insert([
            'table'         => 'shippings',
            'columnsValues' => [
                'user_id'             => $shipping->getUser()->getId(),
                'sending_id'          => $shipping->getSendingId(),
                'document_id'         => $shipping->getResource()->getResId(),
                'document_type'       => $shipping->getResourceType(),
                'options'             => json_encode($shipping->getOptions()),
                'fee'                 => $shipping->getFee(),
                'recipient_entity_id' => $shipping->getRecipientEntity()->getId(),
                'recipients'          => json_encode($shipping->getRecipients()),
                'account_id'          => $shipping->getAccountId(),
                'creation_date'       => 'CURRENT_TIMESTAMP',
                'action_id'           => $shipping->getActionId(),
            ]
        ]);
    }
}
