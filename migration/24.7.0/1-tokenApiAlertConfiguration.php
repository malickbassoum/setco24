<?php

/**
 * Copyright Maarch since 2008 under license GPLv3.
 * See the LICENSE.txt file in the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief   Token API Alert Configuration script
 * @author  dev@maarch.org
 */

declare(strict_types=1);

namespace Migration\_24_6_0;

require 'vendor/autoload.php';

use Exception;
use MaarchCourrier\Core\Domain\Port\DatabaseServiceInterface;
use MaarchCourrier\Core\Domain\User\Port\ApiTokenRepositoryInterface;
use MaarchCourrier\Core\Infrastructure\Database\DatabaseService;
use MaarchCourrier\Core\Infrastructure\Environment;
use MaarchCourrier\User\Domain\Port\ApiTokenScheduleServiceInterface;
use MaarchCourrier\User\Infrastructure\ApiTokenScheduleService;
use MaarchCourrier\User\Infrastructure\Repository\ApiTokenRepository;
use MaarchCourrier\User\Infrastructure\Repository\UserRepository;
use SrcCore\interfaces\AutoUpdateInterface;
use SrcCore\models\CoreConfigModel;
use Throwable;

class TokenApiAlertConfiguration implements AutoUpdateInterface
{
    private array $crontabBackup = [];
    private ApiTokenRepositoryInterface $apiTokenRepository;
    private DatabaseServiceInterface $databaseService;
    private ApiTokenScheduleServiceInterface $apiTokenScheduleService;

    /**
     * @return void
     * @throws Exception
     */
    public function backup(): void
    {
        try {
            exec("crontab -l", $this->crontabBackup);
        } catch (Throwable $th) {
            throw new Exception($th->getMessage() . ". Trace : " . $th->getTraceAsString());
        }
    }

    /**
     * @return void
     * @throws Exception
     */
    public function update(): void
    {
        try {
            $this->init();

            // Set admin has login for crontab history
            $env = new Environment();
            $adminUser = (new UserRepository())->getSuperAdmin();
            $env->setGlobalVariable('id', $adminUser->getId());
            $env->setGlobalVariable('login', $adminUser->getLogin());

            $this->databaseService->beginTransaction();
            $count = count($this->apiTokenRepository->getAllTokens());

            if ($count >= 1 && !$this->apiTokenScheduleService->doesNotifAlert()) {
                $this->apiTokenScheduleService->createNotifAlert();
            } else {
                throw new Exception(
                    "No access tokens found from webservice users or notification alert already exists"
                );
            }
            $this->databaseService->commitTransaction();
        } catch (Throwable $th) {
            $this->databaseService->rollbackTransaction();
            throw new Exception($th->getMessage() . ". Trace : " . $th->getTraceAsString());
        }
    }

    /**
     * @return void
     * @throws Exception
     */
    public function rollback(): void
    {
        try {
            $output = '';

            if (!empty($this->crontabBackup)) {
                foreach ($this->crontabBackup as $l) {
                    $output .= "$l\n";
                }
            }

            $output = preg_replace("!\n+$!", "\n", $output);
            file_put_contents('/tmp/crontab.plain', print_r($this->crontabBackup, true));
            file_put_contents('/tmp/crontab.txt', $output);

            exec('crontab /tmp/crontab.txt');
        } catch (Throwable $th) {
            throw new Exception($th->getMessage() . ". Trace : " . $th->getTraceAsString());
        }
    }

    /**
     * @throws Exception
     */
    private function init(): void
    {
        $language = CoreConfigModel::getLanguage();
        if (file_exists("custom/{$GLOBALS['customId']}/src/core/lang/lang-$language.php")) {
            require_once("custom/{$GLOBALS['customId']}/src/core/lang/lang-$language.php");
        }
        require_once("src/core/lang/lang-$language.php");
        // Load language files...

        $userRepository = new UserRepository();
        $this->apiTokenRepository = new ApiTokenRepository($userRepository);
        $this->databaseService = new DatabaseService();
        $this->apiTokenScheduleService = new ApiTokenScheduleService();
    }
}

return TokenApiAlertConfiguration::class;
