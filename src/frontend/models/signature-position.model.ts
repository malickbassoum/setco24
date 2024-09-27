export interface SignaturePositionInterface {
    sequence: number;
    page: number;
    positionX: number;
    positionY: number;
}

export class SignaturePosition implements SignaturePositionInterface {
    sequence: number = null;
    page: number = null;
    positionX: number = null;
    positionY: number = null;
}