<?php

use MaarchCourrier\User\Domain\Port\ApiTokenInterface;
use MaarchCourrier\User\Infrastructure\Repository\ApiTokenRepository;
use MaarchCourrier\User\Infrastructure\Repository\UserRepository;
use SrcCore\controllers\LogsController;
use SrcCore\models\DatabasePDO;

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See the LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 * @brief API Token Expiration Notification Builder Script class
 * @author dev@maarch.org
 */

class ApiTokenExpirationNotificationBuilderScript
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
        self::controlOptions($options);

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

        // Create the processor and execute
        try {
            self::process();
        } catch (Exception $e) {
            $logger->error("Error processing notification: " . $e->getMessage(), ['exceptionTrace' => $e->getTrace()]);
        }
    }

    private static function process(): void
    {
        //1. fetch all webservice users with api token
        $apiTokenRepository = new ApiTokenRepository(new UserRepository());
        $apiTokens = $apiTokenRepository->getAll();

        //2. fetch tokens by expiration segment
        $now = new DateTimeImmutable();
        $buckets = [
            'expire_in_30_days' => [], // 15–30 days
            'expire_in_14_days' => [], // 2–14 days
            'expire_in_1_day'   => [], // 0–1 day (<= 24h)
            'expired'           => []  // already past
        ];

        foreach ($apiTokens as $token) {
            $exp = $token->getExpirationDate();

            $diff = $now->diff($exp);
            if ($diff->invert === 1) {
                $buckets['expired'][] = $token;
                continue;
            }

            $days = $diff->days;

            if ($days <= 1) {
                $buckets['expireIn1Day'][] = $token;    // 0–1 day
            } elseif ($days <= 14) {
                $buckets['expireIn14Days'][] = $token;  // 2–14
            } elseif ($days <= 30) {
                $buckets['expireIn30Days'][] = $token;  // 15–30
            }
        }

        //3. create notification
    }
}

// phpcs:disable
try {
    ApiTokenExpirationNotificationBuilderScript::run();
} catch (Exception $e) {
    echo "[ApiTokenExpirationNotificationBuilderScript][Exception] {$e->getMessage()}";
}
// phpcs:enable
