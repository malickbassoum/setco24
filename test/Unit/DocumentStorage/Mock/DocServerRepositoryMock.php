<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief DocServer Repository Mock
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\DocumentStorage\Mock;

use DateTimeImmutable;
use MaarchCourrier\DocumentStorage\Domain\DocServer;
use MaarchCourrier\DocumentStorage\Domain\DocServerType;
use MaarchCourrier\DocumentStorage\Domain\Port\DocServerRepositoryInterface;
use MaarchCourrier\DocumentStorage\Domain\Port\DocServerTypeRepositoryInterface;
use MaarchCourrier\DocumentStorage\Domain\Problem\DocServerTypeDoesNotExistProblem;

class DocServerRepositoryMock implements DocServerRepositoryInterface
{
    public bool $isDocServerFound = true;

    public function __construct(private readonly DocServerTypeRepositoryInterface $docServerTypeRepository)
    {
    }

    /**
     * @throws DocServerTypeDoesNotExistProblem
     */
    public function getByStorageZoneId(string $docServerId): ?DocServer
    {
        if (!$this->isDocServerFound) {
            return null;
        }

        $docServerType = $this->docServerTypeRepository->getById('DOCSERVER_TYPE_ID');
        if ($docServerType == null) {
            throw new DocServerTypeDoesNotExistProblem('DOCSERVER_TYPE_ID');
        }

        return (new DocServer())
            ->setId(1)
            ->setDocserverId($docServerId)
            ->setDocserverType($docServerType)
            ->setDeviceLabel('DEVICE LABEL')
            ->setIsReadonly('Y')
            ->setSizeLimitNumber(10000)
            ->setActualSizeNumber(0)
            ->setPathTemplate('DOCSERVER_FOLDER_PATH/')
            ->setCreationDate(new DateTimeImmutable())
            ->setCollId('letterbox_coll')
            ->setIsEncrypted(false);
    }
}
