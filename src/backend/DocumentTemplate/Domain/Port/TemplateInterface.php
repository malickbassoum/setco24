<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Template Interface
 * @author dev@maarch.org
 */

namespace MaarchCourrier\DocumentTemplate\Domain\Port;

use MaarchCourrier\DocumentStorage\Domain\Document;
use MaarchCourrier\DocumentTemplate\Domain\TemplateFileInfo;

interface TemplateInterface
{
    public static function createFromArray(array $value): self;
    public function getId(): int;
    public function setId(int $id): self;
    public function getLabel(): string;
    public function setLabel(string $id): self;
    public function getComment(): ?string;
    public function setComment(?string $comment): self;
    public function getContent(): ?string;
    public function setContent(?string $content): self;
    public function getType(): string;
    public function setType(string $type): self;
    public function getStyle(): string;
    public function setStyle(string $style): self;
    public function getDataSource(): string;
    public function setDataSource(string $dataSource): self;
    public function getTarget(): string;
    public function setTarget(string $target): self;
    public function getAttachmentType(): string;
    public function setAttachmentType(string $attachmentType): self;
    public function getSubject(): ?string;
    public function setSubject(?string $subject): self;
    public function getOptions(): array;
    public function setOptions(array $options): self;
    public function getPath(): ?string;
    public function setPath(?string $path): self;
    public function getFileName(): ?string;
    public function setFileName(?string $fileName): self;
    public function getDocument(): Document;
    public function setDocument(Document $document): self;
    public function getFileInfo(): ?TemplateFileInfo;
    public function setFileInfo(?TemplateFileInfo $fileInfo): self;
}
