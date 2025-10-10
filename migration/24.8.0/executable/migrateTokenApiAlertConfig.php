<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See the LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 * @author dev@maarch.org
 */

declare(strict_types=1);


$options = getopt("c:", ["config:"]);
if (empty($options['c']) && empty($options['config'])) {
    echo "Configuration file missing\n";
    exit(1);
} elseif (!empty($options['c']) && empty($options['config'])) {
    $options['config'] = $options['c'];
    unset($options['c']);
}

$configPath = $options['config'];
if (!is_file($configPath)) {
    echo "Configuration file does not exist\n";
    exit(2);
}
$config = json_decode(file_get_contents($configPath), true);
$GLOBALS['customId'] = $config['config']['customID'];

chdir(__DIR__ . '/../../..');

echo "Running migration script...\n";

$filePath = __DIR__ . '/../1-tokenApiAlertConfiguration.php';

try {
    $migrationClass = require $filePath;

    if (!is_string($migrationClass) || !class_exists($migrationClass)) {
        echo "Could not find 'AutoUpdateInterface' of an anonymous class from '$filePath'";
        exit(3);
    }

    $migration = new $migrationClass();
} catch (Throwable $th) {
    echo "Error loading migration file '$filePath': " . $th->getMessage();
    exit(4);
}

try {
    $migration->backup();
} catch (Throwable $th) {
    echo "Throwable - BACKUP : " . $th->getMessage();
    exit(5);
}

try {
    $migration->update();
} catch (Throwable $th) {
    $logInfo = "Throwable - UPDATE : " . $th->getMessage() . "\n";

    try {
        $migration->rollback();
    } catch (Throwable $th) {
        $logInfo .= " | Throwable - ROLLBACK : " . $th->getMessage();
    }

    echo $logInfo;
    exit(6);
}

$prefix = !empty($GLOBALS['customId']) ? "({$GLOBALS['customId']}) " : '';
echo $prefix . "Migration Done!\n";
