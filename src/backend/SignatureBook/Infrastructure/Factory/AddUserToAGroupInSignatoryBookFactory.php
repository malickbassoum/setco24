<?php

namespace MaarchCourrier\SignatureBook\Infrastructure\Factory;

use MaarchCourrier\SignatureBook\Application\User\AddUserToAGroupInSignatoryBook;
use MaarchCourrier\SignatureBook\Infrastructure\MaarchParapheurUserService;
use MaarchCourrier\SignatureBook\Infrastructure\SignatureServiceJsonConfigLoader;

class AddUserToAGroupInSignatoryBookFactory
{
    public function create(): AddUserToAGroupInSignatoryBook
    {
        $signatureBookUser = new MaarchParapheurUserService();
        $signatureBookConfigLoader = new SignatureServiceJsonConfigLoader();

        return new AddUserToAGroupInSignatoryBook(
            $signatureBookUser,
            $signatureBookConfigLoader
        );
    }
}
