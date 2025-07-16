<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Link Token Maarch Mobile Controller
 * @author dev@maarch.org
 */

namespace MaarchCourrier\ExternalExport\Application\MaarchMobile;

use History\controllers\HistoryController;
use MaarchCourrier\Core\Domain\User\Port\UserRepositoryInterface;
use MaarchCourrier\History\Application\AddHistoryRecord;
use Psr\Log\LoggerInterface;

class LinkTokenMaarchCourrierMobile
{
    public function __construct(
        private readonly LoggerInterface $logger,
        private readonly AddHistoryRecord $addHistoryRecord,
        private readonly UserRepositoryInterface $userRepository
    ) {

    }

    public function execute(int $userId, array $tokens, array $preferenceNotifMCM): void
    {
        $user = $this->userRepository->getUserById($userId);

        $externalId = $user->getExternalId();

        if (!empty($tokens)) {
            foreach ($tokens as $token) {
                if (!isset($externalId['tokenMCM']) || !in_array($token, $externalId['tokenMCM'])) {
                    $externalId['tokenMCM'][] = $token;
                }
            }
        }

        if (!empty($preferenceNotifMCM)) {
            $externalId['preferenceNotifMCM'] = $preferenceNotifMCM;
        }

        if (!empty($externalId)) {
            $this->logger->debug(
                'Update user with external', ['userId' => $user->getId(), 'externalId' => $externalId]
            );
            $this->userRepository->updateUser($user, ['external_id' => json_encode($externalId)]);
        }

        $this->addHistoryRecord->add();

        HistoryController::add([
            'tableName' => 'users',
            'recordId'  => $user->getId(),
            'eventType' => 'ADD',
            'eventId'   => 'userUpdate',
            'info'      => "User linked to Maarch Courrier Mobile with tokens and preferences"
        ]);
    }
}