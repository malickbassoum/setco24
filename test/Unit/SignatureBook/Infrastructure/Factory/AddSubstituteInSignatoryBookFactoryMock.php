<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief   Add Substitute In Signatory Book Factory Mock
 * @author  dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\SignatureBook\Infrastructure\Factory;

use MaarchCourrier\Core\Domain\SignatureBook\Port\AddSubstituteInSignatoryBookFactoryInterface;
use MaarchCourrier\SignatureBook\Application\User\AddSubstituteInSignatoryBook;
use MaarchCourrier\Tests\Unit\Basket\Mock\RedirectBasketRepositoryMock;
use MaarchCourrier\Tests\Unit\SignatureBook\Mock\Action\SignatureServiceJsonConfigLoaderMock;
use MaarchCourrier\Tests\Unit\SignatureBook\Mock\User\MaarchParapheurUserServiceMock;

class AddSubstituteInSignatoryBookFactoryMock implements AddSubstituteInSignatoryBookFactoryInterface
{
    public function __construct(
        private readonly MaarchParapheurUserServiceMock $maarchParapheurUserServiceMock,
        private readonly SignatureServiceJsonConfigLoaderMock $signatureServiceJsonConfigLoaderMock,
        private readonly RedirectBasketRepositoryMock $redirectBasketRepositoryMock,
    ) {
    }

    /**
     * @return AddSubstituteInSignatoryBook
     */
    public function create(): AddSubstituteInSignatoryBook
    {
        return new AddSubstituteInSignatoryBook(
            $this->maarchParapheurUserServiceMock,
            $this->signatureServiceJsonConfigLoaderMock,
            $this->redirectBasketRepositoryMock,
        );
    }
}
