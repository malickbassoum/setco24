<?php

/**
 * Copyright Maarch since 2008 under license GPLv3.
 * See the LICENSE.txt file in the root folder for more details.
 * This file is part of Maarch software.
 *
 * @brief API Token Expiration Notification Alert Script class
 * @author dev@maarch.org
 */

declare(strict_types=1);

use MaarchCourrier\Core\Domain\Configuration\Port\ConfigurationInterface;
use MaarchCourrier\Core\Domain\Problem\ParameterStringCanNotBeEmptyProblem;
use MaarchCourrier\Core\Infrastructure\Configuration\ConfigurationRepository;
use MaarchCourrier\Core\Infrastructure\Environment;
use MaarchCourrier\Email\Domain\AdminEmailServerPrivilege;
use MaarchCourrier\Email\Domain\Email;
use MaarchCourrier\Email\Domain\EmailStatus;
use MaarchCourrier\Email\Domain\Port\EmailInterface;
use MaarchCourrier\Email\Infrastructure\Repository\EmailRepository;
use MaarchCourrier\Email\Infrastructure\SendEmailFactory;
use MaarchCourrier\User\Domain\Port\ApiTokenInterface;
use MaarchCourrier\User\Infrastructure\Repository\ApiTokenRepository;
use MaarchCourrier\User\Infrastructure\Repository\UserRepository;
use Psr\Log\LoggerInterface;
use SrcCore\controllers\LogsController;
use SrcCore\models\CoreConfigModel;
use SrcCore\models\DatabaseModel;
use SrcCore\models\DatabasePDO;

class ApiTokenExpirationNotificationAlertScript
{
    private static ?ConfigurationInterface $serverEmailConfig;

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

        $env = new Environment();

        $env->setGlobalVariable('customId', $config['config']['customID'] ?? null); // if needed by models
        $language = CoreConfigModel::getLanguage();
        if (file_exists("custom/{$GLOBALS['customId']}/src/core/lang/lang-$language.php")) {
            require_once("custom/{$GLOBALS['customId']}/src/core/lang/lang-$language.php");
        }
        require_once("src/core/lang/lang-$language.php");
        new DatabasePDO(['customId' => $GLOBALS['customId']]);
        // Load language files, etc., as needed

        $logConfig = LogsController::getLogConfig();
        $logTypeInfo = LogsController::getLogType('logTechnique');
        $logger = LogsController::initMonologLogger($logConfig, $logTypeInfo, false, $GLOBALS['customId']);

        // Set admin has login for crontab history
        $adminUser = (new UserRepository())->getSuperAdmin();
        $env->setGlobalVariable('id', $adminUser->getId());
        $env->setGlobalVariable('login', $adminUser->getLogin());

        // Create the processor and execute
        try {
            self::$serverEmailConfig = (new ConfigurationRepository())
                ->getByPrivilege(new AdminEmailServerPrivilege());
            //1. get all api tokens
            $tokensOfAlert = self::processApiTokens($logger);
            //2. build notification foreach user of the token and a summary for root users
            $emails = self::buildEmails($tokensOfAlert, $logger);
            //3. send all emails
            self::sendAllEmails($logger, $emails);
        } catch (Exception $e) {
            $logger->error("Error processing notification: " . $e->getMessage(), ['exceptionTrace' => $e->getTrace()]);
            throw new $e("Error processing notification: " . $e->getMessage());
        }
    }

    /**
     * @param LoggerInterface $logger
     *
     * @return array
     * @throws Exception
     */
    private static function processApiTokens(LoggerInterface $logger): array
    {
        //1. fetch all webservice users with api token
        $apiTokenRepository = new ApiTokenRepository(new UserRepository());
        $apiTokens = $apiTokenRepository->getAllTokens();

        //2. fetch tokens by expiration segment
        $now = new DateTimeImmutable();
        $buckets = [];

        usort($apiTokens, static function (ApiTokenInterface $a, ApiTokenInterface $b) use ($now): int {
            $aExpired = $a->getExpirationDate() < $now;
            $bExpired = $b->getExpirationDate() < $now;

            if ($aExpired !== $bExpired) {
                return $aExpired ? -1 : 1; // first the expired ones
            }
            return $a->getExpirationDate() <=> $b->getExpirationDate();
        });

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

        $totalTokensToProcess = count($buckets['expired'] ?? [])
            + count($buckets['expireIn1Day'] ?? [])
            + count($buckets['expireIn14Days'] ?? [])
            + count($buckets['expireIn30Days'] ?? []);
        $logger->info("API Tokens found: " . count($apiTokens));
        $logger->info("API Tokens to process: $totalTokensToProcess");

        return $buckets;
    }

    /**
     * @param array $tokensOfAlert
     * @param LoggerInterface $logger
     *
     * @return EmailInterface[]
     * @throws Exception
     */
    private static function buildEmails(array $tokensOfAlert, LoggerInterface $logger): array
    {
        if (empty($tokensOfAlert)) {
            $logger->notice("No tokens to alert yet.");
            return [];
        }

        $maarchUrl = CoreConfigModel::getApplicationUrl();
        if (empty($maarchUrl)) {
            throw new ParameterStringCanNotBeEmptyProblem(
                'maarchUrl',
                ['info' => "The config 'maarchUrl' in config.json is empty or null."]
            );
        }

        $emails = [];
        $rootUserBody = '';
        $adminUser = (new UserRepository())->getSuperAdmin();
        $rootUsers = (new UserRepository())->getRootUsers();
        $emailRepository = new EmailRepository(new UserRepository());

        $oldEmails = DatabaseModel::select([
            'select' => ['recipients', 'object'],
            'table'  => ['emails'],
            'where'  => ['status = ?', 'send_date IS NOT NULL', 'object LIKE ?'],
            'data'   => [EmailStatus::SENT->value, 'API Token Expire%']
        ]);

        $borderStyle = "style=\"border:1px solid black;padding:5px;\"";

        foreach ($tokensOfAlert as $alert => $tokens) {
            $pinSpanStyle = "height:7px;display:inline-block;border-radius:10px;padding:5px 8px;margin-right:5px;";
            $rootUserBody .= match ($alert) {
                'expireIn1Day' => "<h3><span style=\"{$pinSpanStyle}background:orange;\"></span> " .
                    _API_TOKEN_EXPIRES_TOMORROW . "</h3>",
                'expireIn14Days' => "<h3><span style=\"{$pinSpanStyle}background:yellow;\"></span> " .
                    _API_TOKEN_EXPIRES_IN_14_DAYS_OR_LESS . "</h3>",
                'expireIn30Days' => "<h3><span style=\"{$pinSpanStyle}background:yellow;\"></span> " .
                    _API_TOKEN_EXPIRES_IN_30_DAYS_OR_LESS . "</h3>",
                default => "<h3><span style=\"{$pinSpanStyle}background:red;\"></span> " .
                    _API_TOKEN_EXPIRED . "</h3>"
            };

            $rootUserBody .= "<h3></h3>";
            $rootUserBody .= "<table style=\"width:100%; border:1px solid black;\">";
            $rootUserBody .= "<tr><th $borderStyle>" . _TOKEN_CREATION_DATE . "</th>";
            $rootUserBody .= "<th $borderStyle>" . _USER_FULL_NAME . "</th>";
            $rootUserBody .= "<th $borderStyle>" . _USER_EMAIL . "</th>";
            $rootUserBody .= "<th $borderStyle>" . _USER_INTERFACE_LINK . "</th></tr>";

            foreach ($tokens as $token) {
                $body = _HELLO . " {$token->getUser()->getFullName()}<br/><br/>";

                if ($alert === 'expireIn1Day') {
                    $object = _API_TOKEN_EXPIRES_TOMORROW;
                    $body .= _YOUR_PERSONAL_ACCESS_TOKEN_EXPIRE_TOMORROW;
                } elseif ($alert === 'expireIn14Days') {
                    $object = _API_TOKEN_EXPIRES_IN_14_DAYS_OR_LESS;
                    $body .= _YOUR_PERSONAL_ACCESS_TOKEN_EXPIRE_IN_ABOUT_14_DAYS;
                } elseif ($alert === 'expireIn30Days') {
                    $object = _API_TOKEN_EXPIRES_IN_30_DAYS_OR_LESS;
                    $body .= _YOUR_PERSONAL_ACCESS_TOKEN_EXPIRE_IN_ABOUT_30_DAYS;
                } else {
                    $object = _API_TOKEN_EXPIRED;
                    $body .= _YOUR_PERSONAL_ACCESS_TOKEN_HAS_EXPIRE;
                }

                $url = "$maarchUrl/users/{$token->getUser()->getId()}";
                $userLinkElement = "<a href=\"$url\" target=\"_blank\">{$token->getUser()->getFullName()}</a>";

                $rootUserBody .= "<tr><td $borderStyle>{$token->getCreationDate()->format('Y-m-d H:i:s')}</td>";
                $rootUserBody .= "<td $borderStyle>$userLinkElement</td>";
                $rootUserBody .= "<td $borderStyle>{$token->getUser()->getMail()}</td></tr>";

                foreach ($oldEmails as $oldEmail) {
                    if (
                        $oldEmail['recipients'][0]['email'] === $token->getUser()->getMail() &&
                        $oldEmail['object'] === $object
                    ) {
                        continue 2;
                    }
                }

                $body .= _CONTACT_YOUR_ADMIN_TO_RENEW_YOUR_TOKEN;

                // check if en email already exists to this user for this object
                $email_ = (new Email())
                    ->setSender(['email' => self::$serverEmailConfig->getValue()['from']])
                    ->setUser($adminUser)
                    ->setStatus(EmailStatus::EXPRESS)
                    ->setCreationDate(new DateTimeImmutable())
                    ->setRecipients([$token->getUser()->getMail()])
                    ->setObject($object)
                    ->setIsHtml(true)
                    ->setBody($body);

                if (!$emailRepository->doesEmailExist($email_)) {
                    $emails[] = $email_;
                }
            }

            $rootUserBody .= "</table><br/>";
        }

        // create the summary email for root users
        $rootUserBody = _EMAIL_HEADER_OF_ROOT_USER_FOR_ACCESS_TOKEN_EXPIRATION . "<br/>$rootUserBody<br/><br/>";

        foreach ($rootUsers as $rootUser) {
            $email_ = (new Email())
                ->setSender(['email' => self::$serverEmailConfig->getValue()['from']])
                ->setUser($adminUser)
                ->setStatus(EmailStatus::EXPRESS)
                ->setCreationDate(new DateTimeImmutable())
                ->setRecipients([$rootUser->getMail()])
                ->setObject(_SUMMARY_OF_API_TOKEN_EXPIRATION)
                ->setIsHtml(true)
                ->setBody($rootUserBody);

            if (!$emailRepository->doesEmailExist($email_)) {
                $emails[] = $email_;
            }
        }

        return $emails;
    }

    /**
     * @param LoggerInterface $logger
     * @param EmailInterface[] $emails
     *
     * @return void
     * @throws Exception
     */
    private static function sendAllEmails(LoggerInterface $logger, array $emails): void
    {
        if (empty($emails)) {
            $logger->notice("No emails to send");
            return;
        }

        $sendEmail = SendEmailFactory::create($logger);
        $sendEmail->setEmailServerConfig(self::$serverEmailConfig);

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
                'status'              => $email->getStatus()->value,
                'message_exchange_id' => $email->getMessageExchangeId(),
                'creation_date'       => 'CURRENT_TIMESTAMP'
            ];
        }

        DatabaseModel::insertMultiple([
            'table'   => 'emails',
            'columns' => [
                'user_id',
                'sender',
                'recipients',
                'cc',
                'cci',
                'object',
                'body',
                'document',
                'is_html',
                'status',
                'message_exchange_id',
                'creation_date'
            ],
            'values'  => $dbEmailsValues
        ]);
    }
}

// phpcs:disable
try {
    ApiTokenExpirationNotificationAlertScript::run();
} catch (Exception $e) {
    echo "[ApiTokenExpirationNotificationAlertScript][Exception] {$e->getMessage()}";
}
// phpcs:enable
