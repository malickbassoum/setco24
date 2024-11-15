<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Create Annotated Version And Synchro In SignatoryBook
 * @author dev@maarch.org
 */

namespace MaarchCourrier\SignatureBook\Application\Resource\UseCase;

use MaarchCourrier\Core\Domain\MainResource\Problem\ResourceDoesNotExistProblem;
use MaarchCourrier\SignatureBook\Application\Resource\CreateAnnotatedResourceVersion;
use MaarchCourrier\SignatureBook\Application\Resource\UpdateResourceContentInSignatoryBook;
use MaarchCourrier\SignatureBook\Domain\Problem\Resource\CannotCreateNewResourceVersionProblem;
use MaarchCourrier\SignatureBook\Domain\Problem\Resource\CannotUpdateResourceContentInSignatoryBookProblem;
use MaarchCourrier\SignatureBook\Domain\Problem\SignatureBookNoConfigFoundProblem;

class CreateAnnotatedVersionAndSynchroInSignatoryBook
{
    public function __construct(
        private readonly CreateAnnotatedResourceVersion $createAnnotatedResourceVersion,
        private readonly UpdateResourceContentInSignatoryBook $updateResourceContentInSignatoryBook
    ) {
    }

    /**
     * @param  int  $resId
     * @param  string  $encodedContent
     * @param  bool  $isAttachment
     * @return void
     * @throws CannotUpdateResourceContentInSignatoryBookProblem
     * @throws ResourceDoesNotExistProblem
     * @throws SignatureBookNoConfigFoundProblem
     * @throws CannotCreateNewResourceVersionProblem
     */
    public function execute(int $resId, string $encodedContent, bool $isAttachment = false, bool $synchro = false): void
    {
        $this->createAnnotatedResourceVersion->execute($resId, $encodedContent, $isAttachment);
        if ($synchro) {
            $this->updateResourceContentInSignatoryBook->execute($resId, $encodedContent, $isAttachment);
        }
    }
}
