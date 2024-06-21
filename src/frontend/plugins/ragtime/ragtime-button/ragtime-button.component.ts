import { Component, Input, OnInit } from '@angular/core';
import { RagtimeService } from "@plugins/ragtime/ragtime.service";
import { MatSidenav } from "@angular/material/sidenav";
import { PluginManagerService } from "@service/plugin-manager.service";

@Component({
    selector: 'app-ragtime-button',
    templateUrl: 'ragtime-button.component.html',
    styleUrls: ['ragtime-button.component.scss'],
})
export class RagtimeButtonComponent implements OnInit {

    @Input() snavRight: MatSidenav;

    pluginUrl: string;

    constructor(
        public ragtimeService: RagtimeService,
        private pluginManagerService: PluginManagerService
    ) { }

    ngOnInit() {
        this.pluginUrl = this.pluginManagerService.getPluginUrl('maarch-plugins-ragtime');
    }

    openRagtime() {
        this.snavRight.toggle();
    }
}
