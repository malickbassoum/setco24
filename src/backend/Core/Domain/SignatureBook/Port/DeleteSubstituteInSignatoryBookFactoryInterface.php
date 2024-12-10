<?php

namespace MaarchCourrier\Core\Domain\SignatureBook\Port;

use MaarchCourrier\SignatureBook\Application\User\DeleteSubstituteInSignatoryBook;

interface DeleteSubstituteInSignatoryBookFactoryInterface
{
    public function create(): DeleteSubstituteInSignatoryBook;
}
