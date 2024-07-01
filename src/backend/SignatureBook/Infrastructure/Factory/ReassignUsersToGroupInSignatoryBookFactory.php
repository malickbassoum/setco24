<?php

namespace MaarchCourrier\SignatureBook\Infrastructure\Factory;

use MaarchCourrier\SignatureBook\Application\Group\ReassignUsersToGroupInSignatoryBook;
use MaarchCourrier\SignatureBook\Infrastructure\MaarchParapheurUserService;
use MaarchCourrier\SignatureBook\Infrastructure\SignatureServiceJsonConfigLoader;

class ReassignUsersToGroupInSignatoryBookFactory
{

    public function create(): ReassignUsersToGroupInSignatoryBook
    {
        $signatureBookUser = new MaarchParapheurUserService();
        $signatureBookConfigLoader = new SignatureServiceJsonConfigLoader();

        return new ReassignUsersToGroupInSignatoryBook(
            $signatureBookUser,
            $signatureBookConfigLoader
        );
    }
}
