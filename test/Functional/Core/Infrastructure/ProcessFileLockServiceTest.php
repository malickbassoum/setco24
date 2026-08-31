<?php

/**
 * Copyright Maarch since 2008 under license GPLv3.
 * See the LICENSE.txt file in the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Process File Lock Service Test
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Functional\Core\Infrastructure;

use MaarchCourrier\Core\Infrastructure\ProcessFileLockService;
use PHPUnit\Framework\TestCase;

final class ProcessFileLockServiceTest extends TestCase
{
    private string $lockFile;

    protected function setUp(): void
    {
        $this->lockFile = sys_get_temp_dir() . '/maarch-process-file-lock-' . uniqid('', true) . '.lck';
    }

    protected function tearDown(): void
    {
        if (is_file($this->lockFile)) {
            unlink($this->lockFile);
        }
    }

    public function testOnlyOneProcessCanAcquireTheLock(): void
    {
        $firstLock = new ProcessFileLockService($this->lockFile);
        $secondLock = new ProcessFileLockService($this->lockFile);

        $this->assertTrue($firstLock->acquire());
        $this->assertFileExists($this->lockFile);
        $this->assertSame('', file_get_contents($this->lockFile));
        $this->assertFalse($secondLock->acquire());

        $this->assertTrue($firstLock->release());
        $this->assertFileDoesNotExist($this->lockFile);
    }

    public function testProcessWithoutOwnershipDoesNotRemoveExistingLock(): void
    {
        file_put_contents($this->lockFile, 'existing process');
        $lock = new ProcessFileLockService($this->lockFile);

        $this->assertFalse($lock->acquire());
        $this->assertTrue($lock->release());
        $this->assertFileExists($this->lockFile);
    }

    public function testReleaseDoesNotRemoveAReplacementLock(): void
    {
        $lock = new ProcessFileLockService($this->lockFile);
        $this->assertTrue($lock->acquire());

        unlink($this->lockFile);
        file_put_contents($this->lockFile, 'replacement process');

        $this->assertTrue($lock->release());
        $this->assertFileExists($this->lockFile);
        $this->assertSame('replacement process', file_get_contents($this->lockFile));
    }

    public function testShutdownHandlerReleasesLockAfterFatalError(): void
    {
        $autoloadPath = dirname(__DIR__, 4) . '/vendor/autoload.php';
        $phpCode = sprintf(
            <<<'PHP'
require %s;

$lock = new \MaarchCourrier\Core\Infrastructure\ProcessFileLockService(%s);
$lock->registerShutdownHandler();

if (!$lock->acquire()) {
    exit(2);
}

throw new \Error('Expected fatal error');
PHP,
            var_export($autoloadPath, true),
            var_export($this->lockFile, true)
        );

        $process = proc_open(
            [PHP_BINARY, '-r', $phpCode],
            [
                1 => ['pipe', 'w'],
                2 => ['pipe', 'w']
            ],
            $pipes
        );

        if (!is_resource($process)) {
            self::fail('Unable to start the PHP subprocess');
        }

        $standardOutput = stream_get_contents($pipes[1]);
        $errorOutput = stream_get_contents($pipes[2]);
        fclose($pipes[1]);
        fclose($pipes[2]);

        $exitCode = proc_close($process);

        $this->assertNotSame(0, $exitCode, $standardOutput . $errorOutput);
        $this->assertFileDoesNotExist($this->lockFile);
    }
}
