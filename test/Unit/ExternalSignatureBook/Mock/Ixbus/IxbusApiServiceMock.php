<?php

namespace MaarchCourrier\Tests\Unit\ExternalSignatureBook\Mock\Ixbus;

use MaarchCourrier\Core\Domain\CurlError;
use MaarchCourrier\Core\Domain\Port\CurlErrorInterface;
use MaarchCourrier\ExternalSignatureBook\Domain\Ixbus\Port\IxbusCommonConfigInterface;
use MaarchCourrier\ExternalSignatureBook\Domain\Port\IxbusApiServiceInterface;

class IxbusApiServiceMock implements IxbusApiServiceInterface
{
    public bool $returnErrorInGetNature = false;
    public bool $returnErrorInGetNatureById = false;
    public bool $returnErrorInGetEditorUsersFromNatureById = false;

    public function getNature(IxbusCommonConfigInterface $config): CurlErrorInterface|array
    {
        if ($this->returnErrorInGetNature) {
            return (new CurlError())
                ->setCode(400)
                ->setMessage("Error in getNature");
        }
        return [];
    }

    public function getNatureById(
        IxbusCommonConfigInterface $config,
        string $id
    ): CurlErrorInterface|array {
        if ($this->returnErrorInGetNatureById) {
            return (new CurlError())
                ->setCode(400)
                ->setMessage("Error in getNatureById");
        }
        return [];
    }

    public function getEditorUsersFromNatureById(
        IxbusCommonConfigInterface $config,
        string $id
    ): CurlErrorInterface|array {
        if ($this->returnErrorInGetEditorUsersFromNatureById) {
            return (new CurlError())
                ->setCode(400)
                ->setMessage("Error in getEditorUsersFromNatureById");
        }
        return [];
    }
}
