<?php

namespace MaarchCourrier\Tests\Unit\SignatureBook\Mock\Action;

use MaarchCourrier\SignatureBook\Domain\Port\SignatureBookProofServiceInterface;
use MaarchCourrier\SignatureBook\Domain\SignatureBookServiceConfig;

class MaarchParapheurProofServiceMock implements SignatureBookProofServiceInterface
{
    private SignatureBookServiceConfig $config;

    public array $returnFromParapheur = [
        "proofContent" => [
            [
                "code"    => "OK",
                "type"    => "CREATION",
                "user"    => [
                    "id"        => 10,
                    "email"     => "patricia.petit@maarch.com",
                    "firstname" => "Patricia",
                    "lastname"  => "PETIT",
                    "ip"        => "192.168.1.3"
                ],
                "date"    => "2024-09-13T16:38:29+02:00",
                "message" => "Document ajouté : Courrier 3",
                "data"    => []
            ],
            [
                "code"    => "OK",
                "type"    => "VIEW",
                "user"    => [
                    "id"        => 10,
                    "email"     => "patricia.petit@maarch.com",
                    "firstname" => "Patricia",
                    "lastname"  => "PETIT",
                    "ip"        => "192.168.1.151"
                ],
                "date"    => "2024-09-13T16:38:32+02:00",
                "message" => "Document consulté : Courrier 3",
                "data"    => []
            ],
            [
                "code"     => "OK",
                "type"     => "ACTION",
                "user"     => [
                    "id"        => 10,
                    "email"     => "patricia.petit@maarch.com",
                    "firstname" => "Patricia",
                    "lastname"  => "PETIT",
                    "ip"        => "192.168.1.151"
                ],
                "date"     => "2024-09-13T16:38:32+02:00",
                "message"  => "Action effectuée : VAL",
                "data"     => [
                    "mode"          => "sign",
                    "actionId"      => "1",
                    "signatureMode" => "rgs_2stars"
                ],
                "document" => [
                    "filename"    => "0021_1626218436.pdf",
                    "fingerprint" => "1234548979461dzefveouzgfiee",
                    "mimeType"    => "application/pdf"
                ]
            ],
            [
                "code"    => "OK",
                "type"    => "VIEW",
                "user"    => [
                    "id"        => 2,
                    "email"     => "ccornillac@maarch.com",
                    "firstname" => "Clovis",
                    "lastname"  => "CORNILLAC",
                    "ip"        => "192.168.1.3"
                ],
                "date"    => "2024-09-19T14:09:10+02:00",
                "message" => "Faisceau de preuve du document consulté",
                "data"    => [
                    "objectType" => "main_documents"
                ]
            ],
            [
                "code"    => "OK",
                "type"    => "VIEW",
                "user"    => [
                    "id"        => 9,
                    "email"     => "barbara.bain@maarch.com",
                    "firstname" => "Barbara",
                    "lastname"  => "BAIN",
                    "ip"        => "192.168.1.151"
                ],
                "date"    => "2024-09-19T14:16:58+02:00",
                "message" => "Faisceau de preuve du document consulté",
                "data"    => [
                    "objectType" => "main_documents"
                ]
            ]
        ]
    ];

    public function setConfig(SignatureBookServiceConfig $config): SignatureBookProofServiceInterface
    {
        $this->config = $config;
        return $this;
    }

    public function retrieveProofFileFromApi(int $documentId, string $accessToken, string $mode): array
    {
        return $this->returnFromParapheur;
    }
}
