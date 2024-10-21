<?php

namespace MaarchCourrier\Tests\Unit\ExternalSignatureBook\Mock\Ixbus;

use MaarchCourrier\Core\Domain\CurlError;
use MaarchCourrier\Core\Domain\Port\CurlErrorInterface;
use MaarchCourrier\ExternalSignatureBook\Domain\Ixbus\Port\IxbusCommonConfigInterface;
use MaarchCourrier\ExternalSignatureBook\Domain\Port\IxbusApiServiceInterface;

class IxbusApiServiceMock implements IxbusApiServiceInterface
{
    public bool $returnErrorInGetNatures = false;
    public bool $returnErrorInGetNatureById = false;
    public bool $returnErrorInGetEditorUsersFromNatureById = false;

    public function getNatures(IxbusCommonConfigInterface $config): CurlErrorInterface|array
    {
        if ($this->returnErrorInGetNatures) {
            return (new CurlError())
                ->setCode(400)
                ->setMessage("Error in getNature");
        }
        return [
            ['identifiant' => 'A6FED2999', 'nom' => 'Test 1'],
            ['identifiant' => 'A6FED2888', 'nom' => 'Test 2']
        ];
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
        return [
            [
                'label'   => 'Test Nature Label 1',
                'etapes'  => [],
                'options' => []
            ],
            [
                'label'   => 'Test Nature Label 2',
                'etapes'  => [],
                'options' => []
            ]
        ];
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
        return [
            ['id' => 1, 'label' => 'User 1'],
            ['id' => 2, 'label' => 'User 2'],
        ];
    }
}
