<?php

namespace MaarchCourrier\Authentication\Domain\ProConnect\Port;
interface ProConnectApiServiceInterface
{
    public function setConfig(array $proConnectConfig, string $authenticationCode): void;
    public function generateToken(): void;
    public function isTokenValid(): bool;
    public function getUserInfos(): array;
}
