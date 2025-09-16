<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See the LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 * @brief Notification Script Creation class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Notification\Application\Scheduler;

use MaarchCourrier\Core\Domain\Notification\Port\NotificationInterface;
use MaarchCourrier\Core\Domain\Port\EnvironmentInterface;
use MaarchCourrier\DocumentStorage\Domain\Port\FileSystemServiceInterface;
use MaarchCourrier\History\Application\AddHistoryRecord;

class NotificationScriptCreation
{
    public function __construct(
        private readonly FileSystemServiceInterface $fileSystemService,
        private readonly ?string $customId,
        private readonly string $configPath,
        private readonly EnvironmentInterface $environment,
        private readonly AddHistoryRecord $addHistoryRecord
    ) {
    }

    public function create(NotificationInterface $notification): void
    {
        $filename = 'notification';
        if (isset($this->customId) && $this->customId != '') {
            $filename .= '_' . str_replace(' ', '', $this->customId);
        }
        $filename .= "_{$notification->getStringId()}.sh";

        $corePath = str_replace(
            'custom/' . $this->customId . '/src/app/notification/models',
            '',
            __DIR__
        );
        $corePath = str_replace('src/app/notification/models', '', $corePath);

        $ConfigNotif = $corePath . $this->configPath;

        if ($this->customId != '') {
            $pathToFollow = $corePath . 'custom/' . $this->customId . '/';
            if (!file_exists($pathToFollow . 'bin/notification/scripts/')) {
                mkdir($pathToFollow . 'bin/notification/scripts/', 0777, true);
            }
            $file_open = fopen($pathToFollow . 'bin/notification/scripts/' . $filename, 'w+');
        } else {
            $pathToFollow = $corePath;
            $file_open = fopen($pathToFollow . 'bin/notification/scripts/' . $filename, 'w+');
        }

        $fileContent = "#!/bin/sh\n";
        $fileContent .= "path={$corePath}bin/notification/'\n";
        $fileContent .= "cd \$path\n";

        if ($notification->getEventId() == 'baskets') {
            //Need to replace 'basket_event_stack.php' with 'BasketEventStackNotificationScript.php'
            $filename = str_contains($notification->getStringId(), 'MCM') ?
                'MaarchCourrierMobileNotificationScript.php' : 'basket_event_stack.php';
            $fileContent .= "php '$filename' -c $ConfigNotif -n {$notification->getStringId()}";
        } elseif (
            $notification->getStringId() == 'RELANCE1' || $notification->getStringId() == 'RELANCE2' ||
            $notification->getEventId() == 'alert1' || $notification->getEventId() == 'alert2'
        ) {
            $fileContent .= "php 'stack_letterbox_alerts.php' -c $ConfigNotif\n";
            $fileContent .= "php 'process_event_stack.php' -c $ConfigNotif -n {$notification->getStringId()}\n";
        } else {
            $fileContent .= "php 'process_event_stack.php' -c $ConfigNotif -n {$notification->getStringId()}\n";
        }
        if (!str_contains($notification->getStringId(), 'MCM')) {
            $fileContent .= "cd \$path\n";
            $fileContent .= "php 'process_email_stack.php' -c $ConfigNotif\n";
        }

        $this->fileSystemService->putFileContent(
            $pathToFollow . 'bin/notification/scripts/' . $filename,
            $fileContent
        );
        $this->environment->executeCommand(
            'chmod +x ' . escapeshellarg($pathToFollow . 'bin/notification/scripts/' . $filename)
        );

        $this->addHistoryRecord->add(
            tableName: 'notifications',
            recordId: $notification->getStringId(),
            eventId: 'notificationadd',
            eventType: 'ADD',
            info: _NOTIFICATION_SCRIPT_ADDED
        );
    }
}
