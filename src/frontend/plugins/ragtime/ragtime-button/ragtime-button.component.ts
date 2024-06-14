import { Component, Input, OnInit } from '@angular/core';
import { RagtimeService } from "@plugins/ragtime/ragtime.service";
import { MatSidenav } from "@angular/material/sidenav";

@Component({
    selector: 'app-ragtime-button',
    templateUrl: 'ragtime-button.component.html',
    styleUrls: ['ragtime-button.component.scss'],
})
export class RagtimeButtonComponent implements OnInit {

    @Input() snavRight: MatSidenav;

    pluginUrl: string;

    constructor(
        public ragtimeService: RagtimeService
    ) { }

    ngOnInit() {
        setTimeout(async () => {
            this.pluginUrl=this.ragtimeService.getPluginUrl();
        });
    }

    openRagtime() {
        this.snavRight.toggle();
    }
}
