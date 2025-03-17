<?php

use History\models\BatchHistoryModel;
use MaarchCourrier\Core\Infrastructure\Configuration\ConfigurationRepository;
use MaarchCourrier\Email\Domain\AdminEmailServerPrivilege;
use MaarchCourrier\Email\Domain\Email;
use MaarchCourrier\Email\Domain\EmailStatus;
use MaarchCourrier\Email\Infrastructure\SendEmailFactory;
use MaarchCourrier\Notification\Infrastructure\Repository\NotificationEmailRepository;
use MaarchCourrier\User\Infrastructure\Repository\UserRepository;
use Parameter\models\ParameterModel;
use SrcCore\controllers\LogsController;
use SrcCore\models\CoreConfigModel;
use SrcCore\models\DatabasePDO;
use User\controllers\UserController;

$options = getopt("c:n:", ["config:", "notif:"]);

controlOptions($options);

$txt = '';
foreach (array_keys($options) as $key) {
    if (isset($options[$key]) && !$options[$key]) {
        $txt .= $key . '=false,';
    } else {
        $txt .= $key . '=' . $options[$key] . ',';
    }
}
printf("{$txt}\n");

if (!isset($options['config']) || !is_string($options['config']) || !is_file($options['config'])) {
    printf("Configuration file is not set or does not exist\n");
    exit();
}

$file = file_get_contents($options['config']);
$file = json_decode($file, true);

$customID = $file['config']['customID'] ?? null;
$maarchUrl = $file['config']['maarchUrl'];
$GLOBALS['customId'] = $file['config']['customID'];

chdir($file['config']['maarchDirectory']);

require 'vendor/autoload.php';

try {
    DatabasePDO::reset();
    new DatabasePDO(['customId' => $customID]);

    $GLOBALS['lckFile'] = "{$file['config']['maarchDirectory']}/bin/notification/{$customID}process_email_stack.lck";

    $lockFile = @fopen($GLOBALS['lckFile'], 'x');
    if (!$lockFile) {
        writeLog(['message' => "An instance of process_email_stack is already in progress", 'level' => 'INFO']);
        exit();
    }
    fwrite($lockFile, '1');
    fclose($lockFile);

    setBatchNumber();

    $language = CoreConfigModel::getLanguage();

    if (file_exists("custom/$customID/src/core/lang/lang-$language.php")) {
        require_once("custom/$customID/src/core/lang/lang-$language.php");
    }
    require_once("src/core/lang/lang-$language.php");

    UserController::setAbsences();
} catch (Exception $e) {
    writeLog(['message' => "Initialize: {$e->getMessage()}", 'level' => 'ERROR']);
    exit();
}

//=========================================================================================================================================
//FIRST STEP
try {
    $notificationEmailRepository = new NotificationEmailRepository();
    $notificationEmails = $notificationEmailRepository->getUnExecutedEmails();
    $totalEmailsToProcess = count($notificationEmails);
    if ($totalEmailsToProcess === 0) {
        writeLog(['message' => "No notifications to send", 'level' => 'INFO', 'history' => true]);
        unlink($GLOBALS['lckFile']);
        exit();
    }
    $emailsInError = 0;
    writeLog(['message' => "$totalEmailsToProcess notification(s) to send", 'level' => 'INFO']);
} catch (Exception $e) {
    writeLog(['message' => "First step: {$e->getMessage()}", 'level' => 'ERROR']);
    unlink($GLOBALS['lckFile']);
    exit();
}

//=========================================================================================================================================
//SECOND STEP
try {
    $logConfig = LogsController::getLogConfig();
    $logTypeInfo = LogsController::getLogType('logTechnique');
    $logger = LogsController::initMonologLogger(
        $logConfig,
        $logTypeInfo,
        false,
        $GLOBALS['customId']
    );

    $adminUser = (new UserRepository())->getSuperAdmin();
    $serverEmailConfig = (new ConfigurationRepository())->getByPrivilege(new AdminEmailServerPrivilege());
    $sendEmail = SendEmailFactory::create($logger);
    $sendEmail->setEmailServerConfig($serverEmailConfig);

    foreach ($notificationEmails as $notificationEmail) {
        //prepare body
        $body = str_replace('#and#', '&', $notificationEmail->getBody());
        $body = str_replace("\''", "'", $body);
        $body = str_replace("\'", "'", $body);
        $body = str_replace("''", "'", $body);

        //prepare any attachments
        /**
         * Ex: 'path/file.pdf,path/file.docx'
         */
        $attachments = explode(',', $notificationEmail->getAttachments() ?? '');

        $tmpEmailObj = (new Email())
            ->setUser($adminUser)
            ->setStatus(EmailStatus::EXPRESS)
            ->setCreationDate(new DateTimeImmutable())
            ->setRecipients([$notificationEmail->getRecipient()])
            ->setObject($notificationEmail->getSubject())
            ->setIsHtml($notificationEmail->isBodyHtml())
            ->setBody($body)
            ->setDocuments(['filePaths' => $attachments]);

        $didEmailSent = $sendEmail->execute($tmpEmailObj);

        if ($didEmailSent) {
            writeLog(['message' => "Notification sent", 'level' => 'INFO']);
            $statusResult = 'SENT';
        } else {
            writeLog(['message' => "Could not send Notification", 'level' => 'ERROR', 'history' => true]);

            $emailsInError++;
            $statusResult = 'FAILED';
        }

        $notificationEmailRepository->setExecutionDate($notificationEmail, $statusResult);
    }
} catch (Exception $e) {
    writeLog(['message' => "Second step: {$e->getMessage()}", 'level' => 'ERROR']);
    unlink($GLOBALS['lckFile']);
    exit();
}

try {
    $emailsSent = $totalEmailsToProcess - $emailsInError;
    if (!empty($emailsInError)) {
        writeLog([
            'message' => "$emailsInError/$totalEmailsToProcess notification(s) in error",
            'level'   => 'ERROR',
            'history' => true
        ]);
    }
    writeLog(['message' => "$emailsSent notification(s) sent, end of process", 'level' => 'INFO']);

    unlink($GLOBALS['lckFile']);
    updateBatchNumber();
} catch (Exception $e) {
    writeLog(['message' => "Third step: {$e->getMessage()}", 'level' => 'ERROR']);
    unlink($GLOBALS['lckFile']);
    exit();
}


/**
 * @param array $options
 */
function controlOptions(array &$options): void
{
    if (empty($options['c']) && empty($options['config'])) {
        printf("Configuration file missing\n");
        exit();
    } elseif (!empty($options['c']) && empty($options['config'])) {
        $options['config'] = $options['c'];
        unset($options['c']);
    }
}

/**
 * @throws Exception
 */
function setBatchNumber(): void
{
    $parameter = ParameterModel::getById(['select' => ['param_value_int'], 'id' => "process_email_stack_id"]);
    if (!empty($parameter)) {
        $GLOBALS['wb'] = $parameter['param_value_int'] + 1;
    } else {
        ParameterModel::create(['id' => 'process_email_stack_id', 'param_value_int' => 1]);
        $GLOBALS['wb'] = 1;
    }
}

/**
 * @throws Exception
 */
function updateBatchNumber(): void
{
    ParameterModel::update(['id' => 'process_email_stack_id', 'param_value_int' => $GLOBALS['wb']]);
}

/**
 * @param array $args
 * @return void
 * @throws Exception
 */
function writeLog(array $args): void
{
    LogsController::add([
        'isTech'    => true,
        'moduleId'  => 'Notification',
        'level'     => $args['level'] ?? 'INFO',
        'tableName' => '',
        'recordId'  => 'processEmailStack',
        'eventType' => 'Notification',
        'eventId'   => $args['message']
    ]);

    if (!empty($args['history'])) {
        BatchHistoryModel::create(['info' => $args['message'], 'module_name' => 'Notification']);
    }
}
