<?php

namespace MaarchCourrier\User\Infrastructure\Factory;

use MaarchCourrier\Basket\Infrastructure\Repository\RedirectBasketRepository;
use MaarchCourrier\User\Application\AddSignatorySubstitute;
use MaarchCourrier\User\Infrastructure\Repository\UserRepository;

class AddSignatorySubstituteFactory
{
    public function create(): AddSignatorySubstitute
    {
        return new AddSignatorySubstitute(
            new UserRepository(),
            new RedirectBasketRepository()
        );
    }
}