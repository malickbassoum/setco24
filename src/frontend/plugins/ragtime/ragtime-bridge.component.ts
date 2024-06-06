import { Component, OnInit, ViewChild, ViewContainerRef } from '@angular/core';
import { PluginManagerService } from "@service/plugin-manager.service";
import { HeaderService } from '@service/header.service';
import { AuthService } from '@service/auth.service';

@Component({
    selector: 'app-ragtime-bridge',
    templateUrl: 'ragtime-bridge.component.html',
    styleUrls: ['ragtime-bridge.component.scss'],
})
export class RagtimeBridgeComponent implements OnInit {

    @ViewChild('myPlugin', { read: ViewContainerRef, static: true }) myPlugin: ViewContainerRef;

    pluginInstance: any = false;
    resId: number;

    constructor(
        private pluginManagerService: PluginManagerService,
        private headerService: HeaderService,
        private authService: AuthService,
    ) { }

    ngOnInit() {
        this.initPlugin();
    }

    async initPlugin() {
        const url = this.authService.getCachedUrl();
        const segments = url.split('/');
        const resId = segments[segments.length - 1];
        const extraData: any = { 
            additionalInfo: {
                resId : resId,
                firstName : this.headerService.user.firstname
            },
        };

        this.pluginInstance = await this.pluginManagerService.initPlugin('maarch-plugins-ragtime', this.myPlugin, extraData);
    }
}
