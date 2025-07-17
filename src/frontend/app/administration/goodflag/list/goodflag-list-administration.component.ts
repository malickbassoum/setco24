import { Component, OnInit, TemplateRef, ViewChild, ViewContainerRef } from '@angular/core';
import { AppService } from "@service/app.service";
import { TranslateService } from "@ngx-translate/core";
import { HeaderService } from "@service/header.service";
import { HttpClient } from "@angular/common/http";
import { NotificationService } from "@service/notification/notification.service"
import { catchError, finalize, map, of, tap } from "rxjs";
import { AdministrationService } from "@appRoot/administration/administration.service";
import { MatLegacyPaginator as MatPaginator } from "@angular/material/legacy-paginator";
import { MatSort } from "@angular/material/sort";
import { GoodFlagConfigurationInterface, GoodFlagTemplateInterface } from "@models/goodflag.model";
import { ConfirmComponent } from "@plugins/modal/confirm.component";
import { exhaustMap, filter } from "rxjs/operators";
import { MatLegacyDialog as MatDialog, MatLegacyDialogRef as MatDialogRef } from '@angular/material/legacy-dialog';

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
        tenantId: ''
    };

    displayedColumns: string[] = ['label', 'description', 'actions'];
    filterColumns: string[] = ['label', 'description'];

    accounts: GoodFlagTemplateInterface[] = [];

    dialogRef: MatDialogRef<ConfirmComponent>;

    constructor(
        public appService: AppService,
        public translate: TranslateService,
        public headerService: HeaderService,
        public adminService: AdministrationService,
        private viewContainerRef: ViewContainerRef,
        private http: HttpClient,
        private notifications: NotificationService,
        private dialog: MatDialog
    ) {
    }

    ngOnInit() {
        this.loading = true;
        this.headerService.setHeader(`${this.translate.instant('lang.administration')} ${this.translate.instant('lang.adminGoodflag')}`);
        this.headerService.injectInSideBarLeft(this.adminMenuTemplate, this.viewContainerRef, 'adminMenu');
        setTimeout(() => {
            this.adminService.setDataSource('admin_goodflag', this.accounts, this.sort, this.paginator, this.filterColumns);
        }, 0);
        this.loading = false;
    }

    getConfiguration(): Promise<void> {
        return new Promise((resolve) => {
            this.http.get('../rest/goodflag/configuration').pipe(
                tap((res: GoodFlagConfigurationInterface) => {
                    this.goodflagConfig = res;
                    resolve();
                }),
                finalize(() => this.loading = false),
                catchError((err: any) => {
                    this.notifications.handleSoftErrors(err);
                    return of(false);
                })
            ).subscribe();
        });
    }

    getAccounts(): Promise<GoodFlagTemplateInterface[]> {
        return new Promise((resolve) => {
            this.http.get('../rest/goodflag/templates').pipe(
                map((res: { accounts: GoodFlagTemplateInterface[] }) => res.accounts),
                tap((accounts: GoodFlagTemplateInterface[]) => {
                    this.accounts = accounts;
                    setTimeout(() => {
                        this.adminService.setDataSource('admin_goodflag', this.accounts, this.sort, this.paginator, this.filterColumns);
                    }, 0);
                    resolve(this.accounts);
                }),
                finalize(() => this.loading = false),
                catchError((err: any) => {
                    this.notifications.handleSoftErrors(err);
                    return of(false);
                })
            )
        })
    }

    saveUrl() {
        this.http.put('../rest/goodflag/configuration', this.goodflagConfig).pipe(
            tap(() => {
                this.notifications.success(this.translate.instant('lang.modificationsProcessed'));
            }),
            catchError((err: any) => {
                this.notifications.handleSoftErrors(err);
                return of(false);
            })
        ).subscribe();
    }

    deleteAccount(id: number) {
        this.dialogRef = this.dialog.open(ConfirmComponent, {
            panelClass: 'maarch-modal', autoFocus: false, disableClose: true,
            data: {
                title: this.translate.instant('lang.delete'),
                msg: this.translate.instant('lang.confirmAction')
            }
        });
        this.dialogRef.afterClosed().pipe(
            filter((data: string) => data === 'ok'),
            exhaustMap(() => this.http.delete('../rest/goodflag/accounts/' + id)),
            tap(() => {
                this.accounts = this.accounts.filter((account: any) => account.id !== id);
                setTimeout(() => {
                    this.adminService.setDataSource('admin_goodflag', this.accounts, this.sort, this.paginator, this.filterColumns);
                }, 0);
                this.notifications.success(this.translate.instant('lang.accountDeleted'));
            }),
            catchError((err: any) => {
                this.notifications.handleSoftErrors(err);
                return of(false);
            })
        ).subscribe();
    }
}
