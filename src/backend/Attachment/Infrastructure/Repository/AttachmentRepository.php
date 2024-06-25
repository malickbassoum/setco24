<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief AttachmentRepository class
 * @author dev@maarch.org
 */

declare(strict_types=1);

namespace MaarchCourrier\Attachment\Infrastructure\Repository;

use Attachment\models\AttachmentModel;
use Attachment\models\AttachmentTypeModel;
use DateTimeImmutable;
use Exception;
use MaarchCourrier\Attachment\Domain\Attachment;
use MaarchCourrier\Attachment\Domain\AttachmentType;
use MaarchCourrier\Core\Domain\Attachment\Port\AttachmentInterface;
use MaarchCourrier\Core\Domain\Attachment\Port\AttachmentRepositoryInterface;
use MaarchCourrier\Core\Domain\MainResource\Port\MainResourceInterface;
use MaarchCourrier\Core\Domain\MainResource\Port\MainResourceRepositoryInterface;
use MaarchCourrier\Core\Domain\User\Port\UserRepositoryInterface;
use MaarchCourrier\DocumentStorage\Domain\Document;

class AttachmentRepository implements AttachmentRepositoryInterface
{
    /**
     * @param UserRepositoryInterface $userRepository
     */
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
        private readonly MainResourceRepositoryInterface $mainResourceRepository
    ) {
    }

    /**
     * @param MainResourceInterface $mainResource
     * @return Attachment[]
     * @throws Exception
     */
    public function getAttachmentsInSignatureBookByMainResource(MainResourceInterface $mainResource): array
    {
        $attachmentTypes = AttachmentTypeModel::get(['select' => ['type_id', 'label', 'signable']]);
        $attachmentTypes = array_column($attachmentTypes, null, 'type_id');

        foreach ($attachmentTypes as $type => $attachmentType) {
            $attachmentTypes[$type] = (new AttachmentType())
                ->setType($type)
                ->setLabel($attachmentType['label'])
                ->setSignable($attachmentType['signable']);
        }

        $data = AttachmentModel::get([
            'select' => ['*'],
            'where'  => ['res_id_master = ?', 'in_signature_book = ?', "status not in ('DEL', 'TMP', 'OBS', 'SIGN')"],
            'data'   => [$mainResource->getResId(), 'true']
        ]);

        /** @var Attachment[] $attachments */
        $attachments = [];
        foreach ($data as $attachment) {
            $typist = $this->userRepository->getUserById((int)$attachment['typist']);

            $document = (new Document())
                ->setFileName($attachment['filename'])
                ->setFileExtension($attachment['format']);

            $checkExternalDocumentId = json_decode($attachment['external_id'], true);
            $externalDocumentId = null;

            if (!empty($checkExternalDocumentId)) {
                $externalDocumentId = (int)($checkExternalDocumentId['internalParapheur']) ?? null;
            }

            $attachments[] = (new Attachment())
                ->setResId($attachment['res_id'])
                ->setMainResource($mainResource)
                ->setTitle($attachment['title'])
                ->setChrono($attachment['identifier'] ?? '')
                ->setTypist($typist)
                ->setRelation($attachment['relation'])
                ->setType($attachmentTypes[$attachment['attachment_type']])
                ->setDocument($document)
                ->setExternalDocumentId($externalDocumentId)
                ->setStatus($attachment['status'])
                ->setOriginId($attachment['origin_id'])
                ->setVersion($attachment['relation'])
                ->setCreationDate(new DateTimeImmutable($attachment['creation_date']))
                ->setModificationDate(new DateTimeImmutable($attachment['modification_date']));
        }

        return $attachments;
    }

    public function getAttachmentByResId(int $resId): ?AttachmentInterface
    {
        $attachmentTypes = AttachmentTypeModel::get(['select' => ['type_id', 'label', 'signable']]);
        $attachmentTypes = array_column($attachmentTypes, null, 'type_id');

        foreach ($attachmentTypes as $type => $attachmentType) {
            $attachmentTypes[$type] = (new AttachmentType())
                ->setType($type)
                ->setLabel($attachmentType['label'])
                ->setSignable($attachmentType['signable']);
        }

        $data = AttachmentModel::getById([
            'id'     => $resId,
            'select' =>
                [
                    'res_id_master', 'title', 'typist', 'identifier', 'recipient_id', 'recipient_type',
                    'format', 'status', 'origin', 'origin_id', 'relation', 'attachment_type', 'external_id'
                ]
        ]);

        if (empty($data)) {
            return null;
        }

        $typist = $this->userRepository->getUserById((int)$data['typist']);
        $externalId = json_decode($data['external_id'], true);
        $externalId = !empty($externalId['internalParapheur']) ? $externalId['internalParapheur'] : null;

        $mainResource = $this->mainResourceRepository->getMainResourceByResId($data['res_id_master']);

        return (new Attachment())
            ->setTitle($data['title'])
            ->setResId($resId)
            ->setTypist($typist)
            ->setRelation($data['relation'])
            ->setExternalDocumentId($externalId)
            ->setRecipientId($data['recipient_id'])
            ->setRecipientType($data['recipient_type'])
            ->setStatus($data['status'])
            ->setChrono($data['identifier'] ?? '')
            ->setType($attachmentTypes[$data['attachment_type']])
            ->setOriginId($data['origin_id'])
            ->setMainResource($mainResource);
    }

    public function updateAttachment(AttachmentInterface $attachment, array $values): AttachmentInterface
    {
        AttachmentModel::update([
            'set'   => $values,
            'where' => ['res_id = ?'],
            'data'  => [$attachment->getResId()]
        ]);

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
                    if (!empty(json_decode($value, true)['internalParapheur'])) {
                        $externalId = json_decode($value, true)['internalParapheur'];
                        $attachment->setExternalDocumentId($externalId);
                    } else {
                        $attachment->setExternalDocumentId(null);
                    }

                    break;
                default:
                    break;
            }
        }
        return $attachment;
    }

    public function isSigned(AttachmentInterface $attachment): bool
    {
        return ($attachment->getStatus() === 'SIGN');
    }

    public function checkConcordanceResIdAndResIdMaster(
        AttachmentInterface $attachment,
        MainResourceInterface $mainResource
    ): bool {
        return ($attachment->getMainResource()->getResId() === $mainResource->getResId());
    }
}
