import { Component, OnInit, Input } from '@angular/core';
import { TranslateService } from '@ngx-translate/core';
import { HttpClient, HttpParams } from '@angular/common/http';
import { UntypedFormControl } from '@angular/forms';
import { LocalStorageService } from '@service/local-storage.service';
import { HeaderService } from '@service/header.service';
import { catchError, tap } from 'rxjs/operators';
import { NotificationService } from '@service/notification/notification.service';
import { of } from 'rxjs';
import { FunctionsService } from '@service/functions.service';

@Component({
    selector: 'app-ixbus-paraph',
    templateUrl: 'ixbus-paraph.component.html',
    styleUrls: ['ixbus-paraph.component.scss'],
})
export class IxbusParaphComponent implements OnInit {

    @Input() additionalsInfos: any;
    @Input() externalSignatoryBookDatas: any;

    loading: boolean = true;

    natures: any[] = [];
    messagesModel: any[] = [];
    users: any[] = [];
    ixbusDatas: any = {
        instanceId: null,
        nature: '',
        messageModel: '',
        userId: '',
        signatureMode: 'electronic'
    };

    injectDatasParam = {
        resId: 0,
        editable: true
    };

    selectInstance = new UntypedFormControl();
    selectNature = new UntypedFormControl();
    selectWorkflow = new UntypedFormControl();
    selectUser = new UntypedFormControl();

    instances: { id: number, label: string }[] = [];

    constructor(
        public translate: TranslateService,
        public http: HttpClient,
        public headerService: HeaderService,
        public functions: FunctionsService,
        private localStorage: LocalStorageService,
        private notifications: NotificationService
    ) { }

    ngOnInit(): void {
        this.instances = this.additionalsInfos.ixbus.instances ?? [];

        if (this.localStorage.get(`ixBusSignatureMode_${this.headerService.user.id}`) !== null) {
            this.ixbusDatas.signatureMode = this.localStorage.get(`ixBusSignatureMode_${this.headerService.user.id}`);
        }

        if (this.instances.length > 0) {
            this.selectInstance.setValue(this.instances[0].id);
            this.ixbusDatas.instanceId = this.instances[0].id;
            this.changeInstance(this.instances[0].id);
        } else if (this.additionalsInfos.ixbus.natures.length > 0) {
            this.additionalsInfos.ixbus.natures.forEach((element: any) => {
                this.natures.push({ id: element.identifiant, label: element.nom });
            });
            this.selectNature.setValue(this.natures[0].identifiant);
        }

        this.loading = false;
    }

    changeModel(natureId: string) {
        let params = new HttpParams();
        if (!this.functions.empty(this.selectInstance.value)) {
            params = params.set('instanceId', this.selectInstance.value);
        }

        this.http.get(`../rest/ixbus/natureDetails/${natureId}`, { params }).pipe(
            tap((data: any) => {
                if (!this.functions.empty(data.messageModels)) {
                    this.messagesModel = data.messageModels.map((message: any) => ({
                        id: message.identifiant,
                        label: message.nom
                    }));
                }
                if (!this.functions.empty(data.users)) {
                    this.users = data.users.map((user: any) => ({
                        id: user.identifiant,
                        label: `${user.prenom} ${user.nom}`
                    }));
                }
            }),
            catchError((err: any) => {
                this.notifications.handleSoftErrors(err);
                return of(false);
            })
        ).subscribe();
    }

    isValidParaph() {
        if (this.additionalsInfos.attachments.length === 0 || this.natures.length === 0 || this.messagesModel.length === 0 || this.users.length === 0 || !this.ixbusDatas.nature
            || !this.ixbusDatas.messageModel || !this.ixbusDatas.userId) {
            return false;
        } else {
            return true;
        }
    }

    getRessources() {
        return this.additionalsInfos.attachments.map((e: any) => e.res_id);
    }

    getDatas() {
        this.localStorage.save(`ixBusSignatureMode_${this.headerService.user.id}`, this.ixbusDatas.signatureMode);
        this.externalSignatoryBookDatas = {
            'ixbus': this.ixbusDatas,
            'steps': []
        };
        return this.externalSignatoryBookDatas;
    }

    changeInstance(instanceId: number): void {
        this.http.get(`../rest/externalSignatureBook/ixbus/instance/${instanceId}/natures`).pipe(
            tap((data: { id: number, label: string }[]) => {
                this.natures = [];
                data.forEach((element: any) => {
                    this.natures.push({ id: element.identifiant, label: element.nom });
                });

                this.selectNature.setValue(this.natures[0].identifiant);
            }),
            catchError((err: any) => {
                this.notifications.handleSoftErrors(err);
                return of(false);
            })
        ).subscribe();
    }
}
