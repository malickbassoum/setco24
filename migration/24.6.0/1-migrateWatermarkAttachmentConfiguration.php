<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief   Migrate Watermark Attachment Configuration script
 * @author  dev@maarch.org
 */

namespace Migration\_24_6_0;

require 'vendor/autoload.php';

use Configuration\models\ConfigurationModel;
use Exception;
use SrcCore\interfaces\AutoUpdateInterface;
use SrcCore\models\CoreConfigModel;
use Throwable;

class MigrateWatermarkAttachmentConfiguration implements AutoUpdateInterface
{
    private array $backupConfigurationWatermark = [];

    /**
     * @return void
     * @throws Exception
     */
    public function backup(): void
    {
        try {
            $watermarkConfiguration = ConfigurationModel::getByPrivilege([
                'privilege' => 'admin_parameters_watermark_attachment'
            ]);
            if (!empty($watermarkConfiguration)) {
                $this->backupConfigurationWatermark = json_decode($watermarkConfiguration['value'], true);
            }
        } catch (Throwable $th) {
            throw new Exception($th->getMessage() . ". Trace : " . $th->getTraceAsString());
        }
    }

    /**
     * @return void
     * @throws Exception
     */
    public function update(): void
    {
        try {
            $pathXml = 'modules/attachments/xml/config.xml';
            $loadedXml = CoreConfigModel::getXmlLoaded(['path' => $pathXml]);
            if (!empty($loadedXml)) {
                $currentCustom = CoreConfigModel::getCustomId();

                $watermark = (array)$loadedXml->CONFIG->watermark;

                if (!empty($watermark['position'])) {
                    $positions = explode(',', $watermark['position']);
                } else {
                    $positions = [30, 35, 0, 0.5];
                }

                if (!empty($watermark['font'])) {
                    $font = explode(',', $watermark['font']);
                } else {
                    $font = ['helvetica', 10];
                }

                $color = explode(",", $watermark['text_color']);
                $configWatermark = [
                    'enabled' => $watermark['enabled'] === 'true',
                    'text'    => $watermark['text'],
                    'posX'    => (float)$positions[0],
                    'posY'    => (float)$positions[1],
                    'angle'   => (float)$positions[2],
                    'opacity' => (float)$positions[3],
                    'font'    => $font[0],
                    'size'    => (float)$font[1],
                    'color'   => [(int)$color[0], (int)$color[1], (int)$color[2]]
                ];

                $this->setWatermarkInDatabase($configWatermark);

                if (is_file("custom/{$currentCustom}/{$pathXml}")) {
                    $this->deleteFileAndEmptyParents("custom/{$currentCustom}/{$pathXml}");
                }
            }
        } catch (Throwable $th) {
            throw new Exception($th->getMessage() . ". Trace : " . $th->getTraceAsString());
        }
    }

    /**
     * @return void
     * @throws Exception
     */
    public function rollback(): void
    {
        try {
            $this->undoWatermarkConfiguration();
        } catch (Throwable $th) {
            throw new Exception($th->getMessage() . ". Trace : " . $th->getTraceAsString());
        }
    }

    /**
     * @param array $configuration
     * @return void
     * @throws Exception
     */
    private function setWatermarkInDatabase(array $configuration): void
    {
        if (empty($this->backupConfigurationWatermark)) {
            ConfigurationModel::create([
                'privilege' => 'admin_parameters_watermark_attachment',
                'value'     => json_encode($configuration)
            ]);
        } else {
            ConfigurationModel::update([
                'set'   => ['value' => json_encode($configuration)],
                'where' => ['privilege = ?'],
                'data'  => ['admin_parameters_watermark_attachment']
            ]);
        }
    }

    /**
     * @return void
     * @throws Exception
     */
    private function undoWatermarkConfiguration(): void
    {
        ConfigurationModel::update([
            'set'   => [
                'value' => json_encode($this->backupConfigurationWatermark)
            ],
            'where' => ['privilege = ?'],
            'data'  => ['admin_parameters_watermark_attachment']
        ]);
    }

    private function deleteFileAndEmptyParents(string $filePath): void
    {
        if (!file_exists($filePath)) {
            return;
        }

        // Supprimer le fichier
        unlink($filePath);

        // Supprimer récursivement les répertoires vides
        $dir = dirname($filePath);

        while (is_dir($dir)) {
            $items = scandir($dir);

            if ($items === false || count($items) > 2) {
                break; // Le dossier n'est pas vide ou erreur
            }

            rmdir($dir); // Le dossier est vide
            $dir = dirname($dir); // Remonter d'un cran
        }
    }
}

return MigrateWatermarkAttachmentConfiguration::class;
