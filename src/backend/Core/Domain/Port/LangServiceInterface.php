<?php

namespace MaarchCourrier\Core\Domain\Port;

interface LangServiceInterface
{
    public function getLanguage(): array;
}
