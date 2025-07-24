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

namespace MaarchCourrier\ExternalExport\Infrastructure\MaarchMobile\Script;

use Exception;
use MaarchCourrier\ExternalExport\Infrastructure\MaarchMobile\FirebaseCloudMessagingNotificationSender;
use MaarchCourrier\Notification\Infrastructure\Factory\NotificationProcessorFactory;
use MaarchCourrier\Notification\Infrastructure\Repository\NotificationEventRepository;
use SrcCore\controllers\LogsController;
use SrcCore\models\DatabasePDO;

require 'vendor/autoload.php';

// Parse CLI options for config and notif ID
$options = getopt("c:n:", ["config:", "notif:"]);
controlOptions($options);  // can reuse the same function or incorporate in code

$configPath = $options['config'];
$notificationId = (string)$options['notif'];
if (!is_file($configPath)) {
    echo "Configuration file does not exist\n";
    exit(1);
}
$config = json_decode(file_get_contents($configPath), true);
// Use config values (e.g., customID, maarchUrl) if needed by infrastructure (e.g., chdir or base URLs)
chdir($config['config']['maarchDirectory']);
$GLOBALS['customId'] = $config['config']['customID'] ?? null;  // if needed by models
new DatabasePDO(['customId' => $GLOBALS['customId']]);
// Load language files, etc., as needed (this part could also be encapsulated or omitted if not critical)

$logConfig = LogsController::getLogConfig();
$logTypeInfo = LogsController::getLogType('logTechnique');
$logger = LogsController::initMonologLogger($logConfig, $logTypeInfo, false, $GLOBALS['customId']);

// Choose sender strategy for email
$sender = new FirebaseCloudMessagingNotificationSender($logger, new NotificationEventRepository());

// Create the processor and execute
$processor = NotificationProcessorFactory::create($logger, $sender);
try {
    $processor->processNotification($notificationId);
} catch (Exception $e) {
    $logger->error("Error processing notification: " . $e->getMessage(), ['exceptionTrace' => $e->getTrace()]);
}
