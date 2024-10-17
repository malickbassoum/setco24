<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Ixbus Config Interface
 * @author dev@maarch.org
 */

namespace MaarchCourrier\ExternalSignatureBook\Domain\Ixbus\Port;

interface IxbusConfigInterface
{
    public function getId(): string;
    public function setId(string $id): self;
    public function getTokenAPI(): ?string;
    public function setTokenAPI(?string $token): self;
    public function getUrl(): ?string;
    public function setUrl(?string $url): self;
    public function getOptionSendOfficeDocument(): ?bool;
    public function setOptionSendOfficeDocument(?bool $optionSendOfficeDocument): self;
    /**
     * New config from instances
     * @return bool
     */
    public function isNewConfig(): bool;
    /**
     * @return ?IxbusInstanceConfigInterface[]
     */
    public function getInstances(): ?array;
    /**
     * @param ?IxbusInstanceConfigInterface[] $instances
     *
     * @return self
     */
    public function setInstances(?array $instances): self;


    /*
    public function getId(): ?string;
    public function setId(?string $id): self;
    public function getLabel(): ?string;
    public function setLabel(?string $label): self;
    public function getTokenAPI(): string;
    public function setTokenAPI(string $tokenAPI): self;
    public function getUrl(): string;
    public function setUrl(string $url): self;
    public function getOptionSendOfficeDocument(): bool;
    public function setOptionSendOfficeDocument(bool $optionSendOfficeDocument): self;
    */
}
