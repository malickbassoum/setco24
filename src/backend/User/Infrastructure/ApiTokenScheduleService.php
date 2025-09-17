<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See the LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 * @brief Api Token Notification Service class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\User\Infrastructure;

use Exception;
use MaarchCourrier\User\Domain\Port\ApiTokenScheduleServiceInterface;
use Notification\models\NotificationScheduleModel;
use SrcCore\models\CoreConfigModel;

class ApiTokenScheduleService implements ApiTokenScheduleServiceInterface
{
    /**
     * @return void
     * @throws Exception
     */
    public function createNotifAlert(): void
    {
        $configPath = CoreConfigModel::getConfigPath();
        $config = CoreConfigModel::getJsonLoaded(['path' => $configPath]);

        $scriptPath = $config['maarchDirectory'] . '/bin/notification/ApiTokenExpirationNotificationAlertScript.php';

        // create the crontab that will create the events
        // Execution time -> every day at 00:00
        NotificationScheduleModel::saveCrontab([
            'crontab' => [
                "state" => "normal",
                "m" => "0",
                "h" => "0",
                "dom" => "*",
                "mon" => "*",
                "dow" => "*",
                "cmd" => "php $scriptPath -c $configPath"
            ]
        ]);
    }
}
