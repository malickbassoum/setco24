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
                    //$pageHeight = $page->getHeight();

                    $canvas = WatermarkController::resetCanvasTransformationMatrix($page);

                    $rect = $page->getBoundary(SetaPDF_Core_PageBoundaries::CROP_BOX, false);
                    if ($rect === false) {
                        $rect = $page->getBoundary(SetaPDF_Core_PageBoundaries::MEDIA_BOX, false);
                    }

                    if ($rect instanceof SetaPDF_Core_DataStructure_Rectangle) {
                        [$llx, $lly, $urx, $ury] = $rect->toPhp();
                        $pageWidth  = $urx - $llx;
                        $pageHeight = $ury - $lly;
                    } else {
                        // fallback
                        $pageWidth  = $page->getWidth();
                        $pageHeight = $page->getHeight();
                    }

                    $draw = $canvas->draw();
                    $canvas->setStrokingColor([0, 1, 0]);
                    $draw->rect(0, 0, $pageWidth, $pageHeight);
                    $canvas->path('S');
                    $draw->rect(0, $pageHeight - 30, 30, 30);
                    $canvas->path('S');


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

        $configuration = ConfigurationModel::getByPrivilege([
            'select'    => ['value'],
            'privilege' => 'admin_parameters_watermark_attachment'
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
                $attachment = AttachmentModel::getById(['select' => [$value], 'id' => $args['attachmentId']]);
                $tmp = $attachment[$value] ?? '';
            }
            $watermarkText = str_replace("[{$value}]", $tmp, $watermarkText);
        }

        $font = $watermark['font'] ?? 'helvetica';
        $originalFontSize = $watermark['size'] ?? 8;
        $fontColor = [$watermark['color'][0], $watermark['color'][1], $watermark['color'][2]];
        $opacity = $watermark['opacity'] ?? 0.5;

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

                    $fontSize = WatermarkController::calculateResponsiveNumericValue($page, (float)$originalFontSize);
                    $opacity = $position[3] ?? 0.5;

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

                    $newPositions = WatermarkController::computeWatermarkPosition(
                        $watermarkText,
                        $font,
                        $fontSize,
                        WatermarkController::calculateResponsiveNumericValue($page, $watermark['posX']),
                        WatermarkController::calculateResponsiveNumericValue($page, $watermark['posY']),
                        $watermark['angle'],
                        $pageHeight
                    );

                    $canvas->rotate(
                        $newPositions['actualPosX'],
                        $newPositions['actualPosY'],
                        $watermark['angle']
                    ); // rotation autour du point (pivot)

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

                    $text->setTextMatrix(1, 0, 0, 1, $newPositions['actualPosX'], $newPositions['actualPosY'])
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
                $nbPages = $pdf->setSourceFile($watermarkFile);
                $pdf->setPrintHeader(false);
                for ($i = 1; $i <= $nbPages; $i++) {
                    $page = $pdf->importPage($i, 'CropBox');
                    $size = $pdf->getTemplateSize($page);
                    $pdf->AddPage($size['orientation'], $size);
                    $pdf->useImportedPage($page);
                    $pdf->SetFont($font, '', $fontSize);
                    $pdf->SetTextColor($fontColor[0], $fontColor[1], $fontColor[2]);
                    $pdf->SetAlpha((float)$opacity);
                    $pdf->StartTransform();
                    $pdf->Rotate($watermark['angle'], $watermark['posX'], $watermark['posY']);
                    $pdf->Text($watermark['posX'], $watermark['posY'], $watermarkText);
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
     * @param string             $text       The watermark text.
     * @param SetaPDF_Core_Font  $font       The font used to render the text.
     * @param float              $fontSize   The font size in points.
     * @param float              $posX       The X coordinate of the rotation pivot (user space units, from left).
     * @param float              $posY       The Y coordinate of the rotation pivot (user space units, from bottom).
     * @param float              $angle      Rotation angle in degrees (clockwise).
     * @param float              $pageHeight The total page height in points,
     *                                       used to convert from bottom‐based to top‐based coordinates.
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
        // 1) Récupère le canvas
        $canvas = $page->getCanvas();

        // 2) Sauvegarde l’état graphique
        $canvas->saveGraphicState();

        $stream = $page->getContents()->getStream();
        $offset = 0;
        $A = [1,0,0,1,0,0];

        // sauter espaces/commentaires
        if (preg_match('/\G(?:\s+|%[^\r\n]*[\r\n])*/A', $stream, $m, 0, $offset)) {
            $offset += strlen($m[0]);
        }

        $maxCm = 6;
        while ($maxCm-- > 0) {
            if (preg_match(
                '/\G([\-0-9.]+)\s+([\-0-9.]+)\s+([\-0-9.]+)\s+([\-0-9.]+)\s+([\-0-9.]+)\s+([\-0-9.]+)\s+cm\b/A',
                $stream, $m, 0, $offset
            )) {
                $M = [(float)$m[1], (float)$m[2], (float)$m[3], (float)$m[4], (float)$m[5], (float)$m[6]];
                // Pré-mult PDF : CTM := M × CTM
                $A = self::multiplyPdfMatrices($M, $A);
                $offset += strlen($m[0]);

                // sauter espaces/commentaires entre deux cm d'entête
                if (preg_match('/\G(?:\s+|%[^\r\n]*[\r\n])*/A', $stream, $m2, 0, $offset)) {
                    $offset += strlen($m2[0]);
                }
                continue;
            }
            break; // fin du bloc d'entête
        }

        // 2) Appliquer l’inverse de la composée d’entête (si ≠ identité)
        if ($A !== [1,0,0,1,0,0]) {
            if ($inv = self::invertPdfMatrix(...$A)) {
                $canvas->addCurrentTransformationMatrix($inv[0], $inv[1], $inv[2], $inv[3], $inv[4], $inv[5]);
            }
        }

        // 3) Neutraliser la rotation de page (après avoir aplati la CTM du contenu)
        self::neutralizePageRotate($page, $canvas);

        // 1) Get the visible box (CropBox if present, else MediaBox)
        $rect = $page->getBoundary(SetaPDF_Core_PageBoundaries::CROP_BOX, false);
        if ($rect === false) {
            $rect = $page->getBoundary(SetaPDF_Core_PageBoundaries::MEDIA_BOX, false);
        }

        if ($rect instanceof SetaPDF_Core_DataStructure_Rectangle) {
            // Either use getters...
            $llx = $rect->getLlx();
            $lly = $rect->getLly();
            // ...or: [$llx,$lly,$urx,$ury] = $rect->toPhp();

            // Move origin to CropBox lower-left (or MediaBox if no CropBox)
            $canvas->addCurrentTransformationMatrix(1, 0, 0, 1, -$llx, -$lly);
        }

        return $canvas;
    }

    private static function invertPdfMatrix(float $a, float $b, float $c, float $d, float $e, float $f): ?array
    {
        $det = $a * $d - $b * $c;
        if (abs($det) < 1e-12) {
            return null; // non inversible
        }

        $ia =  $d / $det;
        $ib = -$b / $det;
        $ic = -$c / $det;
        $id =  $a / $det;
        $ie = -($ia * $e + $ic * $f);
        $if = -($ib * $e + $id * $f);

        return [$ia, $ib, $ic, $id, $ie, $if];
    }

    /**
     * Compose deux matrices PDF 2D (A ∘ B) selon la convention PDF.
     * A et B sont des tableaux [a,b,c,d,e,f]
     */
    private static function multiplyPdfMatrices(array $A, array $B): array
    {
        [$a1,$b1,$c1,$d1,$e1,$f1] = $A;
        [$a2,$b2,$c2,$d2,$e2,$f2] = $B;

        $a = $a1*$a2 + $c1*$b2;
        $b = $b1*$a2 + $d1*$b2;
        $c = $a1*$c2 + $c1*$d2;
        $d = $b1*$c2 + $d1*$d2;
        $e = $a1*$e2 + $c1*$f2 + $e1;
        $f = $b1*$e2 + $d1*$f2 + $f1;

        return [$a,$b,$c,$d,$e,$f];
    }

    private static function neutralizePageRotate(SetaPDF_Core_Document_Page $page, SetaPDF_Core_Canvas $canvas): void
    {
        $rotation = $page->getRotation() % 360;
        if ($rotation < 0) $rotation += 360;

        // Dimensions dans le repère PDF
        [$w, $h] = $page->getWidthAndHeight(SetaPDF_Core_PageBoundaries::CROP_BOX, true);

        switch ($rotation) {
            case 90:
                // Inverse de R90 = [0 1 -1 0 h 0]  =>  [0 -1 1 0 0 h]
                $canvas->addCurrentTransformationMatrix(0, -1, 1, 0, 0, $h);
                break;
            case 180:
                // R180 auto-inverse
                $canvas->addCurrentTransformationMatrix(-1, 0, 0, -1, $w, $h);
                break;
            case 270:
                // Inverse de R270 = [0 -1 1 0 0 w] => [0 1 -1 0 w 0]
                $canvas->addCurrentTransformationMatrix(0, 1, -1, 0, $w, 0);
                break;
        }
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
        string $baseFormat = SetaPDF_Core_PageFormats::A4,
        string $baseOrientation = SetaPDF_Core_PageFormats::ORIENTATION_PORTRAIT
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
