<?php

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