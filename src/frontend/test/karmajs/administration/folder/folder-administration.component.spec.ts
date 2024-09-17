import { ComponentFixture, TestBed } from '@angular/core/testing';
import { FolderAdministrationComponent } from '@appRoot/administration/folder/folder-administration.component';

describe('FolderAdministrationComponent', () => {
    let component: FolderAdministrationComponent;
    let fixture: ComponentFixture<FolderAdministrationComponent>;

    beforeEach(() => {
        TestBed.configureTestingModule({
            declarations: [FolderAdministrationComponent]
        });
        fixture = TestBed.createComponent(FolderAdministrationComponent);
        component = fixture.componentInstance;
        fixture.detectChanges();
    });

    it('should create', () => {
        expect(component).toBeTruthy();
    });
});
