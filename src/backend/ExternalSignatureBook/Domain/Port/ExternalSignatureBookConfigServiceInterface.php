<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief External Signature Book Service Interface class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\ExternalSignatureBook\Domain\Port;

use SimpleXMLElement;

interface ExternalSignatureBookConfigServiceInterface
{
    public function getConfigById(string $id): SimpleXMLElement;
}
