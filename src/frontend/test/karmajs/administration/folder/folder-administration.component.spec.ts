import { ComponentFixture, fakeAsync, flush, TestBed, tick } from '@angular/core/testing';
import { FolderAdministrationComponent } from '@appRoot/administration/folder/folder-administration.component';
import { TranslateLoader, TranslateModule, TranslateService } from '@ngx-translate/core';
import { Observable, of } from 'rxjs';
import * as langFrJson from '@langs/lang-fr.json';
import { DatePipe } from '@angular/common';
import { AdministrationService } from '@appRoot/administration/administration.service';
import { FoldersService } from '@appRoot/folder/folders.service';
import { ActionPagesService } from '@service/actionPages.service';
import { AppService } from '@service/app.service';
import { HeaderService } from '@service/header.service';
import { PrivilegeService } from '@service/privileges.service';
import { HttpClientTestingModule, HttpTestingController } from '@angular/common/http/testing';
import { NotificationService } from '@service/notification/notification.service';
import { MatLegacySnackBarModule } from '@angular/material/legacy-snack-bar';
import { MatLegacyDialogModule } from '@angular/material/legacy-dialog';
import { LatinisePipe } from 'ngx-pipes';
import { SharedModule } from '@appRoot/app-common.module';
import { ActivatedRoute } from '@angular/router';
import { BrowserAnimationsModule } from '@angular/platform-browser/animations';

class FakeLoader implements TranslateLoader {
    getTranslation(): Observable<any> {
        return of({ lang: langFrJson });
    }
}

describe('FolderAdministrationComponent', () => {
    let component: FolderAdministrationComponent;
    let fixture: ComponentFixture<FolderAdministrationComponent>;
    let translateService: TranslateService;
    let httpTestingController: HttpTestingController;


    beforeEach(() => {
        TestBed.configureTestingModule({
            declarations: [FolderAdministrationComponent],
            imports: [
                TranslateModule.forRoot({
                    loader: { provide: TranslateLoader, useClass: FakeLoader },
                }),
                SharedModule,
                HttpClientTestingModule,
                BrowserAnimationsModule,
                MatLegacySnackBarModule,
                MatLegacyDialogModule
            ],
            providers: [
                HeaderService,
                ActionPagesService,
                FoldersService,
                PrivilegeService,
                DatePipe,
                AdministrationService,
                ActionPagesService,
                NotificationService,
                AppService,
                LatinisePipe,
                { provide: ActivatedRoute, useValue: { params: of({}) } }
            ],
        });

        httpTestingController = TestBed.inject(HttpTestingController);
        translateService = TestBed.inject(TranslateService);
        translateService.use('fr');
        fixture = TestBed.createComponent(FolderAdministrationComponent);
        component = fixture.componentInstance;
        fixture.detectChanges();
    });

    describe('Create component',() => {
        it('should create', () => {
            expect(component).toBeTruthy();
        });
    });

    describe('Display component label, init custom fields and get template and check buttons status', () => {
        it ('should display component label onInit, have disabled buttons, defined toolbar elements and sample default mode', fakeAsync(() => {
            const nativeElement = fixture.nativeElement;
            const label = nativeElement.querySelector('.bg-head-title-label');
            expect(label.innerText.trim()).toEqual('Administration des dossiers')

            const customFieldsMock: any = {
                customFields: [
                    {
                        id: 1,
                        label: 'Custom field 1'
                    },
                    {
                        id: 2,
                        label: 'Custom field 2'
                    }
                ]
            }

            const customFieldsReq = httpTestingController.expectOne('../rest/customFields');
            expect(customFieldsReq.request.method).toBe('GET');
            customFieldsReq.flush(customFieldsMock);
            spyOn(component, 'initCustomFields').and.returnValue(Promise.resolve(customFieldsMock));

            fixture.detectChanges();
            tick(300);
            flush();

            const folderConfigMock: any = {
                configuration: {
                    listDisplay: {
                        subInfos: [
                            {
                                "icon": "fa-traffic-light",
                                "label": "Priorité",
                                "value": "getPriority",
                                "sample": "Urgent",
                                "cssClasses": [
                                    "align_leftData",
                                    "boldFontData"
                                ]
                            },
                            {
                                "icon": "fa-exchange-alt",
                                "label": "Catégorie",
                                "value": "getCategory",
                                "sample": "Courrier arrivée",
                                "cssClasses": [
                                    "align_leftData",
                                    "boldFontData"
                                ]
                            },
                            {
                                "icon": "fa-suitcase",
                                "label": "Type de courrier",
                                "value": "getDoctype",
                                "sample": "Réclamation",
                                "cssClasses": [
                                    "align_leftData",
                                    "boldFontData"
                                ]
                            },
                            {
                                "icon": "fa-user",
                                "label": "Destinataire",
                                "value": "getRecipients",
                                "sample": "Patricia PETIT",
                                "cssClasses": [
                                    "align_leftData",
                                    "boldFontData"
                                ]
                            },
                            {
                                "icon": "fa-book",
                                "label": "Expéditeur",
                                "value": "getSenders",
                                "sample": "Alain DUBOIS (MAARCH)",
                                "cssClasses": [
                                    "align_leftData",
                                    "boldFontData"
                                ]
                            }
                        ],
                        templateColumns: 5
                    }
                }
            }

            const foldersConfigReq = httpTestingController.expectOne('../rest/folders/configuration');
            expect(foldersConfigReq.request.method).toBe('GET');
            foldersConfigReq.flush(folderConfigMock);
            spyOn(component, 'getTemplate').and.returnValue(Promise.resolve(folderConfigMock));

            fixture.detectChanges();
            tick(300);
            flush();

            fixture.detectChanges();

            // Without modifications, buttons should be disabled
            const validationBtn = nativeElement.querySelector('#validate');
            const cancelBtn = nativeElement.querySelector('#cancel');
            expect(validationBtn.disabled).toBeTrue();
            expect(cancelBtn.disabled).toBeTrue();

            // The ddefault mode should be 'label'
            const toggleDataBtn = nativeElement.querySelector('button[name=toggleData]');
            expect(toggleDataBtn.querySelector('.mat-icon').classList).toContain('fa-eye')

            // Template used should be equal to 5
            const templateUsed = nativeElement.querySelector('button[name=templateUsed]');
            expect(templateUsed.innerText.trim()).toBe('5')

            // Toolbar list should be defined and contains 5 elements
            const toolbarList = nativeElement.querySelector('.secondaryInformations');
            const toolbarListElements = toolbarList.querySelectorAll('div[name=element-list]')
            expect(toolbarListElements.length).toEqual(5);

            // The last element value of toolbarList should be equal to 'getSenders'
            expect(toolbarListElements[toolbarListElements.length - 1].id).toEqual('getSenders');
        }));
    });

});
