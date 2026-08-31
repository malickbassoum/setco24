<?php

/**
 * Copyright Maarch since 2008 under license GPLv3.
 * See the LICENSE.txt file in the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Process File Lock Service
 * @author dev@maarch.org
 */

declare(strict_types=1);

namespace MaarchCourrier\Core\Infrastructure;

/**
 * Manages an exclusive process lock.
 *
 * The lock is acquired atomically by creating the file in exclusive creation mode. The file descriptor remains open
 * while the lock is owned so that the original filesystem entry can be identified during release. Its device and inode
 * are compared with the entry currently associated with the path, preventing this instance from deleting a replacement
 * lock created by another process.
 */
final class ProcessFileLockService
{
    /** Whether this service instance successfully acquired the lock. */
    private bool $acquired = false;

    /** Device identifier of the filesystem entry created during acquisition. */
    private ?int $device = null;

    /** Inode of the filesystem entry created during acquisition. */
    private ?int $inode = null;

    /**
     * Descriptor of the acquired lock file.
     *
     * It remains open until release so that its inode cannot be reused after an external deletion of the lock path.
     *
     * @var resource|null
     */
    private $handle = null;

    private bool $shutdownHandlerRegistered = false;

    /**
     * @param string $path Path of the lock file to create and remove
     */
    public function __construct(private readonly string $path)
    {
    }

    /**
     * Atomically acquires the lock by creating an empty file in exclusive creation mode.
     *
     * Calling this method again after a successful acquisition is idempotent. A false result can mean that the lock
     * already exists or that the file could not be created because of a filesystem or permission error.
     *
     * @return bool True when this instance owns the lock, false when the lock file could not be created
     */
    public function acquire(): bool
    {
        if ($this->acquired) {
            return true;
        }

        $handle = @fopen($this->path, 'x');
        if ($handle === false) {
            return false;
        }

        $this->acquired = true;
        $this->handle = $handle;
        $statistics = fstat($handle);
        if ($statistics !== false) {
            $this->device = $statistics['dev'];
            $this->inode = $statistics['ino'];
        }

        return true;
    }

    /**
     * Releases the lock owned by this instance and closes its file descriptor.
     *
     * When filesystem identity information is available, the path is removed only if it still points to the device and
     * inode captured during acquisition. If the original path was removed and replaced, the replacement is preserved.
     * Calling this method without owning the lock, or after it was already released, is a successful no-op.
     *
     * @return bool True when the lock is released or no longer owned, false when removal or descriptor closure fails
     */
    public function release(): bool
    {
        if (!$this->acquired) {
            return true;
        }

        $this->acquired = false;
        $handle = $this->handle;
        $this->handle = null;
        $isReleased = true;

        if (is_file($this->path)) {
            $statistics = @lstat($this->path);
            if (
                $statistics === false
                || $this->device === null
                || $this->inode === null
                || ($statistics['dev'] === $this->device && $statistics['ino'] === $this->inode)
            ) {
                $isReleased = @unlink($this->path);
            }
        }

        $isClosed = !is_resource($handle) || @fclose($handle);

        return $isReleased && $isClosed;
    }

    /**
     * Checks whether the configured lock path currently exists.
     *
     * This does not indicate whether the current instance owns that lock.
     */
    public function exists(): bool
    {
        return file_exists($this->path);
    }

    /**
     * Returns the configured lock file path.
     */
    public function getPath(): string
    {
        return $this->path;
    }

    /**
     * Registers automatic lock release when the PHP process terminates.
     *
     * The optional callback is invoked only when the owned lock could not be
     * removed or its file descriptor could not be closed.
     *
     * Calling this method multiple times registers only one shutdown handler.
     *
     * @param (callable(string): void)|null $onReleaseFailure
     */
    public function registerShutdownHandler(?callable $onReleaseFailure = null): void
    {
        if ($this->shutdownHandlerRegistered) {
            return;
        }

        $this->shutdownHandlerRegistered = true;

        register_shutdown_function(function () use ($onReleaseFailure): void {
            if ($this->release() || $onReleaseFailure === null) {
                return;
            }

            $onReleaseFailure($this->path);
        });
    }
}
