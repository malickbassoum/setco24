import { ComponentFixture, TestBed } from '@angular/core/testing';
import {
    GoodflagListAdministrationComponent
} from '@appRoot/administration/goodflag/list/goodflag-list-administration.component';

describe('GoodflagListAdministrationComponent', () => {
    let component: GoodflagListAdministrationComponent;
    let fixture: ComponentFixture<GoodflagListAdministrationComponent>;

    beforeEach(() => {
        TestBed.configureTestingModule({
            declarations: [GoodflagListAdministrationComponent]
        });
        fixture = TestBed.createComponent(GoodflagListAdministrationComponent);
        component = fixture.componentInstance;
        fixture.detectChanges();
    });

    it('should create', () => {
        expect(component).toBeTruthy();
    });
});
