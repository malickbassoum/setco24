<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief   SignatureBookRepositoryMock
 * @author  dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\SignatureBook\Mock;

use MaarchCourrier\Core\Domain\MainResource\Port\MainResourceInterface;
use MaarchCourrier\Core\Domain\User\Port\UserInterface;
use MaarchCourrier\SignatureBook\Domain\Port\SignatureBookRepositoryInterface;

class SignatureBookRepositoryMock implements SignatureBookRepositoryInterface
{
    public bool $isInSignatureBookBasket = true;
    public bool $canAddAttachmentsInSignatureBook = true;
    public bool $canUpdateResourcesInSignatureBook = true;

    public function canAddAttachmentsInSignatureBook(MainResourceInterface $mainResource, UserInterface $user): bool
    {
        return $this->canAddAttachmentsInSignatureBook;
    }

    public function canUpdateResourcesInSignatureBook(MainResourceInterface $mainResource, UserInterface $user): bool
    {
        return $this->canUpdateResourcesInSignatureBook;
    }

    public function isMainResourceInSignatureBookBasket(MainResourceInterface $mainResource, UserInterface $user): bool
    {
        return $this->isInSignatureBookBasket;
    }

    public function retrieveSignatureBookPrivileges(int $groupId, int $basketId): array
    {
        return [
            'canAddDocumentInSignatureBook'          => $this->canAddAttachmentsInSignatureBook,
            'canUpdateRemoveDocumentInSignatureBook' => $this->canUpdateResourcesInSignatureBook
        ];
    }
}
