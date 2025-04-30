<?php

/**
 * Copyright Maarch since 2008 under license GPLv3.
 * See the LICENSE.txt file in the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Get Maileva Shipping Info Class
 * @author dev@maarch.org
 */


namespace MaarchCourrier\ExternalExport\Application\Maileva;

use Exception;
use MaarchCourrier\Core\Domain\User\Port\UserRepositoryInterface;
use MaarchCourrier\ExternalExport\Domain\Maileva\Port\ShippingRepositoryInterface;
use MaarchCourrier\User\Infrastructure\Repository\UserRepository;
use Resource\controllers\ResController;
use Respect\Validation\Validator;
use User\models\UserModel;

class GetMailevaShippingInfo
{
    private ShippingRepositoryInterface $shippingRepository;
    private UserRepositoryInterface $userRepository;

    public function __construct(
        ShippingRepositoryInterface $shippingRepository,
        UserRepositoryInterface $userRepository
    ) {
        $this->shippingRepository = $shippingRepository;
        $this->userRepository = $userRepository;
    }

    /**
     * @throws Exception
     */
    public function execute(int $resId, int $userId): array|string
    {
        // Validation et vérification des permissions
        if (!Validator::intVal()->validate($resId)) {
            return 'Resource ID is not valid';
        }

        if (!ResController::hasRightByResId(['resId' => [$resId], 'userId' => $userId])) {
            return 'Document out of perimeter';
        }

        // Récupération des données d'expédition
        $shippings = $this->shippingRepository->getMailevaShippingInfoByResId($resId);

        // Transformation en format de réponse
        $result = [];

        foreach ($shippings as $shipping) {
            // Récupération des informations utilisateur pour l'affichage
            $user = $this->userRepository->getUserById($shipping->getUser()->getId());
            $userLabel = '';
            if (!empty($user)) {
                $userLabel = $user->getFirstname() . ' ' . $user->getLastname();
            }

            // Traitement des destinataires pour l'affichage
            $recipients = [];
            foreach ($shipping->getRecipients() as $recipient) {
                $recipients[] = [
                    'company'      => $recipient[1] ?? '',
                    'contactLabel' => $recipient[2] ?? ''
                ];
            }

            // Ajout des informations d'expédition formatées au résultat
            $result[] = [
                'sendingId'    => $shipping->getSendingId(),
                'userId'       => $shipping->getUser()->getId(),
                'userLabel'    => $userLabel,
                'creationDate' => $shipping->getCreationDate()->format('Y-m-d H:i:s'),
                'recipients'   => $recipients
            ];
        }

        return $result;
    }
}
