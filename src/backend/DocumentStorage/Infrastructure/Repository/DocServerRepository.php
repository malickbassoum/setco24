<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Doc Server Repository Interface
 * @author dev@maarch.org
 */

namespace MaarchCourrier\DocumentStorage\Infrastructure\Repository;

use Docserver\models\DocserverModel;
use Exception;
use MaarchCourrier\DocumentStorage\Domain\DocServer;
use MaarchCourrier\DocumentStorage\Domain\DocumentStorageColl;
use MaarchCourrier\DocumentStorage\Domain\DocumentStorageType;
use MaarchCourrier\DocumentStorage\Domain\Port\DocServerRepositoryInterface;

class DocServerRepository implements DocServerRepositoryInterface
{

    /**
     * @throws Exception
     */
    public function getById(string $docServerId): ?DocServer
    {
        if (empty($docServerId)) {
            return null;
        }

        $docserver = DocserverModel::getByDocserverId(['docserverId' => $docServerId, 'select' => ['*']]);

        if (empty($docserver)) {
            return null;
        }

        return (new DocServer())
            ->setId($docserver['id'])
            ->setDocserverId($docserver['docserver_id'])
            ->setType(DocumentStorageType::from($docserver['docserver_type_id']))
            ->setPathTemplate($docserver['path_template'])
            ->setColl(DocumentStorageColl::from($docserver['coll_id']))
            ->setIsEncrypted($docserver['is_encrypted']);
    }
}
