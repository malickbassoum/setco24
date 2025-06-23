<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Watermark Controller
 * @author dev@maarch.org
 */

namespace Resource\controllers;

use Attachment\models\AttachmentModel;
use Configuration\models\ConfigurationModel;
use Exception;
use Resource\models\ResModel;
use SetaPDF_Core_Document;
use SetaPDF_Core_Reader_File;
use SetaPDF_Core_Writer_String;
use SetaPDF_Core_DataStructure_Color_Rgb;
use SetaPDF_Core_Font;
use SetaPDF_Core_Font_Standard_Courier;
use SetaPDF_Core_Font_Standard_CourierBold;
use SetaPDF_Core_Font_Standard_CourierBoldOblique;
use SetaPDF_Core_Font_Standard_CourierOblique;
use SetaPDF_Core_Font_Standard_Helvetica;
use SetaPDF_Core_Font_Standard_HelveticaBold;
use SetaPDF_Core_Font_Standard_HelveticaBoldOblique;
use SetaPDF_Core_Font_Standard_HelveticaOblique;
use SetaPDF_Core_Font_Standard_Symbol;
use SetaPDF_Core_Font_Standard_TimesBold;
use SetaPDF_Core_Font_Standard_TimesBoldItalic;
use SetaPDF_Core_Font_Standard_TimesItalic;
use SetaPDF_Core_Font_Standard_TimesRoman;
use SetaPDF_Core_Font_Standard_ZapfDingbats;
use SetaPDF_Core_Resource_ExtGState;
use setasign\Fpdi\Tcpdf\Fpdi;
use SrcCore\controllers\LogsController;
use SrcCore\models\CoreConfigModel;
use SrcCore\models\ValidatorModel;

class WatermarkController
{
    /**
     * @param array $args
     * @return string|null
     * @throws Exception
     */
    public static function watermarkResource(array $args): ?string
    {
        ValidatorModel::notEmpty($args, ['resId', 'fileContent']);
        ValidatorModel::intVal($args, ['resId']);
        ValidatorModel::stringType($args, ['fileContent']);

        $configuration = ConfigurationModel::getByPrivilege([
            'select'    => ['value'],
            'privilege' => 'admin_parameters_watermark'
        ]);
        if (empty($configuration)) {
            return null;
        }

        $watermark = json_decode($configuration['value'], true);
        if ($watermark['enabled'] != 'true') {
            return null;
        } elseif (empty($watermark['text'])) {
            return null;
        }

        $watermarkText = $watermark['text'];
        preg_match_all('/\[(.*?)\]/i', $watermark['text'], $matches);
        foreach ($matches[1] as $value) {
            if ($value == 'date_now') {
                $tmp = date('d-m-Y');
            } elseif ($value == 'hour_now') {
                $tmp = date('H:i');
            } else {
                $resource = ResModel::getById(['select' => [$value], 'resId' => $args['resId']]);
                $tmp = $resource[$value] ?? '';
            }
            $watermarkText = str_replace("[{$value}]", $tmp, $watermarkText);
        }

        $preProcessWatermarkFile = CoreConfigModel::getTmpPath() . "tmp_file_{$GLOBALS['id']}_" .
            rand() . "_preprocess_watermark.pdf";
        file_put_contents($preProcessWatermarkFile, $args['fileContent']);

        $libPath = CoreConfigModel::getSetaSignFormFillerLibrary();
        if (!empty($libPath)) {
            require_once($libPath);

            try {
                $reader = new SetaPDF_Core_Reader_File($preProcessWatermarkFile);
                $writer = new SetaPDF_Core_Writer_String();
                $document = SetaPDF_Core_Document::load($reader, $writer);

                $pages = $document->getCatalog()->getPages();
                $nbPages = $pages->count();

                for ($i = 1; $i <= $nbPages; $i++) {
                    $page = $pages->getPage($i);
                    $canvas = $page->getCanvas();
                    $pageHeight = $page->getHeight();
                    $canvas->saveGraphicState();

                    $contents = $page->getContents()->getStream();
                    preg_match_all(
                        '/([\d\.\-]+)\s+([\d\.\-]+)\s+([\d\.\-]+)\s+([\d\.\-]+)\s+([\d\.\-]+)\s+([\d\.\-]+)\s+cm/',
                        $contents,
                        $matches
                    );
                    foreach ($matches[0] as $key => $matrix) {
                        $d = (float)$matches[4][$key];
                        $canvas->saveGraphicState();
                        if ($d < 0) { // Axe Y inversé
                            $canvas->translate(0, 842);
                            $canvas->scale(1, -1);
                        }
                        break;
                    }

                    $font = $watermark['font'] ?? 'helvetica';
                    $fontSize = $watermark['size'] ?? 8;
                    $fontColor = [$watermark['color'][0], $watermark['color'][1], $watermark['color'][2]];
                    $opacity = $watermark['opacity'] ?? 0.5;

                    // Définir les options de police et de couleur pour le texte du filigrane
                    $font = match ($font) {
                        'courier' => SetaPDF_Core_Font_Standard_Courier::create($document),
                        'courierbold' => SetaPDF_Core_Font_Standard_CourierBold::create($document),
                        'courierboldoblique' => SetaPDF_Core_Font_Standard_CourierBoldOblique::create($document),
                        'courieroblique' => SetaPDF_Core_Font_Standard_CourierOblique::create($document),
                        'helvetica' => SetaPDF_Core_Font_Standard_Helvetica::create($document),
                        'helveticabold' => SetaPDF_Core_Font_Standard_HelveticaBold::create($document),
                        'helveticaboldoblique' => SetaPDF_Core_Font_Standard_HelveticaBoldOblique::create($document),
                        'helveticaoblique' => SetaPDF_Core_Font_Standard_HelveticaOblique::create($document),
                        'symbol' => SetaPDF_Core_Font_Standard_Symbol::create($document),
                        'timesbold' => SetaPDF_Core_Font_Standard_TimesBold::create($document),
                        'timesbolditalic' => SetaPDF_Core_Font_Standard_TimesBoldItalic::create($document),
                        'timesitalic' => SetaPDF_Core_Font_Standard_TimesItalic::create($document),
                        'timesroman' => SetaPDF_Core_Font_Standard_TimesRoman::create($document),
                        'zapfdingbats' => SetaPDF_Core_Font_Standard_ZapfDingbats::create($document),
                        default => SetaPDF_Core_Font_Standard_Helvetica::create($document),
                    };

                    $extGState = new SetaPDF_Core_Resource_ExtGState(
                        SetaPDF_Core_Resource_ExtGState::createExtGStateDictionary()
                    );
                    $extGState->setConstantOpacityNonStroking((float)$opacity);
                    $canvas->setGraphicState($extGState, $document);

                    $computedPositions = WatermarkController::computeWatermarkPosition(
                        $watermarkText,
                        $font,
                        $fontSize,
                        $watermark['posX'],
                        $watermark['posY'],
                        $watermark['angle'],
                        $pageHeight
                    );

                    $canvas->saveGraphicState(); // Toujours avant toute transformation
                    $canvas->rotate(
                        $computedPositions['actualPosX'],
                        $computedPositions['actualPosY'],
                        $watermark['angle']
                    );

                    // Création du texte
                    $text = $canvas->text();
                    $text->begin()->setFont($font, $fontSize);

                    // Couleur
                    $text->setNonStrokingColor(
                        new SetaPDF_Core_DataStructure_Color_Rgb(
                            $fontColor[0] / 255,
                            $fontColor[1] / 255,
                            $fontColor[2] / 255
                        )
                    );

                    $text->setTextMatrix(1, 0, 0, 1, $computedPositions['actualPosX'], $computedPositions['actualPosY'])
                        ->showText($font->getCharCodes($watermarkText, 'UTF-8'))
                        ->end();

                    $canvas->restoreGraphicState(); // annule la rotation pour le reste du PDF
                }

                $document->save()->finish();

                $fileContent = $writer->getBuffer();
            } catch (Exception $e) {
                LogsController::add([
                    'isTech'    => true,
                    'moduleId'  => 'resources',
                    'level'     => 'ERROR',
                    'tableName' => 'res_letterbox',
                    'recordId'  => $args['resId'],
                    'eventType' => 'watermark',
                    'eventId'   => $e->getMessage()
                ]);
                $fileContent = null;
            }
        } else {
            $libPath = CoreConfigModel::getFpdiPdfParserLibrary();
            if (file_exists($libPath)) {
                require_once($libPath);
            }

            try {
                $pdf = new Fpdi('P', 'pt');
                $nbPages = $pdf->setSourceFile($preProcessWatermarkFile);
                $pdf->setPrintHeader(false);
                for ($i = 1; $i <= $nbPages; $i++) {
                    $page = $pdf->importPage($i, 'CropBox');
                    $size = $pdf->getTemplateSize($page);
                    $pdf->AddPage($size['orientation'], $size);
                    $pdf->useImportedPage($page);
                    $pdf->SetFont($watermark['font'], '', $watermark['size']);
                    $pdf->SetTextColor($watermark['color'][0], $watermark['color'][1], $watermark['color'][2]);
                    $pdf->SetAlpha($watermark['opacity']);
                    $pdf->StartTransform();
                    $pdf->Rotate($watermark['angle'], $watermark['posX'], $watermark['posY']);
                    $pdf->Text($watermark['posX'], $watermark['posY'], $watermarkText);
                    $pdf->StopTransform();
                }
                $fileContent = $pdf->Output('', 'S');
            } catch (Exception $e) {
                LogsController::add([
                    'isTech'    => true,
                    'moduleId'  => 'resources',
                    'level'     => 'ERROR',
                    'tableName' => 'res_letterbox',
                    'recordId'  => $args['resId'],
                    'eventType' => 'watermark',
                    'eventId'   => $e->getMessage()
                ]);
                $fileContent = null;
            }
        }
        if (!empty($preProcessWatermarkFile) && is_file($preProcessWatermarkFile)) {
            unlink($preProcessWatermarkFile);
        }

        return $fileContent;
    }

    /**
     * @codeCoverageIgnore
     * @param array $args
     * @return string|null
     * @throws Exception
     */
    public static function watermarkAttachment(array $args): ?string
    {
        ValidatorModel::notEmpty($args, ['attachmentId', 'path']);
        ValidatorModel::intVal($args, ['attachmentId']);
        ValidatorModel::stringType($args, ['path']);

        $loadedXml = CoreConfigModel::getXmlLoaded(['path' => 'modules/attachments/xml/config.xml']);
        if (empty($loadedXml)) {
            return null;
        }

        $watermark = (array)$loadedXml->CONFIG->watermark;
        if ($watermark['enabled'] != 'true') {
            return null;
        } elseif (empty($watermark['text'])) {
            return null;
        }

        $watermarkText = $watermark['text'];
        preg_match_all('/\[(.*?)\]/i', $watermark['text'], $matches);
        foreach ($matches[1] as $value) {
            if ($value == 'date_now') {
                $tmp = date('d-m-Y');
            } elseif ($value == 'hour_now') {
                $tmp = date('H:i');
            } else {
                $attachment = AttachmentModel::getById(['select' => [$value], 'id' => $args['attachmentId']]);
                $tmp = $attachment[$value] ?? '';
            }
            $watermarkText = str_replace("[{$value}]", $tmp, $watermarkText);
        }

        $color = ['192', '192', '192']; //RGB
        if (!empty($watermark['text_color'])) {
            $rawColor = explode(',', $watermark['text_color']);
            $color = count($rawColor) == 3 ? $rawColor : $color;
        }

        $font = ['helvetica', '10']; //Family Size
        if (!empty($watermark['font'])) {
            $rawFont = explode(',', $watermark['font']);
            $font = count($rawFont) == 2 ? $rawFont : $font;
        }

        $position = [30, 35, 0, 0.5]; //X Y Angle Opacity
        if (!empty($watermark['position'])) {
            $rawPosition = explode(',', $watermark['position']);
            $position = count($rawPosition) == 4 ? $rawPosition : $position;
        }

        $watermarkFile = CoreConfigModel::getTmpPath() . "tmp_file_{$GLOBALS['id']}_" . rand() . "_watermark.pdf";
        file_put_contents($watermarkFile, file_get_contents($args['path']));

        $libPath = CoreConfigModel::getSetaSignFormFillerLibrary();
        if (!empty($libPath)) {
            require_once($libPath);

            try {
                $reader = new SetaPDF_Core_Reader_File($watermarkFile);
                $writer = new SetaPDF_Core_Writer_String();
                $document = SetaPDF_Core_Document::load($reader, $writer);

                $pages = $document->getCatalog()->getPages();
                $nbPages = $pages->count();

                for ($i = 1; $i <= $nbPages; $i++) {
                    $page = $pages->getPage($i);
                    $canvas = $page->getCanvas();
                    $pageHeight = $page->getHeight();
                    $canvas->saveGraphicState();

                    $contents = $page->getContents()->getStream();
                    preg_match_all(
                        '/([\d\.\-]+)\s+([\d\.\-]+)\s+([\d\.\-]+)\s+([\d\.\-]+)\s+([\d\.\-]+)\s+([\d\.\-]+)\s+cm/',
                        $contents,
                        $matches
                    );
                    foreach ($matches[0] as $key => $matrix) {
                        $d = (float)$matches[4][$key];
                        $canvas->saveGraphicState();
                        if ($d < 0) { // Axe Y inversé
                            $canvas->translate(0, 842);
                            $canvas->scale(1, -1);
                        }
                        break;
                    }

                    $fontFamily = $font[0] ?? 'helvetica';
                    $fontSize = $font[1] ?? 8;
                    $opacity = $position[3] ?? 0.5;

                    // Définir les options de police et de couleur pour le texte du filigrane
                    $fontObject = match ($fontFamily) {
                        'courier' => SetaPDF_Core_Font_Standard_Courier::create($document),
                        'courierbold' => SetaPDF_Core_Font_Standard_CourierBold::create($document),
                        'courierboldoblique' => SetaPDF_Core_Font_Standard_CourierBoldOblique::create($document),
                        'courieroblique' => SetaPDF_Core_Font_Standard_CourierOblique::create($document),
                        'helvetica' => SetaPDF_Core_Font_Standard_Helvetica::create($document),
                        'helveticabold' => SetaPDF_Core_Font_Standard_HelveticaBold::create($document),
                        'helveticaboldoblique' => SetaPDF_Core_Font_Standard_HelveticaBoldOblique::create($document),
                        'helveticaoblique' => SetaPDF_Core_Font_Standard_HelveticaOblique::create($document),
                        'symbol' => SetaPDF_Core_Font_Standard_Symbol::create($document),
                        'timesbold' => SetaPDF_Core_Font_Standard_TimesBold::create($document),
                        'timesbolditalic' => SetaPDF_Core_Font_Standard_TimesBoldItalic::create($document),
                        'timesitalic' => SetaPDF_Core_Font_Standard_TimesItalic::create($document),
                        'timesroman' => SetaPDF_Core_Font_Standard_TimesRoman::create($document),
                        'zapfdingbats' => SetaPDF_Core_Font_Standard_ZapfDingbats::create($document),
                        default => SetaPDF_Core_Font_Standard_Helvetica::create($document),
                    };

                    $extGState = new SetaPDF_Core_Resource_ExtGState(
                        SetaPDF_Core_Resource_ExtGState::createExtGStateDictionary()
                    );
                    $extGState->setConstantOpacityNonStroking((float)$opacity);
                    $canvas->setGraphicState($extGState, $document);

                    $newPositions = WatermarkController::computeWatermarkPosition(
                        $watermarkText,
                        $font,
                        $fontSize,
                        $position[0],
                        $position[1],
                        $position[2],
                        $pageHeight
                    );

                    $canvas->saveGraphicState(); // Toujours avant toute transformation
                    $canvas->rotate(
                        $newPositions['actualPositionX'],
                        $newPositions['actualPositionY'],
                        $position[2]
                    ); // rotation autour du point (pivot)

                    // Création du texte
                    $text = $canvas->text();
                    $text->begin()->setFont($fontObject, $fontSize);

                    // Couleur
                    $text->setNonStrokingColor(
                        new SetaPDF_Core_DataStructure_Color_Rgb(
                            $color[0] / 255,
                            $color[1] / 255,
                            $color[2] / 255
                        )
                    );

                    $text->setTextMatrix(1, 0, 0, 1, $newPositions['actualPositionX'], $newPositions['actualPositionY'])
                        ->showText($font->getCharCodes($watermarkText, 'UTF-8'))
                        ->end();

                    $canvas->restoreGraphicState(); // annule la rotation pour le reste du PDF
                }

                $document->save()->finish();

                $fileContent = $writer->getBuffer();
            } catch (Exception $e) {
                LogsController::add([
                    'isTech'    => true,
                    'moduleId'  => 'resources',
                    'level'     => 'ERROR',
                    'tableName' => 'res_letterbox',
                    'recordId'  => $args['resId'],
                    'eventType' => 'watermark',
                    'eventId'   => $e->getMessage()
                ]);
                $fileContent = null;
            }
        } else {
            $libPath = CoreConfigModel::getFpdiPdfParserLibrary();
            if (file_exists($libPath)) {
                require_once($libPath);
            }
            try {
                $pdf = new Fpdi('P', 'pt');
                $nbPages = $pdf->setSourceFile($watermarkFile);
                $pdf->setPrintHeader(false);
                for ($i = 1; $i <= $nbPages; $i++) {
                    $page = $pdf->importPage($i, 'CropBox');
                    $size = $pdf->getTemplateSize($page);
                    $pdf->AddPage($size['orientation'], $size);
                    $pdf->useImportedPage($page);
                    $pdf->SetFont($font[0], '', $font[1]);
                    $pdf->SetTextColor($color[0], $color[1], $color[2]);
                    $pdf->SetAlpha($position[3]);
                    $pdf->StartTransform();
                    $pdf->Rotate($position[2], $position[0], $position[1]);
                    $pdf->Text($position[0], $position[1], $watermarkText);
                    $pdf->StopTransform();
                }
                $fileContent = $pdf->Output('', 'S');
            } catch (Exception $e) {
                LogsController::add([
                    'isTech'    => true,
                    'moduleId'  => 'attachments',
                    'level'     => 'ERROR',
                    'tableName' => 'res_attachments',
                    'recordId'  => $args['attachmentId'],
                    'eventType' => 'watermark',
                    'eventId'   => $e->getMessage()
                ]);
                $fileContent = null;
            }
        }

        return $fileContent;
    }

    private static function computeWatermarkPosition(
        string $text,
        SetaPDF_Core_Font $font,
        float $fontSize,
        float $posX,
        float $posY,
        float $angle,
        float $pageHeight
    ): array {
        $glyphWidths = $font->getGlyphsWidth($text, 'UTF-8');
        $textWidth = $glyphWidths / 1000 * $fontSize;

        $pivotX = $posX;
        $pivotY = $pageHeight - $posY;

        $rad = deg2rad($angle);

        // Ajout manuel pour éviter que le texte sorte du cadre vers la gauche
        $correctionX = $fontSize * cos($rad);
        $correctionY = ($textWidth / 2) * sin($rad);

        $actualPosX = $pivotX + $correctionX;
        $actualPosY = $pivotY + $correctionY;

        // Empêche le texte de commencer trop proche de 0 ou en négatif
        if ($actualPosX < $fontSize) {
            $actualPosX = $fontSize;
        }

        return [
            'actualPosX' => $actualPosX,
            'actualPosY' => $actualPosY
        ];
    }
}
