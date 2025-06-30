<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief   Create Or Update Watermark Configuration Test
 * @author  dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\Watermark\Application;

use MaarchCourrier\Authorization\Domain\Problem\ServiceForbiddenProblem;
use MaarchCourrier\Core\Domain\Problem\InvalidDateFormatProblem;
use MaarchCourrier\Core\Domain\Problem\InvalidHexColorProblem;
use MaarchCourrier\Core\Domain\Problem\InvalidNumericProblem;
use MaarchCourrier\Core\Domain\Problem\InvalidRgbColorArrayProblem;
use MaarchCourrier\Core\Domain\Problem\ParameterCannotBeEmptyProblem;
use MaarchCourrier\Core\Domain\Problem\ParameterIsEmptyOrNotATypeProblem;
use MaarchCourrier\Tests\Unit\Authorization\Mock\PrivilegeCheckerMock;
use MaarchCourrier\Tests\Unit\Core\Mock\ConfigurationRepositoryMock;
use MaarchCourrier\Tests\Unit\Core\Mock\EnvironmentMock;
use MaarchCourrier\Tests\Unit\SignatureBook\Infrastructure\Factory\Watermark\CreateOrUpdateSignatureBookWatermarkConfigFactoryMock;
use MaarchCourrier\Tests\Unit\SignatureBook\Spy\SignatureBookWatermarkConfigurationServiceSpy;
use MaarchCourrier\Tests\Unit\User\Mock\CurrentUserInformationsMock;
use MaarchCourrier\Watermark\Application\CreateOrUpdateWatermarkConfiguration;
use PHPUnit\Framework\TestCase;

class CreateOrUpdateWatermarkConfigurationTest extends TestCase
{
    private CreateOrUpdateWatermarkConfiguration $createOrUpdateWatermarkConfiguration;
    private EnvironmentMock $environment;
    private PrivilegeCheckerMock $privilegeChecker;
    private ConfigurationRepositoryMock $configurationRepository;
    private SignatureBookWatermarkConfigurationServiceSpy $signatureBookWatermarkConfigurationService;

    private array $configuration = [];

    protected function setUp(): void
    {
        $this->configurationRepository = new ConfigurationRepositoryMock();
        $currentUserInformations = new CurrentUserInformationsMock();
        $this->environment = new EnvironmentMock();
        $this->privilegeChecker = new PrivilegeCheckerMock();
        $this->signatureBookWatermarkConfigurationService = new SignatureBookWatermarkConfigurationServiceSpy();
        $createOrUpdateSBWatermarkConfigFactory = new CreateOrUpdateSignatureBookWatermarkConfigFactoryMock(
            $this->signatureBookWatermarkConfigurationService
        );

        $this->createOrUpdateWatermarkConfiguration = new CreateOrUpdateWatermarkConfiguration(
            $this->privilegeChecker,
            $currentUserInformations,
            $this->configurationRepository,
            $this->environment,
            $createOrUpdateSBWatermarkConfigFactory
        );

        $this->configuration = [
            'documents'           => [
                "enabled" => true,
                "text"    => "Copie conforme de [alt_identifier] le [date_now] [hour_now]",
                "posX"    => 20,
                "posY"    => 35,
                "angle"   => 0,
                "opacity" => 0.5,
                "font"    => "helvetica",
                "size"    => 10,
                "color"   => [
                    51,
                    7,
                    122
                ]
            ],
            'attachments'         => [
                "enabled" => true,
                "text"    => "Copie conforme de la PJ [identifier] le [date_now] [hour_now]",
                "posX"    => 20,
                "posY"    => 35,
                "angle"   => 0,
                "opacity" => 0.5,
                "font"    => "helvetica",
                "size"    => 10,
                "color"   => [
                    51,
                    7,
                    122
                ]
            ],
            'electronicSignature' => [
                "enabled"    => true,
                "text"       => "Signé électroniquement par délégation par [user_firstname] [user_lastname] le [current_date]",
                "posX"       => 20,
                "posY"       => 35,
                "angle"      => 0,
                "opacity"    => 0.5,
                "font"       => "helvetica",
                "size"       => 10,
                "color"      => "#813d9c",
                "dateFormat" => "Y-m-d H:i:s"
            ]
        ];

        $this->privilegeChecker->hasPrivilege = true;
        $this->configurationRepository->doesExist = true;
    }

    /**
     * @return void
     * @throws InvalidDateFormatProblem
     * @throws InvalidHexColorProblem
     * @throws InvalidNumericProblem
     * @throws InvalidRgbColorArrayProblem
     * @throws ParameterCannotBeEmptyProblem
     * @throws ParameterIsEmptyOrNotATypeProblem
     * @throws ServiceForbiddenProblem
     */
    public function testCannotSaveWatermarkConfigurationIfPrivilegeIsMissing()
    {
        $this->privilegeChecker->hasPrivilege = false;
        $this->expectException(ServiceForbiddenProblem::class);
        $this->createOrUpdateWatermarkConfiguration->execute($this->configuration);
    }

    /**
     * @return void
     * @throws InvalidDateFormatProblem
     * @throws InvalidHexColorProblem
     * @throws InvalidNumericProblem
     * @throws InvalidRgbColorArrayProblem
     * @throws ParameterCannotBeEmptyProblem
     * @throws ParameterIsEmptyOrNotATypeProblem
     * @throws ServiceForbiddenProblem
     */
    public function testCannotSaveWatermarkConfigurationIfConfigurationIsEmpty()
    {
        $this->configuration = [];
        $this->expectException(ParameterCanNotBeEmptyProblem::class);
        $this->createOrUpdateWatermarkConfiguration->execute($this->configuration);
    }

    /**
     * @return void
     * @throws InvalidDateFormatProblem
     * @throws InvalidHexColorProblem
     * @throws InvalidNumericProblem
     * @throws InvalidRgbColorArrayProblem
     * @throws ParameterCannotBeEmptyProblem
     * @throws ParameterIsEmptyOrNotATypeProblem
     * @throws ServiceForbiddenProblem
     */
    public function testCannotSaveWatermarkConfigurationIfWatermarkTextIsNotAString()
    {
        $this->configuration['documents']['text'] = 123;
        $this->expectException(ParameterIsEmptyOrNotATypeProblem::class);
        $this->createOrUpdateWatermarkConfiguration->execute($this->configuration);
    }

    /**
     * @return void
     * @throws InvalidDateFormatProblem
     * @throws InvalidHexColorProblem
     * @throws InvalidNumericProblem
     * @throws InvalidRgbColorArrayProblem
     * @throws ParameterCannotBeEmptyProblem
     * @throws ParameterIsEmptyOrNotATypeProblem
     * @throws ServiceForbiddenProblem
     */
    public function testCannotSaveWatermarkConfigurationIfFontIsNotAString()
    {
        $this->configuration['documents']['font'] = 123;
        $this->expectException(ParameterIsEmptyOrNotATypeProblem::class);
        $this->createOrUpdateWatermarkConfiguration->execute($this->configuration);
    }

    /**
     * @return void
     * @throws InvalidDateFormatProblem
     * @throws InvalidHexColorProblem
     * @throws InvalidNumericProblem
     * @throws InvalidRgbColorArrayProblem
     * @throws ParameterCannotBeEmptyProblem
     * @throws ParameterIsEmptyOrNotATypeProblem
     * @throws ServiceForbiddenProblem
     */
    public function testCannotSaveWatermarkConfigurationIfColorIsNotAnArray()
    {
        $this->configuration['documents']['color'] = 123;
        $this->expectException(InvalidRgbColorArrayProblem::class);
        $this->createOrUpdateWatermarkConfiguration->execute($this->configuration);
    }

    /**
     * @return void
     * @throws InvalidDateFormatProblem
     * @throws InvalidHexColorProblem
     * @throws InvalidNumericProblem
     * @throws InvalidRgbColorArrayProblem
     * @throws ParameterCannotBeEmptyProblem
     * @throws ParameterIsEmptyOrNotATypeProblem
     * @throws ServiceForbiddenProblem
     */
    public function testCannotSaveWatermarkConfigurationIfColorIsNotAnArrayOfThreeNumbers()
    {
        $this->configuration['documents']['color'] = ['test'];
        $this->expectException(InvalidRgbColorArrayProblem::class);
        $this->createOrUpdateWatermarkConfiguration->execute($this->configuration);
    }

    /**
     * @return void
     * @throws InvalidNumericProblem
     * @throws InvalidRgbColorArrayProblem
     * @throws ParameterCannotBeEmptyProblem
     * @throws ParameterIsEmptyOrNotATypeProblem
     * @throws ServiceForbiddenProblem
     * @throws InvalidDateFormatProblem
     * @throws InvalidHexColorProblem
     */
    public function testCannotSaveWatermarkConfigurationIfPositionIsNotAnInteger()
    {
        $this->configuration['documents']['posX'] = 'test';
        $this->expectException(InvalidNumericProblem::class);
        $this->createOrUpdateWatermarkConfiguration->execute($this->configuration);
    }

    /**
     * @return void
     * @throws InvalidDateFormatProblem
     * @throws InvalidHexColorProblem
     * @throws InvalidNumericProblem
     * @throws InvalidRgbColorArrayProblem
     * @throws ParameterCannotBeEmptyProblem
     * @throws ParameterIsEmptyOrNotATypeProblem
     * @throws ServiceForbiddenProblem
     */
    public function testCanSaveWatermarkConfigurationIfConfigurationIsValid()
    {
        $this->createOrUpdateWatermarkConfiguration->execute($this->configuration);
        $this->assertTrue($this->configurationRepository->isUpdated);
    }

    /**
     * @return void
     * @throws InvalidDateFormatProblem
     * @throws InvalidHexColorProblem
     * @throws InvalidNumericProblem
     * @throws InvalidRgbColorArrayProblem
     * @throws ParameterCannotBeEmptyProblem
     * @throws ParameterIsEmptyOrNotATypeProblem
     * @throws ServiceForbiddenProblem
     */
    public function testConfigurationsAreCreatedIfTheyAreNotPresent()
    {
        $this->configurationRepository->doesExist = false;
        $this->createOrUpdateWatermarkConfiguration->execute($this->configuration);
        $this->assertTrue($this->configurationRepository->isCreated);
    }

    /**
     * @return void
     * @throws InvalidDateFormatProblem
     * @throws InvalidHexColorProblem
     * @throws InvalidNumericProblem
     * @throws InvalidRgbColorArrayProblem
     * @throws ParameterCannotBeEmptyProblem
     * @throws ParameterIsEmptyOrNotATypeProblem
     * @throws ServiceForbiddenProblem
     */
    public function testElectronicSignatureWatermarkIsNotSavedIfSignatureBookIsDisabled()
    {
        $this->environment->isNewInternalParapheurEnabled = false;
        $this->createOrUpdateWatermarkConfiguration->execute($this->configuration);

        $this->assertTrue($this->configurationRepository->isUpdated);
        $this->assertFalse($this->signatureBookWatermarkConfigurationService->isUpdate);
    }

    /**
     * @return void
     * @throws InvalidDateFormatProblem
     * @throws InvalidHexColorProblem
     * @throws InvalidNumericProblem
     * @throws InvalidRgbColorArrayProblem
     * @throws ParameterCannotBeEmptyProblem
     * @throws ParameterIsEmptyOrNotATypeProblem
     * @throws ServiceForbiddenProblem
     */
    public function testElectronicSignatureWatermarkIsSavedIfSignatureBookIsEnabled()
    {
        $this->environment->isNewInternalParapheurEnabled = true;
        $this->createOrUpdateWatermarkConfiguration->execute($this->configuration);

        $this->assertTrue($this->configurationRepository->isUpdated);
        $this->assertTrue($this->signatureBookWatermarkConfigurationService->isUpdate);
    }
}
