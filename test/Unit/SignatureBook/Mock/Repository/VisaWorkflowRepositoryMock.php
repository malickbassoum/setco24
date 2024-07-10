<?php

declare(strict_types=1);

namespace MaarchCourrier\Tests\Unit\SignatureBook\Mock\Repository;

use MaarchCourrier\Core\Domain\DiffusionList\Port\ListInstanceInterface;
use MaarchCourrier\Core\Domain\MainResource\Port\MainResourceInterface;
use MaarchCourrier\Core\Domain\User\Port\UserInterface;
use MaarchCourrier\SignatureBook\Domain\ListInstance;
use MaarchCourrier\SignatureBook\Domain\Port\VisaWorkflowRepositoryInterface;
use MaarchCourrier\User\Domain\User;

class VisaWorkflowRepositoryMock implements VisaWorkflowRepositoryInterface
{
    public bool $isActiveWorkflow = false;
    public bool $return = true;
    public bool $lastStepVisa = false;
    public bool $listinstanceUpdated = false;
    public bool $hasAnElectronicStepValidated = false;

    public ?ListInstance $listInstance = null;
    public function isWorkflowActiveByMainResource(MainResourceInterface $mainResource): bool
    {
        return $this->isActiveWorkflow;
    }

    public function getCurrentStepUserByMainResource(MainResourceInterface $mainResource): ?UserInterface
    {
        return User::createFromArray(['id' => $mainResource->getTypist()->getId()]);
    }

    public function isLastStepWorkflowByMainResource(MainResourceInterface $mainResource): bool
    {
        return $this->lastStepVisa;
    }

    public function getCurrentStepByMainResource(MainResourceInterface $mainResource): ?ListInstanceInterface
    {
        return $this->listInstance;
    }

    public function updateListInstance(ListInstanceInterface $listInstance, array $values): void
    {
        $this->listinstanceUpdated = true;
    }

    public function hasAnElectronicStepValidated(MainResourceInterface $mainResource): bool
    {
        return $this->hasAnElectronicStepValidated;
    }

    public function getActiveVisaWorkflowByMainResource(MainResourceInterface $mainResource): array
    {
        return [];
    }
}
