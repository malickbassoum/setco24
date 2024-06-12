import { Component, Input, OnDestroy, OnInit, ViewChild, ViewContainerRef } from '@angular/core';
import { PluginManagerService } from "@service/plugin-manager.service";
import { HeaderService } from '@service/header.service';
import { AuthService } from '@service/auth.service';
import { RagtimeService } from './ragtime.service';
import { MatSidenav } from "@angular/material/sidenav";

@Component({
    selector: 'app-ragtime-bridge',
    templateUrl: 'ragtime-bridge.component.html',
    styleUrls: ['ragtime-bridge.component.scss'],
})
export class RagtimeBridgeComponent implements OnInit, OnDestroy {

    @ViewChild('myPlugin', { read: ViewContainerRef, static: true }) myPlugin: ViewContainerRef;

    @Input() snavRight: MatSidenav;

    pluginInstance: any = false;
    resId: number;

    userId: number;
    groupId: number;
    basketId: number;
    //resId: number;

    constructor(
        private pluginManagerService: PluginManagerService,
        private headerService: HeaderService,
        private authService: AuthService,
        private ragtimeService: RagtimeService
    ) { }

    ngOnInit() {
        this.headerService.sideNavLeft?.close();
        window.addEventListener('message', this.handlePluginMessage.bind(this), false);
        this.initPlugin();
    }

    ngOnDestroy() {
        this.headerService.sideNavLeft?.open();
        this.ragtimeService.clearResId();
    }

    handlePluginMessage(event: MessageEvent) {
        if (event.data && event.data.type === 'closeSidenav') {
            console.debug('1-this.snavRight.toggle()');
            this.snavRight.close();
        }
    }

    async initPlugin() {
        //const url = this.authService.getCachedUrl();

        /*
        const url = this.urlStorageService.getUrl();
        console.debug('this.urlStorageService.getUrl() : ', this.urlStorageService.getUrl());

        const segments = url.split('/');
        const resId = segments[segments.length - 1];
        */

        const resId = this.ragtimeService.getResId();
        const extraData: any = {
            additionalInfo: {
                resId : resId,
                firstName : this.headerService.user.firstname
            },
        };

        this.pluginInstance = await this.pluginManagerService.initPlugin('maarch-plugins-ragtime', this.myPlugin, extraData);
    }

}
