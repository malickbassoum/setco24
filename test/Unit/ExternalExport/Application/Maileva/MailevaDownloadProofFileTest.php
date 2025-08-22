<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Maileva Download Proof File Test class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\ExternalExport\Application\Maileva;

use MaarchCourrier\Core\Domain\Problem\ParameterStringCanNotBeEmptyProblem;
use MaarchCourrier\ExternalExport\Application\Maileva\MailevaConfiguration;
use MaarchCourrier\ExternalExport\Application\Maileva\MailevaDownloadProofFile;
use MaarchCourrier\ExternalExport\Domain\Maileva\Problem\MailevaApiCouldNotDownloadDepositProofProblem;
use MaarchCourrier\ExternalExport\Domain\Maileva\Problem\MailevaApiCouldNotDownloadProofOfReceiptProblem;
use MaarchCourrier\ExternalExport\Domain\Maileva\Problem\MailevaConfigNotFoundProblem;
use MaarchCourrier\ExternalExport\Domain\Maileva\Problem\MailevaCouldNotGetAuthTokenProblem;
use MaarchCourrier\ExternalExport\Domain\Maileva\Problem\MailevaIsDisabledProblem;
use MaarchCourrier\ExternalExport\Domain\Maileva\Problem\MailevaShippingNotFoundProblem;
use MaarchCourrier\Tests\Unit\Core\Mock\ConfigurationRepositoryMock;
use MaarchCourrier\Tests\Unit\ExternalExport\Fake\Maileva\MailevaApiServiceFake;
use MaarchCourrier\Tests\Unit\ExternalExport\Mock\Maileva\ShippingRepositoryMock;
use PHPUnit\Framework\TestCase;

class MailevaDownloadProofFileTest extends TestCase
{
    public ConfigurationRepositoryMock $configurationRepositoryMock;
    public ShippingRepositoryMock $shippingRepositoryMock;
    public MailevaApiServiceFake $mailevaApiServiceFake;
    public MailevaDownloadProofFile $mailevaDownloadProofFile;

    public function setUp(): void
    {
        $this->configurationRepositoryMock = new ConfigurationRepositoryMock();
        $this->shippingRepositoryMock = new ShippingRepositoryMock();
        $this->mailevaApiServiceFake = new MailevaApiServiceFake();

        $this->mailevaDownloadProofFile = new MailevaDownloadProofFile(
            new MailevaConfiguration($this->configurationRepositoryMock),
            $this->mailevaApiServiceFake,
            $this->shippingRepositoryMock
        );

        $this->configurationRepositoryMock->configurationValue = [
            'enabled' => true,
            'authUri' => 'http://uri.auth',
            'uri'     => 'https://api.maileva.com'
        ];
    }

    /**
     * @return void
     * @throws MailevaConfigNotFoundProblem
     * @throws ParameterStringCanNotBeEmptyProblem
     * @throws MailevaIsDisabledProblem
     * @throws MailevaShippingNotFoundProblem
     */
    public function testCannotRetrieveMailevaDepositProofWithoutTheConfiguration(): void
    {
        $this->configurationRepositoryMock->doesExist = false;
        $this->expectExceptionObject(new MailevaConfigNotFoundProblem());
        $this->mailevaDownloadProofFile->downloadDepositProof('sending-id', 'recipient-id');
    }

    /**
     * @return void
     * @throws MailevaConfigNotFoundProblem
     * @throws MailevaIsDisabledProblem
     * @throws MailevaShippingNotFoundProblem
     * @throws ParameterStringCanNotBeEmptyProblem
     */
    public function testCannotRetrieveMailevaProofOfReceiptWithoutTheConfiguration(): void
    {
        $this->configurationRepositoryMock->doesExist = false;
        $this->expectExceptionObject(new MailevaConfigNotFoundProblem());
        $this->mailevaDownloadProofFile->downloadProofOfReceipt('sending-id', 'recipient-id');
    }

    /**
     * @return void
     * @throws MailevaConfigNotFoundProblem
     * @throws MailevaIsDisabledProblem
     * @throws MailevaShippingNotFoundProblem
     * @throws ParameterStringCanNotBeEmptyProblem
     */
    public function testCannotRetrieveMailevaDepositProofWithoutEnabledConfiguration(): void
    {
        $this->configurationRepositoryMock->configurationValue['enabled'] = false;
        $this->expectExceptionObject(new MailevaIsDisabledProblem());
        $this->mailevaDownloadProofFile->downloadDepositProof('sending-id', 'recipient-id');
    }

    /**
     * @return void
     * @throws MailevaConfigNotFoundProblem
     * @throws MailevaIsDisabledProblem
     * @throws MailevaShippingNotFoundProblem
     * @throws ParameterStringCanNotBeEmptyProblem
     */
    public function testCannotRetrieveMailevaProofOfReceiptWithoutEnabledConfiguration(): void
    {
        $this->configurationRepositoryMock->configurationValue['enabled'] = false;
        $this->expectExceptionObject(new MailevaIsDisabledProblem());
        $this->mailevaDownloadProofFile->downloadProofOfReceipt('sending-id', 'recipient-id');
    }


    /**
     * @return void
     * @throws MailevaConfigNotFoundProblem
     * @throws MailevaIsDisabledProblem
     * @throws MailevaShippingNotFoundProblem
     * @throws ParameterStringCanNotBeEmptyProblem
     */
    public function testCannotRetrieveMailevaDepositProofWithoutMailevaAuthToken(): void
    {
        $this->mailevaApiServiceFake->couldFetchAuthToken = false;
        $this->expectExceptionObject(new MailevaCouldNotGetAuthTokenProblem('Api error test', 400));
        $this->mailevaDownloadProofFile->downloadDepositProof('sending-id', 'recipient-id');
    }

    /**
     * @return void
     * @throws MailevaConfigNotFoundProblem
     * @throws MailevaIsDisabledProblem
     * @throws MailevaShippingNotFoundProblem
     * @throws ParameterStringCanNotBeEmptyProblem
     */
    public function testCannotRetrieveMailevaProofOfReceiptWithoutMailevaAuthToken(): void
    {
        $this->mailevaApiServiceFake->couldFetchAuthToken = false;
        $this->expectExceptionObject(new MailevaCouldNotGetAuthTokenProblem('Api error test', 400));
        $this->mailevaDownloadProofFile->downloadProofOfReceipt('sending-id', 'recipient-id');
    }


    /**
     * @return void
     * @throws MailevaConfigNotFoundProblem
     * @throws MailevaIsDisabledProblem
     * @throws MailevaShippingNotFoundProblem
     * @throws ParameterStringCanNotBeEmptyProblem
     */
    public function testCannotRetrieveMailevaDepositProofIfSendingIdIsNotSet(): void
    {
        $this->expectExceptionObject(new ParameterStringCanNotBeEmptyProblem('sendingId'));
        $this->mailevaDownloadProofFile->downloadProofOfReceipt('', 'recipient-id');
    }

    /**
     * @return void
     * @throws MailevaConfigNotFoundProblem
     * @throws MailevaIsDisabledProblem
     * @throws MailevaShippingNotFoundProblem
     * @throws ParameterStringCanNotBeEmptyProblem
     */
    public function testCannotRetrieveMailevaProofOfReceiptIfSendingIdIsNotSet(): void
    {
        $this->expectExceptionObject(new ParameterStringCanNotBeEmptyProblem('sendingId'));
        $this->mailevaDownloadProofFile->downloadProofOfReceipt('', 'recipient-id');
    }

    /**
     * @return void
     * @throws MailevaConfigNotFoundProblem
     * @throws MailevaIsDisabledProblem
     * @throws MailevaShippingNotFoundProblem
     * @throws ParameterStringCanNotBeEmptyProblem
     */
    public function testCannotRetrieveMailevaDepositProofIfRecipientIdIsNotSet(): void
    {
        $this->expectExceptionObject(new ParameterStringCanNotBeEmptyProblem('recipientId'));
        $this->mailevaDownloadProofFile->downloadProofOfReceipt('sending-id', '');
    }

    /**
     * @return void
     * @throws MailevaConfigNotFoundProblem
     * @throws MailevaIsDisabledProblem
     * @throws MailevaShippingNotFoundProblem
     * @throws ParameterStringCanNotBeEmptyProblem
     */
    public function testCannotRetrieveMailevaProofOfReceiptIfRecipientIdIsNotSet(): void
    {
        $this->expectExceptionObject(new ParameterStringCanNotBeEmptyProblem('recipientId'));
        $this->mailevaDownloadProofFile->downloadProofOfReceipt('sending-id', '');
    }

    /**
     * @return void
     * @throws MailevaConfigNotFoundProblem
     * @throws MailevaIsDisabledProblem
     * @throws MailevaShippingNotFoundProblem
     * @throws ParameterStringCanNotBeEmptyProblem
     */
    public function testCannotRetrieveMailevaDepositProofIfShippingIdNotFound(): void
    {
        $this->shippingRepositoryMock->shippingDoesExist = false;
        $this->expectExceptionObject(new MailevaShippingNotFoundProblem());
        $this->mailevaDownloadProofFile->downloadProofOfReceipt('sending-id', 'recipient-id');
    }

    /**
     * @return void
     * @throws MailevaConfigNotFoundProblem
     * @throws MailevaIsDisabledProblem
     * @throws MailevaShippingNotFoundProblem
     * @throws ParameterStringCanNotBeEmptyProblem
     */
    public function testCannotRetrieveMailevaProofOfReceiptIfShippingIdNotFound(): void
    {
        $this->shippingRepositoryMock->shippingDoesExist = false;
        $this->expectExceptionObject(new MailevaShippingNotFoundProblem());
        $this->mailevaDownloadProofFile->downloadProofOfReceipt('sending-id', 'recipient-id');
    }

    /**
     * @return void
     * @throws MailevaConfigNotFoundProblem
     * @throws MailevaIsDisabledProblem
     * @throws MailevaShippingNotFoundProblem
     * @throws ParameterStringCanNotBeEmptyProblem
     */
    public function testReturnPotentialErrorsWhenDepositProofCannotBeRetrieved(): void
    {
        $this->mailevaApiServiceFake->couldDownloadDepositProof = false;
        $this->expectExceptionObject(
            new MailevaApiCouldNotDownloadDepositProofProblem(
                'Impossible de télécharger la preuve de dépôt',
                500
            )
        );
        $this->mailevaDownloadProofFile->downloadDepositProof('sending-id', 'recipient-id');
    }

    /**
     * @return void
     * @throws MailevaConfigNotFoundProblem
     * @throws MailevaIsDisabledProblem
     * @throws MailevaShippingNotFoundProblem
     * @throws ParameterStringCanNotBeEmptyProblem
     */
    public function testReturnPotentialErrorsWhenProofOfReceiptCannotBeRetrieved(): void
    {
        $this->mailevaApiServiceFake->couldDownloadProofOfReceipt = false;
        $this->expectExceptionObject(
            new MailevaApiCouldNotDownloadProofOfReceiptProblem(
                'Impossible de télécharger la preuve de réception',
                500
            )
        );
        $this->mailevaDownloadProofFile->downloadProofOfReceipt('sending-id', 'recipient-id');
    }

    /**
     * @return void
     * @throws MailevaConfigNotFoundProblem
     * @throws MailevaIsDisabledProblem
     * @throws MailevaShippingNotFoundProblem
     * @throws ParameterStringCanNotBeEmptyProblem
     */
    public function testCanDownloadDepositProof(): void
    {
        $response = $this->mailevaDownloadProofFile->downloadDepositProof('sending-id', 'recipient-id');
        $this->assertIsString($response);
        $this->assertSame(base64_encode('Contenu de la preuve de dépôt'), $response);
    }

    /**
     * @return void
     * @throws MailevaConfigNotFoundProblem
     * @throws MailevaIsDisabledProblem
     * @throws MailevaShippingNotFoundProblem
     * @throws ParameterStringCanNotBeEmptyProblem
     */
    public function testCanDownloadProofOfReceipt(): void
    {
        $response = $this->mailevaDownloadProofFile->downloadProofOfReceipt('sending-id', 'recipient-id');
        $this->assertIsString($response);
        $this->assertSame(base64_encode('Contenu de la preuve de réception'), $response);
    }
}
