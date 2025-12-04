<?php

declare(strict_types=1);

namespace MaarchCourrier\Tests\Unit\MainResource\Mock;

use MaarchCourrier\Core\Domain\MainResource\Port\MainResourceInterface;
use MaarchCourrier\Core\Domain\MainResource\Port\MainResourceRepositoryInterface;
use MaarchCourrier\DocumentStorage\Domain\Document;
use MaarchCourrier\MainResource\Domain\MainResource;

class MainResourceRepositoryMock implements MainResourceRepositoryInterface
{
    public ?MainResource $mainResource = null;
    /**
     * @var MainResource[] $mainResources = [];
     */
    public array $mainResources = [];
    public ?Document $document = null;
    public bool $isResourceSigned = false;
    public bool $isSignatureBookLinkRemoved = false;
    public bool $doesExistOnView = true;
    public array $onViewMainResources = [];
    public string $newStatus = "";

    /**
     * @param MainResourceInterface $mainResource
     * @param string $basketClause
     * @return bool
     */
    public function doesExistOnView(MainResourceInterface $mainResource, string $basketClause): bool
    {
        return $this->doesExistOnView;
    }

    /**
     * @param int $resId
     * @return MainResourceInterface|null
     */
    public function getMainResourceByResId(int $resId): ?MainResourceInterface
    {
        return $this->mainResource;
    }

    public function getMainResourcesByResIds(array $resIds): array
    {
        return $this->mainResources;
    }

    /**
     * @param MainResourceInterface $mainResource
     * @return bool
     */
    public function isMainResourceSigned(MainResourceInterface $mainResource): bool
    {
        return $this->isResourceSigned;
    }

    /**
     * @param MainResourceInterface $mainResource
     * @return void
     */
    public function removeSignatureBookLink(MainResourceInterface $mainResource): void
    {
        $this->isSignatureBookLinkRemoved = true;
    }

    /**
     * @param int $resId
     * @return int|null
     */
    public function getLastNotAnnotatedResourceVersionByResId(int $resId): ?int
    {
        return 1;
    }

    public function getDocumentByResIdAndVersion(int $resId, int $version): ?Document
    {
        return $this->document;
    }

    public function getOnViewByClause(array $where, array $data): array
    {
        return array_map(
            fn(array $value) => (new MainResource())->setResId($value['res_id']),
            $this->onViewMainResources
        );
    }

    public function updateMainResourceStatus(MainResourceInterface $mainResource, string $status): void
    {
        $this->newStatus = $status;
    }
}
