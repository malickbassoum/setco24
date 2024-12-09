<?php

namespace MaarchCourrier\Core\Infrastructure\Factory;

use MaarchCourrier\Core\Application\User\AddSignatorySubstituteAndSynchro;
use MaarchCourrier\SignatureBook\Infrastructure\Factory\User\AddSubstituteInSignatoryBookFactory;
use MaarchCourrier\User\Infrastructure\Factory\AddSignatorySubstituteFactory;

class AddSignatorySubstituteAndSynchroFactory
{
    public function create(): AddSignatorySubstituteAndSynchro
    {
        $addSignatorySubstitute = (new AddSignatorySubstituteFactory())->create();
        $addSignatoryInSignatoryBook = (new AddSubstituteInSignatoryBookFactory())->create();

        return new AddSignatorySubstituteAndSynchro(
            $addSignatorySubstitute,
            $addSignatoryInSignatoryBook
        );
    }
}