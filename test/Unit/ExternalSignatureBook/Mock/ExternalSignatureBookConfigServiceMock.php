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
    public ExternalSignatureBookType $type = ExternalSignatureBookType::IXBUS;
    public bool $doesExternalConfigFileExist = true;
    public bool $doesExternalSignatureBookConfigExist = true;
    public bool $useIxbusConfig = true;
    public bool $useGoodflagConfig = false;
    public bool $doesIxbusConfigHasInstances = true;
    public bool $useOldIxbusConfig = false;
    public string $ixbusOldXmlConfigFromFile =
        "<tokenAPI>xxxxx-xxxxx-xxxx</tokenAPI>
        <url>test.url.com</url>
        <optionSendOfficeDocument>false</optionSendOfficeDocument>";
    public string $ixbusXmlConfigFromFile =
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

    public string $goodflagXmlConfigFromFile =
        "<validityPeriod>8553600000</validityPeriod>
        <invitePeriod>86400000</invitePeriod>
        <optionOtp>true</optionOtp>";
    private string $xmlConfigFromFile = '';

    /**
     * @throws ExternalSignatureBookConfigurationFileMissingOrEmptyProblem
     */
    public function getEnable(): string
    {
        if (!$this->doesExternalConfigFileExist) {
            throw new ExternalSignatureBookConfigurationFileMissingOrEmptyProblem();
        }
        return $this->type->value;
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

        if ($this->useIxbusConfig && !$this->useOldIxbusConfig) {
            if (!$this->doesIxbusConfigHasInstances) {
                $this->ixbusXmlConfigFromFile = '';
            }
            $this->xmlConfigFromFile .= "<id>ixbus</id>" . $this->ixbusXmlConfigFromFile;
        } elseif (!$this->useIxbusConfig && $this->useOldIxbusConfig) {
            $this->xmlConfigFromFile .= "<id>ixbus</id>" . $this->ixbusOldXmlConfigFromFile;
        } elseif ($this->useIxbusConfig && $this->useOldIxbusConfig) {
            $this->xmlConfigFromFile .= "<id>ixbus</id>" . $this->ixbusOldXmlConfigFromFile;
            $this->xmlConfigFromFile .= $this->ixbusXmlConfigFromFile;
        } elseif ($this->useGoodflagConfig) {
            $this->xmlConfigFromFile .= "<id>goodflag</id>";
            $this->xmlConfigFromFile .= $this->goodflagXmlConfigFromFile;
        }

        $xml = "<?xml version=\"1.0\" encoding=\"utf-8\"?><root>$this->xmlConfigFromFile</root>";
        return new SimpleXMLElement($xml);
    }
}
