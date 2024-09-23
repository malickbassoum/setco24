<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Construct Proof File class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\SignatureBook\Application\ProofFile;

use DOMDocument;
use MaarchCourrier\Core\Domain\Attachment\Port\AttachmentInterface;
use MaarchCourrier\Core\Domain\MainResource\Port\MainResourceInterface;
use MaarchCourrier\Core\Domain\Port\EnvironmentInterface;
use MaarchCourrier\Core\Domain\Port\LangServiceInterface;
use MaarchCourrier\Core\Domain\User\Port\UserRepositoryInterface;
use MaarchCourrier\SignatureBook\Domain\Port\VisaWorkflowRepositoryInterface;
use MaarchCourrier\SignatureBook\Domain\Problem\ProofFile\ResourceInformationsEmptyProblem;
use MaarchCourrier\SignatureBook\Domain\Problem\ProofFile\WorkflowInformationsEmptyProblem;
use setasign\Fpdi\Tcpdf\Fpdi;

class ConstructProofFile
{
    public function __construct(
        private readonly VisaWorkflowRepositoryInterface $visaWorkflowRepository,
        private readonly UserRepositoryInterface $userRepository,
        private readonly EnvironmentInterface $environment,
        private readonly LangServiceInterface $langService
    ) {
    }

    public function execute(
        MainResourceInterface $mainResource,
        ?AttachmentInterface $attachment,
        array $infosProofFileApi
    ): array {
        $infosDocument = [
            'typist'       => (!empty($attachment)) ? $attachment->getTypist() : $mainResource->getTypist(),
            'creationDate' => (!empty($attachment)) ? $attachment->getCreationDate() : $mainResource->getCreationDate(),
            'chrono'       => (!empty($attachment)) ? $attachment->getChrono() : $mainResource->getChrono(),
            'title'        => (!empty($attachment)) ? $attachment->getTitle() : $mainResource->getSubject(),
            'filename'     => (!empty($attachment)) ? $attachment->getFilename() : $mainResource->getFilename(),
            'fingerprint'  => (!empty($attachment)) ? $attachment->getFingerprint() : $mainResource->getFingerprint(),
            'isAttachment' => (!empty($attachment))
        ];

        $visaWorkflow = $this->visaWorkflowRepository->getFullVisaCircuit($mainResource);

        $formatedHistory = $this->constructHistory($visaWorkflow, $infosDocument, $infosProofFileApi);
        $filenameXml = $this->makeXmlFromArray($formatedHistory, 'root');
        $filenamePdf = $this->makePdfFromArray($formatedHistory);
        //return ['encodedProofDocument' => base64_encode(file_get_contents($filenameXml)), 'format' => 'xml'];
        return ['encodedProofDocument' => base64_encode(file_get_contents($filenamePdf)), 'format' => 'pdf'];
    }

    private function constructHistory(array $visaWorkflow, array $infosDocument, array $infosProofFileApi): array
    {
        $history = [
            'resource' => [
                'type'         => ($infosDocument['isAttachment']) ? 'attachment' : 'mainDocument',
                'creator'      => $infosDocument['typist']->getFirstname(
                    ) . ' ' . $infosDocument['typist']->getLastname(),
                'creationDate' => $infosDocument['creationDate']->format('d/m/Y h:m:s'),
                'chrono'       => $infosDocument['chrono'],
                'title'        => $infosDocument['title'],
                'filename'     => $infosDocument['filename'],
                'fingerprint'  => $infosDocument['fingerprint'],
                'isAttachment' => $infosDocument['isAttachment']
            ]
        ];

        $history['workflow'] = [];
        foreach ($visaWorkflow as $visaWorkflowItem) {
            if ($visaWorkflowItem->getItemMode()->value === 'sign') {
                break;
            }
            $stepWorkflow = [];
            $itemUser = $this->userRepository->getUserById($visaWorkflowItem->getItemId());

            $stepWorkflow['user'] = [
                'firstname' => $itemUser->getFirstname(),
                'lastname'  => $itemUser->getLastname(),
                'email'  => $itemUser->getMail(),
            ];
            $stepWorkflow['role'] = $visaWorkflowItem->getItemMode()->value;
            $stepWorkflow['processDate'] = $visaWorkflowItem->getProcessDate()->format('d/m/Y h:m:s');

            $history['workflow'][] = $stepWorkflow;
        }

        foreach ($infosProofFileApi['proofContent'] as $apiHistoryItem) {
            $stepWorkflow = [];
            if ($apiHistoryItem['type'] === 'ACTION') {
                $stepWorkflow['user'] = [
                    'firstname' => $apiHistoryItem['user']['firstname'],
                    'lastname'  => $apiHistoryItem['user']['lastname'],
                    'email'  => $apiHistoryItem['user']['email'],
                ];

                $stepWorkflow['role'] = $apiHistoryItem['data']['mode'];
                $stepWorkflow['signatureMode'] = $apiHistoryItem['data']['signatureMode'];
                $stepWorkflow['processDate'] = $apiHistoryItem['date'];
                $stepWorkflow['message'] = $apiHistoryItem['message'];
                $stepWorkflow['document'] = $apiHistoryItem['document'];

                $history['workflow'][] = $stepWorkflow;
            }
        }

        return $history;
    }

    private function makeXmlFromArray(array $array, string $rootElement = "root"): string
    {
        $dom = new DOMDocument('1.0', 'UTF-8');

        $dom->preserveWhiteSpace = false; // Supprimer les espaces blancs superflus
        $dom->formatOutput = true; // Formater la sortie

        $root = $dom->appendChild($dom->createElement($rootElement));

        $this->arrayToXml($array, $root);

        $filename = $this->environment->getTmpDir() . DIRECTORY_SEPARATOR . 'maarchProofFile.xml';
        $dom->save($filename);

        return $filename;
    }

    private function arrayToXml(array $data, $xmlData): void {
        foreach($data as $key => $value) {
            if (is_numeric($key)) {
                $key = 'step';
            }
            if (is_array($value)) {
                $subnode = $xmlData->appendChild($xmlData->ownerDocument->createElement($key));
                $this->arrayToXml($value, $subnode);
            } else {
                $xmlData->appendChild($xmlData->ownerDocument->createElement($key, htmlspecialchars($value)));
            }
        }
    }

    private function makePdfFromArray(array $data): string
    {
        if (empty($data['resource'])) {
            throw new ResourceInformationsEmptyProblem();
        }

        if (empty($data['workflow'])) {
            throw new WorkflowInformationsEmptyProblem();
        }

        $lang = $this->langService->getLanguage()['lang'];

        $imagesDirectory = 'src/frontend/assets/';

        /* En-tête du fichier PDF */
        $pdf = new Fpdi('P', 'pt');
        $pdf->setPrintHeader(false);

        $pdf->AddPage();
        $dimensions = $pdf->getPageDimensions();
        $bottomHeight = $dimensions['h'] - $dimensions['bm'];
        $widthNoMargins = $dimensions['w'] - $dimensions['rm'] - $dimensions['lm'];

        $pdf->ImageSVG($imagesDirectory . 'logo.svg', $dimensions['lm'], $dimensions['tm'], 110);
        $pdf->ImageSVG($imagesDirectory . 'maarch_box.svg', $widthNoMargins - 110, $dimensions['tm'], 110);

        $widthTitleCell = $widthNoMargins * 0.25;
        $widthContentCell = $widthNoMargins * 0.75;
        $pdf->SetY(120);

        /* Informations générales du document */
        $pdf->SetFont('', 'B', 14);
        $pdf->setTextColor(19, 95, 127);
        $pdf->MultiCell(
            20,
            15,
            $pdf->Image($imagesDirectory . 'proofFile_document.png', $pdf->GetX(), $pdf->GetY(), 15, 15),
            0,
            'L',
            false,
            0,
            $dimensions['lm'] + 20,
            '',
            true,
            0,
            true
        );

        $pdf->MultiCell(
            $widthNoMargins - 20,
            15,
            ucfirst((!$data['resource']['isAttachment']) ? $lang['mainDocument'] : $lang['attachment']),
            0,
            'L',
            false,
            2,
            $dimensions['lm'] + 20,
            '',
            true,
            0,
            true
        );
        $pdf->setTextColor(0, 0, 0);

        //Objet
        $pdf->SetFont('', 'B', 9);
        $pdf->MultiCell(
            $widthTitleCell,
            15,
            $lang['subject'],
            0,
            'L',
            false,
            0,
            $dimensions['lm'],
            '',
            true,
            0,
            true
        );
        $pdf->SetFont('', '', 9);
        $pdf->MultiCell(
            $widthContentCell,
            15,
            "{$data['resource']['title']}",
            0,
            'L',
            false,
            2,
            '',
            '',
            true,
            0,
            true
        );

        //Rédacteur
        $pdf->SetFont('', 'B', 9);
        $pdf->MultiCell(
            $widthTitleCell,
            15,
            $lang['createdBy'],
            0,
            'L',
            false,
            0,
            $dimensions['lm'],
            '',
            true,
            0,
            true
        );
        $pdf->SetFont('', '', 9);
        $pdf->MultiCell(
            $widthContentCell,
            15,
            "{$data['resource']['creator']}",
            0,
            'L',
            false,
            2,
            '',
            '',
            true,
            0,
            true
        );

        //Date de création
        $pdf->SetFont('', 'B', 9);
        $pdf->MultiCell(
            $widthTitleCell,
            15,
            $lang['createdOn'],
            0,
            'L',
            false,
            0,
            $dimensions['lm'],
            '',
            true,
            0,
            true
        );
        $pdf->SetFont('', '', 9);
        $pdf->MultiCell(
            $widthContentCell,
            15,
            "{$data['resource']['creationDate']}",
            0,
            'L',
            false,
            2,
            '',
            '',
            true,
            0,
            true
        );

        //Chrono
        $pdf->SetFont('', 'B', 9);
        $pdf->MultiCell(
            $widthTitleCell,
            15,
            $lang['reference'],
            0,
            'L',
            false,
            0,
            $dimensions['lm'],
            '',
            true,
            0,
            true
        );
        $pdf->SetFont('', '', 9);
        $pdf->MultiCell(
            $widthContentCell,
            15,
            "{$data['resource']['chrono']}",
            0,
            'L',
            false,
            2,
            '',
            '',
            true,
            0,
            true
        );

        //Nom du fichier
        $pdf->SetFont('', 'B', 9);
        $pdf->MultiCell(
            $widthTitleCell,
            15,
            $lang['filename'],
            0,
            'L',
            false,
            0,
            $dimensions['lm'],
            '',
            true,
            0,
            true
        );
        $pdf->SetFont('', '', 9);
        $pdf->MultiCell(
            $widthContentCell,
            15,
            "{$data['resource']['filename']}",
            0,
            'L',
            false,
            2,
            '',
            '',
            true,
            0,
            true
        );

        //Empreinte
        $pdf->SetFont('', 'B', 9);
        $pdf->MultiCell(
            $widthTitleCell,
            15,
            $lang['fingerprint'],
            0,
            'L',
            false,
            0,
            $dimensions['lm'],
            '',
            true,
            0,
            true
        );
        $pdf->SetFont('', '', 9);
        $pdf->MultiCell(
            $widthContentCell,
            15,
            "{$data['resource']['fingerprint']}",
            0,
            'L',
            false,
            2,
            '',
            '',
            true,
            0,
            true
        );
        /**********/

        $pdf->SetY($pdf->GetY() + 10);

        $proofFileContent = $pdf->Output('', 'S');
        $filename = $this->environment->getTmpDir() . DIRECTORY_SEPARATOR . 'proofFile' . "_" . rand() . '.pdf';
        file_put_contents($filename, $proofFileContent);
        return $filename;
    }

    private function addResourceInformationsInPdf(&$pdf){

    }
}
