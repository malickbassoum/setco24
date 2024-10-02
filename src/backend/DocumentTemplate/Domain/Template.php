<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Template
 * @author dev@maarch.org
 */

namespace MaarchCourrier\DocumentTemplate\Domain;

use MaarchCourrier\Core\Domain\DocumentStorage\Port\HasDocumentFileInterface;
use MaarchCourrier\DocumentStorage\Domain\Document;
use MaarchCourrier\DocumentStorage\Domain\DocumentStorageType;
use MaarchCourrier\DocumentTemplate\Domain\Port\TemplateInterface;

class Template implements TemplateInterface, HasDocumentFileInterface
{
    private int $id;
    private string $label;
    private ?string $comment = null;
    private ?string $content = null;
    private string $type;
    private string $style;
    private string $dataSource;
    private string $target;
    private string $attachmentType;
    private ?string $subject;
    private array $options;
    private ?string $path = null;
    private ?string $fileName = null;
    private ?Document $document = null;
    private ?TemplateFileInfo $fileInfo;


    public static function createFromArray(array $value): TemplateInterface
    {
        return (new Template())
            ->setId($value['template_id'] ?? -1)
            ->setLabel($value['template_label'] ?? '')
            ->setComment($value['template_comment'] ?? null)
            ->setContent($value['template_content'] ?? null)
            ->setType($value['template_type'] ?? '')
            ->setStyle($value['template_style'] ?? '')
            ->setDataSource($value['template_datasource'] ?? '')
            ->setTarget($value['template_target'] ?? '')
            ->setAttachmentType($value['template_attachment_type'] ?? '')
            ->setSubject($value['subject'] ?? null)
            ->setOptions(json_decode($value['options'], true) ?? [])
            ->setPath($value['template_path'] ?? null)
            ->setFileName($value['template_file_name'] ?? null);
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): TemplateInterface
    {
        $this->id = $id;
        return $this;
    }

    public function getLabel(): string
    {
        return $this->label;
    }

    public function setLabel(string $id): TemplateInterface
    {
        $this->label = $id;
        return $this;
    }

    public function getComment(): ?string
    {
        return $this->comment;
    }

    public function setComment(?string $comment): TemplateInterface
    {
        $this->comment = $comment;
        return $this;
    }

    public function getContent(): ?string
    {
        return $this->content;
    }

    public function setContent(?string $content): TemplateInterface
    {
        $this->content = $content;
        return $this;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function setType(string $type): TemplateInterface
    {
        $this->type = $type;
        return $this;
    }

    public function getStyle(): string
    {
        return $this->style;
    }

    public function setStyle(string $style): TemplateInterface
    {
        $this->style = $style;
        return $this;
    }

    public function getDataSource(): string
    {
        return $this->dataSource;
    }

    public function setDataSource(string $dataSource): TemplateInterface
    {
        $this->dataSource = $dataSource;
        return $this;
    }

    public function getTarget(): string
    {
        return $this->target;
    }

    public function setTarget(string $target): TemplateInterface
    {
        $this->target = $target;
        return $this;
    }

    public function getAttachmentType(): string
    {
        return $this->attachmentType;
    }

    public function setAttachmentType(string $attachmentType): TemplateInterface
    {
        $this->attachmentType = $attachmentType;
        return $this;
    }

    public function getSubject(): ?string
    {
        return $this->subject;
    }

    public function setSubject(?string $subject): TemplateInterface
    {
        $this->subject = $subject;
        return $this;
    }

    public function getOptions(): array
    {
        return $this->options;
    }

    public function setOptions(array $options): TemplateInterface
    {
        $this->options = $options;
        return $this;
    }

    public function getDocServerId(): ?string
    {
        return DocumentStorageType::TEMPLATES->value;
    }

    public function getPath(): ?string
    {
        return $this->path;
    }

    public function setPath(?string $path): TemplateInterface
    {
        $this->path = $path;
        return $this;
    }
    public function getFileName(): ?string
    {
        return $this->fileName;
    }

    public function setFileName(?string $fileName): TemplateInterface
    {
        $this->fileName = $fileName;
        return $this;
    }

    public function getDocument(): Document
    {
        return $this->document;
    }

    public function setDocument(Document $document): TemplateInterface
    {
        $this->document = $document;
        return $this;
    }

    public function getFileInfo(): ?TemplateFileInfo
    {
        return $this->fileInfo;
    }

    public function setFileInfo(?TemplateFileInfo $fileInfo): TemplateInterface
    {
        $this->fileInfo = $fileInfo;
        return $this;
    }
}
