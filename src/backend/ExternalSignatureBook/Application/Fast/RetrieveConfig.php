<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See the LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 * @brief Retrieve Config class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\ExternalSignatureBook\Application\Fast;

use MaarchCourrier\ExternalSignatureBook\Domain\ExternalSignatureBookType;
use MaarchCourrier\ExternalSignatureBook\Domain\Fast\FastParapheurConfig;
use MaarchCourrier\ExternalSignatureBook\Domain\Fast\Port\FastParapheurConfigInterface;
use MaarchCourrier\ExternalSignatureBook\Domain\Fast\Problem\FastParapheurMissingConfigProblem;
use MaarchCourrier\ExternalSignatureBook\Domain\Port\ExternalSignatureBookConfigServiceInterface;

class RetrieveConfig
{
    public function __construct(
        private readonly ExternalSignatureBookConfigServiceInterface $externalSignatureBookConfigService
    ) {
    }

    /**
     * @return FastParapheurConfigInterface
     * @throws FastParapheurMissingConfigProblem
     */
    public function get(): FastParapheurConfigInterface
    {
        $xmlConfig = $this->externalSignatureBookConfigService->getConfigById(ExternalSignatureBookType::FAST);

        $config = json_decode(json_encode($xmlConfig), true);

        $integratedWorkflow = array_key_exists(
            'integratedWorkflow',
            $config ?? []
        ) && $config['integratedWorkflow'] == 'true';

        if (!array_key_exists('workflowTypes', $config)) {
            throw new FastParapheurMissingConfigProblem('workflowTypes');
        } elseif (!array_key_exists('subscriberId', $config)) {
            throw new FastParapheurMissingConfigProblem('subscriberId');
        } elseif (!array_key_exists('url', $config)) {
            throw new FastParapheurMissingConfigProblem('url');
        } elseif (!array_key_exists('certPath', $config)) {
            throw new FastParapheurMissingConfigProblem('certPath');
        } elseif (!array_key_exists('certPass', $config)) {
            throw new FastParapheurMissingConfigProblem('certPass');
        } elseif (!array_key_exists('certType', $config)) {
            throw new FastParapheurMissingConfigProblem('certType');
        } elseif (!array_key_exists('validatedState', $config)) {
            throw new FastParapheurMissingConfigProblem('validatedState');
        } elseif (!array_key_exists('refusedState', $config)) {
            throw new FastParapheurMissingConfigProblem('refusedState');
        } elseif (!array_key_exists('optionOtp', $config)) {
            $config['optionOtp'] = 'false';
        }

        return (new FastParapheurConfig())
            ->setIsEnabled(
                $this->externalSignatureBookConfigService->getEnable() === ExternalSignatureBookType::FAST->value
            )
            ->setIntegratedWorkflow($integratedWorkflow)
            ->setSubscriberId($config['subscriberId'])
            ->setOptionOtp($config['optionOtp'] == 'true')
            ->setSignatureModes($config['signatureModes'])
            ->setWorkflowTypes($config['workflowTypes'])
            ->setUrl($config['url'])
            ->setCertPath($config['certPath'])
            ->setCertPass($config['certPass'])
            ->setCertType($config['certType'])
            ->setValidatedState($config['validatedState'] ?? '')
            ->setRefusedState($config['refusedState'] ?? '')
            ->setValidatedVisaState($config['validatedVisaState'] ?? '')
            ->setRefusedVisaState($config['refusedVisaState'] ?? '');

    }
}
