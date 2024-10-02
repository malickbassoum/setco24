<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Docserver class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\DocumentStorage\Domain;

class DocServer
{
    private int $id;
    private string $docserverId;
    private DocumentStorageType $type;
    private string $pathTemplate;
    private DocumentStorageColl $coll;
    private bool $isEncrypted;

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): self
    {
        $this->id = $id;
        return $this;
    }

    public function getDocserverId(): string
    {
        return $this->docserverId;
    }

    public function setDocserverId(string $docserverId): self
    {
        $this->docserverId = $docserverId;
        return $this;
    }

    public function getType(): DocumentStorageType
    {
        return $this->type;
    }

    public function setType(DocumentStorageType $type): self
    {
        $this->type = $type;
        return $this;
    }

    public function getPathTemplate(): string
    {
        return $this->pathTemplate;
    }

    public function setPathTemplate(string $pathTemplate): self
    {
        $this->pathTemplate = $pathTemplate;
        return $this;
    }

    public function getColl(): DocumentStorageColl
    {
        return $this->coll;
    }

    public function setColl(DocumentStorageColl $coll): self
    {
        $this->coll = $coll;
        return $this;
    }

    public function getIsEncrypted(): bool
    {
        return $this->isEncrypted;
    }

    public function setIsEncrypted(bool $isEncrypted): self
    {
        $this->isEncrypted = $isEncrypted;
        return $this;
    }
}
