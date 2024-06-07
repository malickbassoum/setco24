import { Component, ViewChild, OnInit, HostListener, AfterViewInit } from '@angular/core';
import { MAT_LEGACY_TOOLTIP_DEFAULT_OPTIONS as MAT_TOOLTIP_DEFAULT_OPTIONS, MatLegacyTooltipDefaultOptions as MatTooltipDefaultOptions } from '@angular/material/legacy-tooltip';
import { HeaderService } from '@service/header.service';
import { AppService } from '@service/app.service';
import { MatSidenav } from '@angular/material/sidenav';
import { HttpClient } from '@angular/common/http';
import { AuthService } from '@service/auth.service';
import { TranslateService } from '@ngx-translate/core';
import { MatLegacyDialog as MatDialog } from '@angular/material/legacy-dialog';
import { tap } from 'rxjs';
import { RagtimeService } from '@plugins/ragtime/ragtime.service';

/** Custom options the configure the tooltip's default show/hide delays. */
export const myCustomTooltipDefaults: MatTooltipDefaultOptions = {
    showDelay: 500,
    hideDelay: 0,
    touchendHideDelay: 0,
};

@Component({
    selector: 'app-root',
    templateUrl: 'app.component.html',
    providers: [
        { provide: MAT_TOOLTIP_DEFAULT_OPTIONS, useValue: myCustomTooltipDefaults }
    ],
})
export class AppComponent implements OnInit, AfterViewInit {

    @ViewChild('snavLeft', { static: false }) snavLeft: MatSidenav;
    @ViewChild('snavRight', { static: false }) snavRight: MatSidenav;

    debugMode: boolean = false;
    loading: boolean = true;
    isSnavLeftInitiallyOpen: boolean;
    showLogoRagtime: boolean = false;

    constructor(
        public translate: TranslateService,
        public http: HttpClient,
        public appService: AppService,
        public headerService: HeaderService,
        public authService: AuthService,
        private ragtimeService: RagtimeService,
        public dialog: MatDialog
    ) {
        this.appService.loadAppCore();
        this.appService.catchEvent().pipe(
            tap(() => {
                setTimeout(() => {
                    this.headerService.sideNavLeft = this.snavLeft;
                    this.loading = false;
                    
                }, 0);
            })
        ).subscribe();
    }

    @HostListener('window:resize', ['$event'])
    onResize() {
        this.appService.setScreenWidth(window.innerWidth);
    }

    ngOnInit(): void {
        this.ragtimeService.closeSidenav$.subscribe(() => {
            console.debug('3-this.snavRight.close()');
            this.snavRight.close();
        });

        console.debug('this.ragtimeService.logoVisibility$.subscribe(isVisible =>');
        this.ragtimeService.logoVisibility$.subscribe(isVisible => {
            console.debug('this.showLogoRagtime', isVisible);
            this.showLogoRagtime = isVisible;
        });
    }

    ngAfterViewInit(): void {
        this.appService.setScreenWidth(window.innerWidth);
    }

    openRagtime() {
        this.isSnavLeftInitiallyOpen = this.snavLeft.opened;
        if (this.isSnavLeftInitiallyOpen) {
            this.headerService.sideNavLeft.close();
        }
        this.snavRight.toggle();
    }

    onRightSidenavChange(opened: boolean) {
        if (!opened && this.isSnavLeftInitiallyOpen) {
            this.snavLeft.open();
        }
    }
}
