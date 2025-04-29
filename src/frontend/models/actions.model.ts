import { ResourceInformationInterface } from "@models/resource-information.model";
import { AttachmentInterface } from "@models/attachment.model";
import { ShippingDataInterface } from "@models/shipping.model";

export interface Action {
    id: number;
    label: string;
    categories: string[];
    component: string;
}

export interface DataToSendActionInterface {
    note: {
        content: string,
        entities: any[]
    },
    resources: any[]
    data: any;
}

export interface VisaCircuitActionDataToSendInterface extends DataToSendActionInterface {
    data : VisaCircuitActionObjectInterface;
}

export interface VisaCircuitActionObjectInterface {
    [key:number]: {
        resId: number;
        resIdMaster: number;
        isAttachment: boolean;
        documentId: number;
        cookieSession: string;
        hashSignature: string;
        signatureContentLength: number;
        signatureFieldName: string;
        signature: any[];
        certificate: string;
        tmpUniqueId: string;
        fileContentWithAnnotations: string;
    }[],
    digitalCertificate: boolean;
}

export interface ContinueVisaCircuitStampsInterface {
    encodedImage: string;
    width: string;
    height: string;
    positionX: string;
    positionY: string;
    type: string;
    page: number;
}

export interface MessageActionInterface {
    id : string;
    data?: any;
}

export class MessageAction implements MessageActionInterface {
    id: string = '';
    data?: any = null;

    constructor() {}
}

export interface DatasActionSendInterface {
    title?: string;
    resIds: number[];
    selectedRes?: number[];
    resource: ResourceInformationInterface,
    action: Action,
    userId: number,
    groupId: number,
    basketId: number,
    indexActionRoute: string,
    processActionRoute: string,
    additionalInfo: {
        showToggle: boolean,
        inLocalStorage: boolean,
        canGoToNextRes: boolean
    },
    docsToSign?: AttachmentInterface[],
    shippingData?: ShippingDataInterface,
}


