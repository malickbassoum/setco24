import { Attachment, AttachmentInterface } from "@models/attachment.model";
import { SignatureBookContentHeader, SignatureBookContentHeaderInterface } from "@models/signature-book.model";
import { SignatureBookService } from "./signature-book.service";

// Helper function to map attachment data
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
        stamps: [],
        isAttachment: data.resIdMaster !== null,
        externalDocumentId: data.externalDocumentId ?? null,
        fileInformation: null
    });
}

export async function mapFileInfo(data: any, attachment:AttachmentInterface, service: SignatureBookService): Promise<SignatureBookContentHeaderInterface> {
    return new SignatureBookContentHeader ({
        typistLabel: data.typistLabel,
        creationDate: data.creationDate,
        format: data.format,
        version: data.relation ? data.relation : await service.getFileVersion(attachment.resId)
    });
}
