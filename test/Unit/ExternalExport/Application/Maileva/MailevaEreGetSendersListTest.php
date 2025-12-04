<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Maileva Get Senders List Test class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\ExternalExport\Application\Maileva;

use MaarchCourrier\ExternalExport\Application\Maileva\MailevaConfiguration;
use MaarchCourrier\ExternalExport\Application\Maileva\MailevaEreGetSendersList;
use MaarchCourrier\ExternalExport\Domain\Maileva\Problem\MailevaApiCouldNotRetrieveSendersProblem;
use MaarchCourrier\ExternalExport\Domain\Maileva\Problem\MailevaConfigNotFoundProblem;
use MaarchCourrier\ExternalExport\Domain\Maileva\Problem\MailevaCouldNotGetAuthTokenProblem;
use MaarchCourrier\ExternalExport\Domain\Maileva\Problem\MailevaIsDisabledProblem;
use MaarchCourrier\ExternalExport\Domain\Maileva\Problem\MailevaTemplateNotFoundProblem;
use MaarchCourrier\Tests\Unit\Core\Mock\ConfigurationRepositoryMock;
use MaarchCourrier\Tests\Unit\ExternalExport\Fake\Maileva\MailevaApiServiceFake;
use MaarchCourrier\Tests\Unit\ExternalExport\Mock\Maileva\MailevaTemplateRepositoryMock;
use PHPUnit\Framework\TestCase;

class MailevaEreGetSendersListTest extends TestCase
{
    public ConfigurationRepositoryMock $configurationRepositoryMock;
    public MailevaTemplateRepositoryMock $mailevaTemplateRepositoryMock;
    public MailevaApiServiceFake $mailevaApiServiceFake;
    public MailevaEreGetSendersList $mailevaGetSendersList;

    public int $templateId;
    public array $accountMaileva;

    public function setUp(): void
    {
        $this->configurationRepositoryMock = new ConfigurationRepositoryMock();
        $this->mailevaTemplateRepositoryMock = new MailevaTemplateRepositoryMock();
        $this->mailevaApiServiceFake = new MailevaApiServiceFake();

        $this->mailevaGetSendersList = new MailevaEreGetSendersList(
            new MailevaConfiguration($this->configurationRepositoryMock),
            $this->mailevaApiServiceFake,
            $this->mailevaTemplateRepositoryMock
        );

        $this->templateId = 1;
        $this->accountMaileva = [
            'id'       => 'testId',
            'password' => 'testPassword'
        ];

        $this->configurationRepositoryMock->configurationValue = [
            'enabled' => true,
            'authUri' => 'http://uri.auth',
            'uri'     => 'https://api.maileva.com'
        ];
    }

    /**
     * @return void
     * @throws MailevaConfigNotFoundProblem
     * @throws MailevaCouldNotGetAuthTokenProblem
     * @throws MailevaIsDisabledProblem
     * @throws MailevaTemplateNotFoundProblem
     */
    public function testCannotRetrieveSendersWithoutMailevaConfiguration(): void
    {
        $this->configurationRepositoryMock->doesExist = false;

        $this->expectException(MailevaConfigNotFoundProblem::class);
        $this->mailevaGetSendersList->execute($this->templateId, []);
    }

    /**
     * @return void
     * @throws MailevaConfigNotFoundProblem
     * @throws MailevaCouldNotGetAuthTokenProblem
     * @throws MailevaIsDisabledProblem
     * @throws MailevaTemplateNotFoundProblem
     */
    public function testCannotRetrieveSendersWithoutAnEnabledConfiguration(): void
    {
        $this->configurationRepositoryMock->configurationValue['enabled'] = false;
        $this->expectException(MailevaIsDisabledProblem::class);
        $this->mailevaGetSendersList->execute($this->templateId, []);
    }

    /**
     * @return void
     * @throws MailevaConfigNotFoundProblem
     * @throws MailevaCouldNotGetAuthTokenProblem
     * @throws MailevaIsDisabledProblem
     * @throws MailevaTemplateNotFoundProblem
     */
    public function testCannotRetrieveSendersWithNonExistentTemplateId(): void
    {
        $this->mailevaTemplateRepositoryMock->doesTemplateExist = false;

        $this->expectException(MailevaTemplateNotFoundProblem::class);
        $this->mailevaGetSendersList->execute($this->templateId, []);
    }

    /**
     * @return void
     * @throws MailevaConfigNotFoundProblem
     * @throws MailevaCouldNotGetAuthTokenProblem
     * @throws MailevaIsDisabledProblem
     * @throws MailevaTemplateNotFoundProblem
     */
    public function testCannotRetrieveSendersWithoutTemplateIdAndMissingAuthenticationInformation(): void
    {
        $this->expectException(MailevaCouldNotGetAuthTokenProblem::class);
        $this->mailevaGetSendersList->execute(null, ['id' => 'testId']);
    }

    /**
     * @return void
     * @throws MailevaConfigNotFoundProblem
     * @throws MailevaCouldNotGetAuthTokenProblem
     * @throws MailevaIsDisabledProblem
     * @throws MailevaTemplateNotFoundProblem
     */
    public function testCannotRetrieveSendersWithBadAuthenticationCredentials(): void
    {
        $this->mailevaApiServiceFake->couldFetchAuthToken = false;
        $this->expectException(MailevaCouldNotGetAuthTokenProblem::class);
        $this->mailevaGetSendersList->execute(null, $this->accountMaileva);
    }

    /**
     * @return void
     * @throws MailevaConfigNotFoundProblem
     * @throws MailevaCouldNotGetAuthTokenProblem
     * @throws MailevaIsDisabledProblem
     * @throws MailevaTemplateNotFoundProblem
     */
    public function testCannotRetrieveSendersOnExternalServerError(): void
    {
        $this->mailevaApiServiceFake->couldRetrieveSenders = false;
        $this->expectException(MailevaApiCouldNotRetrieveSendersProblem::class);
        $this->mailevaGetSendersList->execute($this->templateId, []);
    }

    /**
     * @return void
     * @throws MailevaConfigNotFoundProblem
     * @throws MailevaCouldNotGetAuthTokenProblem
     * @throws MailevaIsDisabledProblem
     * @throws MailevaTemplateNotFoundProblem
     */
    public function testCanRetrieveSendersIfTemplateIdIsSet(): void
    {
        $senders = $this->mailevaGetSendersList->execute($this->templateId, []);
        $this->assertIsArray($senders);
        $this->assertNotEmpty($senders);
        $this->assertEquals(2, count($senders));

        $this->assertArrayHasKey('id', $senders[0]);
        $this->assertIsString($senders[0]['id']);

        $this->assertArrayHasKey('firstname', $senders[0]);
        $this->assertIsString($senders[0]['firstname']);

        $this->assertArrayHasKey('lastname', $senders[0]);
        $this->assertIsString($senders[0]['lastname']);

        $this->assertArrayHasKey('email', $senders[0]);
        $this->assertIsString($senders[0]['email']);

        $this->assertArrayHasKey('company', $senders[0]);
        $this->assertIsString($senders[0]['company']);
    }

    /**
     * @return void
     * @throws MailevaConfigNotFoundProblem
     * @throws MailevaCouldNotGetAuthTokenProblem
     * @throws MailevaIsDisabledProblem
     * @throws MailevaTemplateNotFoundProblem
     */
    public function testCanRetrieveSendersIfAccountIdAndAccountPasswordAreValid(): void
    {
        $senders = $this->mailevaGetSendersList->execute(null, $this->accountMaileva);

        $this->assertIsArray($senders);
        $this->assertNotEmpty($senders);
        $this->assertEquals(2, count($senders));

        $this->assertArrayHasKey('id', $senders[0]);
        $this->assertIsString($senders[0]['id']);

        $this->assertArrayHasKey('firstname', $senders[0]);
        $this->assertIsString($senders[0]['firstname']);

        $this->assertArrayHasKey('lastname', $senders[0]);
        $this->assertIsString($senders[0]['lastname']);

        $this->assertArrayHasKey('email', $senders[0]);
        $this->assertIsString($senders[0]['email']);

        $this->assertArrayHasKey('company', $senders[0]);
        $this->assertIsString($senders[0]['company']);
    }
}
