<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Maileva Shipping Fee Calculation class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\ExternalExport\Application\Maileva;

use Exception;
use MaarchCourrier\Core\Domain\Attachment\Port\AttachmentFileRetrieverFactoryInterface;
use MaarchCourrier\Core\Domain\Attachment\Port\AttachmentInterface;
use MaarchCourrier\Core\Domain\MainResource\Port\MainResourceInterface;
use MaarchCourrier\Core\Domain\MainResource\Port\RetrieveMainResourceFileFactoryInterface;
use MaarchCourrier\DocumentStorage\Domain\Port\FileSystemServiceInterface;
use MaarchCourrier\ExternalExport\Domain\Maileva\MailevaTemplate;

class MailevaShippingFeeCalculation
{
    public function __construct(
        private readonly RetrieveMainResourceFileFactoryInterface $retrieveMainResourceFileFactory,
        private readonly AttachmentFileRetrieverFactoryInterface $attachmentFileRetrieverFactory,
        private readonly FileSystemServiceInterface $fileSystemService
    ) {
    }

    /**
     * Calculates the total fee for an array of resources.
     *
     * @param MailevaTemplate $template
     * @param array<array{resource: MainResourceInterface|AttachmentInterface, nbOfInstances: int}> $documents
     *      Array of resources (each resource is an associative array with keys "resource" and "nbOfInstances").
     *      Each resource instance only need it's resId here
     *
     * @return float
     * @throws Exception
     */
    public function calculateTotalFee(MailevaTemplate $template, array $documents): float
    {
        $totalFee = 0.0;

        foreach ($documents as $document) {
            $fileInfo = match (true) {
                $document['resource'] instanceof MainResourceInterface =>
                $this->retrieveMainResourceFileFactory::create()
                    ->getResourceFile($document['resource']->getResId(), false),
                $document['resource'] instanceof AttachmentInterface => $this->attachmentFileRetrieverFactory::create()
                    ->getById($document['resource']->getResId(), false)
            };

            $filePath = match (true) {
                gettype($fileInfo) == 'object' => $fileInfo->getPathInfo()['dirname'] . '/' .
                    $fileInfo->getPathInfo()['basename'],
                gettype($fileInfo) == 'array' => $fileInfo['path']
            };

            $filePageCount  = $this->fileSystemService->getNumberOfPagesFromPdfFile($filePath);

            $resourceFee = $this->calculateResourceFee(
                firstPagePrice: (float)($template->getFee()['firstPagePrice'] ?? 0.0),
                nextPagePrice: (float)($template->getFee()['nextPagePrice'] ?? 0.0),
                postagePrice: (float)($template->getFee()['postagePrice'] ?? 0.0),
                filePageCount: $filePageCount
            );

            $totalFee += $resourceFee * $document['nbOfInstances'];
        }

        return $totalFee;
    }

    /**
     * Calculates the fee for a single resource.
     *
     * Total cost calculation:
     * Cost = First page price
     *      + (next page price * number of additional pages)
     *      + (integer part of (number of pages / 4) * postage cost)
     *
     * @param float $firstPagePrice
     * @param float $nextPagePrice
     * @param float $postagePrice
     * @param int   $filePageCount
     *
     * @return float
     */
    private function calculateResourceFee(
        float $firstPagePrice,
        float $nextPagePrice,
        float $postagePrice,
        int $filePageCount
    ): float {
        $firstPagePrice = $filePageCount > 0 ? $firstPagePrice : 0;
        $additionalPages = max(0, $filePageCount - 1);
        return $firstPagePrice + ($nextPagePrice * $additionalPages) + ((int)($filePageCount / 4) * $postagePrice);
    }
}
