<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Email Service Adapter Fake class
 *
 * A fake is a simplified implementation to simulate the original behavior.
 *
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\Email;

use MaarchCourrier\Core\Domain\Configuration\Port\ConfigurationInterface;
use MaarchCourrier\Core\Domain\User\Port\UserInterface;
use MaarchCourrier\Email\Domain\Port\EmailServiceAdapterInterface;

class EmailServiceAdapterFake implements EmailServiceAdapterInterface
{
    public bool $isInitialize = false;
    public bool $isSenderSet = false;
    public string $senderEmail = '';
    public ?string $senderName = null;
    public bool $isReplyToSet = false;
    public bool $isRecipientsSet = false;
    public array $pastRecipientEmails = [];
    public bool $isCcSet = false;
    public array $pastCcEmails = [];
    public bool $isBccSet = false;
    public array $pastBccEmails = [];
    public bool $isSubjectSet = false;
    public bool $isBodySet = false;
    public bool $isAttachmentsSet = false;
    public array $pastAttachments = [];
    public bool $isSend = false;

    /**
     * @inheritDoc
     */
    public function initialize(ConfigurationInterface $config, UserInterface $sendByUser): void
    {
        $this->isInitialize = true;
    }

    /**
     * @inheritDoc
     */
    public function setSender(string $email, ?string $name = null): void
    {
        if (!empty($email)) {
            $this->isSenderSet = true;
            $this->senderEmail = $email;
        }
        $this->senderName = $name;
    }

    /**
     * @inheritDoc
     */
    public function setReplyToEmail(string $email): void
    {
        if (!empty($email)) {
            $this->isReplyToSet = true;
        }
    }

    /**
     * @inheritDoc
     */
    public function setRecipients(array $to, array $cc = [], array $bcc = []): void
    {
        if (!empty($to)) {
            $this->isRecipientsSet = true;
            $this->pastRecipientEmails = $to;
        }
        if (!empty($cc)) {
            $this->isCcSet = true;
            $this->pastCcEmails = $cc;
        }
        if (!empty($bcc)) {
            $this->isBccSet = true;
            $this->pastBccEmails = $bcc;
        }
    }

    /**
     * @inheritDoc
     */
    public function setSubject(string $subject): void
    {
        if (!empty($subject)) {
            $this->isSubjectSet = true;
        }
    }

    /**
     * @inheritDoc
     */
    public function setBody(string $body, bool $isHtml = true): void
    {
        if (!empty($body)) {
            $this->isBodySet = true;
        }
    }

    /**
     * @inheritDoc
     */
    public function addAttachments(array $attachments): void
    {
        if (!empty($attachments)) {
            $this->isAttachmentsSet = true;
            $this->pastAttachments = $attachments;
        }
    }

    /**
     * @inheritDoc
     */
    public function send(): bool
    {
        return $this->isSend;
    }
}
