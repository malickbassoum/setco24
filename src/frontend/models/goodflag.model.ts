export interface GoodFlagTemplateInterface {
    id: number;
    label: string;
    description: string;
    signatureProfileId: string;
    consentPageId: string;
}

export interface GoodFlagConfigurationInterface {
    url: string;
    accessToken: string;
    tenantId: string
}

export interface GoodFlagConsentPageInterface {
    id: string;
    label: string
}

export interface ConsentPageInterface {
    id: string;
    name: string;
    created: string;
    updated: string;
    stepType: string;
    signingMode: string;
    authenticateUser: boolean;
    isDisabled: boolean;
    allowOrganization: boolean;
    strictCertificateControl: boolean;
    keystoreTypes: string[];

}