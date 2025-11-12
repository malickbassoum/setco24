<?php

/**
 * Copyright Maarch since 2008 under license GPLv3.
 * See the LICENSE.txt file in the root folder for more details.
 * This file is part of Maarch software.
 *
 * /

/**
 * @brief   pdfFileNormalization Service
 * @author  dev <dev@maarch.org>
 * @ingroup core
 */

namespace MaarchCourrier\DocumentStorage\Infrastructure\Service;

use MaarchCourrier\DocumentStorage\Domain\Port\pdfFileNormalizationServiceInterface;
use SrcCore\models\CoreConfigModel;
use setasign\Fpdi\Tcpdf\Fpdi;
use setasign\Fpdi\PdfParser\StreamReader;

class PdfFileNormalizationService implements PdfFileNormalizationServiceInterface
{
    /**
     * Normalizes a PDF string using the FPDI library. It processes the PDF to correct its
     * page dimensions and adds a slight white margin to prevent visual imperfections.
     * If the FPDI library is unavailable or an error occurs, the original PDF string is returned.
     *
     * @param string $pdfBytes The binary content of the PDF as a string.
     * @param array $options Optional configuration settings, such as:
     *                       - 'box': (string) The PDF bounding box to use ('/MediaBox' or '/CropBox').
     * @return string The normalized PDF as a binary string, or the original PDF content in case of errors.
     */
    private function normalizePdfWithFpdi(string $pdfBytes, array $options = []): string
    {
        $libPath = CoreConfigModel::getFpdiPdfParserLibrary();
        if (file_exists($libPath)) {
            require_once($libPath);

            try {
                // Options
                $box = $options['box'] ?? '/MediaBox'; // '/MediaBox' (par défaut) ou '/CropBox'

                // Source depuis une string
                $src = StreamReader::createByString($pdfBytes);

                // FPDI en points
                $pdf = new Fpdi('P', 'pt');
                $pdf->SetMargins(0, 0, 0);
                $pdf->SetAutoPageBreak(false);
                $pageCount = $pdf->setSourceFile($src); // IMPORTANT: un seul setSourceFile()

                for ($i = 1; $i <= $pageCount; $i++) {
                    // Import de la page comme template (rotation gérée par FPDI)
                    $tplId = $pdf->importPage($i, $box);
                    $size  = $pdf->getTemplateSize($tplId);

                    // Orientation physique de la page de sortie (pas de /Rotate)
                    $orientation = ($size['width'] >= $size['height']) ? 'L' : 'P';
                    $pdf->AddPage($orientation, [$size['width'], $size['height']]);

                    // Fond blanc très légèrement débordant pour éviter la "hairline"
                    $pdf->SetFillColor(255, 255, 255);
                    $pdf->Rect(-1, -1, $size['width'] + 2, $size['height'] + 2, 'F');

                    // Pose du template plein cadre
                    $pdf->useTemplate($tplId, 0, 0, $size['width'], $size['height'], false);

                    // (Optionnel – alternative au fond blanc : clipping très strict)
                    // $pdf->_out('q');
                    // $pdf->_out(sprintf('0 0 %.2F %.2F re W n', $size['width'], $size['height']));
                    // $pdf->useTemplate($tplId, 0, 0, $size['width'], $size['height'], false);
                    // $pdf->_out('Q');
                }

                // Retourne le PDF normalisé (string)
                return $pdf->Output("", 'S'); // 'S' = retourne la chaîne binaire
            } catch (\Throwable $e) {
                return $pdfBytes;
            }
        }
        return $pdfBytes;
    }

    /**
     * Détecte si un PDF doit être normalisé (sans mutool).
     * True si :
     *  - au moins une page a /Rotate != 0
     *  - au moins une page a /UserUnit != 1
     *
     * Implémentation robuste :
     *  - 1 appel pdfinfo global (parse "Page rot:" et "UserUnit:")
     *  - si >1 page : 1 appel pdfinfo -f 1 -l N (parse "Page <n> rot:")
     */
    private function pdfHasTransformations(string $pdfBytes, array $options = []): bool
    {
        $pdfinfoPath = $options['pdfinfoPath'] ?? 'pdfinfo';

        // 1) Fichier temporaire
        $tmpDir = rtrim(CoreConfigModel::getTmpPath(), '/') . DIRECTORY_SEPARATOR;
        if (!is_dir($tmpDir) || !is_writable($tmpDir)) {
            return false;
        }
        $base    = 'tmp_probe_' . ($GLOBALS['id'] ?? getmypid()) . '_' . mt_rand();
        $pdfPath = $tmpDir . $base . '.pdf';
        file_put_contents($pdfPath, $pdfBytes);

        // Helper exec: environnement stable
        $run = static function (string $cmd, string $cwd): array {
            $path = getenv('PATH') ?: '/usr/local/sbin:/usr/local/bin:/usr/sbin:/usr/bin:/sbin:/bin';
            // Forcer locale neutre pour des clés "Page rot", "UserUnit" en anglais
            $prefix = 'LC_ALL=C LANG=C ';
            $full = 'cd ' . escapeshellarg($cwd) . ' && ' . $prefix .
                'PATH=' . escapeshellarg($path) . ' ' . $cmd . ' 2>&1';
            $out = [];
            $code = 0;
            exec($full, $out, $code);
            return [$code, implode("\n", $out)];
        };

        try {
            // ---- Appel global
            [$code, $out] = $run(escapeshellcmd($pdfinfoPath) . ' ' . escapeshellarg($pdfPath), $tmpDir);
            if ($code !== 0) {
                return false;
            }

            // Pages
            $pages = 0;
            if (preg_match('/^Pages:\s+(\d+)/mi', $out, $m)) {
                $pages = (int)$m[1];
            }

            // 1a) Détection /Rotate globale (certaines versions affichent la rot. de la 1re page)
            if (preg_match('/Page rot:\s*([0-9]+)/i', $out, $rm)) {
                $rot = ((int)$rm[1]) % 360;
                if ($rot !== 0) {
                    return true;
                }
            }

            // 1b) Détection UserUnit globale
            // (selon versions, "UserUnit:" peut apparaître dans la sortie globale ou non)
            if (preg_match('/UserUnit:\s*([0-9.]+)/i', $out, $um)) {
                $uu = (float)$um[1];
                if (abs($uu - 1.0) > 1e-6) {
                    return true;
                }
            }

            // Rien vu en global ? Si >1 page, refais un seul pdfinfo sur toutes les pages.
            if ($pages > 1) {
                [$c2, $out2] = $run(
                    sprintf(
                        '%s -f 1 -l %d %s',
                        escapeshellcmd($pdfinfoPath),
                        $pages,
                        escapeshellarg($pdfPath)
                    ),
                    $tmpDir
                );
                if ($c2 === 0) {
                    // Cherche "Page <n> rot: <angle>"
                    if (preg_match('/Page\s+\d+\s+rot:\s*([0-9]+)/i', $out2, $rm2)) {
                        $rot = ((int)$rm2[1]) % 360;
                        if ($rot !== 0) {
                            return true;
                        }
                    }
                    // Cherche un UserUnit non 1 (rarement imprimé par page, mais on tente)
                    if (preg_match('/UserUnit:\s*([0-9.]+)/i', $out2, $um2)) {
                        $uu = (float)$um2[1];
                        if (abs($uu - 1.0) > 1e-6) {
                            return true;
                        }
                    }
                }
            }

            // Si on arrive ici : pas de Rotate ni UserUnit anormal détecté
            return false;
        } finally {
            @unlink($pdfPath);
        }
    }

    public function normalize(string $pdfBytes): string
    {
        if ($this->pdfHasTransformations($pdfBytes)) {
            return $this->normalizePdfWithFpdi($pdfBytes);
        }
        return $pdfBytes;
    }
}
