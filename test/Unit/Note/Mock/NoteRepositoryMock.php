<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Note Repository Mock class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\Note\Mock;

use DateTimeImmutable;
use MaarchCourrier\Core\Domain\Note\Port\NoteInterface;
use MaarchCourrier\Note\Domain\Note;
use MaarchCourrier\Note\Domain\Port\NoteRepositoryInterface;
use MaarchCourrier\User\Domain\User;

class NoteRepositoryMock implements NoteRepositoryInterface
{
    public bool $isNotesFound = true;
    public ?NoteInterface $newNote = null;

    /**
     * @param int[] $ids
     *
     * @return NoteInterface[]
     */
    public function getNotesByIds(array $ids): array
    {
        $notes = [];

        if (!$this->isNotesFound) {
            return [];
        }

        foreach ($ids as $id) {
            $notes[] = (new Note())
                ->setId($id)
                ->setIdentifier((int)"{$id}1")
                ->setCreator(new User())
                ->setCreationDate(new DateTimeImmutable())
                ->setNoteText("Test note $id");
        }
        return $notes;
    }

    public function add(NoteInterface $note): int
    {
        $this->newNote = $note;
        return 0;
    }

    public function delete(NoteInterface $note): void
    {
        // TODO: Implement delete() method.
    }
}
