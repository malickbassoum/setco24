<?php

namespace MaarchCourrier\Core\Infrastructure;

use MaarchCourrier\Core\Domain\Port\LangServiceInterface;
use SrcCore\controllers\LanguageController;
use SrcCore\models\CoreConfigModel;

class LangService implements LangServiceInterface
{
    public function getLanguage(): array
    {
        $lang = CoreConfigModel::getLanguage();
        return LanguageController::getLanguage(['language' => $lang]);
    }
}
