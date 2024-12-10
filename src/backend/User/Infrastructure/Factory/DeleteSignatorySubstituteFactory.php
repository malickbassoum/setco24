<?php

namespace MaarchCourrier\User\Infrastructure\Factory;

use MaarchCourrier\Basket\Infrastructure\Repository\RedirectBasketRepository;
use MaarchCourrier\Core\Infrastructure\Database\DatabaseService;
use MaarchCourrier\SignatureBook\Infrastructure\Factory\User\DeleteSubstituteInSignatoryBookFactory;
use MaarchCourrier\User\Application\DeleteSignatorySubstitute;
use MaarchCourrier\User\Infrastructure\CurrentUserInformations;
use MaarchCourrier\User\Infrastructure\Repository\UserRepository;

class DeleteSignatorySubstituteFactory
{
    public function create(): DeleteSignatorySubstitute
    {
        return new DeleteSignatorySubstitute(
            new UserRepository(),
            new CurrentUserInformations(),
            new RedirectBasketRepository(),
            new DeleteSubstituteInSignatoryBookFactory(),
            new DatabaseService()
        );
    }
}
