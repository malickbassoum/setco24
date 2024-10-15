<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief External Signature Book Service class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\ExternalSignatureBook\Infrastructure;

use MaarchCourrier\ExternalSignatureBook\Domain\Port\ExternalSignatureBookServiceInterface;
use MaarchCourrier\ExternalSignatureBook\Domain\Problem\ExternalSignatureBookConfigurationFileMissingOrEmptyProblem;
use MaarchCourrier\ExternalSignatureBook\Domain\Problem\ExternalSignatureBookFailedToGetConfigurationOfIdProblem;
use SimpleXMLElement;
use SrcCore\models\CoreConfigModel;

class ExternalSignatureBookService implements ExternalSignatureBookServiceInterface
{

    /**
     * @throws ExternalSignatureBookConfigurationFileMissingOrEmptyProblem
     * @throws ExternalSignatureBookFailedToGetConfigurationOfIdProblem
     */
    public function getConfigById(string $id): SimpleXMLElement
    {
        $loadedXml = CoreConfigModel::getXmlLoaded(['path' => 'modules/visa/xml/remoteSignatoryBooks.xml']);
        if (empty($loadedXml)) {
            throw new ExternalSignatureBookConfigurationFileMissingOrEmptyProblem();
        }

        $xmlElement = $loadedXml->xpath(`//signatoryBook[id=\'$id\']`);
        if (empty($xmlElement)) {
            throw new ExternalSignatureBookFailedToGetConfigurationOfIdProblem($id);
        }

        return $xmlElement[0];
    }
}
