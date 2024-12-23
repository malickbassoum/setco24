import { Attachment } from "@models/attachment.model";
import { SignatureBookContentHeader, SignatureBookContentHeaderInterface } from "@models/signature-book.model";

/**
 * Helper function to map attachment data
 * @param data
 * @returns Attachment
 */
export function mapAttachment(data: any): Attachment {
    return new Attachment({
        resId: data.resId,
        resIdMaster: data.resIdMaster ?? data.resId,
        signedResId: data.signedResId,
        chrono: data.chrono,
        title: data.title,
        type: data.type,
        typeLabel: data.typeLabel,
        canConvert: data.isConverted,
        canDelete: data.canDelete,
        canUpdate: data.canModify,
        hasDigitalSignature: data.hasDigitalSignature,
        stamps: [],
        isAttachment: data.resIdMaster !== null,
        externalDocumentId: data.externalDocumentId ?? null,
        fileInformation: data.creationDate ? mapFileInfo({ creationDate: data.creationDate, user: data.creator, version: data.version, format: data.originalFormat }) : null,
        signaturePositions: data.signaturePositions ?? [],
        annotations: data.annotations ?? null,
        versions: mapVerions(data.versions) ?? []
    });
}

/**
 * Helper function to map content header data
 * @param data
 * @returns SignatureBookContentHeader
 */
export function mapFileInfo(data: { creationDate: string, user: { id: number, label: string }, version: number, format: string }): SignatureBookContentHeaderInterface {
    return new SignatureBookContentHeader ({
        typistId: data.user.id,
        typistLabel: data.user.label,
        creationDate: data.creationDate,
        format: data.format,
        version: data.version
    });
}

/**
 * Helper function to map versions data
 * @param versions
 * @returns { resId: number, relation: number }[]
 */

export function mapVerions(versions: { res_id: number, relation: number }[]): { resId: number, relation: number }[] {
    if (versions.length === 0) {
        return [];
    }
    return versions.map((data: { res_id: number, relation: number }) => ({
        resId: data.res_id,
        relation: data.relation
    }));
}
