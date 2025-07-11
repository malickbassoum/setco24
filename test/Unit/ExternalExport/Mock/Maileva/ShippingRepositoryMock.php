<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Shipping Repository Mock class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\ExternalExport\Mock\Maileva;

use DateTimeImmutable;
use MaarchCourrier\Entity\Domain\Entity;
use MaarchCourrier\ExternalExport\Domain\Maileva\MailevaTemplate;
use MaarchCourrier\ExternalExport\Domain\Maileva\Port\ShippingRepositoryInterface;
use MaarchCourrier\ExternalExport\Domain\Maileva\Shipping;
use MaarchCourrier\MainResource\Domain\MainResource;
use MaarchCourrier\User\Domain\User;

class ShippingRepositoryMock implements ShippingRepositoryInterface
{
    public function create(Shipping $shipping): void
    {
    }

    public function getMailevaShippingInfoByResId(int $resId): array
    {
        $user = new User();
        $user->setId(1);
        $user->setFirstName('John');
        $user->setLastName('Doe');

        $resource = new MainResource();
        $resource->setResId($resId);

        $entity = new Entity();
        $entity->setId(1);
        $entity->setEntityLabel('Entity 1');

        $shipping = new Shipping();
        $shipping->setId(1);
        $shipping->setSendingId('MOCK_SENDING_ID_123');
        $shipping->setUser($user);
        $shipping->setResource($resource);
        $shipping->setOptions(['option1' => 'value1']);
        $shipping->setFee(10.5);
        $shipping->setRecipientEntity($entity);
        $shipping->setRecipients([
            ['1', 'Company A', 'Contact 1'],
            ['2', 'Company B', 'Contact 2']
        ]);
        $shipping->setAccountId('ACCOUNT_123');
        $shipping->setCreationDate(new DateTimeImmutable('2023-05-20 10:00:00'));
        $shipping->setHistory([]);
        $shipping->setActionId(1);

        return [$shipping];
    }

    public function getMailevaShippingBySendingId(string $sendingId): ?Shipping
    {
        $user = new User();
        $user->setId(1);
        $user->setFirstName('John');
        $user->setLastName('Doe');

        $resource = new MainResource();
        $resource->setResId(100);

        $entity = new Entity();
        $entity->setId(1);
        $entity->setEntityLabel('Entity 1');

        $mailevaTemplate = new MailevaTemplate();
        $mailevaTemplate->setId(1);

        $shipping = new Shipping();
        $shipping->setId(1);
        $shipping->setSendingId('MOCK_SENDING_ID_123');
        $shipping->setUser($user);
        $shipping->setResource($resource);
        $shipping->setOptions(['option1' => 'value1']);
        $shipping->setFee(10.5);
        $shipping->setRecipientEntity($entity);
        $shipping->setRecipients([
            ['1', 'Company A', 'Contact 1'],
            ['2', 'Company B', 'Contact 2']
        ]);
        $shipping->setAccountId('ACCOUNT_123');
        $shipping->setCreationDate(new DateTimeImmutable('2023-05-20 10:00:00'));
        $shipping->setHistory([]);
        $shipping->setActionId(1);
        $shipping->setMailevaTemplate($mailevaTemplate);

        return $shipping;
    }
}
