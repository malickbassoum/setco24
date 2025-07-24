<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief ListInstanceRepositoryMock class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\DiffusionList\Mock;

use MaarchCourrier\Core\Domain\DiffusionList\Mode;
use MaarchCourrier\DiffusionList\Domain\ListInstance;
use MaarchCourrier\DiffusionList\Domain\Port\ListInstanceRepositoryInterface;

class ListInstanceRepositoryMock implements ListInstanceRepositoryInterface
{
    public array $listInstances = [];
    public array $listInstancesOfUsersAndEntitiesFromDistributionToServicesInCopy = [];
    /**
     * @param array $args
     * @return array
     */
    public function getListInstanceCircuit(array $args): array
    {
        return $args;
    }

    /**
     * @param ListInstance $listInstance
     * @param array $set
     * @return void
     */
    public function updateListInstance(ListInstance $listInstance, array $set): void
    {
        // TODO: Implement updateListInstance() method.
    }

    /**
     * @param int $resId
     * @return ListInstance
     */
    public function getNextInCircuit(int $resId): ListInstance
    {
        // TODO: Implement getNextInCircuit() method.
        return $resId;
    }

    public function getListInstanceByResIdAndType(array $args): array
    {
        $listInstances = [];

        foreach ($this->listInstances as $datum) {
            $listInstances[] = (new ListInstance())
                ->setListInstanceId($datum['listinstance_id'])
                ->setItemId($datum['item_id'])
                ->setItemType($datum['item_type'])
                ->setItemMode($datum['item_mode'] == 'dest' ? Mode::DEST : Mode::COPY)
                ->setProcessDate($datum['process_date'])
                ->setSequence($datum['sequence'])
                ->setResId($datum['res_id']);
        }

        return $listInstances;
    }

    public function replaceListInstanceByResIdAndType(int $resId, string $type, array $listInstances): void
    {
        $this->listInstances = [];

        foreach ($listInstances as $listInstance) {
            $this->listInstances[] = [
                'item_id'         => $listInstance->getItemId(),
                'item_type'       => $listInstance->getItemType(),
                'item_mode'       => $listInstance->getItemMode()->value,
                'sequence'        => $listInstance->getSequence(),
                'res_id'          => $listInstance->getResId(),
                'added_by_user'   => 13,
                'entity_id'       => 'difflist_type',
                'process_date'    => null
            ];
        }
    }

    public function getUsersInDestFromDistributionToServices(): array
    {
        return array_map(
            function($datum) {
                return (new ListInstance())
                    ->setListInstanceId($datum['listinstance_id'])
                    ->setItemId($datum['item_id'])
                    ->setItemType($datum['item_type'])
                    ->setItemMode($datum['item_mode'] == 'dest' ? Mode::DEST : Mode::COPY)
                    ->setProcessDate($datum['process_date'])
                    ->setSequence($datum['sequence'])
                    ->setResId($datum['res_id']);
            },
            $this->listInstances
        );
    }

    public function getUsersInCopyFromDistributionToServices(): array
    {
        return array_map(
            function($datum) {
                return (new ListInstance())
                    ->setListInstanceId($datum['listinstance_id'])
                    ->setItemId($datum['item_id'])
                    ->setItemType($datum['item_type'])
                    ->setItemMode($datum['item_mode'] == 'dest' ? Mode::DEST : Mode::COPY)
                    ->setProcessDate($datum['process_date'])
                    ->setSequence($datum['sequence'])
                    ->setResId($datum['res_id']);
            },
            $this->listInstances
        );
    }

    public function getEntitiesInCopyFromDistributionToServices(): array
    {
        return array_map(
            function($datum) {
                return (new ListInstance())
                    ->setListInstanceId($datum['listinstance_id'])
                    ->setItemId($datum['item_id'])
                    ->setItemType($datum['item_type'])
                    ->setItemMode($datum['item_mode'] == 'dest' ? Mode::DEST : Mode::COPY)
                    ->setProcessDate($datum['process_date'])
                    ->setSequence($datum['sequence'])
                    ->setResId($datum['res_id']);
            },
            $this->listInstances
        );
    }
}
