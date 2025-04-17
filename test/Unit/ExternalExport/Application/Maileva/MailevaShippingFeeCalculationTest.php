<?php

namespace MaarchCourrier\Tests\Unit\ExternalExport\Application\Maileva;

use DateTimeImmutable;
use Exception;
use MaarchCourrier\Attachment\Domain\Attachment;
use MaarchCourrier\ExternalExport\Application\Maileva\MailevaShippingFeeCalculation;
use MaarchCourrier\ExternalExport\Domain\Maileva\MailevaTemplate;
use MaarchCourrier\MainResource\Domain\MainResource;
use MaarchCourrier\Tests\Unit\Attachment\AttachmentFileRetrieverFactoryMock;
use MaarchCourrier\Tests\Unit\DocumentStorage\Mock\FileSystemServiceMock;
use MaarchCourrier\Tests\Unit\ExternalExport\Mock\Maileva\MailevaTemplateRepositoryMock;
use MaarchCourrier\Tests\Unit\MainResource\Factory\RetrieveMainResourceFileFactoryMock;
use PHPUnit\Framework\TestCase;

class MailevaShippingFeeCalculationTest  extends TestCase
{
    public RetrieveMainResourceFileFactoryMock $retrieveMainResourceFileFactoryMock;
    public AttachmentFileRetrieverFactoryMock $attachmentFileRetrieverFactoryMock;
    public FileSystemServiceMock $fileSystemServiceMock;
    public MailevaTemplate $mailevaTemplate;
    public MailevaShippingFeeCalculation $mailevaShippingFeeCalculation;

    protected function setUp(): void
    {
        $this->retrieveMainResourceFileFactoryMock = new RetrieveMainResourceFileFactoryMock();
        $this->attachmentFileRetrieverFactoryMock = new AttachmentFileRetrieverFactoryMock();
        $this->fileSystemServiceMock = new FileSystemServiceMock();
        $this->mailevaTemplate = $this->initMailevaTemplate();

        $this->mailevaShippingFeeCalculation = new MailevaShippingFeeCalculation(
            $this->retrieveMainResourceFileFactoryMock,
            $this->attachmentFileRetrieverFactoryMock,
            $this->fileSystemServiceMock
        );
    }

    private function initMailevaTemplate(): MailevaTemplate
    {
        return (new MailevaTemplateRepositoryMock())->getById(1);
    }

    /**
     * @throws Exception
     */
    public function testCalculateShippingFeeWithoutAnyDocumentsExpectFeeToBeZero(): void
    {
        $documents = [];
        $result = $this->mailevaShippingFeeCalculation->calculateTotalFee($this->mailevaTemplate, $documents);
        $this->assertEquals(0, $result);
    }

    /**
     * @throws Exception
     */
    public function testCalculateShippingFeeWithAnInvalidPdfFileExpectFeeToBeZero(): void
    {
        $this->fileSystemServiceMock->isValidPdfFile = false;
        $documents = [100 => [ 'contactIdOrSendingId' => [(new MainResource())->setResId(100)]]];
        $result = $this->mailevaShippingFeeCalculation->calculateTotalFee($this->mailevaTemplate, $documents);
        $this->assertEquals(0.0, $result);
    }

    public function templateFeeProvider(): array
    {
        return [
            'template does not have a first page price' => [
                'template' => $this->initMailevaTemplate()->setFee(['nextPagePrice' => 0.5, 'postagePrice' => 0.9])
            ],
            'template does not have a next page price' => [
                'template' => $this->initMailevaTemplate()->setFee(['firstPagePrice' => 0.4, 'postagePrice' => 0.9])
            ],
            'template does not have a postage price' => [
                'template' => $this->initMailevaTemplate()->setFee(['firstPagePrice' => 0.4, 'nextPagePrice' => 0.5])
            ]
        ];
    }

    /**
     * @dataProvider templateFeeProvider
     * @throws Exception
     */
    public function testCalculateShippingFeeWithoutTemplateFeeExpectIncorrectTotalFee(MailevaTemplate $template): void
    {
        $this->fileSystemServiceMock->numberOfPagesFromPdfFile = 5;
        $documents = [100 => [ 'contactIdOrSendingId' => [(new MainResource())->setResId(100)]]];
        $expectedFeeForOneDocumentWith5Pages = 3.3;

        $result = $this->mailevaShippingFeeCalculation->calculateTotalFee($template, $documents);

        $this->assertNotEquals($expectedFeeForOneDocumentWith5Pages, $result);
    }

    /**
     * @throws Exception
     */
    public function testCalculateShippingFeeExpectCorrectTotalFee(): void
    {
        $template = $this->initMailevaTemplate();
        $documents = [
            100 => [
                'contactIdOrSendingId1' => [(new MainResource())->setResId(100), (new Attachment())->setResId(101)],
                'contactIdOrSendingId2' => [(new MainResource())->setResId(100)],
                'contactIdOrSendingId3' => [(new MainResource())->setResId(100)],
                'contactIdOrSendingId4' => [(new MainResource())->setResId(100)]
            ]
        ];

        $expectedFeeForOneDocumentWith5Pages = 5.7;
        $result = $this->mailevaShippingFeeCalculation->calculateTotalFee($template, $documents);

        $this->assertEquals($expectedFeeForOneDocumentWith5Pages, $result);
    }
}
