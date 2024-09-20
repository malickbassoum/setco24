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
use MaarchCourrier\Core\Domain\User\Port\UserRepositoryInterface;
use MaarchCourrier\SignatureBook\Domain\Port\VisaWorkflowRepositoryInterface;

class ConstructProofFile
{
    public function __construct(
        private readonly VisaWorkflowRepositoryInterface $visaWorkflowRepository,
        private readonly UserRepositoryInterface $userRepository,
        private readonly EnvironmentInterface $environment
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
        return ['encodedProofDocument' => base64_encode(file_get_contents($filenameXml)), 'format' => 'xml'];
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
                'fingerprint'  => $infosDocument['fingerprint']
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

    private function arrayToXml($data, $xmlData) {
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

    private function makePdfFromArray(): string
    {
        $filename = '';
        return $filename;
    }
}
