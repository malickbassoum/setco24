import { Component, Input } from '@angular/core';
import { RagtimeService } from "@plugins/ragtime/ragtime.service";
import { MatSidenav } from "@angular/material/sidenav";

@Component({
    selector: 'app-ragtime-button',
    templateUrl: 'ragtime-button.component.html',
    styleUrls: ['ragtime-button.component.scss'],
})
export class RagtimeButtonComponent {

    @Input() snavRight: MatSidenav;

    constructor(
        public ragtimeService: RagtimeService
    ) { }

    openRagtime() {
        this.snavRight.toggle();
    }
}
