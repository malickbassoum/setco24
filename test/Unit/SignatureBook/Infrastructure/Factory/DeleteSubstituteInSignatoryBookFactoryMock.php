<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief   Delete Substitute In SignatoryBook Factory Mock
 * @author  dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\SignatureBook\Infrastructure\Factory;

use MaarchCourrier\Core\Domain\SignatureBook\Port\DeleteSubstituteInSignatoryBookFactoryInterface;
use MaarchCourrier\SignatureBook\Application\User\DeleteSubstituteInSignatoryBook;
use MaarchCourrier\Tests\Unit\SignatureBook\Mock\Action\SignatureServiceJsonConfigLoaderMock;
use MaarchCourrier\Tests\Unit\SignatureBook\Mock\User\MaarchParapheurUserServiceMock;

class DeleteSubstituteInSignatoryBookFactoryMock implements DeleteSubstituteInSignatoryBookFactoryInterface
{
    public function __construct(
        private readonly MaarchParapheurUserServiceMock $maarchParapheurUserServiceMock,
        private readonly SignatureServiceJsonConfigLoaderMock $signatureServiceJsonConfigLoaderMock,
    ) {
    }

    public function create(): DeleteSubstituteInSignatoryBook
    {
        return new DeleteSubstituteInSignatoryBook(
            $this->maarchParapheurUserServiceMock,
            $this->signatureServiceJsonConfigLoaderMock
        );
    }
}
