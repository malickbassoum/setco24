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
     * Calculates the total shipping fee for an array of grouped documents.
     *
     * The provided array should be structured such that documents are grouped by recipient contact IDs
     * and by main resource IDs. For each group, the method iterates over the documents,
     * retrieves the corresponding file information and the number of pages, and sums the pages for the mailing.
     * Once the total page count is obtained for the mailing, the fee is computed.
     *
     * @param MailevaTemplate $template The template containing fee configuration data
     * (first page price, next page price, postage price, and printing options such as duplex mode).
     *
     * @param array<int, array<int|string, array<MainResourceInterface|AttachmentInterface>>> $groupedMailings
     *  Array grouped by MainResource IDs (integer keys) and recipient contact IDs (integer or string keys),
     *  where each element is an array of documents implementing either MainResourceInterface or AttachmentInterface.
     *
     * @return float The total shipping fee computed across all mailings.
     * @throws Exception If an error occurs during file processing.
     */
    public function calculateTotalFee(
        MailevaTemplate $template,
        array $groupedMailings
    ): float {
        $totalFee = 0.0;

        foreach ($groupedMailings as $recipientContactIds) {
            /**
             * Keep the total count for any contacts that will get the document,
             * so we do not rebuild the path and re-read the file.
             */
            $mainResourceTotalPageCount = 0;

            foreach ($recipientContactIds as $documents) {
                $mailingPageCount = 0;

                foreach ($documents as $document) {
                    // If MainResource was previously loaded and acquired it's number of pages.
                    // Attachment can only have one associative contact
                    if ($mainResourceTotalPageCount > 0) {
                        $mailingPageCount += $mainResourceTotalPageCount;
                        continue;
                    }

                    $fileInfo = match (true) {
                        $document instanceof MainResourceInterface =>
                        $this->retrieveMainResourceFileFactory::create()
                            ->getResourceFile($document->getResId(), false),
                        $document instanceof AttachmentInterface => $this->attachmentFileRetrieverFactory::create()
                            ->getById($document->getResId(), false),
                        default => null
                    };

                    if ($fileInfo === null) {
                        continue;
                    }

                    $filePath = match (true) {
                        gettype($fileInfo) == 'object' => $fileInfo->getPathInfo()['dirname'] . '/' .
                            $fileInfo->getPathInfo()['basename'],
                        gettype($fileInfo) == 'array' => $fileInfo['path']
                    };

                    $pages = $this->fileSystemService->getNumberOfPagesFromPdfFile($filePath);
                    if ($document instanceof MainResourceInterface && empty($mainResourceTotalPageCount)) {
                        $mainResourceTotalPageCount = $pages;
                    }
                    $mailingPageCount += $pages;
                }

                if ($mailingPageCount > 0) {
                    $totalFee += $this->calculateResourceFee($template, $mailingPageCount);
                }
            }
        }

        return $totalFee;
    }

    /**
     * Calculates the shipping fee for a single mailing (pli) based on the total number of pages.
     *
     * The fee calculation for each mailing is defined as:
     *
     *   Fee = First page price + (next page price × (total pages in mailing – 1)) +
     *         (postage price × ceil(total pages in mailing / pagesPerSheet))
     *
     * The pagesPerSheet value depends on the printing mode:
     *   - For single‑sided (recto simple) mode, pagesPerSheet is 4.
     *   - For duplex (recto‑verso) mode, pagesPerSheet is 8.
     *
     * @param MailevaTemplate $template The template containing fee configuration values.
     * @param int $totalPliPageCount The total number of pages in the mailing.
     *
     * @return float The shipping fee calculated for the mailing.
     */
    private function calculateResourceFee(
        MailevaTemplate $template,
        int $totalPliPageCount
    ): float {
        $firstPagePrice = (float)($template->getFee()['firstPagePrice'] ?? 0.0);
        $nextPagePrice  = (float)($template->getFee()['nextPagePrice'] ?? 0.0);
        $postagePrice   = (float)($template->getFee()['postagePrice'] ?? 0.0);

        // Determine the threshold per sheet based on printing mode:
        //   Recto simple (single-sided): 4 pages per sheet
        //   Recto-verso (duplex): 8 pages per sheet
        $isDuplex = in_array('duplexPrinting', $template->getOptions()['shapingOptions'] ?? []);
        $pagesPerSheet = $isDuplex ? 8 : 4;

        $additionalPages = max(0, $totalPliPageCount - 1);
        $postageCost = $postagePrice * ceil($totalPliPageCount / $pagesPerSheet);

        return $firstPagePrice + ($nextPagePrice * $additionalPages) + $postageCost;
    }
}
