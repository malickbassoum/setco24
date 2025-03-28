<?php
namespace Migration\_24_4_0;

require 'vendor/autoload.php';

use Configuration\models\ConfigurationModel;
use Exception;
use SrcCore\interfaces\AutoUpdateInterface;
use SrcCore\models\CoreConfigModel;
use Throwable;

class MigrateSmtpSmarthost implements AutoUpdateInterface
{
    private array $backupConfigurationMailServer = [];
    public function backup(): void
    {
        try {
            $mailServerConfiguration = ConfigurationModel::getByPrivilege(['privilege' => 'admin_email_server']);
            if (!empty($mailServerConfiguration)) {
                $this->backupConfigurationMailServer = json_decode($mailServerConfiguration['value'], true);
            }
        } catch (Throwable $th) {
            throw new Exception($th->getMessage() . ". Trace : " . $th->getTraceAsString());
        }
    }

    public function update(): void
    {
        try {
            $fileConfig = CoreConfigModel::getJsonLoaded(['path' => 'config/config.json']);

            if (!empty($fileConfig['config']['externalSmtpHostname'])) {
                $mailServerConfiguration = ConfigurationModel::getByPrivilege(['privilege' => 'admin_email_server']);
                if (!empty($mailServerConfiguration)) {
                    $mailServerConfigurationValue = json_decode($mailServerConfiguration['value'], true);

                    if ($mailServerConfigurationValue['type'] == 'smtp' || $mailServerConfigurationValue['type'] == 'mail') {
                        $smarthost = $fileConfig['config']['externalSmtpHostname'];
                        $this->setSmarthostInDatabase($smarthost);
                    }
                }
            }
        } catch (Throwable $th) {
            throw new Exception($th->getMessage() . ". Trace : " . $th->getTraceAsString());
        }
    }

    public function rollback(): void
    {
        try {
            $this->undoServerMailConfiguration();
        } catch (Throwable $th) {
            throw new Exception($th->getMessage() . ". Trace : " . $th->getTraceAsString());
        }
    }

    /**
     * @param  string  $smarthost
     * @return void
     * @throws Exception
     */
    private function setSmarthostInDatabase(string $smarthost): void
    {
        ConfigurationModel::update([
            'postSet' => ['value' => "jsonb_set(value, '{smarthost}', '\"$smarthost\"')"],
            'where'   => ['privilege = ?'],
            'data'    => ['admin_email_server']
        ]);
    }

    /**
     * @return void
     * @throws Exception
     */
    private function undoServerMailConfiguration(): void
    {
        ConfigurationModel::update([
            'set' => [
                'value' => json_encode($this->backupConfigurationMailServer)
            ],
            'where' => ['privilege = ?'],
            'data' => ['admin_email_server']
        ]);

    }
}

return MigrateSmtpSmarthost::class;
