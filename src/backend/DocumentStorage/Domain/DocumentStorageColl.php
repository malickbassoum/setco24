<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Document Storage Coll Enum
 * @author dev@maarch.org
 */

namespace MaarchCourrier\DocumentStorage\Domain;

enum DocumentStorageColl: string
{
    case MAIN_RESOURCE = 'letterbox_coll';
    case ATTACHMENT_RESOURCE = 'attachments_coll';
    case MIGRATION = 'migration';
    case TEMPLATES = 'templates';
    case ARCHIVE_TRANSFER = 'archive_transfer_coll';
}
