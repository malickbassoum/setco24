import { Component, OnInit, Inject, ViewChild, ViewContainerRef, OnDestroy, AfterViewInit, ElementRef } from '@angular/core';
import { TranslateService } from '@ngx-translate/core';
import { NotificationService } from '@service/notification/notification.service';
import {
    MAT_LEGACY_DIALOG_DATA as MAT_DIALOG_DATA,
    MatLegacyDialogRef as MatDialogRef,
} from '@angular/material/legacy-dialog';
import { HttpClient } from '@angular/common/http';
import { NoteEditorComponent } from '../../../notes/note-editor.component';
import { tap, finalize, catchError } from 'rxjs/operators';
import { Subscription, of } from 'rxjs';
import { FunctionsService } from '@service/functions.service';
import { VisaWorkflowComponent } from '../../../visa/visa-workflow.component';
import { PluginManagerService } from '@service/plugin-manager.service';
import { AuthService } from '@service/auth.service';
import { HeaderService } from '@service/header.service';
import { SignatureBookService } from '@appRoot/signatureBook/signature-book.service';
import { ContinueVisaCircuitDataToSendInterface, ContinueVisaCircuitObjectInterface } from "@models/actions.model";
import { MatSidenav } from "@angular/material/sidenav";
import { Attachment } from "@models/attachment.model";
import { MaarchPluginFortifyInterface, WorkflowItemsInterface } from '@models/maarch-plugin-fortify-model';
import { StripTagsPipe } from 'ngx-pipes';
import { Router } from '@angular/router';
import { PrivilegeService } from "@service/privileges.service";
import { UserStampInterface } from '@models/user-stamp.model';
import { UserWorkflowInterface } from '@models/user-workflow.model';
import { SignaturePositionInterface } from '@models/signature-position.model';

@Component({
    templateUrl: 'continue-visa-circuit-action-new-sb.component.html',
    styleUrls: ['continue-visa-circuit-action-new-sb.component.scss'],
    providers: [StripTagsPipe]
})
export class ContinueVisaCircuitActionNewSbComponent implements OnInit, OnDestroy, AfterViewInit {
    @ViewChild('myPlugin', { read: ViewContainerRef, static: false }) myPlugin: ViewContainerRef;
    @ViewChild('noteEditor', { static: false }) noteEditor: NoteEditorComponent;
    @ViewChild('appVisaWorkflow', { static: false }) appVisaWorkflow: VisaWorkflowComponent;
    @ViewChild('snav2', { static: false }) public snav2: MatSidenav;
    @ViewChild('stampsContainer', { static: false }) stampsContainer: ElementRef;

    subscription: Subscription;

    loading: boolean = false;

    resourcesMailing: any[] = [];
    resourcesWarnings: any[] = [];
    resourcesErrors: any[] = [];

    noResourceToProcess: boolean = null;
    componentInstance: any = null;

    parameters: { digitalCertificate: boolean, stampSelection: boolean } = {
        digitalCertificate: true,
        stampSelection: false
    }

    noteExpanded: boolean = false;

    visaWorkflow: { currentUserIndex: number, items: WorkflowItemsInterface[] } = { currentUserIndex: 0, items: [] };

    isEmptyWorkflow: boolean = false;

    isModalCanceled: boolean = false;

    selectedStamp: UserStampInterface = null;

    hideLeftScroll: boolean = true;
    hideRightScroll: boolean = false;

    docsToSignWithEmptyStamps: number[] = [];
    visaWorkflowByResource: UserWorkflowInterface[] = [];

    constructor(
        public translate: TranslateService,
        public http: HttpClient,
        public dialogRef: MatDialogRef<ContinueVisaCircuitActionNewSbComponent>,
        @Inject(MAT_DIALOG_DATA) public data: any,
        public functions: FunctionsService,
        public signatureBookService: SignatureBookService,
        private notify: NotificationService,
        private pluginManagerService: PluginManagerService,
        private authService: AuthService,
        private headerService: HeaderService,
        private router: Router,
        private privilegeService: PrivilegeService
    ) {}

    async ngOnInit(): Promise<void> {
        this.loading = true;
        if (this.router.url.indexOf('basketList') > -1) {
            this.signatureBookService.selectedResources = [];
            for (let i = 0; i < this.data.resIds.length; i++) {
                await this.signatureBookService.toggleSelection(true, this.data.userId, this.data.groupId, this.data.basketId, this.data.resIds[i]);
            }
            this.data = {
                ... this.data,
                resource: {
                    docsToSign: this.signatureBookService.selectedResources
                }
            }
        }
        await this.checkSignatureBook();
        this.loading = false;
    }

    ngAfterViewInit(): void {
        this.checkScrollButtons();
    }

    checkSignatureBook(): Promise<boolean> {
        this.resourcesErrors = [];
        this.resourcesWarnings = [];

        return new Promise((resolve) => {
            this.http
                .post(
                    '../rest/resourcesList/users/' +
                        this.data.userId +
                        '/groups/' +
                        this.data.groupId +
                        '/baskets/' +
                        this.data.basketId +
                        '/actions/' +
                        this.data.action.id +
                        '/checkContinueVisaCircuit',
                    { resources: this.data.resIds }
                )
                .pipe(
                    tap((data: any) => {
                        if (!this.functions.empty(data.resourcesInformations.warning)) {
                            this.resourcesWarnings = (data.resourcesInformations.warning as any[]).filter((warning: any) => warning.reason !== 'userHasntSigned');
                        }

                        if (!this.functions.empty(data.resourcesInformations.error)) {
                            this.resourcesErrors = data.resourcesInformations.error;
                            this.noResourceToProcess = this.resourcesErrors.length === this.data.resIds.length;

                            const ignoredResources: number[] = this.resourcesErrors.filter((error: { reason: string}) => error.reason !== 'noSignaturePositionsAvailable').map((item: any) => item.res_id);
                            this.data.resource.docsToSign = this.data.resource.docsToSign.filter((attachment: Attachment) => ignoredResources.indexOf(attachment.resId) === -1);
                        }
                        if (data.resourcesInformations.success) {
                            data.resourcesInformations.success.forEach((value: any) => {
                                if (value.mailing) {
                                    this.resourcesMailing.push(value);
                                }
                            });
                        }

                        if (!this.functions.empty(data.visaWorkflow)) {
                            this.visaWorkflowByResource = data.visaWorkflow;
                            this.setVisaWorkflow(data);
                        }

                        if (this.data.resource.docsToSign.length > 0 && (this.data.resource.docsToSign as Attachment[]).every((attachment: Attachment) => this.functions.empty(attachment.visaWorkflow))) {
                            this.isEmptyWorkflow = true;
                        }

                        this.docsToSignWithEmptyStamps = this.data.resource.docsToSign.filter((resource: Attachment) => this.functions.empty(resource.stamps)).map((item: Attachment) => item.resId);

                        resolve(true);
                    }),
                    catchError((err: any) => {
                        this.notify.handleSoftErrors(err);
                        resolve(false);
                        this.dialogRef?.close();
                        return of(false);
                    })
                ).subscribe();
        });
    }

    async onSubmit(): Promise<void> {
        this.loading = true;
        const realResSelected: number[] = this.data.resIds.filter(
            (resId: any) => this.resourcesErrors.map((resErr) => resErr.res_id).indexOf(resId) === -1
        );
        this.noteExpanded = true;
        this.signatureBookService.config.url = this.signatureBookService.config.url?.replace(/\/$/, '')
        this.componentInstance = await this.pluginManagerService.initPlugin(
            'maarch-plugins-fortify',
            this.myPlugin,
            this.setPluginData()
        );
        if (this.componentInstance) {
            this.componentInstance
                .open()
                .pipe(
                    tap((data: any) => {
                        if (!this.functions.empty(data) && typeof data === 'object') {
                            this.executeAction(realResSelected, this.formatDataToSend(data));
                        } else {
                            this.loading = false;
                            this.noteExpanded = false;
                        }
                    }),
                    catchError((err: any) => {
                        this.notify.handleSoftErrors(err);
                        return of(false);
                    })
                ).subscribe();
        } else {
            this.loading  = false;
            this.noteExpanded = false;
        }
    }

    executeAction(realResSelected: number[], objToSend: ContinueVisaCircuitObjectInterface = null): void {
        const dataToSend : ContinueVisaCircuitDataToSendInterface = {
            resources : realResSelected,
            note: this.noteEditor.getNote(),
            data: { ...objToSend, digitalCertificate: this.parameters.digitalCertificate },
        };
        this.http
            .put(this.data.processActionRoute, dataToSend)
            .pipe(
                tap((data: any) => {
                    if (!data) {
                        this.dialogRef.close(realResSelected);
                    }
                    if (data && data.errors != null) {
                        this.notify.error(data.errors);
                    }
                }),
                finalize(() => (this.loading = false)),
                catchError((err: any) => {
                    this.loading = false;
                    this.noteExpanded = false;
                    this.notify.handleSoftErrors(err);
                    return of(false);
                })
            )
            .subscribe();
    }

    formatDataToSend(data: any[]): ContinueVisaCircuitObjectInterface {
        const formatedData: ContinueVisaCircuitObjectInterface = {} as ContinueVisaCircuitObjectInterface;

        for (const item of data) {
            const mainDocResId: number = item.resIdMaster ?? item.resId;
            if (!formatedData[mainDocResId]) {
                formatedData[mainDocResId] = [];
            }
            formatedData[mainDocResId].push(item);
        }
        return formatedData;
    }

    isValidAction(): boolean {
        return !this.noResourceToProcess;
    }

    atLeastOneDocumentHasNoStamp(): boolean {
        if (this.data.resource.length > 0) {
            if (this.data.resource.docsToSign.length > 0) {
                return (this.data.resource.docsToSign as Attachment[]).some((resource: Attachment) => resource.stamps.length === 0);
            }
        }
        return false;
    }

    atLeastOneDocumentHasDigitalSignature(): boolean {
        if (this.data.resource.docsToSign.length > 0) {
            return (this.data.resource.docsToSign as Attachment[]).some((resource: Attachment) => resource.hasDigitalSignature === true);
        }
        return false;
    }

    setPluginData(): MaarchPluginFortifyInterface {
        if (!this.canShowDigitalCertificate()) {
            this.parameters.digitalCertificate = false;
            this.parameters.stampSelection = false;
            this.selectedStamp = null;
        }
        const data: MaarchPluginFortifyInterface = {
            functions: this.functions,
            notification: this.notify,
            translate: this.translate,
            pluginUrl: this.authService.maarchUrl.replace(/\/$/, '') + '/plugins/maarch-plugins',
            additionalInfo: {
                resources: this.data.resource.docsToSign,
                sender: `${this.headerService.user.firstname} ${this.headerService.user.lastname}`,
                externalUserId: this.headerService.user.externalId,
                signatureBookConfig: this.signatureBookService.config,
                digitalCertificate: this.parameters.digitalCertificate,
            },
        };
        return data;
    }

    canShowDigitalCertificate(): boolean {
        if (this.data.resIds.length === 1) {
            return this.visaWorkflow.items[this.visaWorkflow.currentUserIndex]?.mode === 'sign' && this.privilegeService.hasCurrentUserPrivilege('sign_document')
        } else {
            if (this.hasOnlyVisaUsers()) {
                this.parameters.digitalCertificate = false;
                this.parameters.stampSelection = false;
                this.selectedStamp = null;
                return false;
            }
            return this.privilegeService.hasCurrentUserPrivilege('sign_document');
        }
    }

    canHadStampSignature(): boolean {
        if (this.visaWorkflow.items.length > 0){
            return (
                this.visaWorkflow.items[this.visaWorkflow.currentUserIndex]?.mode === 'sign' ||
                (this.visaWorkflow.items[this.visaWorkflow.currentUserIndex]?.mode === 'visa' && !this.atLeastOneDocumentHasDigitalSignature())
            );
        }

        return true;
    }

    formatVisaWorkflow(visaWorkflow: any[]): WorkflowItemsInterface[] {
        return visaWorkflow.map((user: any) => ({
            userId: user.externalId,
            mode: user.item_mode,
            signatureMode: user.item_mode === 'sign' ? 'rgs_2stars' : 'stamp',
            signaturePositions: []
        }));
    }

    hasOnlyVisaUsers(): boolean {
        const allItemsVisa = (this.data.resource.docsToSign as Attachment[]).every((attachment: Attachment) => {
            return attachment.visaWorkflow[0]?.mode === 'visa';
        });

        return allItemsVisa;
    }

    setVisaWorkflow(data: any): void {
        Object.keys(data.visaWorkflow).forEach((resId: string) => {
            (this.data.resource.docsToSign as Attachment[])
                .filter((attachment: Attachment) => attachment.resIdMaster === +resId)
                .forEach((item: Attachment) => {
                    item.visaWorkflow = this.formatVisaWorkflow(data.visaWorkflow[resId]);
                });
        });
    }

    isNotValidAction(): boolean {
        return  this.loading || this.isEmptyWorkflow || !this.isValidAction() ||
                this.data.resource.docsToSign?.length === 0 ||
                (this.data.resIds.length === 1 && this.visaWorkflow.items.length === 0) ||
                (this.atLeastOneDocumentHasNoStamp() && !this.parameters.digitalCertificate) ||
                (this.hasSomeEmptyStamps() && this.selectedStamp === null);
    }

    ngOnDestroy(): void {
        if (!this.isModalCanceled) {
            this.signatureBookService.resetSelection();
        }
    }

    selectStamp(stamp: UserStampInterface): void {
        if (this.selectedStamp?.id === stamp.id) {
            this.selectedStamp = null;
        } else {
            this.selectedStamp = stamp;
        }
        this.updateResourcesStamps();
    }

    toggleSelection(event: { checked: boolean }): void {
        this.selectedStamp = !event.checked ? null : this.signatureBookService.userStamps[0];
        this.updateResourcesStamps();
        setTimeout(() => {
            this.checkScrollButtons();
        }, 0);
    }

    updateResourcesStamps(): void {
        // Check if the 'selectedStamp' object is not empty
        if (!this.functions.empty(this.selectedStamp)) {
            let currentUserIndex: number = null;
            // Filter the resources that have no stamps assigned
            this.data.resource.docsToSign
                .filter((resource: Attachment) => this.functions.empty(resource.stamps))
                .forEach(async (item: Attachment) => {

                    // Iterate over the 'visaWorkflowByResource' keys to find the workflow corresponding to the resource ID
                    Object.keys(this.visaWorkflowByResource).forEach((key: string) => {
                        if (item.resId === parseInt(key)) {
                            // Find the current user's sequence in the workflow where 'process_date' is empty
                            currentUserIndex = this.visaWorkflowByResource[key].find((user: UserWorkflowInterface) => this.functions.empty(user.process_date)).sequence;
                            return;
                        }
                    });

                    // Retrieve the stamps corresponding to the current user's sequence from 'docsToSignClone'
                    const stamps: SignaturePositionInterface[] = this.signatureBookService.docsToSignClone
                        .find((doc: Attachment) => doc.resId === item.resId)
                        .signaturePositions.filter((signature: SignaturePositionInterface) => signature.sequence === currentUserIndex);

                    // If no stamps are found for the current sequence, set an empty array; otherwise, set the retrieved stamps
                    if (this.functions.empty(stamps)) {
                        item.stamps = [];
                    } else {
                        /**
                         * TO DO : get base64, width and height from PLUGIN
                         */
                        item.stamps = [{
                            base64Image: await this.signatureBookService.getSignatureContent(this.selectedStamp.contentUrl),
                            positionX: stamps[0].positionX,
                            positionY: stamps[0].positionY,
                            page: stamps[0].page,
                            height: null,
                            width: null
                        }];
                    }
                });
        } else {
            // If 'selectedStamp' is empty, set empty stamps for resources in 'docsToSignWithEmptyStamps'
            this.data.resource.docsToSign.forEach((resource: Attachment) => {
                if (this.docsToSignWithEmptyStamps.indexOf(resource.resId) > -1) {
                    resource.stamps = [];
                }
            });
        }
    }

    scrollLeft(): void {
        // Get the container element for the stamps
        const element: HTMLElement = this.stampsContainer.nativeElement;

        // Scroll the container 200px to the left with smooth behavior
        element.scrollBy({ left: -200, behavior: 'smooth' });

        // Check visibility of scroll buttons after the scroll
        this.checkScrollButtons();
    }

    scrollRight(): void {
        // Get the container element for the stamps
        const element: HTMLElement = this.stampsContainer.nativeElement;

        // Scroll the container 200px to the right with smooth behavior
        element.scrollBy({ left: 200, behavior: 'smooth' });

        // Check visibility of scroll buttons after the scroll
        this.checkScrollButtons();
    }

    checkScrollButtons(): void {
        if (!this.functions.empty(this.stampsContainer)) {
            // Get the container element for the stamps
            const element: HTMLElement = this.stampsContainer.nativeElement;

            // Get the first and last stamp button elements
            const firstStamp: HTMLElement | null = element.querySelector('.stamp-button:first-child');
            const lastStamp: HTMLElement | null = element.querySelector('.stamp-button:last-child');

            // Check if the first stamp is fully visible
            const isFirstStampVisible: boolean = firstStamp
                ? firstStamp.getBoundingClientRect().left >= element.getBoundingClientRect().left
                : true;

            // Check if the last stamp is fully visible
            const isLastStampVisible: boolean = lastStamp
                ? lastStamp.getBoundingClientRect().right <= element.getBoundingClientRect().right
                : true;

            // Enable or disable the left scroll button based on the visibility of the first stamp
            this.hideLeftScroll = isFirstStampVisible;

            // Enable or disable the right scroll button based on the visibility of the last stamp
            this.hideRightScroll = isLastStampVisible;
        }
    }

    hasSomeEmptyStamps(): boolean {
        return this.data.resource.docsToSign?.some((document: Attachment) => this.functions.empty(document.stamps));
    }
}
