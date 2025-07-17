import { Component, OnInit } from '@angular/core';
import { FunctionsService } from "@service/functions.service";
import { HttpClient } from "@angular/common/http";
import { NotificationService } from "@service/notification/notification.service";
import { ActivatedRoute } from "@angular/router";
import { AppService } from '@service/app.service';
import { TranslateService } from '@ngx-translate/core';
import { HeaderService } from '@service/header.service';
import { GoodFlagConsentPageInterface, GoodFlagTemplateInterface } from "@models/goodflag.model";

@Component({
    selector: 'app-goodflag',
    templateUrl: './goodflag-administration.component.html',
    styleUrls: ['./goodflag-administration.component.scss']
})
export class GoodflagAdministrationComponent implements OnInit {

    loading: boolean = false;
    creationMode: boolean = false;

    goodflagTemplate: GoodFlagTemplateInterface = {
        id: null,
        label: '',
        description: '',
        signatureProfileId: '',
        consentPageId: ''
    }

    consentPages: GoodFlagConsentPageInterface[] = [];

    signatureProfiles: { id: string, label: string }[] = [];

    currentConsentPage: string = '';
    currentSignatureProfile: string = '';

    constructor(
        public functions: FunctionsService,
        public appService: AppService,
        public headerService: HeaderService,
        public translate: TranslateService,
        private http: HttpClient,
        private notifications: NotificationService,
        private route: ActivatedRoute,
    ) {
    }

    ngOnInit() {
        this.loading = false;
        this.route.params.subscribe(async params => {
            if (typeof params['id'] === 'undefined') {
                this.headerService.setHeader(this.translate.instant('lang.goodflagCreation'));
                this.creationMode = true;
            } else {
                this.headerService.setHeader(this.translate.instant('lang.goodflagModification'));
                this.creationMode = false;
            }
            this.loading = false;
        });
    }

    onSubmit(): void {
        //
    }
}
