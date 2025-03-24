<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Get Users From Group In Signatory Book Test
 * @author dev@maarch.org
 */

namespace Unit\SignatureBook\Application\Group;

use MaarchCourrier\Tests\Unit\SignatureBook\Mock\Group\MaarchParapheurGroupServiceMock;
use MaarchCourrier\SignatureBook\Application\Group\GetUsersFromGroupInSignatoryBook;
use MaarchCourrier\Tests\Unit\SignatureBook\Mock\Action\SignatureServiceJsonConfigLoaderMock;
use MaarchCourrier\Group\Domain\Group;
use PHPUnit\Framework\TestCase;
use MaarchCourrier\SignatureBook\Domain\Problem\SignatureBookNoConfigFoundProblem;
use MaarchCourrier\SignatureBook\Domain\Problem\GroupExternalIdNotFoundProblem;
use MaarchCourrier\SignatureBook\Domain\Problem\UserInfoRetrievalFailedProblem;

class GetUsersFromGroupInSignatoryBookTest extends TestCase
{
    private MaarchParapheurGroupServiceMock $maarchParapheurGroupServiceMock;
    private GetUsersFromGroupInSignatoryBook $getUsersFromGroupInSignatoryBook;
    private SignatureServiceJsonConfigLoaderMock $signatureServiceConfigLoaderMock;
    private const INTERNAL_PARAPHEUR_KEY = 'internalParapheur';
    private const INTERNAL_PARAPHEUR_ID = 5;
    private const TEST_LABEL = 'test';

    protected function setUp(): void
    {
        $this->maarchParapheurGroupServiceMock = new MaarchParapheurGroupServiceMock();
        $this->signatureServiceConfigLoaderMock = new SignatureServiceJsonConfigLoaderMock();
        $this->getUsersFromGroupInSignatoryBook = new GetUsersFromGroupInSignatoryBook(
            $this->maarchParapheurGroupServiceMock,
            $this->signatureServiceConfigLoaderMock,
        );

        $this->maarchParapheurGroupServiceMock->getUsersInGroupCalledError = false;
    }

    /**
     * @throws GroupExternalIdNotFoundProblem
     */
    public function testExecuteThrowsProblemWhenSignatureBookConfigNotFound(): void
    {
        $this->signatureServiceConfigLoaderMock->signatureServiceConfigLoader = null;
        $group = (new Group())
            ->setLabel(self::TEST_LABEL)
            ->setExternalId([self::INTERNAL_PARAPHEUR_KEY => self::INTERNAL_PARAPHEUR_ID]);

        $this->expectException(SignatureBookNoConfigFoundProblem::class);
        $this->getUsersFromGroupInSignatoryBook->execute($group);
    }

    /**
     * @throws SignatureBookNoConfigFoundProblem
     */
    public function testExecuteThrowsProblemWhenGroupExternalIdNotFound(): void
    {
        $group = (new Group())
            ->setLabel(self::TEST_LABEL)
            ->setExternalId([]);

        $this->expectException(GroupExternalIdNotFoundProblem::class);
        $this->getUsersFromGroupInSignatoryBook->execute($group);
    }

    /**
     * @throws SignatureBookNoConfigFoundProblem
     * @throws GroupExternalIdNotFoundProblem
     */
    public function testExecuteThrowsProblemWhenUserInfoRetrievalFailed(): void
    {
        $this->maarchParapheurGroupServiceMock->getUsersInGroupCalledError = true;

        $group = (new Group())
            ->setLabel(self::TEST_LABEL)
            ->setExternalId([self::INTERNAL_PARAPHEUR_KEY => self::INTERNAL_PARAPHEUR_ID]);

        $this->maarchParapheurGroupServiceMock->usersFromGroup = false;

        $this->expectException(UserInfoRetrievalFailedProblem::class);
        $this->getUsersFromGroupInSignatoryBook->execute($group);
    }

    /**
     * @throws SignatureBookNoConfigFoundProblem
     * @throws GroupExternalIdNotFoundProblem
     */
    public function testExecuteReturnsUsersListWhenGroupHasValidExternalId(): void
    {
        $this->maarchParapheurGroupServiceMock->usersFromGroup = [
            ['user_id' => 'bbain', 'email' => 'barbara.bain@maarch.com'],
            ['user_id' => 'cchaplin', 'email' => 'charlie.chaplin@maarch.com']
        ];

        $group = (new Group())
            ->setLabel(self::TEST_LABEL)
            ->setExternalId([self::INTERNAL_PARAPHEUR_KEY => self::INTERNAL_PARAPHEUR_ID]);

        $expectedUsers = [
            ['user_id' => 'bbain', 'email' => 'barbara.bain@maarch.com'],
            ['user_id' => 'cchaplin', 'email' => 'charlie.chaplin@maarch.com']
        ];

        $this->maarchParapheurGroupServiceMock->getUsersInGroupCalledError = false;

        $result = $this->getUsersFromGroupInSignatoryBook->execute($group);

        $this->assertEquals($expectedUsers, $result);
    }
}
