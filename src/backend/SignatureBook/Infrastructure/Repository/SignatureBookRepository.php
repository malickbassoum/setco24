<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 */

/**
 * @brief  SignatureBookRepository class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\SignatureBook\Infrastructure\Repository;

use Attachment\models\AttachmentModel;
use Attachment\models\AttachmentTypeModel;
use Convert\controllers\ConvertPdfController;
use Entity\models\ListInstanceModel;
use Exception;
use MaarchCourrier\Core\Domain\MainResource\Port\MainResourceInterface;
use MaarchCourrier\Core\Domain\User\Port\UserInterface;
use MaarchCourrier\SignatureBook\Domain\Port\SignatureBookRepositoryInterface;
use MaarchCourrier\SignatureBook\Domain\SignatureBookResource;
use Resource\Domain\Resource;
use SignatureBook\controllers\SignatureBookController;

class SignatureBookRepository implements SignatureBookRepositoryInterface
{
    /**
     * @param MainResourceInterface $mainResource
     * @param UserInterface $user
     *
     * @return bool
     * @throws Exception
     */
    public function canUpdateResourcesInSignatureBook(MainResourceInterface $mainResource, UserInterface $user): bool
    {
        return SignatureBookController::isResourceInSignatureBook([
            'resId' => $mainResource->getResId(),
            'userId' => $user->getId(),
            'canUpdateDocuments' => true
        ]);
    }

    /**
     * @param MainResourceInterface $mainResource
     * @param UserInterface $user
     *
     * @return bool
     * @throws Exception
     */
    public function isMainResourceInSignatureBookBasket(MainResourceInterface $mainResource, UserInterface $user): bool
    {
        return SignatureBookController::isResourceInSignatureBook([
            'resId' => $mainResource->getResId(),
            'userId' => $user->getId()
        ]);
    }
}
