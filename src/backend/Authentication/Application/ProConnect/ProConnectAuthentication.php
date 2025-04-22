<?php

namespace MaarchCourrier\Authentication\Application\ProConnect;

use MaarchCourrier\Authentication\Infrastructure\ProConnect\ProConnectApiService;
use MaarchCourrier\Core\Domain\User\Port\UserInterface;
use MaarchCourrier\Core\Domain\User\Port\UserRepositoryInterface;
use Psr\Log\LoggerInterface;
class ProConnectAuthentication
{
    public function __construct(
        private readonly LoggerInterface $logger,
        private readonly ProConnectConfiguration $proConnectConfiguration,
        private readonly ProConnectApiService $proConnectApiService,
        private readonly UserRepositoryInterface $userRepository
    ) {
    }

    public function execute(): ?UserInterface
    {
        return null;
    }
}
