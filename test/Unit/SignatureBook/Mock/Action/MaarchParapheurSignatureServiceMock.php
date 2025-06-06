<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief MaarchParapheurSignatureServiceMock class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\SignatureBook\Mock\Action;

use MaarchCourrier\SignatureBook\Domain\Port\SignatureServiceInterface;
use MaarchCourrier\SignatureBook\Domain\SignatureBookServiceConfig;

class MaarchParapheurSignatureServiceMock implements SignatureServiceInterface
{
    private SignatureBookServiceConfig $config;
    public array|bool $applySignature = true;
    public array|bool $refuseSignature = false;
    public bool $revertVisaStep = false;
    public ?array $version = null;
    public array $returnFromParapheur = [
        'encodedDocument' => 'Contenu du fichier',
        'mimetype'        => "application/pdf",
        'filename'        => "PDF_signature.pdf"
    ];
    public array $returnFromHashStep = [
        'dataToSign'             => 'contentDataToSign',
        'signatureContentLength' => 30000,
        'signatureFieldName'     => "Signature_859821014",
        'tmpUniqueId'            => 'snk12f1a052gr88p'
    ];

    public function setConfig(SignatureBookServiceConfig $config): SignatureServiceInterface
    {
        $this->config = $config;
        return $this;
    }

    public function hashCertificateStep(
        int $documentId,
        string $certificate,
        ?array $signatures,
        string $accessToken,
        ?string $cookieSession,
        ?array $mergeData
    ): array {
        return $this->returnFromHashStep;
    }

    /**
     * @param int $documentId
     * @param string|null $hashSignature
     * @param array|null $signatures
     * @param string|null $certificate
     * @param string|null $signatureContentLength
     * @param string|null $signatureFieldName
     * @param string|null $tmpUniqueId
     * @param string $accessToken
     * @param string|null $cookieSession
     * @param array $resourceToSign
     * @param array|null $mergeData
     * @return array|bool
     */
    public function applySignature(
        int $documentId,
        ?string $hashSignature,
        ?array $signatures,
        ?string $certificate,
        ?string $signatureContentLength,
        ?string $signatureFieldName,
        ?string $tmpUniqueId,
        string $accessToken,
        ?string $cookieSession,
        array $resourceToSign,
        ?array $mergeData
    ): array|bool {
        return $this->applySignature;
    }

    /**
     * @param string $accessToken
     * @param string $urlRetrieveDoc
     * @return array[]
     */
    public function retrieveDocumentSign(string $accessToken, string $urlRetrieveDoc): array
    {
        return ['response' => $this->returnFromParapheur];
    }

    public function refuseSignature(string $accessToken, int $documentId, ?string $note = null): array|bool
    {
        $this->refuseSignature = true;
        return $this->refuseSignature;
    }

    public function revertLastStep(string $accessToken, int $documentId): array|bool
    {
        $this->revertVisaStep = true;
        return $this->revertVisaStep;
    }

    public function getVersion(): ?array
    {
        return $this->version;
    }
}
