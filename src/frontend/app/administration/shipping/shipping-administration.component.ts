import { Component, OnInit, ViewChild } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { TranslateService } from '@ngx-translate/core';
import { MatSidenav } from '@angular/material/sidenav';
import { NotificationService } from '@service/notification/notification.service';
import { HeaderService } from '@service/header.service';
import { ActivatedRoute, Router } from '@angular/router';
import { AppService } from '@service/app.service';
import { catchError, tap } from 'rxjs/operators';
import { of } from 'rxjs';
import { MaarchFlatTreeComponent } from '../../../plugins/tree/maarch-flat-tree.component';

@Component({
    templateUrl: 'shipping-administration.component.html',
    styleUrls: ['shipping-administration.component.scss']
})
export class ShippingAdministrationComponent implements OnInit {

    @ViewChild('snav2', { static: true }) public sidenavRight: MatSidenav;
    @ViewChild('maarchTree', { static: true }) maarchTree: MaarchFlatTreeComponent;

    loading: boolean = false;
    creationMode: boolean = true;

    shipping: ShippingInterface = {
        label: '',
        description: '',
        options: {
            shapingOptions: ['addressPage'],
            sendMode: 'fast',
        },
        fee: {
            firstPagePrice: 0,
            nextPagePrice: 0,
            postagePrice: 0,
            ereSendingPrice: 0,
        },
        account: {
            id: '',
            password: ''
        },
        entities: []
    };

    entities: any[] = [];
    entitiesClone: any = null;
    shippingClone: any = null;

    shapingOptions: string[] = [
        'color',
        'duplexPrinting',
        'addressPage',
        'envelopeWindowsType',
    ];

    sendModes: string[] = [
        'digital_registered_mail',
        'digital_registered_mail_with_AR',
        'fast',
        'economic',
        'ere'
    ];
    hidePassword: boolean = true;

    shippingAvailable: boolean = false;

    backupFee: any = {};

    constructor(
        public translate: TranslateService,
        public http: HttpClient,
        private route: ActivatedRoute,
        private router: Router,
        private notify: NotificationService,
        private headerService: HeaderService,
        public appService: AppService
    ) { }

    ngOnInit(): void {
        this.http.get('../rest/externalConnectionsEnabled').pipe(
            tap((data: any) => {
                this.shippingAvailable = data.connection.maileva === true;
            }),
            catchError((err: any) => {
                this.notify.handleErrors(err);
                return of(false);
            })
        ).subscribe();

        this.route.params.subscribe(params => {
            if (typeof params['id'] === 'undefined') {
                this.headerService.setHeader(this.translate.instant('lang.shippingCreation'));

                this.creationMode = true;

                this.http.get('../rest/administration/shippings/new').pipe(
                    tap((data: any) => {
                        this.entities = data['entities'].map(
                            (item: any) => ({
                                ...item,
                                id : parseInt(item.id)
                            })
                        );
                        this.entitiesClone = JSON.parse(JSON.stringify(this.entities));
                        this.initEntitiesTree(this.entities);
                        this.shippingClone = JSON.parse(JSON.stringify(this.shipping));
                        this.loading = false;
                    }),
                    catchError((err: any) => {
                        this.notify.handleSoftErrors(err);
                        this.loading = false;
                        return of(false);
                    })
                ).subscribe()
            } else {
                this.headerService.setHeader(this.translate.instant('lang.shippingModification'));
                this.creationMode = false;

                this.http.get('../rest/administration/shippings/' + params['id']).pipe(
                    tap((data: any) => {
                        this.shipping = data['shipping'];
                        this.entities = data['entities'];
                        this.entitiesClone = JSON.parse(JSON.stringify(this.entities));
                        this.initEntitiesTree(this.entities);
                        this.shippingClone = JSON.parse(JSON.stringify(this.shipping));
                        this.loading = false;
                    }),
                    catchError((err: any) => {
                        this.notify.handleSoftErrors(err);
                        this.loading = false;
                        return of(false);
                    })
                ).subscribe();

            }
        });
    }

    initEntitiesTree(entities: any) {
        this.maarchTree.initData(entities);
    }

    updateSelectedEntities() {
        this.shipping.entities = this.maarchTree.getSelectedNodes().map(ent => ent.id);
    }

    onSubmit() {
        this.loading = true;

        if (this.shipping.options.sendMode === 'ere') {
            this.backupFeePrice();
            this.shipping.fee.firstPagePrice = 0;
            this.shipping.fee.nextPagePrice = 0;
            this.shipping.fee.postagePrice = 0;
        }

        if (this.creationMode) {
            this.http.post('../rest/administration/shippings', this.getShipping()).pipe(
                tap(() => {
                    this.shippingClone = JSON.parse(JSON.stringify(this.shipping));
                    this.notify.success(this.translate.instant('lang.shippingAdded'));
                    this.router.navigate(['/administration/shippings']);
                }),
                catchError((err: any) => {
                    this.restoreFeePriceFromBackup();
                    this.notify.handleSoftErrors(err);
                    return of(false);
                })
            ).subscribe();
        } else {
            this.http.put('../rest/administration/shippings/' + this.shipping.id, this.getShipping()).pipe(
                tap(() => {
                    this.shippingClone = JSON.parse(JSON.stringify(this.shipping));
                    this.notify.success(this.translate.instant('lang.shippingUpdated'));
                    this.router.navigate(['/administration/shippings']);
                }),
                catchError((err: any) => {
                    this.restoreFeePriceFromBackup();
                    this.notify.handleSoftErrors(err);
                    return of(false);
                })
            ).subscribe();
        }
        this.loading = false;
    }

    backupFeePrice() {
        this.backupFee = {
            firstPagePrice: this.shipping.fee.firstPagePrice,
            nextPagePrice: this.shipping.fee.nextPagePrice,
            postagePrice: this.shipping.fee.postagePrice,
        };
    }

    restoreFeePriceFromBackup(): void {
        this.shipping.fee.firstPagePrice = this.backupFee.firstPagePrice;
        this.shipping.fee.nextPagePrice = this.backupFee.nextPagePrice;
        this.shipping.fee.postagePrice = this.backupFee.postagePrice;
    }

    checkModif() {
        return (JSON.stringify(this.shippingClone) === JSON.stringify(this.shipping));
    }

    toggleShapingOption(option: string) {
        const index = this.shipping.options.shapingOptions.indexOf(option);
        if (index > -1) {
            this.shipping.options.shapingOptions.splice(index, 1);
        } else {
            this.shipping.options.shapingOptions.push(option);
        }
        this.backupFee.shapingOptions = [...this.shipping.options.shapingOptions];
    }

    getShapingWarning(): string {
        if (this.shipping.options.sendMode === 'ere') {
            return 'lang.warnShapingEre';
        }
        return 'lang.warnShapingOption';
    }

    shouldDisableToggle(option: string): boolean {
        if (this.shipping.options.sendMode === 'ere') {
            this.shipping.options.shapingOptions = [];
            return true;
        }

        if (
            (option === 'envelopeWindowsType') &&
            ['digital_registered_mail', 'digital_registered_mail_with_AR'].indexOf(this.shipping.options.sendMode) > -1
        ) {
            return true;
        }

        return false;
    }

    cancelModification() {
        this.shipping = JSON.parse(JSON.stringify(this.shippingClone));
        this.entities = JSON.parse(JSON.stringify(this.entitiesClone));
        this.initEntitiesTree(this.entities);
    }

    changeSendMode(mode: string, option: string): void {
        if (['digital_registered_mail', 'digital_registered_mail_with_AR'].indexOf(mode) > -1) {
            const index = this.shipping.options.shapingOptions.indexOf(option);
            if (index !== -1) {
                this.shipping.options.shapingOptions.splice(index, 1);
            }
        }
    }

    getShipping(): ShippingInterface {
        /**
         * 'envelopeWindowsType' option used only for simple send mode
         */
        this.changeSendMode(this.shipping.options.sendMode, 'envelopeWindowsType');
        return this.shipping;
    }

    onSendModeChange(newMode: string): void {
        if (newMode !== 'ere') {
            if (this.backupFee?.shapingOptions.length > 0) {
                this.shipping.options.shapingOptions = [...this.backupFee.shapingOptions];
                this.backupFee.shapingOptions = [];
            }
        }
    }
}

export interface ShippingInterface {
    id?: number;
    label: string;
    description: string;
    options: { shapingOptions: string[], sendMode: string };
    fee: { firstPagePrice: number, nextPagePrice: number, postagePrice: number, ereSendingPrice: number };
    account: { id: string, password: string };
    entities: any[];
    subscribed?: boolean;
}
