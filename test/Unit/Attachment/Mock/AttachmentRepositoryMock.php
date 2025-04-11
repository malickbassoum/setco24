<?php

declare(strict_types=1);

namespace MaarchCourrier\Tests\Unit\Attachment\Mock;

use DateTimeImmutable;
use MaarchCourrier\Attachment\Domain\Attachment;
use MaarchCourrier\Attachment\Domain\AttachmentType;
use MaarchCourrier\Core\Domain\Attachment\Port\AttachmentInterface;
use MaarchCourrier\Core\Domain\Attachment\Port\AttachmentRepositoryInterface;
use MaarchCourrier\Core\Domain\MainResource\Port\MainResourceInterface;
use MaarchCourrier\DocumentStorage\Domain\Document;
use MaarchCourrier\MainResource\Domain\Integration;
use MaarchCourrier\MainResource\Domain\MainResource;
use MaarchCourrier\User\Domain\User;

class AttachmentRepositoryMock implements AttachmentRepositoryInterface
{
    /**
     * @var AttachmentInterface[]
     */
    public array $attachmentsInSignatureBook = [];
    public array $attachmentsInMaileva = [];
    /**
     * @var AttachmentInterface[]
     */
    public array $attachmentsInSignatureBookWithAnInternalParapheur = [];
    public ?AttachmentInterface $attachment = null;
    public bool $resourceUpdated = false;
    public bool $isAttachmentSigned = false;
    public bool $resIdConcordingWithResIdMaster = true;
    public bool $attachmentNotExists = false;
    public bool $isSignatureBookLinkRemoved = false;

    /**
     * @return AttachmentInterface[]
     */
    public function getAttachmentsInSignatureBookByMainResource(MainResourceInterface $mainResource): array
    {
        return $this->attachmentsInSignatureBook;
    }

    public function getAttachmentsWithAnInternalParapheur(MainResourceInterface $mainResource): array
    {
        return $this->attachmentsInSignatureBookWithAnInternalParapheur;
    }

    public function getAttachmentByResId(int $resId): ?AttachmentInterface
    {
        if ($this->attachmentNotExists) {
            return null;
        }
        if ($this->attachment == null) {
            $user = (new User())
                ->setId(1);
            $this->attachment = (new Attachment())
                ->setResId(1)
                ->setTitle('Demande de document')
                ->setChrono('MAARCH/2024/1')
                ->setStatus('A_TRA')
                ->setMainResource(
                    (new MainResource())
                        ->setResId(100)
                        ->setSubject('Courrier Test')
                        ->setTypist($user)
                        ->setChrono('MAARCH/2024/100')
                        ->setDocument(
                            (new Document())
                                ->setDocserverId('docserver-id')
                                ->setFileName('the-file.pdf')
                                ->setPath('file-path/')
                                ->setFileExtension('pdf')
                                ->setFingerprint('123azertyuiop')
                        )
                        ->setIntegration((new Integration())->setInSignatureBook(false))
                        ->setCreationDate(new DateTimeImmutable())
                        ->setModificationDate(new DateTimeImmutable())
                )
                ->setTypist($user)
                ->setRelation(1)
                ->setType(
                    (new AttachmentType())
                        ->setType('response_project')
                        ->setLabel('Projet de réponse')
                        ->setSignable(true)
                )
                ->setDocument(
                    (new Document())
                        ->setDocserverId('docserver-id')
                        ->setFileName('the-file.pdf')
                        ->setPath('file-path/')
                        ->setFileExtension('pdf')
                        ->setFingerprint('123azertyuiop')
                )
                ->setCreationDate(new DateTimeImmutable())
                ->setModificationDate(new DateTimeImmutable());
        }
        return $this->attachment;
    }

    public function updateAttachment(AttachmentInterface $attachment, array $values): AttachmentInterface
    {
        $this->resourceUpdated = true;
        foreach ($values as $key => $value) {
            switch ($key) {
                case 'title':
                    $attachment->setTitle($value);
                    break;
                case 'status':
                    $attachment->setStatus($value);
                    break;
                case 'relation':
                    $attachment->setRelation($value);
                    break;
                case 'external_id':
                    $externalId = json_decode($value, true)['internalParapheur'];
                    $attachment->setExternalDocumentId($externalId);
                    break;
                case 'external_state':
                    $attachment->setExternalState(json_decode($value, true));
                    break;
                case 'isAnnotated':
                    $attachment->setIsAnnotated($value);
                    break;
                default :
                    break;
            }
        }
        return $attachment;
    }

    public function isSigned(AttachmentInterface $attachment): bool
    {
        return $this->isAttachmentSigned;
    }

    public function checkConcordanceResIdAndResIdMaster(
        AttachmentInterface $attachment,
        MainResourceInterface $mainResource
    ): bool {
        return $this->resIdConcordingWithResIdMaster;
    }

    public function removeSignatureBookLink(AttachmentInterface $attachment): void
    {
        $this->isSignatureBookLinkRemoved = true;
    }

    public function getLastNotAnnotatedAttachmentByResId(int $resId): ?AttachmentInterface
    {
        if ($this->attachmentNotExists) {
            return null;
        }
        return $this->attachment;
    }

    public function getSignAttachmentByOriginId(int $originId): ?AttachmentInterface
    {
        if ($this->attachmentNotExists) {
            return null;
        }
        return $this->attachment;
    }

    public function getAttachmentsForMaileva(MainResourceInterface $mainResource): array
    {
        return $this->attachmentsInMaileva;
    }
}
