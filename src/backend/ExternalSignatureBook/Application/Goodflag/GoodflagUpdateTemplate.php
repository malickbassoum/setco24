<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Goodflag Update Template class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\ExternalSignatureBook\Application\Goodflag;

use MaarchCourrier\Core\Domain\Configuration\Port\ConfigurationRepositoryInterface;
use MaarchCourrier\Core\Domain\Problem\ParameterStringCanNotBeEmptyProblem;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\GoodflagPrivilege;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagConfigNotFoundProblem;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagConsentPageInvalidProblem;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagSignatureProfileInvalidProblem;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagTemplateIdNotFound;

class GoodflagUpdateTemplate
{
    public function __construct(
        private readonly ConfigurationRepositoryInterface $configurationRepository,
        private readonly GoodflagGetSignatureProfiles $getSignatureProfiles,
        private readonly GoodflagGetConsentPages $getConsentPages
    ) {
    }

    /**
     * @param array $body
     * @param string $goodflagTemplateId
     * @return void
     * @throws GoodflagConfigNotFoundProblem
     * @throws GoodflagConsentPageInvalidProblem
     * @throws GoodflagSignatureProfileInvalidProblem
     * @throws GoodflagTemplateIdNotFound
     * @throws ParameterStringCanNotBeEmptyProblem
     */
    public function execute(array $body, string $goodflagTemplateId): void
    {
        if ($this->checkTemplate($body)) {
            $currentConfig = $this->configurationRepository->getByPrivilege(new GoodflagPrivilege());

            $data = $currentConfig->getValue();
            $templateFound = false;
            foreach ($data['templates'] as $idx => $template) {
                if ($template['id'] === $goodflagTemplateId) {
                    $templateFound = true;

                    $data['templates'][$idx]['label'] = $body['label'];
                    $data['templates'][$idx]['consentPageId'] = $body['consentPageId'];
                    $data['templates'][$idx]['signatureProfileId'] = $body['signatureProfileId'];
                    $data['templates'][$idx]['description'] = $body['description'] ?? '';
                    if (empty($data['templates'][$idx]['description'])) {
                        unset($data['templates'][$idx]['description']);
                    }
                    break;
                }
            }

            if (!$templateFound) {
                throw new GoodflagTemplateIdNotFound($goodflagTemplateId);
            }

            $this->configurationRepository->updateByPrivilege(new GoodflagPrivilege(), $data);
        }
    }

    /**
     * @param array $body
     * @return bool
     * @throws GoodflagConsentPageInvalidProblem
     * @throws GoodflagSignatureProfileInvalidProblem
     * @throws ParameterStringCanNotBeEmptyProblem
     * @throws GoodflagConfigNotFoundProblem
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
}
