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
        'Préparé' => "Le document est déposé sur FAST Parapheur",
        'Métadonnées définies' => "Les métadonnées ont été ajoutés",
        'Envoyé pour signature' => "Le document a été envoyé pour signature",
        'Signé' => "Le signataire [USER_NAME] a signé le document",
        'Refusé' => "Le signataire [USER_NAME] a refusé le document",
        'Signature validée' => "La signature du document [USER_NAME] a été validée par notre valideur de signature",
        'signature rejetée' => "Le vérificateur de signature [USER_NAME] a rejeté la signature",
        'Envoyé pour visa' => "Le document a été envoyé pour validation d’un valideur",
        'Validé' => "Le valideur [USER_NAME] a validé le document",
        'Rejeté' => "Le valideur [USER_NAME] a rejeté le document (le rejet est l’inverse de la validation)",
        "En cours d'envoi" => "Envoi en cours vers la plateforme FAST",
        'Envoyé à FAST' => "Le document est envoyé sur la Plateforme FAST, afin d’être acheminé vers HELIOS",
        'Transmis à Hélios' => "Le document est envoyé chez HELIOS",
        'Acquittement Hélios' => "Le document a reçu l’acquittement d’HELIOS",
        "Échec de l'envoi à FAST" => "Une erreur est survenue lors de l'envoi à la plateforme FAST",
        'Échec du traitement FAST' => "La plateforme FAST a renvoyé une erreur",
        "Échec de l'envoi à Hélios" => "Une erreur est survenue pendant l'envoi à Hélios du document",
        'Informations OTP définies' => "Le document a été déposé et les informations concernant les étapes d’OTP ont été définies.",
        'OTP validé' => "Le client [USER_NAME] a reçu son code, l’a renseigné sur la page OTP et a cliqué sur le bouton « signer ».",
        'Classé' => "Le document est en fin de vie, il n'attend aucune action et n'apparaît plus sur le tableau de bord",
        'Archivé' => "Le document a été archivé dans le coffre-fort électronique.",
        'Document remplacé' => "Le document a été remplacé par un autre"
    ];

    /**
     * Construit un message générique formaté en fonction du statut et identifiant donné
     *
     * @param bool $isMainResource Is it a MainResource ou PJ
     * @param string $historyIdentifier Identifiant du document ou de l'historique
     * @param string $status Clé du message d’état dans le tableau $messages
     * @param DateTimeImmutable $date Date pour insérer dans le message
     * @param string $userNameThatPerformedAction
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