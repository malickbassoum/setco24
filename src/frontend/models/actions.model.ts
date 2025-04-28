import { ResourceInformationInterface } from "@models/resource-information.model";
import { AttachmentInterface } from "@models/attachment.model";

export interface ActionHistory {
    id: number,
    label: string,
}

export interface Action {
    id: number,
    label: string,
    component: string,
    categories: string[], //?
}

//this.http.get('../rest/indexing/groups/' + this.currentGroupId + '/actions').pipe(
export interface SelectedAction {
    id: number,
    label: string,
    component: string,
    categories: string[],
    categoryUse: string[],
    enabled?: boolean,
    default: boolean,
}
export interface DataToSendActionInterface {
    note: {
        content: string,
        entities: any[]
    },
    resources: any[]
    data: any;
}

// this.http.get('../rest/baskets/' + this.id + '/groups')
//this.http.get('../rest/actions').pipe(
export interface ActionAdmin {
    id: number,
    label_action: string,
    component: string,
    keyword: string,
    history: string, // 'Y'
    id_status: string,
    is_system: string, // 'N'
    action_page: string,
    parameters: JSON,
    where_clause: string,
    used_in_basketlist: boolean, // 'Y' or 'N' en BdD
    used_in_action_page: boolean, // 'Y' or 'N' en BdD
    default_action_list: boolean, // 'Y' or 'N' en BdD
    statuses: any[],
    redirects: {
        entity_id: string,
        action_id: number,
        keyword: string,
        redirect_mode: string
    }[],
    checked: boolean,
}

export interface BasketGroupListActionInterface {
    id: number,
    type: string,
    actionPage: string,
    defaultActionList: boolean,
}

export interface ActionPages {
    id: string,
    label: string,
    name: string,
    component: string,
    category: 'application' | 'acknowledgementReceipt' | 'externalSignatoryBook' | 'visa' | 'avis' | 'maileva' | 'alfresco' | 'multigest' | 'registeredMail' | 'recordManagement' | 'diffusionList',
    description: string,
}

// src/frontend/app/administration/action/action-administration.component.ts
// provient de data.action de this.http.get('../rest/initAction')
export interface ActionInfos {
    id: string,
    label_action: string,
    keyword: string,
    component: string,
    history: string, // 'Y' or 'N'
    id_status: string,
    is_system: boolean,
    action_page: string,
    actionPageId: string,
    actionPageGroup: string,
    actionCategories?: string[],
    parameters: {
        lockVisaCircuit?: boolean,
        keepDestForRedirection?: boolean,
        keepCopyForRedirection?: boolean,
        keepOtherRoleForRedirection?: boolean,
        filterAbsentUsers?: boolean,

        fillRequiredFields?: {
            id: string, 
            value: string
        }[],
        requiredFields?: {
            id: string, 
            value: string
        }[],
        canAddCopies?: boolean,
        mode?: any, // ???
        intermediateStatus?: {
            actionStatus: any, // ??
            mailevaStatus: {
                id: string,
                label: string,
                actionStatus: string,
                disabled: false
            }[],
        },
        finalStatus?: {
            actionStatus: any, // ??
            mailevaStatus: {
                id: string,
                label: string,
                actionStatus: string,
                disabled: false
            }[],
        },
        errorStatus?: {
            actionStatus: any, // ??
            mailevaStatus: {
                id: string,
                label: string,
                actionStatus: string,
                disabled: false
            }[],
        },
        successStatus?: {
            actionStatus: any, // ??
            mailevaStatus: {
                id: string,
                label: string,
                actionStatus: string,
                disabled: false
            }[],
        },
        

    },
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
    resIds: number[];
    selectedRes?: number[];
    resource: ResourceInformationInterface,
    docsToSign?: AttachmentInterface[],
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
    }
}


