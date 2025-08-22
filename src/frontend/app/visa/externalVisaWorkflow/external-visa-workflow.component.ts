import { Component, EventEmitter, Input, OnInit, Output } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { TranslateService } from '@ngx-translate/core';
import { NotificationService } from '@service/notification/notification.service';
import { CdkDragDrop, moveItemInArray } from '@angular/cdk/drag-drop';
import { FunctionsService } from '@service/functions.service';
import { tap } from 'rxjs/operators';
import { UntypedFormControl } from '@angular/forms';
import { ScanPipe } from 'ngx-pipes';
import { MatLegacyDialog as MatDialog } from '@angular/material/legacy-dialog';
import { CreateExternalUserComponent } from './createExternalUser/create-external-user.component';
import { ActionsService } from '@appRoot/actions/actions.service';
import {
    ExternalSignatoryBookManagerService
} from '@service/externalSignatoryBook/external-signatory-book-manager.service';
import { UserWorkflow, UserWorkflowInterface } from '@models/user-workflow.model';
import { AuthService } from '@service/auth.service';
import { SignaturePositionInterface } from '@models/signature-position.model';
import { DatePositionInterface } from '@models/date-position.model';

@Component({
    selector: 'app-external-visa-workflow',
    templateUrl: 'external-visa-workflow.component.html',
    styleUrls: ['external-visa-workflow.component.scss'],
    providers: [ScanPipe, ExternalSignatoryBookManagerService]
})
export class ExternalVisaWorkflowComponent implements OnInit {

    @Input() injectDatas: any;
    @Input() adminMode: boolean;
    @Input() resId: number = null;

    @Output() workflowUpdated = new EventEmitter<any>();

    visaWorkflowClone: any = [];

    loading: boolean = false;
    data: any;

    searchVisaSignUser = new UntypedFormControl();

    otpConfig: number = 0;

    visaWorkflow = new VisaWorkflow();

    workflowTypes: any[] = [];
    workflowType: string = 'BUREAUTIQUE_PDF';

    constructor(
        public translate: TranslateService,
        public http: HttpClient,
        public functions: FunctionsService,
        public dialog: MatDialog,
        public actionService: ActionsService,
        public authService: AuthService,
        public externalSignatoryBookManagerService: ExternalSignatoryBookManagerService,
        private notify: NotificationService
    ) {
    }

    async ngOnInit(): Promise<any> {
        if (this.adminMode) {
            await this.workflowDetails();
        }

        if (this.externalSignatoryBookManagerService.canAddExternalUser()) {
            const data: any = await this.externalSignatoryBookManagerService?.getOtpConfig();
            if (!this.functions.empty(data)) {
                this.otpConfig = data.length;
            }
        }
    }

    canAddExternalUser(): boolean {
        return this.externalSignatoryBookManagerService.canAddExternalUser();
    }

    async getWorkflowDetails(): Promise<any> {
        return await this.externalSignatoryBookManagerService?.getWorkflowDetails();
    }

    drop(event: CdkDragDrop<string[]>) {
        if (event.previousContainer === event.container) {
            if (this.canMoveUserExtParaph(event)) {
                moveItemInArray(event.container.data, event.previousIndex, event.currentIndex);
                this.setSequenceForWorkflowUsers();
                this.workflowUpdated.emit(this.visaWorkflow.items);
            } else {
                this.notify.error(this.translate.instant('lang.errorUserSignType'));
            }
        }
    }

    canMoveUserExtParaph(ev: any): boolean {
        const newWorkflow = this.arrayMove(this.visaWorkflow.items.slice(), ev.currentIndex, ev.previousIndex);
        return this.isValidExtWorkflow(newWorkflow);
    }

    arrayMove(arr: any, oldIndex: number, newIndex: number) {
        if (newIndex >= arr.length) {
            let k = newIndex - arr.length + 1;
            while (k--) {
                arr.push(undefined);
            }
        }
        arr.splice(newIndex, 0, arr.splice(oldIndex, 1)[0]);
        return arr;
    }

    isValidExtWorkflow(workflow: any = this.visaWorkflow): boolean {
        return this.externalSignatoryBookManagerService.isValidExtWorkflow(workflow);
    }

    async workflowDetails() {
        const workflow = await this.getWorkflowDetails();
        if (!this.functions.empty(workflow?.types)) {
            this.workflowTypes = workflow.types;
            this.workflowType = workflow.types[0].id;
        }
    }

    async loadListModel(entityId: number): Promise<void> {
        this.loading = true;
        await this.workflowDetails();
        const listModel: any = await this.externalSignatoryBookManagerService?.loadListModel(entityId);
        if (!this.functions.empty(listModel)) {
            if (listModel.listTemplates[0]) {
                const users: UserWorkflow[] = listModel.listTemplates[0].items.map((item: any) => ({
                    ...this.externalSignatoryBookManagerService.setExternalInformation(item),
                    item_entity: item.descriptionToDisplay,
                    requested_signature: item.item_mode !== 'visa',
                    currentRole: item.item_mode,
                    role: item?.role ?? item.item_mode
                }));
                users.forEach((item: UserWorkflow) => {
                    if (this.visaWorkflow.items.find((user: UserWorkflow) => user?.item_id === item?.item_id && user.id === item.id) === undefined) {
                        this.visaWorkflow.items.push(item);
                    }
                })
            }
            this.setSequenceForWorkflowUsers();
            this.visaWorkflowClone = JSON.parse(JSON.stringify(this.visaWorkflow.items));
        }
        this.visaWorkflow.items.forEach((element: any, key: number) => {
            if (!this.functions.empty(element['externalId'])) {
                this.getUserAvatar(element?.externalInformations?.type ?? element.externalId[this.authService.externalSignatoryBook.id], key);
            }
        });
        this.workflowUpdated.emit(this.visaWorkflow.items);
        this.loading = false;
    }

    async loadExternalWorkflow(attachmentId: number, type: string): Promise<void> {
        this.loading = true;
        const data: any = await this.externalSignatoryBookManagerService?.loadWorkflow(attachmentId, type);
        if (!this.functions.empty(data.workflow)) {
            data.workflow.forEach((element: any, key: any) => {
                const user: UserWorkflowInterface = {
                    listinstance_id: key,
                    id: element.userId,
                    labelToDisplay: element.userDisplay,
                    item_type: 'user',
                    requested_signature: element.mode !== 'visa',
                    process_date: this.functions.formatFrenchDateToTechnicalDate(element.processDate),
                    picture: '',
                    hasPrivilege: true,
                    isValid: true,
                    delegatedBy: null,
                    role: !this.functions.empty(element.mode) ? (element.mode !== 'visa' ? (element.signatureMode ?? element.mode) : 'visa') : 'undefined',
                    status: this.getStatus(element),
                    isSystem: element.isSystem ?? false,
                };
                let externalId: string | number = element.userId;
                if (this.functions.empty(element.userId) && !this.functions.empty(element.externalInformations)) {
                    user['role'] = element.mode;
                    externalId = element.externalInformations.type;
                }
                this.visaWorkflow.items.push(user);
                this.getUserAvatar(externalId, key);
            });
            this.setSequenceForWorkflowUsers();
            this.visaWorkflowClone = JSON.parse(JSON.stringify(this.visaWorkflow.items));
            this.workflowUpdated.emit(this.visaWorkflow.items);
        }
        this.loading = false;
    }

    deleteItem(index: number): void {
        this.visaWorkflow.items.splice(index, 1);
        this.setSequenceForWorkflowUsers();
        this.workflowUpdated.emit(this.visaWorkflow.items);
    }

    getWorkflow(): UserWorkflow[] {
        return this.visaWorkflow.items;
    }

    getCurrentVisaUserIndex(): number {
        if (this.functions.empty(this.getLastVisaUser()?.listinstance_id)) {
            const index = 0;
            return this.getRealIndex(index);
        } else {
            let index = this.visaWorkflow.items.map((item: any) => item.listinstance_id).indexOf(this.getLastVisaUser()?.listinstance_id);
            index++;
            return this.getRealIndex(index);
        }
    }

    getLastVisaUser(): UserWorkflow | null {
        const arrOnlyProcess = this.visaWorkflow.items.filter((item: any) => !this.functions.empty(item.process_date) && item.isValid);
        return !this.functions.empty(arrOnlyProcess[arrOnlyProcess.length - 1]) ? arrOnlyProcess[arrOnlyProcess.length - 1] : null;
    }

    getRealIndex(index: number): number {
        while (index < this.visaWorkflow.items.length && !this.visaWorkflow.items[index].isValid) {
            index++;
        }
        return index;
    }

    getUsersMissingInSignatureBook(): string[] {
        return this.visaWorkflow.items.filter((item: {
            externalId: number,
            item_type: string,
            labelToDisplay: string
        }) => this.functions.empty(item.externalId) && !item.item_type.toLowerCase().includes('otp')).map((item: any) => item.labelToDisplay);
    }

    addItemToWorkflow(item: any): Promise<unknown> {
        item = this.externalSignatoryBookManagerService.setExternalInformation(item);
        return new Promise((resolve) => {
            const user: UserWorkflowInterface = {
                item_id: item.id,
                item_type: 'user',
                item_entity: item.email,
                labelToDisplay: item.idToDisplay,
                externalId: item.externalId,
                difflist_type: 'VISA_CIRCUIT',
                signatory: !this.functions.empty(item.signatory) ? item.signatory : false,
                hasPrivilege: true,
                isValid: true,
                availableRoles: [...new Set(['visa'].concat(item.signatureModes))],
                role: item.signatureModes[item.signatureModes.length - 1]
            };
            this.visaWorkflow.items.push(user);
            if (!this.isValidRole(this.visaWorkflow.items.length - 1, item.signatureModes[item.signatureModes.length - 1], item.signatureModes[item.signatureModes.length - 1])) {
                this.visaWorkflow.items[this.visaWorkflow.items.length - 1].role = 'visa';
            }
            this.setSequenceForWorkflowUsers();
            this.getUserAvatar(item.externalId[this.externalSignatoryBookManagerService.signatoryBookEnabled], this.visaWorkflow.items.length - 1);
            this.searchVisaSignUser.reset();
            this.workflowUpdated.emit(this.visaWorkflow.items);
            resolve(true);
        });
    }

    resetWorkflow(): void {
        this.visaWorkflow.items = [];
    }

    isValidWorkflow(): boolean {
        return (this.visaWorkflow.items.filter((item: any) => item.requested_signature).length > 0 && this.visaWorkflow.items.filter((item: any) => (!item.hasPrivilege || !item.isValid) && (item.process_date === null || this.functions.empty(item.process_date))).length === 0) && this.visaWorkflow.items.length > 0;
    }

    getError(): string {
        if (this.visaWorkflow.items.filter((item: any) => item.requested_signature).length === 0) {
            return this.translate.instant('lang.signUserRequired');
        } else if (this.visaWorkflow.items.filter((item: any) => !item.hasPrivilege).length > 0) {
            return this.translate.instant('lang.mustDeleteUsersWithNoPrivileges');
        } else if (this.visaWorkflow.items.filter((item: any) => !item.isValid && (item.process_date === null || this.functions.empty(item.process_date))).length > 0) {
            return this.translate.instant('lang.mustDeleteInvalidUsers');
        }
    }

    async getUserAvatar(externalId: any = null, key: number): Promise<void> {
        this.visaWorkflow.items[key].picture = await this.externalSignatoryBookManagerService?.getUserAvatar(externalId);
    }

    isModified(): boolean {
        return !(this.loading || JSON.stringify(this.visaWorkflow.items) === JSON.stringify(this.visaWorkflowClone));
    }

    canManageUser(): boolean {
        return this.adminMode;
    }

    isValidRole(indexWorkflow: any, role: string, currentRole: string): boolean {
        if (this.visaWorkflow.items.filter((item: any, index: any) => index > indexWorkflow && ['stamp'].indexOf(item.role) > -1).length > 0 && ['visa', 'stamp'].indexOf(currentRole) > -1 && ['visa', 'stamp'].indexOf(role) === -1) {
            return false;
        } else return !(this.visaWorkflow.items.filter((item: any, index: any) => index < indexWorkflow && ['visa', 'stamp'].indexOf(item.role) === -1).length > 0 && role === 'stamp');
    }

    openCreateUserOtp(item: any = null): void {
        if (this.adminMode && (item === null || (item && item.item_id === null))) {
            const objToSend: any = item === null || (item && item.item_id) !== null ? null : {
                firstname: item.externalInformations.firstname,
                lastname: item.externalInformations.lastname,
                email: item.externalInformations.email,
                phone: item.externalInformations.phone,
                security: item.externalInformations.security,
                sourceId: item.externalInformations.sourceId,
                type: item.externalInformations.type,
                role: item.role,
                availableRoles: item.externalInformations.availableRoles
            };
            const dialogRef = this.dialog.open(CreateExternalUserComponent, {
                panelClass: 'maarch-modal',
                disableClose: true,
                width: '500px',
                data: { otpInfo: objToSend, resId: this.resId }
            });
            dialogRef.afterClosed().pipe(
                tap(async (data: any) => {
                    if (data) {
                        const user: UserWorkflowInterface = {
                            item_id: null,
                            item_type: 'userOtp',
                            labelToDisplay: `${data.otp.firstname} ${data.otp.lastname}`,
                            picture: await this.actionService.getUserOtpIcon(data.otp.type),
                            hasPrivilege: true,
                            isValid: true,
                            externalId: {
                                maarchParapheur: null
                            },
                            externalInformations: data.otp,
                            role: data.otp.role,
                            availableRoles: data.otp.availableRoles
                        };
                        if (objToSend !== null) {
                            this.visaWorkflow.items[this.visaWorkflow.items.indexOf(item)] = user;
                            this.notify.success(this.translate.instant('lang.modificationSaved'));
                        } else {
                            this.visaWorkflow.items.push(user);
                        }
                        this.setSequenceForWorkflowUsers();
                        this.workflowUpdated.emit(this.visaWorkflow.items);
                    }
                })
            ).subscribe();
        }
    }

    updateVisaWorkflow(user: any): void {
        this.visaWorkflow.items.push(user);
        this.setSequenceForWorkflowUsers();
        this.workflowUpdated.emit(this.visaWorkflow.items);
    }

    setPositionsWorkflow(resource: any, positions: any): void {
        this.clearOldPositionsFromResource(resource);

        if (positions.signaturePositions !== undefined) {
            Object.keys(positions.signaturePositions).forEach(key => {
                const objPos = {
                    ...positions.signaturePositions[key],
                    mainDocument: resource.mainDocument,
                    resId: resource.resId
                };
                this.visaWorkflow.items[positions.signaturePositions[key].sequence].signaturePositions.push(objPos);
            });
        }
        if (positions.datePositions !== undefined) {
            Object.keys(positions.datePositions).forEach(key => {
                const objPos = {
                    ...positions.datePositions[key],
                    mainDocument: resource.mainDocument,
                    resId: resource.resId
                };
                this.visaWorkflow.items[positions.datePositions[key].sequence].datePositions.push(objPos);
            });
        }
    }

    clearOldPositionsFromResource(resource: any): void {
        this.visaWorkflow.items.forEach((user: any) => {

            if (user.signaturePositions === undefined) {
                user.signaturePositions = [];
            } else {
                const signaturePositionsToKeep = [];
                user.signaturePositions.forEach((pos: any) => {
                    if (pos.resId !== resource.resId && pos.mainDocument === resource.mainDocument) {
                        signaturePositionsToKeep.push(pos);
                    } else if (pos.mainDocument !== resource.mainDocument) {
                        signaturePositionsToKeep.push(pos);
                    }
                });
                user.signaturePositions = signaturePositionsToKeep;
            }

            if (user.datePositions === undefined) {
                user.datePositions = [];
            } else {
                const datePositionsToKeep = [];
                user.datePositions.forEach((pos: any) => {
                    if (pos.resId !== resource.resId && pos.mainDocument === resource.mainDocument) {
                        datePositionsToKeep.push(pos);
                    } else if (pos.mainDocument !== resource.mainDocument) {
                        datePositionsToKeep.push(pos);
                    }
                });
                user.datePositions = datePositionsToKeep;
            }
        });
    }

    getDocumentsFromPositions(): { resId: number, mainDocument: boolean }[] {
        const documents: { resId: number, mainDocument: boolean }[] = [];
        this.visaWorkflow.items.forEach((user: any) => {
            user.signaturePositions?.forEach((element: { resId: any; mainDocument: any; }) => {
                documents.push({
                    resId: element.resId,
                    mainDocument: element.mainDocument
                });
            });
            user.datePositions?.forEach((element: { resId: any; mainDocument: any; }) => {
                documents.push({
                    resId: element.resId,
                    mainDocument: element.mainDocument
                });
            });
        });
        return documents;
    }

    hasOtpNoSignaturePositionFromResource(resource: any): boolean {
        let state: boolean = true;
        this.visaWorkflow.items.filter((user: any) => user.item_id === null && user.role === 'sign').forEach((user: any) => {
            if (user.signaturePositions?.filter((pos: any) => pos.resId === resource.resId && pos.mainDocument === resource.mainDocument).length > 0) {
                state = false;
            }
        });
        return state;
    }

    getRouteDatas(): string[] {
        return [this.externalSignatoryBookManagerService.getAutocompleteUsersRoute()];
    }

    getWorkflowTypeLabel(workflowType: string): string {
        return this.workflowTypes.find((item: any) => item.id === workflowType).label;
    }

    setSequenceForWorkflowUsers(): void {
        for (let i = 0; i < this.visaWorkflow.items.length; i++) {
            this.visaWorkflow.items[i].sequence = i;

            if (!this.functions.empty(this.visaWorkflow.items[i].signaturePositions)) {
                this.visaWorkflow.items[i].signaturePositions.forEach((position: SignaturePositionInterface) => {
                    position.sequence = i;
                });
            }

            if (!this.functions.empty(this.visaWorkflow.items[i].datePositions)) {
                this.visaWorkflow.items[i].signaturePositions.forEach((position: DatePositionInterface) => {
                    position.sequence = i;
                });
            }
        }
    }

    getStatus(user: UserWorkflowInterface): string {
        const signed: string = this.translate.instant('lang.signed').toLowerCase();
        const refused: string = this.translate.instant('lang.refused').toLowerCase();
        const visaRefused: string = this.translate.instant('lang.visaRefused').toLowerCase();
        const visaApproved: string = this.translate.instant('lang.visaApproved').toLowerCase();
        const status: string = user.status.toLowerCase();
        if (
            status.includes(signed) || status.includes(refused) ||
            status.includes(visaRefused) || status.includes(visaApproved)
        ) {
            return (user.status.toLowerCase().includes(signed) || user.status.toLowerCase().includes(visaApproved)) ?
                'VAL' :
                'REF';
        }

        return user.status;
    }

    formatStatusWithProcessDate(user: UserWorkflowInterface): string {
        let status: string = ['REF', 'VAL'].indexOf(user.status) > -1 ? (user.status === 'VAL' ? this.translate.instant('lang.signed') : this.translate.instant('lang.refused')) : user.status;
        const processDate: string = user.process_date;

        if (!this.functions.empty(processDate)) {
            const [dateOnly, timeOnly] = user.process_date.split(' ');
            status = `${status} | ${this.translate.instant('lang.dateTo')} ${dateOnly} ${this.translate.instant('lang.atRange')} ${timeOnly}`;
        }
        return status;
    }
}

export interface VisaWorkflowInterface {
    type: string;
    roles: string[];
    items: UserWorkflow[];
}

export class VisaWorkflow implements VisaWorkflowInterface {
    type = null;
    roles = ['visa', 'sign'];
    items = [];

    constructor(json: any = null) {
        if (json) {
            Object.assign(this, json);
        }
    }
}
