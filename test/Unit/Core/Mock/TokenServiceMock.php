<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Token Service Mock
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\Core\Mock;

use stdClass;
use MaarchCourrier\Core\Domain\TokenServiceInterface;

class TokenServiceMock implements TokenServiceInterface
{
    public string $generatedToken = 'Fake token';
    public ?string $latestToken = null;
    public bool $canDecodeToken = true;
    public stdClass $decodedToken;

    public function generate(array $payload): string
    {
        return $this->generatedToken;
    }

    public function decode(string $token): ?stdClass
    {
        $this->latestToken = $token;
        if (!isset($this->decodedToken)) {
            $this->decodedToken = new stdClass();
        }
        return $this->canDecodeToken ? $this->decodedToken : null;
    }
}
