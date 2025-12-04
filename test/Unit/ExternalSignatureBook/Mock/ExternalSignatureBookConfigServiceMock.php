<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief External Signature Book Service Mock class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\ExternalSignatureBook\Mock;

use MaarchCourrier\ExternalSignatureBook\Domain\ExternalSignatureBookType;
use MaarchCourrier\ExternalSignatureBook\Domain\Port\ExternalSignatureBookConfigServiceInterface;
use MaarchCourrier\ExternalSignatureBook\Domain\Problem\ExternalSignatureBookConfigurationFileMissingOrEmptyProblem;
use MaarchCourrier\ExternalSignatureBook\Domain\Problem\ExternalSignatureBookFailedToGetConfigurationOfIdProblem;
use SimpleXMLElement;

class ExternalSignatureBookConfigServiceMock implements ExternalSignatureBookConfigServiceInterface
{
    public ExternalSignatureBookType $enabledType;
    public bool $doesExternalConfigFileExist = true;
    public bool $doesExternalSignatureBookConfigExist = true;
    /**
     * @var ExternalSignatureBookType $useConfig Need to be set in the test class
     */
    public ExternalSignatureBookType $useConfig;
    public bool $doesIxbusConfigHasInstances = true;
    public bool $useNewIxbusConfig = true;
    public bool $useOldIxbusConfig = false;
    public bool $useGoodflagConfig = false;
    private string $xmlConfigFromFile = '';
    public string $ixbusOldXmlConfigFromFile =
        "<tokenAPI>xxxxx-xxxxx-xxxx</tokenAPI>
        <url>test.url.com</url>
        <optionSendOfficeDocument>false</optionSendOfficeDocument>";
    public string $ixbusNewXmlConfigFromFile =
        "<instances>
            <instance>
                <id>instance-1</id>
                <label>Instance 1</label>
                <tokenAPI>xxxxx-xxxxx-xxxx</tokenAPI>
                <url>test.url.com</url>
                <optionSendOfficeDocument>false</optionSendOfficeDocument>
            </instance>
            <instance>
                <id>instance-2</id>
                <label>Instance 2</label>
                <tokenAPI>xxxxx-xxxxx-xxxx</tokenAPI>
                <url>test.url.com</url>
                <optionSendOfficeDocument>false</optionSendOfficeDocument>
            </instance>
        </instances>";
    public bool $isFastIntegrated = true;
    public string $fastIntegratedXmlConfigFromFile =
        "<id>fastParapheur</id>
        <integratedWorkflow>true</integratedWorkflow>
        <subscriberId>999</subscriberId>
        <optionOtp>false</optionOtp>
        <signatureModes>
            <mode>
                <id>visa</id>
                <label>Visa</label>
            </mode>
            <mode>
                <id>signature</id>
                <label>Signataire</label>
            </mode>
            <!-- <mode>
                <id>serverSignature</id>
                <label>Signature Serveur</label>
            </mode> -->
        </signatureModes>
        <workflowTypes>
            <type>
                <id>BUREAUTIQUE_PDF</id>
                <label>Signature PADES</label>
            </type>
            <type>
                <id>BUREAUTIQUE_XML</id>
                <label>Signature XADES détaché</label>
            </type>
            <type>
                <id>HELIOS_AVEC_TELETRANSMISSION</id>
                <label>Signature PES avec télétransmission vers la DGFIP</label>
            </type>
            <type>
                <id>HELIOS_SANS_TELETRANSMISSION</id>
                <label>Signature PES sans télétransmission</label>
            </type>
        </workflowTypes>
        <url>https://demo-parapheur.dfast.fr/parapheur-ws/rest/v1</url>
        <certPath>fast-user-depot.p12</certPath>
        <certPass></certPass>
        <certType>P12</certType>
        <validatedState>Signé</validatedState>
        <refusedState>Refusé</refusedState>
        <validatedVisaState>Visa approuvé</validatedVisaState>
        <refusedVisaState>Visa désapprouvé</refusedVisaState>";
    public string $fastNotIntegratedXmlConfigFromFile =
        "<id>fastParapheur</id>
        <integratedWorkflow>false</integratedWorkflow>
        <subscriberId>999</subscriberId>
        <url>https://demo-parapheur.dfast.fr/parapheur-ws/rest/v1</url>
        <certPath>fast-user-depot.p12</certPath>
        <certPass></certPass>
        <certType>P12</certType>
        <validatedState>Signé</validatedState>
        <refusedState>Refusé</refusedState>
        <validatedVisaState>Visa approuvé</validatedVisaState>
        <refusedVisaState>Visa désapprouvé</refusedVisaState>";

    public string $goodflagXmlConfigFromFile =
        "<validityPeriod>8553600000</validityPeriod>
        <invitePeriod>86400000</invitePeriod>
        <optionOtp>true</optionOtp>";

    /**
     * @throws ExternalSignatureBookConfigurationFileMissingOrEmptyProblem
     */
    public function getEnable(): string
    {
        if (!$this->doesExternalConfigFileExist) {
            throw new ExternalSignatureBookConfigurationFileMissingOrEmptyProblem();
        }
        return $this->enabledType?->value ?? '';
    }

    /**
     * @throws ExternalSignatureBookConfigurationFileMissingOrEmptyProblem
     * @throws ExternalSignatureBookFailedToGetConfigurationOfIdProblem
     */
    public function getConfigById(ExternalSignatureBookType $type): SimpleXMLElement
    {
        if (!$this->doesExternalConfigFileExist) {
            throw new ExternalSignatureBookConfigurationFileMissingOrEmptyProblem();
        }

        if (!$this->doesExternalSignatureBookConfigExist) {
            throw new ExternalSignatureBookFailedToGetConfigurationOfIdProblem($type->value);
        }

        $this->xmlConfigFromFile .= match ($this->useConfig) {
            ExternalSignatureBookType::IXBUS => $this->configForIxbus(),
            ExternalSignatureBookType::FAST => $this->configForFast(),
            ExternalSignatureBookType::GOODFLAG => $this->configForGoodflag(),
        };

        $xml = "<?xml version=\"1.0\" encoding=\"utf-8\"?><root>$this->xmlConfigFromFile</root>";
        return new SimpleXMLElement($xml);
    }

    private function configForIxbus(): string
    {
        $xmlConfig = '';
        if ($this->useNewIxbusConfig && !$this->useOldIxbusConfig) {
            if (!$this->doesIxbusConfigHasInstances) {
                $this->ixbusNewXmlConfigFromFile = '';
            }
            $xmlConfig = "<id>ixbus</id>" . $this->ixbusNewXmlConfigFromFile;
        } elseif (!$this->useNewIxbusConfig && $this->useOldIxbusConfig) {
            $xmlConfig = "<id>ixbus</id>" . $this->ixbusOldXmlConfigFromFile;
        } elseif ($this->useNewIxbusConfig && $this->useOldIxbusConfig) {
            $xmlConfig = "<id>ixbus</id>" . $this->ixbusOldXmlConfigFromFile;
            $xmlConfig .= $this->ixbusNewXmlConfigFromFile;
        }
        return $xmlConfig;
    }

    private function configForFast(): string
    {
        $xmlConfig = "<id>fastParapheur</id>";
        $xmlConfig .= $this->isFastIntegrated ?
            $this->fastIntegratedXmlConfigFromFile : $this->fastNotIntegratedXmlConfigFromFile;
        return $xmlConfig;
    }

    private function configForGoodflag(): string
    {
        $xmlConfig = "<id>goodflag</id>";
        $xmlConfig .= $this->goodflagXmlConfigFromFile;

        return $xmlConfig;
    }
}
