<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief SignatureBookResource class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\SignatureBook\Domain;

use JsonSerializable;
use MaarchCourrier\Core\Domain\Attachment\Port\AttachmentInterface;
use MaarchCourrier\Core\Domain\MainResource\Port\MainResourceInterface;

class SignatureBookResource implements JsonSerializable
{
    private int $resId;
    private ?int $resIdMaster = null;
    private string $title;
    private string $chrono;
    private int $creatorId;
    private ?int $signedResId = null;
    private string $type;
    private string $typeLabel;
    private bool $isConverted = false;
    private bool $canModify = false;
    private bool $canDelete = false;
    private ?int $externalDocumentId = null;

    /**
     * @param MainResourceInterface $mainResource
     * @return SignatureBookResource
     */
    public static function createFromMainResource(MainResourceInterface $mainResource): SignatureBookResource
    {
        return (new SignatureBookResource())
            ->setResId($mainResource->getResId())
            ->setTitle($mainResource->getSubject())
            ->setCreatorId($mainResource->getTypist()->getId())
            ->setChrono($mainResource->getChrono())
            ->setType('main_document')
            ->setTypeLabel('Document Principal')
            ->setExternalDocumentId($mainResource->getExternalDocumentId());
    }

    /**
     * @param AttachmentInterface $attachment
     * @return SignatureBookResource
     */
    public static function createFromAttachment(AttachmentInterface $attachment): SignatureBookResource
    {
        return (new SignatureBookResource())
            ->setResId($attachment->getResId())
            ->setResIdMaster($attachment->getMainResource()->getResId())
            ->setTitle($attachment->getTitle())
            ->setChrono($attachment->getChrono())
            ->setCreatorId($attachment->getTypist()->getId())
            ->setSignedResId($attachment->getRelation())
            ->setType($attachment->getTypeIdentifier())
            ->setTypeLabel($attachment->getTypeLabel())
            ->setExternalDocumentId($attachment->getExternalDocumentId());
    }

    /**
     * @return int
     */
    public function getResId(): int
    {
        return $this->resId;
    }

    /**
     * @param int $resId
     * @return $this
     */
    public function setResId(int $resId): self
    {
        $this->resId = $resId;
        return $this;
    }

    /**
     * @return int|null
     */
    public function getResIdMaster(): ?int
    {
        return $this->resIdMaster;
    }

    /**
     * @param int|null $resIdMaster
     * @return $this
     */
    public function setResIdMaster(?int $resIdMaster): self
    {
        $this->resIdMaster = $resIdMaster;
        return $this;
    }

    /**
     * @return string
     */
    public function getTitle(): string
    {
        return $this->title;
    }

    /**
     * @param string $title
     * @return $this
     */
    public function setTitle(string $title): self
    {
        $this->title = $title;
        return $this;
    }

    /**
     * @return string
     */
    public function getChrono(): string
    {
        return $this->chrono;
    }

    /**
     * @param string $chrono
     * @return $this
     */
    public function setChrono(string $chrono): self
    {
        $this->chrono = $chrono;
        return $this;
    }

    /**
     * @return int
     */
    public function getCreatorId(): int
    {
        return $this->creatorId;
    }

    /**
     * @param int $creatorId
     * @return $this
     */
    public function setCreatorId(int $creatorId): self
    {
        $this->creatorId = $creatorId;
        return $this;
    }

    /**
     * @return int|null
     */
    public function getSignedResId(): ?int
    {
        return $this->signedResId;
    }

    /**
     * @param int|null $signedResId
     * @return $this
     */
    public function setSignedResId(?int $signedResId): self
    {
        $this->signedResId = $signedResId;
        return $this;
    }

    /**
     * @return string
     */
    public function getType(): string
    {
        return $this->type;
    }

    /**
     * @param string $type
     * @return $this
     */
    public function setType(string $type): self
    {
        $this->type = $type;
        return $this;
    }

    /**
     * @return string
     */
    public function getTypeLabel(): string
    {
        return $this->typeLabel;
    }

    /**
     * @param string $typeLabel
     * @return $this
     */
    public function setTypeLabel(string $typeLabel): self
    {
        $this->typeLabel = $typeLabel;
        return $this;
    }

    /**
     * @return bool
     */
    public function isConverted(): bool
    {
        return $this->isConverted;
    }

    /**
     * @param bool $isConverted
     * @return $this
     */
    public function setIsConverted(bool $isConverted): self
    {
        $this->isConverted = $isConverted;
        return $this;
    }

    /**
     * @return bool
     */
    public function isCanModify(): bool
    {
        return $this->canModify;
    }

    /**
     * @param bool $canModify
     * @return $this
     */
    public function setCanModify(bool $canModify): self
    {
        $this->canModify = $canModify;
        return $this;
    }

    /**
     * @return bool
     */
    public function isCanDelete(): bool
    {
        return $this->canDelete;
    }

    /**
     * @param bool $canDelete
     * @return $this
     */
    public function setCanDelete(bool $canDelete): self
    {
        $this->canDelete = $canDelete;
        return $this;
    }

    /**
     * @return int|null
     */
    public function getExternalDocumentId(): ?int
    {
        return $this->externalDocumentId;
    }

    /**
     * @param int|null $externalDocumentId
     * @return self
     */
    private function setExternalDocumentId(?int $externalDocumentId): self
    {
        $this->externalDocumentId = $externalDocumentId;
        return $this;
    }

    /**
     * @return array
     */
    public function jsonSerialize(): array
    {
        return [
            'resId'       => $this->getResId(),
            'resIdMaster' => $this->getResIdMaster(),
            'title'       => $this->getTitle(),
            'chrono'      => $this->getChrono(),
            'signedResId' => $this->getSignedResId(),
            'type'        => $this->getType(),
            'typeLabel'   => $this->getTypeLabel(),
            'isConverted' => $this->isConverted(),
            'canModify'   => $this->isCanModify(),
            'canDelete'   => $this->isCanDelete(),
            'externalDocumentId'  => $this->getExternalDocumentId()
        ];
    }
}
