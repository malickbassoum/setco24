<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Document Storage Type Enum
 * @author dev@maarch.org
 */

namespace MaarchCourrier\DocumentStorage\Domain;

enum DocumentStorageType: string
{
    case TEMPLATES = 'TEMPLATES';
    case FULLTEXT = 'FULLTEXT';
    case CONVERT = 'CONVERT';
    case MIGRATION = 'MIGRATION';
    case DOC = 'DOC';
    case TNL = 'TNL';
    case ACKNOWLEDGEMENT_RECEIPTS = 'ACKNOWLEDGEMENT_RECEIPTS';
    case ARCHIVE_TRANSFER = 'ARCHIVETRANSFER';
}
