import { ComponentFixture, TestBed } from '@angular/core/testing';
import { GoodflagAdministrationComponent } from '@appRoot/administration/goodflag/page/goodflag-administration.component';

describe('GoodflagAdministrationComponent', () => {
    let component: GoodflagAdministrationComponent;
    let fixture: ComponentFixture<GoodflagAdministrationComponent>;

    beforeEach(() => {
        TestBed.configureTestingModule({
            declarations: [GoodflagAdministrationComponent]
        });
        fixture = TestBed.createComponent(GoodflagAdministrationComponent);
        component = fixture.componentInstance;
        fixture.detectChanges();
    });

    it('should create', () => {
        expect(component).toBeTruthy();
    });
});
