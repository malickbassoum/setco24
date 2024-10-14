<?php

namespace MaarchCourrier\Template\Infrastructure\Repository;

use Exception;
use MaarchCourrier\Core\Domain\Template\Port\TemplateInterface;
use MaarchCourrier\Core\Domain\Template\Port\TemplateRepositoryInterface;
use MaarchCourrier\Template\Domain\Template;
use Template\models\TemplateModel;

class TemplateRepository implements TemplateRepositoryInterface
{
    /**
     * @throws Exception
     */
    public function getById(int $id): ?TemplateInterface
    {
        $template = TemplateModel::getById(['id' => $id]);

        if (empty($template)) {
            return null;
        }

        $signaturePositions = $template['signature_positions'] ?
            json_decode($template['signature_positions'], true) :
            [];

        return (new Template())
            ->setId($template['template_id'])
            ->setLabel($template['template_label'])
            ->setType($template['template_type'])
            ->setSignaturePositions($signaturePositions);
    }
}
