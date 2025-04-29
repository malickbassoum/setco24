export interface ShippingDataInterface {
    id: number;
    sendingId: string;
    creationDate: string;
    sendDate: string;
    recipients: string[][];
    sender: string;
}

export interface ShippingHistoryInterface {
    status: string;
    eventType: string;
    eventDate: string;
}

export interface ShippingAttachmentInterface {
    resId: number;
    title: string;
    filesize: string;
}

export interface ShippingStatusesInterface {
    id: string;
    identifier: number;
    label_status: string;
}