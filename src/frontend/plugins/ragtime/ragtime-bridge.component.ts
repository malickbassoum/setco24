import { Component, EventEmitter, Input, OnDestroy, OnInit, Output, ViewChild, ViewContainerRef } from '@angular/core';
import { PluginManagerService } from "@service/plugin-manager.service";
import { RagtimeService } from './ragtime.service';
import { MatSidenav } from "@angular/material/sidenav";
import { HttpClient } from '@angular/common/http';
import { HeaderService } from '@service/header.service';

@Component({
    selector: 'app-ragtime-bridge',
    templateUrl: 'ragtime-bridge.component.html',
    styleUrls: ['ragtime-bridge.component.scss'],
})
export class RagtimeBridgeComponent implements OnInit, OnDestroy {

    @ViewChild('myPlugin', { read: ViewContainerRef, static: true }) myPlugin: ViewContainerRef;

    @Input() snavRight: MatSidenav | null;
    @Output() pluginReady = new EventEmitter<void>();
    
    pluginInstance: any = false;

    constructor(
        private pluginManagerService: PluginManagerService,
        private headerService: HeaderService,
        private ragtimeService: RagtimeService,
        public http: HttpClient
    ) { }

    ngOnInit() {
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

        const extraData: any = { 
            additionalInfo: {
                resId : resId,
                firstName : firstname
            },
        };

        this.pluginInstance = await this.pluginManagerService.initPlugin('maarch-plugins-ragtime', this.myPlugin, extraData);
        this.ragtimeService.setPluginUrl(this.pluginInstance.pluginUrl);
        this.pluginReady.emit();
    }
}
