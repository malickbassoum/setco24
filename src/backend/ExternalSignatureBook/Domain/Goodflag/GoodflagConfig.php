<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Goodflag Configuration class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\ExternalSignatureBook\Domain\Goodflag;

use JsonSerializable;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Port\GoodflagConfigInterface;

class GoodflagConfig implements GoodflagConfigInterface, JsonSerializable
{
    private string $url;
    private string $accessToken;
    public function setUrl(string $url): GoodflagConfigInterface
    {
        $this->url = $url;
        return $this;
    }

    public function getUrl(): string
    {
        return $this->url;
    }

    public function setAccessToken(string $accessToken): GoodflagConfigInterface
    {
        $this->accessToken = $accessToken;
        return $this;
    }

    public function getAccessToken(): string
    {
        return $this->accessToken;
    }

    public function jsonSerialize(): array
    {
        return [
            'url'         => $this->getUrl(),
            'accessToken' => $this->getAccessToken()
        ];
    }
}
