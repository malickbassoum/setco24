<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See the LICENSE.txt file in the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Fast History Step Message Builder Test class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\ExternalSignatureBook\Application\FastParapheur;

use DateTimeImmutable;
use Exception;
use MaarchCourrier\ExternalSignatureBook\Application\Fast\FastHistoryStepMessageBuilder;
use MaarchCourrier\Tests\Unit\History\Mock\HistoryRepositoryMock;
use PHPUnit\Framework\TestCase;

class FastHistoryStepMessageBuilderTest extends TestCase
{
    public HistoryRepositoryMock $historyRepositoryMock;
    public FastHistoryStepMessageBuilder $builder;
    private DateTimeImmutable $fixedDate;

    public function setUp(): void
    {
        $this->historyRepositoryMock = new HistoryRepositoryMock();
        $this->builder = new FastHistoryStepMessageBuilder($this->historyRepositoryMock);
        $this->fixedDate = new DateTimeImmutable('2025-08-04 15:30:00');
    }

    /**
     * Data provider to build a history record
     * @return array<string, array<int, mixed>>
     */
    public function informationToBuildHistoryRecordProvider(): array
    {
        return [
            'without username info' => [
                true,
                'DOC123',
                'Préparé',
                'alice',
                _FAST_PARAPHEUR_MESSAGE_PREPARE
            ],
            'with username info'    => [
                true,
                'DOC123',
                'Signé',
                'charlie',
                str_replace('[USER_NAME]', 'charlie', _FAST_PARAPHEUR_MESSAGE_SIGNED)
            ],
            'unknown status'        => [
                true,
                'DOC123',
                'UnknownStatus',
                'bob',
                _UNKNOWN_STATUS
            ]
        ];
    }

    /**
     * @return void
     * @throws Exception
     */
    public function testBuildHistoryMessageWithAHistoryRecordAlreadyExpectNull(): void
    {
        $this->historyRepositoryMock->doesHistoryRecordExist = true;
        $result = $this->builder->buildMessage(
            true,
            _DOCUMENT,
            'something',
            $this->fixedDate,
            'bob'
        );
        $this->assertNull($result);
    }

    /**
     * @dataProvider informationToBuildHistoryRecordProvider
     * @throws Exception
     */
    public function testBuildHistoryMessageExpectArrayWithMessageAndEventDate(
        bool $isMain,
        string $identifier,
        string $status,
        string $user,
        string $expectedTemplate
    ): void {
        $result = $this->builder->buildMessage(
            $isMain,
            $identifier,
            $status,
            $this->fixedDate,
            $user
        );

        $header = $isMain ? _DOCUMENT : _ATTACHMENT;
        $expected = sprintf(
            "[FastParapheur] %s : %s '%s' - %s",
            $this->fixedDate->format('Y-m-d H:i:s'),
            $header,
            $identifier,
            $expectedTemplate
        );

        $this->assertSame($this->fixedDate->format('Y-m-d H:i:s'), $result['eventDate']);
        $this->assertSame($expected, $result['message']);
    }
}
