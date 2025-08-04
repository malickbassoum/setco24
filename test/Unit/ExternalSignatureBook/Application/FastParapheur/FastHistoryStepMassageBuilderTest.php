<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Fast History Step Message Builder Test class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\ExternalSignatureBook\Application\FastParapheur;

use DateTimeImmutable;
use MaarchCourrier\ExternalSignatureBook\Application\Fast\FastHistoryStepMassageBuilder;
use PHPUnit\Framework\TestCase;

class FastHistoryStepMassageBuilderTest extends TestCase
{
    public FastHistoryStepMassageBuilder $builder;
    private DateTimeImmutable $fixedDate;

    public function setUp(): void
    {
        $this->builder = new FastHistoryStepMassageBuilder();
        $this->fixedDate = new \DateTimeImmutable('2025-08-04 15:30:00');
    }

    /**
     * Data provider for known status messages
     * @return array<string, array<int, mixed>>
     */
    public function knownStatusProvider(): array
    {
        return [
            'without username info' => [
                true,
                'DOC123',
                'Préparé',
                'alice',
                _FAST_PARAPHEUR_MESSAGE_PREPARE
            ],
            'with username info' => [
                true,
                'DOC123',
                'Signé',
                'charlie',
                str_replace('[USER_NAME]', 'charlie', _FAST_PARAPHEUR_MESSAGE_SIGNED)
            ],
            'unknown status' => [
                true,
                'DOC123',
                'UnknownStatus',
                'bob',
                _UNKNOWN_STATUS
            ]
        ];
    }

    /**
     * @dataProvider knownStatusProvider
     */
    public function testBuildMessageKnownStatus(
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

        $this->assertSame($expected, $result);
    }
}
