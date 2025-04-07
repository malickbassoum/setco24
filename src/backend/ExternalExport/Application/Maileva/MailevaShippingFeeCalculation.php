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

use MaarchCourrier\Core\Domain\Attachment\Port\AttachmentFileRetrieverFactoryInterface;
use MaarchCourrier\Core\Domain\Attachment\Port\AttachmentInterface;
use MaarchCourrier\Core\Domain\MainResource\Port\MainResourceInterface;
use MaarchCourrier\Core\Domain\MainResource\Port\RetrieveMainResourceFileFactoryInterface;
use MaarchCourrier\DocumentStorage\Domain\Port\FileSystemServiceInterface;
use MaarchCourrier\ExternalExport\Domain\Maileva\MailevaTemplate;

class MailevaShippingFeeCalculation
{
    public function __construct(
        public readonly RetrieveMainResourceFileFactoryInterface $retrieveMainResourceFileFactory,
        public readonly AttachmentFileRetrieverFactoryInterface $attachmentFileRetrieverFactory,
        public readonly FileSystemServiceInterface $fileSystemService
    ) {
    }

    /**
     * Calculates the total fee for an array of resources.
     *
     * @param MailevaTemplate $template
     * @param (MainResourceInterface|AttachmentInterface)[] $resources
     *      Array of resources (can be a mix of MainResourceInterface and AttachmentInterface)
     *
     * @return float
     */
    public function calculateTotalFee(MailevaTemplate $template, array $resources): float
    {
        $totalFee = 0.0;

        foreach ($resources as $resource) {
            $fileInfo = match (true) {
                $resource instanceof MainResourceInterface => $this->retrieveMainResourceFileFactory::create()
                    ->getResourceFile($resource->getResId(), false),
                $resource instanceof AttachmentInterface => $this->attachmentFileRetrieverFactory::create()
                    ->getById($resource->getResId(), false)
            };

            $filePath = match (true) {
                gettype($fileInfo) == 'object' => $fileInfo->getPathInfo()['dirname'] . '/' .
                    $fileInfo->getPathInfo()['basename'],
                gettype($fileInfo) == 'array' => $fileInfo['path']
            };

            $filePageCount  = $this->fileSystemService->getNumberOfPagesFromPdfFile($filePath);

            $resourceFee = $this->calculateResourceFee(
                (float)$template->getFee()['firstPagePrice'],
                (float)$template->getFee()['nextPagePrice'],
                (float)$template->getFee()['postagePrice'],
                $filePageCount
            );

            $totalFee += $resourceFee;
        }

        return $totalFee;
    }

    /**
     * Calculates the fee for a single resource.
     *
     * Total cost calculation:
     * Cost = First page price
     *      + (price * number of additional pages)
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
        $additionalPages = max(0, $filePageCount - 1);
        return $firstPagePrice + ($nextPagePrice * $additionalPages) + ((int)($filePageCount / 4) * $postagePrice);
    }
}
