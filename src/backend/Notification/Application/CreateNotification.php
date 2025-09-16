<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See the LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 * @brief Create Notification class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Notification\Application;

use MaarchCourrier\Authorization\Domain\Problem\ServiceForbiddenProblem;
use MaarchCourrier\Core\Domain\Authorization\Port\PrivilegeCheckerInterface;
use MaarchCourrier\Core\Domain\User\Port\CurrentUserInterface;
use MaarchCourrier\Notification\Application\Scheduler\NotificationScriptCreation;
use MaarchCourrier\Notification\Domain\Port\NotificationRepositoryInterface;
use MaarchCourrier\Notification\Domain\Privilege\AdminNotificationPrivilege;
use MaarchCourrier\Notification\Domain\Problem\NotificationAlreadyExistProblem;

class CreateNotification
{
    public function __construct(
        private readonly PrivilegeCheckerInterface $privilegeChecker,
        private readonly CurrentUserInterface $currentUser,
        private readonly NotificationDataValidator $dataValidator,
        private readonly NotificationRepositoryInterface $notificationRepository,
        private readonly NotificationScriptCreation $notificationScriptCreation
    ) {
    }

    public function execute(array $data): int
    {
        $currentUser = $this->currentUser->getCurrentUser();
        if ($this->privilegeChecker->hasPrivilege($currentUser, new AdminNotificationPrivilege())) {
            throw new ServiceForbiddenProblem();
        }

        $data['notification_mode'] = 'EMAIL';

        if (!empty($data['event_id']) && $data['event_id'] !== 'baskets') {
            $data['send_as_recap'] = false;
        }

        $this->dataValidator->execute($data);

        $notification = $this->notificationRepository->getByStringId($data['notification_id']);
        if ($notification !== null) {
            throw new NotificationAlreadyExistProblem();
        }

        if ($data['diffusion_properties']) {
            $data['diffusion_properties'] = implode(',', $data['diffusion_properties']);
        } else {
            $data['diffusion_properties'] = '';
        }

        if ($data['attachfor_properties']) {
            $data['attachfor_properties'] = implode(',', $data['attachfor_properties']);
        } else {
            $data['attachfor_properties'] = '';
        }

        $this->notificationRepository->create($data);

        $notification = $this->notificationRepository->getByStringId($data['notification_id']);

        if (PHP_OS == 'Linux') {
            $this->notificationScriptCreation->create($notification);
        }
    }
}
