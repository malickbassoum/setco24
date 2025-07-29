<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Maarch Courrier Mobile Event Script
 * @author dev@maarch.org
 */

namespace notification;

use Exception;
use MaarchCourrier\ExternalExport\Infrastructure\MaarchMobile\FirebaseCloudMessagingNotificationChannel;
use MaarchCourrier\Notification\Infrastructure\Factory\NotificationProcessorFactory;
use MaarchCourrier\Notification\Infrastructure\Repository\NotificationEventRepository;
use MaarchCourrier\User\Infrastructure\Repository\UserRepository;
use SrcCore\controllers\LogsController;
use SrcCore\models\DatabasePDO;

// phpcs:disable
try {
    MaarchCourrierMobileNotificationScript::run();
} catch (Exception $e) {
    echo "[MaarchCourrierMobileNotificationScript][Exception] {$e->getMessage()}";
}
// phpcs:enable

class MaarchCourrierMobileNotificationScript
{
    private static function controlOptions(array &$options): void
    {
        if (empty($options['c']) && empty($options['config'])) {
            printf("Configuration file missing\n");
            exit();
        } elseif (!empty($options['c']) && empty($options['config'])) {
            $options['config'] = $options['c'];
            unset($options['c']);
        }
        if (empty($options['n']) && empty($options['notif'])) {
            printf("Notification id missing\n");
            exit();
        } elseif (!empty($options['n']) && empty($options['notif'])) {
            $options['notif'] = $options['n'];
            unset($options['n']);
        }
    }

    /**
     * @return void
     * @throws Exception
     */
    public static function run(): void
    {
        // Parse CLI options for config and notif ID
        $options = getopt("c:n:", ["config:", "notif:"]);
        MaarchCourrierMobileNotificationScript::controlOptions($options);

        $configPath = $options['config'];
        $notificationId = (string)$options['notif'];
        if (!is_file($configPath)) {
            echo "Configuration file does not exist\n";
            exit(1);
        }
        $config = json_decode(file_get_contents($configPath), true);
        // Use config values (e.g., customID, maarchUrl) if needed by infrastructure (e.g., chdir or base URLs)
        chdir($config['config']['maarchDirectory']);
        // phpcs:disable
        require 'vendor/autoload.php';
        // phpcs:enable

        $GLOBALS['customId'] = $config['config']['customID'] ?? null;  // if needed by models
        new DatabasePDO(['customId' => $GLOBALS['customId']]);
        // Load language files, etc., as needed (this part could also be encapsulated or omitted if not critical)

        $logConfig = LogsController::getLogConfig();
        $logTypeInfo = LogsController::getLogType('logTechnique');
        $logger = LogsController::initMonologLogger($logConfig, $logTypeInfo, false, $GLOBALS['customId']);

        // Choose a channel strategy for FCM
        $channel = new FirebaseCloudMessagingNotificationChannel(
            $logger,
            new NotificationEventRepository(new UserRepository())
        );

        // Create the processor and execute
        $processor = NotificationProcessorFactory::create($logger, $channel);
        try {
            $processor->processNotification($notificationId);
        } catch (Exception $e) {
            $logger->error("Error processing notification: " . $e->getMessage(), ['exceptionTrace' => $e->getTrace()]);
        }
    }
}
