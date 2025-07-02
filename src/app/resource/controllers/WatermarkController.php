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
use SetaPDF_Core_Canvas;
use SetaPDF_Core_Document;
use SetaPDF_Core_Document_Page;
use SetaPDF_Core_Document_Page_Contents;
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
use SetaPDF_Core_PageBoundaries;
use SetaPDF_Core_PageFormats;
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
                    $pageHeight = $page->getHeight();
                    $canvas = WatermarkController::resetCanvasTransformationMatrix($page);

                    $font = $watermark['font'] ?? 'helvetica';
                    $originalFontSize = $watermark['size'] ?? 8;
                    $fontSize = WatermarkController::calculateResponsiveNumericValue($page, $originalFontSize);
                    $fontColor = [$watermark['color'][0], $watermark['color'][1], $watermark['color'][2]];
                    $opacity = $watermark['opacity'] ?? 0.5;

                    // Définir les options de police et de couleur pour le texte du filigrane
                    $font = match ($font) {
                        'courier' => SetaPDF_Core_Font_Standard_Courier::create($document),
                        'courierB' => SetaPDF_Core_Font_Standard_CourierBold::create($document),
                        'courierBI' => SetaPDF_Core_Font_Standard_CourierBoldOblique::create($document),
                        'courierI' => SetaPDF_Core_Font_Standard_CourierOblique::create($document),
                        'helvetica' => SetaPDF_Core_Font_Standard_Helvetica::create($document),
                        'helveticaB' => SetaPDF_Core_Font_Standard_HelveticaBold::create($document),
                        'helveticaBI' => SetaPDF_Core_Font_Standard_HelveticaBoldOblique::create($document),
                        'helveticaI' => SetaPDF_Core_Font_Standard_HelveticaOblique::create($document),
                        'symbol' => SetaPDF_Core_Font_Standard_Symbol::create($document),
                        'timesB' => SetaPDF_Core_Font_Standard_TimesBold::create($document),
                        'timesBI' => SetaPDF_Core_Font_Standard_TimesBoldItalic::create($document),
                        'timesI' => SetaPDF_Core_Font_Standard_TimesItalic::create($document),
                        'times' => SetaPDF_Core_Font_Standard_TimesRoman::create($document),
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
                        WatermarkController::calculateResponsiveNumericValue($page, $watermark['posX']),
                        WatermarkController::calculateResponsiveNumericValue($page, $watermark['posY']),
                        $watermark['angle'],
                        $pageHeight
                    );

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

                    $canvas->restoreGraphicState(); // return the initial canvas state for the PDF page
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
                    $pageHeight = $page->getHeight();
                    $canvas = WatermarkController::resetCanvasTransformationMatrix($page);

                    $fontFamily = $font[0] ?? 'helvetica';
                    $originalFontSize = $font[1] ?? 8;
                    $fontSize = WatermarkController::calculateResponsiveNumericValue($page, $originalFontSize);
                    $opacity = $position[3] ?? 0.5;

                    // Définir les options de police et de couleur pour le texte du filigrane
                    $fontObject = match ($fontFamily) {
                        'courier' => SetaPDF_Core_Font_Standard_Courier::create($document),
                        'courierB' => SetaPDF_Core_Font_Standard_CourierBold::create($document),
                        'courierBI' => SetaPDF_Core_Font_Standard_CourierBoldOblique::create($document),
                        'courierI' => SetaPDF_Core_Font_Standard_CourierOblique::create($document),
                        'helvetica' => SetaPDF_Core_Font_Standard_Helvetica::create($document),
                        'helveticaB' => SetaPDF_Core_Font_Standard_HelveticaBold::create($document),
                        'helveticaBI' => SetaPDF_Core_Font_Standard_HelveticaBoldOblique::create($document),
                        'helveticaI' => SetaPDF_Core_Font_Standard_HelveticaOblique::create($document),
                        'symbol' => SetaPDF_Core_Font_Standard_Symbol::create($document),
                        'timesB' => SetaPDF_Core_Font_Standard_TimesBold::create($document),
                        'timesBI' => SetaPDF_Core_Font_Standard_TimesBoldItalic::create($document),
                        'timesI' => SetaPDF_Core_Font_Standard_TimesItalic::create($document),
                        'times' => SetaPDF_Core_Font_Standard_TimesRoman::create($document),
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
                        $fontObject,
                        $fontSize,
                        WatermarkController::calculateResponsiveNumericValue($page, $position[0]),
                        WatermarkController::calculateResponsiveNumericValue($page, $position[1]),
                        $position[2],
                        $pageHeight
                    );

                    $canvas->rotate(
                        $newPositions['actualPosX'],
                        $newPositions['actualPosY'],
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

                    $text->setTextMatrix(1, 0, 0, 1, $newPositions['actualPosX'], $newPositions['actualPosY'])
                        ->showText($fontObject->getCharCodes($watermarkText, 'UTF-8'))
                        ->end();

                    $canvas->restoreGraphicState(); // return the initial canvas state for the PDF page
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

    /**
     * Compute the absolute position for a rotated watermark text.
     *
     * Calculates the corrected X and Y coordinates so that a watermark string,
     * when rotated by a given angle around a pivot point, will remain within
     * the visible page bounds and not be clipped on the left edge.
     *
     * @param string                  $text       The watermark text.
     * @param SetaPDF_Core_Font       $font       The font used to render the text.
     * @param float                   $fontSize   The font size in points.
     * @param float                   $posX       The X coordinate of the rotation pivot (user space units, from left).
     * @param float                   $posY       The Y coordinate of the rotation pivot (user space units, from bottom).
     * @param float                   $angle      Rotation angle in degrees (clockwise).
     * @param float                   $pageHeight The total page height in points,
     *                                            used to convert from bottom‐based to top‐based coordinates.
     *
     * @return float[] An associative array with:
     *                 - 'actualPosX' => float, The corrected X coordinate for text placement.
     *                 - 'actualPosY' => float, The corrected Y coordinate for text placement.
     */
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

    /**
     * Acquire the page canvas, neutralizes its current transformation matrix (CTM),
     * and handles any detected Y-axis inversion in the page’s content stream.
     *
     * This method:
     * 1. Retrieves the canvas from the given page.
     * 2. Saves the current graphic state (saveGraphicState).
     * 3. Resets the CTM to the identity matrix (via addCurrentTransformationMatrix(1, 0, 0, 1, 0, 0)).
     * 4. Scans all "cm" operators in the page content to detect a flipped Y-axis
     *    and applies a translate+scale inversion if needed.
     *
     * @param SetaPDF_Core_Document_Page $page The PDF page whose canvas and CTM should be reset.
     * @return SetaPDF_Core_Canvas             The canvas instance with CTM neutralized and Y-axis corrected.
     */
    private static function resetCanvasTransformationMatrix(
        SetaPDF_Core_Document_Page $page
    ): SetaPDF_Core_Canvas {
        // 1) Get the page canvas
        $canvas = $page->getCanvas();

        // 2) Save the global graphic state
        $canvas->saveGraphicState();

        // 3) Reset the transformation matrix to identity ("1 0 0 1 0 0 cm")
        $canvas = $canvas->addCurrentTransformationMatrix(1, 0, 0, 1, 0, 0);

        // 4) Handle potential Y-axis inversion
        $contents = $page->getContents()->getStream();
        preg_match_all(
            '/([\d\.\-]+)\s+([\d\.\-]+)\s+([\d\.\-]+)\s+([\d\.\-]+)\s+([\d\.\-]+)\s+([\d\.\-]+)\s+cm/',
            $contents,
            $matches
        );
        foreach ($matches[0] as $key => $matrix) {
            $d = (float)$matches[4][$key];
            if ($d < 0) { // Y-axis inverted
                $canvas->translate(0, 842);
                $canvas->scale(1, -1);
            }
            break;
        }

        return $canvas;
    }

    /**
     * Calculate a responsive numeric value scaled to the current page dimensions.
     *
     *  Scales an original numeric value—designed for a reference (base) page format—to the
     *  actual width and height of the given page, ensuring the value adapts proportionally
     *  without exceeding either dimension.
     *
     * @param SetaPDF_Core_Document_Page    $page             The page whose size will be used for scaling.
     * @param float                         $originalValue    The numeric value intended for the base format.
     * @param string                        $baseFormat       A page format constant
     *                                                        (e.g. SetaPDF_Core_PageFormats::A4). Defaults to A4.
     * @param string                        $baseOrientation  (Optional) One of
     *                                                        SetaPDF_Core_PageFormats::ORIENTATION_PORTRAIT
     *                                                        or SetaPDF_Core_PageFormats::ORIENTATION_LANDSCAPE.
     *                                                        Defaults to portrait.
     *
     * @return float The computed font size in points, scaled to the page.
     *
     * @throws Exception If the specified base format or orientation is invalid.
     */
    private static function calculateResponsiveNumericValue(
        SetaPDF_Core_Document_Page $page,
        float $originalValue,
        string $baseFormat        = SetaPDF_Core_PageFormats::A4,
        string $baseOrientation   = SetaPDF_Core_PageFormats::ORIENTATION_PORTRAIT
    ): float {
        // 1) Get the current page size (width, height) in user‐space units
        list($pageWidth, $pageHeight) = $page->getWidthAndHeight(
            SetaPDF_Core_PageBoundaries::CROP_BOX,
            true
        );

        // 2) Resolve the base format into [width, height]
        $baseSize = SetaPDF_Core_PageFormats::getFormat(
            $baseFormat,
            $baseOrientation
        );
        list($baseWidth, $baseHeight) = $baseSize;

        // 3) Compute a uniform scale factor so the text never overflows either dimension
        $scale = min($pageWidth / $baseWidth, $pageHeight / $baseHeight);

        // 4) Return the scaled font size
        return $originalValue * $scale;
    }
}
