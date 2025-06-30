<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Watermark Controller Test
 * @author dev@maarch.org
 */

namespace Functional\Watermark\Infrastructure;

use Exception;
use MaarchCourrier\Core\Domain\Problem\InvalidDateFormatProblem;
use MaarchCourrier\Core\Domain\Problem\InvalidHexColorProblem;
use MaarchCourrier\Core\Domain\Problem\InvalidNumericProblem;
use MaarchCourrier\Core\Domain\Problem\InvalidRgbColorArrayProblem;
use MaarchCourrier\Core\Domain\Problem\ParameterCannotBeEmptyProblem;
use MaarchCourrier\Core\Domain\Problem\ParameterIsEmptyOrNotATypeProblem;
use SrcCore\http\Response;
use MaarchCourrier\Authorization\Domain\Privilege\AdminWatermarkAttachmentParametersPrivilege;
use MaarchCourrier\Authorization\Domain\Privilege\AdminWatermarkParametersPrivilege;
use MaarchCourrier\Authorization\Domain\Problem\ServiceForbiddenProblem;
use MaarchCourrier\Core\Infrastructure\Configuration\ConfigurationRepository;
use MaarchCourrier\Tests\CourrierTestCase;
use MaarchCourrier\Watermark\Infrastructure\WatermarkController;

class WatermarkControllerTest extends CourrierTestCase
{
    private static array $backupWatermarkDocuments = [];
    private static array $backupWatermarkAttachments = [];
    private array $configuration = [];

    /**
     * @return void
     * @throws Exception
     */
    public static function setUpBeforeClass(): void
    {
        $configurationRepository = new ConfigurationRepository();

        $bckDocuments = $configurationRepository->getByPrivilege(
            new AdminWatermarkParametersPrivilege()
        );
        if (!empty($bckDocuments)) {
            self::$backupWatermarkDocuments = $bckDocuments->getValue();
        }

        $bckAttachments = $configurationRepository->getByPrivilege(
            new AdminWatermarkAttachmentParametersPrivilege()
        );
        if (!empty($bckAttachments)) {
            self::$backupWatermarkAttachments = $bckAttachments->getValue();
        }
    }

    /**
     * @return void
     * @throws Exception
     */
    public static function tearDownAfterClass(): void
    {
        $configurationRepository = new ConfigurationRepository();

        if (!empty(self::$backupWatermarkDocuments)) {
            $configurationRepository->updateByPrivilege(
                new AdminWatermarkParametersPrivilege(),
                self::$backupWatermarkDocuments
            );
        } else {
            $configurationRepository->deleteByPrivilege(new AdminWatermarkParametersPrivilege());
        }

        if (!empty(self::$backupWatermarkAttachments)) {
            $configurationRepository->updateByPrivilege(
                new AdminWatermarkAttachmentParametersPrivilege(),
                self::$backupWatermarkAttachments
            );
        } else {
            $configurationRepository->deleteByPrivilege(new AdminWatermarkAttachmentParametersPrivilege());
        }
    }

    protected function setUp(): void
    {
        $this->configuration = [
            'documents'           => [
                "enabled" => true,
                "text"    => "Copie conforme modifié de [alt_identifier] le [date_now] [hour_now]",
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
                "text"    => "Copie conforme modifié de la PJ [identifier] le [date_now] [hour_now]",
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
            ]
        ];
    }

    /**
     * @return void
     * @throws ServiceForbiddenProblem
     */
    public function testCannotGetWatermarkConfigurationIfPrivilegeIsMissing(): void
    {
        $this->connectAsUser('bbain');

        $watermarkController = new WatermarkController();
        $request = $this->createRequest('GET');

        $this->expectException(ServiceForbiddenProblem::class);
        $watermarkController->getWatermarkConfiguration($request, new Response());
    }

    /**
     * @return void
     * @throws ServiceForbiddenProblem
     */
    /* public function testCanGetWatermarkConfigurationIfPrivilegeOK(): void
    {
        $this->fillConfigurationWithMock();

        $this->connectAsUser('superadmin');
        $watermarkController = new WatermarkController();
        $request = $this->createRequest('GET');

        $response = $watermarkController->getWatermarkConfiguration($request, new Response());
        $responseBody = json_decode((string)$response->getBody(), true);

        $this->assertSame(200, $response->getStatusCode());

        $configuration = $responseBody['configuration'];

        $this->assertIsArray($configuration);
        $this->assertArrayHasKey('documents', $configuration);
        $this->assertArrayHasKey('attachments', $configuration);

        $this->assertSame($this->configuration['documents']['text'], $configuration['documents']['text']);
        $this->assertSame($this->configuration['documents']['posX'], $configuration['documents']['posX']);
        $this->assertSame($this->configuration['documents']['posY'], $configuration['documents']['posY']);
        $this->assertSame($this->configuration['documents']['enabled'], $configuration['documents']['enabled']);
        $this->assertSame($this->configuration['documents']['angle'], $configuration['documents']['angle']);
        $this->assertSame($this->configuration['documents']['opacity'], $configuration['documents']['opacity']);
        $this->assertSame($this->configuration['documents']['font'], $configuration['documents']['font']);
        $this->assertSame($this->configuration['documents']['size'], $configuration['documents']['size']);
        $this->assertSame($this->configuration['documents']['color'], $configuration['documents']['color']);

        $this->assertSame($this->configuration['attachments']['text'], $configuration['attachments']['text']);
        $this->assertSame($this->configuration['attachments']['posX'], $configuration['attachments']['posX']);
        $this->assertSame($this->configuration['attachments']['posY'], $configuration['attachments']['posY']);
        $this->assertSame($this->configuration['attachments']['enabled'], $configuration['attachments']['enabled']);
        $this->assertSame($this->configuration['attachments']['angle'], $configuration['attachments']['angle']);
        $this->assertSame($this->configuration['attachments']['opacity'], $configuration['attachments']['opacity']);
        $this->assertSame($this->configuration['attachments']['font'], $configuration['attachments']['font']);
        $this->assertSame($this->configuration['attachments']['size'], $configuration['attachments']['size']);
        $this->assertSame($this->configuration['attachments']['color'], $configuration['attachments']['color']);
    } */

    /**
     * @return void
     * @throws ServiceForbiddenProblem
     * @throws InvalidDateFormatProblem
     * @throws InvalidHexColorProblem
     * @throws InvalidNumericProblem
     * @throws InvalidRgbColorArrayProblem
     * @throws ParameterCannotBeEmptyProblem
     * @throws ParameterIsEmptyOrNotATypeProblem
     */
    public function testCannotUpdateWatermarkConfigurationIfPrivilegeIsMissing(): void
    {
        $this->connectAsUser('bbain');

        $watermarkController = new WatermarkController();
        $fullRequest = $this->createRequestWithBody('PUT', $this->configuration);

        $this->expectException(ServiceForbiddenProblem::class);
        $watermarkController->updateWatermarkConfiguration($fullRequest, new Response());
    }

    public function testCanUpdateWatermarkConfigurationIfPrivilegeOK(): void
    {
        $this->connectAsUser('superadmin');

        $watermarkController = new WatermarkController();
        $fullRequest = $this->createRequestWithBody('PUT', $this->configuration);

        $response = $watermarkController->updateWatermarkConfiguration($fullRequest, new Response());

        $this->assertSame(204, $response->getStatusCode());

        $currentConfiguration = $this->retrieveCurrentConfiguration();
        $this->assertIsArray($currentConfiguration['documents']);
        $this->assertIsArray($currentConfiguration['attachments']);

        $this->assertSame($this->configuration['documents']['text'], $currentConfiguration['documents']['text']);
        $this->assertSame($this->configuration['documents']['posX'], $currentConfiguration['documents']['posX']);
        $this->assertSame($this->configuration['documents']['posY'], $currentConfiguration['documents']['posY']);
        $this->assertSame($this->configuration['documents']['enabled'], $currentConfiguration['documents']['enabled']);
        $this->assertSame($this->configuration['documents']['angle'], $currentConfiguration['documents']['angle']);
        $this->assertSame($this->configuration['documents']['opacity'], $currentConfiguration['documents']['opacity']);
        $this->assertSame($this->configuration['documents']['font'], $currentConfiguration['documents']['font']);
        $this->assertSame($this->configuration['documents']['size'], $currentConfiguration['documents']['size']);
        $this->assertSame($this->configuration['documents']['color'], $currentConfiguration['documents']['color']);

        $this->assertSame($this->configuration['attachments']['text'], $currentConfiguration['attachments']['text']);
        $this->assertSame($this->configuration['attachments']['posX'], $currentConfiguration['attachments']['posX']);
        $this->assertSame($this->configuration['attachments']['posY'], $currentConfiguration['attachments']['posY']);
        $this->assertSame($this->configuration['attachments']['enabled'], $currentConfiguration['attachments']['enabled']);
        $this->assertSame($this->configuration['attachments']['angle'], $currentConfiguration['attachments']['angle']);
        $this->assertSame($this->configuration['attachments']['opacity'], $currentConfiguration['attachments']['opacity']);
        $this->assertSame($this->configuration['attachments']['font'], $currentConfiguration['attachments']['font']);
        $this->assertSame($this->configuration['attachments']['size'], $currentConfiguration['attachments']['size']);
        $this->assertSame($this->configuration['attachments']['color'], $currentConfiguration['attachments']['color']);
    }

    /**
     * @return array
     * @throws Exception
     */
    private function retrieveCurrentConfiguration(): array
    {
        $configurationRepository = new ConfigurationRepository();

        $configuration = [];

        $configuration['documents'] = $configurationRepository->getByPrivilege(
            new AdminWatermarkParametersPrivilege()
        )->getValue();

        $configuration['attachments']  = $configurationRepository->getByPrivilege(
            new AdminWatermarkAttachmentParametersPrivilege()
        )->getValue();

        return $configuration;
    }

    /**
     * @return void
     * @throws Exception
     */
    private function fillConfigurationWithMock(): void
    {
        $configurationRepository = new ConfigurationRepository();

        if (!empty(self::$backupWatermarkDocuments)) {
            $configurationRepository->updateByPrivilege(
                new AdminWatermarkParametersPrivilege(),
                $this->configuration['documents']
            );
        } else {
            $configurationRepository->createByPrivilege(
                new AdminWatermarkParametersPrivilege(),
                $this->configuration['documents']
            );
        }

        if (!empty(self::$backupWatermarkAttachments)) {
            $configurationRepository->updateByPrivilege(
                new AdminWatermarkAttachmentParametersPrivilege(),
                $this->configuration['attachments']
            );
        } else {
            $configurationRepository->createByPrivilege(
                new AdminWatermarkAttachmentParametersPrivilege(),
                $this->configuration['attachments']
            );
        }
    }
}
