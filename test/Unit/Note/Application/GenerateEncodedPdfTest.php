<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Generate Encoded Pdf Test
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\Note\Application;

use MaarchCourrier\Core\Domain\Note\Problem\CouldNotFindNotesProblem;
use MaarchCourrier\Core\Domain\Problem\ParameterArrayCanNotBeEmptyProblem;
use MaarchCourrier\Note\Application\GenerateEncodedPdf;
use MaarchCourrier\Note\Domain\Port\GeneratePdfNotesServiceInterface;
use MaarchCourrier\Note\Domain\Port\NoteRepositoryInterface;
use MaarchCourrier\Tests\Unit\Note\Mock\GeneratePdfNotesServiceMock;
use MaarchCourrier\Tests\Unit\Note\Mock\NoteRepositoryMock;
use PHPUnit\Framework\TestCase;

class GenerateEncodedPdfTest extends TestCase
{
    public NoteRepositoryInterface $noteRepository;
    public GeneratePdfNotesServiceInterface $generatePdfNotesService;
    public GenerateEncodedPdf $generateEncodedPdf;

    protected function setUp(): void
    {
        $this->noteRepository = new NoteRepositoryMock();
        $this->generatePdfNotesService = new GeneratePdfNotesServiceMock();
        $this->generateEncodedPdf = new GenerateEncodedPdf($this->noteRepository, $this->generatePdfNotesService);
    }

    /**
     * @return void
     * @throws CouldNotFindNotesProblem
     * @throws ParameterArrayCanNotBeEmptyProblem
     */
    public function testCannotGenerateEncodedPdfWithoutNoteIds(): void
    {
        $this->expectExceptionObject(new ParameterArrayCanNotBeEmptyProblem('noteIds'));
        $this->generateEncodedPdf->getByIds([]);
    }

    /**
     * @return void
     * @throws CouldNotFindNotesProblem
     * @throws ParameterArrayCanNotBeEmptyProblem
     */
    public function testCannotGenerateEncodedPdfWithoutANote(): void
    {
        $noteIds = [1];
        $this->noteRepository->isNotesFound = false;
        $this->expectExceptionObject(new CouldNotFindNotesProblem($noteIds));
        $this->generateEncodedPdf->getByIds($noteIds);
    }

    /**
     * @return void
     * @throws CouldNotFindNotesProblem
     * @throws ParameterArrayCanNotBeEmptyProblem
     */
    public function testGenerateEncodedPdf(): void
    {
        $noteIds = [1];
        $encodedPdfFileContent = $this->generateEncodedPdf->getByIds($noteIds);
        $this->assertIsString($encodedPdfFileContent);
        $this->assertNotEmpty($encodedPdfFileContent);
        $this->assertEquals(base64_encode('encodedPdf'), $encodedPdfFileContent);
    }
}
