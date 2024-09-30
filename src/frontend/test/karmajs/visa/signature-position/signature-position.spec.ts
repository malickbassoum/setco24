import { ComponentFixture, TestBed, fakeAsync } from '@angular/core/testing';
import { TranslateLoader, TranslateModule, TranslateService, TranslateStore } from '@ngx-translate/core';
import { isEmpty, Observable, of } from 'rxjs';
import { HttpClientTestingModule, HttpTestingController } from '@angular/common/http/testing';
import { BrowserModule } from '@angular/platform-browser';
import { BrowserAnimationsModule } from '@angular/platform-browser/animations';
import { RouterTestingModule } from '@angular/router/testing';
import { SharedModule } from '@appRoot/app-common.module';
import { HttpClient } from '@angular/common/http';
import { DatePipe } from '@angular/common';
import { SignaturePositionComponent } from '@appRoot/visa/signature-position/signature-position.component';
import * as langFrJson from '@langs/lang-fr.json';
import { MAT_LEGACY_DIALOG_DATA as MAT_DIALOG_DATA , MatLegacyDialogRef as MatDialogRef } from "@angular/material/legacy-dialog";
import { FoldersService } from '@appRoot/folder/folders.service';
import { PrivilegeService } from '@service/privileges.service';
import { AdministrationService } from '@appRoot/administration/administration.service';
import { UserWorkflowInterface } from '@models/user-workflow.model';

class FakeLoader implements TranslateLoader {
    getTranslation(): Observable<any> {
        return of({ lang: langFrJson });
    }
}

describe('SignaturePositionComponent', () => {
    let component: SignaturePositionComponent;
    let fixture: ComponentFixture<SignaturePositionComponent>;
    let httpTestingController: HttpTestingController;
    let translateService: TranslateService;

    beforeEach(async () => {

        await TestBed.configureTestingModule({
            imports: [
                SharedModule,
                RouterTestingModule,
                BrowserAnimationsModule,
                TranslateModule,
                HttpClientTestingModule,
                BrowserModule,
                TranslateModule.forRoot({
                    loader: { provide: TranslateLoader, useClass: FakeLoader },
                }),
            ],
            providers: [
                {
                    provide: MatDialogRef,
                    useValue: {}
                },
                {
                    provide: MAT_DIALOG_DATA,
                    useValue: {
                        resource: { resId: 100, mainDocument: true },
                        workflow: []
                    }
                },
                TranslateService,
                DatePipe,
                TranslateStore,
                HttpClient,
                FoldersService,
                PrivilegeService,
                AdministrationService
            ],
            declarations: [SignaturePositionComponent],
        }).compileComponents();

        // Set lang
        translateService = TestBed.inject(TranslateService);
        translateService.use('fr');
    });

    beforeEach(fakeAsync(() => {
        httpTestingController = TestBed.inject(HttpTestingController);
        fixture = TestBed.createComponent(SignaturePositionComponent);
        component = fixture.componentInstance;
        fixture.detectChanges();
    }));

    describe('Create component', () => {
        it('should create', () => {
            expect(component).toBeTruthy();
        });
    });

});