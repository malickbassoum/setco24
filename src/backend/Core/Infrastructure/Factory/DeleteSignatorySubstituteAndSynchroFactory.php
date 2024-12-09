<?php

namespace MaarchCourrier\Core\Infrastructure\Factory;


use MaarchCourrier\Core\Application\User\DeleteSignatorySubstituteAndSynchro;
use MaarchCourrier\SignatureBook\Infrastructure\Factory\User\DeleteSubstituteInSignatoryBookFactory;
use MaarchCourrier\User\Infrastructure\Factory\DeleteSignatorySubstituteFactory;

class DeleteSignatorySubstituteAndSynchroFactory
{
    public function create(): DeleteSignatorySubstituteAndSynchro
    {
        $deleteSignatorySubstitute = (new DeleteSignatorySubstituteFactory())->create();
        $deleteSubstituteInSignatoryBook = (new DeleteSubstituteInSignatoryBookFactory())->create();

        return new DeleteSignatorySubstituteAndSynchro(
            $deleteSignatorySubstitute,
            $deleteSubstituteInSignatoryBook
        );
    }
}