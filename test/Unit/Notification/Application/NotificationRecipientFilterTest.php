<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Notification Recipient Filter Test
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\Notification\Application;

use MaarchCourrier\Basket\Domain\Basket;
use MaarchCourrier\Core\Domain\Basket\Port\BasketInterface;
use MaarchCourrier\Core\Domain\Group\Port\GroupInterface;
use MaarchCourrier\Core\Domain\Notification\Port\NotificationInterface;
use MaarchCourrier\Core\Domain\User\Port\UserInterface;
use MaarchCourrier\Group\Domain\Group;
use MaarchCourrier\Notification\Application\NotificationRecipientFilter;
use MaarchCourrier\Notification\Domain\Notification;
use MaarchCourrier\Tests\Unit\DiffusionList\Mock\ListInstanceRepositoryMock;
use MaarchCourrier\Tests\Unit\Entity\Mock\EntityRepositoryMock;
use MaarchCourrier\Tests\Unit\User\Mock\UserRepositoryMock;
use MaarchCourrier\User\Domain\User;
use PHPUnit\Framework\TestCase;

class NotificationRecipientFilterTest extends TestCase
{
    private UserRepositoryMock $userRepositoryMock;
    private EntityRepositoryMock $entityRepositoryMock;
    private ListInstanceRepositoryMock $listInstanceRepositoryMock;
    private NotificationRecipientFilter $notificationRecipientFilter;

    protected function setUp(): void
    {
        $this->userRepositoryMock = new UserRepositoryMock();
        $this->entityRepositoryMock = new EntityRepositoryMock();
        $this->listInstanceRepositoryMock = new ListInstanceRepositoryMock();
        $this->notificationRecipientFilter = new NotificationRecipientFilter(
            $this->userRepositoryMock,
            $this->entityRepositoryMock,
            $this->listInstanceRepositoryMock
        );
    }

    private function notification(string $type, array $properties): NotificationInterface
    {
        return (new Notification())
            ->setDiffusionType($type)
            ->setDiffusionProperties($properties);
    }

    private function group(string $groupId): GroupInterface
    {
        return (new Group())->setGroupId($groupId);
    }

    private function basket(string $basketId): BasketInterface
    {
        return (new Basket())->setBasketId($basketId);
    }

    private function user(int $id): UserInterface
    {
        return (new User())->setId($id);
    }

    public function testGroupTypeFiltersOutWhenGroupNotAllowed(): void
    {
        $notification = $this->notification(type: 'group', properties: ['RESPONSABLE']);
        $group        = $this->group(groupId: 'AGENT');
        $basket       = $this->basket(basketId: 'AnyBasket');

        $users = [$this->user(1), $this->user(2)];

        $result = $this->notificationRecipientFilter->filterRecipients($notification, $group, $basket, $users);

        $this->assertSame([], $result);
    }

    public function testGroupTypeKeepsUsersWhenGroupAllowed(): void
    {
        $notification = $this->notification(type: 'group', properties: ['RESPONSABLE']);
        $group        = $this->group(groupId: 'RESPONSABLE');
        $basket       = $this->basket(basketId: 'AnyBasket');

        $users = [$this->user(1), $this->user(2)];

        $result = $this->notificationRecipientFilter->filterRecipients($notification, $group, $basket, $users);

        $this->assertCount(2, $result);
        $this->assertSame([1, 2], array_map(fn(UserInterface $u) => $u->getId(), $result));
    }

    public function testEntityTypeIntersectsUsersWithEntities(): void
    {
        $notification = $this->notification(type: 'entity', properties: ['PJS', 'VILLE']);
        $group        = $this->group(groupId: 'AGENT');
        $basket       = $this->basket(basketId: 'AnyBasket');

        $u1 = $this->user(1); // in entities
        $u2 = $this->user(2); // NOT in entities
        $users = [$u1, $u2];

        $this->userRepositoryMock->userArray = [['id' => 1]];

        $result = $this->notificationRecipientFilter->filterRecipients($notification, $group, $basket, $users);

        $this->assertSame([1], array_map(fn(UserInterface $u) => $u->getId(), $result));
    }

    public function testDestUserTypeFiltersOnlyDestListUsers(): void
    {
        $notification = $this->notification(type: 'dest_user', properties: []);
        $group        = $this->group(groupId: 'AGENT');
        $basket       = $this->basket(basketId: 'AnyBasket');

        $u1 = $this->user(10); // in Listinstance
        $u2 = $this->user(12); // NOT in Listinstance
        $users = [$u1, $u2];

        $this->listInstanceRepositoryMock->listInstances = [
            [
                'listinstance_id' => 1,
                'item_id'         => 10,
                'item_type'       => 'user_id',
                'item_mode'       => 'dest',
                'sequence'        => 0,
                'res_id'          => 100,
                'added_by_user'   => 13,
                'entity_id'       => 'difflist_type',
                'process_date'    => null
            ]
        ];
        $this->listInstanceRepositoryMock->getUsersInDestFromDistributionToServices();

        $result = $this->notificationRecipientFilter->filterRecipients($notification, $group, $basket, $users);

        $this->assertSame([10], array_map(fn(UserInterface $u) => $u->getId(), $result));
    }

    public function testCopyListTypeSkipsIfNotCopyBasket(): void
    {
        $notification = $this->notification(type: 'copy_list', properties: []);
        $group        = $this->group(groupId: 'G1');
        $basket       = $this->basket(basketId: 'SomeOtherBasket');

        $u1 = $this->user(1);
        $result = $this->notificationRecipientFilter->filterRecipients($notification, $group, $basket, [$u1]);

        $this->assertSame([], $result);
    }

    public function basketIdOfOldAndNewCopyBasketProvider(): array
    {
        return [
            'old basket id' => ['basketId' => 'CopyMailBasket'],
            'new basket id' => ['basketId' => 'Basket_Copie']
        ];
    }

    /**
     * @dataProvider basketIdOfOldAndNewCopyBasketProvider
     */
    public function testCopyListTypeIncludesUsersDirectlyOrViaEntities(string $basketId): void
    {
        $notification = $this->notification(type: 'copy_list', properties: []);
        $group        = $this->group(groupId: 'G1');
        $basket       = $this->basket(basketId: $basketId);

        $u1 = $this->user(10); // direct user match
        $u2 = $this->user(20); // via entity match
        $u3 = $this->user(30); // not matched
        $users = [$u1, $u2, $u3];

        $this->listInstanceRepositoryMock->listInstances = [
            [
                'listinstance_id' => 1,
                'item_id'         => 10,
                'item_type'       => 'user_id',
                'item_mode'       => 'cc',
                'sequence'        => 0,
                'res_id'          => 100,
                'added_by_user'   => 13,
                'entity_id'       => 'difflist_type',
                'process_date'    => null
            ],
            [
                'listinstance_id' => 1,
                'item_id'         => 6, //PJS
                'item_type'       => 'entity_id',
                'item_mode'       => 'cc',
                'sequence'        => 0,
                'res_id'          => 100,
                'added_by_user'   => 13,
                'entity_id'       => 'difflist_type',
                'process_date'    => null
            ]
        ];

        $this->entityRepositoryMock->entitiesFromUserArray = [
            20 => [
                'id' => 6,
                'entity_id' => 'PJS',
                'entity_label' => 'test',
                'short_label'  => 'test entity',
                'entity_type'  => 'test',
                'enabled'      => 'true'
            ]
        ];

        $result = $this->notificationRecipientFilter->filterRecipients($notification, $group, $basket, $users);

        $this->assertSame([10, 20], array_map(fn(UserInterface $u) => $u->getId(), $result));
    }

    public function testUserTypeFiltersByExplicitUserIds(): void
    {
        $notification = $this->notification(type: 'user', properties: [2, 4]);
        $group        = $this->group(groupId: 'G1');
        $basket       = $this->basket(basketId: 'B1');

        $u1 = $this->user(1);
        $u2 = $this->user(2);
        $u3 = $this->user(3);
        $users = [$u1, $u2, $u3];

        $result = $this->notificationRecipientFilter->filterRecipients($notification, $group, $basket, $users);

        self::assertSame([2], array_map(fn(UserInterface $u) => $u->getId(), $result));
    }

    public function testOtherTypeFiltersExpectTheSameInputAsOutput(): void
    {
        $notification = $this->notification(type: 'other', properties: [99, 100]);
        $group        = $this->group(groupId: 'G1');
        $basket       = $this->basket(basketId: 'B1');

        $u1 = $this->user(1);
        $u2 = $this->user(2);
        $u3 = $this->user(3);
        $users = [$u1, $u2, $u3];

        $result = $this->notificationRecipientFilter->filterRecipients($notification, $group, $basket, $users);

        self::assertSame([1, 2, 3], array_map(fn(UserInterface $u) => $u->getId(), $result));
    }
}