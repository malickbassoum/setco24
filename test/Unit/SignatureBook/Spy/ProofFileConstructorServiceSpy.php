<?php

namespace MaarchCourrier\Tests\Unit\SignatureBook\Spy;

use MaarchCourrier\SignatureBook\Domain\Port\ProofFileConstructorServiceInterface;

class ProofFileConstructorServiceSpy implements ProofFileConstructorServiceInterface
{

    public function createZip(array $docsToZip): array
    {
        return [];
    }

    public function makeXmlFromArray(array $array, string $rootElement = "root"): string
    {
        return "";
    }

    public function makePdfFromArray(array $data): string
    {
        return "";
    }
}
