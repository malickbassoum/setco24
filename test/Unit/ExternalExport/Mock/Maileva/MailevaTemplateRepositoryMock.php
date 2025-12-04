<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Maileva Template Repository Mock class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\ExternalExport\Mock\Maileva;

use DateTimeImmutable;
use Exception;
use MaarchCourrier\ExternalExport\Domain\Maileva\MailevaTemplate;
use MaarchCourrier\ExternalExport\Domain\Maileva\Port\MailevaTemplateRepositoryInterface;

class MailevaTemplateRepositoryMock implements MailevaTemplateRepositoryInterface
{
    public bool $doesTemplateExist = true;
    public ?MailevaTemplate $template = null;
    /**
     * @var array $shippingTemplates The template list from the database.
     */
    public array $shippingTemplates = [];

    public function getById(int $id): ?MailevaTemplate
    {
        if (!$this->doesTemplateExist) {
            return null;
        }

        if ($this->template == null) {
            // values are from demo data_fr.sql
            $this->template = (new MailevaTemplate())
                ->setId(1)
                ->setLabel("Modèle d'exemple d'envoi postal")
                ->setDescription("Modèle d'exemple d'envoi postal")
                ->setOptions(['shapingOptions' => [], 'sendMode' => 'fast'])
                ->setFee(['firstPagePrice' => 0.4, 'nextPagePrice' => 0.5, 'postagePrice' => 0.9])
                ->setEntities(null)
                ->setAccount(['id' => 'sandbox.562', 'password' => 'cs0ezTbuEHSlluEyF6lYi2HfqoA7HA=='])
                ->setSubscriptions([])
                ->setTokenMinLat(new DateTimeImmutable());
        }

        return $this->template;
    }

    /**
     * @param array $ids
     *
     * @return MailevaTemplate[]
     */
    public function getByEntityIds(array $ids): array
    {
        if (empty($this->shippingTemplates)) {
            return [];
        }

        $templates = [];
        foreach ($this->shippingTemplates as $templateData) {
            $templates[] = $this->buildTemplate($templateData);
        }

        return $templates;
    }

    /**
     * Helper method to convert database row to a MailevaTemplate.
     *
     * @param array $data
     * @return MailevaTemplate
     * @throws Exception
     */
    private function buildTemplate(array $data): MailevaTemplate
    {
        return (new MailevaTemplate())
            ->setId($data['id'])
            ->setLabel($data['label'])
            ->setDescription($data['description'])
            ->setOptions($data['options'] ?? [])
            ->setFee($data['fee'] ?? [])
            ->setEntities($data['entities'] ?? [])
            ->setAccount($data['account'] ?? [])
            ->setSubscriptions($data['subscriptions'] ?? [])
            ->setTokenMinLat(new DateTimeImmutable($data['token_min_lat'] ?? 'now'));
    }
}
