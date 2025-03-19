import { Component, OnInit, Inject, ViewChild } from '@angular/core';
import { TranslateService } from '@ngx-translate/core';
import { NotificationService } from '@service/notification/notification.service';
import { MAT_LEGACY_DIALOG_DATA as MAT_DIALOG_DATA, MatLegacyDialogRef as MatDialogRef } from '@angular/material/legacy-dialog';
import { HttpClient } from '@angular/common/http';
import { NoteEditorComponent } from '../../notes/note-editor.component';
import { catchError, finalize, tap } from 'rxjs/operators';
import { of } from 'rxjs';
import { FunctionsService } from '@service/functions.service';
import { SessionStorageService } from '@service/session-storage.service';

@Component({
    templateUrl: 'send-shipping-action.component.html',
    styleUrls: ['send-shipping-action.component.scss'],
})
export class SendShippingActionComponent implements OnInit {

    @ViewChild('noteEditor', { static: false }) noteEditor: NoteEditorComponent;

    shippings: ShippingConfigInterface[] = [{
        id: null,
        label: '',
        description: '',
        options: {
            shapingOptions: [],
            sendMode: '',
        },
        fee: 0,
        account: {
            id: '',
            password: ''
        },
    }];

    currentShipping: ShippingConfigInterface = null;

    entitiesList: string[] = [];
    attachList: AttachListInterface[] = [];

    mailsNotSend: {
        resId: number,
        chrono: string,
        reason: string
    }[] = [];

    integrationsInfo: { inShipping: { icon: string } } = {
        inShipping: {
            icon: 'fas fa-shipping-fast'
        }
    };

    fatalError: { reason: string } = null;

    loading: boolean = false;
    invalidEntityAddress: boolean = false;
    canGoToNextRes: boolean = false;
    showToggle: boolean = false;
    inLocalStorage: boolean = false;

    constructor(
        public translate: TranslateService,
        public http: HttpClient,
        private notify: NotificationService,
        public dialogRef: MatDialogRef<SendShippingActionComponent>,
        @Inject(MAT_DIALOG_DATA) public data: any,
        public functions: FunctionsService,
        private sessionStorage: SessionStorageService
    ) { }

    async ngOnInit(): Promise<void> {
        this.loading = true;
        this.showToggle = this.data.additionalInfo.showToggle;
        this.canGoToNextRes = this.data.additionalInfo.canGoToNextRes;
        this.inLocalStorage = this.data.additionalInfo.inLocalStorage;
        await this.checkShipping();
    }

    onSubmit(): void {
        this.loading = true;
        if (this.data.resIds.length > 0) {
            this.sessionStorage.checkSessionStorage(this.inLocalStorage, this.canGoToNextRes, this.data);
            this.executeAction();
        }
    }

    checkShipping(): Promise<boolean> {
        this.loading = true;
        return new Promise((resolve) => {
            this.http.post(`../rest/resourcesList/users/${this.data.userId}/groups/${this.data.groupId}/baskets/${this.data.basketId}/actions/${this.data.action.id}/checkShippings`, { resources: this.data.resIds }).pipe(
                tap((data: any) => {
                    if (!this.functions.empty(data.fatalError)) {
                        this.fatalError = data;
                        this.shippings = [];
                    } else {
                        this.shippings = data.shippingTemplates;
                        this.mailsNotSend = data.canNotSend;
                        this.entitiesList = data.entities;
                        this.attachList = data.resources;
                        this.invalidEntityAddress = data.invalidEntityAddress;
                    }
                }),
                finalize(() => {
                    this.loading = false;
                    resolve(true);
                }),
                catchError((err: any) => {
                    this.notify.handleSoftErrors(err);
                    this.dialogRef.close();
                    resolve(false);
                    return of(false);
                })
            ).subscribe();
        })
    }

    executeAction(): void {
        let realResSelected: number[] = this.attachList.filter((attach: AttachListInterface) => attach.type === 'attachment').map((e: AttachListInterface) => e.res_id_master);

        realResSelected = realResSelected.concat(this.attachList.filter((attach: AttachListInterface) => attach.type === 'mail').map((e: AttachListInterface) => e.res_id));

        this.http.put(this.data.processActionRoute, { resources: realResSelected, data: { shippingTemplateId: this.currentShipping.id }, note: this.noteEditor.getNote() }).pipe(
            tap((data: any) => {
                if (data && data.errors != null) {
                    this.notify.error(data.errors);
                } else {
                    this.dialogRef.close(realResSelected);
                }
            }),
            finalize(() => this.loading = false),
            catchError((err: any) => {
                this.notify.handleSoftErrors(err);
                return of(false);
            })
        ).subscribe();
    }

    toggleIntegration(integrationId: string): void {
        this.http.put('../rest/resourcesList/integrations', { resources: this.data.resIds, integrations: { [integrationId]: !this.data.resource.integrations[integrationId] } }).pipe(
            tap(async () => {
                this.data.resource.integrations[integrationId] = !this.data.resource.integrations[integrationId];
                this.currentShipping = null;
                await this.checkShipping();
            }),
            catchError((err: any) => {
                this.notify.handleSoftErrors(err);
                return of(false);
            })
        ).subscribe();
    }

    isValid(): boolean {
        if (this.functions.empty(this.currentShipping)) {
            return false;
        }

        const isValidAttachList: boolean = this.attachList.length > 0 && this.attachList.length > this.mailsNotSend.length;
        const sendMode: string = this.currentShipping?.options?.sendMode ?? '';
        const requiresValidAddress: boolean = ['digital_registered_mail', 'digital_registered_mail_with_AR'].indexOf(sendMode) > -1;

        return requiresValidAddress ? isValidAttachList && !this.invalidEntityAddress : isValidAttachList;
    }
}

export interface ShippingConfigInterface {
    id: number,
    label: string;
    description: string;
    options: {
        shapingOptions: string[];
        sendMode: string;
    };
    fee: number;
    account: {
        id: string;
        password: string;
    };
}

export interface AttachListInterface {
    res_id: number;
    res_id_master: number;
    chrono: string;
    title: string;
    type: string;
    docserver_id: string;
    integrations: object;
}
