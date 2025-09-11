import { Component, OnInit, TemplateRef, ViewChild, ViewContainerRef } from '@angular/core';
import { AppService } from "@service/app.service";
import { TranslateService } from "@ngx-translate/core";
import { HeaderService } from "@service/header.service";
import { HttpClient } from "@angular/common/http";
import { NotificationService } from "@service/notification/notification.service"
import { catchError, finalize, of, tap } from "rxjs";
import { AdministrationService } from "@appRoot/administration/administration.service";
import { MatLegacyPaginator as MatPaginator } from "@angular/material/legacy-paginator";
import { MatSort } from "@angular/material/sort";
import { GoodFlagConfigurationInterface, GoodFlagTemplateInterface } from "@models/goodflag.model";
import { ConfirmComponent } from "@plugins/modal/confirm.component";
import { exhaustMap, filter, map } from "rxjs/operators";
import { MatLegacyDialog as MatDialog, MatLegacyDialogRef as MatDialogRef } from '@angular/material/legacy-dialog';
import { FunctionsService } from "@service/functions.service";
import { NgModel, UntypedFormControl } from "@angular/forms";

@Component({
    templateUrl: './goodflag-list-administration.component.html',
    styleUrls: ['./goodflag-list-administration.component.scss']
})
export class GoodflagListAdministrationComponent implements OnInit {

    @ViewChild('adminMenuTemplate', { static: true }) adminMenuTemplate: TemplateRef<any>;
    @ViewChild(MatPaginator, { static: false }) paginator: MatPaginator;
    @ViewChild(MatSort, { static: false }) sort: MatSort;

    loading: boolean = false;

    goodflagConfig: GoodFlagConfigurationInterface = {
        url: '',
        accessToken: '',
        options: {
            optionOtp: true,
            validityPeriod: null,
            invitePeriod: null,
            workflowFinishedStatus: null,
            workflowStoppedStatus: null
        }
    };

    workflowFinishedStatus = new UntypedFormControl('');
    workflowStoppedStatus = new UntypedFormControl('');

    defaultValidityPeriod: number = 8553600000;
    defaultInvitePeriod: number = 86400000;

    displayedColumns: string[] = ['label', 'description', 'actions'];
    filterColumns: string[] = ['label', 'description'];

    templates: GoodFlagTemplateInterface[] = [];
    statuses: { id: number, label: string }[] = [];

    accessTokenAlreadySaved: boolean = false;

    dialogRef: MatDialogRef<ConfirmComponent>;

    constructor(
        public appService: AppService,
        public translate: TranslateService,
        public headerService: HeaderService,
        public adminService: AdministrationService,
        public functions: FunctionsService,
        private viewContainerRef: ViewContainerRef,
        private http: HttpClient,
        private notifications: NotificationService,
        private dialog: MatDialog
    ) {
    }

    async ngOnInit(): Promise<void> {
        this.loading = true;
        this.headerService.setHeader(`${this.translate.instant('lang.administration')} ${this.translate.instant('lang.adminGoodflag')}`);
        this.headerService.injectInSideBarLeft(this.adminMenuTemplate, this.viewContainerRef, 'adminMenu');
        await this.getStatuses();
        await Promise.all([this.getConfiguration(), this.getTemplates()]).finally(() => this.loading = false);
    }

    getConfiguration(): Promise<void> {
        return new Promise((resolve) => {
            this.http.get('../rest/goodflag/configuration').pipe(
                tap((res: GoodFlagConfigurationInterface) => {
                    this.goodflagConfig = res;
                    if (typeof this.goodflagConfig.options.optionOtp === 'string') {
                        this.goodflagConfig.options.optionOtp = this.goodflagConfig.options.optionOtp === 'true';
                    }
                    this.goodflagConfig.options.validityPeriod = this.functions.msToDays(
                        this.functions.empty(this.goodflagConfig.options.validityPeriod) ? this.defaultValidityPeriod : this.goodflagConfig.options.validityPeriod
                    );

                    this.goodflagConfig.options.invitePeriod = this.functions.msToDays(
                        this.functions.empty(this.goodflagConfig.options.invitePeriod) ? this.defaultInvitePeriod : this.goodflagConfig.options.invitePeriod
                    );

                    this.workflowFinishedStatus.setValue(this.goodflagConfig.options.workflowFinishedStatus ?? '');
                    this.workflowStoppedStatus.setValue(this.goodflagConfig.options.workflowStoppedStatus ?? '');

                    resolve();
                }),
                catchError((err: any) => {
                    this.loading = false;
                    this.notifications.handleSoftErrors(err);
                    return of(false);
                })
            ).subscribe();
        });
    }

    getTemplates(): Promise<GoodFlagTemplateInterface[]> {
        return new Promise((resolve) => {
            this.http.get('../rest/goodflag/templates').pipe(
                tap((templates: GoodFlagTemplateInterface[]) => {
                    this.templates = templates ?? [];
                    setTimeout(() => {
                        this.adminService.setDataSource('admin_goodflag', this.templates, this.sort, this.paginator, this.filterColumns);
                    }, 0);
                    resolve(this.templates);
                }),
                finalize(() => this.loading = false),
                catchError((err: any) => {
                    this.notifications.handleSoftErrors(err);
                    return of(false);
                })
            ).subscribe();
        })
    }

    saveConfiguration(ngModel: NgModel = null): void {
        if (!this.functions.empty(ngModel) && ngModel?.invalid) {
            return;
        }
        this.http.put('../rest/goodflag/configuration', this.formatGoodflagConfig()).pipe(
            tap(() => {
                this.notifications.success(this.translate.instant('lang.modificationsProcessed'));
            }),
            catchError((err: any) => {
                this.notifications.handleSoftErrors(err);
                return of(false);
            })
        ).subscribe();
    }

    deleteAccount(id: string) {
        this.dialogRef = this.dialog.open(ConfirmComponent, {
            panelClass: 'maarch-modal', autoFocus: false, disableClose: true,
            data: {
                title: this.translate.instant('lang.delete'),
                msg: this.translate.instant('lang.confirmAction')
            }
        });
        this.dialogRef.afterClosed().pipe(
            filter((data: string) => data === 'ok'),
            exhaustMap(() => this.http.delete('../rest/goodflag/templates/' + id)),
            tap(() => {
                this.templates = this.templates.filter((account: any) => account.id !== id);
                setTimeout(() => {
                    this.adminService.setDataSource('admin_goodflag', this.templates, this.sort, this.paginator, this.filterColumns);
                }, 0);
                this.notifications.success(this.translate.instant('lang.modelDeleted'));
            }),
            catchError((err: any) => {
                this.notifications.handleSoftErrors(err);
                return of(false);
            })
        ).subscribe();
    }

    formatGoodflagConfig(): GoodFlagConfigurationInterface {
        return {
            ...this.goodflagConfig,
            options: {
                ...this.goodflagConfig.options,
                validityPeriod: this.functions.daysToms(this.goodflagConfig.options.validityPeriod),
                invitePeriod: this.functions.daysToms(this.goodflagConfig.options.invitePeriod),
                workflowFinishedStatus: this.workflowFinishedStatus.value,
                workflowStoppedStatus: this.workflowStoppedStatus.value
            }
        }
    }

    getStatuses(): Promise<boolean> {
        return new Promise((resolve) => {
            this.http.get('../rest/statuses').pipe(
                map((res: { statuses }) => res.statuses),
                tap((statuses: any) => {
                    this.statuses = statuses.map((status: { id: string, label_status: string }) => ({
                        id: status.id,
                        label: status.label_status
                    }));
                    resolve(true);
                }),
                catchError((err: any) => {
                    this.notifications.handleSoftErrors(err);
                    resolve(false);
                    return of(false);
                })
            ).subscribe();
        });
    }
}
