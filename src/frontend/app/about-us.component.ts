import { Component, OnInit, ViewChild, ViewContainerRef } from '@angular/core';
import { TranslateService } from '@ngx-translate/core';
import { AppService } from '@service/app.service';
import { environment } from '../environments/environment';
import { HttpClient } from '@angular/common/http';
import { NotificationService } from '@service/notification/notification.service';
import { MatLegacyDialogRef as MatDialogRef } from '@angular/material/legacy-dialog';
import { MatIconRegistry } from '@angular/material/icon';
import { DomSanitizer } from '@angular/platform-browser';
import { PluginManagerService } from "@service/plugin-manager.service";

@Component({
    templateUrl: 'about-us.component.html',
    styleUrls: ['about-us.component.css']
})
export class AboutUsComponent implements OnInit {

    @ViewChild('myPlugin', { read: ViewContainerRef, static: true }) myPlugin: ViewContainerRef;

    applicationVersion: string;
    applicationDesc: string;
    currentYear: number;

    plugins: any[] = [];


    loading: boolean = false;

    // commitHash: string = this.translate.instant('lang.undefined');

    constructor(
        public translate: TranslateService,
        public http: HttpClient,
        private notify: NotificationService,
        public appService: AppService,
        private pluginManagerService: PluginManagerService,
        public dialogRef: MatDialogRef<AboutUsComponent>,
        private translateService: TranslateService,
        iconReg: MatIconRegistry,
        sanitizer: DomSanitizer,
    ) {
        iconReg.addSvgIcon('maarchBox', sanitizer.bypassSecurityTrustResourceUrl('assets/maarch_box.svg'));
    }

    async ngOnInit() {
        this.applicationVersion = environment.VERSION;
        this.applicationDesc = environment.APP_DESC;
        this.currentYear = new Date().getFullYear();
        await this.getPluginsInfo();
        this.loading = false;

        // await this.loadCommitInformation();
    }

    /*loadCommitInformation() {
        return new Promise((resolve) => {
            this.http.get('../rest/commitInformation').pipe(
                tap((data: any) => {
                    this.commitHash = data.hash !== null ? data.hash : this.translate.instant('lang.undefined');
                    resolve(true);
                }),
                catchError((err: any) => {
                    this.notify.handleSoftErrors(err);
                    return of(false);
                })
            ).subscribe();
        });
    }*/

    async getPluginsInfo() {
        for (let i = 0; i < Object.keys(this.pluginManagerService.plugins).length; i++) {
            const pluginName = Object.keys(this.pluginManagerService.plugins)[i];
            const res = await this.pluginManagerService.showPluginVersion(
                pluginName,
                this.myPlugin
            );
            this.plugins.push({
                name: Object.keys(this.pluginManagerService.plugins)[i],
                version: res ? res.version : this.translateService.instant('lang.undefined'),
                build: res ? res.description : ''
            })
        }
        this.myPlugin.detach();
    }
}

