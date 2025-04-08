import { Component, Input, OnDestroy, OnInit, ViewChild, ViewContainerRef } from '@angular/core';
import { PluginManagerService } from "@service/plugin-manager.service";
import { RagtimeService } from './ragtime.service';
import { MatSidenav } from "@angular/material/sidenav";
import { HttpClient } from '@angular/common/http';
import { HeaderService } from '@service/header.service';
import { AuthService } from "@service/auth.service";
import { TranslateService } from '@ngx-translate/core';
import { lastValueFrom } from 'rxjs';


@Component({
    selector: 'app-ragtime-bridge',
    templateUrl: 'ragtime-bridge.component.html',
    styleUrls: ['ragtime-bridge.component.scss'],
})
export class RagtimeBridgeComponent implements OnInit, OnDestroy {

    @ViewChild('myPlugin', { read: ViewContainerRef, static: true }) myPlugin: ViewContainerRef;

    @Input() snavRight: MatSidenav | null;

    pluginInstance: any = false;
    pluginUrl: string = '';

    constructor(
        private pluginManagerService: PluginManagerService,
        private headerService: HeaderService,
        private ragtimeService: RagtimeService,
        public http: HttpClient,
        private translateService: TranslateService,
        private authService: AuthService
    ) { }

    async ngOnInit() {
        this.headerService.sideNavLeft?.close();
        window.addEventListener('message', this.handlePluginMessage.bind(this), false);
        this.initPlugin();
    }

    ngOnDestroy() {
        this.ragtimeService.resetPanel();
        // this.ragtimeService.clearResId();
    }

    handlePluginMessage(event: MessageEvent) {
        if (event.data && event.data.type === 'closeSidenav') {
            console.debug('1-this.snavRight.toggle()');
            this.snavRight.close();
        }
    }

    async initPlugin() {
        const resId = this.ragtimeService.getResId();
        const firstname = this.ragtimeService.getFirstname();

        await this.pluginManagerService.fetchPlugins().then(() => {
            this.pluginUrl = this.pluginManagerService.getPluginUrl('maarch-plugins-ragtime');
        });

        await this.loadTranslations(this.authService.lang);

        const extraData: any = {
            additionalInfo: {
                resId : resId,
                firstName : firstname,
                translate: { service: this.translateService, currentLang: this.authService.lang }
            },
        };

        this.pluginInstance = await this.pluginManagerService.initPlugin('maarch-plugins-ragtime', this.myPlugin, extraData);
    }

    async loadTranslations(lang: string): Promise<void> {
        const translationFilePath = this.pluginUrl + `/assets/i18n/rag-${lang}.json`;
        console.debug('translationFilePath', translationFilePath);
        try {
            const translations = await lastValueFrom(this.http.get(translationFilePath));
            this.translateService.setTranslation(lang, translations, true);
        } catch (error) {
            //console.error(`Erreur lors du chargement du fichier de traduction ${translationFilePath}:`, error);
        }
    }

}
