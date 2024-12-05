import { ComponentFixture, TestBed } from '@angular/core/testing';
import { DelegatedUsersComponent } from '@appRoot/profile/parameters/delegated-users/delegated-users.component';
import { TranslateLoader, TranslateModule, TranslateService } from '@ngx-translate/core';
import { Observable, of } from 'rxjs';
import * as langFrJson from '@langs/lang-fr.json';
import { HttpClient } from '@angular/common/http';
import { HttpClientTestingModule } from '@angular/common/http/testing';
import { DatePipe } from '@angular/common';
import { AdministrationService } from '@appRoot/administration/administration.service';
import { FoldersService } from '@appRoot/folder/folders.service';
import { FiltersListService } from '@service/filtersList.service';
import { PrivilegeService } from '@service/privileges.service';
import { MatLegacyDialogModule } from '@angular/material/legacy-dialog';
import { NotificationService } from '@service/notification/notification.service';
import { MatLegacySnackBarModule } from '@angular/material/legacy-snack-bar';
import { LatinisePipe } from 'ngx-pipes';

class FakeLoader implements TranslateLoader {
    getTranslation(): Observable<any> {
        return of({ lang: langFrJson });
    }
}

describe('DelegatedUsersComponent', () => {
    let component: DelegatedUsersComponent;
    let fixture: ComponentFixture<DelegatedUsersComponent>;
    let translateService: TranslateService;

    beforeEach(() => {
        TestBed.configureTestingModule({
            imports: [
                MatLegacyDialogModule,
                MatLegacySnackBarModule,
                HttpClientTestingModule,
                TranslateModule.forRoot({
                    loader: { provide: TranslateLoader, useClass: FakeLoader },
                }),
            ],
            declarations: [DelegatedUsersComponent],
            providers: [
                TranslateService,
                FoldersService,
                PrivilegeService,
                FiltersListService,
                DatePipe,
                AdministrationService,
                NotificationService,
                LatinisePipe,
                HttpClient,
            ]
        });
        fixture = TestBed.createComponent(DelegatedUsersComponent);
        component = fixture.componentInstance;
        fixture.detectChanges();
    });

    it('should create', () => {
        expect(component).toBeTruthy();
    });
});
