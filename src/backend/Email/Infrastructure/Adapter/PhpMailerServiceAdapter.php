<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief PhpMailer Service Adapter
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Email\Infrastructure\Adapter;

use DOMDocument;
use Exception;
use MaarchCourrier\Core\Domain\Configuration\Port\ConfigurationInterface;
use MaarchCourrier\Email\Domain\Port\EmailServiceAdapterInterface;
use PHPMailer\PHPMailer\PHPMailer;
use SrcCore\controllers\PasswordController;
use SrcCore\models\CoreConfigModel;
use SrcCore\models\TextFormatModel;

class PhpMailerServiceAdapter implements EmailServiceAdapterInterface
{
    private PHPMailer $mailer;

    public function __construct()
    {
        $this->mailer = new PHPMailer();
    }

    /**
     * @throws Exception
     */
    public function initialize(ConfigurationInterface $config): void
    {
        if (in_array($config->getValue()['type'], ['smtp', 'mail'])) {
            if ($config->getValue()['type'] == 'smtp') {
                $this->mailer->isSMTP();
            } elseif ($config->getValue()['type'] == 'mail') {
                $this->mailer->isMail();
            }

            $maarchUrl = CoreConfigModel::getApplicationUrl();
            if (empty($maarchUrl)) {
                $this->mailer->Hostname = parse_url($maarchUrl, PHP_URL_HOST);
            }

            $this->mailer->Host = $config->getValue()['host'];
            $this->mailer->Port = $config->getValue()['port'];
            $this->mailer->SMTPAutoTLS = false;
            if (!empty($config->getValue()['secure'])) {
                $this->mailer->SMTPSecure = $config->getValue()['secure'];
            }
            $this->mailer->SMTPAuth = $config->getValue()['auth'];
            if ($config->getValue()['auth']) {
                $this->mailer->Username = $config->getValue()['user'];
                if (!empty($config->getValue()['password'])) {
                    $this->mailer->Password = PasswordController::decrypt(['encryptedData' => $config->getValue()['password']]);
                }
            }
        } elseif ($config->getValue()['type'] == 'sendmail') {
            $this->mailer->isSendmail();
        } elseif ($config->getValue()['type'] == 'qmail') {
            $this->mailer->isQmail();
        }

        $this->mailer->CharSet = $config->getValue()['charset'];
    }

    /**
     * Sets the email reply to details.
     *
     * @param string $email Reply to email address.
     *
     * @return void
     * @throws Exception
     */
    public function setReplyToEmail(string $email): void
    {
        if (!empty($email)) {
            $this->mailer->addReplyTo($email);
        }
    }

    /**
     * @throws Exception
     */
    public function setSender(string $email, ?string $name = null): void
    {
        $setFrom = '';
        if (!empty($name)) {
            $setFrom = TextFormatModel::normalize(['string' => $name]);
            $setFrom = ucwords($setFrom);
        }
        $this->mailer->setFrom($email, $setFrom);
    }

    /**
     * @throws Exception
     */
    public function setRecipients(array $to, array $cc = [], array $bcc = []): void
    {
        foreach ($to as $recipient) {
            $this->mailer->addAddress($recipient);
        }
        foreach ($cc as $recipient) {
            $this->mailer->addCC($recipient);
        }
        foreach ($bcc as $recipient) {
            $this->mailer->addBCC($recipient);
        }
    }

    public function setSubject(string $subject): void
    {
        $this->mailer->Subject = $subject;
    }

    public function setBody(string $body, bool $isHtml = true): void
    {
        if ($isHtml && !empty($body)) {
            $dom = new DOMDocument();
            $internalErrors = libxml_use_internal_errors(true);
            $dom->loadHTML($body, LIBXML_NOWARNING);
            libxml_use_internal_errors($internalErrors);
            $images = $dom->getElementsByTagName('img');

            foreach ($images as $key => $image) {
                $originalSrc = $image->getAttribute('src');
                if (preg_match('/^data:image\/(\w+);base64,/', $originalSrc)) {
                    $encodedImage = substr($originalSrc, strpos($originalSrc, ',') + 1);
                    $imageFormat = substr($originalSrc, 11, strpos($originalSrc, ';') - 11);
                    $this->mailer->addStringEmbeddedImage(
                        base64_decode($encodedImage),
                        "embeded$key",
                        "embeded$key.$imageFormat"
                    );
                    $body = str_replace($originalSrc, "cid:embeded$key", $body);
                }
            }
        }
        if (empty($body)) {
            $this->mailer->AllowEmpty = true;
        }
        $this->mailer->isHTML($isHtml);
        $this->mailer->Body = $body;
    }

    /**
     * @throws Exception
     */
    public function addAttachments(array $attachments): void
    {
        foreach ($attachments as $attachment) {
            if (!empty($attachment['fileContent'] ?? null) && !empty($attachment['filename'] ?? null)) {
                $this->mailer->addStringAttachment(base64_encode($attachment['fileContent']), $attachment['filename']);
            } elseif (!empty($attachment['path'] ?? null)) {
                $this->mailer->addAttachment($attachment['path'], $attachment['filename'] ?? '');
            }
        }
    }

    /**
     * @throws Exception
     */
    public function send(): bool
    {
        return $this->mailer->send();
    }
}
