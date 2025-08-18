<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Get Maileva Shipping Info Test class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\ExternalExport\Application\Maileva;

use MaarchCourrier\Authorization\Domain\Problem\MainResourceOutOfPerimeterProblem;
use MaarchCourrier\Core\Domain\Problem\ParameterMustBeInteger;
use MaarchCourrier\ExternalExport\Application\Maileva\GetMailevaShippingInfo;
use MaarchCourrier\ExternalExport\Domain\Maileva\Problem\MailevaMustHaveRecipientIdForEreShippingProblem;
use MaarchCourrier\Tests\Unit\ExternalExport\Mock\Maileva\ShippingRepositoryMock;
use MaarchCourrier\Tests\Unit\User\Mock\UserRepositoryMock;
use PHPUnit\Framework\TestCase;

class GetMailevaShippingInfoTest extends TestCase
{
    public ShippingRepositoryMock $shippingRepositoryMock;
    public UserRepositoryMock $userRepositoryMock;
    public GetMailevaShippingInfo $getMailevaShippingInfo;

    public function setUp(): void
    {
        $this->shippingRepositoryMock = new ShippingRepositoryMock();
        $this->userRepositoryMock = new UserRepositoryMock();
        $this->getMailevaShippingInfo = new GetMailevaShippingInfo(
            $this->shippingRepositoryMock,
            $this->userRepositoryMock
        );
    }

    /**
     * @throws ParameterMustBeInteger
     * @throws MainResourceOutOfPerimeterProblem
     */
    public function testCanGetMailevaShippingInfoIfNoShippingFound()
    {
        $this->shippingRepositoryMock->shippingDoesExist = false;
        $result = $this->getMailevaShippingInfo->execute(1, 1);

        $this->assertIsArray($result);
        $this->assertCount(0, $result);
    }

    /**
     * @throws ParameterMustBeInteger
     * @throws MainResourceOutOfPerimeterProblem
     */
    public function testCannotGetMailevaShippingInfoIfRecipientIdIsEmptyAndSendModeIsEre()
    {
        $this->shippingRepositoryMock->isEreShipping = true;

        $this->expectExceptionObject(new MailevaMustHaveRecipientIdForEreShippingProblem(1));
        $this->getMailevaShippingInfo->execute(1, 1);
    }

    /**
     * @throws MainResourceOutOfPerimeterProblem
     * @throws ParameterMustBeInteger
     */
    public function testCanGetMailevaShippingInfoWithShippingFoundAndSendModeIsEre()
    {
        $this->shippingRepositoryMock->isEreShipping = true;
        $this->shippingRepositoryMock->recipients = [
            [
                'contactInfo' => [
                    'id'               => 10,
                    'email'            => 'test@toto.fr',
                    'company'          => 'CompanyTest',
                    'civility'         => 1,
                    'lastname'         => 'LASTNAME',
                    'firstname'        => 'Firstname',
                    "address_town"     => "MAARCH-LES-BAINS",
                    "address_number"   => "25",
                    "address_street"   => "route de Pampelone",
                    "address_country"  => "FRANCE",
                    "address_postcode" => "99000"
                ],
                "recipientId" => "maileva-recipient-id"
            ]
        ];

        $result = $this->getMailevaShippingInfo->execute(1, 1);

        $this->assertIsArray($result);
        $this->assertCount(1, $result);
    }

    /**
     * @throws MainResourceOutOfPerimeterProblem
     * @throws ParameterMustBeInteger
     */
    public function testCanGetMailevaShippingInfoWithShippingFoundAndSendModeIsNotEre()
    {
        $result = $this->getMailevaShippingInfo->execute(1, 1);

        $this->assertIsArray($result);
        $this->assertCount(1, $result);
    }
}
