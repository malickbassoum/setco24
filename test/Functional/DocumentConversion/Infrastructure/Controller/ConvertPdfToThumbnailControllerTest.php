<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Convert Pdf To Thumbnail Controller Test
 * @author dev@maarch.org
 */

namespace Functional\DocumentConversion\Infrastructure\Controller;

use MaarchCourrier\DocumentConversion\Infrastructure\Controller\ConvertPdfToThumbnailController;
use MaarchCourrier\Tests\CourrierTestCase;
use SrcCore\http\Response;

class ConvertPdfToThumbnailControllerTest extends CourrierTestCase
{

    public function testConvertPdfToThumbnailWhenNoErrorsOccurred(): void
    {
        $fileContent = file_get_contents('install/samples/resources/2021/03/0001/0001_960655724.pdf');
        $encodedFile = base64_encode($fileContent);

        $args = [
            'base64FileContent' => $encodedFile
        ];
        $fullRequest = $this->createRequestWithBody('POST', $args);

        $convertPdfToThumbnailController = new ConvertPdfToThumbnailController();
        $response = $convertPdfToThumbnailController->getFileContentByPage(
            $fullRequest,
            new Response(),
            ['page' => 1]
        );

        $responseBody = json_decode((string)$response->getBody());

        $this->assertNotEmpty($responseBody);
        $this->assertNotEmpty($responseBody->pageCount);
        $this->assertSame(1, $responseBody->pageCount);
        $this->assertNotEmpty($responseBody->format);
        $this->assertNotEmpty('PNG', $responseBody->format);
        $this->assertNotEmpty($responseBody->fileContent);
    }
}
