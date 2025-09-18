<?php
declare(strict_types=1);

use MaarchCourrier\Core\Infrastructure\Configuration\ConfigurationRepository;
use MaarchCourrier\Email\Domain\AdminEmailServerPrivilege;
use MaarchCourrier\Email\Domain\Email;
use MaarchCourrier\Email\Domain\EmailStatus;
use MaarchCourrier\Email\Domain\Port\EmailInterface;
use MaarchCourrier\Email\Infrastructure\SendEmailFactory;
use MaarchCourrier\User\Infrastructure\Repository\ApiTokenRepository;
use MaarchCourrier\User\Infrastructure\Repository\UserRepository;
use Psr\Log\LoggerInterface;
use SrcCore\controllers\LogsController;
use SrcCore\models\DatabaseModel;
use SrcCore\models\DatabasePDO;

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See the LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 * @brief API Token Expiration Notification Alert Script class
 * @author dev@maarch.org
 */

class ApiTokenExpirationNotificationAlertScript
{
    /**
     * @throws Exception
     */
    private static function controlOptions(array &$options): void
    {
        if (empty($options['c']) && empty($options['config'])) {
            throw new Exception("Configuration file missing");
        } elseif (!empty($options['c']) && empty($options['config'])) {
            $options['config'] = $options['c'];
            unset($options['c']);
        }
    }

    /**
     * @return void
     * @throws Exception
     */
    public static function run(): void
    {
        // Parse CLI option for config ID
        $options = getopt("c:", ["config:"]);
        self::controlOptions($options);

        $configPath = $options['config'];
        if (!is_file($configPath)) {
            throw new Exception("Configuration file does not exist");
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
            //1. get all api tokens
            $tokensOfAlert = self::processApiTokens();
            //2. build notification foreach user of the token and a summary for root users
            $emails = self::buildEmails($tokensOfAlert);
            //3. send all emails
            self::sendAllEmails($logger, $emails);

        } catch (Exception $e) {
            $logger->error("Error processing notification: " . $e->getMessage(), ['exceptionTrace' => $e->getTrace()]);
        }
    }

    private static function processApiTokens(): array
    {
        //1. fetch all webservice users with api token
        $apiTokenRepository = new ApiTokenRepository(new UserRepository());
        $apiTokens = $apiTokenRepository->getAllTokens();

        //2. fetch tokens by expiration segment
        $now = new DateTimeImmutable();
        $buckets = [];

        foreach ($apiTokens as $token) {
            $exp = $token->getExpirationDate();

            $diff = $now->diff($exp);
            if ($diff->invert === 1) {
                $buckets['expired'][] = $token; // already past
                continue;
            }

            $days = $diff->days;

            switch ($days) {
                case $days <= 1:
                    $buckets['expireIn1Day'][] = $token;    // 0–1 day (<= 24h)
                    break;
                case $days <= 14:
                    $buckets['expireIn14Days'][] = $token;  // 2–14 days
                    break;
                case $days <= 30:
                    $buckets['expireIn30Days'][] = $token;  // 15–30 days
                    break;
            }
        }

        return $buckets;
    }

    /**
     * @param array $tokensOfAlert
     *
     * @return EmailInterface[]
     * @throws Exception
     */
    private static function buildEmails(array $tokensOfAlert): array
    {
        if (empty($tokensOfAlert)) {
            return [];
        }

        $emails = [];
        $rootUserSubject = 'Report of API Token Expiration';
        $rootUserBody = '';
        $adminUser = (new UserRepository())->getSuperAdmin();
        $rootUsers = (new UserRepository())->getRootUsers();

        $oldEmails = DatabaseModel::select([
            'select' => ['emails.recipients', 'emails.object'],
            'table'  => ['users'],
            'where'  => ['status = ?', 'send_date IS NOT NULL', 'object LIKE ?'],
            'data'   => [EmailStatus::SENT->value, 'API Token Expire%']
        ]);

        foreach ($tokensOfAlert as $alert => $tokens) {
            foreach ($tokens as $token) {
                $body = "Hello<br/><br/>";

                if ($alert === 'expireIn1Day') {
                    $object = 'API Token Expires tomorrow';
                    $body .= "Your API token will expire tomorrow.";
                    $rootUserBody .= "API Token Expires tomorrow: {$token->getUser()->getFullName()} - {$token->getUser()->getMail()}<br/>";
                } elseif ($alert === 'expireIn14Days') {
                    $object = 'API Token Expires in 14 days';
                    $body .= "Your API token will expire in 14 days.";
                    $rootUserBody .= "API Token Expires in 14 days: {$token->getUser()->getFullName()} - {$token->getUser()->getMail()}<br/>";
                } elseif ($alert === 'expireIn30Days') {
                    $object = 'API Token Expires in 30 days';
                    $body .= "Your API token will expire in 30 days.";
                    $rootUserBody .= "API Token Expires in 30 days: {$token->getUser()->getFullName()} - {$token->getUser()->getMail()}<br/>";
                } else {
                    $object = 'API Token Expired';
                    $body .= "Your API token has expired.";
                    $rootUserBody .= "API Token Expired: {$token->getUser()->getFullName()} - {$token->getUser()->getMail()}<br/>";
                }

                foreach ($oldEmails as $oldEmail) {
                    if (
                        $oldEmail['recipients'][0]['email'] === $token->getUser()->getMail() &&
                        $oldEmail['object'] === $object
                    ) {
                        continue 2;
                    }
                }

                $body .= "<br/>Contact your administrator to renew your token, if necessary.<br/><br/>";

                $emails[] = (new Email())
                    ->setUser($adminUser)
                    ->setStatus(EmailStatus::EXPRESS)
                    ->setCreationDate(new DateTimeImmutable())
                    ->setRecipients([$token->getUser()->getEmail()])
                    ->setObject($object)
                    ->setIsHtml(true)
                    ->setBody($body);
            }
        }

        // create the summary email for root users
        $rootUserBody = "Hello<br/><br/>Below is a summary of API Token expiration alerts:<br/>$rootUserBody";

        foreach ($rootUsers as $rootUser) {
            $emails[] = (new Email())
                ->setUser($adminUser)
                ->setStatus(EmailStatus::EXPRESS)
                ->setCreationDate(new DateTimeImmutable())
                ->setRecipients([$rootUser->getMail()])
                ->setObject($rootUserSubject)
                ->setIsHtml(true)
                ->setBody($rootUserBody);
        }

        return $emails;
    }

    /**
     * @param LoggerInterface  $logger
     * @param EmailInterface[] $emails
     *
     * @return void
     * @throws Exception
     */
    private static function sendAllEmails(LoggerInterface $logger, array $emails): void
    {
        $serverEmailConfig = (new ConfigurationRepository())->getByPrivilege(new AdminEmailServerPrivilege());
        $sendEmail = SendEmailFactory::create($logger);
        $sendEmail->setEmailServerConfig($serverEmailConfig);

        $dbEmailsValues = [];
        foreach ($emails as $email) {
            $didEmailSent = $sendEmail->execute($email);
            if ($didEmailSent) {
                $email->setStatus(EmailStatus::SENT);
                $logger->info("Notification sent");
            } else {
                $email->setStatus(EmailStatus::ERROR);
                $logger->error("Could not send Notification");
            }
            $dbEmailsValues[] = [
                'user_id'             => $email->getUser()->getId(),
                'sender'              => json_encode($email->getSender()),
                'recipients'          => json_encode($email->getRecipients()),
                'cc'                  => json_encode($email->getCc()),
                'cci'                 => json_encode($email->getCci()),
                'object'              => $email->getObject(),
                'body'                => $email->getBody(),
                'document'            => json_encode($email->getDocuments()),
                'is_html'             => $email->isHtml() ? 'true' : 'false',
                'status'              => $email->getStatus(),
                'message_exchange_id' => $email->getMessageExchangeId(),
                'creation_date'       => 'CURRENT_TIMESTAMP'
            ];
        }

        DatabaseModel::insertMultiple(['table' => 'emails', 'columns' => [], 'values'  => $dbEmailsValues]);
    }
}

// phpcs:disable
try {
    ApiTokenExpirationNotificationAlertScript::run();
} catch (Exception $e) {
    echo "[ApiTokenExpirationNotificationAlertScript][Exception] {$e->getMessage()}";
}
// phpcs:enable
