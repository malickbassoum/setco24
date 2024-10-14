<?php

namespace MaarchCourrier\Core\Domain\Template\Port;

interface TemplateRepositoryInterface
{
    public function getById($id): ?TemplateInterface;
}
