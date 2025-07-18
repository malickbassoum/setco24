<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Goodflag Create Template class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\ExternalSignatureBook\Application\Goodflag;

use MaarchCourrier\Core\Domain\Configuration\Port\ConfigurationRepositoryInterface;
use MaarchCourrier\Core\Domain\Problem\ParameterStringCanNotBeEmptyProblem;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\GoodflagPrivilege;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagConfigNotFoundProblem;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagConsentPageInvalidProblem;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagSignatureProfileInvalidProblem;

class GoodflagCreateTemplate
{
    public function __construct(
        private readonly ConfigurationRepositoryInterface $configurationRepository,
        private readonly GoodflagGetSignatureProfiles $getSignatureProfiles,
        private readonly GoodflagGetConsentPages $getConsentPages
    ) {
    }

    /**
     * @param array $body
     * @return void
     * @throws GoodflagConfigNotFoundProblem
     * @throws GoodflagConsentPageInvalidProblem
     * @throws GoodflagSignatureProfileInvalidProblem
     * @throws ParameterStringCanNotBeEmptyProblem
     */
    public function execute(array $body): void
    {
        if ($this->checkTemplate($body)) {
            $currentConfig = $this->configurationRepository->getByPrivilege(new GoodflagPrivilege());

            $data = $currentConfig->getValue();
            $data['templates'][] = [
                'id'                 => $this->generateGoodflagTemplateId(
                    $body['label'],
                    $body['consentPageId'],
                    $body['signatureProfileId']
                ),
                'label'              => $body['label'],
                'description'        => $body['description'] ?? '',
                'consentPageId'      => $body['consentPageId'],
                'signatureProfileId' => $body['signatureProfileId']
            ];
            $this->configurationRepository->updateByPrivilege(new GoodflagPrivilege(), $data);
        }
    }

    /**
     * @param array $body
     * @return bool
     * @throws GoodflagConfigNotFoundProblem
     * @throws GoodflagConsentPageInvalidProblem
     * @throws GoodflagSignatureProfileInvalidProblem
     * @throws ParameterStringCanNotBeEmptyProblem
     */
    private function checkTemplate(array $body): bool
    {
        if (empty($body['label']) || !is_string($body['label'])) {
            throw new ParameterStringCanNotBeEmptyProblem('label');
        }

        if (empty($body['consentPageId']) || !is_string($body['consentPageId'])) {
            throw new ParameterStringCanNotBeEmptyProblem('consentPageId');
        }

        if (empty($body['signatureProfileId']) || !is_string($body['signatureProfileId'])) {
            throw new ParameterStringCanNotBeEmptyProblem('signatureProfileId');
        }

        if (!empty($body['description']) && !is_string($body['description'])) {
            throw new ParameterStringCanNotBeEmptyProblem('description');
        }

        $consentPages = $this->getConsentPages->execute();
        $consentPageIdValid = false;
        foreach ($consentPages as $consentPage) {
            if ($consentPage['id'] === $body['consentPageId']) {
                $consentPageIdValid = true;
                break;
            }
        }
        if (!$consentPageIdValid) {
            throw new GoodflagConsentPageInvalidProblem($body['consentPageId']);
        }

        $signatureProfiles = $this->getSignatureProfiles->execute();
        $signatureProfileIdValid = false;
        foreach ($signatureProfiles as $signatureProfile) {
            if ($signatureProfile['id'] === $body['signatureProfileId']) {
                $signatureProfileIdValid = true;
                break;
            }
        }
        if (!$signatureProfileIdValid) {
            throw new GoodflagSignatureProfileInvalidProblem($body['signatureProfileId']);
        }

        return true;
    }

    private function generateGoodflagTemplateId(
        string $label,
        string $consentPageId,
        string $signatureProfileId
    ): string
    {
        // Normaliser le label (garder seulement les premiers mots)
        $normalizedLabel = strtolower(preg_replace('/[^a-zA-Z0-9]/', '_', $label));
        $shortLabel = substr($normalizedLabel, 0, 20); // Limiter la longueur

        // Créer un hash des IDs avec SHA-256
        $hash = substr(hash('sha256', $consentPageId . $signatureProfileId), 0, 8);

        // Ajouter un timestamp pour l'unicité
        $timestamp = date('YmdHis');

        return $shortLabel . '_' . $hash . '_' . $timestamp;
    }
}
