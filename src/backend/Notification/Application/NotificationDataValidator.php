<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See the LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 * @brief Notification Data Validator class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Notification\Application;

use MaarchCourrier\Notification\Domain\Problem\NotificationDataValidatorProblem;

class NotificationDataValidator
{
    /**
     * @param array $data
     *
     * @return void
     * @throws NotificationDataValidatorProblem
     */
    public function execute(array $data): void
    {
        $errors = [];
        if (!isset($data['notification_id']) || trim((string)$data['notification_id']) === '') {
            $errors[] = 'notification_id is empty';
        }

        $description = isset($data['description']) ? (string)$data['description'] : '';
        $descLen = mb_strlen($description);
        if ($descLen < 1 || $descLen > 254) {
            $errors[] = 'wrong format for description';
        }

        $eventId = isset($data['event_id']) ? (string)$data['event_id'] : '';
        if (mb_strlen($eventId) > 254) {
            $errors[] = 'event_id is too long';
        }

        $modeStr = isset($data['notification_mode']) ? (string)$data['notification_mode'] : '';
        if (mb_strlen($modeStr) > 30) {
            $errors[] = 'notification_mode is too long';
        }

        if (filter_var($data['template_id'] ?? null, FILTER_VALIDATE_INT) === false) {
            $errors[] = 'wrong format for template_id';
        }

        $isEnabled = $data['is_enabled'] ?? null;
        if ($isEnabled !== 'Y' && $isEnabled !== 'N') {
            $errors[] = 'Invalid is_enabled value';
        }

        if ($eventId === 'baskets' && !is_bool($data['send_as_recap'] ?? null)) {
            $errors[] = 'send_as_recap is not a boolean';
        }

        if (!empty($errors)) {
            throw new NotificationDataValidatorProblem($errors);
        }
    }
}
