import { AppService } from '@service/app.service';
import { Component, OnInit, TemplateRef, ViewChild, ViewContainerRef } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { NotificationService } from '@service/notification/notification.service';
import { catchError, finalize, map, of, tap } from 'rxjs';
import { FunctionsService } from '@service/functions.service';
import { HeaderService } from '@service/header.service';
import { TranslateService } from '@ngx-translate/core';
import { NgForm } from '@angular/forms';
import { AdministrationService } from '@appRoot/administration/administration.service';
import { AuthService } from "@service/auth.service";

@Component({
    selector: 'app-proconnect-administration',
    templateUrl: './proconnect-administration.component.html',
    styleUrls: ['./proconnect-administration.component.scss']
})

export class ProConnectAdministrationComponent implements OnInit {

    @ViewChild('adminMenuTemplate', { static: true }) adminMenuTemplate: TemplateRef<any>;

    loading: boolean = true;

    proConnectConfig: ProConnectConfigInterface = {
        clientId: '',
        clientSecret: '',
        url: '',
        enabled: false
    };

    proConnectConfigClone: ProConnectConfigInterface = {
        clientId: '',
        clientSecret: '',
        url: '',
        enabled: false
    };

    constructor(
        public functions: FunctionsService,
        public translate: TranslateService,
        public appService: AppService,
        public adminService: AdministrationService,
        public authService: AuthService,
        private httpClient: HttpClient,
        private notifications: NotificationService,
        private headerService: HeaderService,
        private viewContainerRef: ViewContainerRef
    ) {

    }

    async ngOnInit() {
        this.headerService.injectInSideBarLeft(this.adminMenuTemplate, this.viewContainerRef, 'adminMenu');
        this.headerService.setHeader(this.translate.instant('lang.administration') + ' ' + this.translate.instant('lang.proConnectConnections'));
        await this.getProConnectConfig();
    }

    getProConnectConfig(): Promise<boolean> {
        return new Promise((resolve) => {
            this.httpClient.get('../rest/configurations/admin_proconnect').pipe(
                map((data: { configuration: { value: ProConnectConfigInterface } }) => data.configuration.value),
                tap((data: ProConnectConfigInterface) => {
                    if (!this.functions.empty(data)) {
                        this.proConnectConfig = data;
                        this.proConnectConfigClone = JSON.parse((JSON.stringify(this.proConnectConfig)));
                    }
                    resolve(true);
                }),
                finalize(() => this.loading = false),
                catchError((err: any) => {
                    this.notifications.handleSoftErrors(err);
                    resolve(false);
                    return of(false);
                })
            ).subscribe();
        })
    }

    onSubmit(): void {
        this.loading = true;
        const body: ProConnectConfigInterface = this.proConnectConfig;
        this.httpClient.put('../rest/configurations/admin_proconnect', body).pipe(
            tap(() => {
                this.notifications.success(this.translate.instant('lang.modificationSaved'));
                this.proConnectConfigClone = JSON.parse((JSON.stringify(this.proConnectConfig)));
                this.authService.proConnectConfig.enabled = this.proConnectConfig.enabled;
                this.authService.proConnectConfig.clientId = this.proConnectConfig.clientId;
                this.authService.proConnectConfig.url = this.proConnectConfig.url;
            }),
            finalize(() => this.loading = false),
            catchError((err: any) => {
                this.notifications.handleSoftErrors(err);
                return of(false);
            })
        ).subscribe();
    }

    cancel() {
        this.proConnectConfig = JSON.parse((JSON.stringify(this.proConnectConfigClone)));
    }

    isValid(proConnectForm: NgForm) {
        return proConnectForm.form.valid && JSON.stringify(this.proConnectConfig) !== JSON.stringify(this.proConnectConfigClone);
    }
}

export interface ProConnectConfigInterface {
    url: string;
    clientId: string;
    clientSecret: string;
    enabled: boolean;
}
