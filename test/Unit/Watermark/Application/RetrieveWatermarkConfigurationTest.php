<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief   Retrieve Watermark Configuration Test
 * @author  dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\Watermark\Application;

use MaarchCourrier\Authorization\Domain\Problem\ServiceForbiddenProblem;
use MaarchCourrier\Tests\Unit\Authorization\Mock\PrivilegeCheckerMock;
use MaarchCourrier\Tests\Unit\Core\Mock\ConfigurationRepositoryMock;
use MaarchCourrier\Tests\Unit\Core\Mock\EnvironmentMock;
use MaarchCourrier\Tests\Unit\SignatureBook\Infrastructure\Factory\Watermark\RetrieveSignatureBookWatermarkConfigFactoryMock;
use MaarchCourrier\Tests\Unit\User\Mock\CurrentUserInformationsMock;
use MaarchCourrier\Watermark\Application\RetrieveWatermarkConfiguration;
use PHPUnit\Framework\TestCase;

class RetrieveWatermarkConfigurationTest extends TestCase
{
    private RetrieveWatermarkConfiguration $retrieveWatermarkConfiguration;
    private EnvironmentMock $environment;
    private PrivilegeCheckerMock $privilegeChecker;

    protected function setUp(): void
    {
        $retrieveSBWatermarkConfigFactory = new RetrieveSignatureBookWatermarkConfigFactoryMock();

        $currentUserInformations = new CurrentUserInformationsMock();
        $this->environment = new EnvironmentMock();
        $configurationRepository = new ConfigurationRepositoryMock();
        $this->privilegeChecker = new PrivilegeCheckerMock();
        $this->retrieveWatermarkConfiguration = new RetrieveWatermarkConfiguration(
            $this->privilegeChecker,
            $currentUserInformations,
            $configurationRepository,
            $this->environment,
            $retrieveSBWatermarkConfigFactory
        );

        $this->privilegeChecker->hasPrivilege = true;

        $configurationRepository->configurationValue = [
            'enabled' => true,
            'font'    => 'helvetica',
            'posX'    => 20,
            'posY'    => 35,
            'size'    => 10,
            'text'    => 'Copie conforme de [alt_identifier] le [date_now] [hour_now]',
            'angle'   => 0,
            'color'   => [51, 7, 122],
            'opacity' => 0.5
        ];
    }

    /**
     * @return void
     * @throws ServiceForbiddenProblem
     */
    public function testCannotRetrieveWatermarkConfigurationIfPrivilegeIsMissing()
    {
        $this->privilegeChecker->hasPrivilege = false;

        $this->expectException(ServiceForbiddenProblem::class);
        $this->retrieveWatermarkConfiguration->get();
    }

    /**
     * @return void
     * @throws ServiceForbiddenProblem
     */
    public function testCanRetrieveWatermarkConfigurationIfPrivilegeIsPresent()
    {
        $result = $this->retrieveWatermarkConfiguration->get();
        $this->assertNotEmpty($result['configuration']);
        $this->assertIsArray($result['configuration']);
        $this->assertNotEmpty($result['configuration']['documents']);
        $this->assertNotEmpty($result['configuration']['attachments']);
    }

    /**
     * @return void
     * @throws ServiceForbiddenProblem
     */
    public function testElectronicSignatureWatermarkIsMissingIfSignatureBookIsDisabled()
    {
        $this->environment->isNewInternalParapheurEnabled = false;

        $result = $this->retrieveWatermarkConfiguration->get();
        $this->assertNotEmpty($result['configuration']);
        $this->assertIsArray($result['configuration']);
        $this->assertArrayNotHasKey('electronicSignature', $result['configuration']);
    }

    /**
     * @return void
     * @throws ServiceForbiddenProblem
     */
    public function testElectronicSignatureWatermarkIsMissingIfSignatureBookIsEnabled()
    {
        $this->environment->isNewInternalParapheurEnabled = true;

        $result = $this->retrieveWatermarkConfiguration->get();
        $this->assertNotEmpty($result['configuration']);
        $this->assertIsArray($result['configuration']);
        $this->assertArrayHasKey('electronicSignature', $result['configuration']);
    }
}
