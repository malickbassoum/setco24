<?php

namespace MaarchCourrier\SignatureBook\Application\ProofFile;

use MaarchCourrier\Core\Domain\Attachment\Port\AttachmentInterface;
use MaarchCourrier\Core\Domain\DiffusionList\Port\ListInstanceInterface;
use MaarchCourrier\Core\Domain\MainResource\Port\MainResourceInterface;
use MaarchCourrier\SignatureBook\Domain\Port\ListInstanceRepositoryInterface;

class ConstructProofFile
{
    public function __construct(
        ListInstanceRepositoryInterface $listInstanceRepository
    ) {
    }

    public function execute(
        MainResourceInterface $mainResource,
        ?AttachmentInterface $attachment,
        array $infosProofFileApi
    ): array {

        return [];
    }

    private function constructHistory(ListInstanceInterface $listInstance, array $infosProofFileApi): array
    {
        return [];
    }

    private function makeXmlFromArray(): string
    {
        return "";
    }

    private function makePdfFromArray(): string
    {
        $filename = '';
        return $filename;
    }
}