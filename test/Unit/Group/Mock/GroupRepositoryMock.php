<?php

namespace MaarchCourrier\Tests\Unit\Group\Mock;

use MaarchCourrier\Core\Domain\Group\Port\GroupInterface;
use MaarchCourrier\Core\Domain\Group\Port\GroupRepositoryInterface;
use MaarchCourrier\Group\Domain\Group;

class GroupRepositoryMock implements GroupRepositoryInterface
{
    public array $groupInformations = [
        'group_id'  => 'TEST',
        'group_desc'=> 'Groupe de test',
        'external_id'=> '',
    ];

    public bool $groupUpdated = false;
    public function getGroupsWithoutLink(): array
    {
        $externalId = json_decode($this->groupInformations['external_id'], true);
        if (!empty($externalId['internalParapheur'])) {
            return [];
        }

        $group = (new Group())
            ->setGroupId($this->groupInformations['group_id'])
            ->setLabel($this->groupInformations['group_desc'])
            ->setExternalId($externalId);
        return [$group];
    }

    public function updateGroup(GroupInterface $group, array $values): void
    {
        $this->groupUpdated = true;
    }

    public function removeSignatureBookLink(GroupInterface $group): void
    {
        // TODO: Implement removeSignatureBookLink() method.
    }
}
