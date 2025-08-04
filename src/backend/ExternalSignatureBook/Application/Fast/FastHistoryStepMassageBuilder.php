<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Fast History Step Message Builder class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\ExternalSignatureBook\Application\Fast;

use DateTimeImmutable;

class FastHistoryStepMassageBuilder
{
    private array $messages = [
        'Préparé'                   => _FAST_PARAPHEUR_MESSAGE_PREPARE,
        'Métadonnées définies'      => _FAST_PARAPHEUR_MESSAGE_META_DATA_SET,
        'Envoyé pour signature'     => _FAST_PARAPHEUR_MESSAGE_SENT_FOR_SIGNATURE,
        'Signé'                     => _FAST_PARAPHEUR_MESSAGE_SIGNED,
        'Refusé'                    => _FAST_PARAPHEUR_MESSAGE_REFUSED,
        'Signature validée'         => _FAST_PARAPHEUR_MESSAGE_SIGNATURE_VALIDATED,
        'signature rejetée'         => _FAST_PARAPHEUR_MESSAGE_SIGNATURE_REJECTED,
        'Envoyé pour visa'          => _FAST_PARAPHEUR_MESSAGE_SENT_FOR_VISA,
        'Validé'                    => _FAST_PARAPHEUR_MESSAGE_VALIDATED,
        'Rejeté'                    => _FAST_PARAPHEUR_MESSAGE_REJECTED,
        "En cours d'envoi"          => _FAST_PARAPHEUR_MESSAGE_SENDING,
        'Envoyé à FAST'             => _FAST_PARAPHEUR_MESSAGE_SENT_TO_FAST,
        'Transmis à Hélios'         => _FAST_PARAPHEUR_MESSAGE_SENT_TO_HELIOS,
        'Acquittement Hélios'       => _FAST_PARAPHEUR_MESSAGE_ACQUITTED_HELIOS,
        "Échec de l'envoi à FAST"   => _FAST_PARAPHEUR_MESSAGE_FAILURE_SEND_FAST,
        'Échec du traitement FAST'  => _FAST_PARAPHEUR_MESSAGE_FAILURE_TREATMENT_FAST,
        "Échec de l'envoi à Hélios" => _FAST_PARAPHEUR_MESSAGE_FAILURE_SEND_HELIOS,
        'Informations OTP définies' => _FAST_PARAPHEUR_MESSAGE_OTP_INFO_SET,
        'OTP validé'                => _FAST_PARAPHEUR_MESSAGE_OTP_VALIDATED,
        'Classé'                    => _FAST_PARAPHEUR_MESSAGE_ARCHIVED,
        'Archivé'                   => _FAST_PARAPHEUR_MESSAGE_CLASSIFIED,
        'Document remplacé'         => _FAST_PARAPHEUR_MESSAGE_REPLACED
    ];

    /**
     * Constructs a generic message formatted based on the given status and ID
     *
     * @param bool $isMainResource Is it a MainResource ou PJ
     * @param string $historyIdentifier Document or history identifier
     * @param string $status Status message key in the table {@see self::$messages}
     * @param DateTimeImmutable $date Date to insert in the message
     * @param string $userNameThatPerformedAction Username that performs the action
     * @return string
     */
    public function buildMessage(
        bool $isMainResource,
        string $historyIdentifier,
        string $status,
        DateTimeImmutable $date,
        string $userNameThatPerformedAction
    ): string {
        $dateString = $date->format('Y-m-d H:i:s');
        $headerMsg = $isMainResource ? 'Document' : 'Pièce jointe';
        $messageText = $this->messages[$status] ?? "Statut inconnu";
        $messageText = str_replace('[USER_NAME]', $userNameThatPerformedAction, $messageText);

        // Format du message : [FastParapheur] DateTime : $headerMsg 'X' message d'état
        return sprintf("[FastParapheur] %s : %s '%s' - %s", $dateString, $headerMsg, $historyIdentifier, $messageText);
    }
}
