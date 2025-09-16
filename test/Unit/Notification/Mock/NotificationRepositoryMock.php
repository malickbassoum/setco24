<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Notification Repository Mock
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\Notification\Mock;

use MaarchCourrier\Core\Domain\Notification\Port\NotificationInterface;
use MaarchCourrier\Notification\Domain\Notification;
use MaarchCourrier\Notification\Domain\Port\NotificationRepositoryInterface;

class NotificationRepositoryMock implements NotificationRepositoryInterface
{
    public bool $doesNotificationExist = true;
    public array $notificationsDatabaseArray = [];
    public bool $didSaveIdDatabase = false;

    private function createNotificationFromArray(array $values): ?NotificationInterface
    {
        $diffusionProperties = explode(',', $values['diffusion_properties'] ?? '');
        $attachForProperties = explode(',', $values['attachfor_properties'] ?? '');

        return (new Notification())
            ->setId($values['notification_sid'])
            ->setStringId($values['notification_id'])
            ->setDescription($values['description'] ?? null)
            ->setEnabled($values['is_enabled'] == 'Y')
            ->setEventId($values['event_id'])
            ->setMode($values['notification_mode'])
            ->setTemplateId($values['template_id'] ?? null)
            ->setDiffusionType($values['diffusion_type'])
            ->setDiffusionProperties($diffusionProperties)
            ->setAttachForType($values['attachfor_type'] ?? null)
            ->setAttachForProperties($attachForProperties)
            ->setSendAsRecap($values['send_as_recap'] ?? false);
    }

    public function getByStringId(string $stringId): ?NotificationInterface
    {
        return $this->doesNotificationExist ?
            $this->createNotificationFromArray($this->notificationsDatabaseArray[0]) : null;
    }

    public function create(array $data): void
    {
        $this->didSaveIdDatabase = true;
    }
}