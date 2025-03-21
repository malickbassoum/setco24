<?php

use Configuration\models\ConfigurationModel;
use Respect\Validation\Validator;
use SrcCore\models\CoreConfigModel;

chdir('../..');

require 'vendor/autoload.php';

if (!empty($argv[1]) && $argv[1] == '--customId' && !empty($argv[2])) {
    $GLOBALS['customId'] = $argv[2];
}

$fileConfig = CoreConfigModel::getJsonLoaded(['path' => 'config/config.json']);

if (!empty($fileConfig['config']['externalSmtpHostname'])) {
    $mailServerConfiguration = ConfigurationModel::getByPrivilege(['privilege' => 'admin_email_server']);
    if (!empty($mailServerConfiguration)) {
        $mailServerConfigurationValue = json_decode($mailServerConfiguration['value'], true);

        if ($mailServerConfigurationValue['type'] == 'smtp' || $mailServerConfigurationValue['type'] == 'mail') {
            $smarthost = $fileConfig['config']['externalSmtpHostname'];
            ConfigurationModel::update([
                'postSet' => ['value' => "jsonb_set(value, '{smarthost}', '\"$smarthost\"')"],
                'where'   => ['privilege = ?'],
                'data'    => ['admin_email_server']
            ]);
        }
    }
}
